# How we review BloodPDF updates

Composer installs a pinned copy of the engine. A new BloodPDF release never changes your installation. We prioritize security fixes and rendering regressions, group smaller improvements, and skip changes that only affect tools we don't ship, such as the upstream CLI or WebAssembly build.

## Daily check

[Review BloodPDF releases](https://github.com/JoDeveloper/laravel-bloodpdf/actions/workflows/upstream.yml) checks for the newest stable release every day at 08:23 UTC. It skips versions already embedded or reviewed, including versions with an open or closed review pull request.

The workflow checks whether the upstream core changes apply alongside our local edits. If they conflict, the report flags the affected files and links to the logs. If they apply, a read-only Linux job runs the core tests, builds the worker, tests PDF and chart output, and runs Laravel's Native checks. It compares the median time to render a 180-row invoice with each worker on the same runner.

A separate job uses the results to open a draft pull request containing just a Markdown report. It never runs the candidate code, approves a pull request, merges changes or publishes a release. Maintainers review the results, adapt the changes, and rebuild and test every supported platform before releasing an update.

## Replay an update

In **Actions → Review BloodPDF releases → Run workflow**, set the Laravel BloodPDF tag to `v1.8.0` and the upstream tag to `v1.5.2` to replay the upgrade from BloodPDF 1.5.1. The package tag supplies the original engine, binaries and tests. Leave both inputs blank to compare the current checkout with the latest stable release.

Manual runs never open pull requests. When a newer version is found, the run summary and the `bloodpdf-upstream-review` artifact include the report.
