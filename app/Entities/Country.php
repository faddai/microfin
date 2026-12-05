<?php
/**
 * Author: Francis Addai <me@faddai.com>
 * Date: 28/10/2016
 * Time: 11:19.
 */

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Country extends Model
{
    use HasFactory;

    protected static function newFactory()
    {
        return \Database\Factories\CountryFactory::new();
    }

    protected $fillable = ['name', 'alpha_2_code', 'alpha_3_code', 'nationality'];
}
