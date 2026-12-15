<?php
/**
 * The common settings of the plain site package.
 *
 * @copyright Copyright (C) 1999-2006 eZ systems as; Copyright (C) 1998 - 2026 Exponential Foundation and 7x; All rights reserved.
 * @license GNU General Public License v2.0 (or any later version)
 */

/**
 * site.ini [ExtensionSettings] ActiveExtensions[]: sevenx_smarty, the Smarty extension (the kernel's composer.json
 * requires it). On Exponential 6.0.15 the engine is the kernel's (lib/smarty) and the extension adds no classes. The
 * setup wizard puts its own default extensions around this list.
 */
function eZSiteCommonINISettings( $parameters )
{
    return array(
        array( 'name' => 'site.ini',
               'settings' => array( 'ExtensionSettings' => array( 'ActiveExtensions' => array( 'sevenx_smarty', 'exp_proxy_purge' ) ) ) )
    );
}

?>
