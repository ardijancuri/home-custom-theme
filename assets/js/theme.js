document.addEventListener("DOMContentLoaded", () => {
	const body = document.body;
	const config = window.oninovaHome || {};
	const storageKey = config.wishlistKey || "oninova-home-wishlist";
	const i18n = config.i18n || {};
	const normalizeIds = (items) =>
		[...new Set((Array.isArray(items) ? items : []).map(String).filter(Boolean))];
	let cartItems = normalizeIds(config.cartProductIds);

	const initProductCardMedia = (scope = document) => {
		scope.querySelectorAll(".onh-product-card__image").forEach((link) => {
			link.setAttribute("draggable", "false");
		});

		scope.querySelectorAll(".onh-product-card__image img").forEach((image) => {
			image.setAttribute("draggable", "false");
		});

		scope.querySelectorAll(".onh-category-promo-card__inner").forEach((link) => {
			link.setAttribute("draggable", "false");
		});

		scope.querySelectorAll(".onh-category-promo-card__visual img").forEach((image) => {
			image.setAttribute("draggable", "false");
		});

		scope.querySelectorAll(".onh-category-strip__item").forEach((link) => {
			link.setAttribute("draggable", "false");
		});

		scope.querySelectorAll(".onh-category-strip__media img").forEach((image) => {
			image.setAttribute("draggable", "false");
		});
	};

	const readWishlist = () => {
		try {
			const parsed = JSON.parse(window.localStorage.getItem(storageKey) || "[]");
			return normalizeIds(parsed);
		} catch (error) {
			return [];
		}
	};

	const writeWishlist = (items) => {
		window.localStorage.setItem(storageKey, JSON.stringify(normalizeIds(items)));
	};

	const syncWishlist = () => {
		const items = readWishlist();

		document.querySelectorAll("[data-wishlist-count]").forEach((countNode) => {
			countNode.textContent = String(items.length);
		});

		document.querySelectorAll("[data-wishlist-toggle]").forEach((button) => {
			const id = String(button.dataset.productId || "");
			const isActive = items.includes(id);

			button.classList.toggle("is-active", isActive);
			button.setAttribute("aria-pressed", isActive ? "true" : "false");
			button.setAttribute(
				"aria-label",
				isActive ? (i18n.saved || "Saved") : (i18n.save || "Save")
			);
		});
	};

	const writeCartItems = (items) => {
		cartItems = normalizeIds(items);
	};

	const syncCartFromCountBadge = () => {
		const badge = document.querySelector(".js-onh-cart-count[data-cart-product-ids]");

		if (!badge) {
			return;
		}

		try {
			writeCartItems(JSON.parse(badge.dataset.cartProductIds || "[]"));
		} catch (error) {
			return;
		}
	};

	const syncCart = () => {
		document.querySelectorAll("[data-cart-toggle]").forEach((link) => {
			const id = String(link.dataset.productId || "");
			const isActive = cartItems.includes(id);
			const defaultLabel = link.dataset.defaultLabel || link.getAttribute("aria-label") || i18n.addToCart || "Add to cart";

			link.dataset.defaultLabel = defaultLabel;
			link.classList.toggle("is-active", isActive);
			link.dataset.inCart = isActive ? "true" : "false";
			link.setAttribute("aria-label", isActive ? (i18n.addedToCart || "Added to cart") : defaultLabel);
		});
	};

	const removeInjectedCartLinks = (scope = document) => {
		const root = scope instanceof Element || scope instanceof Document ? scope : document;

		root.querySelectorAll(".onh-product-card .added_to_cart").forEach((link) => {
			link.remove();
		});
	};

	const bindWooCartEvents = () => {
		if (!window.jQuery) {
			return;
		}

		window.jQuery(document.body).on("added_to_cart", (event, fragments, cartHash, $button) => {
			const button = $button && $button[0] ? $button[0] : null;
			const productId = String((button && button.dataset.productId) || "");

			if (productId) {
				writeCartItems([...cartItems, productId]);
				syncCart();
			}

			if (button) {
				const productCard = button.closest(".onh-product-card");

				if (productCard) {
					removeInjectedCartLinks(productCard);
				}
			}

			window.setTimeout(() => {
				syncCartFromCountBadge();
				syncCart();
				removeInjectedCartLinks(document);
			}, 0);
		});

		window.jQuery(document.body).on("removed_from_cart wc_fragments_loaded wc_fragments_refreshed", () => {
			window.setTimeout(() => {
				syncCartFromCountBadge();
				syncCart();
				removeInjectedCartLinks(document);
			}, 0);
		});
	};

	const handleLoadMore = async (button) => {
		const href = button.getAttribute("href");
		const root = button.closest("[data-load-more-root]");
		const targetSelector = button.dataset.loadMoreTarget || ".onh-shop-main .products";
		const itemSelector = button.dataset.loadMoreItem || "li.product";
		const loadingLabel = button.dataset.loadingLabel || i18n.loading || "Loading...";
		const defaultLabel = button.dataset.defaultLabel || button.textContent.trim();

		if (!href || button.dataset.loading === "true") {
			return;
		}

		button.dataset.defaultLabel = defaultLabel;
		button.dataset.loading = "true";
		button.classList.add("is-loading");
		button.textContent = loadingLabel;

		try {
			const response = await window.fetch(href, { credentials: "same-origin" });

			if (!response.ok) {
				throw new Error(`Load failed with status ${response.status}`);
			}

			const html = await response.text();
			const parser = new window.DOMParser();
			const nextDocument = parser.parseFromString(html, "text/html");
			const currentTarget = document.querySelector(targetSelector);
			const nextTarget = nextDocument.querySelector(targetSelector);

			if (!currentTarget || !nextTarget) {
				throw new Error("Unable to locate product container");
			}

			const nextItems = Array.from(nextTarget.querySelectorAll(itemSelector));

			if (!nextItems.length) {
				if (root) {
					root.remove();
				}
				return;
			}

			nextItems.forEach((item) => {
				currentTarget.appendChild(document.importNode(item, true));
			});

			initProductCardMedia(currentTarget);
			syncWishlist();
			syncCart();
			removeInjectedCartLinks(currentTarget);

			const nextButton = nextDocument.querySelector("[data-load-more-button]");

			if (nextButton && nextButton.getAttribute("href")) {
				button.setAttribute("href", nextButton.getAttribute("href"));
				button.textContent = defaultLabel;
			} else if (root) {
				root.remove();
			}
		} catch (error) {
			button.textContent = defaultLabel;
		} finally {
			if (document.body.contains(button)) {
				button.dataset.loading = "false";
				button.classList.remove("is-loading");
			}
		}
	};

	const mobilePanel = document.querySelector("[data-mobile-nav]");
	const openMobileNav = () => {
		if (!mobilePanel) {
			return;
		}

		closeDrawers();
		mobilePanel.hidden = false;
		body.classList.add("onh-mobile-nav-open");
	};

	const closeMobileNav = () => {
		if (!mobilePanel) {
			return;
		}

		mobilePanel.hidden = true;
		body.classList.remove("onh-mobile-nav-open");
	};

	const drawers = Array.from(document.querySelectorAll("[data-drawer]"));
	let activeDrawer = null;

	const closeDrawers = () => {
		drawers.forEach((drawer) => {
			drawer.hidden = true;
		});

		activeDrawer = null;
		body.classList.remove("onh-drawer-open");
	};

	const setWishlistDrawerLoading = () => {
		const shell = document.querySelector(".js-onh-wishlist-sidebar-shell");

		if (!shell) {
			return;
		}

		shell.innerHTML = `<div class="onh-side-panel__loading">${i18n.loading || "Loading..."}</div>`;
	};

	const renderWishlistDrawer = async () => {
		const shell = document.querySelector(".js-onh-wishlist-sidebar-shell");

		if (!shell) {
			return;
		}

		const items = readWishlist();
		setWishlistDrawerLoading();

		if (!config.ajaxUrl || !config.wishlistNonce) {
			shell.innerHTML = "";
			return;
		}

		try {
			const bodyParams = new URLSearchParams();
			bodyParams.set("action", "oninova_home_render_wishlist_sidebar");
			bodyParams.set("nonce", config.wishlistNonce);
			bodyParams.set("ids", items.join(","));

			const response = await window.fetch(config.ajaxUrl, {
				method: "POST",
				headers: {
					"Content-Type": "application/x-www-form-urlencoded; charset=UTF-8",
				},
				body: bodyParams.toString(),
			});

			const payload = await response.json();

			if (payload && payload.success && payload.data && payload.data.html) {
				const currentShell = document.querySelector(".js-onh-wishlist-sidebar-shell");

				if (currentShell) {
					currentShell.outerHTML = payload.data.html;
					syncWishlist();
					syncCart();
					removeInjectedCartLinks(document);
				}
			}
		} catch (error) {
			const currentShell = document.querySelector(".js-onh-wishlist-sidebar-shell");

			if (currentShell) {
				currentShell.innerHTML = `
					<div class="onh-side-panel__empty">
						<h3>Unable to load wishlist</h3>
						<p>Please try again in a moment.</p>
					</div>
				`;
			}
		}
	};

	const openDrawer = (name) => {
		const drawer = document.querySelector(`[data-drawer="${name}"]`);

		if (!drawer) {
			return;
		}

		closeMobileNav();
		closeDrawers();
		drawer.hidden = false;
		activeDrawer = name;
		body.classList.add("onh-drawer-open");

		if (name === "wishlist") {
			renderWishlistDrawer();
		}
	};

	const slider = document.querySelector("[data-hero-slider]");

	if (slider) {
		const slides = Array.from(slider.querySelectorAll("[data-hero-slide]"));
		const dots = Array.from(slider.querySelectorAll("[data-slide-dot]"));
		let activeIndex = slides.findIndex((slide) => slide.classList.contains("is-active"));
		let intervalId;

		if (activeIndex < 0) {
			activeIndex = 0;
		}

		const setSlide = (index) => {
			activeIndex = index;

			slides.forEach((slide, slideIndex) => {
				slide.classList.toggle("is-active", slideIndex === activeIndex);
			});

			dots.forEach((dot, dotIndex) => {
				dot.classList.toggle("is-active", dotIndex === activeIndex);
			});
		};

		const restartSlider = () => {
			window.clearInterval(intervalId);

			if (slides.length < 2) {
				return;
			}

			intervalId = window.setInterval(() => {
				const nextIndex = (activeIndex + 1) % slides.length;
				setSlide(nextIndex);
			}, 6000);
		};

		dots.forEach((dot, index) => {
			dot.addEventListener("click", () => {
				setSlide(index);
				restartSlider();
			});
		});

		setSlide(activeIndex);
		restartSlider();
	}

	document.querySelectorAll("[data-horizontal-carousel]").forEach((carousel) => {
		const viewport = carousel.querySelector("[data-carousel-viewport]");
		const track = carousel.querySelector("[data-carousel-track]");
		const previousButton = carousel.querySelector("[data-carousel-prev]");
		const nextButton = carousel.querySelector("[data-carousel-next]");
		let isDragging = false;
		let isPointerDown = false;
		let activePointerId = null;
		let dragStartX = 0;
		let dragStartScrollLeft = 0;
		let suppressClick = false;

		if (!viewport) {
			return;
		}

		const syncCarousel = () => {
			const maxScroll = Math.max(0, viewport.scrollWidth - viewport.clientWidth - 2);
			const hasOverflow = viewport.scrollWidth > viewport.clientWidth + 4;

			carousel.classList.toggle("has-overflow", hasOverflow);

			if (!previousButton || !nextButton) {
				return;
			}

			const current = viewport.scrollLeft;
			const atStart = current <= 4;
			const atEnd = current >= maxScroll;

			previousButton.disabled = atStart;
			nextButton.disabled = atEnd;
			previousButton.classList.toggle("is-disabled", atStart);
			nextButton.classList.toggle("is-disabled", atEnd);
		};

		const scrollAmount = () => {
			const firstItem = carousel.querySelector("[data-carousel-item]");
			const firstRect = firstItem ? firstItem.getBoundingClientRect() : null;
			const gap = track ? parseFloat(window.getComputedStyle(track).gap || "0") : 0;

			if (firstRect && firstRect.width > 0) {
				return firstRect.width + gap;
			}

			return Math.max(260, viewport.clientWidth * 0.72);
		};

		const stopDragging = () => {
			if (!isDragging && !isPointerDown) {
				return;
			}

			isPointerDown = false;
			isDragging = false;
			viewport.classList.remove("is-dragging");

			if (activePointerId !== null && viewport.hasPointerCapture(activePointerId)) {
				viewport.releasePointerCapture(activePointerId);
			}

			activePointerId = null;
		};

		if (previousButton) {
			previousButton.addEventListener("click", () => {
				viewport.scrollBy({ left: -scrollAmount(), behavior: "smooth" });
			});
		}

		if (nextButton) {
			nextButton.addEventListener("click", () => {
				viewport.scrollBy({ left: scrollAmount(), behavior: "smooth" });
			});
		}

		viewport.addEventListener("pointerdown", (event) => {
			if (event.pointerType === "mouse" && event.button !== 0) {
				return;
			}

			if (viewport.scrollWidth <= viewport.clientWidth + 4) {
				return;
			}

			isPointerDown = true;
			isDragging = false;
			suppressClick = false;
			activePointerId = event.pointerId;
			dragStartX = event.clientX;
			dragStartScrollLeft = viewport.scrollLeft;
		});

		viewport.addEventListener("pointermove", (event) => {
			if (!isPointerDown) {
				return;
			}

			const deltaX = event.clientX - dragStartX;

			if (Math.abs(deltaX) > 6) {
				if (!isDragging) {
					isDragging = true;
					viewport.classList.add("is-dragging");
					viewport.setPointerCapture(event.pointerId);
				}

				suppressClick = true;
			}

			if (!isDragging) {
				return;
			}

			viewport.scrollLeft = dragStartScrollLeft - deltaX;
			syncCarousel();
			event.preventDefault();
		});

		viewport.addEventListener("pointerup", stopDragging);
		viewport.addEventListener("pointercancel", stopDragging);
		viewport.addEventListener("pointerleave", stopDragging);

		viewport.addEventListener(
			"click",
			(event) => {
				if (!suppressClick) {
					return;
				}

				event.preventDefault();
				event.stopPropagation();
				suppressClick = false;
			},
			true
		);

		viewport.addEventListener("scroll", syncCarousel, { passive: true });
		window.addEventListener("resize", syncCarousel);
		window.addEventListener("load", syncCarousel);
		syncCarousel();
	});

	document.addEventListener("click", (event) => {
		const productCard = event.target.closest(".onh-product-card__inner");

		if (productCard) {
			const ignoredTarget = event.target.closest(
				".onh-product-card__icon-link, .onh-product-card__image, .onh-product-card__title a, .added_to_cart, a.button, button, input, select, textarea"
			);

			if (!ignoredTarget) {
				const primaryLink =
					productCard.querySelector(".onh-product-card__image") ||
					productCard.querySelector(".onh-product-card__title a");

				if (primaryLink) {
					event.preventDefault();
					primaryLink.click();
					return;
				}
			}
		}

		const wishlistButton = event.target.closest("[data-wishlist-toggle]");

		if (wishlistButton) {
			event.preventDefault();

			const productId = String(wishlistButton.dataset.productId || "");
			const items = readWishlist();
			const index = items.indexOf(productId);

			if (index >= 0) {
				items.splice(index, 1);
			} else if (productId) {
				items.push(productId);
			}

			writeWishlist(items);
			syncWishlist();

			if (activeDrawer === "wishlist") {
				renderWishlistDrawer();
			}
			return;
		}

		const loadMoreButton = event.target.closest("[data-load-more-button]");

		if (loadMoreButton) {
			event.preventDefault();
			handleLoadMore(loadMoreButton);
			return;
		}

		const drawerTrigger = event.target.closest("[data-drawer-open]");

		if (drawerTrigger) {
			event.preventDefault();
			openDrawer(String(drawerTrigger.dataset.drawerOpen || ""));
			return;
		}

		if (event.target.closest("[data-drawer-close]")) {
			event.preventDefault();
			closeDrawers();
			return;
		}

		if (event.target.closest("[data-mobile-nav-toggle]")) {
			event.preventDefault();
			openMobileNav();
			return;
		}

		if (event.target.closest("[data-mobile-nav-close]")) {
			event.preventDefault();
			closeMobileNav();
			return;
		}

		const railToggle = event.target.closest("[data-rail-toggle]");

		if (railToggle) {
			event.preventDefault();
			const row = railToggle.closest(".onh-mobile-category-list__item");

			if (row) {
				row.classList.toggle("is-open");
			}

			return;
		}

	});

	document.addEventListener("keydown", (event) => {
		if (event.key === "Escape") {
			closeMobileNav();
			closeDrawers();
		}
	});

	initProductCardMedia();
	syncCartFromCountBadge();
	syncWishlist();
	syncCart();
	removeInjectedCartLinks(document);
	bindWooCartEvents();
});
