<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalaryPayment extends Model
{
    protected $fillable = ['teacher_id', 'amount', 'payment_date', 'remarks'];

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function teacherDetails()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }
}
