<?php

declare(strict_types=1);

namespace WyriHaximus\React\PHPStan\EventLoop;

use PHPStan\Type\NeverType;
use PHPStan\Type\ObjectType;
use PHPStan\Type\Type;

final readonly class LoopInterfaceType
{
    private const string LOOP_INTERFACE = 'React\EventLoop\LoopInterface';

    public static function accepts(Type $type): bool
    {
        // Never is a subtype of every type, so without this a value PHPStan proves unreachable would read as a loop.
        if ($type instanceof NeverType) {
            return false;
        }

        return (new ObjectType(self::LOOP_INTERFACE))->isSuperTypeOf($type)->yes();
    }
}
