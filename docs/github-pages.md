---
title: GitHub Pages
---

# GitHub Pages

The package ships `.github/workflows/docs.yml`, which builds Docit on every push to `main` and deploys the static site with `actions/deploy-pages`.

## One-time repository settings

1. Open the GitHub repository **Settings** → **Pages**.
2. Under **Build and deployment**, set **Source** to **GitHub Actions** (not “Deploy from a branch”).
3. After the first successful workflow run, the site is available at `https://agenticmorf.github.io/fluxui-sanctum/` (project site for repo `AgenticMorf/fluxui-sanctum`).

If the workflow fails, check the Actions tab for logs. The build runs `composer install` and `php vendor/bin/build-docs` with `DOCIT_BASE_PATH=/fluxui-sanctum`.
