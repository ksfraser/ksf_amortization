# FR-AM-001-001 — Register Loan

When a user submits the loan entry form with valid data (borrower name/type,
start date, interest rate, principal, term years, payments per year, optional
contracted payment), the system shall:
1. Persist the loan to the loan register and assign a loan id.
2. Calculate the regular payment via the PMT formula when no contracted payment
   is supplied.
3. Generate the full amortization schedule.
4. Post the corresponding GL journal entries.

Acceptance criteria:
- A new loan row exists in `0_ksf_amortization_loans`.
- One schedule row exists per payment (`0_ksf_amortization_schedule`).
- GL journal entry lines are created for each payment.

# FR-AM-001-002 — View Loan Register

The system shall list all loans in a summary table (loan id, borrower, principal,
rate, status, regular payment) with pagination and search.

# FR-AM-001-003 — View Amortization Schedule

The system shall display the amortization schedule for a selected loan, one row
per payment, with a running balance.

## Relationships

**Use Cases:** `ksf_Amortization/ProjectDcs/UC-AM-001-001-register-and-maintain-a-loan.md`
**Tests:** UAT-AM-001, UAT-AM-002, UAT-AM-008, UAT-AM-009, UAT-AM-010
