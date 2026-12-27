# AltoSwift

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
| [docs.yml](.github/workflows/docs.yml) | Run `script/docs.sh` and `script/llms.sh`. Check that `docs/llms.txt` and `docs/llms-full.txt` match the committed files. |

For example, AltoFile runs all five checks. Set `scheme` to your package's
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
```

## Maintenance

Packages call the shared workflows on `main`. Pin external actions here
to a full commit SHA with the release tag in a comment. Dependabot checks
for updates monthly.

When migrating from the original `tests.yml`, remove the `swift-versions`,
`os` and `test-args` inputs. The workflow now uses the Swift toolchain
provided by the Xcode runner and runs the full package test suite.
