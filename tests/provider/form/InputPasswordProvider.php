<?php

declare(strict_types=1);

namespace uiawesome\html\tests\provider\form;

use Closure;
use uiawesome\html\core\attribute\validation\Syntax;
use uiawesome\html\core\attribute\values\{Attribute, GlobalAttribute, InputMode};
use uiawesome\html\form\InputPassword;
use uiawesome\html\helper\Enum;
use uiawesome\html\helper\exception\Message;

use function implode;

/**
 * Data provider for {@see \uiawesome\html\tests\form\InputPasswordTest} test cases.
 */
final class InputPasswordProvider
{
    /**
     * @return array<string, array{Closure(): InputPassword, string}>
     */
    public static function invalidAttributeValues(): array
    {
        return [
            'inputmode outside list' => [
                static fn(): InputPassword => InputPassword::tag()->inputMode('invalid-value'),
                Message::VALUE_NOT_IN_LIST->getMessage(
                    'invalid-value',
                    GlobalAttribute::INPUTMODE->value,
                    implode("', '", Enum::normalizeStringArray(InputMode::cases())),
                ),
            ],
            'maxlength below range' => [
                static fn(): InputPassword => InputPassword::tag()->maxlength(-1),
                \uiawesome\html\core\attribute\exception\Message::ATTRIBUTE_INVALID_VALUE->getMessage(
                    '-1',
                    Attribute::MAXLENGTH->value,
                    'value >= 0',
                ),
            ],
            'minlength below range' => [
                static fn(): InputPassword => InputPassword::tag()->minlength(-1),
                \uiawesome\html\core\attribute\exception\Message::ATTRIBUTE_INVALID_VALUE->getMessage(
                    '-1',
                    Attribute::MINLENGTH->value,
                    'value >= 0',
                ),
            ],
            'tabindex not an integer' => [
                static fn(): InputPassword => InputPassword::tag()->tabIndex('invalid-value'),
                \uiawesome\html\core\attribute\exception\Message::ATTRIBUTE_INVALID_VALUE->getMessage(
                    'invalid-value',
                    GlobalAttribute::TABINDEX->value,
                    Syntax::INTEGER->expected(),
                ),
            ],
        ];
    }
}
