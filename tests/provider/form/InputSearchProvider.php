<?php

declare(strict_types=1);

namespace uiawesome\html\tests\provider\form;

use Closure;
use uiawesome\html\core\attribute\exception\Message;
use uiawesome\html\core\attribute\validation\Syntax;
use uiawesome\html\core\attribute\values\{Attribute, GlobalAttribute};
use uiawesome\html\form\InputSearch;

/**
 * Data provider for {@see \uiawesome\html\tests\form\InputSearchTest} test cases.
 */
final class InputSearchProvider
{
    /**
     * @return array<string, array{Closure(): InputSearch, string}>
     */
    public static function invalidAttributeValues(): array
    {
        return [
            'maxlength below range' => [
                static fn(): InputSearch => InputSearch::tag()->maxlength(-1),
                Message::ATTRIBUTE_INVALID_VALUE->getMessage('-1', Attribute::MAXLENGTH->value, 'value >= 0'),
            ],
            'minlength below range' => [
                static fn(): InputSearch => InputSearch::tag()->minlength(-1),
                Message::ATTRIBUTE_INVALID_VALUE->getMessage('-1', Attribute::MINLENGTH->value, 'value >= 0'),
            ],
            'tabindex not an integer' => [
                static fn(): InputSearch => InputSearch::tag()->tabIndex('invalid-value'),
                Message::ATTRIBUTE_INVALID_VALUE->getMessage('invalid-value', GlobalAttribute::TABINDEX->value, Syntax::INTEGER->expected()),
            ],
        ];
    }
}
