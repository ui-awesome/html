<?php

declare(strict_types=1);

namespace uiawesome\html\tests\provider\metadata;

use uiawesome\html\metadata\values\ShadowRootMode;

/**
 * Data provider for {@see \uiawesome\html\tests\metadata\TemplateTest} test cases.
 */
final class TemplateProvider
{
    /**
     * @return array<string, array{ShadowRootMode|string, string}>
     */
    public static function shadowRootMode(): array
    {
        return [
            'closed' => [
                'closed',
                'closed',
            ],
            'open' => [
                'open',
                'open',
            ],
            'CLOSED' => [
                ShadowRootMode::CLOSED,
                'closed',
            ],
            'OPEN' => [
                ShadowRootMode::OPEN,
                'open',
            ],
        ];
    }
}
