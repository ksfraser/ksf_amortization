# UAT-AM-011 — Calculated sub-account GL codes

@BABOK Related: UC-AM-009-001, BR-AM-009, FR-AM-009-001

| | |
|---|---|
| ID | UAT-AM-011 |
| Status | Draft — not executed |
| Module | ksf_Amortization |
| Environment | FA 2.4.19 + ksf_Amortization, MySQL |

## Use Cases

- `ksf_Amortization/ProjectDcs/UC-AM-009-001-calculate-sub-account-gl-codes.md`

## Test Cases

### UAT-AM-011-001-alpha-suffix

**Given** `ksf_amortization_allow_alpha` enabled and an RRSP loan,
**When** the sub-account is calculated,
**Then** it is `1234.1.RRSP.1`.

### UAT-AM-011-002-numeric-suffix

**Given** alpha disabled and a numeric suffix 2 for the type,
**When** the sub-account is calculated,
**Then** it is `1234.1.2.1`.

### UAT-AM-011-003-alpha-fallback

**Given** alpha disabled but no numeric suffix exists for the type,
**When** the sub-account is calculated,
**Then** the alpha suffix is used.

### UAT-AM-011-004-instance-increment

**Given** two RRSP loans on main GL 1234 for person 1,
**When** each is registered,
**Then** the instances are `.1` then `.2`.

## Relationships

**Parent:** `ksf_Amortization/ProjectDcs/UC-AM-009-001-calculate-sub-account-gl-codes.md`
**Requirements covered:** BR-AM-009, FR-AM-009-001
**Tests:** _none_
