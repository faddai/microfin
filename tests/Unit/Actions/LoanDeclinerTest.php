<?php

use App\Entities\Loan;
use App\Actions\LoanCreator;
use App\Actions\LoanDecliner;
use Tests\TestCase;

class LoanDeclinerTest extends TestCase
{
    public function test_loan_can_be_declined()
    {
        $this->setAuthenticatedUserForRequest();

        $this->request->merge(Loan::factory()->make()->toArray());

        $loan = LoanCreator::run($this->request);

        LoanDecliner::run($this->request, $loan);

        $loan = $loan->fresh();

        self::assertEquals(Loan::DECLINED, $loan->status);
        self::assertNotNull($loan->declined_by);
        self::assertNotNull($loan->declined_at);
    }
}
