# BR-AM-009 — Calculated Sub-Account GL Codes

The system shall calculate GL sub-account codes automatically; users shall not
create account codes themselves.

## BR-AM-009-001 — Main GL Selection

The user selects a main GL account for each of three roles:
- Loan liability reduction
- Interest expense
- Cash / bank credit

## BR-AM-009-002 — Calculated Suffix

The system appends a calculated suffix to each main GL to form a sub-account
code: `{main_gl}.{suffix}.{instance}`

- The suffix is derived from the loan's registered account type
  (RESP, RRSP, TFSA, FHSP, RDSP, RRIF, other).
- A suffix mapping table defines the suffix per account type, with both an
  alpha form (e.g. 'RRSP') and a numeric form (e.g. 2).
- Entries are ordered by cradle-to-grave sort order:
  RESP → RRSP/TFSA/FHSP → RDSP → RRIF.

## BR-AM-009-003 — Alpha vs Numeric Suffix

A system preference (`ksf_amortization_allow_alpha`) controls whether alpha
suffixes are permitted:
- When enabled: alpha suffixes are used (e.g. `1234.RRSP.1`).
- When disabled: numeric suffixes are used (e.g. `1234.2.1`).
- When no numeric suffix exists for a type, alpha is used as fallback.

## BR-AM-009-004 — Instance Numbering

The instance number increments per (main_gl, account_type) combination. The
first loan using main GL 1234 with type RRSP gets `1234.RRSP.1`; the next gets
`1234.RRSP.2`.

## BR-AM-009-005 — Storage

The calculated sub-account code is stored on the loan record for each GL role
and is not user-editable.
