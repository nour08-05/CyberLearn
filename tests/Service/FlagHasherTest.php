<?php

namespace App\Tests\Service;

use App\Service\FlagHasher;
use PHPUnit\Framework\TestCase;

class FlagHasherTest extends TestCase
{
    private FlagHasher $hasher;

    protected function setUp(): void
    {
        $this->hasher = new FlagHasher('test-pepper');
    }

    public function testCorrectFlagIsAccepted(): void
    {
        $hash = $this->hasher->hash('CYBER{ok}');
        self::assertTrue($this->hasher->verify('CYBER{ok}', $hash));
    }

    public function testSpacesAndInvisibleCharactersAreIgnored(): void
    {
        $hash = $this->hasher->hash('CYBER{ok}');
        self::assertTrue($this->hasher->verify("  CYBER{ok}\u{200B} ", $hash));
    }

    public function testWrongFlagIsRejected(): void
    {
        $hash = $this->hasher->hash('CYBER{ok}');
        self::assertFalse($this->hasher->verify('CYBER{OK}', $hash));
    }

    public function testHashDependsOnSecretKey(): void
    {
        self::assertNotSame($this->hasher->hash('CYBER{ok}'), (new FlagHasher('autre-cle'))->hash('CYBER{ok}'));
        self::assertNotSame(hash('sha256', 'CYBER{ok}'), $this->hasher->hash('CYBER{ok}'));
    }
}
