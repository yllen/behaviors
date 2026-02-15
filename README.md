# Behaviors plugin for GLPI — GLPI 11 compatible

This is a **GLPI 11–compatible** version of the [Behaviors](https://github.com/yllen/behaviors) plugin.

- **Original authors:** Remi Collet, Nelly Mahu-Lasson  
- **GLPI 11 port:** Lokmane BENAZIZA  
- **Version:** 2.8.0  
- **License:** AGPLv3+

## Compatibility

- **GLPI:** 10.0.5 – 11.x  
- **PHP:** same as your GLPI version

## Installation

1. [Download](https://github.com/loulouontop/behaviors-GLPI-11/releases) the latest release (or clone this repo).
2. Place the **contents** of this repo (the plugin files) inside a folder named `behaviors` in your GLPI directory:
   - **Plugins:** `glpi/plugins/behaviors`
   - **Marketplace:** `glpi/marketplace/behaviors`
3. In GLPI go to **Setup → Plugins**, find **Behaviours** and click **Install**, then **Enable**.

## Changes in this fork (GLPI 11)

- Version requirement updated for GLPI 11.
- Method return types added for CommonGLPI/CommonDBTM compatibility.
- Raw SQL removed: table creation and updates use `Migration::addPreQuery()` / `addPostQuery()`.
- Database queries use the query builder (`['FROM' => ..., 'WHERE' => ...]`).
- Removed `addslashes` / `Toolbox::addslashes_deep` (handled by GLPI 11).
- Safe handling of `asset_types` and optional `check_prerequisites`.
- Front scripts adjusted for GLPI 11 (no `includes.php`, error handling).

## Original plugin

Based on [yllen/behaviors](https://github.com/yllen/behaviors).  
For the official plugin (GLPI 10.x), see the [original repository](https://github.com/yllen/behaviors).
