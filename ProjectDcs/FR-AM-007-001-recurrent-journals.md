# FR-AM-007-001 — Generate Recurrent Journal Entries

For every loan, the system shall generate recurrent journal entries — one per
scheduled payment — posting the principal / interest split:
- Dr Loan Liability (principal portion)
- Dr Interest Expense (interest portion)
- Cr Cash / Bank (full payment)

The user shall select the related GL accounts:
- loan liability account
- interest expense account
- cash / bank account

Acceptance criteria:
- One journal entry exists per schedule row.
- Each entry's lines split principal and interest correctly.
- The cash/bank line equals the full payment amount.

# FR-AM-007-002 — Post Recurrent Journal Entries

The system shall post all generated recurrent journal entries to the GL via
FA's `add_gl_trans`, marking each schedule row as posted.

# FR-AM-008-001 — Void and Re-Post on Schedule Change

When a loan event changes future schedule rows, the system shall:
1. Void any already-posted journal entries for those future rows via a
   reversing entry (debit/credit reversed).
2. Re-post regenerated journal entries from the recalculated schedule.

Past (already-due) entries are left as-is.

## Relationships

**Use Cases:** `ksf_Amortization/ProjectDcs/UC-AM-007-001-recurrent-journal-entries.md`
**Tests:** UAT-AM-006, UAT-AM-007
