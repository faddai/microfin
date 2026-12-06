<?php
/**
 * Author: Francis Addai <me@faddai.com>
 * Date: 03/03/2017
 * Time: 02:06.
 */

namespace App\Actions;

use App\Entities\Fee;
use Illuminate\Http\Request;

class AddFeeAction
{
    /**
     * @var Request
     */
    private $request;

    /**
     * @var Fee
     */
    private $fee;

    /**
     * Create a new action instance.
     *
     * @param Request $request
     * @param Fee     $fee
     */
    public function __construct(Request $request, Fee $fee = null)
    {
        $this->request = $request;
        $this->fee = $fee ?? new Fee();
    }

    /**
     * Run the action.
     */
    public static function run(Request $request, Fee $fee = null)
    {
        return (new static($request, $fee))->execute();
    }

    /**
     * Execute the action.
     *
     * @return Fee
     */
    public function execute()
    {
        // set fee that was previously paid upfront to otherwise
        if ($this->fee->exists && !$this->request->filled('is_paid_upfront')) {
            $this->fee->is_paid_upfront = 0;
        }

        foreach ($this->fee->getFillable() as $fillable) {
            if ($this->request->filled($fillable)) {
                $this->fee->{$fillable} = $this->request->get($fillable);
            }
        }

        $this->fee->save();

        cache()->forget('fees');

        return $this->fee;
    }
}
