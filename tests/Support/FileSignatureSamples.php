<?php

declare(strict_types=1);

namespace Maksde\Support\Tests\Support;

final class FileSignatureSamples
{
    /**
     * @return array<string, string>
     */
    public static function valid(): array
    {
        return [
            'jpg' => hex2bin('FFD8FFE000104A4649460001'),
            'jpeg' => hex2bin('FFD8FFE000104A4649460001'),
            'png' => hex2bin('89504E470D0A1A0A0000000D49484452'),
            'gif' => "GIF89a\x01\x00\x01\x00\x80\x00\x00",
            'webp' => 'RIFF'.pack('V', 12).'WEBP',
            'bmp' => "BM\x1a\x00\x00\x00",
            'tif' => hex2bin('49492A0008000000'),
            'tiff' => hex2bin('49492A0008000000'),
            'ico' => hex2bin('0000010001000100'),
            'heic' => "\x00\x00\x00\x18ftypheic\x00\x00\x00\x00",
            'heif' => "\x00\x00\x00\x18ftypheif\x00\x00\x00\x00",
            'avif' => "\x00\x00\x00\x18ftypavif\x00\x00\x00\x00",
            'svg' => '<svg xmlns="http://www.w3.org/2000/svg"></svg>',
            'mp4' => "\x00\x00\x00\x20ftypisom\x00\x00\x00\x00",
            'm4v' => "\x00\x00\x00\x20ftypisom\x00\x00\x00\x00",
            'mov' => "\x00\x00\x00\x20ftypqt  \x00\x00\x00\x00",
            'hevc' => "\x00\x00\x00\x20ftyphevc\x00\x00\x00\x00",
            'webm' => "\x1A\x45\xDF\xA3\x01\x00\x00\x00",
            'mkv' => "\x1A\x45\xDF\xA3\x01\x00\x00\x00",
            'avi' => 'RIFF'.pack('V', 16).'AVI ',
            'wmv' => hex2bin('3026B2758E66CF11'),
            'flv' => "FLV\x01\x01\x00\x00\x00\x09",
            'ogv' => "OggS\x00\x02\x00\x00\x00\x00",
            '3gp' => "\x00\x00\x00\x18ftyp3gp4\x00\x00\x00\x00",
            'mp3' => "ID3\x03\x00\x00\x00\x00\x00\x00",
            'wav' => 'RIFF'.pack('V', 16).'WAVEfmt ',
            'ogg' => "OggS\x00\x02\x00\x00\x00\x00",
            'opus' => "OggS\x00\x02\x00\x00\x00\x00",
            'm4a' => "\x00\x00\x00\x20ftypM4A \x00\x00\x00\x00",
            'aac' => hex2bin('FFF1508000000000'),
            'flac' => 'fLaC'.chr(0).chr(0).chr(0).chr(22),
            'pdf' => "%PDF-1.4\n1 0 obj\n",
            'doc' => hex2bin('D0CF11E0A1B11AE10000000000000000'),
            'xls' => hex2bin('D0CF11E0A1B11AE10000000000000000'),
            'ppt' => hex2bin('D0CF11E0A1B11AE10000000000000000'),
            'docx' => "PK\x03\x04\x14\x00\x00\x00",
            'xlsx' => "PK\x03\x04\x14\x00\x00\x00",
            'pptx' => "PK\x03\x04\x14\x00\x00\x00",
            'odt' => "PK\x03\x04\x14\x00\x00\x00",
            'ods' => "PK\x03\x04\x14\x00\x00\x00",
            'odp' => "PK\x03\x04\x14\x00\x00\x00",
            'rtf' => '{\\rtf1\\ansi test}',
            'txt' => 'Plain text file.',
            'csv' => "name,value\ntest,1\n",
            'zip' => "PK\x03\x04\x14\x00\x00\x00",
            'rar' => hex2bin('526172211A07000100'),
            '7z' => hex2bin('377ABCAF271C0000'),
            'gz' => hex2bin('1F8B08000000000000FF'),
            'tar' => str_repeat("\0", 257).'ustar',
            'woff' => 'wOFF'.str_repeat("\0", 4),
            'woff2' => 'wOF2'.str_repeat("\0", 4),
            'ttf' => hex2bin('0001000000040000'),
            'otf' => 'OTTO'.str_repeat("\0", 4),
        ];
    }

    public static function invalidBinary(): string
    {
        return hex2bin('DEADBEEF');
    }
}
