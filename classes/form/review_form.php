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

namespace mod_aigradedassign\form;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');

/**
 * Tutor validation form for an AI evaluation.
 *
 * @package    mod_aigradedassign
 * @copyright  2026 Alvaro Gregori
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class review_form extends \moodleform {
    /**
     * Defines the editable grade and assessment fields.
     */
    public function definition(): void {
        $mform = $this->_form;
        $mform->addElement('float', 'score', get_string('gradeoutof', 'aigradedassign', $this->format_max_grade()));
        $mform->addRule('score', null, 'required', null, 'client');

        $mform->addElement('textarea', 'feedbacktext', get_string('assessment', 'aigradedassign'), [
            'rows' => 16,
            'cols' => 90,
        ]);
        $mform->setType('feedbacktext', PARAM_RAW);
        $mform->addRule('feedbacktext', null, 'required', null, 'client');

        $mform->addElement('hidden', 'id', $this->_customdata['cmid']);
        $mform->setType('id', PARAM_INT);
        $mform->addElement('hidden', 'evaluationid', $this->_customdata['evaluationid']);
        $mform->setType('evaluationid', PARAM_INT);
        $this->add_action_buttons(true, get_string('approveevaluation', 'aigradedassign'));
    }

    /**
     * Returns the activity's maximum grade for display.
     *
     * @return string
     */
    private function format_max_grade(): string {
        return format_float($this->_customdata['maxgrade'], 2, true, true);
    }

    /**
     * Validates the grade range and assessment.
     *
     * @param array $data Submitted data.
     * @param array $files Submitted files.
     * @return array
     */
    public function validation($data, $files): array {
        $errors = parent::validation($data, $files);
        if (!is_numeric($data['score'] ?? null)
                || (float) $data['score'] < 0
                || (float) $data['score'] > $this->_customdata['maxgrade']) {
            $errors['score'] = get_string('errorscorerange', 'aigradedassign', $this->format_max_grade());
        }
        if (trim((string) ($data['feedbacktext'] ?? '')) === '') {
            $errors['feedbacktext'] = get_string('required');
        }
        return $errors;
    }
}
