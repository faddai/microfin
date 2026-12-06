<?php

use App\Entities\Loan;
use App\Entities\Permission;
use App\Entities\User;
use App\Events\LoanApprovedEvent;
use App\Events\LoanCreatedEvent;
use App\Actions\AddLoanAction;
use App\Actions\ApproveLoanAction;
use Tests\TestCase;

class ApproveLoanActionTest extends TestCase
{
    public function test_that_authenticated_user_loan_approval_permission()
    {
        $this->setAuthenticatedUserForRequest(Permission::APPROVE_LOAN);

        self::assertTrue($this->request->user()->can(Permission::APPROVE_LOAN));
    }

    public function test_able_to_approve_loan()
    {
        $this->expectsEvents([LoanCreatedEvent::class]);

        $this->setAuthenticatedUserForRequest(Permission::APPROVE_LOAN);

        $this->request->merge(Loan::factory()->make()->toArray());

        $loan = AddLoanAction::run($this->request);

        $this->expectsEvents(LoanApprovedEvent::class);

        ApproveLoanAction::run($this->request, $loan);

        self::assertNotNull($loan->approver_id);
        self::assertNotNull($loan->maturity_date);
        self::assertNotNull($loan->approved_at);
        self::assertInstanceOf(User::class, $loan->approvedBy);
    }
}
