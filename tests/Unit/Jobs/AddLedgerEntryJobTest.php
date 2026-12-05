<?php

use App\Entities\Accounting\LedgerEntry;
use App\Jobs\AddLedgerEntryJob;
use Ramsey\Uuid\Uuid;
use Tests\TestCase;

class AddLedgerEntryJobTest extends TestCase
{
        public function test_can_throw_exception_for_attempting_to_add_entry_for_an_unspecified_transaction()
    {
        $this->expectException(\App\Exceptions\LedgerEntryException::class);
        $this->request->merge(LedgerEntry::factory()->make()->toArray());

        $this->dispatchSync(new AddLedgerEntryJob($this->request));
    }

        public function test_can_throw_exception_for_attempting_to_add_entry_for_an_invalid_transaction()
    {
        $this->expectException(\App\Exceptions\LedgerEntryException::class);
        $this->request->merge(['transaction_id' => 'skjsd']);

        $this->request->merge(LedgerEntry::factory()->make()->toArray());

        $this->dispatchSync(new AddLedgerEntryJob($this->request));
    }

    public function test_save_a_valid_entry()
    {
        $this->request->merge(['transaction_id' => Uuid::uuid4()->toString()]);

        $this->request->merge(LedgerEntry::factory()->make(['cr' => 20])->toArray());

        $entry = $this->dispatchSync(new AddLedgerEntryJob($this->request));

        self::assertInstanceOf(LedgerEntry::class, $entry);
        self::assertEquals(0, $entry->dr);
        self::assertEquals(20, $entry->cr);
    }
}
