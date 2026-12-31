<?php

declare(strict_types=1);

namespace uiawesome\html\tests\provider\interactive;

use uiawesome\html\interactive\values\Closedby;

/**
 * Data provider for {@see \uiawesome\html\tests\interactive\DialogTest} test cases.
 */
final class DialogProvider
{
    /**
     * @return array<string, array{Closedby|string, string}>
     */
    public static function closedby(): array
    {
        return [
            'any' => [
                'any',
                'any',
            ],
            'closerequest' => [
                'closerequest',
                'closerequest',
            ],
            'none' => [
                'none',
                'none',
            ],
            'ANY' => [
                Closedby::ANY,
                'any',
            ],
            'CLOSEREQUEST' => [
                Closedby::CLOSEREQUEST,
                'closerequest',
            ],
            'NONE' => [
                Closedby::NONE,
                'none',
            ],
        ];
    }
}
