<?php
declare(strict_types=1);

namespace Ksfraser\Amortization\Dto;

/**
 * Recurrent journal template — one per loan — drives the periodic posting of
 * each schedule row's principal / interest split to the GL.
 *
 * @since 1.0.0
 *
 * @BABOK Related: FR-AM-007-001 (generate recurrent journal entries)
 */
class RecurrentJournalTemplateDto
{
    /** @var int|null */
    public $id;
    /** @var int loan id */
    public $loanId;
    /** @var string GL account for loan principal reduction */
    public $loanLiabilityAccount;
    /** @var string GL account for interest expense */
    public $interestExpenseAccount;
    /** @var string GL account for cash/bank credit */
    public $cashBankAccount;
    /** @var string YYYY-MM-DD first posting date */
    public $startDate;
    /** @var int|null number of postings (null = until schedule ends) */
    public $numberOfPostings;
    /** @var string active | suspended | completed */
    public $status;
    /** @var string|null created_at */
    public $createdAt;

    /**
     * @param array $data
     */
    public function __construct(array $data = [])
    {
        $this->id                   = $data['id'] ?? null;
        $this->loanId               = (int)($data['loanId'] ?? 0);
        $this->loanLiabilityAccount = $data['loanLiabilityAccount'] ?? '';
        $this->interestExpenseAccount = $data['interestExpenseAccount'] ?? '';
        $this->cashBankAccount      = $data['cashBankAccount'] ?? '';
        $this->startDate            = $data['startDate'] ?? '';
        $this->numberOfPostings     = isset($data['numberOfPostings']) ? (int)$data['numberOfPostings'] : null;
        $this->status               = $data['status'] ?? 'active';
        $this->createdAt            = $data['createdAt'] ?? null;
    }

    /** @return array */
    public function toArray(): array
    {
        return [
            'id'                     => $this->id,
            'loanId'                 => $this->loanId,
            'loanLiabilityAccount'   => $this->loanLiabilityAccount,
            'interestExpenseAccount' => $this->interestExpenseAccount,
            'cashBankAccount'        => $this->cashBankAccount,
            'startDate'              => $this->startDate,
            'numberOfPostings'       => $this->numberOfPostings,
            'status'                 => $this->status,
            'createdAt'              => $this->createdAt,
        ];
    }
}

/**
 * Single journal entry line to be posted.
 *
 * @since 1.0.0
 *
 * @BABOK Related: FR-AM-007-001 (generate recurrent journal entries)
 */
class JournalEntryLineDto
{
    /** @var string GL account code */
    public $account;
    /** @var string debit | credit */
    public $type;
    /** @var float amount */
    public $amount;
    /** @var string memo */
    public $memo;

    /**
     * @param array $data
     */
    public function __construct(array $data = [])
    {
        $this->account = $data['account'] ?? '';
        $this->type    = $data['type'] ?? 'debit';
        $this->amount  = (float)($data['amount'] ?? 0.0);
        $this->memo    = $data['memo'] ?? '';
    }

    /** @return array */
    public function toArray(): array
    {
        return [
            'account' => $this->account,
            'type'    => $this->type,
            'amount'  => $this->amount,
            'memo'    => $this->memo,
        ];
    }
}

/**
 * A complete journal entry (one posting date) with its lines.
 *
 * @since 1.0.0
 *
 * @BABOK Related: FR-AM-007-001 (generate recurrent journal entries)
 */
class JournalEntryDto
{
    /** @var string posting date YYYY-MM-DD */
    public $postingDate;
    /** @var string reference */
    public $reference;
    /** @var JournalEntryLineDto[] */
    public $lines = [];

    /**
     * @param array $data
     */
    public function __construct(array $data = [])
    {
        $this->postingDate = $data['postingDate'] ?? '';
        $this->reference   = $data['reference'] ?? '';
        $this->lines       = [];
        foreach ($data['lines'] ?? [] as $line) {
            $this->lines[] = $line instanceof JournalEntryLineDto
                ? $line
                : new JournalEntryLineDto((array)$line);
        }
    }

    /** @return array */
    public function toArray(): array
    {
        return [
            'postingDate' => $this->postingDate,
            'reference'   => $this->reference,
            'lines'       => array_map(function ($l) { return $l->toArray(); }, $this->lines),
        ];
    }
}
