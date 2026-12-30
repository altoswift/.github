# ![AltoSwift](.github/banner.svg)

Shared GitHub Actions workflows and community files for AltoSwift packages.

## Swift package CI

Each package selects its checks in `.github/workflows/CI.yml`. Each check
runs independently on `xcode-27` with read-only access to the repository.
No secrets are required.

| Workflow | Check |
| --- | --- |
| [CS.yml](.github/workflows/CS.yml) | Run strict Swift formatting checks on `Sources/` and `Tests/`. |
| [SA.yml](.github/workflows/SA.yml) | Build in release mode with Swift compiler warnings treated as errors. |
| [tests.yml](.github/workflows/tests.yml) | Run Swift tests on macOS and require at least one non-skipped test. |
| [tests-ios.yml](.github/workflows/tests-ios.yml) | Test the specified `scheme` on an iOS 27 iPhone simulator. Require at least one passing test and no failures. |
| [docs.yml](.github/workflows/docs.yml) | Build DocC with the [documentation action](actions/docs). Verify the Markdown reference and its index. |
| [coverage.yml](.github/workflows/coverage.yml) | Run Swift tests with coverage and report executable lines under `Sources/` in the job summary. |

For example, AltoFile runs all six checks. Set `scheme` to your package's
Xcode scheme and omit any jobs your package does not need.

```yaml
name: CI

on:
  push:
    branches: [ "*" ]
  pull_request:
    branches: [ "*" ]
  workflow_dispatch:

permissions:
  contents: read

concurrency:
  group: ${{ github.workflow }}-${{ github.ref }}
  cancel-in-progress: true

jobs:

  cs:
    uses: altoswift/.github/.github/workflows/CS.yml@main

  sa:
    uses: altoswift/.github/.github/workflows/SA.yml@main

  tests:
    uses: altoswift/.github/.github/workflows/tests.yml@main

  ios:
    uses: altoswift/.github/.github/workflows/tests-ios.yml@main
    with:
      scheme: AltoFile

  docs:
    uses: altoswift/.github/.github/workflows/docs.yml@main

  coverage:
    uses: altoswift/.github/.github/workflows/coverage.yml@main
```

## Documentation

The [documentation action](actions/docs) reads the package's DocC catalog,
public symbols and README. It checks the generated Markdown without changing
the working tree. Older package branches still run their own scripts.

To regenerate the reference, run the following from the package directory
with a checkout of this repository next to it. Use Python 3 and Xcode.

```sh
python3 ../.github/actions/docs/docs.py markdown
python3 ../.github/actions/docs/docs.py check-docs
python3 ../.github/actions/docs/docs.py docs
```

## Coverage

The [coverage action](actions/coverage) reads the JSON report produced by
SwiftPM. It reports covered and executable lines per source file and in total.
Failing tests or missing coverage data fail the job. No minimum percentage
is enforced.

## AltoScale compatibility

AltoScale runs the [PHP action](actions/scale-php) separately on Ubuntu.
The action checks out the Swift package and the requested revision of
`altophp/scale`, generates JSON with PHP 8.4 and runs `PHPReferenceTests`
against that temporary file. The packaged fixture remains unchanged.

The package workflow pins a PHP commit for pull requests and pushes to
`main`. Its weekly comparison against PHP `main` is advisory. When updating
the pin, update the fixture and the revision in the package README together.

## Maintenance

Packages call the shared workflows on `main`. Pin external actions here
to a full commit SHA with the release tag in a comment. Dependabot checks
workflows and composite actions weekly and groups version updates.

When migrating from the original `tests.yml`, remove the `swift-versions`,
`os` and `test-args` inputs. The workflow now uses the Swift toolchain
provided by the Xcode runner and runs the full package test suite.
