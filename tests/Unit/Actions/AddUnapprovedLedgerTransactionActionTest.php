<?php

use App\Entities\Accounting\LedgerEntry;
use App\Entities\Accounting\UnapprovedLedgerTransaction;
use App\Actions\AddUnapprovedLedgerTransactionAction;
use Tests\TestCase;

class AddUnapprovedLedgerTransactionActionTest extends TestCase
{
    public function test_can_add_an_unapproved_ledger_transaction()
    {
        $this->setAuthenticatedUserForRequest();

        $entries = [
            LedgerEntry::factory()->make(['cr' => 1000])->toArray(),
            LedgerEntry::factory()->make(['dr' => 1000])->toArray(),
        ];

        $this->request->merge(compact('entries'));

        $transaction = AddUnapprovedLedgerTransactionAction::run($this->request);

        self::assertInstanceOf(UnapprovedLedgerTransaction::class, $transaction);
    }
}
