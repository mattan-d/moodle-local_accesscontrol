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
 * Hook callbacks.
 *
 * @package    local_accesscontrol
 * @copyright  2026
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_accesscontrol;

defined('MOODLE_INTERNAL') || die();

/**
 * Output hook callbacks.
 */
class hook_callbacks {
    /**
     * Safety-net enforcement for pages that set a course context.
     *
     * @param \core\hook\output\before_http_headers $hook
     * @return void
     */
    public static function before_http_headers(\core\hook\output\before_http_headers $hook): void {
        global $PAGE;

        manager::enforce_access(null, false);

        if (isloggedin() && !isguestuser() && manager::is_user_blocked((int)$GLOBALS['USER']->id)) {
            $PAGE->requires->css('/local/accesscontrol/styles.css');
            if (manager::should_show_dashboard_banner()) {
                $PAGE->add_body_class('local-accesscontrol-blocked');
            }
        }
    }

    /**
     * Inject the red dashboard banner into the footer.
     *
     * @param \core\hook\output\before_footer_html_generation $hook
     * @return void
     */
    public static function before_footer_html_generation(
        \core\hook\output\before_footer_html_generation $hook
    ): void {
        $html = manager::render_dashboard_banner();
        if ($html !== '') {
            $hook->add_html($html);
        }
    }
}
