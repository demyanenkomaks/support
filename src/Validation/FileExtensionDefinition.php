<?php

declare(strict_types=1);

namespace Maksde\Support\Validation;

/**
 * Описание расширения файла: допустимые MIME и правила сигнатур
 */
final readonly class FileExtensionDefinition
{
    /**
     * @param  list<string>  $mimes
     * @param  list<SignatureRule>  $signatures
     */
    public function __construct(
        public array $mimes,
        public array $signatures,
    ) {}
}
