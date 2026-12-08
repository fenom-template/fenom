# Security Policy

## Supported Versions

| Version | Supported          |
| ------- | ------------------ |
| 3.x     | :white_check_mark: |
| 2.x     | :x:                |
| 1.x     | :x:                |

Security fixes are released for the latest minor version of the `3.x` series.
Older series are end-of-life and do not receive backports.

## Reporting a Vulnerability

Please report security issues privately. Do not open a public issue: it makes the
problem exploitable by everyone before a fix is available.

- Preferred: GitHub private vulnerability reporting for this repository —
  the **Security** tab → **Report a vulnerability**
  (https://github.com/fenom-template/fenom/security/advisories/new).
- Fallback: e-mail to `support@maxicms.ru`.

Include the affected version, the exact template code or configuration needed to
reproduce it, and the impact you expect. A proof of concept is welcome, but it
does not need to be weaponized.

## What to Expect

- We acknowledge a report within 3 business days.
- We confirm (or reject) the issue and estimate the fix within 10 business days.
- We aim for a coordinated disclosure within 90 days of the report; the
  published release notes and the advisory list the fix.
- Reporters are named in the changelog and the release notes unless they prefer
  to remain anonymous.

## Scope

Reports are especially useful for:

- sandbox escapes that reach code execution when `disable_native_funcs` or
  `disable_methods` are enabled;
- path traversal in template loading (`Provider`, `EntityProvider`);
- template injection that leads to arbitrary PHP code execution;
- denial of service through the compiler or template storage.

Already published advisories are listed in the repository's advisory database:
https://github.com/fenom-template/fenom/security/advisories
