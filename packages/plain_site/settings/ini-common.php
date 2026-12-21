<?php
/**
 * The common settings of the plain site package.
 *
 * @copyright Copyright (C) 1999-2006 eZ systems as; Copyright (C) 1998 - 2026 Exponential Foundation and 7x; All rights reserved.
 * @license GNU General Public License v2.0 (or any later version)
 */

/**
 * site.ini [ExtensionSettings] ActiveExtensions[]: exp_proxy_purge. Smarty templates need no extension (the kernel's
 * lib/smarty). The setup wizard puts its own default extensions around this list.
 */
function eZSiteCommonINISettings( $parameters )
{
    return array(
        array( 'name' => 'site.ini',
               'settings' => array( 'ExtensionSettings' => array( 'ActiveExtensions' => array( 'exp_proxy_purge' ) ) ) )
    );
}

?>
