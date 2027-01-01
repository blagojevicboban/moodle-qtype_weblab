# Changelog

## 1.1.0 (2027010101), 2027-01-01

- New option *Lab Tutor hints* of a question: with the plugin `local_labtutor` 0.8.0 or later installed and switched on, students can ask for hints on that question, also in a quiz. Off by default. The option is kept in Moodle XML and in backups.
- Fixed: PHP warnings when questions are imported from Moodle XML.

## 1.0.0 (2027010100), 2027-01-01

- Graduated from beta to `MATURITY_STABLE` (1.0.0) alongside `filter_weblab` 1.0.0.

## 0.12.0 (2026122801), 2026-12-28

- New setting "Use the connection key of CodeLab" (off by default): when this plugin has no runner address and secret of
  its own, the browser checks are measured on the hosted runner whose key is set in tiny_codelab. The request carries
  the site of the key, because a hosted runner does not know the identifier made from the address of the Moodle site.
- The address and secret of your own runner still come first. A hosted runner without a headless browser refuses the
  request, and then the value of the browser of the student counts, as before.

## 0.11.1 (2026122800), 2026-12-28

- Fixed: the feedback of a failed check of an attribute or a text shows the value found (or that the attribute is missing), not the number of elements.

## 0.11.0 (2026122701), 2026-12-27

- Optional headless runner (Site administration, Plugins, Question types, WebLab): the administrator can set the address
  and the secret of their own CodeLab Runner with Playwright. The browser checks that count towards the mark are then
  measured again on that server, and its value replaces the one sent by the browser of the student. Nothing is sent
  while the address is empty.
- The runner measures `css_computed`, `css_computed_count`, `js_function` and `js_interaction` in exercises of three
  files without libraries, media or a fake API. Other checks, and all checks while the runner is not available, keep the
  value of the browser.
- The measurements are cached, so a review or a regrade does not run the same answer again.
- The Privacy API and the description say what is sent to the runner (the files of the answer and a short
  identifier of the site, the same as in tiny_codelab, without the name or id of the student).

## 0.10.1 (2026122700), 2026-12-27

- Added a live status banner with spinner while browser probes measure a quiz response on submit.
- Raised maturity to beta and updated the Marketplace description to include WebLab web project submission.

## 0.10.0 (2026120709), 2026-12-07

- The solution viewer in the editing form now has the media and fake API panes: the author adds pictures, audio and
  video and edits the REST API there, and both are written into the configuration. Removing the last item takes the
  key out again.
- Requires filter_weblab 0.14.1.

## 0.9.0 (2026120708), 2026-12-07

- New browser checks for what a page does with cookies, storage and forms: `cookie_set` (a cookie with this name and optional
  value, or none with `absent`), `storage_item` (an item of localStorage or sessionStorage, with an optional value, or none
  with `absent`) and `form_request` (a form was submitted with this method, action and fields; the actions of the check
  click the submit button). Each runs in a hidden page of its own, the server compares what the page reported. The builder
  has the fields, the editing form checks them and the review describes them.
- Requires filter_weblab 0.14.1.

## 0.8.0 (2026120707), 2026-12-07

- New browser checks for exercises with a fake REST API: `api_state` (the resource has so many items, or has or lacks
  an item, after the actions of the check) and `api_requests` (the page made a request with this method, path with
  `:id` and status, so many times). Both run in a hidden page of their own, wait until every request is answered and
  are compared on the server. The builder has the fields, the editing form checks them and the review describes them.
- The attempt passes the `api` of the question to the hidden pages.
- Requires filter_weblab 0.12.1.

## 0.7.0 (2026120705), 2026-12-07

- The configuration may have media (images, audio, video as data URIs with a source); the editing form checks the
  limits (12 files, 700 KB together). The attempt and the solution viewer pass the allowed hosts of filter_weblab.
- Requires filter_weblab 0.11.0.

## 0.6.0 (2026120701), 2026-12-07

- Rubric for grading by hand: the editing form has a list of criteria with points (at most 12). The student sees the
  criteria under the exercise; in the grading form the teacher ticks them and the mark is filled in in proportion to
  the points, and can still be changed.
- Needs no new capability and no change of the database.

## 0.5.0 (2026120600), 2026-12-06

- Sites of several files: when `files` is a map of paths the response is the whole site. Checks take `file`; new
  server checks `link_resolves` and `same_element_on_pages`. Requires filter_weblab 0.6.0.

## 0.4.0 (2026120500), 2026-12-05

- New server check html_valid ("Valid HTML"): no unclosed or wrongly nested elements and similar mistakes; rules
  that should not count can be listed in allow.
- New browser checks canvas_calls (calls of a canvas method) and canvas_pixel (colour of a pixel, with a tolerance).
- The solution test shows found values that name HTML tags as written.
- Requires filter_weblab 0.5.0.

## 0.3.0 (2026120302), 2026-12-03

- Phase 3b: visual check builder in the editing form. Add checks by type, fill in their fields, move or remove them,
  switch browser grading on; the configuration JSON stays the single source and a hand edit rebuilds the builder.
- Solution test: the teacher writes a solution in the form and runs the checks on it (server checks, browser
  measurements in hidden frames, then the server compares them); the result lists every check with the value found and
  the mark. The solution is saved in the configuration and stripped from what students get.
- New external function qtype_weblab_run_checks (question editing capability).
- Node unit tests of the check model in CI.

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
