# Business Requirements — ksf_FA_HRM_PayGrades

**Package:** `ksfraser/ksf-fa-hrm-paygrades`
**Version:** `1.0.0`
**Namespace:** `Ksfraser\FrontAccounting\HRM\PayGrades\*`
**Module sequence:** PG (Pay Grades)

---

## BR-PG-001 — Pay grade master data

**Status:** IMPLEMENTED

The system SHALL provide `ksf_FA_HRM_PayGrades` as the owning module for salary
grade master data. Pay grades use ref codes for cross-referencing from employee
pay assignments.

1. Pay grades SHALL have a unique ref code (`grade_code`) used for cross-reference.
2. Pay grades SHALL define min/max salary bands.
3. Pay grades SHALL define pay frequency (Monthly|BiWeekly|Weekly|Hourly|Annually).
4. Consuming modules resolve grades by ref code, not by numeric id.

---

## BR-PG-002 — Resolved DTO for RelatedTo

**Status:** IMPLEMENTED

Pay Grades SHALL build resolved display data for RelatedTo display.

1. Resolved data wraps a `RelatedRecordDto` with resolved fields,
   overridable labels, and a URL.
2. `fieldMap()` returns the field name => display label mapping.
3. `listAll()` returns resolved pay grade data for summary table display.

---

## BR-PG-003 — Cross-reference design

**Status:** IMPLEMENTED

Pay grade ref codes are used as cross-reference keys in employee pay assignment
modules (`ksf_FA_HRM_PayRates`). No direct foreign key constraints — ref codes
are resolved at runtime through the pay grade service.

