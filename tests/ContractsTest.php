<?php

namespace BrightNucleus\Contract\Tests;

use BrightNucleus\Contract\Enqueueable;
use BrightNucleus\Contract\Registerable;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

final class ContractsTest extends TestCase
{
    public function testEnqueueable(): void
    {
        $asset = new class implements Enqueueable {
            public array $calls = [];

            public function enqueue($args = null)
            {
                $this->calls[] = $args;
            }
        };

        $asset->enqueue();
        $asset->enqueue(null);
        $asset->enqueue(args: ['handle' => 'example']);
        self::assertSame([null, null, ['handle' => 'example']], $asset->calls);
    }

    public function testRegisterable(): void
    {
        $asset = new class implements Registerable {
            public array $calls = [];

            public function register($args = null)
            {
                $this->calls[] = $args;
            }
        };

        $context = new \stdClass();
        $asset->register();
        $asset->register(null);
        $asset->register(args: $context);
        self::assertSame([null, null, $context], $asset->calls);
    }

    /**
     * @dataProvider contracts
     * @param class-string $interface
     */
    public function testPublicSignature(string $interface, string $method): void
    {
        $contract = new ReflectionClass($interface);
        self::assertTrue($contract->isInterface());
        self::assertCount(1, $contract->getMethods());
        $operation = $contract->getMethod($method);
        self::assertTrue($operation->isPublic());
        self::assertFalse($operation->hasReturnType());
        self::assertCount(1, $operation->getParameters());
        $argument = $operation->getParameters()[0];
        self::assertSame('args', $argument->getName());
        self::assertFalse($argument->hasType());
        self::assertFalse($argument->isPassedByReference());
        self::assertNull($argument->getDefaultValue());
    }

    public static function contracts(): array
    {
        return [
            [Enqueueable::class, 'enqueue'],
            [Registerable::class, 'register'],
        ];
    }
}
