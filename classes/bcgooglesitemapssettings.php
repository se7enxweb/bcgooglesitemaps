<?php
/**
 * File containing the bcGoogleSitemapsSettings class
 *
 * The settings of bcgooglesitemaps.ini with the package's defaults. The defaults are here and not as active lines in
 * settings/bcgooglesitemaps.ini.append.php: where the settings of an extension are read after those of the siteaccess,
 * an active line there replaces the siteaccess' own value, and an empty list ("ClassFilterArray[]") clears its list.
 *
 * @copyright Copyright (C) 1998 - 2026 Exponential Foundation and 7x; All rights reserved.
 * @license http://www.gnu.org/licenses/gpl-2.0.txt GNU General Public License v2 (or Later Version)
 * @package bcgooglesitemaps
 */

class bcGoogleSitemapsSettings
{
    const DEFAULTS = array(
        'BCGoogleSitemapSettings' => array( 'SitemapRootNodeID' => '2', 'Protocol' => 'https', 'Filename' => 'sitemap',
                                            'Filesuffix' => '.xml', 'Path' => '' ),
        'Classes' => array( 'ClassFilterType' => 'exclude', 'ClassFilterArray' => array() ) );

    /**
     * A setting's value, or the package's default when no settings file names it.
     *
     * @param eZINI $ini bcgooglesitemaps.ini
     * @param string $group
     * @param string $name
     * @return string|array
     */
    public static function value( $ini, $group, $name )
    {
        return $ini->hasVariable( $group, $name ) ? $ini->variable( $group, $name ) : self::DEFAULTS[$group][$name];
    }
}
