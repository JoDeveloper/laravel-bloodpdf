"""Select a single safe retry for a failed GitHub Actions run."""

import json
import os
import subprocess


WORKFLOWS = {".github/workflows/" + name + ".yml" for name in ("tests", "charts", "engine", "upstream")}
NO_RUNNER = "the job was not acquired by runner of type hosted even after multiple attempts"


def api(path, *, paginate=False):
    command = ["gh", "api", f"repos/{os.environ['GITHUB_REPOSITORY']}/{path}"]
    if paginate:
        command.extend(["--paginate", "--slurp"])
    return json.loads(subprocess.check_output(command, text=True))


def unavailable(job):
    if (job["conclusion"] not in ("failure", "cancelled", "timed_out")
            or job["runner_id"] or job["runner_name"] or job["steps"] != []):
        return False
    check_id = int(job["check_run_url"].rsplit("/", 1)[-1])
    pages = api(f"check-runs/{check_id}/annotations?per_page=100", paginate=True)
    return any(
        entry["annotation_level"] == "failure"
        and entry["message"].strip().rstrip(".").lower() == NO_RUNNER
        for page in pages for entry in page
    )


def retry_target(run_id):
    attempt = f"actions/runs/{run_id}/attempts/1"
    run = api(attempt)
    workflow = run["path"].partition("@")[0]
    if (workflow not in WORKFLOWS or run["status"] != "completed" or run["conclusion"] != "failure"
            or (run.get("head_repository") or {}).get("full_name") != os.environ["GITHUB_REPOSITORY"]):
        return ""

    pages = api(f"{attempt}/jobs?per_page=100", paginate=True)
    jobs = [job for page in pages for job in page["jobs"]]
    failed = [job for job in jobs if job["conclusion"] not in ("success", "skipped", "neutral")]
    blocked = [job for job in failed if unavailable(job)]

    # GitHub reruns dependents too. Drafts can succeed even when a review fails.
    if workflow == ".github/workflows/upstream.yml" and any(
        job["name"].startswith("draft-reviews") and job["conclusion"] == "success" for job in jobs
    ):
        blocked = [job for job in blocked if job["name"].startswith("draft-reviews")]

    if len(blocked) == 1:
        return f"jobs/{int(blocked[0]['id'])}/rerun"
    if blocked and len(blocked) == len(failed):
        return f"runs/{run_id}/rerun-failed-jobs"
    # A bulk retry would also restart unrelated failures.
    return ""


if __name__ == "__main__":
    run_id = int(os.environ["RUN_ID"])
    target = retry_target(run_id)
    message = f"Run {run_id}, first attempt. " + (f"Selected `{target}`." if target else "No safe retry.")
    print(message)
    with open(os.environ["GITHUB_STEP_SUMMARY"], "a") as summary:
        print(message, file=summary)
    with open(os.environ["GITHUB_OUTPUT"], "a") as output:
        print(f"target={target}", file=output)
