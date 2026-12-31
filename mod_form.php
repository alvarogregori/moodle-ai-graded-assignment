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
 * Activity settings form.
 *
 * @package    mod_aigradedassign
 * @copyright  2026 Alvaro Gregori
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/course/moodleform_mod.php');
require_once($CFG->dirroot . '/mod/aigradedassign/lib.php');

/**
 * Defines the activity settings form.
 */
class mod_aigradedassign_mod_form extends moodleform_mod {
    /**
     * Defines form elements.
     */
    public function definition(): void {
        $mform = $this->_form;

        $mform->addElement('header', 'general', get_string('general', 'form'));
        $mform->addElement('text', 'name', get_string('aigradedassignname', 'aigradedassign'), ['size' => 64]);
        $mform->setType('name', PARAM_TEXT);
        $mform->addRule('name', null, 'required', null, 'client');
        $mform->addRule('name', get_string('maximumchars', '', 255), 'maxlength', 255, 'client');

        $this->standard_intro_elements(get_string('instructions', 'aigradedassign'));

        $mform->addElement('header', 'evaluationheader', get_string('evaluationcontext', 'aigradedassign'));
        $mform->addElement('textarea', 'rubrictext', get_string('rubric', 'aigradedassign'), [
            'rows' => 10,
            'cols' => 80,
        ]);
        $mform->setType('rubrictext', PARAM_RAW);
        $mform->addRule('rubrictext', null, 'required', null, 'client');
        $mform->addHelpButton('rubrictext', 'rubric', 'aigradedassign');

        for ($number = 1; $number <= 3; $number++) {
            $suffix = $number === 1 ? '' : (string) $number;
            $mform->addElement('header', 'exampleheader' . $number,
                get_string('examplenumber', 'aigradedassign', $number));
            $mform->setExpanded('exampleheader' . $number, $number === 1);

            $mform->addElement('textarea', 'exampletext' . $suffix,
                get_string('exampletext', 'aigradedassign'), [
                    'rows' => 8,
                    'cols' => 80,
                ]);
            $mform->setType('exampletext' . $suffix, PARAM_RAW);

            $mform->addElement('textarea', 'examplefeedback' . $suffix,
                get_string('examplefeedback', 'aigradedassign'), [
                    'rows' => 8,
                    'cols' => 80,
                ]);
            $mform->setType('examplefeedback' . $suffix, PARAM_RAW);
            if ($number === 1) {
                $mform->addRule('exampletext', null, 'required', null, 'client');
                $mform->addRule('examplefeedback', null, 'required', null, 'client');
            }
        }

        $mform->addElement('select', 'provider', get_string('provider', 'aigradedassign'), [
            'default' => get_string('provider:default', 'aigradedassign'),
            'mock' => get_string('provider:mock', 'aigradedassign'),
            'mistral' => get_string('provider:mistral', 'aigradedassign'),
            'openai' => get_string('provider:openai', 'aigradedassign'),
            'anthropic' => get_string('provider:anthropic', 'aigradedassign'),
            'compatible' => get_string('provider:compatible', 'aigradedassign'),
        ]);
        $mform->setDefault('provider', 'default');
        $mform->addHelpButton('provider', 'provider', 'aigradedassign');

        $mform->addElement(
            'advcheckbox',
            'requirevalidation',
            get_string('tutorvalidation', 'aigradedassign'),
            get_string('tutorvalidation_desc', 'aigradedassign')
        );
        $mform->setDefault('requirevalidation', 0);

        // Grade and attempts, laid out like the quiz activity settings.
        $this->standard_grading_coursemodule_elements();
        $mform->removeElement('grade');
        $mform->insertElementBefore(
            $mform->createElement('float', 'grade', get_string('totalgrade', 'aigradedassign')),
            'gradepass'
        );
        $mform->setDefault('grade', 10);
        $mform->addHelpButton('grade', 'totalgrade', 'aigradedassign');
        $mform->addRule('grade', null, 'required', null, 'client');

        $attemptoptions = [0 => get_string('unlimited')];
        for ($attempt = 1; $attempt <= AIGRADEDASSIGN_MAX_ATTEMPT_OPTION; $attempt++) {
            $attemptoptions[$attempt] = $attempt;
        }
        $mform->addElement('select', 'maxattempts', get_string('attemptsallowed', 'quiz'), $attemptoptions);
        $mform->setDefault('maxattempts', 2);
        $mform->addHelpButton('maxattempts', 'maxattempts', 'aigradedassign');

        $this->standard_coursemodule_elements();
        $this->add_action_buttons();
    }

    /**
     * Shows a stored total grade such as 25.00000 as 25.
     *
     * @param array $defaultvalues Form defaults.
     */
    public function data_preprocessing(&$defaultvalues): void {
        parent::data_preprocessing($defaultvalues);
        if (isset($defaultvalues['grade'])) {
            $defaultvalues['grade'] = (float) $defaultvalues['grade'];
        }
    }

    /**
     * Adds the custom automatic-completion rule.
     *
     * @return array Form element names.
     */
    public function add_completion_rules(): array {
        $name = $this->get_suffixed_name('completionevaluated');
        $this->_form->addElement('checkbox', $name, '', get_string('completionevaluated', 'aigradedassign'));
        $this->_form->setDefault($name, 1);
        return [$name];
    }

    /**
     * Reports whether the custom completion rule is enabled.
     *
     * @param array $data Submitted form data.
     * @return bool
     */
    public function completion_rule_enabled($data): bool {
        return !empty($data[$this->get_suffixed_name('completionevaluated')]);
    }

    /**
     * Applies Moodle's completion-form suffix to a custom field name.
     *
     * Moodle 4.3 and later use a suffix to prevent duplicate completion field
     * ids when multiple forms are present on the same page.
     *
     * @param string $fieldname Base field name.
     * @return string Suffixed field name.
     */
    protected function get_suffixed_name(string $fieldname): string {
        return $fieldname . $this->get_suffix();
    }

    /**
     * Validates private plain-text context.
     *
     * @param array $data Submitted data.
     * @param array $files Submitted files.
     * @return array Validation errors.
     */
    public function validation($data, $files): array {
        $errors = parent::validation($data, $files);
        foreach (['rubrictext', 'exampletext', 'examplefeedback'] as $field) {
            if (trim((string) ($data[$field] ?? '')) === '') {
                $errors[$field] = get_string('required');
            }
        }
        $grade = $data['grade'] ?? null;
        if (!is_numeric($grade) || $grade <= 0 || $grade > AIGRADEDASSIGN_MAX_GRADE) {
            $errors['grade'] = get_string('errortotalgrade', 'aigradedassign', AIGRADEDASSIGN_MAX_GRADE);
        }
        foreach ([2, 3] as $number) {
            $textfield = 'exampletext' . $number;
            $feedbackfield = 'examplefeedback' . $number;
            $hastext = trim((string) ($data[$textfield] ?? '')) !== '';
            $hasfeedback = trim((string) ($data[$feedbackfield] ?? '')) !== '';
            if ($hastext !== $hasfeedback) {
                $missingfield = $hastext ? $feedbackfield : $textfield;
                $errors[$missingfield] = get_string('errorexamplepair', 'aigradedassign');
            }
        }
        return $errors;
    }
}
