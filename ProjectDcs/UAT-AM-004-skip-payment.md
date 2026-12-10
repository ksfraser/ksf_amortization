# UAT-AM-004 — Record Skip Payment

@BABOK Related: UC-AM-005-001, BR-AM-005, FR-AM-005-001

**Objective:** Verify a skipped payment adds the amount back to the balance and extends the schedule.

**Preconditions:**
- Loan registered with active schedule.

**Test Steps:**
1. Open the loan record.
2. In the Loan Events section, select "Skip / Defer Payment".
3. Enter: Date = 2026-03-01, Amount = one regular payment, Notes = "Temporary hardship".
4. Click "Record".

**Expected Results:**
- Event saved; balance increased by skipped amount.
- Future schedule rows recalculated; loan term extended.
- Future JEs voided and re-posted.

**Pass/Fail:** ☐ Pass ☐ Fail
