"""Pytest harness that runs the Rust LeetCode solutions' own `cargo test`.

The Rust solutions under ``src/Rust/`` each ship with `#[test]` unit tests.
This file discovers every crate (any directory containing a ``Cargo.toml``)
and runs ``cargo test`` for it, surfacing each crate as a parametrized
pytest case so ``pytest -q`` exercises the Rust test suites.

If the Rust toolchain (``cargo``) is not available, the cases are skipped
rather than failed, so the suite stays green on Python-only environments.
"""

from __future__ import annotations

import os
import shutil
import subprocess
from pathlib import Path

import pytest

REPO_ROOT = Path(__file__).resolve().parent.parent
RUST_ROOT = REPO_ROOT / "src" / "Rust"


def _find_cargo() -> str | None:
    """Locate the cargo executable, including the default rustup location."""
    cargo = shutil.which("cargo")
    if cargo:
        return cargo
    candidate = Path.home() / ".cargo" / "bin" / "cargo"
    if candidate.exists():
        return str(candidate)
    return None


def _discover_crates() -> list[Path]:
    if not RUST_ROOT.is_dir():
        return []
    crates = [p.parent for p in RUST_ROOT.glob("*/Cargo.toml")]
    return sorted(crates)


CARGO = _find_cargo()
CRATES = _discover_crates()


@pytest.mark.parametrize(
    "crate",
    CRATES,
    ids=[c.name for c in CRATES] or ["<no-crates>"],
)
def test_rust_crate(crate: Path) -> None:
    if not CRATES:
        pytest.skip("no Rust crates found under src/Rust")
    if CARGO is None:
        pytest.skip("cargo not available on this system")

    env = dict(os.environ)
    cargo_bin = str(Path(CARGO).parent)
    env["PATH"] = cargo_bin + os.pathsep + env.get("PATH", "")

    result = subprocess.run(
        [CARGO, "test", "--quiet"],
        cwd=str(crate),
        env=env,
        capture_output=True,
        text=True,
    )
    assert result.returncode == 0, (
        f"cargo test failed for crate {crate.name}\n"
        f"STDOUT:\n{result.stdout}\n"
        f"STDERR:\n{result.stderr}"
    )
