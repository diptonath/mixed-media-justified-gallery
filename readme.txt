=== Mixed Media Justified Gallery for Elementor ===
Contributors: diptonath
Donate link: https://diptonath.com
Tags: elementor, gallery, masonry, video gallery, youtube, vimeo, portfolio, responsive gallery
Requires at least: 5.8
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.2.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

A modern, production-ready editorial & portfolio masonry gallery widget for Elementor supporting mixed images, self-hosted MP4/WebM videos, YouTube, and Vimeo in 5 columns on large screens.

Author: Dipto Nath (https://diptonath.com)

== Description ==

**Mixed Media Justified Gallery for Elementor** solves a major limitation of standard WordPress galleries by allowing photographers, filmmakers, design agencies, and content creators to mix high-resolution photography and video within the exact same balanced masonry layout without awkward cropping or uneven columns.

### Key Highlights

* **5-Column Responsive Masonry Layout**: 5 columns on desktop displays, 2 columns on tablets, and 1 column on mobile devices with zero black bars on 16:9 videos.
* **Mixed Media Support**: Combine JPG, PNG, WebP, GIF, self-hosted MP4/WebM, YouTube (4K), and Vimeo (HDR) in any chosen sequence.
* **Smart Video Performance**: IntersectionObserver automatically pauses off-screen videos to save device CPU, memory, and battery.
* **SEO & Core Web Vitals**: Native lazy-loading and Schema.org JSON-LD microdata for rich search engine snippets.
* **Cache & Speed Optimization**: 100% compatible with WP Rocket, LiteSpeed Cache, Autoptimize, SG Optimizer, Cloudflare, and W3 Total Cache.
* **Zero jQuery Dependencies**: Lightweight vanilla JavaScript (<10KB minified).
* **Built-in Standalone Lightbox**: High-definition modal player for images, self-hosted videos, YouTube, and Vimeo with full keyboard shortcuts (Esc, Left/Right arrows).

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/mixed-media-justified-gallery` directory, or install the plugin directly through the WordPress plugins screen.
2. Activate the plugin through the 'Plugins' screen in WordPress.
3. Edit any page using Elementor and drag the **"Mixed Media Justified Gallery"** widget onto your page.

== Frequently Asked Questions ==

= Does this require Elementor Pro? =
No. It works 100% with standard free Elementor as well as Elementor Pro.

= Does it support YouTube and Vimeo? =
Yes! You can add YouTube and Vimeo video links or IDs alongside images and self-hosted videos.

= Is it compatible with PHP 8.1, 8.2, 8.3, and 8.4? =
Yes! Built with strict modern PHP type safety, safe null coalescing, and zero deprecated function calls.

= Is it compatible with caching and CDN plugins? =
Yes. There are zero inline scripts. It is fully compatible with WP Rocket, LiteSpeed, Autoptimize, and Fast Velocity Minify.

== Changelog ==

= 1.2.0 =
* Added: 5-column masonry layout default on large screens with full responsiveness for tablet and mobile devices.
* Added: Elementor live editor instance teardown and observer cleanup on widget update.
* Improved: Forward-compatibility with PHP 8.1-8.4, WordPress 6.7+, and Elementor 3.25+.
* Fixed: Lightbox unique item ID binding ensuring accurate 1-to-1 media modal matching.

= 1.1.0 =
* Added: Full YouTube and Vimeo video embedding support.
* Added: Schema.org ImageGallery and VideoObject JSON-LD rich snippet generator.
* Added: Native loading="lazy" and decoding="async" controls.

= 1.0.0 =
* Initial release.
