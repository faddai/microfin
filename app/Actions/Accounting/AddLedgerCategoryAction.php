<?php

namespace App\Actions\Accounting;

use App\Entities\Accounting\LedgerCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AddLedgerCategoryAction
{
    /**
     * @var Request
     */
    private $request;

    /**
     * @var LedgerCategory
     */
    private $category;

    /**
     * Create a new action instance.
     *
     * @param Request        $request
     * @param LedgerCategory $category
     */
    public function __construct(Request $request, LedgerCategory $category = null)
    {
        $this->request = $request;
        $this->category = $category ?? new LedgerCategory();
    }

    /**
     * Run the action.
     */
    public static function run(Request $request, LedgerCategory $category = null)
    {
        return (new static($request, $category))->execute();
    }

    /**
     * Execute the action.
     *
     * @return LedgerCategory
     */
    public function execute()
    {
        return DB::transaction(function () {
            return $this->addOrUpdateLedgerCategory();
        });
    }

    private function addOrUpdateLedgerCategory()
    {
        foreach ($this->category->getFillable() as $fillable) {
            if ($this->request->has($fillable)) {
                $this->category->{$fillable} = $this->request->get($fillable);
            }
        }

        $this->category->save();

        return $this->category;
    }
}
