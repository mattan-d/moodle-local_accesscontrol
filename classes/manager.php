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
 * Core blocking and settings logic.
 *
 * @package    local_accesscontrol
 * @copyright  2026
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_accesscontrol;

defined('MOODLE_INTERNAL') || die();

/**
 * Manager for mandatory-course access control.
 */
class manager {
    /** @var string Course settings table. */
    public const TABLE = 'local_accesscontrol_course';

    /**
     * Whether the plugin is enabled site-wide.
     *
     * @return bool
     */
    public static function is_enabled(): bool {
        $enabled = get_config('local_accesscontrol', 'enabled');
        return $enabled === false || (int)$enabled === 1;
    }

    /**
     * Dashboard URL used for blocked redirects.
     *
     * @return \moodle_url
     */
    public static function get_dashboard_url(): \moodle_url {
        $configured = trim((string)get_config('local_accesscontrol', 'dashboardurl'));
        if ($configured !== '') {
            return new \moodle_url($configured);
        }

        return new \moodle_url('/my/');
    }

    /**
     * Load course settings, creating defaults when missing.
     *
     * @param int $courseid
     * @return \stdClass
     */
    public static function get_course_settings(int $courseid): \stdClass {
        global $DB;

        $record = $DB->get_record(self::TABLE, ['courseid' => $courseid]);
        if ($record) {
            return $record;
        }

        $record = (object)[
            'id' => 0,
            'courseid' => $courseid,
            'mandatory' => 0,
            'deadline' => 0,
            'blockenabled' => 0,
            'exemptmiluim' => 1,
            'exemptnifrad' => 1,
            'usermodified' => 0,
            'timecreated' => 0,
            'timemodified' => 0,
        ];

        return $record;
    }

    /**
     * Persist course settings and invalidate related caches.
     *
     * @param int $courseid
     * @param \stdClass $data
     * @return \stdClass Saved record
     */
    public static function save_course_settings(int $courseid, \stdClass $data): \stdClass {
        global $DB, $USER;

        $now = time();
        $existing = $DB->get_record(self::TABLE, ['courseid' => $courseid]);

        $record = (object)[
            'courseid' => $courseid,
            'mandatory' => empty($data->mandatory) ? 0 : 1,
            'deadline' => empty($data->deadline) ? 0 : (int)$data->deadline,
            'blockenabled' => empty($data->blockenabled) ? 0 : 1,
            'exemptmiluim' => empty($data->exemptmiluim) ? 0 : 1,
            'exemptnifrad' => empty($data->exemptnifrad) ? 0 : 1,
            'usermodified' => (int)$USER->id,
            'timemodified' => $now,
        ];

        if (!$record->mandatory) {
            $record->blockenabled = 0;
        }

        if ($existing) {
            $record->id = $existing->id;
            $record->timecreated = $existing->timecreated;
            $DB->update_record(self::TABLE, $record);
        } else {
            $record->timecreated = $now;
            $record->id = $DB->insert_record(self::TABLE, $record);
        }

        self::invalidate_course_cache($courseid);

        $event = \local_accesscontrol\event\course_settings_updated::create([
            'objectid' => $record->id,
            'context' => \context_course::instance($courseid),
            'other' => [
                'mandatory' => $record->mandatory,
                'deadline' => $record->deadline,
                'blockenabled' => $record->blockenabled,
                'exemptmiluim' => $record->exemptmiluim,
                'exemptnifrad' => $record->exemptnifrad,
            ],
        ]);
        $event->trigger();

        return $record;
    }

    /**
     * Whether the course has usable completion criteria.
     *
     * @param int $courseid
     * @return bool
     */
    public static function course_has_completion_criteria(int $courseid): bool {
        global $CFG, $DB;

        require_once($CFG->libdir . '/completionlib.php');

        $course = $DB->get_record('course', ['id' => $courseid], '*', MUST_EXIST);
        $completion = new \completion_info($course);
        if (!$completion->is_enabled()) {
            return false;
        }

        return !empty($completion->get_criteria());
    }

