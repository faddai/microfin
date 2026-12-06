<?php
/**
 * Author: Francis Addai <me@faddai.com>
 * Date: 01/03/2017
 * Time: 06:10.
 */

namespace App\Queries;

use Illuminate\Http\Request;

class GetLedgerEntriesQuery
{
    // NOTE: carried over from GetLedgerEntriesJob, which had no
    // handle() and no call sites. Kept as-is pending a decision
    // on whether to implement it or delete it (see issue #35).

    /**
     * @var Request
     */
    private $request;

    /**
     * GetLedgerEntriesQuery constructor.
     *
     * @param Request $request
     */
    public function __construct(Request $request)
    {
        $this->request = $request;
    }
}
