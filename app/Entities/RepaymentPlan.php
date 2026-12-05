<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RepaymentPlan extends Model
{
    use HasFactory;

    protected static function newFactory()
    {
        return \Database\Factories\RepaymentPlanFactory::new();
    }

    const WEEKLY = 'Weekly';
    const FORTNIGHTLY = 'Fortnightly';
    const MONTHLY = 'Monthly';

    protected $fillable = ['label', 'number_of_days', 'number_of_repayments_per_month'];
}
