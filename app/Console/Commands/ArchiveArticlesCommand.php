<?php

namespace App\Console\Commands;

use App\Models\Article;
use Illuminate\Console\Command;

class ArchiveArticlesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
     protected $signature = 'articles:archive {days?}';

    protected $description = 'Archive old articles';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $days = $this->argument('days') ?? 30;

    $count = Article::where('status', 'published')
        ->where('published_at', '<', now()->subDays($days))
        ->update(['status' => 'archived']);

    $this->info("$count articles archived successfully");
    }
}
