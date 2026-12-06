<?php

namespace App\Actions;

use App\Entities\Loan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RestructureLoanAction
{
    /**
     * @var Request
     */
    private $request;

    /**
     * The loan being restructured.
     *
     * @var Loan
     */
    private $originalLoan;

    /**
     * Create a new action instance.
     *
     * @param Request $request
     * @param Loan    $loan
     */
    public function __construct(Request $request, Loan $loan)
    {
        $this->request = $request;
        $this->originalLoan = $loan;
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
        // create loan
        $loanRestructure = AddLoanAction::run($this->request);

        // update existing loan to flag it as restructured
        $this->originalLoan->forceFill([
            'restructured_by' => $this->request->user()->id,
            'restructured_at' => Carbon::now(),
            'status'          => Loan::RESTRUCTURED,
        ])->save();

        $loanRestructure->parent_loan_id = $this->originalLoan->id;

        $loanRestructure->save();

        return $loanRestructure;
    }
}
