# Mixed Media Justified Gallery for Elementor

[![WordPress Tested](https://img.shields.io/badge/WordPress-5.8%20to%206.7+-blue.svg)](https://wordpress.org)
[![Elementor Compatible](https://img.shields.io/badge/Elementor-3.0%20to%203.25+-red.svg)](https://elementor.com)
[![PHP Compatible](https://img.shields.io/badge/PHP-7.4%20to%208.4+-indigo.svg)](https://php.net)
[![License](https://img.shields.io/badge/License-GPLv2-green.svg)](http://www.gnu.org/licenses/gpl-2.0.html)

A modern, production-ready editorial & portfolio gallery widget for Elementor. Seamlessly combine high-resolution photos, self-hosted MP4/WebM videos, YouTube, and Vimeo in a balanced, responsive 5-column layout with 0% black bars and native lightbox support.

---

## Table of Contents

1. [Overview & Features](#overview--features)
2. [Plugin Architecture & File Structure](#plugin-architecture--file-structure)
3. [Requirements](#requirements)
4. [Installation & Setup](#installation--setup)
5. [Widget Controls & Configuration](#widget-controls--configuration)
6. [Future Development & Updates Guide](#future-development--updates-guide)
7. [Coding Standards & Best Practices](#coding-standards--best-practices)
8. [Changelog & Versioning](#changelog--versioning)
9. [Author & License](#author--license)

---

## Overview & Features

- **5-Column Responsive Layout**: 5 columns default on desktop/large screens (>=1180px), 4 columns on medium screens, 2 columns on tablets, and 1 column on mobile.
- **Mixed Media in One Stream**: Mix standard photography (JPG, WebP, PNG, GIF), self-hosted videos (MP4, WebM), YouTube videos (4K/HD), and Vimeo streams in any order.
- **Zero Black Bars on Videos**: Media cards scale to their true aspect ratios (16:9, 9:16 Shorts/Reels, 1:1, 4:5, 2:3) with zero letterboxing.
- **Smart IntersectionObserver**: Automatically pauses background videos when scrolled out of view to save device memory, CPU, and mobile battery.
- **Vanilla JavaScript Lightbox**: Zero jQuery dependency. Includes keyboard navigation (Arrow keys, Escape), touch swipe, caption displays, and media indicators.
- **SEO & Schema.org**: Generates semantic JSON-LD `ImageGallery` and `VideoObject` structured microdata for rich search engine snippets.
- **Cache & CDN Ready**: 100% compatible with WP Rocket, LiteSpeed Cache, Autoptimize, SG Optimizer, Cloudflare, and Redis/Memcached object caching.

---

## Plugin Architecture & File Structure

```text
mixed-media-justified-gallery/
├── mixed-media-justified-gallery.php   # Main bootstrap & dependency validator
├── readme.txt                          # WordPress.org standard metadata & changelog
├── README.md                           # GitHub developer documentation & update guide
├── includes/
│   ├── class-plugin.php                # Core plugin lifecycle, hooks, and assets manager
│   ├── class-schema-generator.php      # Schema.org JSON-LD microdata builder
│   └── widgets/
│       └── class-gallery-widget.php    # Elementor widget controls, rendering & sanitization
└── assets/
    ├── css/
    │   ├── mmjg-frontend.css           # Frontend styles, responsive grid, and typography
    │   └── mmjg-lightbox.css           # Modal lightbox, controls, and animations
    └── js/
        ├── mmjg-frontend.js            # Grid calculation, ResizeObserver, and autoplay controller
        └── mmjg-lightbox.js            # Lightbox modal engine and touch/keyboard handlers
```

---

## Requirements

| Environment Component | Minimum Version                                                              | Recommended Version   |
| :-------------------- | :--------------------------------------------------------------------------- | :-------------------- |
| **WordPress**         | 5.8                                                                          | 6.4 – 6.7+            |
| **PHP**               | 7.4                                                                          | 8.1, 8.2, 8.3, or 8.4 |
| **Elementor**         | 3.0.0 (Free or Pro)                                                          | 3.20.0+               |
| **Browser Support**   | Modern Evergreen (Chrome, Safari, Firefox, Edge, iOS Safari, Android Chrome) | Latest                |

---

## Installation & Setup

### Option A: Upload via WordPress Admin

1. Download `mixed-media-justified-gallery.zip`.
2. In WordPress Admin, navigate to **Plugins** → **Add New** → **Upload Plugin**.
3. Select the zip file and click **Install Now**.
4. Click **Activate Plugin**.

### Option B: Manual FTP / SFTP Installation

1. Unzip `mixed-media-justified-gallery.zip`.
2. Upload the `mixed-media-justified-gallery` folder into your `/wp-content/plugins/` directory.
3. In WordPress Admin, navigate to **Plugins** → **Installed Plugins** and click **Activate**.

---

## Widget Controls & Configuration

When editing any page with Elementor, find the **"Mixed Media Justified Gallery"** widget under the General or Pro category.

### 1. Content Tab

- **Media Items Repeater**:
  - `Media Type`: Image, Self-Hosted Video, YouTube, or Vimeo.
  - `Image / Poster URL`: High-resolution source image or video poster fallback.
  - `Video URL / ID`: MP4 source link, YouTube URL/ID, or Vimeo URL/ID.
  - `Title & Caption`: Text displayed on card hover or bottom overlay.
  - `Custom Aspect Ratio`: 16:9, 1:1, 4:5, 2:3, 3:2, or Native.
  - `Lightbox Enable`: Toggle modal preview for individual items.
- **Grid Layout Settings**:
  - `Desktop Columns`: 1 to 8 columns (Default: **5**).
  - `Tablet Columns`: 1 to 4 columns (Default: **2**).
  - `Mobile Columns`: 1 to 3 columns (Default: **1**).
  - `Horizontal & Vertical Gap`: Pixel distance between gallery items (Default: 12px).
- **Video Playback Settings**:
  - `Autoplay`: Enable background muted playback when visible.
  - `Loop`: Continuously loop short clips.
  - `Muted`: Required for mobile autoplay compliance.
  - `Pause Out of View`: IntersectionObserver battery-saving trigger.
  - `Play on Hover`: Only play when desktop mouse cursor hovers over card.

### 2. Style Tab

- **Card Styling**: Border radius (0px to 40px), box shadow, hover lift animations.
- **Overlay & Captions**: Glassmorphic blur, gradient backgrounds, font typography, alignment, and hover transitions.
- **Lightbox Styles**: Backdrop blur intensity, icon accent colors, and caption positioning.

---

## Future Development & Updates Guide

When developing future updates or custom extensions, follow this step-by-step checklist:

### 1. Updating Widget Controls (`class-gallery-widget.php`)

- Always register controls using Elementor's official `\Elementor\Controls_Manager` constants.
- Include responsive capabilities by utilizing `add_responsive_control()` instead of `add_control()` for layout dimensions.
- Sanitize and escape all input settings in `render()` using `sanitize_text_field()`, `esc_url()`, and `intval()`.

### 2. Frontend JavaScript Lifecycle (`mmjg-frontend.js`)

- Ensure the gallery destroys prior instances when updated inside the Elementor Live Editor:
  ```javascript
  if (
    container.mmjgInstance &&
    typeof container.mmjgInstance.destroy === "function"
  ) {
    container.mmjgInstance.destroy();
  }
  container.mmjgInstance = new MixedMediaJustifiedGallery(container);
  ```
- Always disconnect `ResizeObserver` and `IntersectionObserver` in the `destroy()` method to prevent browser memory leaks.

### 3. Adding New Media Embed Types (e.g., TikTok, Instagram Reels)

1. Add new media type choice to the repeater control in `class-gallery-widget.php`.
2. Update regex parser in `class-gallery-widget.php` to extract ID or embed URL.
3. Update `class-schema-generator.php` to output appropriate `VideoObject` metadata.
4. Add embed iframe renderer in `mmjg-lightbox.js`.

---

## Coding Standards & Best Practices

1. **Security First**:
   - Every `.php` file must check `if ( ! defined( 'ABSPATH' ) ) exit;` as the first instruction.
   - Escape on output: `esc_url()`, `esc_attr()`, `esc_html()`, `wp_kses_post()`.
   - Pass configuration to JS using `wp_json_encode()` inside `data-settings` attributes.

2. **PHP 8.x Type Safety**:
   - Use null-coalescing operators (`$settings['key'] ?? 'default'`) instead of direct array index accesses.
   - Explicitly cast integer controls with `intval()`.

3. **Performance Standards**:
   - Never inject inline `<script>` tags; always use `wp_enqueue_script()` with appropriate dependency arrays.
   - Keep scripts under 15KB unminified; avoid bundling bulky third-party libraries.

---

## Changelog & Versioning

### Version 1.2.0

- **Added**: 5-column responsive masonry layout default on desktop screens (>=1180px).
- **Added**: Elementor Live Editor instance teardown and observer cleanup on widget update.
- **Improved**: Full compatibility with PHP 8.1–8.4, WordPress 6.7+, and Elementor 3.25+.
- **Improved**: Enhanced Lightbox item index mapping for mixed media sequences.

### Version 1.1.0

- **Added**: YouTube (4K) and Vimeo direct URL and ID embed support.
- **Added**: Schema.org `ImageGallery` and `VideoObject` JSON-LD generator.
- **Added**: Keyboard navigation (Left/Right arrows, Escape) in Lightbox modal.

### Version 1.0.0

- Initial production release with mixed image and self-hosted MP4/WebM video support.

---

## Author & License

- **Author**: Dipto Nath
- **Website**: [diptonath.com](https://diptonath.com)
- **License**: GNU General Public License v2 or later ([GPLv2+](http://www.gnu.org/licenses/gpl-2.0.html))
