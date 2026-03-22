---
title: Usage
---

# Usage

After installation and optional configuration, signed-in users open **Settings** and the **API tokens** page. There they can:

1. **Create token** — Enter a name. If `abilities` is configured, select one or more permissions. Submit to receive the plaintext token **once**; copy it before closing the dialog.
2. **Revoke** — Remove a token; clients using it stop authenticating immediately.

## Security

- Treat plaintext tokens like passwords. Store them only in secure secret stores, not in source control or chat logs.
- If you lose a token, revoke it and create a new one.
- Enforce abilities on the server. Tokens are only as secure as your API authorization.

## Monorepo and standalone Git

This package can live inside a larger repository. To publish a standalone copy to GitHub as `AgenticMorf/fluxui-sanctum`, create the empty repository, then either:

- Check out only this package’s files into a new repo, commit, and push; or
- From the monorepo root, use `git subtree split` on the `plugins/fluxui-sanctum` prefix and push the resulting branch to `origin`.

## Building documentation (Docit)

From the package root with dev dependencies installed:

```bash
composer docit
```

From the Morf monorepo root (using the bundled Docit package):

```bash
DOCIT_PROJECT_ROOT=plugins/fluxui-sanctum DOCIT_BASE_PATH=/fluxui-sanctum php plugins/laravel-docit/bin/build-docs
```

Output defaults to `docs/dist`. Set `DOCIT_OUTPUT_DIR` to change the output directory.
