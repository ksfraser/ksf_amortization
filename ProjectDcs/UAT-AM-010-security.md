# UAT-AM-010 — Security Area Enforcement

@BABOK Related: UC-AM-001-001, BR-AM-001, FR-AM-001-001

**Objective:** Verify SA_AMORTIZATION_VIEW and SA_AMORTIZATION_MANAGE control access.

**Preconditions:**
- Two test users: one with VIEW only, one with MANAGE.

**Test Steps:**
1. Log in as VIEW-only user; navigate to GL → Loans. Verify can view register but "New Loan" tab is not accessible.
2. Log in as MANAGE user; navigate to GL → Loans → New Loan. Verify can create a loan.
3. Log in as user with no amortization access; navigate to GL → Loans. Verify access denied.

**Expected Results:**
- Access correctly granted/denied per security area.
- MANAGE users can create loans; VIEW users cannot.

**Pass/Fail:** ☐ Pass ☐ Fail
