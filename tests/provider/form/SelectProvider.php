<?php

declare(strict_types=1);

namespace uiawesome\html\tests\provider\form;

use Closure;
use uiawesome\html\core\attribute\exception\Message;
use uiawesome\html\core\attribute\values\{Attribute, ElementAttribute};
use uiawesome\html\form\Select;

/**
 * Data provider for {@see \uiawesome\html\tests\form\SelectTest} test cases.
 */
final class SelectProvider
{
    /**
     * @return array<string, array{Closure(): string, string}>
     */
    public static function invalidAttributeValues(): array
    {
        return [
            'multiple selection with a scalar value' => [
                static fn(): string => Select::tag()->multiple(true)->value('dog')->render(),
                Message::ATTRIBUTE_INVALID_VALUE->getMessage(
                    'dog',
                    ElementAttribute::VALUE->value,
                    'array when "multiple" is true',
                ),
            ],
            'single selection with several values' => [
                static fn(): string => Select::tag()->value(['dog', 'cat'])->render(),
                Message::ATTRIBUTE_INVALID_VALUE->getMessage(
                    'dog, cat',
                    ElementAttribute::VALUE->value,
                    'single value unless "multiple" is true',
                ),
            ],
            'size outside range' => [
                static fn(): string => Select::tag()->size('invalid-value')->render(),
                Message::ATTRIBUTE_INVALID_VALUE->getMessage(
                    'invalid-value',
                    Attribute::SIZE->value,
                    'value >= 1',
                ),
            ],
        ];
    }
}
