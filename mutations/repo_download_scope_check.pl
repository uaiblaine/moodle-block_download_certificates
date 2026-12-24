# REPO_download_scope_check: A single download skips the scope check.
s#if \(!\$issue \|\| !\$scope->can_see\(\$issue->userid, \$issue->courseid\)\) \{#if (!\$issue) {#s;
