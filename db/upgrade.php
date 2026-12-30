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
 * Upgrade steps.
 *
 * @package    local_accesscontrol
 * @copyright  2026
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Plugin upgrade.
 *
 * @param int $oldversion
 * @return bool
 */
function xmldb_local_accesscontrol_upgrade($oldversion) {
    if ($oldversion < 2026123001) {
        $current = get_config('local_accesscontrol', 'miluimfield');
        if ($current === false || $current === '' || $current === 'affiliation') {
            set_config('miluimfield', 'realation_group', 'local_accesscontrol');
        }
        \cache::make('local_accesscontrol', 'userstate')->purge();
    }

    return true;
}
