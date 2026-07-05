<?php

declare(strict_types=1);

namespace Maksde\Support\Tests\Unit;

use Illuminate\Http\UploadedFile;
use InvalidArgumentException;
use Maksde\Support\Contracts\Validation\FileValidate;
use Maksde\Support\Tests\Support\FileSignatureSamples;
use Maksde\Support\Tests\TestCase;

class FileValidateTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->app['config']->set('support.validate.file.image.extensions', ['jpg', 'jpeg', 'png']);
        $this->app['config']->set('support.validate.file.image.max_size', 10240);
        $this->app['config']->set('support.validate.file.document.extensions', ['pdf']);
        $this->app['config']->set('support.validate.file.document.max_size', 10240);
    }

    /**
     * @test
     */
    public function test_valid_image_by_type(): void
    {
        $file = $this->makeUploadedFile('photo.jpg', FileSignatureSamples::valid()['jpg']);

        $this->assertValid(new FileValidate(type: 'image'), $file);
    }

    /**
     * @test
     */
    public function test_valid_custom_extensions(): void
    {
        $file = $this->makeUploadedFile('file.pdf', FileSignatureSamples::valid()['pdf']);

        $this->assertValid(new FileValidate(extensions: ['pdf'], maxSize: 10240), $file);
    }

    /**
     * @test
     */
    public function test_invalid_extension(): void
    {
        $file = UploadedFile::fake()->create('file.gif', 100, 'image/gif');

        $this->assertInvalid(new FileValidate(type: 'image'), $file);
    }

    /**
     * @test
     */
    public function test_invalid_mime(): void
    {
        $file = UploadedFile::fake()->create('photo.jpg', 100, 'application/pdf');

        $this->assertInvalid(new FileValidate(type: 'image'), $file);
    }

    /**
     * @test
     */
    public function test_exceeds_max_size(): void
    {
        $file = UploadedFile::fake()->create('photo.jpg', 11000, 'image/jpeg');

        $this->assertInvalid(new FileValidate(type: 'image'), $file);
    }

    /**
     * @test
     */
    public function test_invalid_signature(): void
    {
        $file = $this->makeUploadedFile('photo.jpg', FileSignatureSamples::invalidBinary());

        $this->assertInvalid(new FileValidate(type: 'image'), $file);
    }

    /**
     * @test
     */
    public function test_skips_non_file_values(): void
    {
        $rule = new FileValidate(type: 'image');

        $this->assertValid($rule, 'not-a-file');
        $this->assertValid($rule, null);
    }

    /**
     * @test
     */
    public function test_requires_type_or_custom_extensions(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new FileValidate;
    }

    /**
     * @test
     */
    public function test_unknown_extension_in_custom_set_throws(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new FileValidate(extensions: ['unknown'], maxSize: 1024);
    }

    private function makeUploadedFile(string $name, string $content): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, $content);
    }
}
