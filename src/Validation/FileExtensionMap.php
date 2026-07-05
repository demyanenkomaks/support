<?php

declare(strict_types=1);

namespace Maksde\Support\Validation;

/**
 * Каталог расширений файлов с MIME-типами и сигнатурами
 *
 * Единый источник данных для FileExtensionRegistry.
 */
final class FileExtensionMap
{
    /**
     * Полный реестр всех поддерживаемых расширений
     *
     * @return array<string, FileExtensionDefinition>
     */
    public static function all(): array
    {
        return [
            ...self::images(),
            ...self::videos(),
            ...self::audio(),
            ...self::documents(),
            ...self::archives(),
            ...self::fonts(),
        ];
    }

    /**
     * Изображения
     *
     * @return array<string, FileExtensionDefinition>
     */
    private static function images(): array
    {
        $jpeg = new FileExtensionDefinition(
            mimes: ['image/jpeg'],
            signatures: [SignatureRule::binary(0, 'FFD8FF')],
        );

        return [
            'jpg' => $jpeg,
            'jpeg' => $jpeg,
            'png' => new FileExtensionDefinition(
                mimes: ['image/png'],
                signatures: [SignatureRule::binary(0, '89504E47')],
            ),
            'gif' => new FileExtensionDefinition(
                mimes: ['image/gif'],
                signatures: [SignatureRule::binary(0, '47494638')],
            ),
            'webp' => new FileExtensionDefinition(
                mimes: ['image/webp'],
                signatures: [
                    SignatureRule::compound([
                        ['offset' => 0, 'bytes' => '52494646'],
                        ['offset' => 8, 'bytes' => '57454250'],
                    ]),
                ],
            ),
            'bmp' => new FileExtensionDefinition(
                mimes: ['image/bmp', 'image/x-ms-bmp'],
                signatures: [SignatureRule::binary(0, '424D')],
            ),
            'tiff' => new FileExtensionDefinition(
                mimes: ['image/tiff'],
                signatures: [
                    SignatureRule::anyOf([
                        ['offset' => 0, 'bytes' => '49492A00'],
                        ['offset' => 0, 'bytes' => '4D4D002A'],
                    ]),
                ],
            ),
            'tif' => new FileExtensionDefinition(
                mimes: ['image/tiff'],
                signatures: [
                    SignatureRule::anyOf([
                        ['offset' => 0, 'bytes' => '49492A00'],
                        ['offset' => 0, 'bytes' => '4D4D002A'],
                    ]),
                ],
            ),
            'ico' => new FileExtensionDefinition(
                mimes: ['image/x-icon', 'image/vnd.microsoft.icon'],
                signatures: [SignatureRule::binary(0, '00000100')],
            ),
            'heic' => new FileExtensionDefinition(
                mimes: ['image/heic'],
                signatures: [
                    SignatureRule::anyOf([
                        ['offset' => 4, 'bytes' => '6674797068656963'],
                        ['offset' => 4, 'bytes' => '6674797068656978'],
                    ]),
                ],
            ),
            'heif' => new FileExtensionDefinition(
                mimes: ['image/heif'],
                signatures: [
                    SignatureRule::anyOf([
                        ['offset' => 4, 'bytes' => '6674797068656966'],
                        ['offset' => 4, 'bytes' => '667479706D696631'],
                    ]),
                ],
            ),
            'avif' => new FileExtensionDefinition(
                mimes: ['image/avif'],
                signatures: [SignatureRule::binary(4, '6674797061766966')],
            ),
            'svg' => new FileExtensionDefinition(
                mimes: ['image/svg+xml'],
                signatures: [
                    SignatureRule::textPrefix(['<svg', '<?xml', '<SVG']),
                ],
            ),
        ];
    }

