<?php

declare(strict_types=1);

namespace Clothyyy\Cms\Tests;

use Clothyyy\Cms\LocaleContentResolver;
use PHPUnit\Framework\TestCase;

class LocaleContentResolverTest extends TestCase
{
    private LocaleContentResolver $resolver;

    protected function setUp(): void
    {
        $this->resolver = new LocaleContentResolver();
    }

    public function testResolvesRegionalFallbackBeforeDefaultLocale(): void
    {
        $translations = [
            'en-US' => ['headline' => 'Autumn Silk Archive'],
            'fr-FR' => ['headline' => 'Archives de Soie d\'Automne'],
        ];

        $result = $this->resolver->resolve($translations, 'fr-CH');

        $this->assertSame('fr-FR', $result['resolved_locale']);
        $this->assertTrue($result['is_fallback']);
        $this->assertSame('ltr', $result['direction']);
        $this->assertSame('Archives de Soie d\'Automne', $result['content']['headline']);
    }

    public function testDetectsRightToLeftLocaleDirection(): void
    {
        $translations = [
            'en-US' => ['headline' => 'Atelier Privé'],
            'ar-AE' => ['headline' => 'دار الأزياء الراقية'],
        ];

        $result = $this->resolver->resolve($translations, 'ar-SA');

        $this->assertSame('ar-AE', $result['resolved_locale']);
        $this->assertSame('rtl', $result['direction']);
        $this->assertTrue($result['is_fallback']);
    }
}
