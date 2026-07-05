<?php

declare(strict_types=1);

/**
 * Конфигурация пакета maksde/support
 *
 * Публикация: php artisan vendor:publish --tag="support-config"
 */

return [
    /*
    |--------------------------------------------------------------------------
    | Форматы для возврата данных
    |--------------------------------------------------------------------------
    */

    'view' => [
        'format' => [
            'date' => 'Y-m-d',           // Формат даты (2024-12-31)
            'time' => 'H:i:s',           // Формат времени (23:59:59)
            'datetime' => 'Y-m-d H:i:s', // Формат даты и времени
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Форматы для возврата данных через API
    |--------------------------------------------------------------------------
    */

    'api' => [
        'format' => [
            'date' => 'Y-m-d',              // Формат даты для API
            'time' => 'H:i:s',              // Формат времени для API
            'datetime' => 'Y-m-d\TH:i:s\Z', // Формат даты-времени для API (ISO 8601 UTC)
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Форматы для хранения в БД (всегда UTC)
    |--------------------------------------------------------------------------
    */

    'storage' => [
        'format' => [
            'date' => 'Y-m-d',
            'time' => 'H:i:s',
            'datetime' => 'Y-m-d H:i:s',
        ],
    ],
    /*
    |--------------------------------------------------------------------------
    | Настройки валидации
    |--------------------------------------------------------------------------
    */

    'validate' => [

        /*
        | Форматы даты и времени
        | Используются: DateValidate, TimeValidate, DateTimeValidate
        */

        'format' => [
            'date' => 'Y-m-d',           // Формат даты (2024-12-31)
            'time' => 'H:i:s',           // Формат времени (23:59:59)
            'datetime' => 'Y-m-d H:i:s', // Формат даты и времени
        ],

        /*
        | Ограничения длины
        */

        'length' => [
            'name' => 50,                      // Максимальная длина имени (NameValidate)
            'comment' => 1000,                 // Максимальная длина комментария
            'phone' => 11,                     // Кол-во цифр в российском номере (PhoneValidate)
            'phone_international_min' => 7,    // Минимум цифр в международном номере (PhoneInternationalValidate)
            'phone_international_max' => 15,   // Максимум цифр в международном номере (PhoneInternationalValidate)
        ],

        /*
        | Валидация файлов (FileValidate)
        | MIME и сигнатуры — из FileExtensionMap; здесь только extensions и max_size (KB).
        | Переопределение: new FileValidate(type: 'image', maxSize: 5120)
        | Кастомный набор: new FileValidate(extensions: ['pdf', 'png'], maxSize: 5120)
        */

        'file' => [

            'image' => [
                'extensions' => ['jpg', 'jpeg', 'png', 'gif', 'webp', 'heic', 'avif'],
                'max_size' => 10240,
            ],

            'video' => [
                'extensions' => ['mp4', 'webm', 'mov', 'mkv', 'hevc'],
                'max_size' => 20480,
            ],

            'document' => [
                'extensions' => ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'pptx'],
                'max_size' => 10240,
            ],

            /*
            | Полный набор для одной формы Filament — все расширения из FileExtensionMap
            | Использование: new FileValidate(type: 'form')
            |
            'form' => [
                'extensions' => [
                    'jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'tif', 'tiff', 'ico',
                    'heic', 'heif', 'avif', 'svg',
                    'mp4', 'm4v', 'mov', 'hevc', 'webm', 'mkv', 'avi', 'wmv', 'flv', 'ogv', '3gp',
                    'mp3', 'wav', 'ogg', 'opus', 'm4a', 'aac', 'flac',
                    'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx',
                    'odt', 'ods', 'odp', 'rtf', 'txt', 'csv',
                    'zip', 'rar', '7z', 'gz',
                    'woff', 'woff2', 'ttf', 'otf',
                ],
                'max_size' => 20480,
            ],
            */
        ],
    ],
];
