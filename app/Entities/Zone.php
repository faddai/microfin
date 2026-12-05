<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Zone extends Model
{
    use HasFactory;

    protected static function newFactory()
    {
        return \Database\Factories\ZoneFactory::new();
    }

    protected $fillable = ['name'];
}
