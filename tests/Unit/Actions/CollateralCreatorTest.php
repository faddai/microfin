<?php

use App\Entities\Collateral;
use App\Entities\Loan;
use App\Actions\CollateralCreator;
use Tests\TestCase;

class CollateralCreatorTest extends TestCase
{
    public function test_add_a_single_collateral_to_a_loan()
    {
        $loan = Loan::factory()->create();

        $this->request->merge(['market_value' => 300, 'label' => 'Mobile Phone']);

        $collateral = CollateralCreator::run($this->request, $loan);

        self::assertInstanceOf(Collateral::class, $collateral);
        self::assertEquals(300, $collateral->value());
        self::assertEquals('Mobile Phone', $collateral->label);
        self::assertCount(1, $loan->fresh()->collaterals);
    }

    public function test_update_collateral()
    {
        $loan = Loan::factory()->create();

        $this->request->merge([
            'market_value' => 300, 'label' => 'Mobile Phone',
        ]);

        $collateral = CollateralCreator::run($this->request, $loan);

        $this->request->merge([
            'collateral_id' => $collateral->id,
            'label'         => 'Digital Camera',
            'market_value'  => 600,
        ]);

        $updatedCollateral = CollateralCreator::run($this->request, $loan);

        self::assertInstanceOf(Collateral::class, $updatedCollateral);
        self::assertEquals(600, $updatedCollateral->value());
        self::assertNotEquals('Mobile Phone', $updatedCollateral->label);
        self::assertCount(1, $loan->fresh()->collaterals);
    }
}
