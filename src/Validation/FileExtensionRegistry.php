<?php

declare(strict_types=1);

namespace Maksde\Support\Validation;

use InvalidArgumentException;

/**
 * Реестр расширений файлов: MIME-типы и проверка сигнатур (magic bytes)
 *
 * Данные хранятся в FileExtensionMap, здесь — доступ и сравнение содержимого файла.
 */
final class FileExtensionRegistry
{
    /** @var array<string, FileExtensionDefinition>|null */
    private static ?array $map = null;

    /**
     * Проверить, зарегистрировано ли расширение в реестре
     */
    public static function has(string $extension): bool
    {
        return isset(self::map()[strtolower($extension)]);
    }

    /**
     * Получить описание расширения (MIME и правила сигнатур)
     */
    public static function get(string $extension): FileExtensionDefinition
    {
        $extension = strtolower($extension);

        if (! isset(self::map()[$extension])) {
            throw new InvalidArgumentException("Unknown file extension [{$extension}] in FileExtensionRegistry.");
        }

        return self::map()[$extension];
    }

    /**
     * Собрать уникальный список MIME-типов для набора расширений
     *
     * @param  list<string>  $extensions
     * @return list<string>
     */
    public static function mimesFor(array $extensions): array
    {
        $mimes = [];

        foreach ($extensions as $extension) {
            $mimes = [...$mimes, ...self::get($extension)->mimes];
        }

        return array_values(array_unique($mimes));
    }

    /**
     * @return list<string>
     */
    public static function extensions(): array
    {
        return array_keys(self::map());
    }

    /**
     * Проверить, что содержимое файла соответствует сигнатуре расширения
     */
    public static function matchesSignature(string $path, string $extension): bool
    {
        $definition = self::get($extension);

        if ($definition->signatures === []) {
            return true;
        }

        foreach ($definition->signatures as $rule) {
            if (self::matchesRule($path, $rule)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Применить одно правило сигнатуры к файлу
     */
    private static function matchesRule(string $path, SignatureRule $rule): bool
    {
        return match ($rule->type) {
            'binary' => self::matchesBytesAt($path, $rule->offset, (string) $rule->bytes),
            'compound' => self::matchesCompound($path, $rule->checks ?? []),
            'any_of' => self::matchesAnyOf($path, $rule->options ?? []),
            'text_prefix' => self::matchesTextPrefix($path, $rule->prefixes ?? []),
            'printable_text' => self::matchesPrintableText($path),
            default => false,
        };
    }

    /**
     * Составная сигнатура: все проверки должны совпасть
     *
     * @param  array<int, array{offset: int, bytes: string}>  $checks
     */
    private static function matchesCompound(string $path, array $checks): bool
    {
        foreach ($checks as $check) {
            if (! self::matchesBytesAt($path, $check['offset'], $check['bytes'])) {
                return false;
            }
        }

        return $checks !== [];
    }

    /**
     * Альтернативные сигнатуры: достаточно одного совпадения
     *
     * @param  array<int, array{offset: int, bytes: string}>  $options
     */
    private static function matchesAnyOf(string $path, array $options): bool
    {
        foreach ($options as $option) {
            if (self::matchesBytesAt($path, $option['offset'], $option['bytes'])) {
                return true;
            }
        }

        return false;
    }

    /**
     * Текстовый файл: начало должно совпадать с одним из префиксов
     *
     * @param  list<string>  $prefixes
     */
    private static function matchesTextPrefix(string $path, array $prefixes): bool
    {
        $content = self::readTextStart($path);

        if ($content === null) {
            return false;
        }

        foreach ($prefixes as $prefix) {
            if (str_starts_with($content, $prefix)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Печатный UTF-8 текст без NUL-байтов в начале файла
     */
    private static function matchesPrintableText(string $path): bool
    {
        $handle = @fopen($path, 'rb');

        if ($handle === false) {
            return false;
        }

        $chunk = fread($handle, 512);
        fclose($handle);

        if ($chunk === false || $chunk === '') {
            return false;
        }

        if (str_contains($chunk, "\0")) {
            return false;
        }

        return mb_check_encoding($chunk, 'UTF-8');
    }

    /**
     * Сравнить байты файла с ожидаемой hex-сигнатурой по смещению
     */
    private static function matchesBytesAt(string $path, int $offset, string $hexBytes): bool
    {
        $expected = self::hexToBytes($hexBytes);
        $length = strlen($expected);

        if ($length === 0) {
            return false;
        }

        $handle = @fopen($path, 'rb');

        if ($handle === false) {
            return false;
        }

        if ($offset > 0) {
            fseek($handle, $offset);
        }

        $actual = fread($handle, $length);
        fclose($handle);

        return $actual === $expected;
    }

    /**
     * Прочитать начало файла как текст (с удалением BOM)
     */
    private static function readTextStart(string $path): ?string
    {
        $content = @file_get_contents($path, false, null, 0, 512);

        if ($content === false) {
            return null;
        }

        $content = ltrim($content, "\xEF\xBB\xBF");

        return $content;
    }

    /**
     * Преобразовать hex-строку сигнатуры в бинарные данные
     */
    private static function hexToBytes(string $hex): string
    {
        return (string) hex2bin($hex);
    }

    /**
     * @return array<string, FileExtensionDefinition>
     */
    private static function map(): array
    {
        return self::$map ??= FileExtensionMap::all();
    }
}
