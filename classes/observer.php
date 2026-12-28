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
 * Event observers.
 *
 * @package    local_accesscontrol
 * @copyright  2026
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_accesscontrol;

defined('MOODLE_INTERNAL') || die();

/**
 * Cache invalidation observers.
 */
class observer {
    /**
     * Course completion changed for a user.
     *
     * @param \core\event\course_completed $event
     * @return void
     */
    public static function course_completed(\core\event\course_completed $event): void {
        manager::invalidate_user_cache((int)$event->relateduserid);
    }

    /**
     * Enrolment created, updated or deleted.
     *
     * @param \core\event\base $event
     * @return void
     */
    public static function enrolment_changed(\core\event\base $event): void {
        manager::invalidate_user_cache((int)$event->relateduserid);
    }

    /**
     * User profile updated, including custom fields.
     *
     * @param \core\event\user_updated $event
     * @return void
     */
    public static function user_updated(\core\event\user_updated $event): void {
        manager::invalidate_user_cache((int)$event->objectid);
    }

    /**
     * Course updated, including visibility or completion settings.
     *
     * @param \core\event\course_updated $event
     * @return void
     */
    public static function course_updated(\core\event\course_updated $event): void {
        manager::invalidate_course_cache((int)$event->objectid);
    }

    /**
     * Course deleted.
     *
     * @param \core\event\course_deleted $event
     * @return void
     */
    public static function course_deleted(\core\event\course_deleted $event): void {
        global $DB;
        $DB->delete_records(manager::TABLE, ['courseid' => (int)$event->objectid]);
        \cache::make('local_accesscontrol', 'userstate')->purge();
    }

    /**
     * Role assignment changed.
     *
     * @param \core\event\base $event
     * @return void
     */
    public static function role_changed(\core\event\base $event): void {
        manager::invalidate_user_cache((int)$event->relateduserid);
    }
}
