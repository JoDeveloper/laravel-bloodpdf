import os
from pathlib import Path
import subprocess
import tempfile
import unittest
from unittest.mock import patch

import retry_runners as retry


def job(number, name="Build macos-arm64", conclusion="cancelled", **fields):
    return dict(id=number, name=name, conclusion=conclusion, runner_id=0, runner_name="", steps=[],
                check_run_url=f"https://api.github.com/repos/JoDeveloper/laravel-bloodpdf/check-runs/{number}") | fields


class RunnerRetryTest(unittest.TestCase):
    def setUp(self):
        repo = "JoDeveloper/laravel-bloodpdf"
        self.enterContext(patch.dict(os.environ, GITHUB_REPOSITORY=repo))
        self.run_data = dict(path=".github/workflows/charts.yml", status="completed", conclusion="failure",
                             head_repository={"full_name": repo})
        self.error = dict(annotation_level="failure",
                          message="The job was not acquired by Runner of type hosted even after multiple attempts")
        self.api = self.enterContext(patch.object(retry, "api"))

    def select(self, jobs, *annotations):
        self.api.side_effect = [self.run_data, [{"jobs": [j]} for j in jobs], *annotations]
        return retry.retry_target(123)

    def test_real_cancellation_selects_only_the_unassigned_job(self):
        jobs = [job(1), job(2, "Build linux-x64", "success"), job(3, "Test Windows x64", "skipped")]
        self.assertEqual(self.select(jobs, [[], [self.error]]), "jobs/1/rerun")
        self.api.assert_called_with("check-runs/1/annotations?per_page=100", paginate=True)

    def test_workflow_ref_and_distinct_check_run_id(self):
        for ref in ("main", "refs/heads/main"):
            self.run_data["path"] = f".github/workflows/tests.yml@{ref}"
            candidate = job(8, check_run_url="https://api.github.com/repos/owner/repo/check-runs/99")
            self.assertEqual(self.select([candidate], [[self.error]]), "jobs/8/rerun")
            self.api.assert_called_with("check-runs/99/annotations?per_page=100", paginate=True)

    def test_notices_and_unrelated_errors_are_not_runner_failures(self):
        for annotation in [self.error | {"annotation_level": "notice"},
                           self.error | {"message": "Internal server error"},
                           self.error | {"message": "The operation was canceled."}]:
            self.assertEqual(self.select([job(1)], [[annotation]]), "")

    def test_never_retries_jobs_that_started_or_acquired_a_runner(self):
        self.assertEqual(self.select([job(1, runner_id=42), job(2, runner_name="GitHub Actions 1"),
                                      job(3, conclusion="failure", steps=[{"name": "PHPUnit"}])]), "")

    def test_multiple_outages_use_failed_jobs_only_when_every_failure_qualifies(self):
        outages = [job(1), job(2, "Build linux-x64", "failure")]
        evidence = [[self.error]]
        self.assertEqual(self.select(outages + [job(3, conclusion="success")], evidence, evidence),
                         "runs/123/rerun-failed-jobs")
        broken = job(4, conclusion="failure", runner_id=42)
        self.assertEqual(self.select(outages + [broken], evidence, evidence), "")
        self.assertEqual(self.select([job(1), broken], evidence), "jobs/1/rerun")

    def test_successful_dependent_draft_is_never_replayed(self):
        self.run_data["path"] = ".github/workflows/upstream.yml@main"
        jobs = [job(1, "review (v1.6.0)"), job(2, "draft-reviews (v1.6.1)", "success")]
        self.assertEqual(self.select(jobs, [[self.error]]), "")

    def test_skip_other_workflows_forks_and_cancelled_or_successful_runs(self):
        for change in [dict(path=".github/workflows/retry-runners.yml"), dict(head_repository=None),
                       dict(head_repository={"full_name": "fork/example"}), dict(conclusion="cancelled"),
                       dict(conclusion="success"), dict(status="queued")]:
            with patch.dict(self.run_data, change):
                self.assertEqual(self.select([job(1)]), "")

    def test_only_the_unchanged_first_failure_can_be_retried(self):
        workflow = (Path(__file__).resolve().parents[1] / "workflows/retry-runners.yml").read_text()
        self.assertIn("if: github.event_name == 'workflow_run' && needs.inspect.outputs.target != ''", workflow)
        self.assertIn("github.event.workflow_run.run_attempt == 1", workflow)
        shell = workflow.split("        run: |\n", 1)[1]
        with tempfile.TemporaryDirectory() as directory:
            env = dict(os.environ, GITHUB_STEP_SUMMARY=f"{directory}/summary", RUN_ID="123",
                       TARGET="jobs/1/rerun")
            fake = 'gh() { if [[ "$2" == "--method" ]]; then echo "$*"; else echo "$STATE"; fi; }\n'
            for state in ["1\tcompleted\tfailure", "1\tcompleted\tcancelled", "2\tqueued\t", "2\tcompleted\tfailure"]:
                output = subprocess.check_output(["bash", "-ec", fake + shell], text=True, env=env | {"STATE": state})
                if state == "1\tcompleted\tfailure":
                    self.assertEqual(output.strip(), "api --method POST repos/JoDeveloper/laravel-bloodpdf/actions/jobs/1/rerun")
                else:
                    self.assertNotIn("POST", output)
