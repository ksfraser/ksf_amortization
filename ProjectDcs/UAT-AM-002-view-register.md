# UAT-AM-002 — View Loan Register

@BABOK Related: UC-AM-001-001, BR-AM-001, FR-AM-001-001

**Objective:** Verify the loan register lists all loans with pagination and sub-account GL codes.

**Preconditions:**
- At least one loan registered (UAT-AM-001).
- User has SA_AMORTIZATION_VIEW access.

**Test Steps:**
1. Navigate to GL → Loans.
2. Verify the loans table displays the registered loan.
3. Verify columns include: Loan #, Borrower Name, Type, Person Code, Start Date, Rate, Principal, Term, Regular Payment, Status, and sub-account GL codes.
4. Verify sub-account code matches format `{main_gl}.{person_code}.{suffix}.{instance}`.

**Expected Results:**
- Loan row visible with all fields correct.
- Sub-account GL code displayed (e.g., `1234.1.2.1`).

**Pass/Fail:** ☐ Pass ☐ Fail