    /**
     * Whether Moodle considers the course complete for the user.
     *
     * @param int $courseid
     * @param int $userid
     * @return bool
     */
    public static function is_course_complete(int $courseid, int $userid): bool {
        global $CFG, $DB;

        require_once($CFG->libdir . '/completionlib.php');

        $course = $DB->get_record('course', ['id' => $courseid], '*', IGNORE_MISSING);
        if (!$course) {
            return false;
        }

        $completion = new \completion_info($course);
        if (!$completion->is_enabled()) {
            return false;
        }

        return $completion->is_course_complete($userid);
    }

    /**
     * Read-only stats for the course settings page.
     *
     * @param int $courseid
     * @return \stdClass
     */
    public static function get_course_stats(int $courseid): \stdClass {
        $settings = self::get_course_settings($courseid);
        $userids = self::get_enrolled_userids($courseid);

        $completed = 0;
        $blocking = 0;
        foreach ($userids as $userid) {
            if (self::is_course_complete($courseid, $userid)) {
                $completed++;
                continue;
            }
            if (self::course_currently_blocks_user($settings, $userid)) {
                $blocking++;
            }
        }

        $now = time();
        $active = !empty($settings->mandatory)
            && !empty($settings->blockenabled)
            && !empty($settings->deadline)
            && $settings->deadline < $now
            && self::course_has_completion_criteria($courseid);

        return (object)[
            'active' => $active,
            'deadline' => (int)$settings->deadline,
            'enrolled' => count($userids),
            'completed' => $completed,
            'blocking' => $blocking,
            'hascompletion' => self::course_has_completion_criteria($courseid),
        ];
    }

    /**
     * Cached blocking state for a user.
     *
     * @param int $userid
     * @return array{blocked:bool,allowedcourseids:int[],blockingcourseids:int[],bypass:bool}
     */
    public static function get_user_state(int $userid): array {
        $cache = \cache::make('local_accesscontrol', 'userstate');
        $cached = $cache->get((string)$userid);
        if (is_array($cached) && isset($cached['blocked'])) {
            return $cached;
        }

        $state = self::compute_user_state($userid);
        $cache->set((string)$userid, $state);
        return $state;
    }

    /**
     * Compute blocking state without cache.
     *
     * @param int $userid
     * @return array{blocked:bool,allowedcourseids:int[],blockingcourseids:int[],bypass:bool}
     */
    public static function compute_user_state(int $userid): array {
        $empty = [
            'blocked' => false,
            'allowedcourseids' => [],
            'blockingcourseids' => [],
            'bypass' => false,
        ];

        if (!self::is_enabled() || $userid <= 0 || isguestuser($userid)) {
            return $empty;
        }

        if (self::user_bypasses_block($userid)) {
            $empty['bypass'] = true;
            return $empty;
        }

        $courses = self::get_user_mandatory_courses($userid);
        $allowed = [];
        $blocking = [];

        foreach ($courses as $course) {
            $allowed[] = (int)$course->courseid;
            if (self::course_currently_blocks_user($course, $userid)) {
                $blocking[] = (int)$course->courseid;
            }
        }

        return [
            'blocked' => !empty($blocking),
            'allowedcourseids' => $allowed,
            'blockingcourseids' => $blocking,
            'bypass' => false,
        ];
    }

    /**
     * Whether the user is currently blocked from regular courses.
     *
     * @param int $userid
     * @return bool
     */
    public static function is_user_blocked(int $userid): bool {
        $state = self::get_user_state($userid);
        return !empty($state['blocked']);
    }

