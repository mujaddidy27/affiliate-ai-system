<?php

namespace App\Jobs;

use App\Models\ContentGeneration;
use App\Services\ContentScriptGenerator;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

class GenerateProductContentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 120;

    public function __construct(public readonly int $contentGenerationId) {}

    /**
     * @return array<int, int>
     */
    public function backoff(): array
    {
        return [10, 30, 60];
    }

    public function handle(ContentScriptGenerator $generator): void
    {
        $generation = ContentGeneration::find($this->contentGenerationId);

        if (! $generation) {
            return;
        }

        $generator->handle($generation);
    }

    public function failed(Throwable $exception): void
    {
        ContentGeneration::whereKey($this->contentGenerationId)->update([
            'status' => 'failed',
            'error_log' => mb_substr($exception->getMessage(), 0, 65000),
        ]);
    }
}