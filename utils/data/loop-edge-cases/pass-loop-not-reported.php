<?php // phpcs:disable

declare(strict_types=1);

final class NotALoop
{
    public static function get(): self
    {
        return new self();
    }
}

function acceptLoop(object $loop): void
{
}

acceptLoop(NotALoop::get());

$notLoop = new NotALoop();
acceptLoop($notLoop);

acceptLoop(new NotALoop());

$items = [NotALoop::get(), new NotALoop()];
acceptLoop(...$items);

$partial = acceptLoop(...);

function passNever(int $value): mixed
{
    // PHPStan types $value as never in the default arm, which is still analysed.
    return match (true) {
        is_int($value) => null,
        default => acceptLoop($value),
    };
}
