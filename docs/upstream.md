# How we review BloodPDF updates

Composer installs the engine bundled with your Laravel BloodPDF version. A new upstream release leaves your installation unchanged. We prioritize security fixes and rendering regressions. We can group smaller updates and skip changes to tools we don't ship, such as the upstream CLI.

## Automatic checks

[Review BloodPDF releases](https://github.com/JoDeveloper/laravel-bloodpdf/actions/workflows/upstream.yml) checks on every push to `main` and at 17 and 47 minutes past each hour, UTC. GitHub can delay or skip [scheduled runs](https://docs.github.com/en/actions/reference/workflows-and-actions/events-that-trigger-workflows#schedule). The push trigger catches up even when the schedule is delayed. Automatic reviews run one at a time to prevent duplicate drafts. Each run looks for **every stable release** newer than the embedded engine. A recorded report or an open or closed review pull request marks that tag as reviewed.

Each release gets its own check and report. If two releases arrive between checks, both are compared with the embedded engine.

- **Clean patch.** A read-only job tests the core, builds the Linux x64 worker, renders a PDF with a vector chart and runs the Laravel Native tests. It compares the median time to render a 180-row invoice with each worker on the same runner.
- **Conflict.** The check lists the conflicting files, uploads the report and fails. Other releases continue. Build and timing checks wait until the conflict is resolved and the checks are run again.
- **No core changes.** The report explains why the build and timing checks were skipped.

A separate job opens a draft pull request for each report, including conflicts. That job uses the package's own report template and never runs candidate code. Maintainers decide which fixes to include, resolve conflicts and test the builds on every supported platform. The workflow never approves or merges pull requests and never publishes a release.

## Replay an update

Go to **Actions → Review BloodPDF releases → Run workflow**. Manual runs generate reports without opening pull requests.

- Leave both fields blank to check the current package for all unreviewed releases.
- Enter Laravel BloodPDF tag `v1.8.0` and BloodPDF tag `v1.5.2` to replay a clean upgrade.
- Enter Laravel BloodPDF tag `v1.8.1` and leave the BloodPDF tag blank to check newer unreviewed releases against the old engine. Versions `v1.5.3` and `v1.5.4` both conflict with that checkout. We resolved those conflicts in Laravel BloodPDF `v1.8.2`.
- Enter Laravel BloodPDF tag `v1.8.2` and BloodPDF tag `v1.6.0` to reproduce [the three conflicts reported automatically](https://github.com/JoDeveloper/laravel-bloodpdf/pull/1). We resolved them in Laravel BloodPDF `v1.9.0`.

An explicit BloodPDF tag checks that release even if it already has a review. Open the run summary or download the `upstream-review-<tag>` artifact for details.
