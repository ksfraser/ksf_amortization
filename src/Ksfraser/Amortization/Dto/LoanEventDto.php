<?php
declare(strict_types=1);

namespace Ksfraser\Amortization\Dto;

/**
 * A loan event (extra payment, skip payment, double payment, lump sum).
 *
 * @since 1.0.0
 *
 * @BABOK Related: FR-AM-005-001 (record loan event)
 */
class LoanEventDto
{
    /** @var int|null */
    public $id;
    /** @var int loan id */
    public $loanId;
    /** @var string 'extra' | 'skip' */
    public $eventType;
    /** @var string YYYY-MM-DD */
    public $eventDate;
    /** @var float amount */
    public $amount;
    /** @var string notes */
    public $notes;

    /**
     * @param array $data
     */
    public function __construct(array $data = [])
    {
        $this->id       = $data['id'] ?? null;
        $this->loanId   = (int)($data['loanId'] ?? 0);
        $this->eventType= $data['eventType'] ?? 'extra';
        $this->eventDate= $data['eventDate'] ?? '';
        $this->amount   = (float)($data['amount'] ?? 0.0);
        $this->notes    = $data['notes'] ?? '';
    }

    /** @return array */
    public function toArray(): array
    {
        return [
            'id'        => $this->id,
            'loanId'    => $this->loanId,
            'eventType' => $this->eventType,
            'eventDate' => $this->eventDate,
            'amount'    => $this->amount,
            'notes'     => $this->notes,
        ];
    }
}
