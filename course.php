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
 * Course-level mandatory access settings.
 *
 * @package    local_accesscontrol
 * @copyright  2026
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/completionlib.php');

$id = required_param('id', PARAM_INT);
$course = get_course($id);
$context = context_course::instance($course->id);

require_login($course);
$canmanage = has_capability('local/accesscontrol:manage', $context);
if (!$canmanage) {
    require_capability('local/accesscontrol:view', $context);
}
$canreport = has_capability('local/accesscontrol:viewreport', $context);

$PAGE->set_url(new moodle_url('/local/accesscontrol/course.php', ['id' => $course->id]));
$PAGE->set_context($context);
$PAGE->set_course($course);
$PAGE->set_pagelayout('admin');
$PAGE->set_title(get_string('coursesettings', 'local_accesscontrol'));
$PAGE->set_heading($course->fullname);
$PAGE->navbar->add(get_string('coursesettings', 'local_accesscontrol'));

$settings = \local_accesscontrol\manager::get_course_settings($course->id);
$form = new \local_accesscontrol\form\course_settings_form(null, [
    'courseid' => $course->id,
    'canmanage' => $canmanage,
]);

$form->set_data([
    'id' => $course->id,
    'mandatory' => $settings->mandatory,
    'deadline' => $settings->deadline,
    'blockenabled' => $settings->blockenabled,
    'exemptmiluim' => $settings->exemptmiluim,
    'exemptnifrad' => $settings->exemptnifrad,
]);

if ($canmanage && $form->is_cancelled()) {
    redirect(new moodle_url('/course/view.php', ['id' => $course->id]));
} else if ($canmanage && ($data = $form->get_data())) {
    \local_accesscontrol\manager::save_course_settings($course->id, $data);
    redirect($PAGE->url, get_string('settingssaved', 'local_accesscontrol'), null, \core\output\notification::NOTIFY_SUCCESS);
}

$stats = \local_accesscontrol\manager::get_course_stats($course->id);

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('coursesettings', 'local_accesscontrol'));

if (!$stats->hascompletion) {
    echo $OUTPUT->notification(get_string('completionwarning', 'local_accesscontrol'), 'warning');
}

$form->display();

echo $OUTPUT->heading(get_string('statusheading', 'local_accesscontrol'), 3);

$table = new html_table();
$table->attributes['class'] = 'generaltable';
$table->data = [
    [get_string('statusactive', 'local_accesscontrol'),
        $stats->active ? get_string('yes') : get_string('no')],
    [get_string('deadline', 'local_accesscontrol'),
        $stats->deadline ? userdate($stats->deadline) : get_string('notset', 'local_accesscontrol')],
    [get_string('enrolledcount', 'local_accesscontrol'), $stats->enrolled],
    [get_string('completedcount', 'local_accesscontrol'), $stats->completed],
    [get_string('blockingcount', 'local_accesscontrol'), $stats->blocking],
];
echo html_writer::table($table);

if ($canreport) {
    echo html_writer::div(
        html_writer::link(
            new moodle_url('/local/accesscontrol/report.php', ['id' => $course->id]),
            get_string('viewreport', 'local_accesscontrol'),
            ['class' => 'btn btn-secondary']
        ),
        'mt-3'
    );
}

echo $OUTPUT->footer();
