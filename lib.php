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
 * Plugin library callbacks.
 *
 * @package    local_accesscontrol
 * @copyright  2026
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Enforce blocking after a successful login check on a course or activity.
 *
 * @param mixed $courseorid
 * @param bool $autologinguest
 * @param mixed $cm
 * @param bool $setwantsurltome
 * @param bool $preventredirect
 * @return void
 */
function local_accesscontrol_after_require_login($courseorid = null, $autologinguest = null, $cm = null,
        $setwantsurltome = null, $preventredirect = false) {
    $courseid = null;
    if ($cm && !empty($cm->course)) {
        $courseid = (int)$cm->course;
    } else if (is_object($courseorid) && !empty($courseorid->id)) {
        $courseid = (int)$courseorid->id;
    } else if (is_numeric($courseorid)) {
        $courseid = (int)$courseorid;
    }

    \local_accesscontrol\manager::enforce_access($courseid, (bool)$preventredirect);
}

/**
 * Add the plugin page to course administration.
 *
 * @param settings_navigation $settingsnav
 * @param context $context
 * @return void
 */
function local_accesscontrol_extend_settings_navigation(settings_navigation $settingsnav, $context) {
    global $PAGE;

    if (empty($PAGE->course->id) || (int)$PAGE->course->id === SITEID) {
        return;
    }

    $coursecontext = context_course::instance($PAGE->course->id);
    $canview = has_capability('local/accesscontrol:view', $coursecontext)
        || has_capability('local/accesscontrol:manage', $coursecontext)
        || has_capability('local/accesscontrol:viewreport', $coursecontext);
    if (!$canview) {
        return;
    }

    $coursenode = $settingsnav->find('courseadmin', navigation_node::TYPE_COURSE);
    if (!$coursenode) {
        return;
    }

    $url = new moodle_url('/local/accesscontrol/course.php', ['id' => $PAGE->course->id]);
    $node = navigation_node::create(
        get_string('coursesettings', 'local_accesscontrol'),
        $url,
        navigation_node::TYPE_SETTING,
        null,
        'local_accesscontrol',
        new pix_icon('i/lock', '')
    );
    $coursenode->add_node($node);
}
