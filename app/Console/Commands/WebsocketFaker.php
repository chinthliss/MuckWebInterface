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
    public function handle(): int
    {
        $fakerPath = base_path('node_modules/@muckwebinterface/websocket-faker');
        if (! is_file($fakerPath.'/dist/index.js')) {
            $this->error('Websocket faker is not installed. If this is a development environment, run `npm install` to install development dependencies.');

            return self::FAILURE;
        }

        $this->comment('Launching the server in node.');

        $process = new Process(['node', './dist/index.js'], $fakerPath, [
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

        return self::SUCCESS;
    }
}
