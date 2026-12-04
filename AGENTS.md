# Agent rules

## Preparing a release

The SurveyJS Forms Add-on and SurveyJS Forms (https://github.com/surveyjs/surveyjs-wordpress) are released together with the same version. The SurveyJS libraries keep their own version: change it only when asked.

When asked to prepare release X, first prepare it in SurveyJS Forms by its `AGENTS.md`, then change these files on `main`:

1. `surveyjs-forms-addon.php`: `Version: X`, `SURVEYJS_ADDON_VERSION` and `SURVEYJS_ADDON_MIN_BASE_VERSION` to `X`.
2. `composer.json`: `"surveyjs/surveyjs-forms": "X"`.
3. `changelog.txt`: add a `= X =` entry at the top. Its text becomes the notes of the GitHub Release, so write it for site owners in Markdown, the same way as in SurveyJS Forms: `### New Features`, `### Bug Fixes` with `- ` items, one line each, then the SurveyJS version the add-on is built on and the `[SurveyJS Release Notes](https://surveyjs.io/stay-updated/release-notes/)` link. Follow the `3.0.0` entry. Take the changes from `git log <previous tag>..HEAD` and ask the user what to put first when it is not clear.

When the SurveyJS libraries change, `SURVEYJS_ADDON_LIBRARY_VERSION` in `surveyjs-forms-addon.php` and the `survey-*` packages in `package.json` get the same version.

CI checks all of this: the version constants, `composer.json`, the library versions and the `= X =` entry in `changelog.txt`.

Do not create tags, GitHub Releases or uploads yourself: when CI is green, the user runs the SurveyJS Forms Release first and then this repository's Release workflow (https://github.com/surveyjs/surveyjs-wordpress-addon/actions/workflows/release.yml, branch `main`).
