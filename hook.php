<?php
/**
 -------------------------------------------------------------------------

 LICENSE

 This file is part of Behaviors plugin for GLPI.

 Behaviors is free software: you can redistribute it and/or modify
 it under the terms of the GNU Affero General Public License as published by
 the Free Software Foundation, either version 3 of the License, or
 (at your option) any later version.

 Behaviors is distributed in the hope that it will be useful,
 but WITHOUT ANY WARRANTY; without even the implied warranty of
 MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 GNU Affero General Public License for more details.

 You should have received a copy of the GNU Affero General Public License
 along with Behaviors. If not, see <http://www.gnu.org/licenses/>.

 @package   behaviors
 @author    Remi Collet, Nelly Mahu-Lasson
 @copyright Copyright (c) 2010-2022 Behaviors plugin team
 @license   AGPL License 3.0 or (at your option) any later version
            http://www.gnu.org/licenses/agpl-3.0-standalone.html
 @link      https://forge.glpi-project.org/projects/behaviors
 @link      http://www.glpi-project.org/
 @since     2010

 --------------------------------------------------------------------------
 */


function plugin_behaviors_install() {
   try {
      $migration = new Migration(270);

      // No autoload when plugin is not activated
      require_once(__DIR__ . '/inc/config.class.php');
      PluginBehaviorsConfig::install($migration);

      $migration->executeMigration();

      return true;
   } catch (Throwable $e) {
      if (class_exists('Toolbox') && method_exists('Toolbox', 'logError')) {
         Toolbox::logError('Behaviors plugin install failed: ' . $e->getMessage());
      }
      if (class_exists('Session') && method_exists('Session', 'addMessageAfterRedirect')) {
         Session::addMessageAfterRedirect(
            'Behaviors plugin install failed: ' . $e->getMessage(),
            true,
            ERROR
         );
      }
      return false;
   }
}


function plugin_behaviors_uninstall() {

   // No autoload when plugin is not activated
   require __DIR__ . '/inc/config.class.php';

   $migration = new Migration(270);

   PluginBehaviorsConfig::uninstall($migration);

   $migration->executeMigration();

   return true;
}
