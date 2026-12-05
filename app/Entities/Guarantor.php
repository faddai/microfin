<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Guarantor extends Model
{
    use HasFactory;

    protected static function newFactory()
    {
        return \Database\Factories\GuarantorFactory::new();
    }

    protected $fillable = [
        'name', 'work_phone', 'personal_phone', 'employer', 'job_title', 'years_known', 'email',
        'residential_address', 'loan_id', 'relationship',
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }
}
