# REQ_group_scope_user: Hidden groups are read for whoever runs the code: cron, an administrator, sees them all.
s#(has_capability\('moodle/course:viewhiddengroups', \\context_course::instance\(\$group->courseid\)), \$userid\)#$1)#s;
