# UC-AM-005-001 — Record loan events and recalculate the schedule

@BABOK Related: UC-AM-005-001, BR-AM-005, FR-AM-005-001

Status: Draft — design only
Module: ksf_Amortization

## Summary
A user records out-of-schedule loan events and the schedule is recalculated from
the event date forward.

## Actors
- Amortization user

## Preconditions
- A registered loan with a schedule exists.

## Main flow
1. Record an event with date, amount, type and notes: extra (principal-only),
   skip/deferred, double payment, or annual lump-sum.
2. The system stores the event.
3. The schedule is regenerated from the event date, applying all events on or
   before that date (extra/lump-sum reduce balance; skip increases it).
4. Remaining balance and payment dates reflect the change.

## Alternate flows
- **1a. Rate change:** a variable-rate change is treated as an event and future
  rows are recalculated at the new rate.
- **3a. Event before first payment:** schedule is rebuilt from origination.

## Postconditions
- Events are persisted and future schedule rows are consistent with them.

## Acceptance
- Extra, skip, rate-change and recalculation behaviour per UAT-AM-003/004/005.

## Relationships

**Parent:** `ksf_Amortization/ProjectDcs/BR-AM-005-loan-events.md`
**Children:** _none_
**Requirements covered:** BR-AM-005, FR-AM-005-001
**Tests:** UAT-AM-003, UAT-AM-004, UAT-AM-005
