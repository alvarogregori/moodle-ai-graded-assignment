# AI Graded Assignment for Moodle 4.5+

`mod_aigradedassign` is a Moodle activity module for plain-text assignments with
automated feedback.

## Version 0.6.4 scope

- Standard Moodle activity creation and editing.
- Student-visible instructions.
- Private plain-text rubric and one to three evaluated examples. The first
  example is required; examples two and three are optional complete pairs.
- One current plain-text submission per student, with attempt history recorded
  in evaluation rows.
- Evaluation through Mistral, OpenAI, Anthropic, a generic OpenAI-compatible
  endpoint, or a deterministic local mock.
- Site-level protected API key, model, and base URL settings for each remote
  provider.
- Gradebook integration using a numeric grade from 0 to 10.
- Optional tutor validation workflow. AI grades and assessments can remain
  private until a tutor validates or edits both values.
- Automatic activity completion only after feedback is stored.
- Moodle Privacy API support for metadata, export, and deletion requests.
- Moodle backup and restore support, including optional user data.
- No file uploads.
- Provider-neutral PHP interface and structured JSON grading response.

## AI provider requirements and data transfer

Remote grading requires a site administrator to configure an API key for the
selected provider. Keys can be obtained from the official provider portals:

- [Mistral API keys](https://docs.mistral.ai/admin/identity-access/api-keys)
- [OpenAI API keys](https://platform.openai.com/api-keys)
- [Anthropic API keys](https://console.anthropic.com/settings/keys)
- For an OpenAI-compatible service, obtain a key from that service's operator
  and configure its trusted base URL in Moodle.

For every remote evaluation, the plugin sends the assignment instructions,
private grading rubric, private evaluated examples, and the student's
plain-text submission to the selected provider. The site administrator is
responsible for reviewing that provider's privacy, data-processing, retention,
and charging terms before enabling it.

If the selected remote provider has no API key, grading stops with a
configuration error. The student's submission remains saved in Moodle, but it
is not marked as evaluated; activity completion is not awarded and no new
grade is written to the gradebook. The deterministic Local mock requires no API
key and sends no data outside Moodle, but it is intended only for testing the
workflow and does not perform genuine AI assessment.

## Installation

Copy this repository to `mod/aigradedassign`, then run:

```text
php admin/cli/upgrade.php --non-interactive
php admin/cli/purge_caches.php
```

Moodle 4.5 (build `2024100700`) or newer is required.

After installation, configure the default provider and its credentials under
**Site administration > Plugins > Activity modules > AI Graded Assignment**.
Teachers can override the site default for an individual activity.

## Privacy

With a remote provider, the student submission, activity instructions, private
rubric, and private evaluated examples leave Moodle for evaluation. The site
administrator is responsible for selecting an appropriate provider and for the
corresponding data-processing terms. Moodle's privacy tools can report, export,
and delete personal data stored by this plugin. Approved grades are managed by
Moodle's gradebook privacy implementation.

## Safety notes

The course-cache callback performs only one small database read and never calls
an AI provider. Private rubric and example fields are not included in course
module cache content and are not rendered on student pages.

Remote evaluation is the default behaviour. Mistral is the initial site-wide
default provider, and new activities inherit the site default unless a teacher
selects a different provider. The local mock remains available as an explicit
no-network option. When a remote provider is used, the assignment instructions,
private rubric, private evaluated examples, and student submission are sent to
that provider for grading.

API keys are stored only in Moodle's site-level plugin configuration and are not
included in activity records, course caches, prompts, reports, or student pages.
Only site administrators can configure credentials and provider base URLs.
Custom base URLs should point only to services trusted by the site operator.

Remote requests run outside database transactions. If a provider is unavailable,
misconfigured, or returns an invalid response, the submission remains saved but
is not marked as evaluated, activity completion is not awarded, and no new
gradebook grade is written. Successful responses are validated as structured
JSON and constrained to a score from 0 to 10. When tutor validation is enabled,
the AI result remains private and does not affect completion or the gradebook
until a tutor approves or edits both the grade and plain-text assessment.

The upgrade from the original prototype preserves activity and submission rows,
migrates the first evaluated example into the activity record, and renames the
prototype submission/evaluation fields. Upgrades do not send existing
submissions to an AI provider. Back up the plugin directory and database before
any upgrade.
