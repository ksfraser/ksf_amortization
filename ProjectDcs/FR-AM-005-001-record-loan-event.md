# FR-AM-005-001 — Record Loan Event

When a user records a loan event (extra payment, skip payment, double payment,
or annual lump-sum payment) against a registered loan, the system shall:
1. Validate the event date (YYYY-MM-DD) and amount (> 0).
2. Persist the event to `0_ksf_amortization_loan_events` with date, amount,
   type, and notes.
3. Recalculate the amortization schedule from the event date forward,
   applying the cumulative effect of all events on or before that date.
4. Void and re-post future journal entries under the recalculated schedule.

Acceptance criteria:
- A new loan event row exists in `0_ksf_amortization_loan_events`.
- Future schedule rows are regenerated to reflect the event.
- Future journal entries are voided (reversing entry) and re-posted.

# FR-AM-005-002 — Record Extra Payment

A user shall be able to record a principal-only extra payment. The balance is
reduced by the event amount and future schedule rows are recalculated.

# FR-AM-005-003 — Record Skip Payment

A user shall be able to record a skipped (deferred) payment. The skipped amount
is added back to the balance and future schedule rows are recalculated.

# FR-AM-005-004 — Record Double Payment

A user shall be able to record a double payment (one regular payment early).
This is treated as an extra payment equal to one regular payment.

# FR-AM-005-005 — Record Annual Lump-Sum Payment

A user shall be able to record an annual lump-sum payment. This is treated as
an extra payment; it recurs annually if desired.

## Relationships

**Use Cases:** `ksf_Amortization/ProjectDcs/UC-AM-005-001-record-loan-events.md`
**Tests:** UAT-AM-003, UAT-AM-004, UAT-AM-005