    /**
     * Whether a blocked user may enter this course.
     *
     * @param int $userid
     * @param int $courseid
     * @return bool
     */
    public static function is_course_allowed_when_blocked(int $userid, int $courseid): bool {
        if ($courseid <= SITEID) {
            return true;
        }

        $state = self::get_user_state($userid);
        if (empty($state['blocked'])) {
            return true;
        }

        return in_array($courseid, $state['allowedcourseids'], true);
    }

    /**
     * Enforce access rules for the current request.
     *
     * @param int|null $courseid Course being accessed, if known
     * @param bool $preventredirect
     * @return void
     */
    public static function enforce_access(?int $courseid = null, bool $preventredirect = false): void {
        global $USER, $PAGE, $SCRIPT, $CFG;

        if (!self::is_enabled()) {
            return;
        }

        if (defined('CLI_SCRIPT') && CLI_SCRIPT) {
            return;
        }
        if (defined('WS_SERVER') && WS_SERVER) {
            return;
        }
        if (during_initial_install() || moodle_needs_upgrading()) {
            return;
        }
        if (!isloggedin() || isguestuser()) {
            return;
        }

        if (self::is_always_allowed_script()) {
            return;
        }

        $userid = (int)$USER->id;
        $state = self::get_user_state($userid);
        if (!empty($state['bypass']) || empty($state['blocked'])) {
            return;
        }

        if ($courseid === null) {
            $courseid = self::detect_courseid();
        }

        if ($courseid === null || $courseid <= SITEID) {
            return;
        }

        if (self::is_course_allowed_when_blocked($userid, $courseid)) {
            return;
        }

        $event = \local_accesscontrol\event\access_blocked::create([
            'context' => \context_course::instance($courseid),
            'relateduserid' => $userid,
            'other' => [
                'courseid' => $courseid,
                'script' => $SCRIPT ?? '',
                'blockingcourseids' => implode(',', $state['blockingcourseids']),
            ],
        ]);
        $event->trigger();

        if ($preventredirect || (defined('AJAX_SCRIPT') && AJAX_SCRIPT)) {
            throw new \moodle_exception('accessblocked', 'local_accesscontrol');
        }

        redirect(self::get_dashboard_url());
    }

    /**
     * Whether the dashboard banner should be shown for the current user and page.
     *
     * @return bool
     */
    public static function should_show_dashboard_banner(): bool {
        global $USER;

        if (!self::is_enabled() || !isloggedin() || isguestuser()) {
            return false;
        }

        if (!self::is_dashboard_page()) {
            return false;
        }

        return self::is_user_blocked((int)$USER->id);
    }

    /**
     * HTML banner for blocked users on the dashboard.
     *
     * @return string
     */
    public static function render_dashboard_banner(): string {
        global $OUTPUT;

        if (!self::should_show_dashboard_banner()) {
            return '';
        }

        $message = get_config('local_accesscontrol', 'bannermessage');
        if ($message === false || trim((string)$message) === '') {
            $message = get_string('defaultbannermessage', 'local_accesscontrol');
        }

        return $OUTPUT->render_from_template('local_accesscontrol/block_banner', [
            'message' => format_string($message),
        ]);
    }

    /**
     * Invalidate cached state for one user.
     *
     * @param int $userid
     * @return void
     */
    public static function invalidate_user_cache(int $userid): void {
        if ($userid <= 0) {
            return;
        }
        \cache::make('local_accesscontrol', 'userstate')->delete((string)$userid);
    }

    /**
     * Invalidate cached state for everyone enrolled in a course.
     *
     * @param int $courseid
     * @return void
     */
    public static function invalidate_course_cache(int $courseid): void {
        $cache = \cache::make('local_accesscontrol', 'userstate');
        foreach (self::get_enrolled_userids($courseid) as $userid) {
            $cache->delete((string)$userid);
        }
    }

