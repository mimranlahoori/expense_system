<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Income extends Model
{
    use HasFactory;

    protected $fillable = ['income_category_id', 'collected_by_user_id', 'amount', 'date', 'reference', 'notes'];

    protected $casts = [
        'date' => 'date',
        'amount' => 'decimal:2',
    ];

    /**
     * Kounsi Category se related hai
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(IncomeCategory::class, 'income_category_id');
    }

    /**
     * Kis User ne yeh income collect ki
     */
    public function collector(): BelongsTo
    {
        // Assuming the User model exists in App\Models\User
        return $this->belongsTo(User::class, 'collected_by_user_id');
    }
}
