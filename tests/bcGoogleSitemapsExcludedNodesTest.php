<?php
/**
 * [NodeSettings] ExcludedNodeIDs[]: with ExcludeNodes=enabled, each listed node and its subtree are left out of the
 * sitemap, by both cronjobs. Runs without a kernel or a database:
 *
 *   php vendor/bin/phpunit extension/bcgooglesitemaps/tests/bcGoogleSitemapsExcludedNodesTest.php
 *
 *  SE-01 - Several IDs each exclude their node and its subtree (they were joined without a separator)
 *  SE-02 - An ID never matches the digits of another ID (23 does not exclude /1/2/233/)
 *  SE-03 - An empty list excludes nothing (it excluded every node)
 *  SE-04 - Only positive integer IDs are read, each once
 *  SE-05 - Both cronjobs use the class, generatemultilingual included
 *
 * @copyright Copyright (C) 1998 - 2026 Exponential Foundation and 7x; All rights reserved.
 * @license For full copyright and license information view LICENSE file distributed with this source code.
 * @package tests
 */

use PHPUnit\Framework\TestCase;

require_once dirname( __DIR__ ) . '/classes/bcgooglesitemapsexcludednodes.php';

class bcGoogleSitemapsExcludedNodesTest extends TestCase
{
    /** SE-01 */
    public function testSeveralIDsExcludeTheirSubtrees()
    {
        $excluded = array( 341, 58 );
        $this->assertTrue( bcGoogleSitemapsExcludedNodes::excludes( $excluded, 341, '/1/2/341/' ) );
        $this->assertTrue( bcGoogleSitemapsExcludedNodes::excludes( $excluded, 400, '/1/2/341/400/' ) );
        $this->assertTrue( bcGoogleSitemapsExcludedNodes::excludes( $excluded, 60, '/1/2/58/60/' ) );
        $this->assertFalse( bcGoogleSitemapsExcludedNodes::excludes( $excluded, 61, '/1/2/61/' ) );
    }

    /** SE-02 */
    public function testAnIDNeverMatchesDigitsOfAnother()
    {
        $this->assertFalse( bcGoogleSitemapsExcludedNodes::excludes( array( 23 ), 233, '/1/2/233/' ) );
        $this->assertFalse( bcGoogleSitemapsExcludedNodes::excludes( array( 23 ), 1234, '/1/2/1234/' ) );
    }

    /** SE-03 */
    public function testAnEmptyListExcludesNothing()
    {
        $this->assertFalse( bcGoogleSitemapsExcludedNodes::excludes( array(), 2, '/1/2/' ) );
    }

    /** SE-04 */
    public function testOnlyPositiveIntegerIDs()
    {
        $this->assertSame( array( 341, 58 ), bcGoogleSitemapsExcludedNodes::nodeIDs( array( '341', ' 58 ', '', '0', '-3', 'abc', '341', '5.5' ) ) );
    }

    /** SE-05 */
    public function testBothCronjobsUseTheClass()
    {
        foreach ( array( 'generate.php', 'generatemultilingual.php' ) as $file )
        {
            $source = file_get_contents( dirname( __DIR__ ) . '/classes/runnable/cronjobs/' . $file );
            $this->assertStringContainsString( 'bcGoogleSitemapsExcludedNodes::fromINI(', $source, $file );
            $this->assertStringContainsString( 'bcGoogleSitemapsExcludedNodes::excludes(', $source, $file );
            $this->assertStringNotContainsString( 'implode( $excludeNodeIDs )', $source, $file );
        }
    }
}