    /**
     * Users with an active enrolment in the course.
     *
     * @param int $courseid
     * @return int[]
     */
    public static function get_enrolled_userids(int $courseid): array {
        global $DB;

        $now = time();
        $sql = "SELECT DISTINCT ue.userid
                  FROM {user_enrolments} ue
                  JOIN {enrol} e ON e.id = ue.enrolid
                  JOIN {user} u ON u.id = ue.userid
                 WHERE e.courseid = :courseid
                   AND e.status = 0
                   AND ue.status = 0
                   AND u.deleted = 0
                   AND (ue.timestart = 0 OR ue.timestart <= :now1)
                   AND (ue.timeend = 0 OR ue.timeend > :now2)";

        $records = $DB->get_records_sql($sql, [
            'courseid' => $courseid,
            'now1' => $now,
            'now2' => $now,
        ]);

        return array_map('intval', array_keys($records));
    }

    /**
     * Report rows for enrolled users.
     *
     * @param int $courseid
     * @return array
     */
    public static function get_course_report(int $courseid): array {
        global $DB;

        $settings = self::get_course_settings($courseid);
        $userids = self::get_enrolled_userids($courseid);
        if (empty($userids)) {
            return [];
        }

        list($insql, $params) = $DB->get_in_or_equal($userids, SQL_PARAMS_NAMED, 'uid');
        $namefields = \core_user\fields::for_name()->get_sql('u', false, '', '', false)->selects;
        $users = $DB->get_records_sql(
            "SELECT u.id, u.email, $namefields
               FROM {user} u
              WHERE u.id $insql
           ORDER BY u.lastname, u.firstname",
            $params
        );

        $rows = [];
        foreach ($users as $user) {
            $complete = self::is_course_complete($courseid, (int)$user->id);
            $exemptreason = self::get_exemption_reason($settings, (int)$user->id);
            $bypass = self::user_bypasses_block((int)$user->id);
            $blocking = !$complete && !$bypass && $exemptreason === ''
                && self::course_currently_blocks_user($settings, (int)$user->id);

            $rows[] = (object)[
                'userid' => (int)$user->id,
                'fullname' => fullname($user),
                'email' => $user->email,
                'completed' => $complete,
                'exemptreason' => $bypass ? get_string('exemptrole', 'local_accesscontrol') : $exemptreason,
                'blocking' => $blocking,
            ];
        }

        return $rows;
    }

    /**
     * Whether this course currently blocks the given user.
     *
     * @param \stdClass $settings Course settings plus optional courseid
     * @param int $userid
     * @return bool
     */
    public static function course_currently_blocks_user(\stdClass $settings, int $userid): bool {
        if (empty($settings->mandatory) || empty($settings->blockenabled) || empty($settings->deadline)) {
            return false;
        }
        if ((int)$settings->deadline >= time()) {
            return false;
        }
        if (!self::course_has_completion_criteria((int)$settings->courseid)) {
            return false;
        }
        if (self::is_course_complete((int)$settings->courseid, $userid)) {
            return false;
        }
        if (self::user_bypasses_block($userid)) {
            return false;
        }
        if (self::get_exemption_reason($settings, $userid) !== '') {
            return false;
        }

        return true;
    }

    /**
     * Population exemption reason, or empty string.
     *
     * @param \stdClass $settings
     * @param int $userid
     * @return string
     */
    public static function get_exemption_reason(\stdClass $settings, int $userid): string {
        if (!empty($settings->exemptmiluim) && self::profile_field_contains(
            $userid,
            self::get_miluim_field_shortname(),
            self::get_miluim_keyword(),
            true
        )) {
            return get_string('exemptmiluim', 'local_accesscontrol');
        }

        if (!empty($settings->exemptnifrad) && self::profile_field_contains(
            $userid,
            (string)get_config('local_accesscontrol', 'nifradfield'),
            (string)get_config('local_accesscontrol', 'nifradkeyword')
        )) {
            return get_string('exemptnifrad', 'local_accesscontrol');
        }

        return '';
    }

