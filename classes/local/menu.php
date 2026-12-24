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
 * The options of the download forms' menus.
 *
 * @package   block_download_certificates
 * @copyright 2026 Anderson Blaine
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace block_download_certificates\local;

/**
 * The options of the download forms' menus: courses, cohorts or certificate owners, each with the
 * number of certificates it holds.
 *
 * A menu lists at most {@see self::LIMIT} options. The pages print the first ones, and a menu that has
 * more searches the rest through the search_menu web service, which builds its answer here too, so the
 * page and the search offer the same options to the same user.
 *
 * @package   block_download_certificates
 * @copyright 2026 Anderson Blaine
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class menu {
    /** @var int The most options a page prints or a search returns. */
    public const LIMIT = 100;

    /** @var string[] The menus, named after the ZIP request each one feeds. */
    public const TYPES = ['course', 'cohort', 'user'];

    /** @var int The longest search text used; a longer one is cut. */
    private const SEARCH_LENGTH = 100;

    /**
     * One menu's options in the scope, by name.
     *
     * @param scope $scope Who is asking.
     * @param repository $repository The repository to read from.
     * @param string $type One of {@see self::TYPES}.
     * @param string $search Keep the options whose name contains this text; '' for any.
     * @return array options (list of value, text (formatted, not escaped), count) and more, whether others match.
     * @throws \moodle_exception `accessdenied` for the cohorts of anybody but a manager, `invalidtype` for
     *         another menu.
     */
    public static function get_options(scope $scope, repository $repository, string $type, string $search = ''): array {
        $search = \core_text::substr(trim($search), 0, self::SEARCH_LENGTH);
        $limit = self::LIMIT + 1;
        switch ($type) {
            case 'course':
                // A teacher's menu offers the courses a course ZIP may be requested for, not every course
                // where they hold a certificate of their own.
                $courseids = $scope->is_manager() ? null : $scope->get_course_ids();
                $records = $repository->get_courses($scope, $search, $limit, $courseids);
                break;
            case 'cohort':
                if (!$scope->is_manager()) {
                    throw new \moodle_exception('accessdenied', 'block_download_certificates');
                }
                $records = $repository->get_cohorts($scope, $search, $limit);
                break;
            case 'user':
                $records = $repository->get_users($scope, $search, $limit);
                break;
            default:
                throw new \moodle_exception('invalidtype', 'block_download_certificates');
        }

        $options = [];
        foreach (array_slice($records, 0, self::LIMIT) as $record) {
            $options[] = ['value' => $record->id, 'text' => $record->name ?? $record->fullname, 'count' => $record->total];
        }
        return ['options' => $options, 'more' => count($records) > self::LIMIT];
    }
}
