<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle. If not, see <https://www.gnu.org/licenses/>.

/**
 * Restore task for mod_aigradedassign.
 *
 * @package    mod_aigradedassign
 * @copyright  2026 Alvaro Gregori
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/mod/aigradedassign/backup/moodle2/restore_aigradedassign_stepslib.php');

/**
 * Provides all steps required to restore one AI Graded Assignment.
 */
class restore_aigradedassign_activity_task extends restore_activity_task {
    /**
     * No module-specific settings are required.
     */
    protected function define_my_settings(): void {
    }

    /**
     * Adds the structure step.
     */
    protected function define_my_steps(): void {
        $this->add_step(new restore_aigradedassign_activity_structure_step(
            'aigradedassign_structure',
            'aigradedassign.xml'
        ));
    }

    /**
     * No restore log rules are required.
     *
     * @return array
     */
    public static function define_decode_log_rules(): array {
        return [];
    }

    /**
     * Defines content-link decoding rules.
     *
     * @return restore_decode_rule[]
     */
    public static function define_decode_rules(): array {
        return [
            new restore_decode_rule('AIGRADEDASSIGNVIEWBYID', '/mod/aigradedassign/view.php?id=$1', 'course_module'),
            new restore_decode_rule('AIGRADEDASSIGNINDEX', '/mod/aigradedassign/index.php?id=$1', 'course'),
        ];
    }

    /**
     * Defines the activity content fields that must be processed by the link decoder.
     *
     * @return restore_decode_content[]
     */
    public static function define_decode_contents(): array {
        return [
            new restore_decode_content('aigradedassign', ['intro'], 'aigradedassign'),
        ];
    }

    /**
     * No restore log rules are required.
     *
     * @return restore_log_rule[]
     */
    public static function define_restore_log_rules(): array {
        return [];
    }
}
