<?php

use App\Entities\Guarantor;
use App\Entities\Loan;
use App\Actions\AddGuarantorAction;
use Tests\TestCase;

class AddGuarantorActionTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();

        $this->setGuarantorDetails();
    }

    public function test_add_guarantor()
    {
        $loan = Loan::factory()->create();

        $guarantor = AddGuarantorAction::run($this->request, $loan);

        self::assertInstanceOf(Guarantor::class, $guarantor);
        self::assertEquals($this->request->name, $guarantor->name);
    }

        public function test_should_fail_to_add_guarantor()
    {
        $this->expectException(\Symfony\Component\HttpKernel\Exception\BadRequestHttpException::class);
        $this->request->replace(['name' => '']);

        $loan = Loan::factory()->create();

        AddGuarantorAction::run($this->request, $loan);
    }

    public function test_update_guarantor()
    {
        $loan = Loan::factory()->create();

        $guarantor = AddGuarantorAction::run($this->request, $loan);

        self::assertInstanceOf(Guarantor::class, $guarantor);
        self::assertEquals($this->request->name, $guarantor->name);

        $this->request->merge([
            'guarantor_id' => $guarantor->id,
            'years_known'  => 30,
            'job_title'    => 'Web Developer',
        ]);

        $updatedGuarantor = AddGuarantorAction::run($this->request, $loan);

        self::assertInstanceOf(Guarantor::class, $updatedGuarantor);
        self::assertEquals('Web Developer', $updatedGuarantor->job_title);
        self::assertEquals(30, $updatedGuarantor->years_known);
    }

    private function setGuarantorDetails()
    {
        $this->request->merge([
            'name'                => 'Jacob Danso',
            'work_phone'          => faker()->phoneNumber,
            'personal_phone'      => faker()->phoneNumber,
            'employer'            => faker()->company,
            'job_title'           => faker()->jobTitle,
            'years_known'         => random_int(3, 40),
            'email'               => 'jacob@example.com',
            'residential_address' => faker()->address,
        ]);
    }
}
