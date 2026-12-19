<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Repositories\ProgramRepository;
use App\Models\Program;
use Redis;

class RedisSetHardsets extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cache-hardsets {program_id=0}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Stores Hardsets of specified/all programs into redis';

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
     *
     * @return mixed
     */
    public function handle()
    {
        $prog_id = $this->argument('program_id');
        if($prog_id) {
            $prog = Program::findOrFail($prog_id);
            $this->cacheHardsets($prog);
        }
        else {
            $programs = Program::all();
            foreach ($programs as $key => $prog) {
                $this->cacheHardsets($prog);
            }
            $this->info('Hardsets for all programs cached into redis');
        }
    }

    public function cacheHardsets(Program $prog) {
        $volArr = ProgramRepository::muscleVolArr($prog);
        Redis::hmset('program:' . $prog->id, ['hardsets' => json_encode($volArr)]);
            $this->info("Hardsets for program $prog->name cached into redis");
    }
}
