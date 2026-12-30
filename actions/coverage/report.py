"""Report line coverage for the current package, excluding tests and dependencies."""
import json
import os
import sys
from pathlib import Path

sources = Path("Sources").resolve()
with open(sys.argv[1], encoding="utf-8") as report:
    files = json.load(report)["data"][0]["files"]

rows = []
covered = total = 0
for item in sorted(files, key=lambda f: f["filename"]):
    try:
        path = Path(item["filename"]).resolve().relative_to(sources)
    except ValueError:
        continue
    lines = item["summary"]["lines"]
    count = lines["count"]
    if not count:
        continue
    hits = lines["covered"]
    covered += hits
    total += count
    rows.append(f"| `{path}` | {hits}/{count} | {100 * hits / count:.2f}% |")

if not total:
    sys.exit("No executable lines found under Sources/")

summary = f"Source line coverage {100 * covered / total:.2f}% ({covered}/{total})"
output = "\n".join([f"## {summary}", "", "| File | Lines covered | Coverage |",
                     "| --- | ---: | ---: |", *rows])
print(output)
if os.environ.get("GITHUB_STEP_SUMMARY"):
    with open(os.environ["GITHUB_STEP_SUMMARY"], "a", encoding="utf-8") as out:
        print(output, file=out)
