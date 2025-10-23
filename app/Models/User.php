<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // -- Relationships --

    // Woh Income jo is User ne Collect ki
    public function collectedIncomes(): HasMany
    {
        return $this->hasMany(Income::class, 'collected_by_user_id');
    }

    // Woh Expenses jo is User ko Pay kiye gaye (e.g., Salary)
    public function receivedExpenses(): HasMany
    {
        return $this->hasMany(Expense::class, 'paid_to_user_id');
    }
    public function salaryPayments()
    {
        return $this->hasMany(SalaryPayment::class, 'teacher_id');
    }
}
