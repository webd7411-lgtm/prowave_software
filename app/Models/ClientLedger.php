<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientLedger extends Model
{
    protected $fillable = [
        'client_id',
        'transaction_date',
        'reference',
        'type',
        'description',
        'debit',
        'credit',
        'balance',
        'source_type',
        'source_id',
        'created_by',
    ];

    protected $casts = [
        'transaction_date' => 'date',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function source()
    {
        return $this->morphTo();
    }

    public static function recalculate($clientId): void
    {
        $entries = static::where('client_id', $clientId)
            ->orderBy('transaction_date', 'asc')
            ->orderByRaw("CASE WHEN type = 'project_budget' THEN 1 WHEN debit > 0 THEN 2 ELSE 3 END")
            ->orderBy('id', 'asc')
            ->get();

        $running = 0;
        foreach ($entries as $entry) {
            $running += ((float) $entry->debit - (float) $entry->credit);
            if ((float) $entry->balance !== (float) $running) {
                $entry->update(['balance' => $running]);
            }
        }
    }

    public static function syncProjectBudgets($clientId = null): void
    {
        $projectsQuery = Project::whereNotNull('client_id');
        if ($clientId) {
            $projectsQuery->where('client_id', $clientId);
        }
        $projects = $projectsQuery->get();

        $activeProjectIds = [];
        $affectedClients = [];

        foreach ($projects as $project) {
            $affectedClients[$project->client_id] = true;
            $hasInvoice = Invoice::where('project_id', $project->id)->exists();

            if ((float) $project->budget > 0 && ! $hasInvoice) {
                $activeProjectIds[] = $project->id;
                $txDate = $project->start_date ?? $project->created_at ?? now();

                $existing = static::where('type', 'project_budget')
                    ->where('source_type', Project::class)
                    ->where('source_id', $project->id)
                    ->first();

                if ($existing) {
                    $existing->update([
                        'client_id' => $project->client_id,
                        'transaction_date' => $txDate,
                        'reference' => $project->project_code,
                        'description' => 'Project Budget: ' . $project->name,
                        'debit' => (float) $project->budget,
                        'credit' => 0,
                    ]);
                } else {
                    static::create([
                        'client_id' => $project->client_id,
                        'transaction_date' => $txDate,
                        'reference' => $project->project_code,
                        'type' => 'project_budget',
                        'description' => 'Project Budget: ' . $project->name,
                        'debit' => (float) $project->budget,
                        'credit' => 0,
                        'balance' => 0,
                        'source_type' => Project::class,
                        'source_id' => $project->id,
                    ]);
                }
            }
        }

        // Remove project_budget entries for invoiced, zero-budget, or deleted projects
        $cleanupQuery = static::where('type', 'project_budget');
        if ($clientId) {
            $cleanupQuery->where('client_id', $clientId);
        }
        if (! empty($activeProjectIds)) {
            $cleanupQuery->whereNotIn('source_id', $activeProjectIds);
        }
        $cleanupQuery->delete();

        // Auto-link any payments created for a client without project_id to their project
        $unassignedPaymentsQuery = Payment::whereNull('project_id')->whereNotNull('client_id');
        if ($clientId) {
            $unassignedPaymentsQuery->where('client_id', $clientId);
        }
        foreach ($unassignedPaymentsQuery->get() as $payment) {
            $firstProject = Project::where('client_id', $payment->client_id)->orderBy('id', 'asc')->first();
            if ($firstProject) {
                $payment->update(['project_id' => $firstProject->id]);
            }
        }

        $clientIds = $clientId
            ? [$clientId]
            : collect(array_keys($affectedClients))->merge(static::pluck('client_id'))->unique()->filter();

        foreach ($clientIds as $cId) {
            if ($cId) {
                static::recalculate($cId);
            }
        }
    }
}

