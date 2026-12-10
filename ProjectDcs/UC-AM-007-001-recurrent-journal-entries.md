# UC-AM-007-001 — Generate, post, void and re-post recurrent journal entries

@BABOK Related: UC-AM-007-001, BR-AM-005, FR-AM-007-001

Status: Draft — design only
Module: ksf_Amortization

## Summary
For each schedule row the system generates and posts a recurrent journal entry
splitting principal and interest, and voids/re-posts affected future entries when
the schedule changes.

## Actors
- Amortization user / accountant

## Preconditions
- Loan schedule exists; liability, interest and cash/bank GL accounts are chosen.

## Main flow
1. Select (or create) the liability, interest-expense and cash/bank accounts.
2. Generate one journal entry per schedule row: Dr liability, Dr interest,
   Cr cash/bank for the full payment.
3. Post each entry via FA `add_gl_trans` and mark the row posted.
4. When an event changes future rows: void posted future entries with a reversing
   entry, then re-post regenerated entries.
5. Leave already-due (past) entries unchanged.

## Alternate flows
- **2a. Missing GL selection:** generation is blocked with a clear prompt.
- **4a. Nothing posted yet:** only the new entries are posted.

## Postconditions
- GL reflects per-payment principal/interest; future voids net to zero and are
  replaced by re-posted entries.

## Acceptance
- Generate/post and void/re-post per UAT-AM-006/007.

## Relationships

**Parent:** `ksf_Amortization/ProjectDcs/BR-AM-005-loan-events.md`
**Children:** _none_
**Requirements covered:** BR-AM-005, FR-AM-007-001
**Tests:** UAT-AM-006, UAT-AM-007
