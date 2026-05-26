<?php

namespace App\Console\Commands;

use App\Models\Article;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ArticlesReportCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'articles:report';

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
        
   $report = Article::selectRaw('user_id, count(*) as total')
    ->whereMonth('created_at', now()->month)
    ->groupBy('user_id')
    ->with('user')
    ->get();

foreach ($report as $item) {
    $line = "Author: {$item->user->name} - Articles: {$item->total}";

    Log::info($line);
    $this->info($line);
}}
}
