<?php
/**
 * File containing the bcGoogleSitemapsSettingsTest class
 *
 * @copyright Copyright (C) 1998 - 2026 Exponential Foundation and 7x; All rights reserved.
 * @license For full copyright and license information view LICENSE file distributed with this source code.
 * @package tests
 */

use PHPUnit\Framework\TestCase;

require_once dirname( __DIR__ ) . '/classes/bcgooglesitemapssettings.php';
require_once dirname( __DIR__ ) . '/classes/bcgooglesitemapsexcludednodes.php';

class bcGoogleSitemapsSettingsTest extends TestCase
{
    /** ST-01: the package's settings file is read last on some installations, so it must set nothing itself */
    public function testThePackagesFileReplacesNoSettingOfASite()
    {
        $file = file( dirname( __DIR__ ) . '/settings/bcgooglesitemaps.ini.append.php', FILE_IGNORE_NEW_LINES );
        $active = preg_grep( '/^\s*[A-Za-z_]+(\[[^\]]*\])?=|^\s*[A-Za-z_]+\[\]\s*$/', $file );
        $this->assertSame( array(), array_values( $active ) );
    }

    /** ST-03: [NodeSettings] without any active line means what the file set until now: nothing is excluded */
    public function testNoNodeSettingsMeanNoExcludedNode()
    {
        $ini = new class { public $v = array(); function hasVariable( $g, $n ) { return isset( $this->v[$g][$n] ); }
            function variable( $g, $n ) { throw new LogicException( "$n read without asking for it" ); } };
        $this->assertSame( array(), bcGoogleSitemapsExcludedNodes::fromINI( $ini ) );
        $old = new class { public $v = array( 'NodeSettings' => array( 'ExcludeNodes' => 'disabled', 'ExcludedNodeIDs' => array() ) );
            function hasVariable( $g, $n ) { return isset( $this->v[$g][$n] ); } function variable( $g, $n ) { return $this->v[$g][$n]; } };
        $this->assertSame( bcGoogleSitemapsExcludedNodes::fromINI( $old ), bcGoogleSitemapsExcludedNodes::fromINI( $ini ) );
    }

    /** ST-02 */
    public function testASettingOfTheSiteWinsAndAMissingOneHasItsDefault()
    {
        $ini = new class { public $v = array( 'BCGoogleSitemapSettings' => array( 'SitemapRootNodeID' => '63' ), 'Classes' => array( 'ClassFilterArray' => array( 'comment' ) ) );
            function hasVariable( $g, $n ) { return isset( $this->v[$g][$n] ); }
            function variable( $g, $n ) { return $this->v[$g][$n]; } };
        $this->assertSame( '63', bcGoogleSitemapsSettings::value( $ini, 'BCGoogleSitemapSettings', 'SitemapRootNodeID' ) );
        $this->assertSame( array( 'comment' ), bcGoogleSitemapsSettings::value( $ini, 'Classes', 'ClassFilterArray' ) );
        $this->assertSame( 'exclude', bcGoogleSitemapsSettings::value( $ini, 'Classes', 'ClassFilterType' ) );
        $this->assertSame( 'sitemap', bcGoogleSitemapsSettings::value( $ini, 'BCGoogleSitemapSettings', 'Filename' ) );
        $ini->v = array();
        $this->assertSame( '2', bcGoogleSitemapsSettings::value( $ini, 'BCGoogleSitemapSettings', 'SitemapRootNodeID' ) );
        $this->assertSame( array(), bcGoogleSitemapsSettings::value( $ini, 'Classes', 'ClassFilterArray' ) );
    }

    /** ST-04: another address for the sitemap only; without the setting the siteaccess' own SiteURL, as before */
    public function testTheSitemapsAddressCanDifferFromSiteURL()
    {
        $ini = new class { public $v = array(); function hasVariable( $g, $n ) { return isset( $this->v[$g][$n] ); }
            function variable( $g, $n ) { return $this->v[$g][$n]; } };
        $this->assertSame( 'www.example.com/', bcGoogleSitemapsSettings::siteURL( $ini, 'blog', 'www.example.com' ) );
        $this->assertSame( 'www.example.com/en/', bcGoogleSitemapsSettings::siteURL( $ini, 'blog', 'www.example.com/en/' ) );
        $ini->v = array( 'SitemapSettings' => array( 'SiteURLs' => array( 'blog' => 'blog.example.com', 'empty' => '' ) ) );
        $this->assertSame( 'blog.example.com/', bcGoogleSitemapsSettings::siteURL( $ini, 'blog', 'www.example.com' ) );
        $this->assertSame( 'www.example.com/', bcGoogleSitemapsSettings::siteURL( $ini, 'news', 'www.example.com' ) );
        $this->assertSame( 'www.example.com/', bcGoogleSitemapsSettings::siteURL( $ini, 'empty', 'www.example.com' ) );
    }
}
