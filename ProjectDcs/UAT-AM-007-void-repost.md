# UAT-AM-007 — Void and Re-Post on Schedule Change

@BABOK Related: UC-AM-007-001, BR-AM-005, FR-AM-007-001

**Objective:** Verify an extra payment triggers void-and-repost of future JEs.

**Preconditions:**
- Loan with posted recurrent JEs for future payments.
- User records an extra payment affecting future rows.

**Test Steps:**
1. Open the loan record.
2. Record an extra payment of 1000.00 effective on a future date.
3. Check the GL for reversing entries on future scheduled payment dates.
4. Verify new JEs posted under the recalculated schedule.

**Expected Results:**
- Reversing entries posted for each future row that was already posted.
- New JEs posted for the recalculated schedule.
- Net GL effect reflects the extra principal payment.

**Pass/Fail:** ☐ Pass ☐ Fail
