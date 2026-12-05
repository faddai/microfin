<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CorporateClient extends Model
{
    use HasFactory;

    protected static function newFactory()
    {
        return \Database\Factories\CorporateClientFactory::new();
    }

    protected $fillable = ['company_name', 'date_of_incorporation', 'business_registration_number',
        'company_ownership_type', 'statement_frequency', ];

    protected $casts = [
        'date_of_incorporation' => 'datetime',
    ];

    public function client()
    {
        return $this->morphOne(Client::class, 'clientable');
    }
}
