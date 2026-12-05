<?php

namespace App\Entities;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LoanPayoff extends Model
{
    use HasFactory;

    protected static function newFactory()
    {
        return \Database\Factories\LoanPayoffFactory::new();
    }

    use SoftDeletes;

    protected $fillable = [
        'interest',
        'principal',
        'fees',
        'penalty',
        'created_by',
        'approved_by',
        'declined_by',
        'remarks',
        'decline_reason',
    ];

    const PENDING = 'pending';
    const APPROVED = 'approved';
    const DECLINED = 'declined';

    protected $casts = [
        'deleted_at' => 'datetime',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function declinedBy()
    {
        return $this->belongsTo(User::class, 'declined_by');
    }

    /**
     * @param Request $request
     *
     * @return mixed
     */
    public function approve(Request $request)
    {
        $this->forceFill([
            'status'      => self::APPROVED,
            'remarks'     => $request->get('remarks'),
            'approved_by' => $request->user()->id,
            'approved_at' => Carbon::now(),
        ])->save();

        return $this->loan->markAsPaidOff();
    }
}
