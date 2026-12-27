<?php

namespace App\Http\Controllers\Crm;

use App\Http\Controllers\Controller;
use App\Models\{BankAccount, CashAccount, Client, ClientLedger, Invoice, Payment, Quotation, QuotationItem, User};
use App\Services\{FinanceService, NotificationService};
use Illuminate\Http\{Request, RedirectResponse};
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FinanceController extends Controller
{
    public function invoices(): View
    {
        $this->authorize('invoices.view');

        return view('crm.finance.invoices', [
            'records' => Invoice::with('client')->latest()->paginate(20),
            'clients' => Client::orderBy('company_name')->get(),
        ]);
    }

    public function createInvoice(): View
    {
        $this->authorize('invoices.create');
        
        return view('crm.finance.invoice_form', [
            'invoice' => null,
            'clients' => Client::orderBy('company_name')->get(),
        ]);
    }

    public function storeInvoice(Request $r): RedirectResponse
    {
        $this->authorize('invoices.create');

        $d = $r->validate([
            'client_id' => 'required|exists:clients,id',
            'invoice_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:invoice_date',
            'notes' => 'nullable|string|max:3000',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string|max:500',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.discount' => 'nullable|numeric|min:0',
            'items.*.tax' => 'nullable|numeric|min:0',
        ]);

        $subtotal = 0;
        foreach ($d['items'] as &$item) {
            $qty = (float) $item['quantity'];
            $price = (float) $item['unit_price'];
            $disc = (float) ($item['discount'] ?? 0);
            $tax = (float) ($item['tax'] ?? 0);
            $lineTotal = ($qty * $price) - $disc + $tax;
            $item['total'] = round($lineTotal, 2);
            $subtotal += $item['total'];
        }
        unset($item);

        $totalDiscount = array_sum(array_map(fn($i) => (float) ($i['discount'] ?? 0), $d['items']));
        $totalTax = array_sum(array_map(fn($i) => (float) ($i['tax'] ?? 0), $d['items']));

        $invoice = Invoice::create([
            'invoice_number' => 'INV-' . now()->format('ymdHis'),
            'client_id' => $d['client_id'],
            'invoice_date' => $d['invoice_date'],
            'due_date' => $d['due_date'] ?? null,
            'subtotal' => round($subtotal, 2),
            'discount' => round($totalDiscount, 2),
            'tax' => round($totalTax, 2),
            'total' => round($subtotal, 2),
            'paid_amount' => 0,
            'status' => 'unpaid',
            'notes' => $d['notes'] ?? null,
            'created_by' => auth()->id(),
        ]);

        foreach ($d['items'] as $item) {
            $invoice->items()->create($item);
        }

        ClientLedger::create([
            'client_id' => $invoice->client_id,
            'transaction_date' => $invoice->invoice_date,
            'reference' => $invoice->invoice_number,
            'type' => 'invoice',
            'description' => 'Invoice Issued',
            'debit' => $invoice->total,
            'credit' => 0,
            'balance' => 0,
            'source_type' => Invoice::class,
            'source_id' => $invoice->id,
            'created_by' => auth()->id(),
        ]);
        ClientLedger::recalculate($invoice->client_id);

        $ns = app(NotificationService::class);
        $ns->sendToPermission('invoices.view', 'Invoice created', $invoice->invoice_number . ' created for ' . $invoice->client->company_name, [
            'category' => 'invoice',
            'url' => route('crm.invoices.show', $invoice),
            'color' => 'primary',
        ]);

        return redirect()->route('crm.invoices.show', $invoice)
            ->with('toast', ['type' => 'success', 'message' => 'Invoice created successfully.']);
    }

    public function showInvoice(Invoice $invoice): View
    {
        $this->authorize('invoices.view');
        
        $invoice->load(['client', 'items', 'payments.creator']);
        return view('crm.finance.invoice_show', compact('invoice'));
    }

    public function printInvoice(Invoice $invoice): View
    {
        $this->authorize('invoices.view');
        
        $invoice->load(['client', 'items', 'payments.creator']);
        return view('crm.finance.invoice_print', compact('invoice'));
    }

    public function editInvoice(Invoice $invoice): View
    {
        $this->authorize('invoices.edit');
        
        $invoice->load('items');
        return view('crm.finance.invoice_form', [
            'invoice' => $invoice,
            'clients' => Client::orderBy('company_name')->get(),
        ]);
    }

    public function updateInvoice(Request $r, Invoice $invoice): RedirectResponse
    {
        $this->authorize('invoices.edit');

        $d = $r->validate([
            'client_id' => 'required|exists:clients,id',
            'invoice_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:invoice_date',
            'notes' => 'nullable|string|max:3000',
            'status' => 'required|in:unpaid,partially_paid,paid,cancelled',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string|max:500',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.discount' => 'nullable|numeric|min:0',
            'items.*.tax' => 'nullable|numeric|min:0',
        ]);

        $subtotal = 0;
        foreach ($d['items'] as &$item) {
            $qty = (float) $item['quantity'];
            $price = (float) $item['unit_price'];
            $disc = (float) ($item['discount'] ?? 0);
            $tax = (float) ($item['tax'] ?? 0);
            $lineTotal = ($qty * $price) - $disc + $tax;
            $item['total'] = round($lineTotal, 2);
            $subtotal += $item['total'];
        }
        unset($item);

        $totalDiscount = array_sum(array_map(fn($i) => (float) ($i['discount'] ?? 0), $d['items']));
        $totalTax = array_sum(array_map(fn($i) => (float) ($i['tax'] ?? 0), $d['items']));

        $oldClientId = $invoice->client_id;
        $oldTotal = $invoice->total;

        $invoice->update([
            'client_id' => $d['client_id'],
            'invoice_date' => $d['invoice_date'],
            'due_date' => $d['due_date'] ?? null,
            'subtotal' => round($subtotal, 2),
            'discount' => round($totalDiscount, 2),
            'tax' => round($totalTax, 2),
            'total' => round($subtotal, 2),
            'notes' => $d['notes'] ?? null,
            'status' => $d['status'],
        ]);

        $invoice->items()->delete();
        foreach ($d['items'] as $item) {
            $invoice->items()->create($item);
        }

        if ($oldTotal != $invoice->total || $oldClientId != $invoice->client_id) {
            ClientLedger::where('source_type', Invoice::class)->where('source_id', $invoice->id)->update([
                'client_id' => $invoice->client_id,
                'debit' => $invoice->total,
                'transaction_date' => $invoice->invoice_date,
            ]);
            ClientLedger::recalculate($oldClientId);
            if ($oldClientId != $invoice->client_id) {
                ClientLedger::recalculate($invoice->client_id);
            }
        }

        return redirect()->route('crm.invoices.show', $invoice)
            ->with('toast', ['type' => 'success', 'message' => 'Invoice updated successfully.']);
    }

    public function destroyInvoice(Invoice $invoice): RedirectResponse
    {
        $this->authorize('invoices.delete');
        
        $clientId = $invoice->client_id;
        $invoice->items()->delete();
        
        ClientLedger::where('source_type', Invoice::class)->where('source_id', $invoice->id)->delete();
        
        $invoice->delete();
        
        ClientLedger::recalculate($clientId);

        return redirect()->route('crm.invoices.index')
            ->with('toast', ['type' => 'success', 'message' => 'Invoice deleted.']);
    }

    public function quotations(): View
    {
        $this->authorize('quotations.view');

        return view('crm.finance.quotations', [
            'records' => Quotation::with('client')->latest()->paginate(20),
            'clients' => Client::orderBy('company_name')->get(),
        ]);
    }

    public function createQuotation(): View
    {
        return view('crm.finance.quotation_form', [
            'quotation' => null,
            'clients' => Client::orderBy('company_name')->get(),
        ]);
    }

    public function storeQuotation(Request $r): RedirectResponse
    {
        $d = $r->validate([
            'client_id' => 'required|exists:clients,id',
            'quotation_date' => 'required|date',
            'valid_until' => 'nullable|date|after_or_equal:quotation_date',
            'notes' => 'nullable|string|max:3000',
            'terms' => 'nullable|string|max:3000',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string|max:500',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.discount' => 'nullable|numeric|min:0',
            'items.*.tax' => 'nullable|numeric|min:0',
        ]);

        $subtotal = 0;
        foreach ($d['items'] as &$item) {
            $qty = (float) $item['quantity'];
            $price = (float) $item['unit_price'];
            $disc = (float) ($item['discount'] ?? 0);
            $tax = (float) ($item['tax'] ?? 0);
            $lineTotal = ($qty * $price) - $disc + $tax;
            $item['total'] = round($lineTotal, 2);
            $subtotal += $item['total'];
        }
        unset($item);

        $totalDiscount = array_sum(array_map(fn($i) => (float) ($i['discount'] ?? 0), $d['items']));
        $totalTax = array_sum(array_map(fn($i) => (float) ($i['tax'] ?? 0), $d['items']));

        $quotation = Quotation::create([
            'quotation_number' => 'QTN-' . now()->format('ymdHis'),
            'client_id' => $d['client_id'],
            'quotation_date' => $d['quotation_date'],
            'valid_until' => $d['valid_until'] ?? null,
            'subtotal' => round($subtotal, 2),
            'discount' => round($totalDiscount, 2),
            'tax' => round($totalTax, 2),
            'total' => round($subtotal, 2),
            'notes' => $d['notes'] ?? null,
            'terms' => $d['terms'] ?? null,
            'status' => 'draft',
            'created_by' => auth()->id(),
        ]);

        foreach ($d['items'] as $item) {
            $quotation->items()->create($item);
        }

        $ns = app(NotificationService::class);
        $ns->sendToPermission('quotations.view', 'Quotation created', $quotation->quotation_number . ' created for ' . $quotation->client->company_name, [
            'category' => 'quotation',
            'url' => route('crm.quotations.show', $quotation),
            'color' => 'primary',
        ]);

        return redirect()->route('crm.quotations.show', $quotation)
            ->with('toast', ['type' => 'success', 'message' => 'Quotation created successfully.']);
    }

    public function showQuotation(Quotation $quotation): View
    {
        $quotation->load(['client', 'items']);
        return view('crm.finance.quotation_show', ['quotation' => $quotation]);
    }

    public function printQuotation(Quotation $quotation): View
    {
        $quotation->load(['client', 'items']);
        return view('crm.finance.quotation_print', ['quotation' => $quotation]);
    }

    public function editQuotation(Quotation $quotation): View
    {
        $quotation->load('items');
        return view('crm.finance.quotation_form', [
            'quotation' => $quotation,
            'clients' => Client::orderBy('company_name')->get(),
        ]);
    }

    public function updateQuotation(Request $r, Quotation $quotation): RedirectResponse
    {
        $d = $r->validate([
            'client_id' => 'required|exists:clients,id',
            'quotation_date' => 'required|date',
            'valid_until' => 'nullable|date|after_or_equal:quotation_date',
            'notes' => 'nullable|string|max:3000',
            'terms' => 'nullable|string|max:3000',
            'status' => 'required|in:draft,sent,accepted,rejected,expired',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string|max:500',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.discount' => 'nullable|numeric|min:0',
            'items.*.tax' => 'nullable|numeric|min:0',
        ]);

        $subtotal = 0;
        foreach ($d['items'] as &$item) {
            $qty = (float) $item['quantity'];
            $price = (float) $item['unit_price'];
            $disc = (float) ($item['discount'] ?? 0);
            $tax = (float) ($item['tax'] ?? 0);
            $lineTotal = ($qty * $price) - $disc + $tax;
            $item['total'] = round($lineTotal, 2);
            $subtotal += $item['total'];
        }
        unset($item);

        $totalDiscount = array_sum(array_map(fn($i) => (float) ($i['discount'] ?? 0), $d['items']));
        $totalTax = array_sum(array_map(fn($i) => (float) ($i['tax'] ?? 0), $d['items']));

        $quotation->update([
            'client_id' => $d['client_id'],
            'quotation_date' => $d['quotation_date'],
            'valid_until' => $d['valid_until'] ?? null,
            'subtotal' => round($subtotal, 2),
            'discount' => round($totalDiscount, 2),
            'tax' => round($totalTax, 2),
            'total' => round($subtotal, 2),
            'notes' => $d['notes'] ?? null,
            'terms' => $d['terms'] ?? null,
            'status' => $d['status'],
        ]);

        $quotation->items()->delete();
        foreach ($d['items'] as $item) {
            $quotation->items()->create($item);
        }

        return redirect()->route('crm.quotations.show', $quotation)
            ->with('toast', ['type' => 'success', 'message' => 'Quotation updated successfully.']);
    }

    public function destroyQuotation(Quotation $quotation): RedirectResponse
    {
        $quotation->items()->delete();
        $quotation->delete();

        return redirect()->route('crm.quotations.index')
            ->with('toast', ['type' => 'success', 'message' => 'Quotation deleted.']);
    }

    public function payments(): View
    {
        $this->authorize('payments.view');

        return view('crm.finance.payments', [
            'records' => Payment::with(['client', 'invoice', 'project', 'cashAccount', 'bankAccount'])->latest()->paginate(20),
            'clients' => Client::with('projects')->orderBy('company_name')->get(),
            'invoices' => Invoice::whereColumn('paid_amount', '<', 'total')->with('client')->orderByDesc('id')->get(),
            'projects' => \App\Models\Project::orderBy('name')->get(),
            'cashAccounts' => CashAccount::where('is_active', true)->orderBy('name')->get(),
            'bankAccounts' => BankAccount::where('status', 'active')->orderBy('bank_name')->get(),
        ]);
    }

    public function storePayment(Request $r): RedirectResponse
    {
        $d = $r->validate([
            'client_id' => 'required|exists:clients,id',
            'project_id' => 'nullable|exists:projects,id',
            'invoice_id' => 'nullable|exists:invoices,id',
            'payment_date' => 'required|date',
            'splits' => 'required|array|min:1',
            'splits.*.amount' => 'required|numeric|min:0.01',
            'splits.*.method' => 'required|in:cash,bank_transfer,jazzcash,easypaisa,card,cheque,other',
            'splits.*.account_selection' => 'nullable|string|max:50',
            'splits.*.reference_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:3000',
        ]);

        $resolvedSplits = [];
        $totalAmount = 0.0;

        foreach ($d['splits'] as $index => $split) {
            $amt = round((float) $split['amount'], 2);
            $totalAmount += $amt;

            $accountType = null;
            $cashAccountId = null;
            $bankAccountId = null;
            $accountSelection = trim((string) ($split['account_selection'] ?? ''));

            if ($accountSelection !== '') {
                if (preg_match('/^(cash|bank):(\d+)$/', $accountSelection, $matches)) {
                    $accountType = $matches[1];
                    $accId = (int) $matches[2];
                    $exists = $accountType === 'cash'
                        ? CashAccount::where('id', $accId)->exists()
                        : BankAccount::where('id', $accId)->exists();

                    if (! $exists) {
                        return back()->withInput()->withErrors(["splits.{$index}.account_selection" => 'Selected account does not exist.']);
                    }

                    if ($accountType === 'cash') {
                        $cashAccountId = $accId;
                    } else {
                        $bankAccountId = $accId;
                    }
                } else {
                    return back()->withInput()->withErrors(["splits.{$index}.account_selection" => 'Invalid account selection.']);
                }
            }

            $resolvedSplits[] = [
                'amount' => $amt,
                'method' => $split['method'],
                'account_type' => $accountType,
                'cash_account_id' => $cashAccountId,
                'bank_account_id' => $bankAccountId,
                'reference_number' => $split['reference_number'] ?? null,
            ];
        }

        $totalAmount = round($totalAmount, 2);

        if (!empty($d['invoice_id'])) {
            $invoice = Invoice::findOrFail($d['invoice_id']);
            $remainingBalance = round($invoice->balance(), 2);

            if ($remainingBalance <= 0) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'splits.0.amount' => "Invoice {$invoice->invoice_number} is already fully paid."
                    ]);
            }

            if ($totalAmount > $remainingBalance) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'splits.0.amount' => "Total payment amount (" . number_format($totalAmount, 2) . " PKR) cannot exceed the remaining invoice balance of " . number_format($remainingBalance, 2) . " PKR."
                    ]);
            }
        }

        $projectId = $d['project_id'] ?? null;
        if (empty($projectId) && !empty($d['client_id'])) {
            $clientProjects = \App\Models\Project::where('client_id', $d['client_id'])->get();
            if ($clientProjects->count() === 1) {
                $projectId = $clientProjects->first()->id;
            }
        }

        $payments = DB::transaction(function () use ($d, $resolvedSplits, $projectId) {
            $created = [];
            $baseNumber = 'PAY-' . now()->format('ymdHis');
            $splitCount = count($resolvedSplits);

            foreach ($resolvedSplits as $idx => $split) {
                $paymentNumber = $splitCount > 1 ? $baseNumber . '-' . ($idx + 1) : $baseNumber;

                $p = Payment::create([
                    'payment_number' => $paymentNumber,
                    'client_id' => $d['client_id'],
                    'project_id' => $projectId,
                    'invoice_id' => $d['invoice_id'] ?? null,
                    'payment_date' => $d['payment_date'],
                    'amount' => $split['amount'],
                    'method' => $split['method'],
                    'account_type' => $split['account_type'],
                    'cash_account_id' => $split['cash_account_id'],
                    'bank_account_id' => $split['bank_account_id'],
                    'reference_number' => $split['reference_number'],
                    'notes' => $d['notes'] ?? null,
                    'created_by' => auth()->id(),
                ]);

                if ($p->invoice) {
                    $p->invoice->increment('paid_amount', $p->amount);
                    $p->invoice->refresh();
                    $p->invoice->update([
                        'status' => $p->invoice->balance() <= 0 ? 'paid' : 'partially_paid',
                    ]);
                }

                $methodLabel = ucwords(str_replace('_', ' ', $p->method));
                ClientLedger::create([
                    'client_id' => $p->client_id,
                    'transaction_date' => $p->payment_date,
                    'reference' => $p->payment_number,
                    'type' => 'payment',
                    'description' => 'Payment received (' . $methodLabel . ')' . ($p->project ? ' for ' . $p->project->name : ''),
                    'debit' => 0,
                    'credit' => $p->amount,
                    'balance' => 0,
                    'source_type' => Payment::class,
                    'source_id' => $p->id,
                    'created_by' => auth()->id(),
                ]);

                $accountId = $p->account_type === 'cash' ? $p->cash_account_id : $p->bank_account_id;
                if ($p->account_type && $accountId) {
                    app(FinanceService::class)->recordCredit(
                        $p->account_type,
                        $accountId,
                        (float) $p->amount,
                        $p->payment_number,
                        'Client payment from ' . $p->client->company_name . ($p->invoice ? ' (' . $p->invoice->invoice_number . ')' : ''),
                        $p->payment_date->toDateString(),
                        $p
                    );
                }

                $created[] = $p;
            }

            ClientLedger::syncProjectBudgets($d['client_id']);
            ClientLedger::recalculate($d['client_id']);

            return $created;
        });

        $firstPayment = $payments[0];
        $ns = app(NotificationService::class);
        $ns->sendToPermission('invoices.view', 'Payment received', $firstPayment->client->company_name . ' paid ' . number_format($totalAmount, 2), [
            'category' => 'payment',
            'url' => route('crm.payments.index'),
            'color' => 'success',
        ]);

        if ($firstPayment->invoice?->created_by) {
            $ns->send(User::find($firstPayment->invoice->created_by), 'Payment received on invoice ' . $firstPayment->invoice->invoice_number, $firstPayment->client->company_name . ' paid ' . number_format($totalAmount, 2), [
                'category' => 'payment',
                'url' => route('crm.payments.index'),
                'color' => 'success',
            ]);
        }

        $msg = count($payments) > 1
            ? count($payments) . ' split payments recorded (' . number_format($totalAmount, 2) . ' PKR total).'
            : 'Payment recorded and receipt reference generated.';

        return back()->with('toast', ['type' => 'success', 'message' => $msg]);
    }

    public function ledger(Client $client): View
    {
        ClientLedger::syncProjectBudgets($client->id);

        return view('crm.clients.ledger', [
            'client' => $client,
            'entries' => $client->ledger()->paginate(30),
        ]);
    }

    public function clientLedgerData(Client $client): \Illuminate\Http\JsonResponse
    {
        $this->authorize('payments.view');
        ClientLedger::syncProjectBudgets($client->id);

        $entries = $client->ledger()
            ->take(25)
            ->get()
            ->map(fn ($e) => [
                'date' => $e->transaction_date ? $e->transaction_date->format('M d, Y') : '—',
                'reference' => $e->reference ?: '—',
                'description' => $e->description ?: '—',
                'debit' => (float) $e->debit,
                'credit' => (float) $e->credit,
                'balance' => (float) $e->balance,
            ]);

        return response()->json([
            'client_name' => $client->company_name,
            'total_debit' => (float) $client->ledger()->sum('debit'),
            'total_credit' => (float) $client->ledger()->sum('credit'),
            'outstanding' => (float) $client->outstanding(),
            'ledger_url' => route('crm.clients.ledger', $client),
            'entries' => $entries,
        ]);
    }
}
