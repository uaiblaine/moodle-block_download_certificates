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
 * Search one of the download forms' menus.
 *
 * @package   block_download_certificates
 * @copyright 2026 Anderson Blaine
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace block_download_certificates\external;

use block_download_certificates\local\menu;
use block_download_certificates\local\repository;
use block_download_certificates\local\request;
use block_download_certificates\local\scope;
use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_multiple_structure;
use core_external\external_single_structure;
use core_external\external_value;

/**
 * The courses, cohorts or certificate owners of the caller's scope whose name matches a text, for a
 * menu that has more options than the page prints. The options are {@see menu::get_options()}'s.
 *
 * @package   block_download_certificates
 * @copyright 2026 Anderson Blaine
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class search_menu extends external_api {
    /**
     * The parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'menu' => new external_value(PARAM_ALPHA, 'course, cohort or user'),
            'search' => new external_value(PARAM_TEXT, 'Text the name must contain; empty for any', VALUE_DEFAULT, ''),
        ]);
    }

    /**
     * The matching options.
     *
     * @param string $menu The menu.
     * @param string $search Text the name must contain.
     * @return array As {@see self::execute_returns()}.
     * @throws \moodle_exception `noguest`, `accessdenied` for a caller who opens no panel, or as
     *         {@see menu::get_options()}.
     */
    public static function execute(string $menu, string $search = ''): array {
        global $USER;

        $params = self::validate_parameters(self::execute_parameters(), ['menu' => $menu, 'search' => $search]);
        self::validate_context(\context_system::instance());
        request::reject_guest();

        $scope = scope::for_user((int) $USER->id);
        if (!request::can_open_panel($scope)) {
            throw new \moodle_exception('accessdenied', 'block_download_certificates');
        }
        $result = menu::get_options($scope, new repository(), $params['menu'], $params['search']);
        foreach ($result['options'] as $key => $option) {
            $result['options'][$key]['text'] = clean_param($option['text'], PARAM_TEXT);
        }
        return $result;
    }

    /**
     * The result.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'options' => new external_multiple_structure(
                new external_single_structure([
                    'value' => new external_value(PARAM_INT, 'Course, cohort or user id'),
                    'text' => new external_value(PARAM_TEXT, 'Name, not escaped'),
                    'count' => new external_value(PARAM_INT, 'Certificates it holds within the scope'),
                ])
            ),
            'more' => new external_value(PARAM_BOOL, 'Whether more options match than are returned'),
        ]);
    }
}