    /**
     * Видео
     *
     * @return array<string, FileExtensionDefinition>
     */
    private static function videos(): array
    {
        $ftyp = new FileExtensionDefinition(
            mimes: ['video/mp4'],
            signatures: [SignatureRule::binary(4, '66747970')],
        );

        return [
            'mp4' => $ftyp,
            'm4v' => $ftyp,
            'mov' => new FileExtensionDefinition(
                mimes: ['video/quicktime'],
                signatures: [SignatureRule::binary(4, '66747970')],
            ),
            'hevc' => new FileExtensionDefinition(
                mimes: ['video/mp4', 'video/hevc'],
                signatures: [SignatureRule::binary(4, '66747970')],
            ),
            'webm' => new FileExtensionDefinition(
                mimes: ['video/webm'],
                signatures: [SignatureRule::binary(0, '1A45DFA3')],
            ),
            'mkv' => new FileExtensionDefinition(
                mimes: ['video/x-matroska'],
                signatures: [SignatureRule::binary(0, '1A45DFA3')],
            ),
            'avi' => new FileExtensionDefinition(
                mimes: ['video/x-msvideo', 'video/avi'],
                signatures: [
                    SignatureRule::compound([
                        ['offset' => 0, 'bytes' => '52494646'],
                        ['offset' => 8, 'bytes' => '41564920'],
                    ]),
                ],
            ),
            'wmv' => new FileExtensionDefinition(
                mimes: ['video/x-ms-wmv'],
                signatures: [SignatureRule::binary(0, '3026B275')],
            ),
            'flv' => new FileExtensionDefinition(
                mimes: ['video/x-flv'],
                signatures: [SignatureRule::binary(0, '464C5601')],
            ),
            'ogv' => new FileExtensionDefinition(
                mimes: ['video/ogg'],
                signatures: [SignatureRule::binary(0, '4F676753')],
            ),
            '3gp' => new FileExtensionDefinition(
                mimes: ['video/3gpp'],
                signatures: [SignatureRule::binary(4, '66747970336770')],
            ),
        ];
    }

    /**
     * Аудио
     *
     * @return array<string, FileExtensionDefinition>
     */
    private static function audio(): array
    {
        $m4a = new FileExtensionDefinition(
            mimes: ['audio/mp4', 'audio/x-m4a'],
            signatures: [SignatureRule::binary(4, '66747970')],
        );

        return [
            'mp3' => new FileExtensionDefinition(
                mimes: ['audio/mpeg', 'audio/mp3'],
                signatures: [
                    SignatureRule::anyOf([
                        ['offset' => 0, 'bytes' => '494433'],
                        ['offset' => 0, 'bytes' => 'FFFB'],
                        ['offset' => 0, 'bytes' => 'FFF3'],
                        ['offset' => 0, 'bytes' => 'FFF2'],
                    ]),
                ],
            ),
            'wav' => new FileExtensionDefinition(
                mimes: ['audio/wav', 'audio/x-wav'],
                signatures: [
                    SignatureRule::compound([
                        ['offset' => 0, 'bytes' => '52494646'],
                        ['offset' => 8, 'bytes' => '57415645'],
                    ]),
                ],
            ),
            'ogg' => new FileExtensionDefinition(
                mimes: ['audio/ogg'],
                signatures: [SignatureRule::binary(0, '4F676753')],
            ),
            'opus' => new FileExtensionDefinition(
                mimes: ['audio/opus'],
                signatures: [SignatureRule::binary(0, '4F676753')],
            ),
            'm4a' => $m4a,
            'aac' => new FileExtensionDefinition(
                mimes: ['audio/aac', 'audio/x-aac', 'audio/mp4'],
                signatures: [
                    SignatureRule::anyOf([
                        ['offset' => 4, 'bytes' => '66747970'],
                        ['offset' => 0, 'bytes' => 'FFF1'],
                        ['offset' => 0, 'bytes' => 'FFF9'],
                    ]),
                ],
            ),
            'flac' => new FileExtensionDefinition(
                mimes: ['audio/flac'],
                signatures: [SignatureRule::binary(0, '664C6143')],
            ),
        ];
    }

