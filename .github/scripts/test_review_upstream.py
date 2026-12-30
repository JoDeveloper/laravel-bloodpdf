import json
import os
from pathlib import Path
import re
import subprocess
import tempfile
import unittest
from unittest.mock import patch

import review_upstream as review


class UpstreamReviewTest(unittest.TestCase):
    def setUp(self):
        directory = tempfile.TemporaryDirectory()
        self.addCleanup(directory.cleanup)
        self.addCleanup(os.chdir, Path.cwd())
        os.chdir(directory.name)
        self.env = patch.dict(os.environ, GITHUB_OUTPUT="output", GITHUB_RUN_ID="1",
                              GITHUB_REPOSITORY="JoDeveloper/laravel-bloodpdf",
                              SOURCE_REF="", CANDIDATE_TAG="", CHECKS="")
        self.env.start()
        self.addCleanup(self.env.stop)
        self.core = Path("package/engine/core")
        self.core.mkdir(parents=True)
        (self.core / "package.blood").write_text('version: "1.5.2"')
        self.data = dict(base="v1.5.2", candidate="v1.5.4", status="conflict",
                         paths=["engine/core/<bad>.blood"], conflicts=["engine/core/<bad>.blood"])

    def test_workflow_rechecks_on_main_push_and_twice_hourly_without_manual_drafts(self):
        root = Path(review.__file__).resolve().parents[2]
        workflow = (root / ".github/workflows/upstream.yml").read_text()
        self.assertRegex(workflow, r"(?m)^  push:\n    branches: \[main\]")
        self.assertIn("cron: '17,47 * * * *'", workflow)
        self.assertIn("cancel-in-progress: false", workflow)
        draft_condition = re.search(r"(?m)^    if: (.*)$", workflow[workflow.index("  draft-reviews:"):]).group(1)
        self.assertIn("github.event_name == 'push'", draft_condition)
        self.assertIn("github.event_name == 'schedule'", draft_condition)
        self.assertNotIn("workflow_dispatch", draft_condition)

    def output(self, key):
        return json.loads(dict(line.split("=", 1) for line in Path("output").read_text().splitlines())[key])

    def test_discovery_returns_every_new_stable_release_in_order(self):
        releases = "v1.5.4\nv1.5.1\nv1.5.3\nv1.5.3\nv1.5.10\nv1.6.0-beta\n"
        with patch("subprocess.check_output", return_value=releases), patch.object(review, "reviewed", return_value=False):
            review.discover()
        self.assertEqual(self.output("matrix")["include"], [{"tag": tag} for tag in ("v1.5.3", "v1.5.4", "v1.5.10")])
        self.assertTrue(self.output("has_candidates"))

    def test_existing_reports_and_prs_skip_checks(self):
        records = Path("docs/upstream-reviews")
        records.mkdir(parents=True)
        (records / "v1.5.4.md").touch()
        with patch.object(review, "stable_releases", return_value=["v1.5.3", "v1.5.4"]), \
                patch("subprocess.check_output", side_effect=['[{"number":1}]', '[]']):
            review.discover()
        self.assertFalse(self.output("has_candidates"))

    def test_manual_replay_accepts_one_newer_stable_tag(self):
        os.environ.update(SOURCE_REF="v1.8.1", CANDIDATE_TAG="v1.5.4")
        review.discover()
        self.assertEqual(self.output("matrix")["include"], [{"tag": "v1.5.4"}])
        for key, value in [("SOURCE_REF", "main"), ("CANDIDATE_TAG", "v1.5.2"), ("CANDIDATE_TAG", "v1.5.4-beta")]:
            with patch.dict(os.environ, {key: value}), self.assertRaises(ValueError):
                review.discover()

    def test_only_conflicting_core_files_are_reported_and_no_partial_patch_is_applied(self):
        os.environ["CANDIDATE_TAG"] = "v1.5.4"
        subprocess.run(["git", "init", "-q", "package"], check=True)
        files = ["core/layout.blood", "core/pdf.blood", "core/engine_test.blood", "cli/example.blood"]
        diff = "".join(f"diff --git a/{name} b/{name}\n--- a/{name}\n+++ b/{name}\n"
                       "@@ -1 +1 @@\n-old\n+new\n" for name in files).encode()
        for name in files[:3]:
            (Path("package/engine") / name).write_text("old\n" if name == files[0] else "local\n")
        with patch.object(review, "upstream_diff", return_value=diff):
            review.inspect()
            self.assertEqual(self.output("review")["conflicts"], ["engine/core/engine_test.blood", "engine/core/pdf.blood"])
            self.assertEqual(self.output("review")["status"], "conflict")
            self.assertEqual((self.core / "layout.blood").read_text(), "old\n")
            for name in files[1:3]:
                (Path("package/engine") / name).write_text("old\n")
            review.inspect()
        self.assertEqual(self.output("review")["status"], "applied")
        self.assertEqual((self.core / "layout.blood").read_text(), "new\n")

    def test_report_escapes_file_names_and_uses_a_separate_file_per_release(self):
        for tag in ["v1.5.3", "v1.5.4"]:
            os.environ["REVIEW"] = json.dumps(dict(self.data, candidate=tag))
            review.report()
        for tag in ["v1.5.3", "v1.5.4"]:
            report = Path(f"upstream-review-{tag}.md").read_text()
            self.assertIn(f"Review BloodPDF {tag}", report)
            self.assertIn("engine/core/_bad_.blood", report)
            self.assertNotIn("<bad>", report)

    def test_retry_opens_a_draft_from_the_existing_branch_using_the_trusted_template(self):
        os.environ["CANDIDATE_TAG"] = "v1.5.4"
        artifacts = Path("review-artifacts")
        artifacts.mkdir()
        (artifacts / "upstream-review-v1.5.4.json").write_text(json.dumps(self.data))
        (artifacts / "upstream-review-v1.5.4.md").write_text("Arbitrary upstream content")
        with patch("subprocess.check_output", side_effect=["[]", b"refs/heads/automation/bloodpdf-v1.5.4"]), \
                patch("subprocess.run") as run:
            review.draft()
        commands = [call.args[0] for call in run.call_args_list]
        self.assertIn(["git", "fetch", "origin", "refs/heads/automation/bloodpdf-v1.5.4"], commands)
        self.assertEqual(commands[-1][:4], ["gh", "pr", "create", "--draft"])
        self.assertEqual(Path("docs/upstream-reviews/v1.5.4.md").read_text(), review.render_report(self.data))


if __name__ == "__main__":
    unittest.main()
