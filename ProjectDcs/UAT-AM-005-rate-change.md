# UAT-AM-005 — Variable Interest Rate Change

@BABOK Related: UC-AM-005-001, BR-AM-005, FR-AM-005-001

**Objective:** Verify a rate change recalculates future interest/principal split and voids/reposts JEs.

**Preconditions:**
- Loan registered with schedule.
- Suffix map contains the loan's registered account type.

**Test Steps:**
1. Open the loan record.
2. In the Loan Events section, select "Change Interest Rate".
3. Enter: Effective Date = 2026-07-01, New Rate % = 7.50, Notes = "Rate adjustment".
4. Click "Record".

**Expected Results:**
- Rate change saved to `0_ksf_amortization_loan_rates`.
- Schedule rows on/after 2026-07-01 recalculated using 7.50% rate.
- Interest portions increase; principal portions decrease; ending balance reaches 0.00 at term end.
- Future JEs voided and re-posted with new splits.

**Pass/Fail:** ☐ Pass ☐ Fail
