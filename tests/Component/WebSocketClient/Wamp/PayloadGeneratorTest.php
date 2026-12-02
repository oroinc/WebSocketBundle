<?php

declare(strict_types=1);

namespace Gos\Bundle\WebSocketBundle\Tests\Component\WebSocketClient\Wamp;

use Gos\Component\WebSocketClient\Wamp\PayloadGenerator;
use Gos\Component\WebSocketClient\Wamp\WebsocketPayload;
use PHPUnit\Framework\TestCase;

final class PayloadGeneratorTest extends TestCase
{
    private PayloadGenerator $generator;

    protected function setUp(): void
    {
        $this->generator = new PayloadGenerator();
    }

    public function testEncodeFrameWithSixtyFourBitLength(): void
    {
        $data = str_repeat('x', 70000);
        $payload = (new WebsocketPayload())
            ->setOpcode(WebsocketPayload::OPCODE_TEXT)
            ->setMask(0)
            ->setPayload($data);

        self::assertSame(
            "\x81\x7f\x00\x00\x00\x00\x00\x01\x11\x70" . $data,
            $this->generator->encode($payload)
        );
    }
}
