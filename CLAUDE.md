# Claude instructions for `block_download_certificates`

This file is auto-loaded as context whenever Claude works in this plugin's directory tree.
**Fleet-wide standards live in `~/dev/CLAUDE.md`** — do not repeat them here. This file keeps
only what is true for this plugin, as rules with a one-line reason each.

Plugin context: a Moodle **block** ("Download certificates") that lists certificates issued by
`tool_certificate` and `mod_customcert` and downloads them one by one or as a ZIP, for managers
(site-wide), teachers (their courses, within their groups) and users (their own). It owns one
table, `block_download_certificates_tasks` (background ZIP downloads, built by the adhoc task
`generate_zip`, cleaned by the scheduled task `cleanup_expired`). Fork of
E-learningTouch/moodle-block_download_certificates (upstream 1.6.1), diverging freely: upstream
changes are ported by hand. This checkout is the **5.3 branch** (`main`, equal to `MOODLE_503_STABLE`, `$plugin->requires = 2026100500`,
`$plugin->supported = [503, 503]`); the other versions live on their own `MOODLE_*_STABLE` branches.
The Bootstrap 4 polyfill lives on the 4.5 branch only.
The plugin is mounted on the 5.x stacks at `blocks/download_certificates`.

The adoption is staged; the audit and the stage plan are in `docs/fleet-audit-2026-10-21.md`.
Read the stage you are working on there before editing.

## Agent orchestration budget (fleet rule, repeated here on purpose)

Section 6 of `~/dev/CLAUDE.md` (`moodle-dev/CLAUDE.fleet.md`) is the authority and says why.
This short copy reaches sessions that do not load that file: cloud sessions and checkouts
outside `~/dev`. Every subagent gets the model and effort of its role from its agent
definition, and none runs on the session model.

| Role | model | effort | agent |
|---|---|---|---|
| Mechanical sweeps, greps, renames, counts, log reading | `haiku` | `medium` | `fleet-sweeper` |
| Checklists against evidence (handoff counts, spec lines against a sweep log, lang lockstep) | `haiku` | `high` | `fleet-checker` |
| Readers, measurers, graders | `sonnet` | `medium` | `fleet-reader` |
| Refuters and verifiers of a blocking finding | `sonnet` | `high` | `fleet-verifier` |
| Well-scoped implementation (established cause, settled design, written recipe) | `sonnet` | `medium` | `fleet-fixer` |
| Non-trivial implementation (open design, several files, long tasks) | `opus` | `medium`, `high` for tier 3 | `fleet-implementer` |
| Consolidators, critics, estimators, ADR and documentation drafters | `opus` | `medium` | `fleet-synthesist` |

- Launch the `Agent` tool with `subagent_type: "fleet-*"`; the definition carries the role's
  model and effort (`mdl claude-setup` installs them). Where they are not installed, pass
  `model` and `effort`. Aliases only; never `fable`; raise an implementer to `high` for a tier-3
  change (SQL, upgrade steps, privacy, web services, authentication, capabilities, file serving),
  to `xhigh` only for a long-horizon task whose prompt says why; never `xhigh`/`max` on Sonnet or
  Haiku.
- No long command inside a subagent: `mdl ci --matrix`, `mdl mutate` and Behat run from the
  main session in a background Bash command; a subagent runs the fast gate its prompt names and
  reports the command with its counts.
- Workflows only on the user's opt-in, every `agent()` with `agentType: 'fleet-*'`, under 10
  agents. Advisor off by default.
- Check once, in proportion: the tests of what you changed once, the tier's gate once on the
  final head, no benchmark or re-run of a passing test unless asked. Checks a rule requires
  (refusal tests, mutation sweep) stay, and a tier-3 change or a bug that is hard to reproduce
  gets as much checking as it needs.
- Do what was asked; list other work worth doing at the end and leave it alone. The same defect
  at a sibling is part of the fix.
- Think independently: another agent's finding or objection is a claim to check against the
  source, not an order, and only the owner authorises a commit, a push or a merge.

## Commands

