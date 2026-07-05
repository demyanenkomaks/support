<?php

declare(strict_types=1);

namespace Maksde\Support\Validation;

/**
 * Правило проверки сигнатуры файла (magic bytes)
 *
 * Типы: binary, compound, any_of, text_prefix, printable_text
 */
final readonly class SignatureRule
{
    /**
     * @param  array<int, array{offset: int, bytes: string}>|null  $checks
     * @param  array<int, array{offset: int, bytes: string}>|null  $options
     * @param  list<string>|null  $prefixes
     */
    private function __construct(
        public string $type,
        public int $offset = 0,
        public ?string $bytes = null,
        public ?array $checks = null,
        public ?array $options = null,
        public ?array $prefixes = null,
    ) {}

    /**
     * Бинарная сигнатура фиксированной длины по смещению
     */
    public static function binary(int $offset, string $bytes): self
    {
        return new self(type: 'binary', offset: $offset, bytes: $bytes);
    }

    /**
     * Несколько сигнатур, которые должны совпасть одновременно
     *
     * @param  array<int, array{offset: int, bytes: string}>  $checks
     */
    public static function compound(array $checks): self
    {
        return new self(type: 'compound', checks: $checks);
    }

    /**
     * Одна из альтернативных сигнатур
     *
     * @param  array<int, array{offset: int, bytes: string}>  $options
     */
    public static function anyOf(array $options): self
    {
        return new self(type: 'any_of', options: $options);
    }

    /**
     * Текстовый файл с допустимым префиксом (SVG, RTF и т.д.)
     *
     * @param  list<string>  $prefixes
     */
    public static function textPrefix(array $prefixes): self
    {
        return new self(type: 'text_prefix', prefixes: $prefixes);
    }

    /**
     * Печатный UTF-8 текст (TXT, CSV)
     */
    public static function printableText(): self
    {
        return new self(type: 'printable_text');
    }
}
