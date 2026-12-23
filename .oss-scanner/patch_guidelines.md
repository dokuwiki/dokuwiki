# Patch guidelines

## Scope

Make the smallest change that fixes the root cause. Fix a shared function when several callers have the same problem.
Do not refactor, reformat or rename unrelated code. Keep public functions, events and plugin interfaces compatible,
because many plugins and templates use them.

Do not change files in `vendor/`. Describe the necessary change in the library instead.

## Code style

- PHP code follows PSR-12 and must run on PHP 8.2 and later. `cd _test && composer run check` checks the style.
- All new classes, methods, functions and properties need a doc block with a description and types.
- Use inline comments only where the code is not clear. Describe the current code and not the previous state.
- Use the existing helpers, for example `hsc()`, `cleanID()`, `auth_quickaclcheck()`, `checkSecurityToken()` and
  `$INPUT`.

## Tests

Add a regression test that fails without the fix. Tests for the core are in `_test/tests/`, and tests for bundled
plugins are in `lib/plugins/<plugin>/_test/`. Extend an existing test class where possible.

## Commit message

Create patches against the `master` branch. Use the subject `security(component): short description`. Describe the old
behavior in the past tense, then the change and the severity. Do not add `Co-authored-by` or similar lines for AI tools.
