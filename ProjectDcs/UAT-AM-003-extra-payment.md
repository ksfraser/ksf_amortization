# UAT-AM-003 — Record Extra Payment

@BABOK Related: UC-AM-005-001, BR-AM-005, FR-AM-005-001

**Objective:** Verify an extra (principal-only) payment recalculates the schedule and voids/reposts future JEs.

**Preconditions:**
- Loan registered with schedule and posted JEs (UAT-AM-001).
- At least one future schedule row not yet posted to GL.

**Test Steps:**
1. Open the loan record.
2. In the Loan Events section, select "Extra Payment (principal)".
3. Enter: Date = 2026-06-01, Amount = 2000.00, Notes = "Bonus payment".
4. Click "Record".

**Expected Results:**
- Event saved to `0_ksf_amortization_loan_events`.
- Schedule recalculated from 2026-06-01 forward; ending balance reaches 0.00 sooner.
- Future unposted JEs voided (reversing entries) and re-posted under new schedule.
- Notification displayed.

**Pass/Fail:** ☐ Pass ☐ Fail