    /**
     * Whether the user is excluded from blocking because of role or capability.
     *
     * @param int $userid
     * @return bool
     */
    public static function user_bypasses_block(int $userid): bool {
        global $DB;

        if (is_siteadmin($userid)) {
            return true;
        }

        $systemcontext = \context_system::instance();
        if (has_capability('local/accesscontrol:bypass', $systemcontext, $userid)) {
            return true;
        }

        $roles = self::get_exempt_roles();
        if (empty($roles)) {
            return false;
        }

        list($insql, $params) = $DB->get_in_or_equal($roles, SQL_PARAMS_NAMED, 'role');
        $params['userid'] = $userid;

        $sql = "SELECT 1
                  FROM {role_assignments} ra
                  JOIN {role} r ON r.id = ra.roleid
                 WHERE ra.userid = :userid
                   AND r.shortname $insql";

        return $DB->record_exists_sql($sql, $params);
    }

    /**
     * Role shortnames that bypass blocking.
     *
     * @return string[]
     */
    public static function get_exempt_roles(): array {
        $configured = get_config('local_accesscontrol', 'exemptroles');
        if ($configured === false || trim((string)$configured) === '') {
            $configured = 'manager,coursecreator,editingteacher,teacher,academicmanager,pedagogicmanager';
        }

        $roles = preg_split('/[\s,]+/', (string)$configured, -1, PREG_SPLIT_NO_EMPTY);
        return array_values(array_unique($roles));
    }

    /**
     * Mandatory courses the user is actively enrolled in.
     *
     * @param int $userid
     * @return \stdClass[]
     */
    protected static function get_user_mandatory_courses(int $userid): array {
        global $DB;

        $now = time();
        $sql = "SELECT DISTINCT ac.*
                  FROM {" . self::TABLE . "} ac
                  JOIN {enrol} e ON e.courseid = ac.courseid
                  JOIN {user_enrolments} ue ON ue.enrolid = e.id
                 WHERE ue.userid = :userid
                   AND ac.mandatory = 1
                   AND e.status = 0
                   AND ue.status = 0
                   AND (ue.timestart = 0 OR ue.timestart <= :now1)
                   AND (ue.timeend = 0 OR ue.timeend > :now2)";

        return $DB->get_records_sql($sql, [
            'userid' => $userid,
            'now1' => $now,
            'now2' => $now,
        ]);
    }

    /**
     * Configured shortname of the affiliation profile field.
     *
     * @return string
     */
    protected static function get_miluim_field_shortname(): string {
        $shortname = trim((string)get_config('local_accesscontrol', 'miluimfield'));
        if ($shortname === '' || $shortname === 'affiliation') {
            return 'realation_group';
        }

        return $shortname;
    }

    /**
     * Configured reserve-duty keyword.
     *
     * @return string
     */
    protected static function get_miluim_keyword(): string {
        $keyword = trim((string)get_config('local_accesscontrol', 'miluimkeyword'));
        return $keyword === '' ? 'מילואים' : $keyword;
    }

    /**
     * Resolve a custom profile field id by shortname.
     *
     * @param string $shortname
     * @param bool $affiliationfallback Also match the affiliation field aliases and Hebrew name.
     * @return int
     */
    protected static function get_profile_field_id(string $shortname, bool $affiliationfallback = false): int {
        global $DB;

        $candidates = [];
        $shortname = trim($shortname);
        if ($shortname !== '') {
            $candidates[] = $shortname;
        }
        if ($affiliationfallback) {
            foreach (['realation_group', 'relation_group', 'affiliation'] as $alias) {
                if (!in_array($alias, $candidates, true)) {
                    $candidates[] = $alias;
                }
            }
        }

        foreach ($candidates as $candidate) {
            $fieldid = $DB->get_field('user_info_field', 'id', ['shortname' => $candidate]);
            if ($fieldid) {
                return (int)$fieldid;
            }
        }

        if ($affiliationfallback) {
            $fields = $DB->get_records('user_info_field', null, '', 'id, name');
            foreach ($fields as $field) {
                if (trim((string)$field->name) === 'קבוצות שיוך') {
                    return (int)$field->id;
                }
            }
        }

        return 0;
    }

