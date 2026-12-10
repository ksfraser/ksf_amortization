# FR-AM-009-001 — Select Main GL Accounts

When registering a loan, the user shall select a main GL account for each of
three roles:
- Loan liability reduction
- Interest expense
- Cash / bank credit

# FR-AM-009-002 — Calculate Sub-Account Code

The system shall calculate the sub-account GL code automatically as
`{main_gl}.{person_code}.{suffix}.{instance}`:
- The main GL comes from user selection per GL role.
- The person code identifies the household member (oldest to youngest).
- The suffix is derived from the registered account type per the suffix map.
- The instance number increments per (main_gl, person_code, account_type).

# FR-AM-009-003 — Suffix Alpha vs Numeric

The system shall respect the `ksf_amortization_allow_alpha` system preference:
- When enabled: alpha suffixes are used (e.g. `1234.1.RRSP.1`).
- When disabled: numeric suffixes are used (e.g. `1234.1.2.1`).
- When no numeric suffix exists for a type, alpha is used as fallback.

# FR-AM-009-004 — Sub-Account Read-Only

The calculated sub-account code shall be stored on the loan record for each GL
role and shall not be user-editable.

## Relationships

**Use Cases:** `ksf_Amortization/ProjectDcs/UC-AM-009-001-calculate-sub-account-gl-codes.md`
**Tests:** UAT-AM-011
