<?php

namespace App\Actions;

use App\Entities\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AddBranchAction
{
    /**
     * @var Request
     */
    private $request;

    /**
     * @var Branch
     */
    private $branch;

    /**
     * Create a new action instance.
     *
     * @param Request $request
     * @param Branch  $branch
     */
    public function __construct(Request $request, Branch $branch = null)
    {
        $this->request = $request;
        $this->branch = $branch;
    }

    /**
     * Run the action.
     */
    public static function run(Request $request, Branch $branch = null)
    {
        return (new static($request, $branch))->execute();
    }

    /**
     * Execute the action.
     *
     * @return void
     */
    public function execute()
    {
        $this->addOrUpdateBranch();
    }

    /**
     * @return mixed
     */
    private function addOrUpdateBranch()
    {
        return DB::transaction(function () {
            $branch = $this->branch ?: new Branch();

            foreach ($branch->getFillable() as $fillable) {
                if ($this->request->has($fillable)) {
                    $branch->{$fillable} = $this->request->get($fillable);
                }
            }

            $branch->save();

            cache()->forget('branches');

            return $branch;
        });
    }
}