    /**
     * Документы и таблицы
     *
     * @return array<string, FileExtensionDefinition>
     */
    private static function documents(): array
    {
        $ole = new FileExtensionDefinition(
            mimes: ['application/msword'],
            signatures: [SignatureRule::binary(0, 'D0CF11E0A1B11AE1')],
        );

        $printable = [SignatureRule::printableText()];

        return [
            'pdf' => new FileExtensionDefinition(
                mimes: ['application/pdf'],
                signatures: [SignatureRule::binary(0, '255044462D')],
            ),
            'doc' => $ole,
            'xls' => new FileExtensionDefinition(
                mimes: ['application/vnd.ms-excel'],
                signatures: [SignatureRule::binary(0, 'D0CF11E0A1B11AE1')],
            ),
            'ppt' => new FileExtensionDefinition(
                mimes: ['application/vnd.ms-powerpoint'],
                signatures: [SignatureRule::binary(0, 'D0CF11E0A1B11AE1')],
            ),
            'docx' => new FileExtensionDefinition(
                mimes: ['application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
                signatures: [SignatureRule::binary(0, '504B0304')],
            ),
            'xlsx' => new FileExtensionDefinition(
                mimes: ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
                signatures: [SignatureRule::binary(0, '504B0304')],
            ),
            'pptx' => new FileExtensionDefinition(
                mimes: ['application/vnd.openxmlformats-officedocument.presentationml.presentation'],
                signatures: [SignatureRule::binary(0, '504B0304')],
            ),
            'odt' => new FileExtensionDefinition(
                mimes: ['application/vnd.oasis.opendocument.text'],
                signatures: [SignatureRule::binary(0, '504B0304')],
            ),
            'ods' => new FileExtensionDefinition(
                mimes: ['application/vnd.oasis.opendocument.spreadsheet'],
                signatures: [SignatureRule::binary(0, '504B0304')],
            ),
            'odp' => new FileExtensionDefinition(
                mimes: ['application/vnd.oasis.opendocument.presentation'],
                signatures: [SignatureRule::binary(0, '504B0304')],
            ),
            'rtf' => new FileExtensionDefinition(
                mimes: ['application/rtf', 'text/rtf'],
                signatures: [SignatureRule::textPrefix(['{\\rtf'])],
            ),
            'txt' => new FileExtensionDefinition(
                mimes: ['text/plain'],
                signatures: $printable,
            ),
            'csv' => new FileExtensionDefinition(
                mimes: ['text/csv', 'text/plain', 'application/csv'],
                signatures: $printable,
            ),
        ];
    }

    /**
     * Архивы
     *
     * @return array<string, FileExtensionDefinition>
     */
    private static function archives(): array
    {
        return [
            'zip' => new FileExtensionDefinition(
                mimes: ['application/zip', 'application/x-zip-compressed'],
                signatures: [
                    SignatureRule::anyOf([
                        ['offset' => 0, 'bytes' => '504B0304'],
                        ['offset' => 0, 'bytes' => '504B0506'],
                    ]),
                ],
            ),
            'rar' => new FileExtensionDefinition(
                mimes: ['application/vnd.rar', 'application/x-rar-compressed'],
                signatures: [
                    SignatureRule::anyOf([
                        ['offset' => 0, 'bytes' => '526172211A0700'],
                        ['offset' => 0, 'bytes' => '526172211A070100'],
                    ]),
                ],
            ),
            '7z' => new FileExtensionDefinition(
                mimes: ['application/x-7z-compressed'],
                signatures: [SignatureRule::binary(0, '377ABCAF271C')],
            ),
            'gz' => new FileExtensionDefinition(
                mimes: ['application/gzip'],
                signatures: [SignatureRule::binary(0, '1F8B')],
            ),
            'tar' => new FileExtensionDefinition(
                mimes: ['application/x-tar'],
                signatures: [SignatureRule::binary(257, '7573746172')],
            ),
        ];
    }

    /**
     * Шрифты
     *
     * @return array<string, FileExtensionDefinition>
     */
    private static function fonts(): array
    {
        return [
            'woff' => new FileExtensionDefinition(
                mimes: ['font/woff', 'application/font-woff'],
                signatures: [SignatureRule::binary(0, '774F4646')],
            ),
            'woff2' => new FileExtensionDefinition(
                mimes: ['font/woff2'],
                signatures: [SignatureRule::binary(0, '774F4632')],
            ),
            'ttf' => new FileExtensionDefinition(
                mimes: ['font/ttf', 'application/x-font-ttf'],
                signatures: [
                    SignatureRule::anyOf([
                        ['offset' => 0, 'bytes' => '0001000000'],
                        ['offset' => 0, 'bytes' => '74727565'],
                    ]),
                ],
            ),
            'otf' => new FileExtensionDefinition(
                mimes: ['font/otf', 'application/x-font-otf'],
                signatures: [
                    SignatureRule::anyOf([
                        ['offset' => 0, 'bytes' => '4F54544F'],
                        ['offset' => 0, 'bytes' => '74727565'],
                    ]),
                ],
            ),
        ];
    }
}
