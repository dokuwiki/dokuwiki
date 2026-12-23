# Report guidelines

Write short reports in simple English. Describe one root cause per report. List all affected places of the same root
cause in one report.

Use these sections in this order:

1. **Summary**: the problem and its impact in at most three sentences
2. **Requirements**: the role of the attacker, the necessary ACL permission, all settings that differ from the defaults
   in `conf/dokuwiki.php`, and the necessary actions of a victim
3. **Affected code**: files and functions, and if the `stable` branch is also affected
4. **Reproduction**: complete `curl` commands or a PHPUnit test, with the expected and the actual result
5. **Severity**: the rating from the threat model with one sentence of explanation
6. **Suggested fix**: one short paragraph

Start the title with the component, for example `media: upload ignores the ACL of the target namespace`.

Separate verified facts from assumptions. Do not add general explanations of vulnerability classes, CVSS scores or
compliance references.