```sh
mdl ci moodle-block_download_certificates --branch MOODLE_405_STABLE   # the 4.5 leg (moodle-cs)
NPM_CONFIG_PREFER_OFFLINE=true NPM_CONFIG_IGNORE_SCRIPTS=true \
  mdl ci moodle-block_download_certificates --branch MOODLE_503_STABLE # 5.x legs behind the proxy
mdl ci moodle-block_download_certificates --matrix --behat             # before any push
```

In a Claude Code cloud session none of `mdl`, the stacks or `~/dev/CLAUDE.md` exist. The cloud
environment's setup script (`moodle-dev/cloud/setup.sh`) installs `moodle-plugin-ci` and the `mpci`
runner instead: `mpci` runs every gate on the highest branch in `ci.yml`, `mpci --branch <branch>`
another one, `mpci --reuse --only phpunit --filter <test>` iterates. It cannot run Behat, PHP 8.4 or
MariaDB, so the owner runs `mdl ci moodle-block_download_certificates --matrix --behat` before merging: push a branch, open
the pull request, leave the merge to them. If `which mpci` prints nothing, the session was resumed on
a container that skipped the setup script: attach `moodle-dev` and run `bash cloud/setup.sh` from it.
See `moodle-dev/cloud/README.md`.

## Owner decisions (2026-10-21)

- One branch per Moodle version (`main` = 5.3, then 502/501/405); the Bootstrap 4 polyfill
  lives on the 405 branch only.
- Teachers are decided by a course capability checked in each course context plus core's group
  rules (group mode, `moodle/site:accessallgroups`, active enrolments), never by role shortnames.
- The block lives on the dashboard, the site front page, course pages and user profiles, each
  scoped to its context: a course page shows that course, a profile that user.
- Certificate sources: `tool_certificate` and `mod_customcert` only.
- `lang/en`, `lang/pt_br` and `lang/fr` share one key set.

## Rules

- File headers keep the upstream `@copyright` lines (GPL notices) above
  `@copyright 2026 Anderson Blaine`; no `@author`. New files carry only the 2026 line.
- `$DB->get_dbcollation()` exists only in the mysqli driver: calling it fatals on PostgreSQL.
  No `COLLATE` or `CAST(... AS CHAR(n))` in the certificate unions.
- One scope (`classes/local/scope.php`: course id => null or the viewer's group ids, evaluated in
  SQL) decides search, counts, single downloads, request ZIPs, the background task and the ZIP
  hand-over; the task re-derives it on every run and re-checks each issue, because the request that
  queued it was authorised by a scope that may have changed.
- A background ZIP lives in the directory of its own task id (`task_storage`); names built from
  course or user names collided between users upstream.
- A "Log in as" started inside a course is confined to it by `scope::for_user()` and refused every
  background download (`zip_tasks::is_confined()`): cron rebuilds the person's whole scope.
- `zip_builder` writes every PDF beside the archive and never hands ZipArchive a string: it keeps strings
  until the archive closes. `task_storage::write_progress()` notes the archive's signature before it
  closes, so a batch whose offset was lost is not added twice.
- A menu prints at most `menu::LIMIT` options; anything that offers options goes through `menu`.
- The server expires a row as it claims it for a download, so `async_download.js` reads `expired` as handed
  over for an archive it posted for, until a page loads in that task's own hidden frame. One tracked task
  per id (`tracked`): a request answered with a known id joins it instead of polling beside it.
- Checks come before `request::release_session()`: a notice for the next page is lost after it.
- Every status write of a task row runs under the core lock named after the row
  (`zip_tasks::with_row_lock()`): a conditional UPDATE cannot tell its caller whether it or a
  concurrent writer moved the row, because the DML layer reports no affected rows.
- Blocks render through `$this->page->get_renderer('core')`, never `$OUTPUT`: in a test `$OUTPUT`
  is the bootstrap renderer until a page prints its header.
- `db/upgrade.php` first step reads the schema, not `$oldversion`: sites from upstream arrive by a
  hand-set switch number (README), which says nothing about which upstream steps ran.

## When in doubt

Follow the patterns in existing files, and the fleet file.
