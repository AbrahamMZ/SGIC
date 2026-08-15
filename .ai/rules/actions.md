---
paths:
  - 'app/Actions/**'
---

# Actions

## Temporal attendance QR tokens
IssueAttendanceQrTokenAction stores only token_hash (TTL 3 minutes). Scan payload prefix is SGIC-ATT:. RecordAttendanceFromQrAction requires active enrollment with group_id; parish-wide events have no group/catechist pivots; assigned events must match the student group. Any admin/secretario/catequista of the same parish may scan; other parish is 403. Reused or expired tokens are 422.
