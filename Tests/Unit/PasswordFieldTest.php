<?php

declare(strict_types=1);

namespace Tests\Unit;

use Codeception\Test\Unit;
use Input\PasswordField;

class PasswordFieldTest extends Unit
{
    public function testPlainFieldIsReadAsTyped(): void
    {
        $this->assertSame('correct horse', PasswordField::read(['pass' => 'correct horse'], 'pass'));
    }

    public function testHexFieldIsDecoded(): void
    {
        $this->assertSame('hello', PasswordField::read(['pass_hex' => bin2hex('hello')], 'pass'));
    }

    public function testPasswordTheFirewallRefusesSurvivesAsHex(): void
    {
        $password = 'ab$abc(x)cd';
        $this->assertSame($password, PasswordField::read(['pass_hex' => bin2hex($password)], 'pass'));
    }

    public function testMultiByteUtf8RoundTrips(): void
    {
        $password = "pässwörd-日本語-🔑";
        $this->assertSame($password, PasswordField::read(['pass_hex' => bin2hex($password)], 'pass'));
    }

    public function testUppercaseHexIsAccepted(): void
    {
        $this->assertSame('hi', PasswordField::read(['pass_hex' => strtoupper(bin2hex('hi'))], 'pass'));
    }

    /**
     * @return array<string, array{string}>
     */
    public static function badHex(): array
    {
        return [
            'odd length' => ['abc'],
            'not hex digits' => ['zz'],
            'empty' => [''],
            'whitespace' => ['6 8'],
        ];
    }

    /**
     * @dataProvider badHex
     */
    public function testBadHexGivesEmptyNeverThePlainField(string $hex): void
    {
        $this->assertSame('', PasswordField::read(['pass_hex' => $hex, 'pass' => 'plain'], 'pass'));
    }

    public function testHexPostedAsArrayGivesEmpty(): void
    {
        $this->assertSame('', PasswordField::read(['pass_hex' => ['6869']], 'pass'));
    }

    public function testPlainPasswordThatIsHexDigitsIsNotDecoded(): void
    {
        $this->assertSame('deadbeef', PasswordField::read(['pass' => 'deadbeef'], 'pass'));
    }

    public function testPlainPasswordLookingLikeAMarkerIsNotDecoded(): void
    {
        $this->assertSame('hex:6869', PasswordField::read(['pass' => 'hex:6869'], 'pass'));
    }

    public function testMissingFieldIsEmpty(): void
    {
        $this->assertSame('', PasswordField::read([], 'pass'));
    }

    public function testPlainFieldPostedAsArrayIsEmpty(): void
    {
        $this->assertSame('', PasswordField::read(['pass' => ['x']], 'pass'));
    }

    public function testNonArrayInputIsEmpty(): void
    {
        $this->assertSame('', PasswordField::read(null, 'pass'));
    }

    public function testPasswordParameterIsSensitive(): void
    {
        $parameter = new \ReflectionMethod(PasswordField::class, 'read')->getParameters()[0];
        $this->assertNotEmpty($parameter->getAttributes(\SensitiveParameter::class));
    }
}
