# SRC_customcert_requested_issue: customcert is not told which issue to render.
s#\(int\) \$issue->issueid\n(\s+\);)#null\n$1#;
