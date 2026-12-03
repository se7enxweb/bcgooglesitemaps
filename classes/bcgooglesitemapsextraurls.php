<?php
/**
 * File containing the bcGoogleSitemapsExtraURLs class
 *
 * The addresses of bcgooglesitemaps.ini [SitemapSettings] ExtraURLs[]: pages a sitemap lists although they are no
 * content node (a module view behind a URL alias, a landing page of an extension). The cronjobs generate and
 * generatemultilingual add them after the nodes of the content tree, once each, with no <lastmod> (the sitemap
 * protocol makes it optional, and a page outside the content tree has no modification date to give).
 *
 * An entry is either a path of the site, written with or without the leading slash ("domains/transfer",
 * "/domains/transfer"), which is put after the protocol and site URL the cronjob uses for the content nodes, or a full
 * http(s) address, which is listed as it is. Empty entries and other schemes are left out.
 *
 * @copyright Copyright (C) 1998 - 2026 Exponential Foundation and 7x; All rights reserved.
 * @license http://www.gnu.org/licenses/gpl-2.0.txt GNU General Public License v2 (or Later Version)
 * @package bcgooglesitemaps
 */

class bcGoogleSitemapsExtraURLs
{
    /**
     * The settings group and name of the list
     */
    const GROUP = 'SitemapSettings';
    const NAME = 'ExtraURLs';

    /**
     * The entries of an INI instance of bcgooglesitemaps.ini, made full addresses.
     *
     * @param eZINI $ini
     * @param string $protocol e.g. "https"
     * @param string $siteURL the site URL of the siteaccess, e.g. "se7enx.com" or "se7enx.com/"
     * @return string[]
     */
    public static function fromINI( $ini, $protocol, $siteURL )
    {
        if ( !$ini->hasVariable( self::GROUP, self::NAME ) )
            return array();
        return self::resolve( (array)$ini->variable( self::GROUP, self::NAME ), $protocol, $siteURL );
    }

    /**
     * The entries made full addresses, in their order, each once. No kernel or database needed.
     *
     * @param array $entries
     * @param string $protocol
     * @param string $siteURL
     * @return string[]
     */
    public static function resolve( array $entries, $protocol, $siteURL )
    {
        $base = $protocol . '://' . rtrim( (string)$siteURL, '/' ) . '/';
        $out = array();
        foreach ( $entries as $entry )
        {
            $entry = trim( (string)$entry );
            if ( $entry === '' )
                continue;
            if ( preg_match( '#^[a-z][a-z0-9+.-]*:#i', $entry ) )
            {
                if ( !preg_match( '#^https?://[^/\s]+#i', $entry ) )
                    continue;
                $url = $entry;
            }
            else
            {
                $url = $base . ltrim( $entry, '/' );
            }
            if ( !in_array( $url, $out, true ) )
                $out[] = $url;
        }
        return $out;
    }

    /**
     * Appends a <url><loc> element for each address the document does not list yet.
     *
     * @param DOMDocument $dom
     * @param DOMElement $root the <urlset> element
     * @param string[] $urls
     * @return int the number of addresses added
     */
    public static function append( DOMDocument $dom, DOMElement $root, array $urls )
    {
        $known = array();
        foreach ( $root->getElementsByTagName( 'loc' ) as $loc )
            $known[$loc->textContent] = true;
        $added = 0;
        foreach ( $urls as $url )
        {
            if ( isset( $known[$url] ) )
                continue;
            $node = $root->appendChild( $dom->createElement( 'url' ) );
            $loc = $node->appendChild( $dom->createElement( 'loc' ) );
            $loc->appendChild( $dom->createTextNode( $url ) );
            $known[$url] = true;
            $added++;
        }
        return $added;
    }
}

?>
