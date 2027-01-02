"""Optional post-conversion comparison of identifiers shared by both formats."""

import csv
import json
from pathlib import Path
from tempfile import TemporaryDirectory

from rowfox.core import compare_files

FIELDS = ("cca3", "cca2", "ccn3", "cioc", "status", "region", "subregion")


def project(path, destination):
    with path.open(encoding="utf-8", newline="") as source, destination.open(
        "w", encoding="utf-8", newline=""
    ) as out:
        rows = csv.DictReader(source) if path.suffix == ".csv" else json.load(source)
        writer = csv.writer(out)
        writer.writerow(FIELDS)
        for row in rows:
            writer.writerow([row[key] for key in FIELDS])


with TemporaryDirectory() as tmp:
    expected, actual = Path(tmp) / "source.csv", Path(tmp) / "export.csv"
    project(Path("countries.json"), expected)
    for path in (Path("dist/countries.csv"), Path("dist/countries.json")):
        project(path, actual)
        result = compare_files(str(expected), str(actual), "cca3", [])
        if result["status"] != "PASS":
            raise SystemExit(f"{path}: {result['status']} {result['findings'][:3]}")
        print(path, result["candidate_rows"], "matched")
