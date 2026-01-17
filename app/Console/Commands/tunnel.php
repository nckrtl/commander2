<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Process\Process;

class tunnel extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:tunnel';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $command = 'nohup ssh -N -L 8000:localhost:8000 tip-backbone >/dev/null 2>&1';

        // Using an array for the command, separating each part
        $process = Process::fromShellCommandline($command);

        $process->start();

        ray($process->isSuccessful());

        $this->info($process->getPid() + 1);

        // sleep(10);

        // $this->info()
    }
}
