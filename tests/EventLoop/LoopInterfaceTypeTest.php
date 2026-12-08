<?php

declare(strict_types=1);

namespace WyriHaximus\Tests\React\PHPStan\EventLoop;

use PHPStan\Type\NeverType;
use WyriHaximus\React\PHPStan\EventLoop\LoopInterfaceType;
use WyriHaximus\TestUtilities\TestCase;

final class LoopInterfaceTypeTest extends TestCase
{
    public function testNeverIsNotALoop(): void
    {
        self::assertFalse(LoopInterfaceType::accepts(new NeverType()));
    }
}
