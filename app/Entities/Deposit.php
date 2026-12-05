<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Deposit extends Model
{
    use HasFactory;

    protected static function newFactory()
    {
        return \Database\Factories\DepositFactory::new();
    }

    protected $fillable = ['amount', 'client_id', 'user_id', 'narration', 'account_id', 'receipt'];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function cashier()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
