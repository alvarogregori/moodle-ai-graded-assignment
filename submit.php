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
 * Handles student submissions for an AI Graded Assignment activity.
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
require_capability('mod/aigradedassign:submit', $context);

$url = new moodle_url('/mod/aigradedassign/submit.php', ['id' => $cm->id]);
$form = new \mod_aigradedassign\form\submission_form($url, ['cmid' => $cm->id]);
if ($form->is_cancelled()) {
    redirect(new moodle_url('/mod/aigradedassign/view.php', ['id' => $cm->id]));
}
if (!$data = $form->get_data()) {
    redirect(new moodle_url('/mod/aigradedassign/view.php', ['id' => $cm->id]));
}

// One evaluation at a time per student, so that parallel requests cannot exceed the attempt limit.
$viewurl = new moodle_url('/mod/aigradedassign/view.php', ['id' => $cm->id]);
$lockfactory = \core\lock\lock_config::get_lock_factory('mod_aigradedassign');
$lock = $lockfactory->get_lock("submit_{$activity->id}_{$USER->id}", 0);
if (!$lock) {
    redirect(
        $viewurl,
        get_string('submissioninprogress', 'aigradedassign'),
        null,
        \core\output\notification::NOTIFY_WARNING
    );
}

$now = time();
$submission = $DB->get_record('aigradedassign_submissions', [
    'aigradedassignid' => $activity->id,
    'userid' => $USER->id,
]);
if (!aigradedassign_has_attempts_left($activity, aigradedassign_count_attempts($submission ? (int) $submission->id : 0))) {
    $lock->release();
    redirect($viewurl, get_string('nomoreattempts', 'quiz'), null, \core\output\notification::NOTIFY_ERROR);
}
if ($submission) {
    $submission->submissiontext = trim($data->submissiontext);
    $submission->status = 'submitted';
    $submission->attemptnumber++;
    $submission->timemodified = $now;
    $submission->timeevaluated = null;
    $DB->update_record('aigradedassign_submissions', $submission);
} else {
    $submission = (object) [
        'aigradedassignid' => $activity->id,
        'userid' => $USER->id,
        'submissiontext' => trim($data->submissiontext),
        'status' => 'submitted',
        'attemptnumber' => 1,
        'timecreated' => $now,
        'timemodified' => $now,
    ];
    $submission->id = $DB->insert_record('aigradedassign_submissions', $submission);
}

aigradedassign_update_grades($activity, $USER->id);
$completion = new completion_info($course);
$completion->update_state($cm, COMPLETION_INCOMPLETE, $USER->id);

try {
    $service = new \mod_aigradedassign\local\evaluation_service();
    $service->evaluate($activity, $submission);
} catch (\Throwable $exception) {
    $lock->release();
    redirect(
        new moodle_url('/mod/aigradedassign/view.php', ['id' => $cm->id]),
        get_string('evaluationfailed', 'aigradedassign', $exception->getMessage()),
        null,
        \core\output\notification::NOTIFY_ERROR
    );
}
$lock->release();
$submission->status = !empty($activity->requirevalidation) ? 'pendingreview' : 'evaluated';
$submission->timeevaluated = time();
$submission->timemodified = $submission->timeevaluated;
$DB->update_record('aigradedassign_submissions', $submission);

if (empty($activity->requirevalidation)) {
    aigradedassign_update_grades($activity, $USER->id);
    $completion->update_state($cm, COMPLETION_COMPLETE, $USER->id);
}
redirect(
    new moodle_url('/mod/aigradedassign/view.php', ['id' => $cm->id]),
    get_string(
        !empty($activity->requirevalidation) ? 'submissionpendingreview' : 'submissionsaved',
        'aigradedassign'
    ),
    null,
    \core\output\notification::NOTIFY_SUCCESS
);
