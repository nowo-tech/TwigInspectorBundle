# Configuration Guide

## Table of contents

- [How Configuration Works in Symfony Bundles](#how-configuration-works-in-symfony-bundles)
  - [1. Automatic YAML Creation](#1-automatic-yaml-creation)
  - [2. Configuration File Loading](#2-configuration-file-loading)
  - [3. Configuration Processing](#3-configuration-processing)
  - [4. If YAML Exists](#4-if-yaml-exists)
  - [5. If YAML Doesn't Exist](#5-if-yaml-doesnt-exist)
  - [6. When Uninstalling the Bundle](#6-when-uninstalling-the-bundle)
- [Routes Configuration](#routes-configuration)
- [All configuration options (reference)](#all-configuration-options-reference)
- [Runtime settings (REQ-RUNTIME-004)](#runtime-settings-req-runtime-004)
- [Best Practices](#best-practices)
- [Troubleshooting](#troubleshooting)
  - [`Unrecognized option "inject_on_sub_requests"` (or other keys) under `nowo_twig_inspector`](#unrecognized-option-inject_on_sub_requests-or-other-keys-under-nowo_twig_inspector)
- [Summary](#summary)

## How Configuration Works in Symfony Bundles

### 1. Automatic YAML Creation

**Symfony Flex Recipes** (for bundles in official repository):
- When you install a bundle via `composer require` from Packagist, Symfony Flex **automatically creates** the configuration file
- This requires the bundle to have a recipe in the Symfony Flex repository
- The recipe defines what files to create and where
- **If Flex Recipe works, you don't need to do anything else** - the file is created automatically

**For this bundle**:
- A Flex Recipe is available in `.symfony/recipe/` (when published to Packagist)
- **If installing from Packagist**: Both configuration and routes files are created automatically - no command needed
- **If installing from Git/private repo**: Use `php bin/console nowo:twig-inspector:install` (Flex Recipes don't work for private bundles)
- The install command creates both `config/packages/nowo_twig_inspector.yaml` and updates `config/routes.yaml`

### 2. Configuration File Loading

Symfony automatically loads configuration files from:
- `config/packages/{bundle_alias}.yaml` (for all environments)
- `config/packages/{env}/{bundle_alias}.yaml` (for specific environment)

The bundle alias is `nowo_twig_inspector`, so Symfony looks for:
- `config/packages/nowo_twig_inspector.yaml`
- `config/packages/dev/nowo_twig_inspector.yaml`
- `config/packages/test/nowo_twig_inspector.yaml`
- etc.

### 3. Configuration Processing

When the bundle loads, it:

1. **Collects all config files** that match the bundle alias
2. **Merges them** with default values from `Configuration.php`
3. **Validates** the configuration against the schema
4. **Uses the merged result** to configure services

**Example**:
```php
// In NowoTwigInspectorExtension::load()
$processor = new Processor();
$configuration = new Configuration();
$config = $processor->processConfiguration($configuration, $configs);
// $configs contains values from all YAML files
// $config contains merged values (YAML + defaults)
```

### 4. If YAML Exists

✅ **The bundle respects your YAML file**
- Your custom values override defaults
- Only specified values are changed
- Unspecified values use defaults

**Example**:
```yaml
# Your config/packages/nowo_twig_inspector.yaml
nowo_twig_inspector:
    excluded_templates:
        - 'admin/*'
    # Other options use defaults
```

Result: `excluded_templates` uses your value, everything else uses defaults.

### 5. If YAML Doesn't Exist

✅ **The bundle uses default values**
- All values come from `Configuration.php`
- No file is required
- Bundle works perfectly without configuration

### 6. When Uninstalling the Bundle

❌ **YAML file is NOT automatically deleted**

**Why?**
- The file may contain your custom configuration
- You might want to keep it for reference
- Symfony cannot determine if it's safe to delete
- Other bundles might use similar configuration patterns

**To remove manually**:
```bash
rm config/packages/dev/nowo_twig_inspector.yaml
# or
rm config/packages/nowo_twig_inspector.yaml
```

## Routes Configuration

The bundle requires routes to be imported in `config/routes.yaml` for the template links to work. This is handled automatically:

**Automatic Setup**:
- **Flex Recipe**: Creates `config/routes.yaml` if it doesn't exist, or adds the import if the file exists
- **Install Command**: Creates or updates `config/routes.yaml` automatically
- **Manual**: If needed, add the following to `config/routes.yaml`:

```yaml
# Twig Inspector Bundle routes
when@dev:
    nowo_twig_inspector:
        resource: '@NowoTwigInspectorBundle/Resources/config/routes.yaml'

when@test:
    nowo_twig_inspector:
        resource: '@NowoTwigInspectorBundle/Resources/config/routes.yaml'
```

**Important**: 
- Routes are restricted to `dev` and `test` environments for security
- The bundle handles route generation gracefully if routes aren't available (e.g., in production)
- The route pattern allows slashes in template names to support templates in subdirectories (e.g., `admin/users/list.html.twig`). Security validations in the controller prevent path traversal attacks

## All configuration options (reference)

| Option | Type | Default | Description |
|--------|------|---------|-------------|
| `enabled_extensions` | array | `['.html.twig']` | Template file extensions to inspect |
| `excluded_templates` | array | `[]` | Template names/patterns to exclude (wildcards `*`) |
| `excluded_blocks` | array | `[]` | Block names/patterns to exclude (wildcards `*`) |
| `excluded_templates_regex` | array | `[]` | Regex patterns for template exclusion |
| `excluded_templates_prefixes` | array | `[]` | Template name prefixes to exclude (e.g. `['@Admin/']`) |
| `excluded_blocks_regex` | array | `[]` | Regex patterns for block exclusion |
| `enable_metrics` | bool | `true` | Collect template/block metrics and render times in Web Profiler |
| `inject_on_sub_requests` | bool | `false` | When true, inject comments also during sub-requests (e.g. when main content is rendered as fragment). Enable if all templates show "sub-request" and none get inspected. |
| `cookie_name` | string | `'twig_inspector_is_active'` | Cookie used to enable/disable the inspector |
| `max_injection_depth` | int | `0` | Max nesting depth for comments (0 = unlimited) |
| `overlay_theme` | string | `'light'` | Overlay theme: `light`, `dark`, or `auto` |
| `overlay_compact` | bool | `false` | Use compact tooltip style |
| `reduced_motion` | bool | `false` | Respect reduced motion (accessibility) |
| `keyboard_shortcut` | string | `'Ctrl+Shift+T'` | Shortcut to toggle inspector (empty = disabled) |

## Runtime settings (REQ-RUNTIME-004)

**None DB-capable; every setting is env-only, so the bundle has no settings port, no Instance Settings section and no
`runtime_settings` option.** This is the documentation-only path of REQ-RUNTIME-004 (rule 6).

Twig Inspector is a **development tool**: the extension refuses to load outside the `dev` and `test` environments
(`DevEnvironments::assertAllowed()`), it hangs off the Web Profiler, and it must work without a database. Its options
tune what the inspector injects into the rendered HTML and how the profiler overlay looks; none is a value a host would
put in `.env` (no endpoint, credential, retention, timeout or sender), and a production settings screen could never use
them.

| Key | Type | Default | Secret | Env-only | Why env-only |
| --- | --- | --- | --- | --- | --- |
| `cookie_name` | string | `twig_inspector_is_active` | no | yes | the switch that turns the inspector on per browser (dev/test-only gate, read when the services are built) |
| `enabled_extensions`, `excluded_templates`, `excluded_blocks`, `excluded_templates_regex`, `excluded_templates_prefixes`, `excluded_blocks_regex` | list | `['.html.twig']`, `[]`, … | no | yes | which templates and blocks get HTML comments injected (development wiring of the Twig extension) |
| `inject_on_sub_requests`, `max_injection_depth` | bool / int (≥ 0) | `false` / `0` | no | yes | how deep the injection goes (development wiring of the Twig extension) |
| `enable_metrics` | bool | `true` | no | yes | whether the data collector records metrics (development wiring) |
| `overlay_theme`, `overlay_compact`, `reduced_motion`, `keyboard_shortcut` | enum / bool / bool / string | `light` / `false` / `false` / `Ctrl+Shift+T` | no | yes | presentation of the dev overlay |

The bundle owns no secret, stores nothing and makes no outbound request.

## Best Practices

1. **Use Flex Recipe** (if available): Automatically creates config and routes files during installation
2. **Use Install Command**: `php bin/console nowo:twig-inspector:install` for manual setup (handles both config and routes)
3. **Keep it simple**: Only configure what you need to change from defaults
4. **Version control**: Commit your config file to track customizations
5. **Document changes**: Add comments explaining why you changed defaults

## Troubleshooting

### `Unrecognized option "inject_on_sub_requests"` (or other keys) under `nowo_twig_inspector`

Your `config/packages/nowo_twig_inspector.yaml` was generated from a **newer** bundle than the one Composer installed (for example you copied config from this repo’s demos or from current docs, but `composer.lock` still pins an older release).

- **Preferred**: Upgrade the bundle so the installed version matches your YAML, for example:
  ```bash
  composer require nowo-tech/twig-inspector-bundle:^1.0.12
  ```
  (`inject_on_sub_requests` exists since **1.0.12**; use the latest `^1.0.x` you support for PHP/Symfony.)
- **Temporary**: Remove from YAML any keys the error lists as “unrecognized” until you upgrade.

After changing `composer.json`, run `composer update nowo-tech/twig-inspector-bundle` and retry `assets:install` / `composer run-script post-install-cmd` as needed.

## Summary

| Scenario | YAML Created? | YAML Used? | YAML Deleted on Uninstall? |
|----------|---------------|------------|---------------------------|
| Flex Recipe available | ✅ Yes (auto) | ✅ Yes | ❌ No |
| Install command | ✅ Yes (manual) | ✅ Yes | ❌ No |
| Manual creation | ✅ Yes (you create) | ✅ Yes | ❌ No |
| No config file | ❌ No | ✅ Uses defaults | N/A |

**Key Points**:
- ✅ Bundle **always** respects YAML if it exists
- ✅ Bundle **always** works without YAML (uses defaults)
- ❌ YAML is **never** auto-deleted (by design)

