<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LoanType extends Model
{
    use HasFactory;

    protected static function newFactory()
    {
        return \Database\Factories\LoanTypeFactory::new();
    }

    protected $fillable = ['label'];
}
