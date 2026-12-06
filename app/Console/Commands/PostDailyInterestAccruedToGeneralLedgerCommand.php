<?php
/**
 * Author: Francis Addai <me@faddai.com>
 * Date: 27/02/2017
 * Time: 16:31.
 */

namespace App\Console\Commands;

use App\Actions\PostDailyInterestAccruedToGeneralLedgerAction;
use Carbon\Carbon;
use Illuminate\Console\Command;

class PostDailyInterestAccruedToGeneralLedgerCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'microfin:accrue-daily-interest {date?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Accrues loan interests daily and posted to designated ledgers';

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $date = $this->argument('date') ?? Carbon::today();

        $this->info('Posting accrued daily interest');

        $processed = PostDailyInterestAccruedToGeneralLedgerAction::run($date);

        $this->info('Total loans processed: '.$processed);
    }
}
