<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * What the pages and scripts share: guards, ZIP requests, responses.
 *
 * @package   block_download_certificates
 * @copyright 2026 Anderson Blaine
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace block_download_certificates\local;

/**
 * The entry points' side of the library: who may open the panels, which ZIP a request may ask
 * for, how request values become a filter, and how a failure is told to the client.
 *
 * A ZIP request names one of {@see self::TYPES}; the same check runs when the request arrives
 * (synchronous download or task creation), again when the background task runs, and once more
 * before its archive is handed over.
 *
 * @package   block_download_certificates
 * @copyright 2026 Anderson Blaine
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class request {
    /** @var string[] The ZIP request types the pages and the task table use. */
    public const TYPES = ['all', 'course', 'user', 'cohort', 'range'];

    /** @var string[] The types that reach beyond the courses a teacher holds. */
    private const MANAGER_TYPES = ['all', 'cohort', 'range'];

    /** @var array Sort keys a client may send that the repository names differently. */
    private const SORT_ALIASES = ['cert_type' => 'type'];

    /** @var bool Whether {@see self::release_session()} closed the session. */
    private static bool $sessionreleased = false;

    /**
     * Refuse the guest account, after `require_login()`.
     *
     * @throws \moodle_exception `noguest` for the guest account.
     */
    public static function reject_guest(): void {
        if (isguestuser()) {
            throw new \moodle_exception('noguest');
        }
    }

    /**
     * Whether the scope opens a panel page: a manager, or a user with a course of their own.
     *
     * @param scope $scope Who is asking.
     * @return bool
     */
    public static function can_open_panel(scope $scope): bool {
        return $scope->is_manager() || (bool) $scope->get_course_ids();
    }

    /**
     * Whether the panel pages show, search and sort by the certificate owners' e-mail.
     *
     * E-mail is an identity field, so it follows core's rule for one,
     * `\core_user\fields::get_identity_fields()`: it must be listed in `showuseridentity` (and, when
     * it is in `hiddenuserfields`, the viewer needs core's capability to see hidden fields), and the
     * viewer needs `moodle/site:viewuseridentity` in the context. A manager's scope is the site, so
     * the system context decides; a teacher's spans several courses, so e-mail is shown only when
     * every one of them allows it: one page cannot show the column for some rows only, and a search
     * or sort over it would reveal the hidden addresses.
     *
     * Core's helper reads the current user's capabilities, so a scope of anybody else is refused.
     *
     * @param scope $scope Who is asking: the current user's own scope.
     * @return bool
     */
    public static function email_visible(scope $scope): bool {
        global $USER;

        if ($scope->get_user_id() !== (int) $USER->id) {
            return false;
        }
        if ($scope->is_manager()) {
            $contexts = [\context_system::instance()];
        } else {
            $contexts = array_map(static fn(int $id) => \context_course::instance($id), $scope->get_course_ids());
        }
        if (!$contexts) {
            return false;
        }
        foreach ($contexts as $context) {
            if (!in_array('email', \core_user\fields::get_identity_fields($context, false), true)) {
                return false;
            }
        }
        return true;
    }

    /**
     * The page a user returns to after a refused download.
     *
     * @param scope $scope Who is asking.
     * @return \moodle_url
     */
    public static function panel_url(scope $scope): \moodle_url {
        if ($scope->is_manager()) {
            return new \moodle_url('/blocks/download_certificates/index.php');
        }
        if ($scope->get_course_ids()) {
            return new \moodle_url('/blocks/download_certificates/index_teacher.php');
        }
        return new \moodle_url('/my/');
    }

    /**
     * The repository sort key for the one a client sends.
     *
     * @param string $sort The cleaned request value.
     * @return string
     */
    public static function sort_key(string $sort): string {
        return self::SORT_ALIASES[$sort] ?? $sort;
    }

    /**
     * One page of the certificates table, as the search web service returns it.
     *
     * Names and texts are formatted without escaping: the client escapes them once, when its
     * template renders them. The owners' e-mail is left empty, and neither searched nor sorted by,
     * unless {@see self::email_visible()} allows it; `showemail` tells the template.
     *
     * @param scope $scope Who is asking.
     * @param filter $filter What to keep; it only narrows the scope.
     * @param int $page The page, from 0.
     * @param int $perpage Rows per page, kept between 10 and 200.
     * @param string $sort The sort key the client sends.
     * @param string $order `ASC` or `DESC`.
     * @param repository|null $repository The repository to read from; null for the available sources.
     * @return array rows, total, page, perpage, pages, showemail; each row as
     *         {@see \block_download_certificates\external\search_certificates::execute_returns()}.
     */
    public static function search_page(
        scope $scope,
        filter $filter,
        int $page,
        int $perpage,
        string $sort,
        string $order,
        ?repository $repository = null
    ): array {
        $repository = $repository ?? new repository();
        $page = max(0, $page);
        $perpage = min(max($perpage, 10), 200);
        $sort = self::sort_key($sort);

        $showemail = self::email_visible($scope);
        if (!$showemail) {
            $filter = $filter->without_email_search();
            if ($sort === 'email') {
                $sort = 'timecreated';
            }
        }

        $total = $repository->count($scope, $filter);
        $records = $repository->search($scope, $filter, $sort, $order, $page * $perpage, $perpage);

        $sources = $repository->get_sources();
        $system = \context_system::instance();
        $unknown = get_string('unknown', 'block_download_certificates');
        $plain = ['context' => $system, 'escape' => false];
        $rows = [];
        foreach ($records as $row) {
            $coursecontext = $row->courseid ? \context_course::instance($row->courseid, IGNORE_MISSING) : false;
            // A read like pluginfile.php: the link carries no session key.
            $downloadurl = new \moodle_url('/blocks/download_certificates/download_precise.php', [
                'type' => $row->type,
                'issueid' => $row->issueid,
            ]);
            $fullname = format_string(fullname($row), true, $plain);
            $templatename = format_string($row->templatename !== '' ? $row->templatename : $unknown, true, $plain);
            $rows[] = [
                'uniqueid' => $row->uniqueid,
                'type' => $row->type,
                'typename' => isset($sources[$row->type]) ? $sources[$row->type]->get_name() : $row->type,
                'userid' => $row->userid,
                'fullname' => $fullname,
                'email' => $showemail ? clean_param((string) $row->email, PARAM_TEXT) : '',
                'coursename' => format_string(
                    $row->coursename !== '' ? $row->coursename : $unknown,
                    true,
                    ['context' => $coursecontext ?: $system, 'escape' => false]
                ),
                'templatename' => $templatename,
                'code' => clean_param($row->code, PARAM_TEXT),
                'timecreated' => $row->timecreated,
                'datecreated' => userdate($row->timecreated),
                'downloadurl' => $downloadurl->out(false),
                'downloadlabel' => get_string('download_certificate_of', 'block_download_certificates', (object) [
                    'certificate' => $templatename,
                    'user' => $fullname,
                ]),
            ];
        }

        return [
            'rows' => $rows,
            'total' => $total,
            'page' => $page,
            'perpage' => $perpage,
            'pages' => (int) ceil($total / $perpage),
            'showemail' => $showemail,
        ];
    }

    /**
     * The groups a course download may be narrowed to.
     *
     * The groups of the course {@see self::can_use_group()} allows; a teacher gets them for one of their
     * own courses.
     *
     * @param scope $scope Who is asking.
     * @param int $courseid The course.
     * @return array List of id, name (formatted in the course context, not escaped).
     * @throws \moodle_exception `accessdenied` for a course outside the user's courses.
     */
    public static function course_groups(scope $scope, int $courseid): array {
        global $DB;

        if (!$scope->is_manager() && !in_array($courseid, $scope->get_course_ids(), true)) {
            throw new \moodle_exception('accessdenied', 'block_download_certificates');
        }
        $course = get_course($courseid);
        $context = \context_course::instance($course->id);

        $result = [];
        foreach ($DB->get_records('groups', ['courseid' => $course->id], 'name ASC, id ASC') as $group) {
            if (!self::can_use_group($scope, $group)) {
                continue;
            }
            $result[] = [
                'id' => (int) $group->id,
                'name' => format_string($group->name, true, ['context' => $context, 'escape' => false]),
            ];
        }
        return $result;
    }

    /**
     * Whether a course download may be narrowed to a group: the answer names the group's members, so the
     * user must be allowed to see who they are.
     *
     * A teacher under separate groups keeps to the groups their scope has. Then the group's visibility
     * decides, as core's member lists read it: everybody sees the members of a group visible to all, its
     * own members those of a group visible to members, and `moodle/course:viewhiddengroups` every group's.
     * Read for the scope's user and never for `$USER`: the background task asks it from cron.
     *
     * @param scope $scope Who is asking.
     * @param \stdClass $group The group record.
     * @return bool
     */
    private static function can_use_group(scope $scope, \stdClass $group): bool {
        $kept = $scope->get_group_ids((int) $group->courseid);
        if ($kept !== null && !in_array((int) $group->id, $kept, true)) {
            return false;
        }
        $visibility = (int) $group->visibility;
        if ($visibility === GROUPS_VISIBILITY_ALL) {
            return true;
        }
        $userid = $scope->get_user_id();
        if (has_capability('moodle/course:viewhiddengroups', \context_course::instance($group->courseid), $userid)) {
            return true;
        }
        return $visibility === GROUPS_VISIBILITY_MEMBERS && groups_is_member($group->id, $userid);
    }

    /**
     * The filter of a ZIP request, from the values the task web service receives.
     *
     * Only the keys the type means are kept: a `course` request carries no user, an `all` request
     * nothing. A `range` arrives as the `Y-m-d` days the browser picked (`startdate`, `enddate`),
     * turned into a range in the user's time zone.
     *
     * @param string $type One of {@see self::TYPES}.
     * @param array $params The decoded, untrusted values.
     * @param \DateTimeZone|null $timezone The zone of a range; null for the current user's.
     * @return filter
     * @throws \moodle_exception `invalidtype` for an unknown type, `invalidaterange` for a bad range.
     */
    public static function filter_for_type(string $type, array $params, ?\DateTimeZone $timezone = null): filter {
        switch ($type) {
            case 'all':
                return new filter();
            case 'course':
                return filter::from_array(array_intersect_key($params, ['courseid' => 1, 'groupid' => 1]));
            case 'user':
                return filter::from_array(array_intersect_key($params, ['userid' => 1]));
            case 'cohort':
                return filter::from_array(array_intersect_key($params, ['cohortid' => 1]));
            case 'range':
                $start = self::day_param($params, 'startdate');
                $end = self::day_param($params, 'enddate');
                [$from, $to] = self::date_range($start, $end, $timezone);
                return filter::from_array(['datefrom' => $from, 'dateto' => $to]);
        }
        throw new \moodle_exception('invalidtype', 'block_download_certificates');
    }

    /**
     * A day of a range request, as the `Y-m-d` text of a date field.
     *
     * @param array $params The untrusted values.
     * @param string $key The key of the day.
     * @return string The cleaned text, or '' when absent; {@see self::date_range()} refuses a malformed day.
     */
    private static function day_param(array $params, string $key): string {
        if (isset($params[$key]) && is_scalar($params[$key])) {
            return clean_param((string) $params[$key], PARAM_ALPHANUMEXT);
        }
        return '';
    }

    /**
     * The half-open range `[from, to)` covering two calendar days and every day between them, in
     * a time zone.
     *
     * @param string $start The first day, `Y-m-d`.
     * @param string $end The last day, `Y-m-d`.
     * @param \DateTimeZone|null $timezone The zone; null for the current user's.
     * @return int[] [int $from, int $to]
     * @throws \moodle_exception `invalidaterange` for a malformed day or a last day before the first.
     */
    public static function date_range(string $start, string $end, ?\DateTimeZone $timezone = null): array {
        $timezone = $timezone ?? \core_date::get_user_timezone_object();
        $first = self::parse_day($start, $timezone);
        $last = self::parse_day($end, $timezone);
        if (!$first || !$last || $last < $first) {
            throw new \moodle_exception('invalidaterange', 'block_download_certificates');
        }
        return [$first->getTimestamp(), $last->modify('+1 day')->getTimestamp()];
    }

    /**
     * The midnight starting a day, or null when the text is not a real `Y-m-d` day.
     *
     * @param string $day The text.
     * @param \DateTimeZone $timezone The zone.
     * @return \DateTimeImmutable|null
     */
    private static function parse_day(string $day, \DateTimeZone $timezone): ?\DateTimeImmutable {
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $day, $timezone);
        // The round trip refuses what PHP would roll over, such as 2026-02-31.
        return $date && $date->format('Y-m-d') === $day ? $date : null;
    }

    /**
     * Refuse a ZIP request the scope may not make.
     *
     * - `all`, `cohort` and `range` are for managers; a cohort must be one the user may list.
     * - `course` needs a manager or one of the scope's own courses, and a group of that course the user may use.
     * - Anything but the user's own certificates needs a scope that reaches somebody else.
     *
     * @param scope $scope Who is asking, as the scope is now.
     * @param string $type One of {@see self::TYPES}.
     * @param filter $filter The request's filter.
     * @throws \moodle_exception `invalidtype`, `accessdenied`, `coursenotselected`,
     *         `cohortnotselected`, `invalidparameters` or `invalidaterange`.
     */
    public static function check_zip(scope $scope, string $type, filter $filter): void {
        global $DB;

        if (!in_array($type, self::TYPES, true)) {
            throw new \moodle_exception('invalidtype', 'block_download_certificates');
        }
        if (in_array($type, self::MANAGER_TYPES, true) && !$scope->is_manager()) {
            throw new \moodle_exception('accessdenied', 'block_download_certificates');
        }
        if ($filter->userid !== $scope->get_user_id() && !$scope->can_see_others()) {
            throw new \moodle_exception('accessdenied', 'block_download_certificates');
        }

        switch ($type) {
            case 'course':
                if (!$filter->courseid) {
                    throw new \moodle_exception('coursenotselected', 'block_download_certificates');
                }
                if (!$scope->is_manager() && !in_array($filter->courseid, $scope->get_course_ids(), true)) {
                    throw new \moodle_exception('accessdenied', 'block_download_certificates');
                }
                if ($filter->groupid) {
                    $group = $DB->get_record('groups', ['id' => $filter->groupid, 'courseid' => $filter->courseid]);
                    if (!$group || !self::can_use_group($scope, $group)) {
                        throw new \moodle_exception('accessdenied', 'block_download_certificates');
                    }
                }
                break;
            case 'user':
                if (!$filter->userid) {
                    throw new \moodle_exception('invalidparameters', 'block_download_certificates');
                }
                break;
            case 'cohort':
                if (!$filter->cohortid) {
                    throw new \moodle_exception('cohortnotselected', 'block_download_certificates');
                }
                if (!self::can_list_cohort($scope, $filter->cohortid)) {
                    throw new \moodle_exception('accessdenied', 'block_download_certificates');
                }
                break;
            case 'range':
                if (!$filter->datefrom || $filter->dateto <= $filter->datefrom) {
                    throw new \moodle_exception('invalidaterange', 'block_download_certificates');
                }
                break;
        }
    }

    /**
     * Whether the scope's user may list a cohort: visible, or `moodle/cohort:view` in its context,
     * the rule {@see repository::get_cohorts()} lists by.
     *
     * @param scope $scope Who is asking.
     * @param int $cohortid The cohort.
     * @return bool False for a cohort that does not exist.
     */
    public static function can_list_cohort(scope $scope, int $cohortid): bool {
        global $DB;

        $cohort = $DB->get_record('cohort', ['id' => $cohortid], 'id, contextid, visible');
        if (!$cohort) {
            return false;
        }
        $context = \context::instance_by_id((int) $cohort->contextid, IGNORE_MISSING);
        if (!$context) {
            return false;
        }
        return (bool) $cohort->visible || has_capability('moodle/cohort:view', $context, $scope->get_user_id());
    }

    /**
     * The download name of a ZIP: ids only, never a course or user name.
     *
     * @param string $type One of {@see self::TYPES}.
     * @param filter $filter The request's filter.
     * @return string
     */
    public static function zip_filename(string $type, filter $filter): string {
        $ids = [
            'course' => $filter->courseid,
            'user' => $filter->userid,
            'cohort' => $filter->cohortid,
        ];
        $name = 'certificates';
        if (in_array($type, self::TYPES, true) && $type !== 'all') {
            $name .= '_' . $type;
        }
        if (!empty($ids[$type])) {
            $name .= '_' . $ids[$type];
        }
        return $name . '.zip';
    }

    /**
     * The message a client is shown for a failure.
     *
     * The plugin's own exceptions carry a localised reason meant for the user; any other text
     * (SQL, file system, another component's debug details) stays on the server.
     *
     * @param \Throwable $e The failure.
     * @return string
     */
    public static function error_message(\Throwable $e): string {
        if ($e instanceof \moodle_exception && $e->module === 'block_download_certificates') {
            return get_string($e->errorcode, 'block_download_certificates', $e->a);
        }
        return get_string('requestfailed', 'block_download_certificates');
    }

    /**
     * Release the session before the slow part of a download, so that the user's other pages do not wait.
     *
     * Every check comes first: nothing written to the session after this is kept.
     */
    public static function release_session(): void {
        \core\session\manager::write_close();
        self::$sessionreleased = true;
    }

    /**
     * Return a page script's user to their panel with the plugin's own reason; does not return.
     *
     * Another component's exception goes on to core's handler, which shows debug details only to
     * those allowed to see them. After {@see self::release_session()} the reason is shown on the page
     * itself, since a notice kept in the session for the panel would be lost.
     *
     * @param scope $scope Who is asking.
     * @param \moodle_exception $e The failure.
     * @throws \moodle_exception The failure itself when it is not the plugin's.
     */
    public static function redirect_on_error(scope $scope, \moodle_exception $e): void {
        if ($e->module !== 'block_download_certificates') {
            throw $e;
        }
        if (self::$sessionreleased) {
            notice(self::error_message($e), self::panel_url($scope));
        }
        redirect(self::panel_url($scope), self::error_message($e), null, \core\output\notification::NOTIFY_ERROR);
    }

    /**
     * Refuse a request whose session key does not come in a POST body.
     *
     * The ZIP pages build an archive: a link or a GET form must not trigger one, and a session key
     * in a URL ends up in logs and the browser history.
     *
     * @throws \moodle_exception `invalidsesskey` for a GET request, or a missing or wrong key.
     */
    public static function require_post_sesskey(): void {
        $body = data_submitted();
        $sesskey = $body && isset($body->sesskey) && is_string($body->sesskey) ? $body->sesskey : '';
        if ($sesskey === '' || !confirm_sesskey($sesskey)) {
            throw new \moodle_exception('invalidsesskey');
        }
    }
}
