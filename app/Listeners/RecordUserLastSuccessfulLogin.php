<?php

namespace App\Listeners;

use App\Actions\AddUserAction;
use Carbon\Carbon;
use Illuminate\Auth\Events\Login;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Http\Request;
use Illuminate\Queue\InteractsWithQueue;

class RecordUserLastSuccessfulLogin implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     *
     * @param Login $event
     */
    public function handle(Login $event)
    {
        AddUserAction::run(new Request(['last_login' => Carbon::now()]), $event->user);
    }
}
