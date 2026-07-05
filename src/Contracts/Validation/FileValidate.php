<?php

declare(strict_types=1);

namespace Maksde\Support\Contracts\Validation;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;
use InvalidArgumentException;
use Maksde\Support\Validation\FileExtensionRegistry;

/**
 * Валидация загружаемых файлов
 *
 * Проверяет:
 * 1. Расширение — из типа конфига или переданного списка
 * 2. MIME-тип — из реестра FileExtensionRegistry
 * 3. Размер — не больше max_size (KB)
 * 4. Сигнатуру — magic bytes по расширению (защита от подмены)
 *
 * Примеры:
 * - new FileValidate(type: 'image')
 * - new FileValidate(extensions: ['pdf', 'png'], maxSize: 5120)
 */
class FileValidate implements ValidationRule
{
    /** @var list<string> */
    protected array $extensions;

    /** @var list<string> */
    protected array $mimes;

    protected int $maxSize;

    protected ?string $typeLabel;

    /**
     * @param  string|null  $type  Ключ типа из config('support.validate.file.*'): image, video, document и т.д.
     * @param  list<string>|null  $extensions  Кастомный список расширений; обязателен с maxSize, если type не задан
     * @param  list<string>|null  $mimes  Переопределение MIME; по умолчанию из FileExtensionRegistry
     * @param  int|null  $maxSize  Максимальный размер в KB; для type берётся из конфига
     */
    public function __construct(
        protected ?string $type = null,
        ?array $extensions = null,
        ?array $mimes = null,
        ?int $maxSize = null,
    ) {
        if ($type !== null) {
            $config = config("support.validate.file.{$type}");

            if (! is_array($config)) {
                throw new InvalidArgumentException("Unknown file validation type [{$type}].");
            }

            $this->extensions = array_map(
                static fn (string $extension): string => strtolower($extension),
                $config['extensions'] ?? [],
            );
            $this->maxSize = (int) ($maxSize ?? $config['max_size'] ?? 0);
            $this->typeLabel = $this->resolveTypeLabel($type);

            if ($extensions !== null) {
                $this->extensions = array_map('strtolower', $extensions);
            }
        } elseif ($extensions !== null && $maxSize !== null) {
            $this->extensions = array_map('strtolower', $extensions);
            $this->maxSize = $maxSize;
            $this->typeLabel = null;
        } else {
            throw new InvalidArgumentException('FileValidate requires either type or extensions with maxSize.');
        }

        if ($this->extensions === []) {
            throw new InvalidArgumentException('FileValidate extensions list cannot be empty.');
        }

        foreach ($this->extensions as $extension) {
            if (! FileExtensionRegistry::has($extension)) {
                throw new InvalidArgumentException("Unknown file extension [{$extension}] in FileValidate.");
            }
        }

        $this->mimes = $mimes ?? FileExtensionRegistry::mimesFor($this->extensions);

        if ($this->maxSize <= 0) {
            throw new InvalidArgumentException('FileValidate maxSize must be greater than zero.');
        }
    }

    /**
     * Выполнить валидацию
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Если значение не является файлом, пропускаем валидацию
        if (! $value instanceof UploadedFile) {
            return;
        }

        $clientExtension = strtolower($value->getClientOriginalExtension());

        // Проверка расширения
        if (! in_array($clientExtension, $this->extensions, true)) {
            $fail($attribute, __('support::support.validate.errors.file.extension', [
                'extensions' => implode(', ', array_map('strtoupper', $this->extensions)),
                'type' => $this->typeLabel ?? '',
            ]));

            return;
        }

        // Проверка MIME-типа
        $mimeType = $value->getMimeType();

        if (! in_array($mimeType, $this->mimes, true)) {
            $fail($attribute, __('support::support.validate.errors.file.mime', [
                'type' => $this->typeLabel ?? '',
            ]));

            return;
        }

        // Проверка размера (в килобайтах)
        $fileSizeKb = $value->getSize() / 1024;

        if ($fileSizeKb > $this->maxSize) {
            $fail($attribute, __('support::support.validate.errors.file.size', [
                'max' => $this->maxSize / 1024,
                'type' => $this->typeLabel ?? '',
            ]));

            return;
        }

        // Проверка сигнатуры (magic bytes)
        $path = $value->getRealPath();

        if ($path === false || ! FileExtensionRegistry::matchesSignature($path, $clientExtension)) {
            $fail($attribute, __('support::support.validate.errors.file.signature', [
                'type' => $this->typeLabel ?? '',
            ]));
        }
    }

    /**
     * Человекочитаемая подпись типа для сообщений об ошибках
     */
    protected function resolveTypeLabel(string $type): string
    {
        return (string) __("support::support.validate.file.types.{$type}", [], app()->getLocale());
    }
}
