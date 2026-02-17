<?php

namespace Enuenan\FontAwesomeBlade\Commands;

use Illuminate\Console\Command;

class FontAwesomeBladeCommand extends Command
{
    public $signature = 'font-awesome-blade';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}
