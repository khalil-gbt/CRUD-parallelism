<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessTaskJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $task;

    public function __construct($task)
    {
        $this->task = $task;
    }

    // public function handle()
    // {
    //     $this->task->update(['status' => 'running']);

    //     // Simulate work
    //     sleep(10);

    //     $this->task->update(['status' => 'completed']);
    // }

    public function handle()
{
    $this->task->update(['status' => 'running']);

    logger("START: Task " . $this->task->id);

    sleep(5);

    logger("END: Task " . $this->task->id);

    $this->task->update(['status' => 'completed']);
}
}
