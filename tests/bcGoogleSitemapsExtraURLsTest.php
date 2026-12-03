<?php
/**
 * [SitemapSettings] ExtraURLs[]: pages that are no content node are listed in the sitemap the cronjobs write.
 * Runs without a kernel or a database:
 *
 *   php vendor/bin/phpunit extension/bcgooglesitemaps/tests/bcGoogleSitemapsExtraURLsTest.php
 *
 *  SX-01 - A site path, with or without the leading slash, goes after the protocol and the site URL
 *  SX-02 - A full http(s) address is kept as it is; other schemes and empty entries are left out
 *  SX-03 - Each address once, in the order given
 *  SX-04 - append() adds a <url><loc> for each address not listed yet, without <lastmod>
 *  SX-05 - Both cronjobs add the list before they write the file
 *  SX-06 - The extension's own settings never reset the list (no uncommented "ExtraURLs[]" line)
 *
 * @copyright Copyright (C) 1998 - 2026 Exponential Foundation and 7x; All rights reserved.
 * @license For full copyright and license information view LICENSE file distributed with this source code.
 * @package tests
 */

use PHPUnit\Framework\TestCase;

require_once dirname( __DIR__ ) . '/classes/bcgooglesitemapsextraurls.php';

class bcGoogleSitemapsExtraURLsTest extends TestCase
{
    /** SX-01 */
    public function testSitePathsGoAfterProtocolAndSiteURL()
    {
        $this->assertSame(
            array( 'https://se7enx.com/domains', 'https://se7enx.com/domains/transfer' ),
            bcGoogleSitemapsExtraURLs::resolve( array( 'domains', '/domains/transfer' ), 'https', 'se7enx.com/' )
        );
        $this->assertSame(
            array( 'https://se7enx.com/domains' ),
            bcGoogleSitemapsExtraURLs::resolve( array( 'domains' ), 'https', 'se7enx.com' )
        );
    }

    /** SX-02 */
    public function testFullAddressesKeptOtherSchemesLeftOut()
    {
        $this->assertSame(
            array( 'https://www.example.com/landing', 'http://example.org/' ),
            bcGoogleSitemapsExtraURLs::resolve( array( 'https://www.example.com/landing', '', '  ', 'mailto:info@example.com', 'javascript:void(0)', 'http://example.org/' ), 'https', 'se7enx.com' )
        );
    }

    /** SX-03 */
    public function testEachAddressOnce()
    {
        $this->assertSame(
            array( 'https://se7enx.com/domains', 'https://se7enx.com/x' ),
            bcGoogleSitemapsExtraURLs::resolve( array( 'domains', '/domains', 'x', 'https://se7enx.com/domains' ), 'https', 'se7enx.com' )
        );
    }

    /** SX-04 */
    public function testAppendSkipsListedAddresses()
    {
        $dom = new DOMDocument( '1.0', 'UTF-8' );
        $root = $dom->appendChild( $dom->createElement( 'urlset' ) );
        $url = $root->appendChild( $dom->createElement( 'url' ) );
        $url->appendChild( $dom->createElement( 'loc' ) )->appendChild( $dom->createTextNode( 'https://se7enx.com/domains' ) );

        $added = bcGoogleSitemapsExtraURLs::append( $dom, $root, array( 'https://se7enx.com/domains', 'https://se7enx.com/domains/transfer' ) );

        $this->assertSame( 1, $added );
        $locs = array();
        foreach ( $root->getElementsByTagName( 'loc' ) as $loc )
            $locs[] = $loc->textContent;
        $this->assertSame( array( 'https://se7enx.com/domains', 'https://se7enx.com/domains/transfer' ), $locs );
        $this->assertSame( 0, $root->getElementsByTagName( 'lastmod' )->length );
    }

    /** SX-06 */
    public function testDefaultSettingsNeverResetTheList()
    {
        $source = (string)file_get_contents( dirname( __DIR__ ) . '/settings/bcgooglesitemaps.ini.append.php' );
        $this->assertSame( 0, preg_match( '/^ExtraURLs\[\]/m', $source ) );
    }

    /** SX-05 */
    public function testBothCronjobsAddTheList()
    {
        foreach ( array( 'generate.php', 'generatemultilingual.php' ) as $file )
        {
            $source = (string)file_get_contents( dirname( __DIR__ ) . '/classes/runnable/cronjobs/' . $file );
            $append = strpos( $source, 'bcGoogleSitemapsExtraURLs::append(' );
            $this->assertNotFalse( $append, $file );
            $this->assertGreaterThan( $append, strpos( $source, '$dom->save(' ), $file );
        }
    }
}
