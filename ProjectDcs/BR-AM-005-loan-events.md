# BR-AM-005 — Loan Events (Extra / Skip / Double / Lump-Sum Payments)

A user shall be able to record out-of-schedule loan events against a registered
loan:
- Extra payment (principal-only)
- Skip / deferred payment (amount added back to balance)
- Double payment (one regular payment early)
- Annual lump-sum payment

Each event shall be stored with its date, amount, type, and notes.

# BR-AM-006 — Schedule Recalculation After an Event

When a loan event is recorded, the system shall recalculate the amortization
schedule from the event date forward, applying the cumulative effect of all
events on or before that date:
- Extra / lump-sum payments reduce the balance.
- Skip payments increase the balance.

Future schedule rows shall be regenerated so the loan's remaining balance and
payment dates reflect the event.

# BR-AM-007 — Recurrent Journal Entries

For every loan, the system shall generate recurrent journal entries — one per
scheduled payment — posting the principal / interest split:
- Dr Loan Liability (principal portion)
- Dr Interest Expense (interest portion)
- Cr Cash / Bank (full payment)

The user shall select (or create) the related GL accounts:
- loan liability account
- interest expense account
- cash / bank account

# BR-AM-008 — Void and Re-Post on Schedule Change

When a loan event changes future schedule rows, the system shall:
- Void (reverse) any already-posted journal entries for those future rows via a
  reversing entry, and
- Re-post regenerated journal entries from the recalculated schedule.

Past (already-due) entries are left as-is.

## Relationships

**Use Cases:** `ksf_Amortization/ProjectDcs/UC-AM-005-001-record-loan-events.md`, `ksf_Amortization/ProjectDcs/UC-AM-007-001-recurrent-journal-entries.md`
**Tests:** UAT-AM-003, UAT-AM-004, UAT-AM-005, UAT-AM-006, UAT-AM-007
