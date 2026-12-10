# UAT-AM-008 — Export CSV Reports

@BABOK Related: UC-AM-001-001, BR-AM-001, FR-AM-001-001

**Objective:** Verify CSV export of loan register and amortization schedule.

**Preconditions:**
- At least one loan registered.

**Test Steps:**
1. On the Loans page, click "Export Loan Register (CSV)".
2. Verify file downloads with columns: Loan #, Borrower Name, ..., Sub-Account Cash.
3. Open a loan record, click "Export Schedule (CSV)".
4. Verify file downloads with columns: Loan #, Payment #, Payment Date, ..., Ending Balance.

**Expected Results:**
- Both CSV files download correctly.
- Data matches the displayed register/schedule.

**Pass/Fail:** ☐ Pass ☐ Fail
