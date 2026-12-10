# FR-AM-010-001 — Assign Person Code by Age

When a household is created, the system shall assign person codes to members
ordered by birth date ascending (oldest = 1, youngest = N).

# FR-AM-010-002 — Person Codes Never Renumbered

Person codes are assigned once and never changed. New members added to a
household receive the next available code(s) in age order among themselves.
Existing members' codes remain unchanged.

# FR-AM-010-003 — Person Code in Sub-Account

The person code shall appear as the second segment of each sub-account GL code:
`{main_gl}.{person_code}.{suffix}.{instance}`.

# FR-AM-010-004 — Household Persons Table

The system shall maintain `0_ksf_amortization_persons` recording each member's
household, person code, name, birth date, and active status. Birth date drives
the initial oldest-to-youngest ordering at household creation.

## Relationships

**Use Cases:** `ksf_Amortization/ProjectDcs/UC-AM-010-001-assign-person-codes.md`
**Tests:** UAT-AM-012
