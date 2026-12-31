<?php

declare(strict_types=1);

namespace uiawesome\html\tests\provider\form;

use Closure;
use uiawesome\html\core\attribute\validation\Syntax;
use uiawesome\html\core\attribute\values\GlobalAttribute;
use uiawesome\html\form\InputColor;
use uiawesome\html\form\values\Colorspace;
use uiawesome\html\helper\Enum;
use uiawesome\html\helper\exception\Message;

use function implode;

/**
 * Data provider for {@see \uiawesome\html\tests\form\InputColorTest} test cases.
 */
final class InputColorProvider
{
    /**
     * @return array<string, array{Closure(): InputColor, string}>
     */
    public static function invalidAttributeValues(): array
    {
        return [
            'colorspace outside list' => [
                static fn(): InputColor => InputColor::tag()->colorspace('invalid-value'),
                Message::VALUE_NOT_IN_LIST->getMessage(
                    'invalid-value',
                    'colorspace',
                    implode("', '", Enum::normalizeStringArray(Colorspace::cases())),
                ),
            ],
            'tabindex not an integer' => [
                static fn(): InputColor => InputColor::tag()->tabIndex('invalid-value'),
                \uiawesome\html\core\attribute\exception\Message::ATTRIBUTE_INVALID_VALUE->getMessage(
                    'invalid-value',
                    GlobalAttribute::TABINDEX->value,
                    Syntax::INTEGER->expected(),
                ),
            ],
        ];
    }
}
