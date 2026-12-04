<?php
declare(strict_types=1);

namespace Ksfraser\Amortization\Dto;

/**
 * A suffix mapping entry: account type -> display suffix + cradle-to-grave order.
 *
 * @since 1.0.0
 */
class GlSuffixMapDto
{
    /** @var int|null */
    public $id;
    /** @var string e.g. 'RESP', 'RRSP', 'TFSA', 'FHSP', 'RDSP', 'RRIF' */
    public $accountType;
    /** @var string|null alpha suffix, e.g. 'RESP' (null when numeric-only) */
    public $suffixAlpha;
    /** @var int|null numeric suffix, e.g. 1 (null when alpha-only) */
    public $suffixNumeric;
    /** @var int cradle-to-grave sort order (lower = earlier in life) */
    public $sortOrder;
    /** @var bool */
    public $isActive;

    /**
     * @param array $data
     */
    public function __construct(array $data = [])
    {
        $this->id          = $data['id'] ?? null;
        $this->accountType = $data['accountType'] ?? '';
        $this->suffixAlpha = $data['suffixAlpha'] ?? null;
        $this->suffixNumeric = $data['suffixNumeric'] ?? null;
        $this->sortOrder   = (int)($data['sortOrder'] ?? 0);
        $this->isActive    = !empty($data['isActive']);
    }

    /** @return array */
    public function toArray(): array
    {
        return [
            'id'           => $this->id,
            'accountType'  => $this->accountType,
            'suffixAlpha'  => $this->suffixAlpha,
            'suffixNumeric'=> $this->suffixNumeric,
            'sortOrder'    => $this->sortOrder,
            'isActive'     => $this->isActive,
        ];
    }
}

/**
 * A calculated sub-account code and its components.
 *
 * @since 1.0.0
 */
class GlSubAccountDto
{
    /** @var string main GL account, e.g. '1234' */
    public $mainGl;
    /** @var string account type, e.g. 'RRSP' */
    public $accountType;
    /** @var string suffix used, e.g. 'RRSP' or '2' */
    public $suffix;
    /** @var int instance number, e.g. 1 */
    public $instance;
    /** @var string full calculated code, e.g. '1234.RRSP.1' or '1234.2.1' */
    public $fullCode;

    /**
     * @param array $data
     */
    public function __construct(array $data = [])
    {
        $this->mainGl     = $data['mainGl'] ?? '';
        $this->accountType= $data['accountType'] ?? '';
        $this->suffix     = $data['suffix'] ?? '';
        $this->instance   = (int)($data['instance'] ?? 0);
        $this->fullCode   = $data['fullCode'] ?? '';
    }

    /** @return array */
    public function toArray(): array
    {
        return [
            'mainGl'      => $this->mainGl,
            'accountType' => $this->accountType,
            'suffix'      => $this->suffix,
            'instance'    => $this->instance,
            'fullCode'    => $this->fullCode,
        ];
    }
}
