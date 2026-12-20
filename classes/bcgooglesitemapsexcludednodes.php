<?php
/**
 * File containing the bcGoogleSitemapsExcludedNodes class
 *
 * The subtrees of bcgooglesitemaps.ini [NodeSettings] ExcludedNodeIDs[], left out of the sitemap when
 * ExcludeNodes=enabled: each node ID, and every node below it. The cronjobs generate and generatemultilingual both ask
 * excludes() for each node of the content tree.
 *
 * A node is below an excluded node when the excluded node ID is one of the IDs of its path string (/1/2/341/400/). The
 * IDs were joined without a separator and looked for as text, so one ID worked by chance and several excluded nothing,
 * an ID matched the digits of other IDs (23 in /1/2/233/), and an empty list excluded every node.
 *
 * @copyright Copyright (C) 1998 - 2026 Exponential Foundation and 7x; All rights reserved.
 * @license http://www.gnu.org/licenses/gpl-2.0.txt GNU General Public License v2 (or Later Version)
 * @package bcgooglesitemaps
 */

class bcGoogleSitemapsExcludedNodes
{
    const GROUP = 'NodeSettings';

    /**
     * The excluded node IDs of the settings: none when ExcludeNodes is not enabled.
     *
     * @param eZINI $ini bcgooglesitemaps.ini
     * @return int[]
     */
    public static function fromINI( $ini )
    {
        if ( !$ini->hasVariable( self::GROUP, 'ExcludeNodes' ) || $ini->variable( self::GROUP, 'ExcludeNodes' ) !== 'enabled'
             || !$ini->hasVariable( self::GROUP, 'ExcludedNodeIDs' ) )
            return array();
        return self::nodeIDs( (array)$ini->variable( self::GROUP, 'ExcludedNodeIDs' ) );
    }

    /**
     * The positive integer IDs of a list, each once. No kernel or database needed.
     *
     * @param array $entries
     * @return int[]
     */
    public static function nodeIDs( array $entries )
    {
        $nodeIDs = array();
        foreach ( $entries as $entry )
        {
            $entry = trim( (string)$entry );
            if ( ctype_digit( $entry ) && (int)$entry > 0 )
                $nodeIDs[(int)$entry] = (int)$entry;
        }
        return array_values( $nodeIDs );
    }

    /**
     * Whether a node is left out: it is one of the excluded nodes, or one of them is in its path string.
     *
     * @param int[] $excludedNodeIDs
     * @param int|string $nodeID
     * @param string $pathString e.g. /1/2/341/400/
     * @return bool
     */
    public static function excludes( array $excludedNodeIDs, $nodeID, $pathString )
    {
        if ( !$excludedNodeIDs )
            return false;
        $pathNodeIDs = array_map( 'intval', array_filter( explode( '/', (string)$pathString ), 'strlen' ) );
        $pathNodeIDs[] = (int)$nodeID;
        return (bool)array_intersect( $pathNodeIDs, $excludedNodeIDs );
    }
}
