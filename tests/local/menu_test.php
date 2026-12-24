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

namespace block_download_certificates\local;

use block_download_certificates\external\search_menu;
use block_download_certificates\local\source\issue_factory;
use block_download_certificates\local\source\tool_certificate;
use block_download_certificates\output\panel_page;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/blocks/download_certificates/tests/fixtures/issue_factory.php');
require_once($CFG->dirroot . '/cohort/lib.php');

/**
 * A menu never prints more than its limit, and the search that finds the rest offers what the page
 * would: the caller's own scope, with each option's count.
 *
 * The web service is called through its class: the test reads what it answers, and db/services.php is read
 * by the site's upgrade.
 *
 * Metadata stays in docblock form so the test files stay identical across the plugin's branches.
 *
 * @package    block_download_certificates
 * @category   test
 * @copyright  2026 Anderson Blaine
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \block_download_certificates\local\menu
 * @covers     \block_download_certificates\external\search_menu
 * @covers     \block_download_certificates\output\panel_page
 */
final class menu_test extends \advanced_testcase {
    /** @var int The template of every certificate. */
    private int $template;

    /**
     * Skip without tool_certificate; reset the database after every test.
     */
    protected function setUp(): void {
        parent::setUp();
        if (!(new tool_certificate())->is_available()) {
            $this->markTestSkipped('tool_certificate is not installed.');
        }
        $this->resetAfterTest();
        $this->template = issue_factory::tool_certificate_template('Gold')->get_id();
    }

    /**
     * An owner with one certificate in a course.
     *
     * @param string $firstname The first name.
     * @param int $courseid The course.
     * @return \stdClass
     */
    private function owner(string $firstname, int $courseid): \stdClass {
        $user = $this->getDataGenerator()->create_user(['firstname' => $firstname, 'lastname' => 'Owner']);
        if ($courseid) {
            $this->getDataGenerator()->enrol_user($user->id, $courseid, 'student');
        }
        issue_factory::tool_certificate_issue($this->template, (int) $user->id, $courseid, 1000, 'C' . $user->id);
        return $user;
    }

    /**
     * Log in as a user holding the manager role in the system context.
     */
    private function log_in_manager(): void {
        $manager = $this->getDataGenerator()->create_user();
        $this->getDataGenerator()->role_assign('manager', $manager->id);
        $this->setUser($manager);
    }

    /**
     * Call the search as the current user, its result cleaned as the web service layer does.
     *
     * @param string $menu The menu.
     * @param string $search The text.
     * @return array
     */
    private function search(string $menu, string $search = ''): array {
        return \core_external\external_api::clean_returnvalue(
            search_menu::execute_returns(),
            search_menu::execute($menu, $search)
        );
    }

    /**
     * The error code of a refused search.
     *
     * @param string $menu The menu.
     * @return string|null
     */
    private function error_of(string $menu): ?string {
        try {
            $this->search($menu);
        } catch (\moodle_exception $e) {
            return $e->errorcode;
        }
        return null;
    }

    /**
     * The menu of a page's tab.
     *
     * @param array $page The page's context.
     * @param string $id The tab.
     * @return array
     */
    private function tab_menu(array $page, string $id): array {
        return array_column($page['tabs'], 'menu', 'id')[$id];
    }

    /**
     * One owner more than the limit does not grow the page: it prints the limit and says there are more,
     * and the search finds the owner left out, with their count.
     */
    public function test_the_page_does_not_grow_with_the_owners(): void {
        global $USER;

        for ($i = 1; $i <= menu::LIMIT; $i++) {
            $this->owner(sprintf('Ann%03d', $i), 0);
        }
        $this->log_in_manager();
        $scope = scope::for_user((int) $USER->id);
        $menu = $this->tab_menu(panel_page::manager($scope, new repository()), 'user');
        $this->assertCount(menu::LIMIT, $menu['options']);
        $this->assertFalse($menu['more']);

        $last = $this->owner('Zoe & Co', 0);
        issue_factory::tool_certificate_issue($this->template, (int) $last->id, 0, 2000, 'SECOND');
        $menu = $this->tab_menu(panel_page::manager($scope, new repository()), 'user');
        $this->assertCount(menu::LIMIT, $menu['options']);
        $this->assertTrue($menu['more']);
        $this->assertNotContains((int) $last->id, array_column($menu['options'], 'value'));

        $this->assertSame(
            ['options' => [['value' => (int) $last->id, 'text' => 'Zoe & Co Owner', 'count' => 2]], 'more' => false],
            $this->search('user', ' zoe & ')
        );
        $all = $this->search('user');
        $this->assertCount(menu::LIMIT, $all['options']);
        $this->assertTrue($all['more']);
        // The text is looked for as typed: a wildcard matches nobody.
        $this->assertSame([], $this->search('user', 'Z%e')['options']);
    }

