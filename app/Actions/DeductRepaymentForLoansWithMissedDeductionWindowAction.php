<?php

namespace App\Actions;

use App\Entities\LoanRepayment;
use App\Traits\GetDueRepaymentsTrait;

/**
 * Handles the deduction of repayments that are due but the repayment
 * amount hasn't been deducted yet. Possibly, due to the unavailability
 * of the app at the scheduled date to automatically deduct repayment.
 *
 * Class DeductRepaymentForLoansWithMissedDeductionWindowAction
 */
class DeductRepaymentForLoansWithMissedDeductionWindowAction
{
    /**
     * Run the action.
     */
    public static function run()
    {
        return (new static())->execute();
    }

    use GetDueRepaymentsTrait;
    /**
     * Handle the event.
     *
     * @return void
     */
    public function execute()
    {
        $this->getRepayments(function (LoanRepayment $repayment) {
            return $repayment->isDue() && $repayment->status === null;
        })->each(function (LoanRepayment $repayment) {
            AutomatedLoanRepaymentAction::run($repayment->due_date);
        });
    }
}
