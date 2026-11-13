# Changelog

## 0.6.4-beta (2026-11-13)

- Document that remote providers require a site-level API key and link to the official key-management portals.
- State exactly which assignment and submission data is sent to remote providers.
- Explain the missing-key behaviour and clarify that the keyless local mock is only for workflow testing.
- Promote the plugin maturity level from alpha to beta.

## 0.6.3-alpha (2026-11-13)

- Add the complete standard Moodle boilerplate to every PHP source file.
- Ensure every source file includes `@package`, `@copyright`, and `@license` markers in a single docblock.
- Use the current HTTPS URLs in Moodle and GNU license references.

## 0.6.2-alpha (2026-10-17)

- Add the GPL v3 license file and complete missing PHP boilerplate headers.
- Make backup restores decode links in the activity introduction.
- Trigger the standard course module viewed event.
- Remove the empty default from the activity name field.
- Remove the unused reevaluate capability and language strings.

## 0.6.1-alpha (2026-09-16)

- Add the required course activity index page for Marketplace validation.
- Add Moodle Privacy API metadata, export, and deletion support.
- Add Moodle Backup and Restore API support for activities, submissions, and evaluations.
- Document external AI data transfers and gradebook storage.
- Add Marketplace-ready release notes and package metadata.

## 0.6.0-alpha (2026-09-01)

- Allow one to three private evaluated examples per activity.
- Require the first example and validate optional examples as complete pairs.
- Preserve existing examples during upgrade.

## 0.5.0-alpha (2026-07-28)

- Add optional tutor validation and editing of AI grades and assessments.
- Delay gradebook and completion updates until tutor approval when enabled.

## 0.4.2-alpha (2026-07-25)

- Add a site-wide default evaluation provider, initially Mistral.
- Make new activities inherit the site default provider.

## 0.4.1-alpha (2026-07-24)

- Add configurable Mistral, OpenAI, Anthropic, and OpenAI-compatible providers.
- Fix HTTP status handling for Moodle's cURL wrapper.

## 0.3.0-alpha (2026-07-23)

- Add gradebook integration with grades from 0 to 10.
- Add grading and assessment columns to the submissions report.

## 0.2.0-alpha (2026-07-23)

- Rebuild the activity module using the standard Moodle structure.
- Add plain-text submission, evaluation, and completion workflows.
