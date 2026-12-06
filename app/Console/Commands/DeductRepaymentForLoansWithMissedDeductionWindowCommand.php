<?php

namespace App\Console\Commands;

use App\Actions\DeductRepaymentForLoansWithMissedDeductionWindowAction;
use Illuminate\Console\Command;

class DeductRepaymentForLoansWithMissedDeductionWindowCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'microfin:recalibrate-missed-deductions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Goes through repayments to attempt to do deductions for those that might have missed their repayment window';

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        DeductRepaymentForLoansWithMissedDeductionWindowAction::run();

        $this->info('Deductions have finished processing');
    }
}
