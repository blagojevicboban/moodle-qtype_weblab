# Changelog

## 0.2.0 (2026120301), 2026-12-03

- Phase 3: automatic grading with checks ("assertions" in the configuration). Server checks with PHP DOMDocument and
  a CSS parser: dom_exists, dom_count, dom_text, dom_attr, a11y_check (six rules), css_rule_exists. Browser checks
  measured on submit and compared on the server: css_computed, css_computed_count, js_function, js_interaction; they
  count towards the mark only with "gradebrowser": true.
- The checks never reach the browser of the student. Weights and teacher messages per check.
- The review lists every check with its result and the value found. A question without checks stays graded by the
  teacher.
- The checks are validated when the question is saved. Backup and restore keep them (tested).
- Requires filter_weblab 0.3.0.

## 0.1.0 (2026120300), 2026-12-03

- Phase 0 scaffold of qtype_weblab: version, language strings (en, sr_lt, sr_cr), privacy provider and CI.
