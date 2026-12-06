<?php

namespace App\Actions;

use App\Entities\User;
use App\Notifications\NewUserAccountCreatedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AddUserAction
{
    /**
     * @var Request
     */
    private $request;

    /**
     * @var User
     */
    private $user;

    /**
     * @var bool
     */
    private $sendEmailNotification;

    /**
     * @var bool
     */
    private $isANewUser;

    /**
     * Create a new action instance.
     *
     * @param Request $request
     * @param User    $user
     * @param bool    $sendEmailNotification
     */
    public function __construct(Request $request, User $user = null, $sendEmailNotification = true)
    {
        $this->request = $request;
        $this->isANewUser = $user === null;
        $this->user = $user ?? new User();
        $this->sendEmailNotification = $sendEmailNotification;
    }

    /**
     * Run the action.
     */
    public static function run(Request $request, User $user = null, $sendEmailNotification = true)
    {
        return (new static($request, $user, $sendEmailNotification))->execute();
    }

    /**
     * Execute the action.
     *
     *
     * @return mixed
     */
    public function execute()
    {
        return $this->addOrUpdateUser();
    }

    /**
     * @return mixed
     */
    private function addOrUpdateUser()
    {
        return DB::transaction(function () {
            foreach ($this->user->getFillable() as $fillable) {
                if ($this->request->filled($fillable)) {
                    $this->user->{$fillable} = $this->request->get($fillable);
                }
            }

            $this->user->save();

            if ($this->request->filled('roles')) {
                $this->user->syncRoles($this->request->get('roles'));
            }

            cache()->forget('users'); // bust users from cache

            // fire a password reset email to newly created user except indicated otherwise
            if ($this->isANewUser && $this->sendEmailNotification) {
                $this->user->notify(new NewUserAccountCreatedNotification($this->user));
            }

            return $this->user;
        });
    }
}
