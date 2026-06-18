<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonthlySalary extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'month',
        'base_salary',
        'allowed_leaves',
        'taken_leaves',
        'unpaid_leaves',
        'deductions',
        'net_salary',
        'status',
        'notes',
        'processed_by',
        'paid_at',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'base_salary' => 'decimal:2',
        'deductions' => 'decimal:2',
        'net_salary' => 'decimal:2',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    // Accessors for formatted display
    public function getFormattedBaseSalaryAttribute()
    {
        return 'PKR ' . number_format($this->base_salary, 0);
    }

    public function getFormattedDeductionsAttribute()
    {
        return 'PKR ' . number_format($this->deductions, 0);
    }

    public function getFormattedNetSalaryAttribute()
    {
        return 'PKR ' . number_format($this->net_salary, 0);
    }
}
