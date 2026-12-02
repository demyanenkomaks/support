<?php

declare(strict_types=1);

namespace Maksde\Support\Tests\Unit;

use Illuminate\Translation\PotentiallyTranslatedString;
use Maksde\Support\Contracts\Validation\NameValidate;
use Maksde\Support\Tests\TestCase;
use stdClass;

class NameValidateTest extends TestCase
{
    private NameValidate $validator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->validator = new NameValidate;
    }

    /**
     * @dataProvider validNameProvider
     */
    public function test_valid_names(string $name): void
    {
        $fails = false;
        $this->validator->validate('name', $name, function (string $attribute, ?string $message = null) use (&$fails): PotentiallyTranslatedString {
            $fails = true;

            return new PotentiallyTranslatedString($message ?? '', $this->app['translator']);
        });

        $this->assertFalse($fails, "Name '{$name}' should be valid");
    }

    /**
     * @dataProvider invalidNameProvider
     */
    public function test_invalid_names(string $name): void
    {
        $fails = false;
        $this->validator->validate('name', $name, function (string $attribute, ?string $message = null) use (&$fails): PotentiallyTranslatedString {
            $fails = true;

            return new PotentiallyTranslatedString($message ?? '', $this->app['translator']);
        });

        $this->assertTrue($fails, "Name '{$name}' should be invalid");
    }

    /**
     * @return array<string, array{0: string}>
     */
    public static function validNameProvider(): array
    {
        return [
            'cyrillic' => ['Алексей'],
            'latin' => ['John'],
            'with hyphen' => ['Жан-Клод'],
            'with space' => ['Анна Мария'],
            'with apostrophe' => ["O'Connor"],
            'mixed' => ['Jean Клод'],
            'with spaces around' => [' Иван '],
        ];
    }

    /**
     * @return array<string, array{0: string}>
     */
    public static function invalidNameProvider(): array
    {
        return [
            'with numbers' => ['Иван123'],
            'with special chars' => ['Иван@'],
            'only spaces' => ['   '],
            'only hyphens' => ['---'],
            'only apostrophes' => ["'''"],
            'too long' => [str_repeat('а', 51)],
            'empty' => [''],
        ];
    }

    /**
     * @dataProvider nonStringValuesProvider
     */
    public function test_non_string_values(mixed $value): void
    {
        $this->assertInvalid($this->validator, $value);
    }

    /**
     * @return array<string, array{0: mixed}>
     */
    public static function nonStringValuesProvider(): array
    {
        return [
            'array' => [['Алексей']],
            'object' => [new stdClass],
            'integer' => [12345],
            'boolean' => [true],
            'null' => [null],
        ];
    }
}
