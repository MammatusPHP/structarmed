<?php

declare(strict_types=1);

namespace App\Application;

use DI\Attribute\Inject;
use Mammatus\Kubernetes\Attributes\SplitOut;
use Mammatus\Queue\Attributes\Consumer;
use Mammatus\Queue\Contracts\Worker;
use OpenTelemetry\API\Instrumentation\WithSpan;
use Psr\Log\LoggerInterface;
use WyriHaximus\PSR3\ContextLogger\ContextLogger;

#[Consumer('prepare', 'prepare', PrepareBuild::class, 8)]
#[SplitOut]
final readonly class BuildPreparer implements Worker
{
    public function __construct(#[Inject('logger')] private LoggerInterface $logger)
    {
    }

    #[WithSpan]
    public function handle(PrepareBuild $work): void
    {
        new ContextLogger($this->logger, ['hash' => $work->build->hash->value])->info('Preparing');
    }
}
