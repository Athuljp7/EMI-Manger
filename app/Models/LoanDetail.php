<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoanDetail extends Model
{
    protected $table = 'loan_details';

    protected $fillable = [
        'clientid',
        'num_of_payment',
        'first_payment_date',
        'last_payment_date',
        'loan_amount',
    ];

    protected function casts(): array
    {
        return [
            'first_payment_date' => 'date',
            'last_payment_date' => 'date',
            'loan_amount' => 'decimal:2',
        ];
    }
}
