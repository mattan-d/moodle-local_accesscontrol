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
 * Course blocking report.
 *
 * @package    local_accesscontrol
 * @copyright  2026
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');

$id = required_param('id', PARAM_INT);
$course = get_course($id);
$context = context_course::instance($course->id);

require_login($course);
require_capability('local/accesscontrol:viewreport', $context);

$PAGE->set_url(new moodle_url('/local/accesscontrol/report.php', ['id' => $course->id]));
$PAGE->set_context($context);
$PAGE->set_course($course);
$PAGE->set_pagelayout('report');
$PAGE->set_title(get_string('reporttitle', 'local_accesscontrol'));
$PAGE->set_heading($course->fullname);
$PAGE->navbar->add(get_string('coursesettings', 'local_accesscontrol'),
    new moodle_url('/local/accesscontrol/course.php', ['id' => $course->id]));
$PAGE->navbar->add(get_string('reporttitle', 'local_accesscontrol'));

$rows = \local_accesscontrol\manager::get_course_report($course->id);

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('reporttitle', 'local_accesscontrol'));

$table = new html_table();
$table->head = [
    get_string('fullname'),
    get_string('email'),
    get_string('completed', 'local_accesscontrol'),
    get_string('exemption', 'local_accesscontrol'),
    get_string('causingblock', 'local_accesscontrol'),
];
$table->attributes['class'] = 'generaltable';
$table->data = [];

foreach ($rows as $row) {
    $userurl = new moodle_url('/user/view.php', ['id' => $row->userid, 'course' => $course->id]);
    $table->data[] = [
        html_writer::link($userurl, $row->fullname),
        s($row->email),
        $row->completed ? get_string('yes') : get_string('no'),
        $row->exemptreason !== '' ? s($row->exemptreason) : '-',
        $row->blocking ? get_string('yes') : get_string('no'),
    ];
}

if (empty($table->data)) {
    echo $OUTPUT->notification(get_string('nousers', 'local_accesscontrol'), 'info');
} else {
    echo html_writer::table($table);
}

echo $OUTPUT->footer();
