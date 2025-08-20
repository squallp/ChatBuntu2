<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Message;
use Carbon\Carbon;

class DeleteOldMessages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'messages:delete-old';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete messages older than 12 hours';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        Message::where('created_at', '<', Carbon::now()->subHours(12))->delete();
        $this->info('Old messages deleted successfully.');
        return Command::SUCCESS;
    }
}
