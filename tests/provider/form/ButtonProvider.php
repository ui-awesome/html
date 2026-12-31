<?php

declare(strict_types=1);

namespace uiawesome\html\tests\provider\form;

use Closure;
use uiawesome\html\core\attribute\exception\Message as AttributeMessage;
use uiawesome\html\core\attribute\validation\Syntax;
use uiawesome\html\core\attribute\values\{Attribute, ElementAttribute, GlobalAttribute, PopoverTargetAction};
use uiawesome\html\form\Button;
use uiawesome\html\form\values\ButtonType;
use uiawesome\html\helper\Enum;
use uiawesome\html\helper\exception\Message;

use function implode;

/**
 * Data provider for {@see \uiawesome\html\tests\form\ButtonTest} test cases.
 */
final class ButtonProvider
{
    /**
     * @return array<string, array{Closure(): Button, string}>
     */
    public static function invalidAttributeValues(): array
    {
        return [
            'popovertargetaction outside list' => [
                static fn(): Button => Button::tag()->popoverTargetAction('invalid-value'),
                Message::VALUE_NOT_IN_LIST->getMessage(
                    'invalid-value',
                    ElementAttribute::POPOVERTARGETACTION->value,
                    implode("', '", Enum::normalizeStringArray(PopoverTargetAction::cases())),
                ),
            ],
            'tabindex not an integer' => [
                static fn(): Button => Button::tag()->tabIndex('invalid-value'),
                AttributeMessage::ATTRIBUTE_INVALID_VALUE->getMessage(
                    'invalid-value',
                    GlobalAttribute::TABINDEX->value,
                    Syntax::INTEGER->expected(),
                ),
            ],
            'type outside list' => [
                static fn(): Button => Button::tag()->type('invalid-value'),
                Message::VALUE_NOT_IN_LIST->getMessage(
                    'invalid-value',
                    Attribute::TYPE->value,
                    implode("', '", Enum::normalizeStringArray(ButtonType::cases())),
                ),
            ],
        ];
    }

    /**
     * @return array<string, array{PopoverTargetAction|string, string}>
     */
    public static function popoverTargetAction(): array
    {
        return [
            'hide' => [
                'hide',
                'hide',
            ],
            'show' => [
                'show',
                'show',
            ],
            'toggle' => [
                'toggle',
                'toggle',
            ],
            'HIDE' => [
                PopoverTargetAction::HIDE,
                'hide',
            ],
            'SHOW' => [
                PopoverTargetAction::SHOW,
                'show',
            ],
            'TOGGLE' => [
                PopoverTargetAction::TOGGLE,
                'toggle',
            ],
        ];
    }

    /**
     * @return array<string, array{ButtonType|string, string}>
     */
    public static function type(): array
    {
        return [
            'button' => [
                'button',
                'button',
            ],
            'reset' => [
                'reset',
                'reset',
            ],
            'submit' => [
                'submit',
                'submit',
            ],
            'BUTTON' => [
                ButtonType::BUTTON,
                'button',
            ],
            'RESET' => [
                ButtonType::RESET,
                'reset',
            ],
            'SUBMIT' => [
                ButtonType::SUBMIT,
                'submit',
            ],
        ];
    }
}