    /**
     * Whether a profile field contains a keyword.
     *
     * @param int $userid
     * @param string $shortname
     * @param string $keyword
     * @param bool $affiliationfallback
     * @return bool
     */
    protected static function profile_field_contains(
        int $userid,
        string $shortname,
        string $keyword,
        bool $affiliationfallback = false
    ): bool {
        global $DB;

        $keyword = trim($keyword);
        if ($keyword === '') {
            return false;
        }

        $fieldid = self::get_profile_field_id($shortname, $affiliationfallback);
        if (!$fieldid) {
            return false;
        }

        $value = $DB->get_field('user_info_data', 'data', [
            'userid' => $userid,
            'fieldid' => $fieldid,
        ]);
        if ($value === false || $value === null || $value === '') {
            return false;
        }

        return mb_stripos((string)$value, $keyword) !== false;
    }

    /**
     * Detect the course id of the current request.
     *
     * @return int|null
     */
    protected static function detect_courseid(): ?int {
        global $DB, $PAGE, $COURSE;

        if (!empty($PAGE->cm->course)) {
            return (int)$PAGE->cm->course;
        }

        $script = self::current_script();
        $courseid = optional_param('courseid', 0, PARAM_INT);
        if ($courseid > SITEID) {
            return $courseid;
        }

        $id = optional_param('id', 0, PARAM_INT);
        if ($id > 0 && strpos($script, '/mod/') === 0) {
            $cmcourse = $DB->get_field('course_modules', 'course', ['id' => $id]);
            if ($cmcourse) {
                return (int)$cmcourse;
            }
        }
        if ($id > SITEID && (strpos($script, '/course/') === 0 || strpos($script, '/grade/') === 0
                || strpos($script, '/enrol/') === 0 || strpos($script, '/blocks/') === 0)) {
            return $id;
        }

        if (!empty($PAGE->course->id) && (int)$PAGE->course->id > SITEID) {
            return (int)$PAGE->course->id;
        }
        if (!empty($COURSE->id) && (int)$COURSE->id > SITEID) {
            return (int)$COURSE->id;
        }

        return null;
    }

    /**
     * Scripts that must remain reachable while blocked.
     *
     * @return bool
     */
    protected static function is_always_allowed_script(): bool {
        $script = self::current_script();
        $allowedprefixes = [
            '/login/',
            '/my/',
            '/user/',
            '/message/',
            '/calendar/',
            '/admin/',
            '/local/accesscontrol/',
            '/theme/',
        ];

        foreach ($allowedprefixes as $prefix) {
            if (strpos($script, $prefix) === 0) {
                return true;
            }
        }

        $allowedscripts = [
            '/index.php',
            '/login/index.php',
            '/login/logout.php',
            '/login/forgot_password.php',
        ];

        return in_array($script, $allowedscripts, true);
    }

    /**
     * Whether the current page is the learner dashboard.
     *
     * @return bool
     */
    protected static function is_dashboard_page(): bool {
        global $PAGE;

        $script = self::current_script();
        if ($script === '/my/index.php' || $script === '/my/' || strpos($script, '/my/') === 0) {
            return true;
        }

        if (!empty($PAGE->pagelayout) && $PAGE->pagelayout === 'mydashboard') {
            return true;
        }

        if (!empty($PAGE->pagetype) && strpos($PAGE->pagetype, 'my-') === 0) {
            return true;
        }

        return false;
    }

    /**
     * Current script path relative to wwwroot.
     *
     * @return string
     */
    protected static function current_script(): string {
        global $SCRIPT;

        if (!empty($SCRIPT)) {
            return $SCRIPT;
        }

        $script = $_SERVER['SCRIPT_NAME'] ?? '';
        return $script;
    }
}
