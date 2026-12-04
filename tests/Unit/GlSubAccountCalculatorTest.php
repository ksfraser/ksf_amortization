<?php
declare(strict_types=1);

namespace Tests\Unit;

use Ksfraser\Amortization\Dto\GlSuffixMapDto;
use Ksfraser\Amortization\Service\GlSubAccountCalculator;
use PHPUnit\Framework\TestCase;

/**
 * @BABOK Related: UT-AM-009-001-001
 */
class GlSubAccountCalculatorTest extends TestCase
{
    public function testAlphaSuffixSelectedWhenAllowed(): void
    {
        $calc = new GlSubAccountCalculator(true);
        $map = new GlSuffixMapDto([
            'accountType' => 'RRSP',
            'suffixAlpha' => 'RRSP',
            'suffixNumeric' => 2,
            'sortOrder' => 20,
        ]);
        $result = $calc->calculate('1234', '1', 'RRSP', $map, 1);
        $this->assertSame('RRSP', $result->suffix);
        $this->assertSame('1234.1.RRSP.1', $result->fullCode);
        $this->assertSame(1, $result->instance);
        $this->assertSame('1', $result->personCode);
    }

    public function testNumericSuffixSelectedWhenAlphaNotAllowed(): void
    {
        $calc = new GlSubAccountCalculator(false);
        $map = new GlSuffixMapDto([
            'accountType' => 'RRSP',
            'suffixAlpha' => 'RRSP',
            'suffixNumeric' => 2,
            'sortOrder' => 20,
        ]);
        $result = $calc->calculate('1234', '1', 'RRSP', $map, 3);
        $this->assertSame('2', $result->suffix);
        $this->assertSame('1234.1.2.3', $result->fullCode);
    }

    public function testAlphaOnlyMapFallsBackToAlphaEvenWhenDisallowed(): void
    {
        $calc = new GlSubAccountCalculator(false);
        $map = new GlSuffixMapDto([
            'accountType' => 'TFSA',
            'suffixAlpha' => 'TFSA',
            'suffixNumeric' => null,
            'sortOrder' => 30,
        ]);
        $result = $calc->calculate('5678', '2', 'TFSA', $map, 1);
        $this->assertSame('TFSA', $result->suffix);
        $this->assertSame('5678.2.TFSA.1', $result->fullCode);
    }

    public function testNumericOnlyMapUsesNumericWhenAlphaAllowed(): void
    {
        $calc = new GlSubAccountCalculator(true);
        $map = new GlSuffixMapDto([
            'accountType' => 'RDSP',
            'suffixAlpha' => null,
            'suffixNumeric' => 5,
            'sortOrder' => 50,
        ]);
        $result = $calc->calculate('9012', '3', 'RDSP', $map, 2);
        $this->assertSame('5', $result->suffix);
        $this->assertSame('9012.3.5.2', $result->fullCode);
    }

    public function testNoUsableSuffixThrows(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $calc = new GlSubAccountCalculator(false);
        $map = new GlSuffixMapDto([
            'accountType' => 'UNKNOWN',
            'suffixAlpha' => null,
            'suffixNumeric' => null,
            'sortOrder' => 99,
        ]);
        $calc->calculate('1234', '1', 'UNKNOWN', $map, 1);
    }

    public function testBuildCodeFormat(): void
    {
        $calc = new GlSubAccountCalculator(true);
        $this->assertSame('100.1.1.1', $calc->buildCode('100', '1', '1', 1));
        $this->assertSame('100.2.RESP.12', $calc->buildCode('100', '2', 'RESP', 12));
    }
}
