/**
 * Mixed Media Justified Gallery for Elementor - Frontend Engine
 * Version: 1.1.0
 * Zero dependencies (no jQuery required)
 */

(function() {
  'use strict';

  class MixedMediaJustifiedGallery {
    constructor(container) {
      if (container._mmjgInitialized) return;
      container._mmjgInitialized = true;

      this.container = container;
      this.stage = container.querySelector('.mmjg-gallery-stage');
      if (!this.stage) return;

      const rawSettings = container.getAttribute('data-settings');
      this.settings = rawSettings ? JSON.parse(rawSettings) : {};

      this.items = Array.from(container.querySelectorAll('.mmjg-gallery-item'));
      this.itemsData = this.items.map((item, idx) => ({
        element: item,
        index: idx,
        aspectRatio: parseFloat(item.getAttribute('data-aspect-ratio')) || 1.5,
        type: item.getAttribute('data-type') || 'image',
        source: item.getAttribute('data-source') || 'self_hosted',
        mediaUrl: item.getAttribute('data-media-url') || '',
        posterUrl: item.getAttribute('data-poster-url') || '',
        youtubeId: item.getAttribute('data-youtube-id') || '',
        vimeoId: item.getAttribute('data-vimeo-id') || '',
        caption: item.getAttribute('data-caption') || '',
        description: item.getAttribute('data-description') || '',
        lightbox: item.getAttribute('data-lightbox') !== 'false',
      }));

      this.initLayout();
      this.initVideos();
      this.initHoverVideos();
      this.initVimeoThumbnails();
      this.initDelegatedClicks();
    }

    getResponsiveValues() {
      const width = this.container.getBoundingClientRect().width;
      let gapH = this.settings.gapHorizontal !== undefined ? this.settings.gapHorizontal : 12;
      let gapV = this.settings.gapVertical !== undefined ? this.settings.gapVertical : 12;

      if (width < 480) {
        gapH = this.settings.gapHorizontalMobile !== undefined ? this.settings.gapHorizontalMobile : 6;
        gapV = this.settings.gapVerticalMobile !== undefined ? this.settings.gapVerticalMobile : 6;
      } else if (width < 800) {
        gapH = this.settings.gapHorizontalTablet !== undefined ? this.settings.gapHorizontalTablet : 10;
        gapV = this.settings.gapVerticalTablet !== undefined ? this.settings.gapVerticalTablet : 10;
      }

      return { width, gapH, gapV };
    }

    calculateLayout() {
      const { width: containerWidth, gapH, gapV } = this.getResponsiveValues();
      if (containerWidth <= 0 || !this.itemsData.length) return;

      this.stage.innerHTML = '';

      // MASONRY GRID LAYOUT (5 Columns on Large Screens, 0% Black Space)
      let cols = this.settings.masonryColumns || 5;
      if (containerWidth < 480) {
        cols = this.settings.masonryColumnsMobile || 1;
      } else if (containerWidth < 800) {
        cols = this.settings.masonryColumnsTablet || 2;
      } else if (containerWidth < 1180) {
        cols = Math.min(cols, 4);
      }

      const totalGaps = (cols - 1) * gapH;
      const colWidth = Math.max(80, Math.floor((containerWidth - totalGaps) / cols));

      const colDivs = [];
      const colHeights = new Array(cols).fill(0);

      const masonryWrapper = document.createElement('div');
      masonryWrapper.className = 'mmjg-masonry-wrapper';
      masonryWrapper.style.display = 'flex';
      masonryWrapper.style.flexDirection = 'row';
      masonryWrapper.style.alignItems = 'flex-start';
      masonryWrapper.style.gap = gapH + 'px';
      masonryWrapper.style.width = '100%';

      for (let c = 0; c < cols; c++) {
        const col = document.createElement('div');
        col.className = 'mmjg-masonry-column';
        col.style.display = 'flex';
        col.style.flexDirection = 'column';
        col.style.flex = '1';
        col.style.gap = gapV + 'px';
        colDivs.push(col);
        masonryWrapper.appendChild(col);
      }

      this.itemsData.forEach((itemObj) => {
        const itemEl = itemObj.element;
        const estimatedHeight = colWidth / itemObj.aspectRatio;

        // Find shortest column for optimal balance
        let minCol = 0;
        for (let c = 1; c < cols; c++) {
          if (colHeights[c] < colHeights[minCol]) {
            minCol = c;
          }
        }

        itemEl.style.width = '100%';
        itemEl.style.aspectRatio = String(itemObj.aspectRatio);
        itemEl.style.height = 'auto';
        itemEl.style.marginRight = '0px';
        itemEl.style.marginBottom = '0px';

        colDivs[minCol].appendChild(itemEl);
        colHeights[minCol] += estimatedHeight + gapV;
      });

      this.stage.appendChild(masonryWrapper);
      this.initVideos();
    }

    initLayout() {
      this.calculateLayout();

      if (window.ResizeObserver) {
        this.resizeObserver = new ResizeObserver(() => {
          requestAnimationFrame(() => this.calculateLayout());
        });
        this.resizeObserver.observe(this.container);
      } else {
        window.addEventListener('resize', () => this.calculateLayout());
      }
    }

    initVideos() {
      const videos = this.container.querySelectorAll('video');
      videos.forEach((video) => {
        video.muted = true;
        video.defaultMuted = true;
        video.setAttribute('muted', '');
        video.setAttribute('playsinline', '');
        video.setAttribute('webkit-playsinline', '');

        if (this.settings.videoAutoplay && !this.settings.videoPlayOnHover) {
          const playPromise = video.play();
          if (playPromise !== undefined) {
            playPromise.catch(() => {
              const onInteract = () => {
                video.muted = true;
                video.play().catch(() => {});
                document.removeEventListener('click', onInteract);
                document.removeEventListener('touchstart', onInteract);
                document.removeEventListener('scroll', onInteract);
              };
              document.addEventListener('click', onInteract, { once: true });
              document.addEventListener('touchstart', onInteract, { once: true });
              document.addEventListener('scroll', onInteract, { once: true });
            });
          }
        }
      });

      if ('IntersectionObserver' in window) {
        if (this.videoObserver) {
          this.videoObserver.disconnect();
        }

        this.videoObserver = new IntersectionObserver((entries) => {
          entries.forEach((entry) => {
            const video = entry.target;
            if (entry.isIntersecting) {
              if (this.settings.videoAutoplay && !this.settings.videoPlayOnHover) {
                video.muted = true;
                video.play().catch(() => {});
              }
            } else {
              if (this.settings.videoPauseOutOfView !== false) {
                video.pause();
              }
            }
          });
        }, { threshold: 0.15 });

        videos.forEach((v) => this.videoObserver.observe(v));
      }
    }

    initHoverVideos() {
      if (!this.settings.videoPlayOnHover) return;

      this.items.forEach((item) => {
        const type = item.getAttribute('data-type');
        const source = item.getAttribute('data-source');
        const youtubeId = item.getAttribute('data-youtube-id');
        const vimeoId = item.getAttribute('data-vimeo-id');
        const inner = item.querySelector('.mmjg-item-inner');
        if (type !== 'video' || !inner) return;

        let activeIframe = null;

        item.addEventListener('mouseenter', () => {
          if (source === 'self_hosted') {
            const video = item.querySelector('video');
            if (video) {
              video.muted = true;
              video.play().catch(() => {});
            }
          } else if (source === 'youtube' && youtubeId) {
            if (!activeIframe && !inner.querySelector('.mmjg-embed-iframe')) {
              activeIframe = document.createElement('iframe');
              activeIframe.className = 'mmjg-media-element mmjg-embed-iframe mmjg-hover-iframe mmjg-youtube-iframe';
              activeIframe.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(youtubeId) + '?autoplay=1&mute=1&controls=0&loop=1&playlist=' + encodeURIComponent(youtubeId) + '&playsinline=1&rel=0&modestbranding=1&enablejsapi=1';
              activeIframe.allow = 'autoplay; encrypted-media; picture-in-picture';
              activeIframe.tabIndex = -1;
              activeIframe.setAttribute('aria-hidden', 'true');
              inner.appendChild(activeIframe);
            }
          } else if (source === 'vimeo' && vimeoId) {
            if (!activeIframe && !inner.querySelector('.mmjg-embed-iframe')) {
              activeIframe = document.createElement('iframe');
              activeIframe.className = 'mmjg-media-element mmjg-embed-iframe mmjg-hover-iframe mmjg-vimeo-iframe';
              activeIframe.src = 'https://player.vimeo.com/video/' + encodeURIComponent(vimeoId) + '?autoplay=1&muted=1&loop=1&background=1&autopause=0&controls=0';
              activeIframe.allow = 'autoplay; fullscreen; picture-in-picture';
              activeIframe.tabIndex = -1;
              activeIframe.setAttribute('aria-hidden', 'true');
              inner.appendChild(activeIframe);
            }
          }
        });

        item.addEventListener('mouseleave', () => {
          if (source === 'self_hosted') {
            const video = item.querySelector('video');
            if (video) {
              video.pause();
            }
          } else if (activeIframe) {
            activeIframe.remove();
            activeIframe = null;
          }
        });
      });
    }

    initVimeoThumbnails() {
      this.items.forEach((item) => {
        const source = item.getAttribute('data-source');
        const vimeoId = item.getAttribute('data-vimeo-id');
        const inner = item.querySelector('.mmjg-item-inner');
        if (source === 'vimeo' && vimeoId && inner) {
          const existingImg = inner.querySelector('.mmjg-vimeo-poster');
          const currentSrc = existingImg ? (existingImg.getAttribute('src') || '') : '';
          const isPlaceholder = !currentSrc || currentSrc.startsWith('data:image');
          if (isPlaceholder) {
            fetch('https://vimeo.com/api/oembed.json?url=' + encodeURIComponent('https://vimeo.com/' + vimeoId))
              .then((res) => res.json())
              .then((data) => {
                if (data && data.thumbnail_url) {
                  const highRes = data.thumbnail_url.replace(/_d+xd+/, '_1280x720');
                  if (existingImg) {
                    existingImg.src = highRes;
                  } else {
                    const img = document.createElement('img');
                    img.className = 'mmjg-media-element mmjg-video-poster mmjg-vimeo-poster';
                    img.src = highRes;
                    img.alt = item.getAttribute('data-caption') || 'Vimeo Video Preview';
                    inner.insertBefore(img, inner.firstChild);
                  }
                }
              })
              .catch(() => {});
          }
        }
      });
    }

    initDelegatedClicks() {
      this.container.addEventListener('click', (e) => {
        // Direct custom link mask
        if (e.target.closest('.mmjg-direct-link-mask')) {
          return;
        }

        const itemEl = e.target.closest('.mmjg-gallery-item');
        if (!itemEl) return;

        const dataIdx = itemEl.getAttribute('data-index');
        let index = dataIdx !== null ? parseInt(dataIdx, 10) : -1;
        if (isNaN(index) || index < 0) {
          index = this.items.indexOf(itemEl);
        }
        if (index < 0) index = 0;

        const isLightboxEnabled = itemEl.getAttribute('data-lightbox') !== 'false';
        if (!isLightboxEnabled || this.settings.enableLightbox === false) {
          return;
        }

        // Mobile tap behavior
        if (window.innerWidth <= 768 && this.settings.mobileCaptionBehavior === 'tap') {
          if (!itemEl.classList.contains('mmjg-active-mobile')) {
            e.preventDefault();
            this.container.querySelectorAll('.mmjg-gallery-item').forEach((it) => it.classList.remove('mmjg-active-mobile'));
            itemEl.classList.add('mmjg-active-mobile');
            return;
          }
        }

        e.preventDefault();
        e.stopPropagation();

        // Fresh items list for lightbox in current DOM order
        const currentItems = Array.from(this.container.querySelectorAll('.mmjg-gallery-item')).map((el, i) => ({
          element: el,
          index: i,
          type: el.getAttribute('data-type') || 'image',
          source: el.getAttribute('data-source') || 'self_hosted',
          mediaUrl: el.getAttribute('data-media-url') || '',
          posterUrl: el.getAttribute('data-poster-url') || '',
          youtubeId: el.getAttribute('data-youtube-id') || '',
          vimeoId: el.getAttribute('data-vimeo-id') || '',
          caption: el.getAttribute('data-caption') || '',
          description: el.getAttribute('data-description') || '',
          lightbox: el.getAttribute('data-lightbox') !== 'false',
        }));

        const clickedIndex = currentItems.findIndex((obj) => obj.element === itemEl);
        const targetIndex = clickedIndex >= 0 ? clickedIndex : 0;

        window.MMJGLightbox.open(currentItems, targetIndex, this.settings);
      });
    }

    destroy() {
      if (this.resizeObserver) {
        this.resizeObserver.disconnect();
      }
      if (this.videoObserver) {
        this.videoObserver.disconnect();
      }
      this.container._mmjgInitialized = false;
    }
  }

  // ==========================================================================
  // ZERO-DEPENDENCY LIGHTBOX SINGLETON
  // ==========================================================================
  window.MMJGLightbox = {
    currentIndex: 0,
    items: [],
    settings: {},
    modal: null,

    createModal() {
      if (this.modal && document.body.contains(this.modal)) {
        return;
      }

      const existingModal = document.querySelector('.mmjg-lightbox-backdrop');
      if (existingModal) {
        existingModal.remove();
      }

      const modal = document.createElement('div');
      modal.className = 'mmjg-lightbox-backdrop';
      modal.style.display = 'none';
      modal.style.visibility = 'hidden';
      modal.style.pointerEvents = 'none';
      modal.innerHTML = `
        <div class="mmjg-lightbox-counter"></div>
        <button type="button" class="mmjg-lightbox-close" aria-label="Close Lightbox">&times;</button>
        <button type="button" class="mmjg-lightbox-nav mmjg-lightbox-prev" aria-label="Previous">&lsaquo;</button>
        <button type="button" class="mmjg-lightbox-nav mmjg-lightbox-next" aria-label="Next">&rsaquo;</button>
        <div class="mmjg-lightbox-content">
          <div class="mmjg-lightbox-media-wrap"></div>
          <div class="mmjg-lightbox-caption">
            <h3 class="mmjg-lightbox-title"></h3>
            <p class="mmjg-lightbox-desc"></p>
          </div>
        </div>
      `;

      document.body.appendChild(modal);
      this.modal = modal;

      modal.querySelector('.mmjg-lightbox-close').addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        this.close();
      });

      modal.querySelector('.mmjg-lightbox-prev').addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        this.prev();
      });

      modal.querySelector('.mmjg-lightbox-next').addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        this.next();
      });

      modal.addEventListener('click', (e) => {
        if (e.target === modal || e.target.classList.contains('mmjg-lightbox-content')) {
          e.preventDefault();
          e.stopPropagation();
          this.close();
        }
      });

      window.addEventListener('keydown', (e) => {
        if (!this.modal || this.modal.style.display === 'none' || !this.modal.classList.contains('mmjg-lightbox-open')) return;
        if (e.key === 'Escape') {
          e.preventDefault();
          this.close();
        }
        if (e.key === 'ArrowLeft') {
          e.preventDefault();
          this.prev();
        }
        if (e.key === 'ArrowRight') {
          e.preventDefault();
          this.next();
        }
      });
    },

    open(items, startIndex, settings) {
      this.createModal();
      this.items = items || [];
      this.currentIndex = typeof startIndex === 'number' ? startIndex : 0;
      this.settings = settings || {};
      this.renderCurrent();

      this.modal.style.display = 'flex';
      this.modal.style.visibility = 'visible';
      this.modal.style.pointerEvents = 'auto';
      void this.modal.offsetHeight; // Force reflow
      this.modal.classList.add('mmjg-lightbox-open');
      document.body.style.overflow = 'hidden';
    },

    renderCurrent() {
      if (!this.modal || !this.items.length) return;
      const item = this.items[this.currentIndex];
      if (!item) return;

      const mediaWrap = this.modal.querySelector('.mmjg-lightbox-media-wrap');
      const titleEl = this.modal.querySelector('.mmjg-lightbox-title');
      const descEl = this.modal.querySelector('.mmjg-lightbox-desc');
      const counterEl = this.modal.querySelector('.mmjg-lightbox-counter');

      counterEl.textContent = (this.currentIndex + 1) + ' / ' + this.items.length;
      titleEl.textContent = item.caption || '';
      descEl.textContent = item.description || '';
      descEl.style.display = item.description ? 'block' : 'none';

      mediaWrap.innerHTML = '';

      if (item.type === 'image') {
        const img = document.createElement('img');
        img.src = item.mediaUrl || item.posterUrl;
        img.alt = item.caption || 'Gallery Image';
        mediaWrap.appendChild(img);
      } else if (item.source === 'youtube' && item.youtubeId) {
        const iframe = document.createElement('iframe');
        iframe.className = 'mmjg-lightbox-iframe';
        iframe.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(item.youtubeId) + '?autoplay=1&rel=0&modestbranding=1';
        iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
        iframe.allowFullscreen = true;
        mediaWrap.appendChild(iframe);
      } else if (item.source === 'vimeo' && item.vimeoId) {
        const iframe = document.createElement('iframe');
        iframe.className = 'mmjg-lightbox-iframe';
        iframe.src = 'https://player.vimeo.com/video/' + encodeURIComponent(item.vimeoId) + '?autoplay=1';
        iframe.allow = 'autoplay; fullscreen; picture-in-picture';
        iframe.allowFullscreen = true;
        mediaWrap.appendChild(iframe);
      } else {
        const video = document.createElement('video');
        video.src = item.mediaUrl;
        if (item.posterUrl) video.poster = item.posterUrl;
        video.controls = this.settings.lightboxVideoControls !== false;
        video.autoplay = true;
        video.playsInline = true;
        video.defaultMuted = false;
        mediaWrap.appendChild(video);
        video.play().catch(() => {});
      }
    },

    close() {
      if (!this.modal) return;
      this.modal.classList.remove('mmjg-lightbox-open');
      this.modal.style.display = 'none';
      this.modal.style.visibility = 'hidden';
      this.modal.style.pointerEvents = 'none';
      const mediaWrap = this.modal.querySelector('.mmjg-lightbox-media-wrap');
      if (mediaWrap) mediaWrap.innerHTML = '';
      document.body.style.overflow = '';
    },

    next() {
      if (!this.items.length) return;
      this.currentIndex = (this.currentIndex + 1) % this.items.length;
      this.renderCurrent();
    },

    prev() {
      if (!this.items.length) return;
      this.currentIndex = (this.currentIndex - 1 + this.items.length) % this.items.length;
      this.renderCurrent();
    }
  };

  // ==========================================================================
  // ELEMENTOR & DOM HOOKS
  // ==========================================================================
  const initGalleries = () => {
    document.querySelectorAll('.mmjg-gallery-container').forEach((el) => {
      if (!el.mmjgInstance) {
        el.mmjgInstance = new MixedMediaJustifiedGallery(el);
      }
    });
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initGalleries);
  } else {
    initGalleries();
  }

  // Elementor Frontend Init Hook (Live editor preview synchronization)
  window.addEventListener('elementor/frontend/init', () => {
    if (window.elementorFrontend && window.elementorFrontend.hooks) {
      window.elementorFrontend.hooks.addAction(
        'frontend/element_ready/mixed_media_justified_gallery.default',
        ($scope) => {
          const container = $scope[0]?.querySelector('.mmjg-gallery-container');
          if (container) {
            if (container.mmjgInstance && typeof container.mmjgInstance.destroy === 'function') {
              container.mmjgInstance.destroy();
            }
            container._mmjgInitialized = false;
            container.mmjgInstance = new MixedMediaJustifiedGallery(container);
          }
        }
      );
    }
  });

})();
