<?php

namespace App\Actions;

use App\Exceptions\NoDataAvailableForExportException;
use Illuminate\Support\Collection;
use League\Csv\Writer;
use Ramsey\Uuid\Uuid;

class ExportDataToCsvAction
{
    /**
     * @var Collection
     */
    private $data;
    /**
     * @var null
     */
    private $filename;

    /**
     * Create a new action instance.
     *
     * @param Collection $data
     * @param null       $filename
     */
    public function __construct(Collection $data, $filename = null)
    {
        $this->data = $data;
        $this->filename = $filename ? sprintf('%s.csv', $filename) : sprintf('%s.csv', str_replace('-', '', Uuid::uuid4()->toString()));
    }

    /**
     * Run the action.
     */
    public static function run(Collection $data, $filename = null)
    {
        return (new static($data, $filename))->execute();
    }

    /**
     * Execute the action.
     *
     * @throws \Exception
     *
     * @return void
     */
    public function execute()
    {
        if (!$this->data->count()) {
            throw new NoDataAvailableForExportException();
        }

        $writer = Writer::createFromFileObject(new \SplTempFileObject());

        $meta = $this->data->meta ?? collect();

        // write meta information
        if ($meta->count()) {
            $writer->insertAll(
                $meta->map(function ($value, $key) {
                    return sprintf('%s, %s', $key, $value);
                })
                ->prepend(' ')
                ->prepend('"'.config('app.address').'"')
                ->prepend(config('app.company'))
                ->push(' ') // insert a blank line
                ->toArray()
            );
        }

        $this->data->prepend(array_keys($this->data->first()));

        $writer->insertAll($this->data)->output($this->filename);

        // Without immediately exiting, the output of $writer->output, an integer representing the number of characters
        // written, is appended as the last row of the CSV
        die();
    }
}
