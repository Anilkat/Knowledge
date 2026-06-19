<?php

namespace App\Jobs;

use App\Services\AIService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;

class GeneratePaperRecommendations implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 60;

    public function __construct(
        protected int $userId,
        protected string $dept,
        protected array $papers,
        protected array $downloads,
    ) {
    }

    public function handle(AIService $aiService): void
    {
        $recommendations = $aiService->recommendPapers(
            $this->userId,
            $this->dept,
            $this->papers,
            $this->downloads
        );

        Cache::put("recommendations:papers:{$this->userId}", $recommendations, now()->addHours(6));
    }
}
