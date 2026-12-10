# UC-AM-009-001 — Calculate sub-account GL codes

@BABOK Related: UC-AM-009-001, BR-AM-009, FR-AM-009-001

Status: Draft — design only
Module: ksf_Amortization

## Summary
Users select a main GL for each role; the system derives sub-account codes as
`{main_gl}.{person_code}.{suffix}.{instance}` without users creating codes.

## Actors
- Amortization user

## Preconditions
- Main GL accounts are known; a person code exists for the household member.

## Main flow
1. Select the main GL for loan liability, interest expense and cash/bank.
2. Derive the suffix from the loan account type (RESP, RRSP, TFSA, FHSP, RDSP,
   RRIF, other) using the suffix mapping table.
3. Choose alpha or numeric suffix per the `ksf_amortization_allow_alpha`
   preference (alpha fallback when no numeric exists).
4. Increment the instance per (main_gl, person_code, account_type).
5. Store and order entries cradle-to-grave: RESP → RRSP/TFSA/FHSP → RDSP → RRIF.

## Alternate flows
- **3a. Alpha disabled and numeric missing:** alpha is used as fallback.

## Postconditions
- Each loan role has a unique, deterministic sub-account code.

## Acceptance
- Code composition, alpha/numeric toggle and instance numbering per
  UAT-AM-011.

## Relationships

**Parent:** `ksf_Amortization/ProjectDcs/BR-AM-009-sub-account-gl-codes.md`
**Children:** _none_
**Requirements covered:** BR-AM-009, FR-AM-009-001
**Tests:** UAT-AM-011
