# UC-AM-010-001 — Assign and order household person codes

@BABOK Related: UC-AM-010-001, BR-AM-010, FR-AM-010-001

Status: Draft — design only
Module: ksf_Amortization

## Summary
Household members receive a person code ordered oldest to youngest at first
entry and are never renumbered; sub-accounts and instances key off that code.

## Actors
- Amortization user
- System (code assignment)

## Preconditions
- A household exists with members and birth dates.

## Main flow
1. On first addition, assign codes 1..N from oldest to youngest.
2. Store household, person code, name and birth date in
   `0_ksf_amortization_persons`.
3. New members later receive the next available code(s), ordered by age among
   themselves; existing codes are untouched.
4. Sub-accounts use the person code as the second segment; instance numbering is
   per (main_gl, person_code, account_type).

## Alternate flows
- **3a. New spouse and child join:** they take the next codes (e.g. 4 and 5);
  codes 1–3 remain.

## Postconditions
- Person codes are stable and group each member's sub-accounts together.

## Acceptance
- Initial ordering, no-renumber, sub-account segment and per-person instance per
  UAT-AM-012.

## Relationships

**Parent:** `ksf_Amortization/ProjectDcs/BR-AM-010-person-code-ordering.md`
**Children:** _none_
**Requirements covered:** BR-AM-010, FR-AM-010-001
**Tests:** UAT-AM-012
