<?php
/**
 * Author: Francis Addai <me@faddai.com>
 * Date: 28/10/2016
 * Time: 15:04.
 */

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class IndividualClient extends Model
{
    use HasFactory;

    protected static function newFactory()
    {
        return \Database\Factories\IndividualClientFactory::new();
    }

    protected $fillable = [
        'firstname', 'lastname', 'middlename', 'dob', 'gender', 'marital_status', 'spouse_name',
    ];

    protected $casts = [
        'dob' => 'datetime',
    ];

    public function getMorphClass()
    {
        return 'MorphIndividual';
    }

    public function client()
    {
        return $this->morphOne(Client::class, 'clientable');
    }
}
