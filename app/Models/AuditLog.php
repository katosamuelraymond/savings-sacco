<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'action',
        'model_type',
        'model_id',
        'old_values',
        'new_values',
        'notes',
        'ip_address',
        'user_agent',
        'url',
        'method',
        'created_at',
    ];

    protected $casts = [
        'old_values' => 'json',
        'new_values' => 'json',
        'created_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function model()
    {
        return $this->morphTo();
    }

    // Scopes
    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByAction($query, $action)
    {
        return $query->where('action', 'like', "%{$action}%");
    }

    public function scopeByModel($query, $modelType, $modelId = null)
    {
        $query = $query->where('model_type', $modelType);
        if ($modelId) {
            $query->where('model_id', $modelId);
        }
        return $query;
    }

    // Helpers
    public function getActionLabel()
    {
        return match($this->action) {
            'created' => 'Created',
            'updated' => 'Updated',
            'deleted' => 'Deleted',
            'verified' => 'Verified',
            'rejected' => 'Rejected',
            'approved' => 'Approved',
            'reversed' => 'Reversed',
            'disbursed' => 'Disbursed',
            'paid' => 'Paid',
            default => ucfirst($this->action),
        };
    }

    public function getModelName()
    {
        $modelClass = $this->model_type;
        $modelName = class_basename($modelClass);

        return match($modelName) {
            'Saving' => 'Transaction',
            'Loan' => 'Loan',
            'LoanRepayment' => 'Loan Repayment',
            'User' => 'User',
            'Expense' => 'Expense',
            'CashMovement' => 'Cash Movement',
            default => $modelName,
        };
    }

    public function getDetails()
    {
        $details = [];

        if ($this->old_values) {
            $changes = [];
            foreach (json_decode($this->old_values, true) as $key => $oldValue) {
                $newValue = json_decode($this->new_values, true)[$key] ?? null;

                if ($oldValue != $newValue) {
                    $changes[] = [
                        'field' => $this->getFieldLabel($key),
                        'from' => $oldValue,
                        'to' => $newValue,
                    ];
                }
            }

            if (!empty($changes)) {
                $details['changes'] = $changes;
            }
        }

        if ($this->notes) {
            $details['notes'] = $this->notes;
        }

        return $details;
    }

    private function getFieldLabel($field)
    {
        return match($field) {
            'amount' => 'Amount',
            'status' => 'Status',
            'transaction_type' => 'Transaction Type',
            'verified_by' => 'Verified By',
            'rejection_reason' => 'Rejection Reason',
            'payment_method' => 'Payment Method',
            'savings_balance' => 'Savings Balance',
            'principal_amount' => 'Principal Amount',
            'interest_rate' => 'Interest Rate',
            'due_date' => 'Due Date',
            default => ucwords(str_replace('_', ' ', $field)),
        };
    }
}
