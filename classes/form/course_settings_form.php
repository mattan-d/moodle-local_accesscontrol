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
 * Course settings form.
 *
 * @package    local_accesscontrol
 * @copyright  2026
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_accesscontrol\form;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');

/**
 * Form for mandatory course settings.
 */
class course_settings_form extends \moodleform {
    /**
     * Form definition.
     *
     * @return void
     */
    public function definition() {
        $mform = $this->_form;
        $courseid = (int)$this->_customdata['courseid'];
        $canmanage = !empty($this->_customdata['canmanage']);
        $hascompletion = \local_accesscontrol\manager::course_has_completion_criteria($courseid);

        $mform->addElement('hidden', 'id', $courseid);
        $mform->setType('id', PARAM_INT);

        $mform->addElement('header', 'settingsheader', get_string('coursesettings', 'local_accesscontrol'));

        $mform->addElement('selectyesno', 'mandatory', get_string('mandatory', 'local_accesscontrol'));
        $mform->addHelpButton('mandatory', 'mandatory', 'local_accesscontrol');
        $mform->setDefault('mandatory', 0);

        $mform->addElement('date_time_selector', 'deadline', get_string('deadline', 'local_accesscontrol'), [
            'optional' => true,
        ]);
        $mform->addHelpButton('deadline', 'deadline', 'local_accesscontrol');

        $mform->addElement('selectyesno', 'blockenabled', get_string('blockenabled', 'local_accesscontrol'));
        $mform->addHelpButton('blockenabled', 'blockenabled', 'local_accesscontrol');
        $mform->setDefault('blockenabled', 0);
        $mform->disabledIf('blockenabled', 'mandatory', 'eq', 0);

        if (!$hascompletion) {
            $mform->addElement('static', 'completionwarning', '',
                \html_writer::div(get_string('completionwarning', 'local_accesscontrol'), 'alert alert-warning'));
        }

        $mform->addElement('header', 'exemptionheader', get_string('exemptions', 'local_accesscontrol'));
        $mform->setExpanded('exemptionheader');

        $mform->addElement('selectyesno', 'exemptmiluim', get_string('exemptmiluim', 'local_accesscontrol'));
        $mform->addHelpButton('exemptmiluim', 'exemptmiluim', 'local_accesscontrol');
        $mform->setDefault('exemptmiluim', 1);
        $mform->disabledIf('exemptmiluim', 'mandatory', 'eq', 0);

        $mform->addElement('selectyesno', 'exemptnifrad', get_string('exemptnifrad', 'local_accesscontrol'));
        $mform->addHelpButton('exemptnifrad', 'exemptnifrad', 'local_accesscontrol');
        $mform->setDefault('exemptnifrad', 1);
        $mform->disabledIf('exemptnifrad', 'mandatory', 'eq', 0);

        if ($canmanage) {
            $this->add_action_buttons(false, get_string('savechanges'));
        } else {
            $mform->hardFreeze();
        }
    }

    /**
     * Validation.
     *
     * @param array $data
     * @param array $files
     * @return array
     */
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);
        $courseid = (int)$data['id'];

        if (!empty($data['mandatory']) && !empty($data['blockenabled'])) {
            if (empty($data['deadline'])) {
                $errors['deadline'] = get_string('errordeadlinerequired', 'local_accesscontrol');
            }
            if (!\local_accesscontrol\manager::course_has_completion_criteria($courseid)) {
                $errors['blockenabled'] = get_string('errorcompletionrequired', 'local_accesscontrol');
            }
        }

        if (!empty($data['mandatory']) && empty($data['deadline']) && !empty($data['blockenabled'])) {
            $errors['deadline'] = get_string('errordeadlinerequired', 'local_accesscontrol');
        }

        return $errors;
    }
}
