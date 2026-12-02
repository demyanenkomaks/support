<?php

namespace Maksde\Support\Contracts\Validation;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use InvalidArgumentException;
use Maksde\Support\DomainZone;

class EmailValidate implements ValidationRule
{
    /**
     * Максимальная длина E-mail
     */
    public const MAX_EMAIL_LENGTH = 255;

    /**
     * Максимальная длина подписи E-mail (локальной части до @)
     */
    public const MAX_NAME_LENGTH = 64;

    /**
     * Максимальная длина локальной части E-mail (до @)
     */
    public const MAX_LOCAL_LENGTH = self::MAX_NAME_LENGTH;

    /**
     * Максимальная длина домена E-mail (после @)
     */
    public const MAX_DOMAIN_LENGTH = 253;

    /**
     * Регулярное выражение для валидации email с поддержкой латиницы и кириллицы
     */
    private const PATTERN = '/^(?!\.)(?!.*\.\.)([A-Za-zА-Яа-яЁё0-9_\'+\-\.]*)([A-Za-zА-Яа-яЁё0-9_\'+-])@([A-Za-zА-Яа-яЁё0-9]([A-Za-zА-Яа-яЁё0-9-]*[A-Za-zА-Яа-яЁё0-9])?\.)+[A-Za-zА-Яа-яЁё]{2,}$/uD';

    /** @var list<string>|null */
    protected ?array $allowedTlds;

    /**
     * @param  list<string>|null  $tlds  Допустимые доменные зоны; null — любая из DomainZone
     */
    public function __construct(?array $tlds = null)
    {
        if ($tlds === null) {
            $this->allowedTlds = null;

            return;
        }

        if ($tlds === []) {
            throw new InvalidArgumentException('EmailValidate tlds list cannot be empty.');
        }

        $this->allowedTlds = array_values(array_unique(array_map(
            static fn (string $tld): string => mb_strtolower($tld, 'UTF-8'),
            $tlds,
        )));
    }

    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            $fail($attribute, __('support::support.validate.errors.email'));

            return;
        }

        $email = trim($value);

        if (! preg_match(self::PATTERN, $email)) {
            $fail($attribute, __('support::support.validate.errors.email'));

            return;
        }

        $parts = explode('@', $email);
        if (count($parts) !== 2) {
            $fail($attribute, __('support::support.validate.errors.email'));

            return;
        }

        [$local, $domain] = $parts;

        if (! $this->validateLengths($email, $local, $domain)) {
            $fail($attribute, __('support::support.validate.errors.email'));

            return;
        }

        $domainParts = explode('.', $domain);
        $tld = end($domainParts);
        $tldNormalized = mb_strtolower($tld, 'UTF-8');

        if ($this->allowedTlds !== null) {
            if (! in_array($tldNormalized, $this->allowedTlds, true)) {
                $fail($attribute, __('support::support.validate.errors.email'));
            }

            return;
        }

        if (! DomainZone::isValidTLD($tld)) {
            $fail($attribute, __('support::support.validate.errors.email'));
        }
    }

    /**
     * @param  string  $email  E-mail
     * @param  string  $local  Локальная часть E-mail
     * @param  string  $domain  Домен E-mail
     * @return bool Прошла ли проверка
     */
    private function validateLengths(string $email, string $local, string $domain): bool
    {
        return mb_strlen($email) <= self::MAX_EMAIL_LENGTH &&
            mb_strlen($local) <= self::MAX_LOCAL_LENGTH &&
            mb_strlen($domain) <= self::MAX_DOMAIN_LENGTH;
    }
}
