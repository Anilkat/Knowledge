<?php

namespace App\Jobs;

use App\Services\AIService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;

class GenerateBookRecommendations implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 60;

    public function __construct(
        protected int $userId,
        protected array $interests,
        protected array $books,
        protected array $borrowHistory,
    ) {
    }

    public function handle(AIService $aiService): void
    {
        $recommendations = $aiService->recommendBooks(
            $this->userId,
            $this->interests,
            $this->books,
            $this->borrowHistory
        );

        Cache::put("recommendations:books:{$this->userId}", $recommendations, now()->addHours(6));
    }
}
