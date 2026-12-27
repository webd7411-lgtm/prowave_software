<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'payment_number', 'client_id', 'project_id', 'invoice_id', 'payment_date', 'amount',
        'method', 'account_type', 'cash_account_id', 'bank_account_id',
        'reference_number', 'notes', 'created_by',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function cashAccount(): BelongsTo
    {
        return $this->belongsTo(CashAccount::class);
    }

    public function bankAccount(): BelongsTo
    {
        return $this->belongsTo(BankAccount::class);
    }

    public function accountLabel(): ?string
    {
        if ($this->account_type === 'cash' && $this->cashAccount) {
            return $this->cashAccount->name;
        }
        if ($this->account_type === 'bank' && $this->bankAccount) {
            return trim($this->bankAccount->bank_name . ($this->bankAccount->account_title ? ' – ' . $this->bankAccount->account_title : ''));
        }
        return null;
    }
}
