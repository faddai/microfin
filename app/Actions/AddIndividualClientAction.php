<?php

namespace App\Actions;

use App\Entities\IndividualClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AddIndividualClientAction
{
    /**
     * @var Request
     */
    private $request;

    /**
     * @var IndividualClient
     */
    private $client;

    /**
     * Create a new action instance.
     *
     * @param Request          $request
     * @param IndividualClient $client
     */
    public function __construct(Request $request, IndividualClient $client = null)
    {
        $this->request = $request;
        $this->client = null === $client ? new IndividualClient() : $client;
    }

    /**
     * Run the action.
     */
    public static function run(Request $request, IndividualClient $client = null)
    {
        return (new static($request, $client))->execute();
    }

    /**
     * Execute the action.
     *
     * @return IndividualClient
     */
    public function execute()
    {
        return DB::transaction(function () {
            return $this->saveOrUpdateIndividualClient();
        });
    }

    /**
     * @return IndividualClient
     */
    private function saveOrUpdateIndividualClient()
    {
        foreach ($this->client->getFillable() as $fillable) {
            if ($this->request->filled($fillable)) {
                $this->client->{$fillable} = $this->request->get($fillable);
            }
        }

        $this->client->save();

        return $this->client;
    }
}
