<?php

namespace App\Actions;

use App\Entities\Zone;
use Illuminate\Http\Request;

class AddZoneAction
{
    /**
     * @var Request
     */
    private $request;

    /**
     * @var Zone
     */
    private $zone;

    /**
     * Create a new action instance.
     *
     * @param Request $request
     * @param Zone    $zone
     */
    public function __construct(Request $request, Zone $zone = null)
    {
        $this->request = $request;
        $this->zone = $zone;
    }

    /**
     * Run the action.
     */
    public static function run(Request $request, Zone $zone = null)
    {
        return (new static($request, $zone))->execute();
    }

    /**
     * Execute the action.
     *
     * @return Zone
     */
    public function execute()
    {
        if (!is_null($this->zone)) {
            $this->zone->update(['name' => $this->request->get('name')]);

            $loan = $this->zone;
        } else {
            $loan = Zone::create(['name' => $this->request->get('name')]);
        }

        cache()->forget('zones');

        return $loan;
    }
}
