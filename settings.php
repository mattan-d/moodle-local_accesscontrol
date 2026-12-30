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
 * Site administration settings.
 *
 * @package    local_accesscontrol
 * @copyright  2026
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_accesscontrol', get_string('pluginname', 'local_accesscontrol'));
    $ADMIN->add('localplugins', $settings);

    $settings->add(new admin_setting_configcheckbox(
        'local_accesscontrol/enabled',
        get_string('enabled', 'local_accesscontrol'),
        get_string('enabled_desc', 'local_accesscontrol'),
        1
    ));

    $settings->add(new admin_setting_configtext(
        'local_accesscontrol/dashboardurl',
        get_string('dashboardurl', 'local_accesscontrol'),
        get_string('dashboardurl_desc', 'local_accesscontrol'),
        '',
        PARAM_URL
    ));

    $settings->add(new admin_setting_configtext(
        'local_accesscontrol/bannermessage',
        get_string('bannermessage', 'local_accesscontrol'),
        get_string('bannermessage_desc', 'local_accesscontrol'),
        get_string('defaultbannermessage', 'local_accesscontrol'),
        PARAM_TEXT
    ));

    $settings->add(new admin_setting_heading(
        'local_accesscontrol/exemptionheading',
        get_string('exemptions', 'local_accesscontrol'),
        get_string('exemptionheading_desc', 'local_accesscontrol')
    ));

    $settings->add(new admin_setting_configtext(
        'local_accesscontrol/miluimfield',
        get_string('miluimfield', 'local_accesscontrol'),
        get_string('miluimfield_desc', 'local_accesscontrol'),
        'realation_group',
        PARAM_ALPHANUMEXT
    ));

    $settings->add(new admin_setting_configtext(
        'local_accesscontrol/miluimkeyword',
        get_string('miluimkeyword', 'local_accesscontrol'),
        get_string('miluimkeyword_desc', 'local_accesscontrol'),
        'מילואים',
        PARAM_TEXT
    ));

    $settings->add(new admin_setting_configtext(
        'local_accesscontrol/nifradfield',
        get_string('nifradfield', 'local_accesscontrol'),
        get_string('nifradfield_desc', 'local_accesscontrol'),
        'class',
        PARAM_ALPHANUMEXT
    ));

    $settings->add(new admin_setting_configtext(
        'local_accesscontrol/nifradkeyword',
        get_string('nifradkeyword', 'local_accesscontrol'),
        get_string('nifradkeyword_desc', 'local_accesscontrol'),
        'נפרד',
        PARAM_TEXT
    ));

    $settings->add(new admin_setting_configtext(
        'local_accesscontrol/exemptroles',
        get_string('exemptroles', 'local_accesscontrol'),
        get_string('exemptroles_desc', 'local_accesscontrol'),
        'manager,coursecreator,editingteacher,teacher,academicmanager,pedagogicmanager',
        PARAM_TEXT
    ));
}
