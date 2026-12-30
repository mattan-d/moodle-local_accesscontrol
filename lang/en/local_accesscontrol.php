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
 * English strings.
 *
 * @package    local_accesscontrol
 * @copyright  2026
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Mandatory course access control';
$string['coursesettings'] = 'Mandatory course settings';
$string['mandatory'] = 'Mandatory course';
$string['mandatory_help'] = 'When enabled, this course participates in the mandatory completion checks.';
$string['deadline'] = 'Completion deadline';
$string['deadline_help'] = 'Learners may use the site as usual until this date and time. After the deadline, enrolled users who have not completed the course may be blocked from regular courses.';
$string['blockenabled'] = 'Enable blocking after the deadline';
$string['blockenabled_help'] = 'Keep the mandatory settings saved without enforcing the block until this option is enabled.';
$string['exemptions'] = 'Population exemptions';
$string['exemptmiluim'] = 'Exempt reserve-duty population';
$string['exemptmiluim_help'] = 'If enabled, users whose affiliation profile field contains the configured reserve-duty keyword are not blocked by this course.';
$string['exemptnifrad'] = 'Exempt separate-class population';
$string['exemptnifrad_help'] = 'If enabled, users whose class profile field contains the configured keyword are not blocked by this course.';
$string['completionwarning'] = 'Course completion is not configured for this course. Blocking cannot be enabled until completion criteria exist.';
$string['errordeadlinerequired'] = 'A completion deadline is required when blocking is enabled.';
$string['errorcompletionrequired'] = 'Blocking cannot be enabled until course completion criteria are defined.';
$string['settingssaved'] = 'Mandatory course settings saved.';
$string['statusheading'] = 'Current status';
$string['statusactive'] = 'Blocking rule currently active';
$string['notset'] = 'Not set';
$string['enrolledcount'] = 'Enrolled users';
$string['completedcount'] = 'Users who completed the course';
$string['blockingcount'] = 'Users currently blocked by this course';
$string['viewreport'] = 'View user report';
$string['reporttitle'] = 'Mandatory course report';
$string['completed'] = 'Completed';
$string['exemption'] = 'Exemption';
$string['causingblock'] = 'Currently causing a block';
$string['nousers'] = 'No enrolled users were found.';
$string['exemptrole'] = 'Exempt role';
$string['accessblocked'] = 'Access to this course is blocked until mandatory courses are completed.';
$string['defaultbannermessage'] = 'לא ביצעת את לומדות החובה ולכן תכני המודל חסומים בעבורך.';
$string['enabled'] = 'Enable plugin';
$string['enabled_desc'] = 'When disabled, no learner is blocked by this plugin.';
$string['dashboardurl'] = 'Dashboard URL';
$string['dashboardurl_desc'] = 'Blocked learners are redirected here. Leave empty to use /my/.';
$string['bannermessage'] = 'Dashboard block message';
$string['bannermessage_desc'] = 'Message shown in red, fixed to the dashboard footer, while a learner is blocked.';
$string['exemptionheading_desc'] = 'Profile field shortnames and keywords used for automatic exemptions. Teachers can enable or disable each exemption per course.';
$string['miluimfield'] = 'Reserve-duty profile field shortname';
$string['miluimfield_desc'] = 'Shortname of the affiliation profile field. Default: realation_group.';
$string['miluimkeyword'] = 'Reserve-duty keyword';
$string['miluimkeyword_desc'] = 'If the profile field contains this keyword, the user matches the reserve-duty exemption.';
$string['nifradfield'] = 'Class profile field shortname';
$string['nifradfield_desc'] = 'Shortname of the class profile field.';
$string['nifradkeyword'] = 'Separate-class keyword';
$string['nifradkeyword_desc'] = 'If the class field contains this keyword, the user matches the separate-class exemption.';
$string['exemptroles'] = 'Roles exempt from blocking';
$string['exemptroles_desc'] = 'Comma-separated role shortnames. Users with any of these roles are not blocked.';
$string['privacy:metadata'] = 'The plugin stores course-level mandatory settings only. Blocking decisions are calculated from Moodle enrolment, completion and profile data.';
$string['eventcourse_settings_updated'] = 'Mandatory course settings updated';
$string['eventaccess_blocked'] = 'Course access blocked';
$string['accesscontrol:view'] = 'View mandatory course settings';
$string['accesscontrol:manage'] = 'Manage mandatory course settings';
$string['accesscontrol:viewreport'] = 'View mandatory course blocking report';
$string['accesscontrol:bypass'] = 'Bypass mandatory course blocking';
