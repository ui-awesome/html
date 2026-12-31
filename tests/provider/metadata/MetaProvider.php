<?php

declare(strict_types=1);

namespace uiawesome\html\tests\provider\metadata;

use uiawesome\html\core\attribute\values\{Charset, HttpEquiv};

/**
 * Data provider for {@see \uiawesome\html\tests\metadata\MetaTest} test cases.
 */
final class MetaProvider
{
    /**
     * @return array<string, array{Charset|string, string}>
     */
    public static function charset(): array
    {
        return [
            'utf-8' => [
                'utf-8',
                'utf-8',
            ],
            'UTF_8' => [
                Charset::UTF_8,
                'utf-8',
            ],
        ];
    }

    /**
     * @return array<string, array{HttpEquiv|string, string}>
     */
    public static function httpEquiv(): array
    {
        return [
            'content-security-policy' => [
                'content-security-policy',
                'content-security-policy',
            ],
            'content-type' => [
                'content-type',
                'content-type',
            ],
            'default-style' => [
                'default-style',
                'default-style',
            ],
            'refresh' => [
                'refresh',
                'refresh',
            ],
            'x-ua-compatible' => [
                'x-ua-compatible',
                'x-ua-compatible',
            ],
            'CONTENT_SECURITY_POLICY' => [
                HttpEquiv::CONTENT_SECURITY_POLICY,
                'content-security-policy',
            ],
            'CONTENT_TYPE' => [
                HttpEquiv::CONTENT_TYPE,
                'content-type',
            ],
            'DEFAULT_STYLE' => [
                HttpEquiv::DEFAULT_STYLE,
                'default-style',
            ],
            'REFRESH' => [
                HttpEquiv::REFRESH,
                'refresh',
            ],
            'X_UA_COMPATIBLE' => [
                HttpEquiv::X_UA_COMPATIBLE,
                'x-ua-compatible',
            ],
        ];
    }
}
