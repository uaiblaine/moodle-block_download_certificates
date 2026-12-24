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
 * Privacy provider for the certificate download requests stored by the block.
 *
 * @package   block_download_certificates
 * @copyright 2015 Manieer Chhettri
 * @copyright 2025 E-learning Touch <contact@elearningtouch.com>
 * @copyright 2026 Anderson Blaine
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace block_download_certificates\privacy;

use block_download_certificates\local\task_storage;
use block_download_certificates\local\zip_tasks;
use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\transform;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;

/**
 * Privacy provider: the asynchronous download requests of a user, kept in the user's own context, and
 * the requests somebody else made for that user's certificates, which name them in their filter.
 *
 * A course, cohort or date request names nobody: its archive may hold a person's certificates for the day
 * it is kept, and nothing in the row says so.
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\core_userlist_provider,
    \core_privacy\local\request\plugin\provider {
    /** @var string The only table the block owns. */
    private const TABLE = 'block_download_certificates_tasks';

    /**
     * Describe the personal data stored by the block.
     *
     * @param collection $collection The collection to add the metadata to.
     * @return collection The updated collection.
     */
    public static function get_metadata(collection $collection): collection {
        $collection->add_database_table(self::TABLE, [
            'userid' => 'privacy:metadata:block_download_certificates_tasks:userid',
            'type' => 'privacy:metadata:block_download_certificates_tasks:type',
            'params' => 'privacy:metadata:block_download_certificates_tasks:params',
            'status' => 'privacy:metadata:block_download_certificates_tasks:status',
            'filepath' => 'privacy:metadata:block_download_certificates_tasks:filepath',
            'timecreated' => 'privacy:metadata:block_download_certificates_tasks:timecreated',
            'timemodified' => 'privacy:metadata:block_download_certificates_tasks:timemodified',
            'error' => 'privacy:metadata:block_download_certificates_tasks:error',
        ], 'privacy:metadata:block_download_certificates_tasks');

        return $collection;
    }

    /**
     * Get the contexts holding data of a user: their own user context, when they requested a download or
     * somebody requested their certificates.
     *
     * @param int $userid The user to search for.
     * @return contextlist The contexts with data of the user.
     */
    public static function get_contexts_for_userid(int $userid): contextlist {
        $contextlist = new contextlist();
        $contextlist->add_from_sql(
            'SELECT ctx.id
               FROM {context} ctx
              WHERE ctx.contextlevel = :contextlevel
                AND ctx.instanceid = :userid
                AND EXISTS (SELECT 1 FROM {' . self::TABLE . '} t WHERE t.userid = ctx.instanceid)',
            ['contextlevel' => CONTEXT_USER, 'userid' => $userid]
        );
        if (self::get_requests_about($userid)) {
            $contextlist->add_user_context($userid);
        }

        return $contextlist;
    }

    /**
     * Add the users who have data in a user context.
     *
     * @param userlist $userlist The userlist to add the users to.
     * @return void
     */
    public static function get_users_in_context(userlist $userlist): void {
        global $DB;

        $context = $userlist->get_context();
        if ($context->contextlevel !== CONTEXT_USER) {
            return;
        }
        if (
            $DB->record_exists(self::TABLE, ['userid' => $context->instanceid])
            || self::get_requests_about((int) $context->instanceid)
        ) {
            $userlist->add_user((int) $context->instanceid);
        }
    }

    /**
     * Export the download requests of the approved user context.
     *
     * The generated ZIP archive is not exported: it is a temporary copy, deleted once downloaded or expired,
     * of certificates that the certificate plugins export to their owners. Nor is `filepath`, an upstream
     * column that this plugin leaves empty.
     *
     * Of a request somebody else made for the user's certificates, the export says that there was one and
     * when, never who made it.
     *
     * @param approved_contextlist $contextlist The approved contexts to export for.
     * @return void
     */
    public static function export_user_data(approved_contextlist $contextlist): void {
        global $DB;

        $user = $contextlist->get_user();
        foreach ($contextlist->get_contexts() as $context) {
            if ($context->contextlevel !== CONTEXT_USER || (int) $context->instanceid !== (int) $user->id) {
                continue;
            }
            $tasks = $DB->get_records(self::TABLE, ['userid' => $user->id], 'id ASC');
            foreach ($tasks as $task) {
                $data = (object) [
                    'type' => $task->type,
                    'params' => $task->params,
                    'status' => $task->status,
                    'timecreated' => transform::datetime($task->timecreated),
                    'timemodified' => transform::datetime($task->timemodified),
                    'error' => $task->error,
                ];
                writer::with_context($context)->export_data([
                    get_string('privacy:path:tasks', 'block_download_certificates'),
                    (string) $task->id,
                ], $data);
            }
            foreach (self::get_requests_about((int) $user->id) as $task) {
                writer::with_context($context)->export_data([
                    get_string('privacy:path:requestsabout', 'block_download_certificates'),
                    (string) $task->id,
                ], (object) [
                    'type' => $task->type,
                    'status' => $task->status,
                    'timecreated' => transform::datetime($task->timecreated),
                    'timemodified' => transform::datetime($task->timemodified),
                ]);
            }
        }
    }

    /**
     * Delete the data of every user in a context.
     *
     * @param \context $context The context to delete in.
     * @return void
     */
    public static function delete_data_for_all_users_in_context(\context $context): void {
        if ($context->contextlevel !== CONTEXT_USER) {
            return;
        }
        self::delete_tasks((int) $context->instanceid);
    }

    /**
     * Delete the data of one user in the approved contexts.
     *
     * @param approved_contextlist $contextlist The approved contexts and the user.
     * @return void
     */
    public static function delete_data_for_user(approved_contextlist $contextlist): void {
        $user = $contextlist->get_user();
        foreach ($contextlist->get_contexts() as $context) {
            if ($context->contextlevel === CONTEXT_USER && (int) $context->instanceid === (int) $user->id) {
                self::delete_tasks((int) $user->id);
            }
        }
    }

    /**
     * Delete the data of several users in one context.
     *
     * @param approved_userlist $userlist The approved users and the context.
     * @return void
     */
    public static function delete_data_for_users(approved_userlist $userlist): void {
        $context = $userlist->get_context();
        if ($context->contextlevel !== CONTEXT_USER) {
            return;
        }
        // A user context holds the data of its owner only.
        if (in_array((int) $context->instanceid, array_map('intval', $userlist->get_userids()), true)) {
            self::delete_tasks((int) $context->instanceid);
        }
    }

    /**
     * The requests other users made for the certificates of a user.
     *
     * @param int $userid The certificate owner.
     * @return \stdClass[] Rows keyed by id.
     */
    private static function get_requests_about(int $userid): array {
        global $DB;

        // The filter is JSON in a text column: the database narrows, the decoded value decides.
        $tasks = $DB->get_records_select(
            self::TABLE,
            'type = :type AND userid <> :requester AND ' . $DB->sql_like('params', ':params'),
            ['type' => 'user', 'requester' => $userid, 'params' => '%"userid":' . $userid . '%'],
            'id ASC'
        );
        return array_filter($tasks, static function (\stdClass $task) use ($userid): bool {
            $params = json_decode((string) $task->params, true);
            return is_array($params) && (int) ($params['userid'] ?? 0) === $userid;
        });
    }

    /**
     * Delete a user's rows and the task directory of each, where its ZIP lives, and take the user out of
     * the requests somebody else made for their certificates.
     *
     * Such a request keeps its row, which is its requester's data: its archive goes, its filter is cleared
     * and it fails with a reason the requester can read. When the row's lock is not had in time the row
     * goes too, since the erasure cannot wait.
     *
     *
     * The directory follows from the row id; the stored `filepath` is data, not a trusted location,
     * and is never deleted.
     *
     * @param int $userid The user.
     * @return void
     */
    private static function delete_tasks(int $userid): void {
        global $DB;

        foreach ($DB->get_fieldset_select(self::TABLE, 'id', 'userid = :userid', ['userid' => $userid]) as $taskid) {
            task_storage::delete((int) $taskid);
        }
        $DB->delete_records(self::TABLE, ['userid' => $userid]);

        foreach (array_keys(self::get_requests_about($userid)) as $taskid) {
            $failed = zip_tasks::fail((int) $taskid, 'taskerror_erased');
            task_storage::delete((int) $taskid);
            if ($failed) {
                $DB->set_field(self::TABLE, 'params', null, ['id' => $taskid]);
            } else {
                $DB->delete_records(self::TABLE, ['id' => $taskid]);
            }
        }
    }
}
