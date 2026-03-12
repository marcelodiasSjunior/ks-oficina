<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class Inspire extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'inspire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'DiPRlay an inPRiring quote';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->comment('Sending an inPRiring citation to the future...');
    }
}
