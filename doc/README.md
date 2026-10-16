# SevenX Themes Admin Classic

## Overview

This extension provides `admin_classic`, a classic administration design for Exponential, and registers it with the kernel's UI switch design provider. Editors who hold the policy `uiswitch/design` can choose it for their own session from the UI switch in the administration toolbar.

The primary motivation is to support **SSR (server-side rendered) content tree administration** for customers who work without JavaScript, while the installation's default administration design stays the default for everyone else.

---

## Version

- Current version: `0.2.5`
- Requires: Exponential 6.0.15 or later, with the kernel's UI switch design provider

---

## How It Works

1. `settings/design.ini.append.php` registers the extension as a design extension, so `design/admin_classic` exists for the kernel.
2. `settings/uiswitch.ini.append.php` adds `admin_classic` to the kernel's `[UISwitch_design]` group: `AllowedValues[]=admin_classic`, its fallback chain `DesignChain[admin_classic]=admin` and its label `DesignLabel[admin_classic]=Classic (server-rendered)`. Current Exponential kernels already ship these values in their own `uiswitch.ini` defaults; the extension's file repeats them for kernels whose defaults lack them and is harmless where they are present.
3. The kernel's toolbar tool `admin_ui_switch` lists the designs. When an editor chooses `admin_classic`, the kernel runs that editor's requests with `SiteDesign=admin_classic` and `AdditionalSiteDesignList=admin`, checks the policy and the allow-list on every request, and keeps the design-base, compiled-template, cache-block and view caches separate per design.

The extension contains no PHP: no kernel override, no module, no toolbar tool and no session handling.

---

## Installation

### 1. Activate the extension

Add to `settings/override/site.ini.append.php`:

```ini
[ExtensionSettings]
ActiveExtensions[]=sevenx_themes_admin_classic
```

### 2. Grant the policy

Give the roles that may choose the administration design the policy `uiswitch/design`. A role with all modules and all functions already has it.

### 3. Regenerate autoloads and clear caches

```bash
php ./bin/php/ezpgenerateautoloads.php -e
php ./bin/php/ezcache.php --clear-tag=ini
php ./bin/php/ezcache.php --clear-id=template-override
```

The design now appears in the kernel's UI switch as "Classic (server-rendered)".

Do **not** enable `EZP_AUTOLOAD_ALLOW_KERNEL_OVERRIDE` or run `ezpgenerateautoloads.php --kernel-override` for this extension, and do not copy any of its settings to `settings/override`: none of that is needed any more.

### 4. Optional: admin siteaccess content view preferences

To open the sub items window by default for administrators, set in the admin siteaccess's `site.ini.append.php`:

```ini
[ContentSettings]
CachedViewPreferences[full]=admin_navigation_content=1;admin_navigation_subitems=1;admin_subitems_limit=200;admin_children_viewmode=list;admin_list_limit=1
```

---

## Configuration

### UI switch entry

```ini
[UISwitch_design]
AllowedValues[]=admin_classic
DesignChain[admin_classic]=admin
DesignLabel[admin_classic]=Classic (server-rendered)
```

The chain lists the fallback designs, separated by `;`, most specific first. Override the keys in `settings/override/uiswitch.ini.append.php` or a siteaccess's `uiswitch.ini.append.php` to change them for one installation.

### Sub items page size

`settings/sevenxthemesadminclassic.ini.append.php`, read by `design/admin_classic/templates/children.tpl`:

```ini
[SevenXThemesAdminClassicSettings]
SubitemsDefaultLimit=200
SubitemsMaxLimit=5000
```

---

## Usage

1. Log in to the admin siteaccess.
2. Open the UI switch in the right toolbar.
3. Choose **Classic (server-rendered)** to use `admin_classic` for your session.
4. Choose the siteaccess's default design to return to it.

The choice takes effect on the next page load and is scoped to your session; other editors are unaffected.

---

## Upgrading from v0.2.4 or earlier

Up to v0.2.4 the extension overrode `ezpKernelWeb` and `global_functions.php` through kernel override autoloads and shipped the `switchadmindesign` module and the `admin_switch_design` toolbar tool. These are removed. When upgrading:

1. Regenerate autoloads without `--kernel-override`, so the old override classes are no longer mapped.
2. Remove `EZP_AUTOLOAD_ALLOW_KERNEL_OVERRIDE` from `config.php` if nothing else needs it.
3. Remove `admin_switch_design` from siteaccess `toolbar.ini.append.php` files, `switchadmindesign` policies from roles and any `PolicyOmitList[]=switchadmindesign`.
4. Remove `settings/override/sevenxthemesadminclassic.ini.append.php` if it only held `SharedAdminSiteaccessName` or `SwitchAdminDesignSessionVariableName`.

---

## License

GNU General Public License v2.0 (or any later version) — see [LICENSE](../LICENSE) for details.

Copyright (C) 1998 - 2026 7x. All rights reserved.
