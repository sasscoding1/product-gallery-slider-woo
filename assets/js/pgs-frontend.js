/**
 * Product Gallery Slider for WooCommerce - Frontend JS
 * Initializes Swiper main + thumbnail sliders based on the chosen layout.
 */
( function () {
	'use strict';

	var MOBILE_BREAKPOINT = ( window.PGS_WOO && window.PGS_WOO.breakpointMobile ) || 767;

	/**
	 * Determine the effective layout for the current viewport.
	 */
	function getEffectiveLayout( el ) {
		var isMobile = window.innerWidth <= MOBILE_BREAKPOINT;
		if ( isMobile ) {
			return el.getAttribute( 'data-mobile-layout' ) || 'thumb-bottom';
		}
		return el.getAttribute( 'data-layout' ) || 'thumb-bottom';
	}

	/**
	 * Init a single gallery instance.
	 */
	function initGallery( el ) {
		var mainEl   = el.querySelector( '.pgs-main-swiper' );
		var thumbEl  = el.querySelector( '.pgs-thumb-swiper' );

		if ( ! mainEl || typeof Swiper === 'undefined' ) {
			return;
		}

		var layout      = getEffectiveLayout( el );
		var isVertical  = ( layout === 'thumb-left' || layout === 'thumb-right' );
		var loop        = el.getAttribute( 'data-loop' ) === 'yes';
		var autoplay    = el.getAttribute( 'data-autoplay' ) === 'yes';
		var autoplayMs  = parseInt( el.getAttribute( 'data-autoplay-delay' ), 10 ) || 3000;
		var zoomEnabled = el.getAttribute( 'data-zoom' ) === 'yes';
		var gap         = parseInt( el.getAttribute( 'data-gap' ), 10 ) || 10;
		var thumbSize   = parseInt( el.getAttribute( 'data-thumb-size' ), 10 ) || 80;
		var thumbsCount = parseInt( el.getAttribute( 'data-thumbs-count' ), 10 ) || 4;

		// Destroy previous instances if re-initializing (e.g. on resize breakpoint change).
		if ( el._pgsMainSwiper ) {
			el._pgsMainSwiper.destroy( true, true );
			el._pgsMainSwiper = null;
		}
		if ( el._pgsThumbSwiper ) {
			el._pgsThumbSwiper.destroy( true, true );
			el._pgsThumbSwiper = null;
		}

		var thumbSwiper = null;

		if ( thumbEl && layout !== 'normal' ) {
			var thumbNextEl = el.querySelector( '.pgs-thumb-next' );
			var thumbPrevEl = el.querySelector( '.pgs-thumb-prev' );

			var thumbConfig = {
				spaceBetween: gap,
				slidesPerView: Math.min(thumbsCount, thumbEl.querySelectorAll('.swiper-slide').length),
				watchOverflow:true,
				centeredSlides:false,
				loop:false,
				freeMode: true,
				watchSlidesProgress: true,
				direction: isVertical ? 'vertical' : 'horizontal',
			};

			if ( thumbNextEl && thumbPrevEl ) {
				thumbConfig.navigation = {
					nextEl: thumbNextEl,
					prevEl: thumbPrevEl,
				};
			}

			// If vertical (left/right) give the thumb swiper container an explicit
			// pixel height so Swiper can calculate vertical slide positions.
			if ( isVertical ) {
				var mainImgWrap = el.querySelector( '.pgs-main-wrap' );
				var h = mainImgWrap ? mainImgWrap.offsetHeight : thumbSize * thumbsCount;
				thumbEl.style.height = h + 'px';
			} else {
				thumbEl.style.height = '';
			}

			thumbSwiper = new Swiper( thumbEl, thumbConfig );
			el._pgsThumbSwiper = thumbSwiper;
			setTimeout(function(){thumbSwiper.update();},100);
		}

		var mainNextEl = el.querySelector( '.pgs-main-next' );
		var mainPrevEl = el.querySelector( '.pgs-main-prev' );
		var paginationEl = el.querySelector( '.pgs-main-pagination' );

		var mainConfig = {
			spaceBetween: gap,
			slidesPerView: 1,
			loop: loop,
		};

		if ( mainNextEl && mainPrevEl ) {
			mainConfig.navigation = {
				nextEl: mainNextEl,
				prevEl: mainPrevEl,
			};
		}

		if ( paginationEl ) {
			mainConfig.pagination = {
				el: paginationEl,
				clickable: true,
				dynamicBullets: true,
			};
		}

		if ( thumbSwiper ) {
			mainConfig.thumbs = { swiper: thumbSwiper };
		}

		if ( autoplay ) {
			mainConfig.autoplay = {
				delay: autoplayMs,
				disableOnInteraction: false,
			};
		}

		if ( zoomEnabled ) {
			mainConfig.zoom = { maxRatio: 3 };
		}

		var mainSwiper = new Swiper( mainEl, mainConfig );
		el._pgsMainSwiper = mainSwiper;
		el._pgsCurrentLayout = layout;
	}

	/**
	 * Re-init all galleries if viewport crossed the mobile breakpoint
	 * (layout direction may need to change between vertical/horizontal thumbs).
	 */
	var debounceTimer;
	function handleResize() {
		clearTimeout( debounceTimer );
		debounceTimer = setTimeout( function () {
			document.querySelectorAll( '.pgs-woo-gallery' ).forEach( function ( el ) {
				var effective = getEffectiveLayout( el );
				if ( effective !== el._pgsCurrentLayout ) {
					initGallery( el );
				} else if ( el._pgsThumbSwiper && ( effective === 'thumb-left' || effective === 'thumb-right' ) ) {
					// Same layout but main image height may have changed - resync vertical thumb height.
					var mainImgWrap = el.querySelector( '.pgs-main-wrap' );
					var thumbEl = el.querySelector( '.pgs-thumb-swiper' );
					if ( mainImgWrap && thumbEl ) {
						thumbEl.style.height = mainImgWrap.offsetHeight + 'px';
						el._pgsThumbSwiper.update();
					}
				}
			} );
		}, 200 );
	}

	function ready( fn ) {
		if ( document.readyState !== 'loading' ) {
			fn();
		} else {
			document.addEventListener( 'DOMContentLoaded', fn );
		}
	}

	ready( function () {
		document.querySelectorAll( '.pgs-woo-gallery' ).forEach( initGallery );
		window.addEventListener( 'resize', handleResize );

		// Re-init after main image load in case natural height affects vertical thumb sizing.
		window.addEventListener( 'load', function () {
			document.querySelectorAll( '.pgs-woo-gallery' ).forEach( function ( el ) {
				if ( el._pgsThumbSwiper && ( el._pgsCurrentLayout === 'thumb-left' || el._pgsCurrentLayout === 'thumb-right' ) ) {
					var mainImgWrap = el.querySelector( '.pgs-main-wrap' );
					var thumbEl = el.querySelector( '.pgs-thumb-swiper' );
					if ( mainImgWrap && thumbEl ) {
						thumbEl.style.height = mainImgWrap.offsetHeight + 'px';
						el._pgsThumbSwiper.update();
					}
				}
			} );
		} );
	} );
} )();
