# UAT-AM-006 — Generate and Post Recurrent Journal Entries

@BABOK Related: UC-AM-007-001, BR-AM-005, FR-AM-007-001

**Objective:** Verify recurrent JEs are generated with correct principal/interest split and posted to GL.

**Preconditions:**
- Loan registered with schedule.
- GL accounts configured for the loan (liability, interest, cash).

**Test Steps:**
1. Open the loan record.
2. In the Recurrent Journal Entries section, click "Generate Entries".
3. Verify preview table shows one entry per payment with Dr/Cr lines.
4. Click "Post to GL".

**Expected Results:**
- One JE per schedule row generated.
- Each entry: Dr Loan Liability (principal), Dr Interest Expense (interest), Cr Cash/Bank (full payment).
- Entries posted via `add_gl_trans`; schedule rows marked posted_to_gl = 1.
- Notification shows count of entries posted.

**Pass/Fail:** ☐ Pass ☐ Fail
