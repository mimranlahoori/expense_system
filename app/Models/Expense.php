<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expense extends Model
{
    protected $fillable = ['expense_category_id', 'paid_to_user_id', 'amount', 'date', 'vendor_name', 'notes', 'recorded_by_user_id'];

    // Kounsi Category se related hai
    public function category(): BelongsTo
    {
        return $this->belongsTo(ExpenseCategory::class, 'expense_category_id');
    }

    // Jis User ko payment ki gayi (Salary)
    public function recipient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'paid_to_user_id');
    }

    // Jis User ne record kiya
    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by_user_id');
    }
}
