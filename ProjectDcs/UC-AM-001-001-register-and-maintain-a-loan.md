# UC-AM-001-001 — Register and maintain a loan

@BABOK Related: UC-AM-001-001, BR-AM-001, FR-AM-001-001

Status: Draft — design only
Module: ksf_Amortization

## Summary
A user registers a loan with borrower, dates, rate, principal, term and payment
frequency, and can later view, export or delete it.

## Actors
- Amortization user with `SA_AMORTIZATION_MANAGE`
- Read-only user with `SA_AMORTIZATION_VIEW`

## Preconditions
- Module activated; loan and schedule tables exist.

## Main flow
1. Enter borrower name/type, start date, annual rate, principal, term, payments
   per year and optional contracted payment.
2. The system stores the loan in `0_ksf_amortization_loans` and calculates the
   full PMT amortization schedule (one row per payment).
3. The user views the register and the per-loan schedule.
4. The user can export register/schedule data as CSV.
5. The user can delete a loan, removing its schedule.

## Alternate flows
- **1a. Invalid input:** required fields and rate/term bounds are validated.
- **5a. Posted entries exist:** deletion is blocked or requires voiding first.

## Postconditions
- The loan and its schedule are consistent; access is governed by the security
  area.

## Acceptance
- Register, view, export, delete and security per UAT-AM-001/002/008/009/010.

## Relationships

**Parent:** `ksf_Amortization/ProjectDcs/BR-AM-001-loan-register.md`
**Children:** _none_
**Requirements covered:** BR-AM-001, FR-AM-001-001
**Tests:** UAT-AM-001, UAT-AM-002, UAT-AM-008, UAT-AM-009, UAT-AM-010
