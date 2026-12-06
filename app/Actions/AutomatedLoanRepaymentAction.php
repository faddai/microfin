<?php

namespace App\Actions;

use App\Entities\LoanRepayment;
use App\Events\LoanRepaymentDeductedEvent;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class AutomatedLoanRepaymentAction
{
    /**
     * @var Carbon|null
     */
    private $dueDate;

    /**
     * AutomatedLoanRepaymentAction constructor.
     *
     * @param Carbon|null $dueDate
     */
    public function __construct(Carbon $dueDate = null)
    {
        $this->dueDate = $dueDate ?? Carbon::today();
    }

    /**
     * Run the action.
     */
    public static function run(Carbon $dueDate = null)
    {
        return (new static($dueDate))->execute();
    }

    /**
     * Execute the action.
     *
     * @throws \App\Exceptions\InsufficientAccountBalanceException
     *
     * @return mixed
     */
    public function execute()
    {
        logger('Execute loan repayment job', [
            'dueDate'         => $this->dueDate->format('d/m/Y'),
            'repaymentsCount' => $this->getLoanRepaymentsDue()->count(),
        ]);

        return DB::transaction(function () {
            return $this->getLoanRepaymentsDue()->chunk(30, function (Collection $repayments) {
                return $repayments->each(function (LoanRepayment $repayment) {
                    $repaymentBeforeDeduction = $repayment->replicate();

                    $repayment->loan->isDisbursed() &&
                    $repayment->deductFromClientAccountBalance();

                    // post a ledger transaction of whatever amount was deducted
                    event(new LoanRepaymentDeductedEvent($repaymentBeforeDeduction, $repayment));
                });
            });
        });
    }

    /**
     * @return Builder
     */
    private function getLoanRepaymentsDue(): Builder
    {
        return LoanRepayment::getLoanRepaymentsDue($this->dueDate);
    }
}
