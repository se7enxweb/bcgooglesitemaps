<?php /* #?ini charset="utf-8"?

# Every setting here is commented out and shows its default (classes/bcgooglesitemapssettings.php). Set your own values in
# settings/override/ or settings/siteaccess/<name>/: an active line here would replace those of a siteaccess wherever
# the settings of an extension are read after the siteaccess.
[BCGoogleSitemapSettings]
# Content subtree NodeID to include in sitemap content
#SitemapRootNodeID=2
# Sitemap link default protocol
#Protocol=https
# Sitemap XML file name prefix
#Filename=sitemap
# Sitemap XML file name suffix
#Filesuffix=.xml
# Sitemap output directory path. Path to save sitemap into.
# Default is empty which causes code to use site.ini:[FileSettings] VarDir path
# Path is relative to the eZ Publish root directory
#Path=

[SitemapSettings]
# Pages to list although they are no content node (a module view behind a URL alias, an extension's landing page).
# The cronjobs generate and generatemultilingual add them after the content nodes, once each, without <lastmod>.
# A path of the site (with or without the leading slash) is put after Protocol and the siteaccess SiteURL, as the
# content nodes are; a full http(s) address is listed as it is. There is no "ExtraURLs[]" line here on purpose: an
# empty one would reset a list given in a siteaccess whenever extension settings are read after the siteaccess.
#ExtraURLs[]
#ExtraURLs[]=domains
#ExtraURLs[]=/domains/transfer
#ExtraURLs[]=https://www.example.com/landing
# The address a siteaccess' sitemap names its pages under, when visitors reach the siteaccess under another one than
# its site.ini [SiteSettings] SiteURL. Without the protocol; the key is the name of the siteaccess.
#SiteURLs[]
#SiteURLs[blog]=blog.example.com

[SiteAccessSettings]
# Specify every siteaccess a separate sitemap shall be created for.
# If no siteaccessarray is given, the default siteaccess will be used for generation.
# If using the generatemultilingual cronjob then this setting is a list of siteaccesses / languages to include in a single sitemap.
# SiteAccessArray[]
# SiteAccessArray[]=de
# SiteAccessArray[]=en

[Classes]
# Specify include or exclude of objects of classes listed in ClassFilterArray
#ClassFilterType=exclude

# Specify object classes to include or exclude from sitemap
#ClassFilterArray[]
#ClassFilterArray[]=folder
#ClassFilterArray[]=article
#ClassFilterArray[]=image
#ClassFilterArray[]=forum
#ClassFilterArray[]=...

[NodeSettings]
# Set this setting to false to include only main node of content objects in sitemap
# Set this setting to true to include all nodes of content object in sitemap
#Main_Node_Only=false
#ExcludeNodes=disabled
# Add parent nodeIDs to exclude content tree results from sitemap
#ExcludedNodeIDs[]
#ExcludedNodeIDs[]=341

*/ ?>
