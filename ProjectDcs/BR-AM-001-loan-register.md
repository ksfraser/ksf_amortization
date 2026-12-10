# BR-AM-001 — Loan Register

A user shall be able to register a loan by supplying:
- borrower name and type,
- start (origination / first-payment) date,
- annual interest rate,
- initial principal,
- term in years,
- payments per year,
- optionally a contracted payment amount.

The system shall store each loan as a row in the loan register and compute its
amortization schedule.

# BR-AM-002 — Amortization Schedule Calculation

For every registered loan the system shall calculate a complete amortization
schedule using the PMT formula, producing one row per payment with:
- payment number,
- payment date,
- beginning balance,
- payment amount,
- principal portion,
- interest portion,
- ending balance.

The final payment shall be adjusted so the ending balance reaches 0.00.

# BR-AM-003 — GL Journal Entries

For every payment row the system shall produce the appropriate general-ledger
journal entries (loan liability reduction, interest expense, cash/bank credit),
selecting or creating the related GL accounts.

# BR-AM-004 — GL Account Selection

The user shall be able to select (or create) the related GL accounts:
- loan liability account,
- interest expense account,
- cash / bank account.

## Relationships

**Use Cases:** `ksf_Amortization/ProjectDcs/UC-AM-001-001-register-and-maintain-a-loan.md`
**Tests:** UAT-AM-001, UAT-AM-002, UAT-AM-008, UAT-AM-009, UAT-AM-010
