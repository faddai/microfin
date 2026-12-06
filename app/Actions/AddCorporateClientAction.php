<?php

namespace App\Actions;

use App\Entities\CorporateClient;
use Illuminate\Http\Request;

class AddCorporateClientAction
{
    /**
     * @var Request
     */
    private $request;

    /**
     * @var CorporateClient
     */
    private $client;

    /**
     * Create a new action instance.
     *
     * @param Request         $request
     * @param CorporateClient $client
     */
    public function __construct(Request $request, CorporateClient $client = null)
    {
        $this->request = $request;

        $this->client = null === $client ? new CorporateClient() : $client;
    }

    /**
     * Run the action.
     */
    public static function run(Request $request, CorporateClient $client = null)
    {
        return (new static($request, $client))->execute();
    }

    /**
     * Execute the action.
     *
     * @return CorporateClient
     */
    public function execute()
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
