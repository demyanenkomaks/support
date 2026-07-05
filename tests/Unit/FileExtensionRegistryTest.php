<?php

declare(strict_types=1);

namespace Maksde\Support\Tests\Unit;

use Maksde\Support\Tests\Support\FileSignatureSamples;
use Maksde\Support\Tests\TestCase;
use Maksde\Support\Validation\FileExtensionRegistry;

class FileExtensionRegistryTest extends TestCase
{
    /**
     * @test
     *
     * @dataProvider validExtensionsProvider
     */
    public function test_valid_signatures(string $extension): void
    {
        $samples = FileSignatureSamples::valid();
        $this->assertArrayHasKey($extension, $samples);

        $path = $this->writeTempFile($samples[$extension], $extension);

        $this->assertTrue(FileExtensionRegistry::matchesSignature($path, $extension));
    }

    /**
     * @test
     *
     * @dataProvider validExtensionsProvider
     */
    public function test_invalid_signatures(string $extension): void
    {
        $path = $this->writeTempFile(FileSignatureSamples::invalidBinary(), $extension);

        $this->assertFalse(FileExtensionRegistry::matchesSignature($path, $extension));
    }

    /**
     * @test
     */
    public function test_mimes_for_extensions(): void
    {
        $mimes = FileExtensionRegistry::mimesFor(['jpg', 'pdf']);

        $this->assertContains('image/jpeg', $mimes);
        $this->assertContains('application/pdf', $mimes);
    }

    /**
     * @test
     */
    public function test_unknown_extension_throws(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        FileExtensionRegistry::get('unknown');
    }

    /**
     * @return array<string, array{0: string}>
     */
    public static function validExtensionsProvider(): array
    {
        $data = [];

        foreach (FileExtensionRegistry::extensions() as $extension) {
            $data[$extension] = [$extension];
        }

        return $data;
    }

    private function writeTempFile(string $content, string $extension): string
    {
        $path = tempnam(sys_get_temp_dir(), 'support_file_').'.'.$extension;
        file_put_contents($path, $content);

        return $path;
    }
}
