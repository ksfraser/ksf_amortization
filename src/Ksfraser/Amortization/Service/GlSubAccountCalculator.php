<?php
declare(strict_types=1);

namespace Ksfraser\Amortization\Service;

use Ksfraser\Amortization\Dto\GlSubAccountDto;
use Ksfraser\Amortization\Dto\GlSuffixMapDto;

/**
 * GlSubAccountCalculator — pure calculation of sub-account GL codes.
 *
 * Given a main GL account, an account type, a suffix, and an instance number,
 * builds the full sub-account code: {mainGl}.{suffix}.{instance}.
 *
 * Framework-agnostic: no database access.
 *
 * @since 1.0.0
 * @BABOK Related: FR-AM-009 (calculated sub-account GL codes)
 */
class GlSubAccountCalculator
{
    /** @var bool whether alpha suffixes are permitted */
    private $allowAlpha;

    /**
     * @param bool $allowAlpha
     */
    public function __construct(bool $allowAlpha = false)
    {
        $this->allowAlpha = $allowAlpha;
    }

    /**
     * Select the suffix for an account type based on the suffix map and alpha setting.
     *
     * @param GlSuffixMapDto $map
     * @return string the suffix string (alpha or numeric)
     * @throws \InvalidArgumentException when no usable suffix exists
     */
    public function selectSuffix(GlSuffixMapDto $map): string
    {
        if ($this->allowAlpha && $map->suffixAlpha !== null && $map->suffixAlpha !== '') {
            return $map->suffixAlpha;
        }
        if ($map->suffixNumeric !== null) {
            return (string) $map->suffixNumeric;
        }
        // No numeric suffix available; fall back to alpha if present.
        if ($map->suffixAlpha !== null && $map->suffixAlpha !== '') {
            return $map->suffixAlpha;
        }
        throw new \InvalidArgumentException(
            sprintf('No usable suffix for account type "%s" (allowAlpha=%s)', $map->accountType, $this->allowAlpha ? 'true' : 'false')
        );
    }

    /**
     * Build the full sub-account code.
     *
     * Format: {mainGl}.{suffix}.{instance}
     *
     * @param string $mainGl
     * @param string $suffix
     * @param int $instance
     * @return string
     */
    public function buildCode(string $mainGl, string $suffix, int $instance): string
    {
        return sprintf('%s.%s.%d', $mainGl, $suffix, $instance);
    }

    /**
     * Full calculation: given main GL, account type, suffix map entry, and instance,
     * return a populated GlSubAccountDto.
     *
     * @param string $mainGl
     * @param string $accountType
     * @param GlSuffixMapDto $map
     * @param int $instance
     * @return GlSubAccountDto
     */
    public function calculate(string $mainGl, string $accountType, GlSuffixMapDto $map, int $instance): GlSubAccountDto
    {
        $suffix = $this->selectSuffix($map);
        $fullCode = $this->buildCode($mainGl, $suffix, $instance);

        return new GlSubAccountDto([
            'mainGl'      => $mainGl,
            'accountType' => $accountType,
            'suffix'      => $suffix,
            'instance'    => $instance,
            'fullCode'    => $fullCode,
        ]);
    }

    /**
     * @return bool
     */
    public function isAllowAlpha(): bool
    {
        return $this->allowAlpha;
    }
}

/**
 * Contract for sub-account GL code resolution.
 *
 * Implemented by the FA adapter (ksf_FA_Amortization) where the suffix map
 * and instance tracking tables are available.
 *
 * @since 1.0.0
 */
interface GlSubAccountInterface
{
    /**
     * Calculate the sub-account code for a main GL + account type.
     * Increments and persists the instance counter.
     *
     * @param string $mainGl
     * @param string $accountType
     * @return GlSubAccountDto
     * @throws \InvalidArgumentException when the account type has no suffix mapping
     * @throws \RuntimeException when the instance counter cannot be allocated
     */
    public function calculate(string $mainGl, string $accountType): GlSubAccountDto;

    /**
     * Reserve (but do not increment) the next instance for a main GL + type,
     * returning what the code would be without persisting.
     *
     * @param string $mainGl
     * @param string $accountType
     * @return GlSubAccountDto
     */
    public function peek(string $mainGl, string $accountType): GlSubAccountDto;

    /**
     * List all suffix map entries, ordered by cradle-to-grave sort order.
     *
     * @return GlSuffixMapDto[]
     */
    public function listSuffixMap(): array;
}
