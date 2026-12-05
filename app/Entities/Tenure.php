<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tenure extends Model
{
    use HasFactory;

    protected static function newFactory()
    {
        return \Database\Factories\TenureFactory::new();
    }

    protected $fillable = ['number_of_months', 'label'];
}