    /**
     * Courses and cohorts are searched too, a hidden cohort only by who may list it.
     */
    public function test_courses_and_cohorts_are_searched(): void {
        $gen = $this->getDataGenerator();
        $algebra = $gen->create_course(['fullname' => 'Algebra & Co']);
        $botany = $gen->create_course(['fullname' => 'Botany']);
        $owner = $this->owner('Ada', (int) $algebra->id);
        issue_factory::tool_certificate_issue($this->template, (int) $owner->id, (int) $botany->id, 2000, 'B');
        $open = $gen->create_cohort(['name' => 'Class open']);
        $hidden = $gen->create_cohort(['name' => 'Class hidden', 'visible' => 0]);
        cohort_add_member($open->id, $owner->id);
        cohort_add_member($hidden->id, $owner->id);
        $this->log_in_manager();

        $this->assertSame(
            [['value' => (int) $algebra->id, 'text' => 'Algebra & Co', 'count' => 1]],
            $this->search('course', 'algebra')['options']
        );
        $this->assertCount(2, $this->search('course')['options']);
        $this->assertSame(['Class hidden', 'Class open'], array_column($this->search('cohort', 'class')['options'], 'text'));
        $this->assertSame(['Class open'], array_column($this->search('cohort', 'open')['options'], 'text'));

        $roleid = (int) $gen->create_role();
        assign_capability('block/download_certificates:manage', CAP_ALLOW, $roleid, \context_system::instance()->id, true);
        $limited = $gen->create_user();
        $gen->role_assign($roleid, $limited->id);
        $this->setUser($limited);
        $this->assertSame(['Class open'], array_column($this->search('cohort', 'class')['options'], 'text'));
    }

    /**
     * A teacher's search stays in their courses and offers no cohort; a learner and the guest are refused,
     * and so is a menu that does not exist.
     */
    public function test_the_search_follows_the_scope(): void {
        $gen = $this->getDataGenerator();
        $mine = $gen->create_course(['fullname' => 'Mine']);
        $other = $gen->create_course(['fullname' => 'Other']);
        $student = $this->owner('Ada', (int) $mine->id);
        $this->owner('Bob', (int) $other->id);
        $teacher = $gen->create_user(['firstname' => 'Tom', 'lastname' => 'Teacher']);
        $gen->enrol_user($teacher->id, $mine->id, 'teacher');
        $gen->enrol_user($teacher->id, $other->id, 'student');
        issue_factory::tool_certificate_issue($this->template, (int) $teacher->id, (int) $other->id, 1000, 'TOM');

        $this->setUser($teacher);
        $this->assertSame(['Ada Owner', 'Tom Teacher'], array_column($this->search('user')['options'], 'text'));
        // Their own certificate of the other course is in scope, and that course's ZIP is not theirs to ask for.
        $this->assertSame([(int) $mine->id], array_column($this->search('course')['options'], 'value'));
        $this->assertSame('accessdenied', $this->error_of('cohort'));
        $this->assertSame('invalidtype', $this->error_of('everything'));

        $this->setUser($student);
        $this->assertSame('accessdenied', $this->error_of('user'));
        $this->setGuestUser();
        $this->assertSame('noguest', $this->error_of('user'));

        $this->log_in_manager();
        $this->assertNull($this->error_of('cohort'));
        $this->assertCount(3, $this->search('user')['options']);
    }
}
