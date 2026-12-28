# WebLab question type for Moodle (qtype_weblab)

**Website:** [WebLab on CodeLab Edu](https://codelabedu.com/html-css-javascript-sandbox-moodle) · [playground](https://codelabedu.com/play-weblab) · [free question packs](https://codelabedu.com/packs)

Web programming questions: the student writes HTML, CSS and JavaScript and sees the page live in the secure WebLab
preview (from `filter_weblab`), with a console and a Desktop / Tablet / Mobile width switch.

**Status: 0.11.0 beta.** A question with checks is graded automatically; a question without checks is graded by the
teacher, like an essay. The review lists every check with its result.

## What's New in v0.6.0

- **Rubric** for grading by hand: criteria with points; the teacher ticks them and the mark is filled in.

## What's New in v0.5.0

- Questions about a **site of several files**; checks name their file.
- Server checks **`link_resolves`** and **`same_element_on_pages`**.

## What's New in v0.4.0

- Server check **Valid HTML** (`html_valid`).
- Browser checks for **canvas** drawings (`canvas_calls`, `canvas_pixel`).

## Optional headless runner

Browser checks are measured in the browser of the student, so a student who knows how could send false values. For
exams the administrator can set a [CodeLab Runner](https://github.com/blagojevicboban/codelab-runner) with Playwright
and Chromium (Site administration, Plugins, Question types, WebLab: address, secret, timeout). When browser checks count
towards the mark, that server then measures them again and its value is used.

- Measured there: `css_computed`, `css_computed_count`, `js_function`, `js_interaction`, in exercises of three files
  without libraries, media or a fake API. Everything else keeps the value of the browser.
- While the runner is not available, the value of the browser counts too; the same answer is tried again after 5 minutes.
- Sent to the runner: the HTML, CSS and JavaScript of the answer and a short identifier of the site, not who wrote it.
- Sites that use a hosted CodeLab runner can turn on **Use the connection key of CodeLab** (off by default) instead of
  entering an address and a secret. That runner needs a headless browser too; without it the value of the browser counts.
- The script of the student runs in the page that is measured, so this makes cheating harder, not impossible.

## Check builder and solution test

The editing form has a visual builder above the configuration field: add a check by its type, fill in its fields
(selector, expected value, width, weight, message), move or remove it, and switch on browser grading. Every change is
written into the configuration JSON, and a hand edit of the JSON rebuilds the builder.

Under the builder, write a solution as a student would and press Run the checks: the server checks run at once, the
browser checks are measured in hidden frames at their widths, and the result shows every check with the value found and
the mark. The solution is saved with the question (key `solution`) and is never sent to students.

## Sites of several files

When `files` in the configuration is a map of paths, the exercise is a site (see filter_weblab), for example:

```json
"files": {"index.html": "<a href=\"html/about.html\">About</a>", "html/about.html": "<h1>About</h1>", "css/style.css": ""},
"tabs": {"css/style.css": "readonly"},
"linkmode": "auto"
```

`index.html` is required; at most 30 `.html`, `.css` and `.js` files, 256 KB each and 1 MB together. The response is
the whole site (the student may add, rename and delete files). Every check may name its `file` (default
`index.html`; for `css_rule_exists` every style sheet unless `file` names one).

## Checks

The checks are the `assertions` list of the weblab-v1 configuration (Question settings). They never reach the
browser of the student: the page gets only what to measure, never the expected values.

Checked on the server (PHP DOMDocument and a CSS parser), always count towards the mark:

| type | fields (and `file` in a site) | passes when |
| --- | --- | --- |
| `dom_exists` | `selector` | an element matches |
| `dom_count` | `selector`, `expected` or `min` / `max` | the number of matches is in range |
| `dom_text` | `selector`, `expected`, `match` (`equals`, `contains`, `regex`) | the text of the first match fits |
| `dom_attr` | `selector`, `attribute`, `expected` (optional) | every match has the attribute (with that value) |
| `a11y_check` | `rule`: `img_alt`, `input_label`, `heading_order`, `button_name`, `link_name`, `table_headers` | no element breaks the rule |
| `css_rule_exists` | `selector`, `property`, `value`, `atrule` (each optional) | a rule in the CSS has them |
| `html_valid` | `allow` (optional list of rules that are not counted) | the HTML has no unclosed or wrongly nested elements and similar mistakes (the *Check HTML* button of the filter) |
| `link_resolves` | `file`, `selector` (optional, default `a[href]`) | every link of the page that stays in the site names a file of it (and a `#name` an element there); at least one does |
| `same_element_on_pages` | `selector`, `pages` (optional, default every `.html` file), `compare` (`markup` or `text`) | every page has the element and it is the same; links are compared by where they lead, `class` and `aria-current` are not compared |

Measured in the browser when the student submits (a hidden sandbox at the width of `viewport`: desktop 1200,
tablet 768, mobile 375 px) and compared on the server:

| type | fields |
| --- | --- |
| `css_computed` | `selector`, `property`, `expected`, `viewport` |
| `css_computed_count` | `selector`, `property` (for example `grid-template-columns`), `expectedTracks`, `viewport` |
| `js_function` | `name`, `args`, `expected` |
| `js_interaction` | `actions` (`click` or `input` with `selector`, `value`), `check` (`selector`, `count` or `min`) |
| `api_state` | `resource`, `count` or `min`/`max`, `has`, `lacks` (objects), `actions` (optional) | after the actions the resource of the fake API has the items |
| `api_requests` | `method` (optional), `path` (with `:id`), `status`, `min` or `count`, `actions` (optional) | the page made these requests |
| `cookie_set` | `name`, `value` (optional), `absent` (true: no such cookie), `actions` (optional) | the page set this cookie |
| `storage_item` | `area` (`local` or `session`), `key`, `value` (optional), `absent`, `actions` (optional) | the page stored this item |
| `form_request` | `method` (`GET` or `POST`, optional), `action` (optional), `fields` (object), `actions` (click the submit button) | the page submitted a form like this |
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

Moodle 4.5 to 5.3, PHP 8.2 or later, `filter_weblab` 0.6.0 or later.

## Support the project

This plugin is free and open source, and every feature in it stays free. If it is useful in your teaching, you can support its development:

- [Sponsor on GitHub](https://github.com/sponsors/blagojevicboban)
- [Donate via PayPal](https://paypal.me/blagojevicboban)

A donation is voluntary. It does not unlock features or buy support. Bug reports and ideas are just as welcome in the issue tracker of this repository.

## License

GNU GPL v3 or later.
