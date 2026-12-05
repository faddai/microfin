<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Collateral extends Model
{
    use HasFactory;

    protected static function newFactory()
    {
        return \Database\Factories\CollateralFactory::new();
    }

    protected $fillable = ['label', 'market_value', 'loan_id'];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function value()
    {
        return $this->market_value;
    }
}
