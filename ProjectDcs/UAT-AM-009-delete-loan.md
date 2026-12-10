# UAT-AM-009 — Delete a Loan

@BABOK Related: UC-AM-001-001, BR-AM-001, FR-AM-001-001

**Objective:** Verify a loan and its schedule can be deleted.

**Preconditions:**
- Loan registered; no posted JEs (or posted JEs reversed first).

**Test Steps:**
1. On the Loans page, click "Delete" next to the loan.
2. Confirm deletion.

**Expected Results:**
- Loan row removed from `0_ksf_amortization_loans`.
- Schedule rows removed via CASCADE.
- Loan events removed via CASCADE.
- Loan no longer appears in the register.

**Pass/Fail:** ☐ Pass ☐ Fail
