# UAT-AM-001 — Register a Loan

@BABOK Related: UC-AM-001-001, BR-AM-001, FR-AM-001-001

**Objective:** Verify a user can register a new loan with all required fields and the system calculates the amortization schedule.

**Preconditions:**
- User has SA_AMORTIZATION_MANAGE access.
- Module is activated; `0_ksf_amortization_loans` and `0_ksf_amortization_schedule` tables exist.

**Test Steps:**
1. Navigate to GL → Loans.
2. Complete the loan entry form:
   - Borrower Name: "John Doe"
   - Borrower Type: Customer
   - Registered Account Type: RRSP
   - Person Code: 1
   - Start Date: 2026-01-01
   - Annual Interest Rate: 5.00
   - Initial Principal: 10000.00
   - Term (years): 1
   - Payments per Year: 12
   - GL Liability (Main): 1234
   - GL Interest (Main): 6200
   - GL Cash/Bank (Main): 1000
3. Click "Register Loan".

**Expected Results:**
- Loan is created; loan ID assigned.
- Amortization schedule generated with 12 rows.
- First row beginning balance = 10000.00; last row ending balance = 0.00.
- Sub-account GL codes calculated: `1234.1.2.1` (assuming numeric suffix, instance 1).
- GL origination entry posted: Dr Cash/Bank 10000.00, Cr Loan Liability 10000.00.
- Notification displayed: "Loan #N registered and schedule calculated."

**Pass/Fail:** ☐ Pass ☐ Fail

**Actual Result:** _________________________________
