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
 * Displays an AI Graded Assignment activity.
 *
 * @package    mod_aigradedassign
 * @copyright  2026 Alvaro Gregori
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');

$id = required_param('id', PARAM_INT);
$cm = get_coursemodule_from_id('aigradedassign', $id, 0, false, MUST_EXIST);
$course = $DB->get_record('course', ['id' => $cm->course], '*', MUST_EXIST);
$activity = $DB->get_record('aigradedassign', ['id' => $cm->instance], '*', MUST_EXIST);
$context = context_module::instance($cm->id);

require_login($course, true, $cm);
require_capability('mod/aigradedassign:view', $context);

$event = \mod_aigradedassign\event\course_module_viewed::create([
    'objectid' => $activity->id,
    'context' => $context,
]);
$event->add_record_snapshot('course', $course);
$event->add_record_snapshot('course_modules', $cm);
$event->add_record_snapshot('aigradedassign', $activity);
$event->trigger();

$PAGE->set_url('/mod/aigradedassign/view.php', ['id' => $cm->id]);
$PAGE->set_title(format_string($activity->name));
$PAGE->set_heading(format_string($course->fullname));
$PAGE->set_cm($cm, $course, $activity);

echo $OUTPUT->header();

$submission = $DB->get_record('aigradedassign_submissions', [
    'aigradedassignid' => $activity->id,
    'userid' => $USER->id,
]);
if ($submission) {
    $canviewfeedback = has_capability('mod/aigradedassign:viewownfeedback', $context);
    $attempts = aigradedassign_get_attempts($submission);
    $multiple = count($attempts) > 1;
    foreach ($attempts as $index => $attempt) {
        $number = $index + 1;
        echo html_writer::empty_tag('hr');
        echo $OUTPUT->heading($multiple
            ? get_string('submissionnumber', 'aigradedassign', $number)
            : get_string('submission', 'aigradedassign'), 3);
        if ($attempt->submissiontext === null) {
            echo $OUTPUT->notification(get_string('submissiontextmissing', 'aigradedassign'), 'info', false);
        } else {
            echo html_writer::tag('div', s($attempt->submissiontext), ['class' => 'alert alert-light text-pre-wrap']);
        }

        $evaluation = $attempt->evaluation;
        if (!$canviewfeedback) {
            continue;
        }
        echo $OUTPUT->heading($multiple
            ? get_string('evaluationnumber', 'aigradedassign', $number)
            : get_string('evaluation', 'aigradedassign'), 3);
        if (!$evaluation) {
            echo $OUTPUT->notification(get_string('notevaluated', 'aigradedassign'), 'warning', false);
        } else if ($evaluation->reviewstatus === 'approved') {
            if ($evaluation->score !== null) {
                echo html_writer::tag('p', aigradedassign_format_score($evaluation->score, $activity), ['class' => 'fw-bold']);
            }
            echo html_writer::tag('div', s($evaluation->feedbacktext), ['class' => 'alert alert-success text-pre-wrap']);
        } else {
            // Tutors can only release the current attempt.
            $message = $attempt->iscurrent ? 'awaitingtutorvalidation' : 'evaluationsuperseded';
            echo $OUTPUT->notification(get_string($message, 'aigradedassign'), 'info', false);
        }
    }
}

if (has_capability('mod/aigradedassign:viewallsubmissions', $context)) {
    echo $OUTPUT->notification(get_string('teacherprivatecontext', 'aigradedassign'), 'info');
    $reporturl = new moodle_url('/mod/aigradedassign/report.php', ['id' => $cm->id]);
    echo $OUTPUT->single_button($reporturl, get_string('viewreport', 'aigradedassign'));
} else if (has_capability('mod/aigradedassign:submit', $context)) {
    $used = aigradedassign_count_attempts($submission ? (int) $submission->id : 0);
    if (!empty($activity->maxattempts)) {
        echo html_writer::tag('p', get_string('attemptsused', 'aigradedassign', [
            'used' => $used,
            'allowed' => $activity->maxattempts,
        ]));
    }
    if (aigradedassign_has_attempts_left($activity, $used)) {
        $form = new \mod_aigradedassign\form\submission_form(
            new moodle_url('/mod/aigradedassign/submit.php', ['id' => $cm->id]),
            ['cmid' => $cm->id]
        );
        if ($submission) {
            $form->set_data(['submissiontext' => $submission->submissiontext, 'id' => $cm->id]);
        }
        $form->display();
    } else {
        echo $OUTPUT->notification(get_string('nomoreattempts', 'quiz'), 'info');
    }
}
echo $OUTPUT->footer();
