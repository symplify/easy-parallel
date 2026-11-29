<?php

declare(strict_types=1);

namespace Symplify\EasyParallel\Tests\ValueObject;

use PHPUnit\Framework\TestCase;
use React\EventLoop\Loop;
use Symplify\EasyParallel\ValueObject\ParallelProcess;

final class ParallelProcessTest extends TestCase
{
    public function testQuitBeforeStart(): void
    {
        $parallelProcess = new ParallelProcess('php -v', Loop::get(), 10);
        $parallelProcess->quit();

        $this->addToAssertionCount(1);
    }

    public function testQuitBeforeBindConnection(): void
    {
        $command = escapeshellarg(PHP_BINARY) . ' -r "sleep(5);"';
        $parallelProcess = new ParallelProcess($command, Loop::get(), 10);
        $parallelProcess->start(static function (): void {
        }, static function (): void {
        }, static function (): void {
        });

        $parallelProcess->quit();

        $this->addToAssertionCount(1);
    }
}
