<?php

declare(strict_types=1);

namespace uiawesome\html\tests\provider\form;

use PHPForge\Support\Stub\{BackedInteger, BackedString, Unit};
use Stringable;
use UnitEnum;

/**
 * Provides names and multiple-file expectations for {@see \uiawesome\html\tests\form\InputFileTest}.
 */
final class InputFileProvider
{
    /**
     * @return array<string, array{string|Stringable|UnitEnum|null, bool, string|null, string}>
     */
    public static function names(): array
    {
        return [
            'null name' => [
                null,
                false,
                null,
                '<input type="file">',
            ],
            'null name with multiple' => [
                null,
                true,
                null,
                '<input type="file" multiple>',
            ],
            'zero name' => [
                '0',
                false,
                '0',
                '<input name="0" type="file">',
            ],
            'zero name with multiple' => [
                '0',
                true,
                '0[]',
                '<input name="0[]" type="file" multiple>',
            ],
            'string name' => [
                'uploads',
                false,
                'uploads',
                '<input name="uploads" type="file">',
            ],
            'string name with multiple' => [
                'uploads',
                true,
                'uploads[]',
                '<input name="uploads[]" type="file" multiple>',
            ],
            'arrayable name' => [
                'uploads[]',
                false,
                'uploads[]',
                '<input name="uploads[]" type="file">',
            ],
            'arrayable name with multiple' => [
                'uploads[]',
                true,
                'uploads[]',
                '<input name="uploads[]" type="file" multiple>',
            ],
            'string-backed name' => [
                BackedString::VALUE,
                false,
                'value',
                '<input name="value" type="file">',
            ],
            'string-backed name with multiple' => [
                BackedString::VALUE,
                true,
                'value[]',
                '<input name="value[]" type="file" multiple>',
            ],
            'integer-backed name' => [
                BackedInteger::VALUE,
                false,
                '1',
                '<input name="1" type="file">',
            ],
            'integer-backed name with multiple' => [
                BackedInteger::VALUE,
                true,
                '1[]',
                '<input name="1[]" type="file" multiple>',
            ],
            'unit enum name' => [
                Unit::value,
                false,
                'value',
                '<input name="value" type="file">',
            ],
            'unit enum name with multiple' => [
                Unit::value,
                true,
                'value[]',
                '<input name="value[]" type="file" multiple>',
            ],
            'stringable name' => [
                new class implements Stringable {
                    public function __toString(): string
                    {
                        return 'uploads';
                    }
                },
                false,
                'uploads',
                '<input name="uploads" type="file">',
            ],
            'stringable name with multiple' => [
                new class implements Stringable {
                    public function __toString(): string
                    {
                        return 'uploads';
                    }
                },
                true,
                'uploads[]',
                '<input name="uploads[]" type="file" multiple>',
            ],
            'arrayable stringable name' => [
                new class implements Stringable {
                    public function __toString(): string
                    {
                        return 'uploads[]';
                    }
                },
                false,
                'uploads[]',
                '<input name="uploads[]" type="file">',
            ],
            'arrayable stringable name with multiple' => [
                new class implements Stringable {
                    public function __toString(): string
                    {
                        return 'uploads[]';
                    }
                },
                true,
                'uploads[]',
                '<input name="uploads[]" type="file" multiple>',
            ],
        ];
    }
}
