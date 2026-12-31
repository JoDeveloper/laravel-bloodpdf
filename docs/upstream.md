# Updating the bundled BloodPDF engine

Composer installs the native workers shipped with your version of Laravel BloodPDF. Upstream releases never change a running app. The update process runs in GitHub Actions and keeps the application runtime limited to PHP and native Blood.

## Automatic upgrades

[Review BloodPDF releases](https://github.com/JoDeveloper/laravel-bloodpdf/actions/workflows/upstream.yml) checks on every push to `main` and at 17 and 47 minutes past each hour, UTC. GitHub can delay or skip [scheduled runs](https://docs.github.com/en/actions/reference/workflows-and-actions/events-that-trigger-workflows#schedule). Each run checks every stable `vX.Y.Z` release newer than the embedded core. It skips prereleases, drafts and tags with a recorded review or an open or closed update PR.

Each release gets an independent comparison with the current package.

1. The workflow fetches the embedded and incoming upstream tags. It verifies the base commit against [the pinned engine revision](../engine/README.md), then performs a three-way merge of the Blood core. Only core sources, version pins and documentation links can enter the source patch. The PHP integration, chart renderer, worker protocol and test fixtures stay local.
2. The [worker builds](https://github.com/JoDeveloper/laravel-bloodpdf/blob/main/.github/workflows/build-workers.yml) use the pinned Blood compiler and verify its archive checksum. They run the Blood test suite on Linux x64, rebuild Linux x64 and arm64, macOS x64 and arm64, and Windows x64, and smoke-test every worker.
3. A separate job requires all five new workers and generates `resources/SHA256SUMS`. The [package tests](https://github.com/JoDeveloper/laravel-bloodpdf/blob/main/.github/workflows/package-tests.yml) verify the patch and bundle digests and run the full suite on Laravel 12 and 13. Linux runs the PDF text and pixel comparisons and fails on skipped tests. The benchmark measures a 180-row invoice against the existing worker on the same Linux x64 host.
4. A separate writer verifies that `main` still points to the tested commit. It verifies both digests again and opens a PR on `automation/bloodpdf-<tag>` with the merged sources, workers, checksums and review report. Only this job has write access. It never runs candidate code.

The repository needs GitHub Actions enabled and [permission for Actions to create pull requests](https://docs.github.com/en/repositories/managing-your-repositorys-settings-and-features/enabling-features-for-your-repository/managing-github-actions-settings-for-a-repository#preventing-github-actions-from-creating-or-approving-pull-requests). Maintainers review and merge the PR and decide when to publish a package release.

## When checks stop an upgrade

Conflicting edits, removed native tests, changed core capabilities, a different compiler requirement or license changes require review. The workflow also stops for a failed build, smoke test, checksum or package test. For a blocked merge or failed candidate check, the workflow fails visibly and opens a **report-only draft** without changing the shipped source or binaries. Infrastructure errors that prevent a report leave the tag eligible for the next check.

Before merging an engine upgrade, [rebuild and test the PHP renderer](https://github.com/JoDeveloper/laravel-bloodpdf/blob/main/.github/php-engine/README.md). The worker build only refreshes the platform executables.

Review the upstream release notes for new CLI options and APIs that may need a Laravel wrapper. Automated tests cover known behavior and cannot guarantee every application renders identically. If multiple releases arrive together, prefer the newest passing update that includes the required fixes. Recheck any PR that falls behind `main`.

For a conflict, resolve the listed files on a `build/engine-*` branch based on current `main`. Keep the local behavior, update the version pins and commit the merged source. The [engine workflow](https://github.com/JoDeveloper/laravel-bloodpdf/blob/main/.github/workflows/engine.yml) rebuilds all workers on that branch. Run the package tests on the resulting commit before merging. A report or closed PR prevents duplicate proposals for that tag. An explicit manual run can still retest it.

## Replay an update

Go to **Actions → Review BloodPDF releases → Run workflow**. Manual runs generate reports without opening pull requests. Leave the package tag blank to run the full upgrade checks. A historical package tag selects the older Linux x64 patch replay.

- Leave both fields blank to check the current package for all unreviewed releases.
- Enter Laravel BloodPDF tag `v1.8.0` and BloodPDF tag `v1.5.2` to replay a clean upgrade.
- Enter Laravel BloodPDF tag `v1.8.1` and leave the BloodPDF tag blank to check newer unreviewed releases against the old engine. Versions `v1.5.3` and `v1.5.4` both conflict with that checkout. We resolved those conflicts in Laravel BloodPDF `v1.8.2`.
- Enter Laravel BloodPDF tag `v1.8.2` and BloodPDF tag `v1.6.0` to reproduce [the three conflicts reported automatically](https://github.com/JoDeveloper/laravel-bloodpdf/pull/1). We resolved them in Laravel BloodPDF `v1.9.0`.

An explicit BloodPDF tag checks that release even if it already has a review. Open the run summary or download the `upstream-review-<tag>` artifact for details.
