# UAT-AM-012 — Person code ordering

@BABOK Related: UC-AM-010-001, BR-AM-010, FR-AM-010-001

| | |
|---|---|
| ID | UAT-AM-012 |
| Status | Draft — not executed |
| Module | ksf_Amortization |
| Environment | FA 2.4.19 + ksf_Amortization, MySQL |

## Use Cases

- `ksf_Amortization/ProjectDcs/UC-AM-010-001-assign-person-codes.md`

## Test Cases

### UAT-AM-012-001-oldest-to-youngest

**Given** a household with members of different ages,
**When** they are first added,
**Then** codes 1..N run oldest to youngest.

### UAT-AM-012-002-never-renumbered

**Given** existing codes 1,2,3 and a new spouse with child,
**When** they join,
**Then** they get codes 4 and 5 and 1,2,3 are unchanged.

### UAT-AM-012-003-sub-account-segment

**Given** person code 5 and main GL 1234 for RRSP,
**When** the sub-account is formed,
**Then** the person code is the second segment.

### UAT-AM-012-004-instance-per-person

**Given** person 5 registers their first RRSP loan,
**When** the sub-account is calculated,
**Then** it ends `.RRSP.1` (per-person instance).

## Relationships

**Parent:** `ksf_Amortization/ProjectDcs/UC-AM-010-001-assign-person-codes.md`
**Requirements covered:** BR-AM-010, FR-AM-010-001
**Tests:** _none_
