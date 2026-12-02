<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MoneyMove extends Model
{
    protected $table = 'money_moves';

    protected $fillable = ['direction', 'amount', 'pot', 'on_date', 'balance_guess'];

    protected $casts = ['amount' => 'decimal:2', 'on_date' => 'date', 'balance_guess' => 'decimal:2'];
}
