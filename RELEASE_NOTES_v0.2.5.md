# sevenx_themes_admin_classic v0.2.5

## Release Overview

The Exponential kernel now has a UI switch with a design provider (Exponential 6.0.15 or later). This release removes everything the extension carried to switch the administration design itself and registers `admin_classic` with the kernel's switch instead. What remains is the design and its settings: the extension no longer contains any PHP.

## What Changed

### 1. Kernel overrides removed

`classes/kerneloverride/` is gone. It held copies of `ezpKernelWeb` and `global_functions.php`, loaded through `EZP_AUTOLOAD_ALLOW_KERNEL_OVERRIDE` and `ezpgenerateautoloads.php --kernel-override`. Apart from a small block that set the design from the session, both files were old copies of the kernel: installing them on a current kernel would have replaced months of kernel changes, among them security headers and cache behavior.

### 2. Switch module, fetch function and toolbar tool removed

- module `switchadmindesign` (views `switch` and `reset`, policy `switchadmindesign/switch`, fetch `current_design`) and `settings/module.ini.append.php`
- toolbar tool `admin_switch_design` (admin3 and admin_classic copies)

The old switch cleared the compiled templates and cache blocks of every siteaccess on every switch. The kernel keeps those caches separate per chosen design instead, so a switch clears nothing.

### 3. Harmful toolbar settings removed

`settings/toolbar.ini.append.php` reset `AvailableToolArray[]` and `Toolbar_admin_right`, replacing the installation's own toolbar configuration. It is gone.

### 4. Other removals

- `settings/site.ini.append.php` (only a commented `PolicyOmitList` entry)
- `SharedAdminSiteaccessName` and `SwitchAdminDesignSessionVariableName` from `sevenxthemesadminclassic.ini`; `SubitemsDefaultLimit` and `SubitemsMaxLimit` stay, `children.tpl` reads them
- editor backup files (`*.tpl~`) under `design/admin_classic`

### 5. Registration with the kernel's UI switch

New `settings/uiswitch.ini.append.php`:

```ini
[UISwitch_design]
AllowedValues[]=admin_classic
DesignChain[admin_classic]=admin
DesignLabel[admin_classic]=Classic (server-rendered)
```

Editors who hold `uiswitch/design` choose the design from the kernel's toolbar tool `admin_ui_switch`.

Current Exponential kernels already list `admin_classic` in their own `uiswitch.ini` defaults with these same values. The extension keeps the file so the design is also offered by kernels whose defaults lack the entry; where the kernel has it, the file is harmless.

### 6. Version metadata

`ezinfo.php` and `extension.xml` now carry the release version (they still said 0.1.0), the license "GNU General Public License v2.0 (or any later version)" and the repository URL. `composer.json` describes the extension as an Exponential extension.

## Upgrading

Installations that used v0.2.4 or earlier must remove the kernel override autoloads:

1. Regenerate the autoloads **without** `--kernel-override` (`php ./bin/php/ezpgenerateautoloads.php -e`, and the kernel autoloads as usual). Until this is done the autoload map still points `ezpKernelWeb` at a file that no longer exists.
2. Remove `define( 'EZP_AUTOLOAD_ALLOW_KERNEL_OVERRIDE', true );` from `config.php` if nothing else needs it.
3. Remove `admin_switch_design` from siteaccess `toolbar.ini.append.php` files, `switchadmindesign` policies from roles and any `PolicyOmitList[]=switchadmindesign`.
4. Remove `settings/override/sevenxthemesadminclassic.ini.append.php` if it only held the two removed keys.
5. Grant `uiswitch/design`, then clear the INI and template-override caches.

## Requirements

- Exponential 6.0.15 or later, with the kernel's UI switch design provider

## Versioning

- Previous release: v0.2.4
- Current release: v0.2.5
