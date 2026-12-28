# local_accesscontrol

Moodle local plugin that blocks learners from regular courses until overdue mandatory courses are completed.

## Behaviour

- Teachers configure a course as mandatory from the course administration menu.
- A completion deadline and an optional blocking switch can be saved per course.
- After the deadline, enrolled learners who have not completed the course according to Moodle course completion are blocked from regular courses.
- Blocked learners can still open the dashboard and any mandatory course they are enrolled in.
- Attempts to open a regular course, including direct activity URLs, redirect to the dashboard.
- A red banner is shown on the dashboard while the block is active.
- The block lifts automatically when no overdue incomplete mandatory course remains.

## Exemptions

- Site administrators and configured teaching/management roles are not blocked.
- Per course, teachers can exempt users whose profile fields match the configured keywords for reserve duty and separate class.

## Requirements

- Moodle 4.5 or later
- Course completion enabled on each mandatory course before blocking can be turned on
