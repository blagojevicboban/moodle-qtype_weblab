# WebLab question type for Moodle (qtype_weblab)

Web programming questions: the student writes HTML, CSS and JavaScript and sees the page live in the secure WebLab
preview (from `filter_weblab`), with a console and a Desktop / Tablet / Mobile width switch.

**Status: 0.4.0 alpha.** A question with checks is graded automatically; a question without checks is graded by the
teacher, like an essay. The review lists every check with its result.

## What's New in v0.4.0

- Server check **Valid HTML** (`html_valid`).
- Browser checks for **canvas** drawings (`canvas_calls`, `canvas_pixel`).

## Check builder and solution test

The editing form has a visual builder above the configuration field: add a check by its type, fill in its fields
(selector, expected value, width, weight, message), move or remove it, and switch on browser grading. Every change is
written into the configuration JSON, and a hand edit of the JSON rebuilds the builder.

Under the builder, write a solution as a student would and press Run the checks: the server checks run at once, the
browser checks are measured in hidden frames at their widths, and the result shows every check with the value found and
the mark. The solution is saved with the question (key `solution`) and is never sent to students.

## Checks

The checks are the `assertions` list of the weblab-v1 configuration (Question settings). They never reach the
browser of the student: the page gets only what to measure, never the expected values.

Checked on the server (PHP DOMDocument and a CSS parser), always count towards the mark:

| type | fields | passes when |
| --- | --- | --- |
| `dom_exists` | `selector` | an element matches |
| `dom_count` | `selector`, `expected` or `min` / `max` | the number of matches is in range |
| `dom_text` | `selector`, `expected`, `match` (`equals`, `contains`, `regex`) | the text of the first match fits |
| `dom_attr` | `selector`, `attribute`, `expected` (optional) | every match has the attribute (with that value) |
| `a11y_check` | `rule`: `img_alt`, `input_label`, `heading_order`, `button_name`, `link_name`, `table_headers` | no element breaks the rule |
| `css_rule_exists` | `selector`, `property`, `value`, `atrule` (each optional) | a rule in the CSS has them |
| `html_valid` | `allow` (optional list of rules that are not counted) | the HTML has no unclosed or wrongly nested elements and similar mistakes (the *Check HTML* button of the filter) |

Measured in the browser when the student submits (a hidden sandbox at the width of `viewport`: desktop 1200,
tablet 768, mobile 375 px) and compared on the server:

| type | fields |
| --- | --- |
| `css_computed` | `selector`, `property`, `expected`, `viewport` |
| `css_computed_count` | `selector`, `property` (for example `grid-template-columns`), `expectedTracks`, `viewport` |
| `js_function` | `name`, `args`, `expected` |
| `js_interaction` | `actions` (`click` or `input` with `selector`, `value`), `check` (`selector`, `count` or `min`) |
| `canvas_calls` | `method` (a method of the 2D context, for example `arc`), `count` or `min` (default 1) |
| `canvas_pixel` | `selector` (the canvas), `x`, `y` in canvas pixels, `expected` (`#rrggbb`, `rgb(r, g, b)` or `transparent`), `tolerance` per channel (default 16) |

The canvas checks measure shortly after the page has loaded: drawing that waits for `requestAnimationFrame`, a
timer or the user is not seen.

A browser measurement can be changed by a student who knows the browser tools, so browser checks are shown as
information and do not count, unless the configuration has `"gradebrowser": true`.

Every check can have `weight` (default 1) and `message` (shown instead of the generated description). The mark is
the weighted share of passed checks.

```json
"assertions": [
    {"type": "dom_count", "selector": ".grid > article", "expected": 3},
    {"type": "css_rule_exists", "selector": ".grid", "property": "display", "value": "grid", "weight": 2},
    {"type": "css_computed", "selector": ".grid", "property": "column-gap", "expected": "16px", "viewport": "mobile"}
]
```

## Requirements

Moodle 4.5 to 5.3, PHP 8.2 or later, `filter_weblab` 0.5.0 or later.

## License

GNU GPL v3 or later.
