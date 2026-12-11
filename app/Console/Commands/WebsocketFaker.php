<?php

namespace App\Console\Commands;

use App\Muck\MuckDatabaseFaker;
use Illuminate\Console\Command;
use Symfony\Component\Process\Process;

class WebsocketFaker extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'websocket:serve';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Hosts a websocket to fake the muck, intended for client testing during development.';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $this->comment('Launching the server in node.');

        $process = new Process(['node', 'index.mjs'], app_path() . '/Console/Websocket-Faker/', [
            'MUCK_DATABASE' => json_encode(MuckDatabaseFaker::getDatabase())
        ]);
        $process->setTimeout(null);
        $process->run(function ($type, $buffer): void {
            $buffer = rtrim($buffer, "\n");
            if (Process::ERR === $type) {
                $this->error($buffer);
            } else {
                $this->info($buffer);
            }
        });

    }
}
