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
 * English language strings for the AI Graded Assignment activity.
 *
 * @package    mod_aigradedassign
 * @copyright  2026 Alvaro Gregori
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['pluginname'] = 'AI Graded Assignment';
$string['modulename'] = 'AI Graded Assignment';
$string['modulename_help'] = 'A plain-text assignment that stores automated feedback and its numeric result in the course gradebook.';
$string['modulenameplural'] = 'AI Graded Assignments';
$string['noactivities'] = 'There are no AI Graded Assignment activities in this course.';
$string['pluginadministration'] = 'AI Graded Assignment administration';
$string['aigradedassignname'] = 'Activity name';
$string['aigradedassign:addinstance'] = 'Add a new AI Graded Assignment';
$string['aigradedassign:view'] = 'View AI Graded Assignment';
$string['aigradedassign:submit'] = 'Submit work';
$string['aigradedassign:viewownfeedback'] = 'View own feedback';
$string['aigradedassign:viewallsubmissions'] = 'View all submissions';
$string['aigradedassign:grade'] = 'Validate and edit AI evaluations';
$string['instructions'] = 'Assignment instructions';
$string['evaluationcontext'] = 'Private evaluation context';
$string['rubric'] = 'Rubric';
$string['rubric_help'] = 'Plain text used only as internal evaluation context. Students cannot see it.';
$string['exampletext'] = 'Example submission';
$string['examplefeedback'] = 'Example evaluation';
$string['examplenumber'] = 'Evaluated example {$a}';
$string['errorexamplepair'] = 'Complete both the example submission and its evaluation, or leave both fields empty.';
$string['provider'] = 'Evaluation provider';
$string['provider_help'] = 'Use the site default provider or override it for this activity. API keys and models are configured by a site administrator. The private rubric, evaluated example, and student submission are sent to a remote provider unless Local mock is selected.';
$string['provider:default'] = 'Site default provider';
$string['provider:mock'] = 'Local mock (no external request)';
$string['provider:mistral'] = 'Mistral';
$string['provider:openai'] = 'OpenAI';
$string['provider:anthropic'] = 'Anthropic';
$string['provider:compatible'] = 'Other OpenAI-compatible provider';
$string['providerconfig'] = 'Evaluation providers';
$string['providerconfig_desc'] = 'API credentials are stored in site configuration and are never shown to teachers or students. Configure only the providers your site permits.';
$string['defaultprovider'] = 'Default evaluation provider';
$string['defaultprovider_desc'] = 'Provider automatically used by new activities and activities set to Site default. Mistral is the initial default.';
$string['providersettings_desc'] = 'Leave the API key empty to keep this provider unavailable.';
$string['apikey'] = 'API key';
$string['apikey_desc'] = 'Stored as a protected password setting in the Moodle site configuration.';
$string['model'] = 'Model';
$string['model_desc'] = 'Exact model identifier accepted by the provider.';
$string['baseurl'] = 'API base URL';
$string['baseurl_desc'] = 'Base URL without the final endpoint path. Change it only for a trusted service.';
$string['generationsettings'] = 'Generation settings';
$string['maxtokens'] = 'Maximum output tokens';
$string['maxtokens_desc'] = 'Maximum tokens allowed for the structured assessment response (1-8000).';
$string['temperature'] = 'Temperature';
$string['temperature_desc'] = 'Sampling temperature. For consistent grading, a low value such as 0.2 is recommended.';
$string['submitwork'] = 'Submit and evaluate';
$string['submissiontext'] = 'Your response';
$string['yoursubmission'] = 'Your submission';
$string['submissionstatus'] = 'Status';
$string['submissionsaved'] = 'Your work was submitted and evaluated.';
$string['status:submitted'] = 'Submitted';
$string['status:evaluated'] = 'Evaluated';
$string['status:pendingreview'] = 'Pending tutor validation';
$string['evaluation'] = 'Evaluation';
$string['grading'] = 'Grading';
$string['assessment'] = 'Assessment';
$string['scoreoutof'] = 'Score: {$a->score}/{$a->maximum}';
$string['strengths'] = 'Strengths';
$string['improvements'] = 'Areas for improvement';
$string['mockfeedback'] = 'Mock evaluation

Your response contains {$a->words} words and {$a->characters} characters.

