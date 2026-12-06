<?php

use App\Entities\Loan;
use App\Actions\AddLoanAction;
use App\Actions\DeclineLoanAction;
use Tests\TestCase;

class DeclineLoanActionTest extends TestCase
{
    public function test_loan_can_be_declined()
    {
        $this->setAuthenticatedUserForRequest();

        $this->request->merge(Loan::factory()->make()->toArray());

        $loan = AddLoanAction::run($this->request);

        DeclineLoanAction::run($this->request, $loan);

        $loan = $loan->fresh();

        self::assertEquals(Loan::DECLINED, $loan->status);
        self::assertNotNull($loan->declined_by);
        self::assertNotNull($loan->declined_at);
    }
}
