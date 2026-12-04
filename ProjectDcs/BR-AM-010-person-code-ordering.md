# BR-AM-010 — Person Code Ordering (Oldest to Youngest)

## BR-AM-010-001 — Person Code Reflects Age Order

Within a household, each member is assigned a person code that orders them
from oldest to youngest:

- Person code `1` = oldest member (e.g., parent / grandparent)
- Person code `2` = next oldest
- …
- Person code `N` = youngest member (e.g., child)

## BR-AM-010-002 — Sub-Account Includes Person Code

The calculated sub-account GL code is:

`{main_gl}.{person_code}.{suffix}.{instance}`

The person code appears as the second segment, so all sub-accounts for a given
household member group together under that member's code.

## BR-AM-010-003 — Instance Numbering Per Person

The instance number increments per (main_gl, person_code, account_type)
combination, so the oldest member's first RRSP loan is
`1234.1.RRSP.1`, their second is `1234.1.RRSP.2`, and the youngest member's
first RRSP loan is `1234.2.RRSP.1`.