This confirms the complete submission and evaluation workflow. No content was sent to an external AI provider.';
$string['completionevaluated'] = 'Student must submit work and receive an evaluation';
$string['completionevaluated_desc'] = 'Submit work and receive an evaluation';
$string['teacherprivatecontext'] = 'The rubric and evaluated example are private. Use the activity settings to review or edit them.';
$string['viewreport'] = 'View submissions';
$string['report'] = 'Submissions report';
$string['student'] = 'Student';
$string['submittedat'] = 'Last submitted';
$string['evaluatedat'] = 'Evaluated';
$string['errormaxchars'] = 'The response must contain no more than {$a} characters.';
$string['missingapikey'] = 'The API key for {$a} has not been configured.';
$string['incompleteproviderconfig'] = 'The configuration for {$a} is incomplete.';
$string['unknownprovider'] = 'Unknown evaluation provider: {$a}';
$string['providerrequestfailed'] = 'The evaluation provider request failed: {$a}';
$string['invalidairesponse'] = 'The evaluation provider returned an invalid structured response.';
$string['emptyairesponse'] = 'The evaluation provider returned an empty response.';
$string['evaluationfailed'] = 'Your work was saved, but it could not be evaluated: {$a}';
$string['tutorvalidation'] = 'Require tutor validation';
$string['tutorvalidation_desc'] = 'Keep the AI grade and assessment as a private proposal until a tutor validates or edits them.';
$string['submissionpendingreview'] = 'Your work was evaluated by AI and is awaiting tutor validation.';
$string['awaitingtutorvalidation'] = 'The AI evaluation is awaiting tutor validation. Your grade and assessment will appear after approval.';
$string['tutorreview'] = 'Tutor validation';
$string['reviewandvalidate'] = 'Review and validate';
$string['editvalidation'] = 'Edit validated result';
$string['reviewevaluation'] = 'Review AI evaluation';
$string['reviewevaluationfor'] = 'Review evaluation for {$a}';
$string['approveevaluation'] = 'Validate grade and assessment';
$string['evaluationapproved'] = 'The grade and assessment were validated and published.';
$string['errorscorerange'] = 'The grade must be a number from 0 to {$a}.';
$string['cannotreviewoldattempt'] = 'Only the student’s current submission attempt can be reviewed.';
$string['privacy:metadata:aigradedassign_submissions'] = 'Stores student assignment responses.';
$string['privacy:metadata:aigradedassign_submissions:userid'] = 'The user who submitted the response.';
$string['privacy:metadata:aigradedassign_submissions:submissiontext'] = 'The plain-text response.';
$string['privacy:metadata:aigradedassign_evaluations'] = 'Stores generated feedback.';
$string['privacy:metadata:aigradedassign_evaluations:feedbacktext'] = 'The generated plain-text feedback.';
$string['privacy:metadata:submissions:aigradedassignid'] = 'The activity that received the submission.';
$string['privacy:metadata:submissions:userid'] = 'The user who made the submission.';
$string['privacy:metadata:submissions:submissiontext'] = 'The submitted plain-text response.';
$string['privacy:metadata:submissions:status'] = 'The current submission and evaluation status.';
$string['privacy:metadata:submissions:attemptnumber'] = 'The current attempt number.';
$string['privacy:metadata:submissions:timecreated'] = 'The time the submission was first created.';
$string['privacy:metadata:submissions:timemodified'] = 'The time the submission was last modified.';
$string['privacy:metadata:submissions:timeevaluated'] = 'The time the current attempt was evaluated.';
$string['privacy:metadata:evaluations:submissionid'] = 'The submission associated with the evaluation.';
$string['privacy:metadata:evaluations:attemptnumber'] = 'The submission attempt that was evaluated.';
$string['privacy:metadata:evaluations:provider'] = 'The AI provider used for the evaluation.';
$string['privacy:metadata:evaluations:model'] = 'The AI model used for the evaluation.';
$string['privacy:metadata:evaluations:score'] = 'The numeric score returned or approved for the submission.';
$string['privacy:metadata:evaluations:reviewstatus'] = 'Whether the AI evaluation is awaiting or has received tutor approval.';
$string['privacy:metadata:evaluations:reviewedby'] = 'The tutor who reviewed the evaluation.';
$string['privacy:metadata:evaluations:timereviewed'] = 'The time the tutor reviewed the evaluation.';
$string['privacy:metadata:evaluations:timecreated'] = 'The time the AI evaluation was created.';
$string['privacy:metadata:core_grades'] = 'The plugin stores approved numeric results in the Moodle gradebook.';
$string['privacy:metadata:external'] = 'When a remote provider is selected, evaluation context is sent to the configured AI provider.';
$string['privacy:metadata:external:submissiontext'] = 'The student submission to be evaluated.';
$string['privacy:metadata:external:instructions'] = 'The assignment instructions.';
$string['privacy:metadata:external:rubric'] = 'The private grading rubric.';
$string['privacy:metadata:external:examples'] = 'The private evaluated examples configured by the teacher.';
$string['totalgrade'] = 'Total grade';
$string['totalgrade_help'] = 'The number of points this activity is worth in the gradebook. The AI always scores work out of 10, and the result is converted to this total. For example, 7.25 out of 10 becomes 18.13 out of 25. Your rubric and examples should stay out of 10.';
$string['maxattempts'] = 'Attempts allowed';
$string['maxattempts_help'] = 'How many times each student can submit work to be graded. An attempt is counted only when the work has been evaluated, so a failed AI request does not use one up. The latest attempt replaces the earlier grade.';
$string['errortotalgrade'] = 'The total grade must be a number greater than 0 and no more than {$a}.';
$string['attemptsused'] = 'Attempts used: {$a->used} of {$a->allowed}';
$string['submissioninprogress'] = 'Your previous submission is still being evaluated. Please wait a moment and try again.';
$string['gradeoutof'] = 'Grade (out of {$a})';
$string['submission'] = 'Submission';
$string['submissionnumber'] = 'Submission {$a}';
$string['evaluationnumber'] = 'Evaluation {$a}';
$string['submissiontextmissing'] = 'The text of this submission was not saved.';
$string['notevaluated'] = 'This submission has not been evaluated.';
$string['evaluationsuperseded'] = 'This evaluation was not released because a newer submission replaced it.';
$string['privacy:metadata:evaluations:submissiontext'] = 'The submitted text that was evaluated in this attempt.';
