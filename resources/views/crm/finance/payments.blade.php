@extends('layouts.app')
@section('title', 'Payments')
@section('content')
<div class="page-header mb-3">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Payments</li>
            </ol>
        </nav>
        <h1 class="page-title">Payments</h1>
        <p class="page-subtitle">Record payments securely and keep balances automatically current.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#recordPaymentModal">
            <i class="bi bi-plus-circle me-1"></i>Record Payment
        </button>
        <a href="{{ route('crm.dashboard') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back to CRM
        </a>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>Error:</strong> {{ $errors->first() }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<x-card body-class="p-0">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Receipt #</th>
                    <th>Client</th>
                    <th>Invoice #</th>
                    <th>Date</th>
                    <th>Method</th>
                    <th>Account</th>
                    <th class="text-end">Amount</th>
                </tr>
            </thead>
            <tbody>
                @forelse($records as $record)
                <tr>
                    <td data-label="Receipt #" class="fw-semibold text-primary">
                        <i class="bi bi-receipt me-1"></i>{{ $record->payment_number }}
                    </td>
                    <td data-label="Client">{{ $record->client->company_name }}</td>
                    <td data-label="Invoice #">
                        @if($record->invoice)
                            <a href="{{ route('crm.invoices.show', $record->invoice) }}" class="text-decoration-none fw-semibold">
                                {{ $record->invoice->invoice_number }}
                            </a>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td data-label="Date">{{ $record->payment_date->format('M d, Y') }}</td>
                    <td data-label="Method">
                        <span class="badge bg-light text-dark border">
                            {{ ucwords(str_replace('_',' ',$record->method)) }}
                        </span>
                    </td>
                    <td data-label="Account">
                        @if($record->accountLabel())
                            <span class="badge {{ $record->account_type === 'cash' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-primary-subtle text-primary border border-primary-subtle' }}">
                                <i class="bi {{ $record->account_type === 'cash' ? 'bi-cash-stack' : 'bi-bank' }} me-1"></i>{{ $record->accountLabel() }}
                            </span>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td data-label="Amount" class="text-end text-success fw-bold">{{ number_format($record->amount, 2) }} PKR</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">No payments recorded yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($records->hasPages())
        <div class="card-footer">
            {{ $records->links() }}
        </div>
    @endif
</x-card>

@push('modals')
<div class="modal fade" id="recordPaymentModal" tabindex="-1" aria-labelledby="recordPaymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form method="POST" action="{{ route('crm.payments.store') }}" id="paymentForm">
                @csrf
                <div class="modal-header border-bottom py-3 bg-light rounded-top-4">
                    <h5 class="modal-title fw-bold" id="recordPaymentModalLabel">
                        <i class="bi bi-cash-coin text-primary me-2"></i>Record Payment
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-3 p-md-4">
                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold mb-1">Client *</label>
                            <select name="client_id" id="clientSelect" class="form-select" required>
                                <option value="">Select Client *</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                        {{ $client->company_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-md-5">
                            <label class="form-label small fw-semibold mb-1">Linked Invoice (Optional)</label>
                            <select name="invoice_id" id="invoiceSelect" class="form-select">
                                <option value="" data-balance="" data-client="">No linked invoice</option>
                                @foreach($invoices as $invoice)
                                    @if($invoice->balance() > 0)
                                    <option value="{{ $invoice->id }}"
                                            data-balance="{{ number_format($invoice->balance(), 2, '.', '') }}"
                                            data-client="{{ $invoice->client_id }}"
                                            {{ old('invoice_id') == $invoice->id ? 'selected' : '' }}>
                                        {{ $invoice->invoice_number }} — {{ $invoice->client->company_name }} (Due: {{ number_format($invoice->balance(), 2) }} PKR)
                                    </option>
                                    @endif
                                @endforeach
                            </select>
                            <div id="balanceNotice" class="form-text text-primary fw-semibold mt-1 d-none"></div>
                        </div>

                        <div class="col-12 col-md-3">
                            <label class="form-label small fw-semibold mb-1">Payment Date *</label>
                            <input type="date" name="payment_date" value="{{ old('payment_date', now()->format('Y-m-d')) }}" class="form-control" required>
                        </div>
                    </div>

                    <div id="clientLedgerPreview" class="border rounded-3 p-2 p-md-3 mb-3 bg-light d-none">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                            <div class="fw-bold small text-dark">
                                <i class="bi bi-journal-text text-primary me-1"></i>
                                Ledger: <span id="ledgerClientName"></span>
                            </div>
                            <div class="d-flex flex-wrap align-items-center gap-2 small">
                                <span class="badge bg-white text-dark border">Debit: <strong id="ledgerTotalDebit">0.00</strong> PKR</span>
                                <span class="badge bg-white text-success border">Paid: <strong id="ledgerTotalCredit">0.00</strong> PKR</span>
                                <span class="badge bg-white border" id="ledgerOutstandingBadge">Outstanding: <strong id="ledgerOutstanding">0.00</strong> PKR</span>
                                <a href="#" id="ledgerFullLink" target="_blank" class="btn btn-xs btn-outline-primary py-0 px-2" style="font-size: 0.75rem;">
                                    <i class="bi bi-box-arrow-up-right me-1"></i>Full Ledger
                                </a>
                            </div>
                        </div>
                        <div id="ledgerLoadingMsg" class="text-muted small py-2 d-none">
                            <span class="spinner-border spinner-border-sm me-1"></span>Loading ledger...
                        </div>
                        <div id="ledgerTableWrap" class="table-responsive bg-white border rounded-2" style="max-height: 170px; overflow-y: auto;">
                            <table class="table table-sm table-hover mb-0 align-middle" style="font-size: 0.78rem;">
                                <thead class="table-light sticky-top">
                                    <tr>
                                        <th>Date</th>
                                        <th>Reference</th>
                                        <th>Description</th>
                                        <th class="text-end">Debit</th>
                                        <th class="text-end">Credit</th>
                                        <th class="text-end">Balance</th>
                                    </tr>
                                </thead>
                                <tbody id="ledgerTableBody"></tbody>
                            </table>
                        </div>
                    </div>

                    @php
                        $oldSplits = old('splits', [[
                            'amount' => old('amount', ''),
                            'method' => old('method', 'cash'),
                            'account_selection' => old('account_selection', ''),
                            'reference_number' => old('reference_number', ''),
                        ]]);
                        $hasAccounts = $cashAccounts->isNotEmpty() || $bankAccounts->isNotEmpty();
                    @endphp

                    <div id="paymentSplitsContainer" class="d-flex flex-column gap-2">
                        @foreach($oldSplits as $idx => $split)
                            <div class="payment-split-row border rounded-3 p-2 p-md-3 bg-light-subtle position-relative" data-index="{{ $idx }}">
                                @if($idx > 0)
                                    <button type="button" class="btn btn-sm btn-outline-danger position-absolute top-0 end-0 m-2 py-0 px-1 remove-split-btn" title="Remove">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                @endif
                                <div class="row g-2 align-items-end">
                                    <div class="col-12 col-sm-6 {{ $hasAccounts ? 'col-md-3' : 'col-md-4' }}">
                                        <label class="form-label small fw-semibold mb-1">Amount (PKR) *</label>
                                        <input type="number" name="splits[{{ $idx }}][amount]" min="0.01" step="0.01" value="{{ $split['amount'] ?? '' }}" class="form-control form-control-sm split-amount-input" placeholder="0.00" required>
                                    </div>
                                    <div class="col-12 col-sm-6 {{ $hasAccounts ? 'col-md-3' : 'col-md-4' }}">
                                        <label class="form-label small fw-semibold mb-1">Payment Method *</label>
                                        <select name="splits[{{ $idx }}][method]" class="form-select form-select-sm split-method-select" required>
                                            @foreach(['cash','bank_transfer','jazzcash','easypaisa','card','cheque','other'] as $method)
                                                <option value="{{ $method }}" {{ ($split['method'] ?? 'cash') == $method ? 'selected' : '' }}>
                                                    {{ ucwords(str_replace('_',' ',$method)) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @if($hasAccounts)
                                        <div class="col-12 col-sm-6 col-md-3">
                                            <label class="form-label small fw-semibold mb-1">Account (Cash / Bank)</label>
                                            <select name="splits[{{ $idx }}][account_selection]" class="form-select form-select-sm split-account-select">
                                                <option value="">Select Account (Optional)</option>
                                                @if($cashAccounts->isNotEmpty())
                                                    <optgroup label="Cash Accounts">
                                                        @foreach($cashAccounts as $ca)
                                                            <option value="cash:{{ $ca->id }}" {{ ($split['account_selection'] ?? '') == 'cash:' . $ca->id ? 'selected' : '' }}>
                                                                {{ $ca->name }} (Bal: {{ number_format($ca->current_balance, 2) }})
                                                            </option>
                                                        @endforeach
                                                    </optgroup>
                                                @endif
                                                @if($bankAccounts->isNotEmpty())
                                                    <optgroup label="Bank Accounts">
                                                        @foreach($bankAccounts as $ba)
                                                            <option value="bank:{{ $ba->id }}" {{ ($split['account_selection'] ?? '') == 'bank:' . $ba->id ? 'selected' : '' }}>
                                                                {{ $ba->bank_name }} – {{ $ba->account_title }} (Bal: {{ number_format($ba->current_balance, 2) }})
                                                            </option>
                                                        @endforeach
                                                    </optgroup>
                                                @endif
                                            </select>
                                        </div>
                                    @endif
                                    <div class="col-12 col-sm-6 {{ $hasAccounts ? 'col-md-3' : 'col-md-4' }}">
                                        <label class="form-label small fw-semibold mb-1">Reference / Trx ID</label>
                                        <input name="splits[{{ $idx }}][reference_number]" value="{{ $split['reference_number'] ?? '' }}" class="form-control form-control-sm split-reference-input" placeholder="Reference # or Cheque #">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer border-top py-2 px-3 px-md-4 bg-light rounded-bottom-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div class="d-flex align-items-center gap-3">
                        <button type="button" id="addPaymentSplitBtn" class="btn btn-sm btn-outline-primary fw-semibold">
                            <i class="bi bi-plus-circle me-1"></i>Add Account / Split
                        </button>
                        <div class="small fw-bold text-dark">
                            Total: <span id="splitTotalAmount" class="text-success">0.00</span> PKR
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i>Record Payment
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const invoiceSelect = document.getElementById('invoiceSelect');
    const clientSelect = document.getElementById('clientSelect');
    const balanceNotice = document.getElementById('balanceNotice');
    const paymentForm = document.getElementById('paymentForm');
    const splitsContainer = document.getElementById('paymentSplitsContainer');
    const addSplitBtn = document.getElementById('addPaymentSplitBtn');
    const splitTotalEl = document.getElementById('splitTotalAmount');
    const ledgerPreview = document.getElementById('clientLedgerPreview');
    const ledgerClientName = document.getElementById('ledgerClientName');
    const ledgerTotalDebit = document.getElementById('ledgerTotalDebit');
    const ledgerTotalCredit = document.getElementById('ledgerTotalCredit');
    const ledgerOutstanding = document.getElementById('ledgerOutstanding');
    const ledgerOutstandingBadge = document.getElementById('ledgerOutstandingBadge');
    const ledgerFullLink = document.getElementById('ledgerFullLink');
    const ledgerLoadingMsg = document.getElementById('ledgerLoadingMsg');
    const ledgerTableWrap = document.getElementById('ledgerTableWrap');
    const ledgerTableBody = document.getElementById('ledgerTableBody');
    let nextSplitIndex = splitsContainer ? splitsContainer.querySelectorAll('.payment-split-row').length : 1;

    function fmtMoney(val) {
        return Number(val || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str == null ? '' : String(str);
        return div.innerHTML;
    }

    function loadClientLedger(clientId) {
        if (!ledgerPreview) return;
        if (!clientId) {
            ledgerPreview.classList.add('d-none');
            if (ledgerTableBody) ledgerTableBody.innerHTML = '';
            return;
        }

        ledgerPreview.classList.remove('d-none');
        if (ledgerLoadingMsg) ledgerLoadingMsg.classList.remove('d-none');
        if (ledgerTableWrap) ledgerTableWrap.classList.add('d-none');

        fetch(`{{ url('/crm/payments/client-ledger') }}/${encodeURIComponent(clientId)}`, {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.ok ? r.json() : Promise.reject())
        .then(data => {
            if (ledgerClientName) ledgerClientName.textContent = data.client_name || '';
            if (ledgerTotalDebit) ledgerTotalDebit.textContent = fmtMoney(data.total_debit);
            if (ledgerTotalCredit) ledgerTotalCredit.textContent = fmtMoney(data.total_credit);
            if (ledgerOutstanding) ledgerOutstanding.textContent = fmtMoney(data.outstanding);
            if (ledgerOutstandingBadge) {
                ledgerOutstandingBadge.className = 'badge bg-white border ' + (Number(data.outstanding) > 0 ? 'text-danger' : 'text-success');
            }
            if (ledgerFullLink && data.ledger_url) ledgerFullLink.href = data.ledger_url;

            if (ledgerTableBody) {
                const entries = Array.isArray(data.entries) ? data.entries : [];
                if (entries.length === 0) {
                    ledgerTableBody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-2">No ledger transactions found for this client.</td></tr>';
                } else {
                    ledgerTableBody.innerHTML = entries.map(e => `
                        <tr>
                            <td class="text-nowrap">${escapeHtml(e.date)}</td>
                            <td><span class="badge bg-light text-dark border">${escapeHtml(e.reference)}</span></td>
                            <td>${escapeHtml(e.description)}</td>
                            <td class="text-end text-danger fw-semibold">${e.debit > 0 ? fmtMoney(e.debit) : '—'}</td>
                            <td class="text-end text-success fw-semibold">${e.credit > 0 ? fmtMoney(e.credit) : '—'}</td>
                            <td class="text-end fw-bold ${e.balance > 0 ? 'text-dark' : 'text-success'}">${fmtMoney(e.balance)}</td>
                        </tr>
                    `).join('');
                }
            }
        })
        .catch(() => {
            if (ledgerTableBody) {
                ledgerTableBody.innerHTML = '<tr><td colspan="6" class="text-center text-danger py-2">Failed to load client ledger.</td></tr>';
            }
        })
        .finally(() => {
            if (ledgerLoadingMsg) ledgerLoadingMsg.classList.add('d-none');
            if (ledgerTableWrap) ledgerTableWrap.classList.remove('d-none');
        });
    }

    @if($errors->any())
        const modalEl = document.getElementById('recordPaymentModal');
        const bs = typeof bootstrap !== 'undefined' ? bootstrap : (window.bootstrap || null);
        if (modalEl && bs && bs.Modal) {
            (bs.Modal.getInstance(modalEl) || new bs.Modal(modalEl)).show();
        }
    @endif

    function getTotalSplitAmount() {
        let total = 0;
        if (!splitsContainer) return total;
        splitsContainer.querySelectorAll('.split-amount-input').forEach(function (inp) {
            const val = parseFloat(inp.value);
            if (!isNaN(val) && val > 0) total += val;
        });
        return Math.round(total * 100) / 100;
    }

    function updateSplitTotal() {
        if (!splitTotalEl) return;
        const total = getTotalSplitAmount();
        splitTotalEl.textContent = total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function handleInvoiceChange() {
        if (!invoiceSelect) return;
        const selectedOption = invoiceSelect.options[invoiceSelect.selectedIndex];
        const maxBalance = selectedOption.getAttribute('data-balance');
        const clientId = selectedOption.getAttribute('data-client');
        const firstAmount = splitsContainer ? splitsContainer.querySelector('.split-amount-input') : null;

        if (clientId && clientSelect) {
            clientSelect.value = clientId;
            loadClientLedger(clientId);
        }

        if (maxBalance && parseFloat(maxBalance) > 0) {
            const balanceVal = parseFloat(maxBalance);
            if (firstAmount && splitsContainer.querySelectorAll('.payment-split-row').length === 1) {
                if (!firstAmount.value || parseFloat(firstAmount.value) > balanceVal) {
                    firstAmount.value = balanceVal;
                }
            }
            balanceNotice.textContent = `Invoice Remaining Balance: ${balanceVal.toLocaleString('en-US', {minimumFractionDigits: 2})} PKR (Cannot exceed this limit)`;
            balanceNotice.classList.remove('d-none');
        } else {
            balanceNotice.classList.add('d-none');
            balanceNotice.textContent = '';
        }
        updateSplitTotal();
    }

    if (addSplitBtn && splitsContainer) {
        addSplitBtn.addEventListener('click', function () {
            const template = splitsContainer.querySelector('.payment-split-row');
            if (!template) return;

            const clone = template.cloneNode(true);
            const idx = nextSplitIndex++;
            clone.setAttribute('data-index', idx);

            if (!clone.querySelector('.remove-split-btn')) {
                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'btn btn-sm btn-outline-danger position-absolute top-0 end-0 m-2 py-0 px-1 remove-split-btn';
                removeBtn.title = 'Remove';
                removeBtn.innerHTML = '<i class="bi bi-x-lg"></i>';
                clone.prepend(removeBtn);
            }

            clone.querySelectorAll('input, select').forEach(function (el) {
                if (el.name) {
                    el.name = el.name.replace(/splits\[\d+\]/, 'splits[' + idx + ']');
                }
                if (el.tagName === 'SELECT') {
                    el.selectedIndex = 0;
                } else {
                    el.value = '';
                }
            });

            splitsContainer.appendChild(clone);
            const newAmt = clone.querySelector('.split-amount-input');
            if (newAmt) newAmt.focus();
            updateSplitTotal();
        });

        splitsContainer.addEventListener('click', function (e) {
            const removeBtn = e.target.closest('.remove-split-btn');
            if (!removeBtn) return;
            const row = removeBtn.closest('.payment-split-row');
            if (row && splitsContainer.querySelectorAll('.payment-split-row').length > 1) {
                row.remove();
                updateSplitTotal();
            }
        });

        splitsContainer.addEventListener('input', function (e) {
            if (e.target.classList.contains('split-amount-input')) {
                updateSplitTotal();
            }
        });
    }

    if (clientSelect) {
        clientSelect.addEventListener('change', function () {
            loadClientLedger(this.value);
        });
        if (clientSelect.value) {
            loadClientLedger(clientSelect.value);
        }
    }

    if (invoiceSelect) {
        invoiceSelect.addEventListener('change', handleInvoiceChange);
        if (invoiceSelect.value) {
            handleInvoiceChange();
        }
    }

    updateSplitTotal();

    if (paymentForm) {
        paymentForm.addEventListener('submit', function (e) {
            const selectedOption = invoiceSelect.options[invoiceSelect.selectedIndex];
            const maxBalance = selectedOption.getAttribute('data-balance');

            if (maxBalance && parseFloat(maxBalance) > 0) {
                const balanceVal = parseFloat(maxBalance);
                const totalEntered = getTotalSplitAmount();
                if (totalEntered > balanceVal) {
                    e.preventDefault();
                    alert(`Total payment amount (${totalEntered.toLocaleString()} PKR) cannot exceed the remaining invoice balance of ${balanceVal.toLocaleString()} PKR!`);
                }
            }
        });
    }
});
</script>
@endpush
@endsection
