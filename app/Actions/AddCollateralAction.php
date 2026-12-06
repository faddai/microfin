<?php

namespace App\Actions;

use App\Entities\Collateral;
use App\Entities\Loan;
use Illuminate\Http\Request;

class AddCollateralAction
{
    /**
     * @var Request
     */
    private $request;

    /**
     * @var Loan
     */
    private $loan;

    /**
     * Create a new action instance.
     *
     * @param Request $request
     * @param Loan    $loan
     */
    public function __construct(Request $request, Loan $loan)
    {
        $this->request = $request;
        $this->loan = $loan;
    }

    /**
     * Run the action.
     */
    public static function run(Request $request, Loan $loan)
    {
        return (new static($request, $loan))->execute();
    }

    /**
     * Execute the action.
     *
     * @return Loan
     */
    public function execute()
    {
        $collateral = new Collateral(['loan_id' => $this->loan->id]);

        if ($this->request->filled('collateral_id')) {
            $collateral = Collateral::find($this->request->get('collateral_id'));
        }

        foreach ($collateral->getFillable() as $fillable) {
            if ($this->request->filled($fillable)) {
                $collateral->{$fillable} = $this->request->get($fillable);
            }
        }

        $collateral->save();

        return $collateral;
    }
}
