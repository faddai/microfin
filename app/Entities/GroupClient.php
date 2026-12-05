<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GroupClient extends Model
{
    use HasFactory;

    protected static function newFactory()
    {
        return \Database\Factories\GroupClientFactory::new();
    }

    protected $fillable = [];
}
