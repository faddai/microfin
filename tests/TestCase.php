<?php

/**
 * Author: Francis Addai <me@faddai.com>
 * Date: 15/10/2016
 * Time: 23:14.
 */

namespace Tests;

use App\Entities\Loan;
use App\Entities\Permission;
use App\Entities\Role;
use App\Entities\User;
use App\Jobs\ApproveLoanJob;
use App\Jobs\DisburseLoanJob;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Str;

abstract class TestCase extends BaseTestCase
{
    use DispatchesJobs, CreatesApplication;

    /**
     * @var Request
     */
    protected $request;

    /**
     * Events that expectsEvents() requires to be dispatched by the test.
     *
     * @var array
     */
    protected $expectedEvents = [];

    /**
     * Events that doesntExpectEvents() requires NOT to be dispatched.
     *
     * @var array
     */
    protected $unexpectedEvents = [];

    public function setUp(): void
    {
        parent::setUp();

        $this->request = new Request();

        $this->runMigrationsAndSeed();
    }

    public function tearDown(): void
    {
        foreach ($this->expectedEvents as $event) {
            Event::assertDispatched($event);
        }

        foreach ($this->unexpectedEvents as $event) {
            Event::assertNotDispatched($event);
        }

        $this->expectedEvents = [];
        $this->unexpectedEvents = [];
        $this->eventsFaked = false;

        parent::tearDown();
    }

    /**
     * Dispatch a job synchronously and return its handle() result.
     *
     * Laravel 10 removed DispatchesJobs::dispatchNow(); dispatchSync()
     * routes ShouldQueue jobs through the sync queue and returns the
     * queue push result (an int) instead of the job's return value.
     * This restores the old behaviour for jobs whose return value the
     * caller needs (e.g. AddLedgerTransactionJob).
     */
    protected function dispatchNow($job)
    {
        return app(\Illuminate\Contracts\Bus\Dispatcher::class)->dispatchNow($job);
    }

    /**
     * Whether Event::fake() has been installed for this test.
     *
     * @var bool
     */
    protected $eventsFaked = false;

    /**
     * Fake all events for this test (matching the old expectsEvents
     * behaviour, where unlisted events were swallowed and their
     * listeners never ran).
     */
    protected function fakeEvents()
    {
        if (!$this->eventsFaked) {
            Event::fake();

            $this->eventsFaked = true;
        }
    }

    /**
     * Expect the given event(s) to be dispatched during the test.
     *
     * Laravel removed expectsEvents() in version 10; this restores the
     * same behaviour with Event::fake() plus an assertion in tearDown().
     *
     * @param string|array $events
     */
    protected function expectsEvents($events)
    {
        $this->expectedEvents = array_merge($this->expectedEvents, (array) $events);

        $this->fakeEvents();
    }

    /**
     * Expect the given event(s) NOT to be dispatched during the test.
     *
     * Laravel removed doesntExpectEvents() in version 10 alongside
     * expectsEvents(); this restores it the same way.
     *
     * @param string|array $events
     */
    protected function doesntExpectEvents($events)
    {
        $this->unexpectedEvents = array_merge($this->unexpectedEvents, (array) $events);

        $this->fakeEvents();
    }

    /**
     * Run migrations together with seeding.
     */
    private function runMigrationsAndSeed()
    {
        if (env('DB_DATABASE') === ':memory:') {
            $this->artisan('migrate', ['--seed' => true]);
        }
    }

    /**
     * @param $objectInstance
     * @param $methodName
     * @param array $parameters
     *
     * @return mixed
     */
    public function callPrivateMethod(&$objectInstance, $methodName, $parameters = [])
    {
        $method = (new \ReflectionClass(get_class($objectInstance)))->getMethod($methodName);

        $method->setAccessible(true);

        return $method->invokeArgs($objectInstance, $parameters);
    }

    /**
     * @param null $permission
     *
     * @return Request
     */
    public function setAuthenticatedUserForRequest($permission = null)
    {
        return $this->request->setUserResolver(function () use ($permission) {
            $user = $this->createUserWithARole(Role::CASHIER);

            if ($permission) {
                $permission = Permission::firstOrCreate(['name' => $permission])->id;

                $user->roles->first()->permissions()->sync([$permission]);
            }

            return $user;
        });
    }

    /**
     * @param $role
     * @param int   $count
     * @param array $data
     *
     * @return User|Collection
     */
    protected function createUserWithARole($role, $count = 1, array $data = [])
    {
        $role = Role::firstOrCreate(['name' => Str::slug($role)]);

        if ($count > 1) {
            return User::factory()->count($count)->create($data)
                ->each(function (User $user) use ($role) {
                    return $user->addRole($role);
                });
        }

        return User::factory()->create($data)->addRole($role);
    }

    /**
     * @param Loan    $loan
     * @param Request $request
     *
     * @return mixed
     */
    protected function approveAndDisburseLoan(Loan $loan, Request $request = null)
    {
        $request = $request ?? $this->request;

        !$request->user() && $this->setAuthenticatedUserForRequest();

        return $this->dispatchSync(new DisburseLoanJob($request, $this->dispatchSync(new ApproveLoanJob($request, $loan))));
    }

    /**
     * test should not break when run on weekends.
     */
    public function addWeekdayToCarbonNowOnWeekend()
    {
        if (Carbon::now()->isWeekend()) {
            Carbon::setTestNow(Carbon::now()->addWeekday());
        }
    }
}
