# plain_site-ezpackage

The source of **Plain site**, the stripped site package of Exponential: one folder per package, unpacked. The setup
wizard, the kickstarter and `exp:install` download the built archive (`.ezpkg`) from the package server,
[exponential.packages.exponential.earth](https://exponential.packages.exponential.earth/exponential/6.0/6.0.15/index.xml);
this repository is where it is made.

The package is built and tested for **Exponential 6.0.15**. It was written by eZ Systems (vendor "eZ systems",
package format 3.8.0, version 1.1-2) and is kept here with its original files, headers and license.

## What is in it

| Package | Type | What it brings |
|---|---|---|
| `plain_site` | site | A stripped installation with no special toolbar or menu choices: the user and admin siteaccess settings (`settings/ini-site.php`, `settings/ini-admin.php`), the roles (`settings/roles.php`) and the preferences (`settings/preferences.php`). `settings/ini-common.php` activates `exp_proxy_purge`; the setup wizard adds its own default extensions around it. Smarty templates need no extension (the kernel's `lib/smarty`) |

The folder has a `package.xml` (name, version, dependencies, install items) and the files the package installs. It
needs no other package and no content classes beyond those of a new installation.

## Installing

You do not need this repository to install the site. Choose "Plain site" in the setup wizard, or install it from the
command line:

```bash
./console exp:install --package=plain_site
```

## Building

```bash
cd packages
./build.sh
```

`build.sh` packs every folder of `packages/` into `<folder>.ezpkg` next to it, the same script as in the 7x
package repository. The build is reproducible: every entry carries the time of the last commit that changed the
package folder, so the same commit gives the same archive, byte for byte. It leaves out version control folders and
files (`.git`, `.gitignore`, `.svn` ...), editor and system leftovers (`.DS_Store`, `.idea`, `*~`, `*.swp`), backup
copies (`*.bak`, `*.bak.*`) and `node_modules`. The built archives are not committed here.

`bin/pack.sh --output-dir=<dir>` does the same into another folder (it also leaves out `.cache`), and
`ant/createzpkg.sh` packs a single folder.

To publish a new build, copy `plain_site.ezpkg` into `exponential/6.0/6.0.15/` of
[se7enxweb/exponential.packages.exponential.earth](https://github.com/se7enxweb/exponential.packages.exponential.earth)
and commit it there. Test a package by importing and installing it in a throwaway installation first.

## Changing a package

- Keep the `md5sum` attributes in `package.xml` equal to the files they name.
- The version of the package is in its `package.xml` (`<number>1.1</number>`, `<release>2</release>`); the package
  server's `index.xml` lists `plain_site` with the same text (`version="1.1-2"`).
- Commit subjects start with `Added:`, `Updated:`, `Removed:` or `Renamed:`.

## License

GNU General Public License, version 2. The full text is in [LICENSE](LICENSE); the package states the same in its
`package.xml` (`<licence>GPL</licence>`) and in the headers of its settings files (Copyright (C) 1999-2006 eZ systems
as).

## Problems and contributions

Report problems in the issues of this repository. Pull requests are welcome; how to submit a site package of your
own to the package server is described in the
[contributing guide of the package server](https://github.com/se7enxweb/exponential.packages.exponential.earth/blob/master/CONTRIBUTING.md).
