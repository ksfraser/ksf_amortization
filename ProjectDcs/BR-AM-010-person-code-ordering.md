# BR-AM-010 — Person Code Ordering (Oldest to Youngest)

## BR-AM-010-001 — Person Code Reflects Age Order

Within a household, each member is assigned a person code that orders them
from oldest to youngest:

- Person code `1` = oldest member (e.g., parent / grandparent)
- Person code `2` = next oldest
- …
- Person code `N` = youngest member (e.g., child)

## BR-AM-010-002 — Person Codes Assigned Once, Never Renumbered

Person codes are assigned when a household member is first added and are never
changed thereafter. When new members join a household (e.g., remarriage, new
child), they receive the next available code(s) in age order among themselves.
Existing members' codes are never renumbered.

Example: Mom(1) + child(2) + child(3) have accounts. A new spouse marries in
and receives code 4; their child receives code 5. Existing codes 1, 2, 3 remain
unchanged.

## BR-AM-010-003 — Sub-Account Includes Person Code

The calculated sub-account GL code is:

`{main_gl}.{person_code}.{suffix}.{instance}`

The person code appears as the second segment, so all sub-accounts for a given
household member group together under that member's code.

## BR-AM-010-004 — Instance Numbering Per Person

The instance number increments per (main_gl, person_code, account_type)
combination, so the oldest member's first RRSP loan is
`1234.1.RRSP.1`, their second is `1234.1.RRSP.2`, and the youngest member's
first RRSP loan is `1234.5.RRSP.1`.

## BR-AM-010-005 — Household Persons Table

The system maintains a household persons table (`0_ksf_amortization_persons`)
recording each member's household, person code, name, and birth date. Birth date
drives the initial oldest-to-youngest ordering at household creation.

## Relationships

**Use Cases:** `ksf_Amortization/ProjectDcs/UC-AM-010-001-assign-person-codes.md`
**Tests:** UAT-AM-012
