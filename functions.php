<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function oninova_home_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 72,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	add_image_size( 'oninova-home-card', 640, 640, true );
	add_image_size( 'oninova-home-hero', 960, 720, true );

	register_nav_menus(
		array(
			'top-bar' => __( 'Top Bar Menu', 'oninova-home' ),
			'primary' => __( 'Primary Menu', 'oninova-home' ),
			'footer'  => __( 'Footer Menu', 'oninova-home' ),
		)
	);
}
add_action( 'after_setup_theme', 'oninova_home_setup' );

function oninova_home_customize_register( $wp_customize ) {
	$wp_customize->add_setting(
		'oninova_home_footer_logo',
		array(
			'sanitize_callback' => 'oninova_home_sanitize_footer_logo',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'oninova_home_footer_logo',
			array(
				'label'    => __( 'Footer Logo', 'oninova-home' ),
				'section'  => 'title_tagline',
				'settings' => 'oninova_home_footer_logo',
				'priority' => 9,
			)
		)
	);

	$wp_customize->add_section(
		'oninova_home_footer_social',
		array(
			'title'       => __( 'Footer Social Links', 'oninova-home' ),
			'description' => __( 'Add social media links to display under the footer brand copy.', 'oninova-home' ),
			'priority'    => 30,
		)
	);

	$footer_social_networks = array(
		'facebook'  => __( 'Facebook URL', 'oninova-home' ),
		'instagram' => __( 'Instagram URL', 'oninova-home' ),
		'tiktok'    => __( 'TikTok URL', 'oninova-home' ),
	);

	foreach ( $footer_social_networks as $network => $label ) {
		$wp_customize->add_setting(
			'oninova_home_footer_social_' . $network,
			array(
				'sanitize_callback' => 'esc_url_raw',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			'oninova_home_footer_social_' . $network,
			array(
				'label'   => $label,
				'section' => 'oninova_home_footer_social',
				'type'    => 'url',
			)
		);
	}

	$wp_customize->add_section(
		'oninova_home_homepage_hero',
		array(
			'title'       => __( 'Homepage Hero', 'oninova-home' ),
			'description' => __( 'Control the homepage hero title, copy, button, and image.', 'oninova-home' ),
			'priority'    => 31,
		)
	);

	$wp_customize->add_setting(
		'oninova_home_hero_title',
		array(
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		'oninova_home_hero_title',
		array(
			'label'   => __( 'Hero Title', 'oninova-home' ),
			'section' => 'oninova_home_homepage_hero',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'oninova_home_hero_description',
		array(
			'sanitize_callback' => 'sanitize_textarea_field',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		'oninova_home_hero_description',
		array(
			'label'   => __( 'Hero Description', 'oninova-home' ),
			'section' => 'oninova_home_homepage_hero',
			'type'    => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'oninova_home_hero_button_label',
		array(
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		'oninova_home_hero_button_label',
		array(
			'label'   => __( 'Hero Button Label', 'oninova-home' ),
			'section' => 'oninova_home_homepage_hero',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'oninova_home_hero_button_url',
		array(
			'sanitize_callback' => 'esc_url_raw',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		'oninova_home_hero_button_url',
		array(
			'label'   => __( 'Hero Button URL', 'oninova-home' ),
			'section' => 'oninova_home_homepage_hero',
			'type'    => 'url',
		)
	);

	$wp_customize->add_setting(
		'oninova_home_hero_image',
		array(
			'sanitize_callback' => 'oninova_home_sanitize_footer_logo',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'oninova_home_hero_image',
			array(
				'label'    => __( 'Hero Image', 'oninova-home' ),
				'section'  => 'oninova_home_homepage_hero',
				'settings' => 'oninova_home_hero_image',
			)
		)
	);

	$wp_customize->add_section(
		'oninova_home_homepage_promos',
		array(
			'title'       => __( 'Homepage Promo Banners', 'oninova-home' ),
			'description' => __( 'Control the two homepage promo banners with image, title, and link.', 'oninova-home' ),
			'priority'    => 32,
		)
	);

	for ( $index = 1; $index <= 2; $index++ ) {
		$wp_customize->add_setting(
			'oninova_home_promo_banner_' . $index . '_title',
			array(
				'sanitize_callback' => 'sanitize_text_field',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			'oninova_home_promo_banner_' . $index . '_title',
			array(
				'label'   => sprintf( __( 'Banner %d Title', 'oninova-home' ), $index ),
				'section' => 'oninova_home_homepage_promos',
				'type'    => 'text',
			)
		);

		$wp_customize->add_setting(
			'oninova_home_promo_banner_' . $index . '_link',
			array(
				'sanitize_callback' => 'esc_url_raw',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			'oninova_home_promo_banner_' . $index . '_link',
			array(
				'label'   => sprintf( __( 'Banner %d Link', 'oninova-home' ), $index ),
				'section' => 'oninova_home_homepage_promos',
				'type'    => 'url',
			)
		);

		$wp_customize->add_setting(
			'oninova_home_promo_banner_' . $index . '_image',
			array(
				'sanitize_callback' => 'oninova_home_sanitize_footer_logo',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Image_Control(
				$wp_customize,
				'oninova_home_promo_banner_' . $index . '_image',
				array(
					'label'    => sprintf( __( 'Banner %d Image', 'oninova-home' ), $index ),
					'section'  => 'oninova_home_homepage_promos',
					'settings' => 'oninova_home_promo_banner_' . $index . '_image',
				)
			)
		);
	}

	$wp_customize->add_section(
		'oninova_home_homepage_category_sections',
		array(
			'title'       => __( 'Homepage Category Sliders', 'oninova-home' ),
			'description' => __( 'Choose which categories power the two product sliders under Latest products, and upload the promo image used in the first card of each slider.', 'oninova-home' ),
			'priority'    => 33,
		)
	);

	$home_section_category_choices = oninova_home_get_home_section_category_choices();

	for ( $index = 1; $index <= 2; $index++ ) {
		$wp_customize->add_setting(
			'oninova_home_home_section_' . $index . '_category',
			array(
				'sanitize_callback' => 'oninova_home_sanitize_home_section_category',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			'oninova_home_home_section_' . $index . '_category',
			array(
				'label'   => sprintf( __( 'Slider %d Category', 'oninova-home' ), $index ),
				'section' => 'oninova_home_homepage_category_sections',
				'type'    => 'select',
				'choices' => $home_section_category_choices,
			)
		);

		$wp_customize->add_setting(
			'oninova_home_home_section_' . $index . '_image',
			array(
				'sanitize_callback' => 'oninova_home_sanitize_footer_logo',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Image_Control(
				$wp_customize,
				'oninova_home_home_section_' . $index . '_image',
				array(
					'label'    => sprintf( __( 'Slider %d Promo Image', 'oninova-home' ), $index ),
					'section'  => 'oninova_home_homepage_category_sections',
					'settings' => 'oninova_home_home_section_' . $index . '_image',
				)
			)
		);
	}
}
add_action( 'customize_register', 'oninova_home_customize_register' );

function oninova_home_sanitize_footer_logo( $value ) {
	if ( is_numeric( $value ) ) {
		return (string) absint( $value );
	}

	return esc_url_raw( $value );
}

function oninova_home_get_customizer_image_url( $setting_name ) {
	$value = get_theme_mod( $setting_name, '' );

	if ( is_numeric( $value ) && (int) $value > 0 ) {
		$image_url = wp_get_attachment_image_url( (int) $value, 'full' );

		if ( $image_url ) {
			return $image_url;
		}
	}

	if ( is_string( $value ) && '' !== trim( $value ) ) {
		return esc_url_raw( $value );
	}

	return '';
}

function oninova_home_sanitize_home_section_category( $value ) {
	$term_id = absint( $value );

	if ( ! $term_id || ! taxonomy_exists( 'product_cat' ) ) {
		return 0;
	}

	$term = get_term( $term_id, 'product_cat' );

	if ( ! $term instanceof WP_Term || is_wp_error( $term ) ) {
		return 0;
	}

	if ( 'uncategorized' === $term->slug || 'Uncategorized' === wp_strip_all_tags( $term->name ) ) {
		return 0;
	}

	return $term_id;
}

function oninova_home_get_home_section_category_choices() {
	$choices = array(
		0 => __( 'Use default category', 'oninova-home' ),
	);

	foreach ( oninova_home_get_product_categories( 0 ) as $term ) {
		if ( ! $term instanceof WP_Term ) {
			continue;
		}

		$choices[ $term->term_id ] = $term->name;
	}

	return $choices;
}

function oninova_home_get_home_section_term( $slot, $default_terms, $configured_term_ids, $used_term_ids ) {
	$slot               = (int) $slot;
	$configured_term_id = isset( $configured_term_ids[ $slot ] ) ? absint( $configured_term_ids[ $slot ] ) : 0;
	$used_term_ids      = array_map( 'absint', (array) $used_term_ids );
	$reserved_term_ids  = array_values(
		array_filter(
			array_map( 'absint', (array) $configured_term_ids )
		)
	);

	if ( $configured_term_id && taxonomy_exists( 'product_cat' ) ) {
		$configured_term = get_term( $configured_term_id, 'product_cat' );

		if ( $configured_term instanceof WP_Term && ! is_wp_error( $configured_term ) ) {
			return $configured_term;
		}
	}

	foreach ( $default_terms as $term ) {
		if ( ! $term instanceof WP_Term ) {
			continue;
		}

		if ( in_array( (int) $term->term_id, $used_term_ids, true ) || in_array( (int) $term->term_id, $reserved_term_ids, true ) ) {
			continue;
		}

		return $term;
	}

	foreach ( $default_terms as $term ) {
		if ( ! $term instanceof WP_Term ) {
			continue;
		}

		if ( in_array( (int) $term->term_id, $used_term_ids, true ) ) {
			continue;
		}

		return $term;
	}

	return null;
}

function oninova_home_get_footer_social_links() {
	$networks = array(
		'facebook'  => __( 'Facebook', 'oninova-home' ),
		'instagram' => __( 'Instagram', 'oninova-home' ),
		'tiktok'    => __( 'TikTok', 'oninova-home' ),
	);
	$links    = array();

	foreach ( $networks as $network => $label ) {
		$url = trim( (string) get_theme_mod( 'oninova_home_footer_social_' . $network, '' ) );

		if ( '' === $url ) {
			continue;
		}

		$links[] = array(
			'network' => $network,
			'label'   => $label,
			'url'     => $url,
		);
	}

	return $links;
}

function oninova_home_get_custom_hero_slide() {
	$title        = trim( (string) get_theme_mod( 'oninova_home_hero_title', '' ) );
	$description  = trim( (string) get_theme_mod( 'oninova_home_hero_description', '' ) );
	$button_label = trim( (string) get_theme_mod( 'oninova_home_hero_button_label', '' ) );
	$button_url   = trim( (string) get_theme_mod( 'oninova_home_hero_button_url', '' ) );
	$image_url    = oninova_home_get_customizer_image_url( 'oninova_home_hero_image' );

	return array(
		'eyebrow'     => get_bloginfo( 'name' ),
		'title'       => $title ? $title : __( 'Style your home with ease', 'oninova-home' ),
		'description' => $description ? $description : __( 'Discover everyday furniture and home essentials in one clean storefront.', 'oninova-home' ),
		'link'        => $button_url ? $button_url : oninova_home_shop_url(),
		'cta_label'   => $button_label ? $button_label : __( 'Shop now', 'oninova-home' ),
		'note'        => '',
		'image'       => $image_url,
		'accent'      => '#7ca9ca',
	);
}

function oninova_home_get_home_promo_banners() {
	$banners         = array();
	$default_terms   = oninova_home_get_product_categories( 2 );
	$default_shop_url = oninova_home_shop_url();

	for ( $index = 1; $index <= 2; $index++ ) {
		$default_term = isset( $default_terms[ $index - 1 ] ) && $default_terms[ $index - 1 ] instanceof WP_Term ? $default_terms[ $index - 1 ] : null;
		$title        = trim( (string) get_theme_mod( 'oninova_home_promo_banner_' . $index . '_title', '' ) );
		$link         = trim( (string) get_theme_mod( 'oninova_home_promo_banner_' . $index . '_link', '' ) );
		$image        = oninova_home_get_customizer_image_url( 'oninova_home_promo_banner_' . $index . '_image' );

		if ( ! $title && $default_term ) {
			$title = $default_term->name;
		}

		if ( ! $link && $default_term ) {
			$term_link = get_term_link( $default_term );
			$link      = ! is_wp_error( $term_link ) ? $term_link : $default_shop_url;
		}

		if ( ! $image && $default_term ) {
			$image = oninova_home_get_term_image_url( $default_term, 'large' );
		}

		if ( ! $title && ! $image && ! $link ) {
			continue;
		}

		$banners[] = array(
			'title' => $title ? $title : __( 'Shop collection', 'oninova-home' ),
			'link'  => $link ? $link : $default_shop_url,
			'image' => $image,
		);
	}

	return $banners;
}

function oninova_home_enqueue_assets() {
	$theme = wp_get_theme();

	wp_enqueue_style( 'oninova-home-base', get_stylesheet_uri(), array(), $theme->get( 'Version' ) );
	wp_enqueue_style(
		'oninova-home-fonts',
		'https://fonts.googleapis.com/css2?family=Noto+Sans:wght@300;400;500;700;800;900&display=swap',
		array(),
		null
	);
	wp_enqueue_style(
		'oninova-home-theme',
		get_template_directory_uri() . '/assets/css/theme.css',
		array( 'oninova-home-base', 'oninova-home-fonts' ),
		$theme->get( 'Version' )
	);

	wp_enqueue_script(
		'oninova-home-theme',
		get_template_directory_uri() . '/assets/js/theme.js',
		array(),
		$theme->get( 'Version' ),
		true
	);

	wp_localize_script(
		'oninova-home-theme',
		'oninovaHome',
		array(
			'wishlistKey'   => 'oninova-home-wishlist',
			'ajaxUrl'       => admin_url( 'admin-ajax.php' ),
			'wishlistNonce' => wp_create_nonce( 'oninova_home_wishlist' ),
			'shopUrl'       => oninova_home_shop_url(),
			'cartProductIds' => oninova_home_get_cart_product_ids(),
			'i18n'          => array(
				'saved'       => __( 'Saved', 'oninova-home' ),
				'save'        => __( 'Save', 'oninova-home' ),
				'addToCart'   => __( 'Add to cart', 'oninova-home' ),
				'addedToCart' => __( 'Added to cart', 'oninova-home' ),
				'quickView'   => __( 'Quick view', 'oninova-home' ),
				'loading'     => __( 'Loading...', 'oninova-home' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'oninova_home_enqueue_assets' );

function oninova_home_body_classes( $classes ) {
	$classes[] = 'onh-theme';

	if ( is_front_page() ) {
		$classes[] = 'onh-front-page';
	}

	if ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) {
		$classes[] = 'onh-woocommerce-page';
	}

	return $classes;
}
add_filter( 'body_class', 'oninova_home_body_classes' );

function oninova_home_loop_columns() {
	return 4;
}
add_filter( 'loop_shop_columns', 'oninova_home_loop_columns' );

function oninova_home_products_per_page() {
	return 16;
}
add_filter( 'loop_shop_per_page', 'oninova_home_products_per_page', 20 );

function oninova_home_cart_count() {
	if ( function_exists( 'WC' ) && WC()->cart ) {
		return (int) WC()->cart->get_cart_contents_count();
	}

	return 0;
}

function oninova_home_get_cart_product_ids() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return array();
	}

	$product_ids = array();

	foreach ( WC()->cart->get_cart() as $cart_item ) {
		if ( ! empty( $cart_item['product_id'] ) ) {
			$product_ids[] = (string) absint( $cart_item['product_id'] );
		}
	}

	return array_values(
		array_filter(
			array_unique( $product_ids )
		)
	);
}

function oninova_home_get_cart_sidebar_markup() {
	ob_start();
	?>
	<div class="js-onh-cart-sidebar-shell onh-side-panel__shell">
		<?php if ( oninova_home_is_woocommerce_active() && function_exists( 'WC' ) && WC()->cart ) : ?>
			<?php if ( WC()->cart->is_empty() ) : ?>
				<div class="onh-side-panel__empty">
					<h3><?php esc_html_e( 'Your cart is empty', 'oninova-home' ); ?></h3>
					<p><?php esc_html_e( 'Add products to the cart to see them here in the sidebar.', 'oninova-home' ); ?></p>
					<a class="onh-button onh-button--accented" href="<?php echo esc_url( oninova_home_shop_url() ); ?>">
						<?php esc_html_e( 'Start shopping', 'oninova-home' ); ?>
					</a>
				</div>
			<?php else : ?>
				<div class="onh-side-panel__meta">
					<strong>
						<?php
						echo esc_html(
							sprintf(
								_n( '%s item', '%s items', oninova_home_cart_count(), 'oninova-home' ),
								number_format_i18n( oninova_home_cart_count() )
							)
						);
						?>
					</strong>
					<span><?php echo wp_kses_post( WC()->cart->get_cart_subtotal() ); ?></span>
				</div>
				<?php woocommerce_mini_cart(); ?>
			<?php endif; ?>
		<?php else : ?>
			<div class="onh-side-panel__empty">
				<h3><?php esc_html_e( 'Cart unavailable', 'oninova-home' ); ?></h3>
				<p><?php esc_html_e( 'WooCommerce is not active right now, so the cart sidebar is unavailable.', 'oninova-home' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
	<?php

	return ob_get_clean();
}

function oninova_home_get_wishlist_sidebar_markup( $product_ids = array() ) {
	$product_ids = array_values(
		array_filter(
			array_unique(
				array_map( 'absint', (array) $product_ids )
			)
		)
	);

	ob_start();
	?>
	<div class="js-onh-wishlist-sidebar-shell onh-side-panel__shell">
		<?php if ( empty( $product_ids ) ) : ?>
			<div class="onh-side-panel__empty">
				<h3><?php esc_html_e( 'Your wishlist is empty', 'oninova-home' ); ?></h3>
				<p><?php esc_html_e( 'Save products from the catalog and they will appear here for quick access.', 'oninova-home' ); ?></p>
				<a class="onh-button onh-button--accented" href="<?php echo esc_url( oninova_home_shop_url() ); ?>">
					<?php esc_html_e( 'Browse the store', 'oninova-home' ); ?>
				</a>
			</div>
		<?php elseif ( oninova_home_is_woocommerce_active() ) : ?>
			<?php
			$products = wc_get_products(
				array(
					'include' => $product_ids,
					'status'  => 'publish',
					'limit'   => count( $product_ids ),
					'orderby' => 'post__in',
				)
			);
			?>
			<?php if ( ! empty( $products ) ) : ?>
				<div class="onh-side-panel__meta">
					<strong>
						<?php
						echo esc_html(
							sprintf(
								_n( '%s saved item', '%s saved items', count( $products ), 'oninova-home' ),
								number_format_i18n( count( $products ) )
							)
						);
						?>
					</strong>
				</div>
				<div class="onh-side-panel__list">
					<?php foreach ( $products as $product ) : ?>
						<?php
						$product_id    = $product->get_id();
						$product_image = $product->get_image( 'woocommerce_thumbnail' );
						$product_meta  = oninova_home_get_product_category_line( $product, 1 );
						$cart_classes  = array(
							'onh-side-panel__item-action',
							'onh-side-panel__item-cart',
							'product_type_' . $product->get_type(),
						);
						$cart_attrs    = array(
							'href'            => $product->add_to_cart_url(),
							'aria-label'      => $product->add_to_cart_text(),
							'data-cart-toggle'=> 'true',
							'data-product-id' => (string) $product_id,
						);

						if ( $product->is_purchasable() && $product->is_in_stock() && $product->supports( 'ajax_add_to_cart' ) ) {
							$cart_classes[]                 = 'add_to_cart_button';
							$cart_classes[]                 = 'ajax_add_to_cart';
							$cart_attrs['data-product_id'] = (string) $product_id;
							$cart_attrs['data-quantity']   = '1';
							$cart_attrs['rel']             = 'nofollow';

							if ( $product->get_sku() ) {
								$cart_attrs['data-product_sku'] = $product->get_sku();
							}
						}

						$cart_attrs['class'] = implode( ' ', array_map( 'sanitize_html_class', $cart_classes ) );
						?>
						<article class="onh-side-panel__item">
							<a class="onh-side-panel__item-image" href="<?php echo esc_url( $product->get_permalink() ); ?>">
								<?php echo $product_image ? wp_kses_post( $product_image ) : '<span class="onh-side-panel__item-placeholder">ON</span>'; ?>
							</a>
							<div class="onh-side-panel__item-body">
								<?php if ( $product_meta ) : ?>
									<p class="onh-side-panel__item-meta"><?php echo esc_html( $product_meta ); ?></p>
								<?php endif; ?>
								<h4><a href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h4>
								<div class="onh-side-panel__item-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
							</div>
							<div class="onh-side-panel__item-actions">
								<a <?php echo wc_implode_html_attributes( $cart_attrs ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
									<span class="onh-icon onh-icon--default"><?php echo oninova_home_get_icon( 'cart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
									<span class="onh-icon onh-icon--active"><?php echo oninova_home_get_icon( 'cart-filled' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
									<span class="screen-reader-text"><?php esc_html_e( 'Add product to cart', 'oninova-home' ); ?></span>
								</a>
								<button class="onh-side-panel__item-action onh-side-panel__item-remove" type="button" data-wishlist-toggle data-product-id="<?php echo esc_attr( $product_id ); ?>">
									<span class="onh-icon"><?php echo oninova_home_get_icon( 'trash' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
									<span class="screen-reader-text"><?php esc_html_e( 'Remove product from wishlist', 'oninova-home' ); ?></span>
								</button>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<div class="onh-side-panel__empty">
					<h3><?php esc_html_e( 'Saved products not found', 'oninova-home' ); ?></h3>
					<p><?php esc_html_e( 'Some saved products are no longer available in the catalog.', 'oninova-home' ); ?></p>
				</div>
			<?php endif; ?>
		<?php else : ?>
			<div class="onh-side-panel__empty">
				<h3><?php esc_html_e( 'Wishlist unavailable', 'oninova-home' ); ?></h3>
				<p><?php esc_html_e( 'WooCommerce is not active right now, so saved products cannot be loaded.', 'oninova-home' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
	<?php

	return ob_get_clean();
}

function oninova_home_render_wishlist_sidebar_ajax() {
	check_ajax_referer( 'oninova_home_wishlist', 'nonce' );

	$ids_param = isset( $_POST['ids'] ) ? wp_unslash( $_POST['ids'] ) : '';
	$ids       = array();

	if ( is_array( $ids_param ) ) {
		$ids = $ids_param;
	} elseif ( is_string( $ids_param ) && '' !== trim( $ids_param ) ) {
		$ids = explode( ',', $ids_param );
	}

	$ids = array_values(
		array_filter(
			array_unique(
				array_map( 'absint', $ids )
			)
		)
	);

	wp_send_json_success(
		array(
			'html'  => oninova_home_get_wishlist_sidebar_markup( $ids ),
			'count' => count( $ids ),
		)
	);
}
add_action( 'wp_ajax_oninova_home_render_wishlist_sidebar', 'oninova_home_render_wishlist_sidebar_ajax' );
add_action( 'wp_ajax_nopriv_oninova_home_render_wishlist_sidebar', 'oninova_home_render_wishlist_sidebar_ajax' );

function oninova_home_cart_fragments( $fragments ) {
	ob_start();
	?>
	<span class="onh-tool__count js-onh-cart-count" data-cart-product-ids="<?php echo esc_attr( wp_json_encode( oninova_home_get_cart_product_ids() ) ); ?>"><?php echo esc_html( oninova_home_cart_count() ); ?></span>
	<?php
	$fragments['.js-onh-cart-count'] = ob_get_clean();
	$fragments['.js-onh-cart-sidebar-shell'] = oninova_home_get_cart_sidebar_markup();

	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'oninova_home_cart_fragments' );

function oninova_home_is_woocommerce_active() {
	return class_exists( 'WooCommerce' );
}

function oninova_home_shop_url() {
	if ( oninova_home_is_woocommerce_active() ) {
		return wc_get_page_permalink( 'shop' );
	}

	return home_url( '/' );
}

function oninova_home_account_url() {
	if ( oninova_home_is_woocommerce_active() ) {
		return wc_get_page_permalink( 'myaccount' );
	}

	return wp_login_url();
}

function oninova_home_cart_url() {
	if ( oninova_home_is_woocommerce_active() ) {
		return wc_get_cart_url();
	}

	return home_url( '/' );
}

function oninova_home_product_search_placeholder() {
	if ( oninova_home_is_woocommerce_active() ) {
		$count = wp_count_posts( 'product' );

		if ( $count && ! empty( $count->publish ) ) {
			return sprintf(
				/* translators: %s is the number of published products. */
				__( 'Search %s products', 'oninova-home' ),
				number_format_i18n( (int) $count->publish )
			);
		}
	}

	return __( 'Search products', 'oninova-home' );
}

function oninova_home_get_footer_logo() {
	$footer_logo = get_theme_mod( 'oninova_home_footer_logo' );

	if ( is_numeric( $footer_logo ) && (int) $footer_logo > 0 ) {
		$footer_logo_id = (int) $footer_logo;
		$image = wp_get_attachment_image(
			$footer_logo_id,
			'full',
			false,
			array(
				'class'   => 'custom-logo',
				'loading' => 'lazy',
			)
		);

		if ( $image ) {
			return sprintf(
				'<a href="%1$s" class="custom-logo-link" rel="home">%2$s</a>',
				esc_url( home_url( '/' ) ),
				$image
			);
		}
	}

	if ( is_string( $footer_logo ) && '' !== trim( $footer_logo ) ) {
		$footer_logo_url = esc_url( $footer_logo );

		if ( $footer_logo_url ) {
			$attachment_id = attachment_url_to_postid( $footer_logo_url );

			if ( $attachment_id ) {
				$image = wp_get_attachment_image(
					$attachment_id,
					'full',
					false,
					array(
						'class'   => 'custom-logo',
						'loading' => 'lazy',
					)
				);

				if ( $image ) {
					return sprintf(
						'<a href="%1$s" class="custom-logo-link" rel="home">%2$s</a>',
						esc_url( home_url( '/' ) ),
						$image
					);
				}
			}

			return sprintf(
				'<a href="%1$s" class="custom-logo-link" rel="home"><img src="%2$s" class="custom-logo" alt="%3$s" loading="lazy"></a>',
				esc_url( home_url( '/' ) ),
				$footer_logo_url,
				esc_attr( get_bloginfo( 'name' ) )
			);
		}
	}

	if ( has_custom_logo() ) {
		return get_custom_logo();
	}

	return '';
}

function oninova_home_menu_fallback( $args ) {
	$items = array(
		array(
			'label' => __( 'Home', 'oninova-home' ),
			'url'   => home_url( '/' ),
		),
		array(
			'label' => __( 'Shop', 'oninova-home' ),
			'url'   => oninova_home_shop_url(),
		),
		array(
			'label' => __( 'Promotions', 'oninova-home' ),
			'url'   => oninova_home_shop_url(),
		),
		array(
			'label' => __( 'Delivery & Returns', 'oninova-home' ),
			'url'   => home_url( '/delivery-returns/' ),
		),
		array(
			'label' => __( 'Contact', 'oninova-home' ),
			'url'   => home_url( '/contact/' ),
		),
	);

	if ( isset( $args['theme_location'] ) && 'footer' === $args['theme_location'] ) {
		$items = array(
			array(
				'label' => __( 'Shop', 'oninova-home' ),
				'url'   => oninova_home_shop_url(),
			),
			array(
				'label' => __( 'My account', 'oninova-home' ),
				'url'   => oninova_home_account_url(),
			),
			array(
				'label' => __( 'Cart', 'oninova-home' ),
				'url'   => oninova_home_cart_url(),
			),
			array(
				'label' => __( 'Privacy policy', 'oninova-home' ),
				'url'   => home_url( '/privacy-policy/' ),
			),
		);
	}

	$class = isset( $args['menu_class'] ) ? $args['menu_class'] : 'menu';

	echo '<ul class="' . esc_attr( $class ) . '">';

	foreach ( $items as $item ) {
		echo '<li class="menu-item"><a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a></li>';
	}

	echo '</ul>';
}

function oninova_home_get_icon( $name ) {
	$icons = array(
		'menu'        => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.8"/></svg>',
		'search'      => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.5" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="m16 16 4 4" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.8"/></svg>',
		'user'        => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.5" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M5 19a7 7 0 0 1 14 0" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.8"/></svg>',
		'heart'       => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20.5 5.2 13.7a4.6 4.6 0 0 1 6.5-6.5L12 7.5l.3-.3a4.6 4.6 0 0 1 6.5 6.5Z" fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="1.8"/></svg>',
		'heart-filled' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20.7 5.1 13.8a4.8 4.8 0 0 1 6.8-6.8l.1.1.1-.1a4.8 4.8 0 0 1 6.8 6.8Z" fill="currentColor"/></svg>',
		'cart'        => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h2l1.8 8.2a1 1 0 0 0 1 .8h7.9a1 1 0 0 0 1-.8L19 8H7.1" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/><circle cx="10" cy="18.2" r="1.2" fill="currentColor"/><circle cx="17" cy="18.2" r="1.2" fill="currentColor"/></svg>',
		'cart-filled' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4.1 4.8A.9.9 0 0 1 5 4h1.7a1 1 0 0 1 1 .8L8 6h11a1 1 0 0 1 1 .7c.1.2.1.4 0 .6l-1.4 5.7a1 1 0 0 1-1 .8H8.7a1 1 0 0 1-1-.8L5.9 5.8H5a.9.9 0 0 1-.9-1Z" fill="currentColor"/><circle cx="10" cy="18.2" r="1.5" fill="currentColor"/><circle cx="17" cy="18.2" r="1.5" fill="currentColor"/></svg>',
		'facebook'    => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13.3 20v-6.3h2.2l.4-2.6h-2.6V9.4c0-.8.2-1.4 1.3-1.4h1.4V5.7c-.3 0-1.1-.1-2-.1-2.2 0-3.7 1.3-3.7 3.9v1.6H8.5v2.6h2.1V20Z" fill="currentColor"/></svg>',
		'instagram'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4.2" y="4.2" width="15.6" height="15.6" rx="4.6" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="3.7" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="17.3" cy="6.8" r="1.1" fill="currentColor"/></svg>',
		'tiktok'      => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14.6 3.1c.4 1.5 1.4 2.7 3 3.3l.8.3v2.9l-1-.2c-1-.2-1.9-.6-2.8-1.1v6a5.6 5.6 0 1 1-5.6-5.6c.4 0 .8 0 1.2.1l.8.2v3L10 12c-.2-.1-.4-.1-.7-.1a2.6 2.6 0 1 0 2.6 2.6V3.1Z" fill="currentColor"/></svg>',
		'arrow'       => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/></svg>',
		'chevron-right' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 5 6 7-6 7" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9"/></svg>',
		'chevron'     => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m7 10 5 5 5-5" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/></svg>',
		'eye'         => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z" fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="1.8"/><circle cx="12" cy="12" r="2.8" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>',
		'close'       => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6 18 18M18 6 6 18" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.8"/></svg>',
		'home'        => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 11 9-7 9 7" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/><path d="M6.5 10.5V20h11V10.5" fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="1.8"/></svg>',
		'grid'        => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h7v7H4Zm9 0h7v7h-7ZM4 13h7v7H4Zm9 0h7v7h-7Z" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>',
		'box'         => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3.5 7.5 8.5-4 8.5 4-8.5 4Z" fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="1.8"/><path d="M3.5 7.5V16l8.5 4 8.5-4V7.5" fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="1.8"/><path d="M12 11.5V20" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>',
		'truck'       => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7h10v8H3Zm10 2h4l3 3v3h-7Z" fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="1.8"/><circle cx="7.5" cy="17.5" r="1.5"/><circle cx="17.5" cy="17.5" r="1.5"/></svg>',
		'shield'      => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3.5 5.5 6v5.6c0 4.6 3.1 7.7 6.5 8.9 3.4-1.2 6.5-4.3 6.5-8.9V6Z" fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="1.8"/><path d="m9.4 12 1.8 1.8 3.5-3.7" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/></svg>',
		'spark'       => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 3 1.7 5.3L19 10l-5.3 1.7L12 17l-1.7-5.3L5 10l5.3-1.7Z" fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="1.8"/></svg>',
		'announce'    => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4.5 13.8v-3.6A1.7 1.7 0 0 1 6.2 8.5H9l6.4-3.3v13.6L9 15.5H6.2a1.7 1.7 0 0 1-1.7-1.7Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.35"/><path d="M17.6 9.2a3.8 3.8 0 0 1 0 5.6M19.6 7.3a6.5 6.5 0 0 1 0 9.4" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.35"/></svg>',
		'layout'      => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4.5" y="5.5" width="15" height="13" rx="2.5" fill="none" stroke="currentColor" stroke-width="1.35"/><path d="M10 5.8v12.4M13.4 10h4M13.4 13.5h3.1" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.35"/></svg>',
		'cursor'      => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.5 4.5v13l3.8-3.2 2.1 5 2-.9-2.1-4.9 4.9-.3Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.35"/><path d="M16.7 5.2V3.5M19.7 8.2H18M17.8 6.2l1.3-1.3" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.35"/></svg>',
		'trash'       => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.7 7.1h10.6" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.7"/><path d="M9.3 7.1V6.4c0-.7.5-1.2 1.2-1.2h3c.7 0 1.2.5 1.2 1.2v.7" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"/><path d="M8.3 8.6l.45 7.8a1.8 1.8 0 0 0 1.8 1.7h2.9a1.8 1.8 0 0 0 1.8-1.7l.45-7.8" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"/></svg>',
	);

	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

function oninova_home_filter_cart_item_remove_link( $link, $cart_item_key ) {
	if ( did_action( 'woocommerce_before_mini_cart' ) <= did_action( 'woocommerce_after_mini_cart' ) ) {
		return $link;
	}

	$cart = function_exists( 'WC' ) ? WC()->cart : null;

	if ( ! $cart || ! isset( $cart->get_cart()[ $cart_item_key ] ) ) {
		return $link;
	}

	$cart_item  = $cart->get_cart()[ $cart_item_key ];
	$product    = isset( $cart_item['data'] ) ? $cart_item['data'] : null;
	$product_id = isset( $cart_item['product_id'] ) ? (int) $cart_item['product_id'] : 0;
	$product_sku = $product instanceof WC_Product ? $product->get_sku() : '';
	$label      = $product instanceof WC_Product
		? sprintf(
			/* translators: %s is the product name. */
			__( 'Remove %s from cart', 'oninova-home' ),
			$product->get_name()
		)
		: __( 'Remove item from cart', 'oninova-home' );

	return sprintf(
		'<a href="%1$s" class="remove remove_from_cart_button" aria-label="%2$s" data-product_id="%3$s" data-cart_item_key="%4$s" data-product_sku="%5$s"><span class="onh-icon">%6$s</span><span class="screen-reader-text">%2$s</span></a>',
		esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
		esc_attr( $label ),
		esc_attr( $product_id ),
		esc_attr( $cart_item_key ),
		esc_attr( $product_sku ),
		oninova_home_get_icon( 'trash' )
	);
}
add_filter( 'woocommerce_cart_item_remove_link', 'oninova_home_filter_cart_item_remove_link', 10, 2 );

function oninova_home_get_announcement_items() {
	return array(
		array(
			'icon'  => 'truck',
			'label' => __( 'Free shipping on qualifying orders', 'oninova-home' ),
		),
		array(
			'icon'  => 'shield',
			'label' => __( 'Fast order processing and warehouse-ready stock display', 'oninova-home' ),
		),
		array(
			'icon'  => 'spark',
			'label' => __( 'Built for dense product discovery across home, garden, and tools', 'oninova-home' ),
		),
	);
}

function oninova_home_get_product_categories( $limit = 12, $parent = 0 ) {
	if ( ! taxonomy_exists( 'product_cat' ) ) {
		return array();
	}

	$terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'parent'     => (int) $parent,
			'orderby'    => 'count',
			'order'      => 'DESC',
		)
	);

	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		$terms = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => false,
				'parent'     => (int) $parent,
				'orderby'    => 'name',
				'order'      => 'ASC',
			)
		);
	}

	if ( is_wp_error( $terms ) || ! is_array( $terms ) ) {
		return array();
	}

	$sale_terms    = array();
	$regular_terms = array();

	foreach ( $terms as $term ) {
		if ( ! $term instanceof WP_Term ) {
			continue;
		}

		$decoded_slug = rawurldecode( (string) $term->slug );
		$term_name    = wp_strip_all_tags( $term->name );

		if ( 'uncategorized' === $term->slug || 'Uncategorized' === $term_name ) {
			continue;
		}

		$matches_sale = false;

		if ( function_exists( 'mb_stripos' ) ) {
			$matches_sale = false !== mb_stripos( $term_name, 'попуст' ) || false !== mb_stripos( $decoded_slug, 'попуст' ) || false !== mb_stripos( $term_name, 'sale' ) || false !== mb_stripos( $decoded_slug, 'sale' );
		} else {
			$lower_name = strtolower( $term_name );
			$lower_slug = strtolower( $decoded_slug );
			$matches_sale = false !== strpos( $lower_name, 'попуст' ) || false !== strpos( $lower_slug, 'попуст' ) || false !== strpos( $lower_name, 'sale' ) || false !== strpos( $lower_slug, 'sale' );
		}

		if ( $matches_sale ) {
			$sale_terms[] = $term;
		} else {
			$regular_terms[] = $term;
		}
	}

	$terms = array_merge( $sale_terms, $regular_terms );

	if ( $limit > 0 ) {
		$terms = array_slice( $terms, 0, (int) $limit );
	}

	return $terms;
}

function oninova_home_is_product_search_query( $query = null ) {
	if ( null === $query ) {
		global $wp_query;
		$query = $wp_query;
	}

	if ( ! $query instanceof WP_Query || ! $query->is_search() ) {
		return false;
	}

	$post_type = $query->get( 'post_type' );

	if ( is_array( $post_type ) ) {
		return in_array( 'product', $post_type, true );
	}

	return 'product' === $post_type;
}

function oninova_home_is_catalog_query( $query = null ) {
	if ( null === $query ) {
		global $wp_query;
		$query = $wp_query;
	}

	if ( ! $query instanceof WP_Query ) {
		return false;
	}

	return $query->is_post_type_archive( 'product' ) || $query->is_tax( 'product_cat' ) || $query->is_tax( 'product_tag' ) || oninova_home_is_product_search_query( $query );
}

function oninova_home_get_catalog_filter_state() {
	$min_price    = isset( $_GET['min_price'] ) ? (float) wp_unslash( $_GET['min_price'] ) : '';
	$max_price    = isset( $_GET['max_price'] ) ? (float) wp_unslash( $_GET['max_price'] ) : '';
	$stock_status = isset( $_GET['stock_status'] ) ? sanitize_key( wp_unslash( $_GET['stock_status'] ) ) : '';
	$on_sale      = ! empty( $_GET['on_sale'] ) ? '1' : '';

	if ( ! in_array( $stock_status, array( 'instock', 'outofstock', 'onbackorder' ), true ) ) {
		$stock_status = '';
	}

	return array(
		'min_price'    => $min_price > 0 ? $min_price : '',
		'max_price'    => $max_price > 0 ? $max_price : '',
		'stock_status' => $stock_status,
		'on_sale'      => $on_sale,
	);
}

function oninova_home_apply_catalog_filters( $query ) {
	if ( is_admin() || ! $query instanceof WP_Query || ! $query->is_main_query() || ! oninova_home_is_catalog_query( $query ) ) {
		return;
	}

	$state      = oninova_home_get_catalog_filter_state();
	$meta_query = $query->get( 'meta_query' );

	if ( ! is_array( $meta_query ) ) {
		$meta_query = array();
	}

	if ( '' !== $state['min_price'] && '' !== $state['max_price'] ) {
		$meta_query[] = array(
			'key'     => '_price',
			'value'   => array( $state['min_price'], $state['max_price'] ),
			'compare' => 'BETWEEN',
			'type'    => 'DECIMAL',
		);
	} elseif ( '' !== $state['min_price'] ) {
		$meta_query[] = array(
			'key'     => '_price',
			'value'   => $state['min_price'],
			'compare' => '>=',
			'type'    => 'DECIMAL',
		);
	} elseif ( '' !== $state['max_price'] ) {
		$meta_query[] = array(
			'key'     => '_price',
			'value'   => $state['max_price'],
			'compare' => '<=',
			'type'    => 'DECIMAL',
		);
	}

	if ( '' !== $state['stock_status'] ) {
		$meta_query[] = array(
			'key'   => '_stock_status',
			'value' => $state['stock_status'],
		);
	}

	if ( ! empty( $meta_query ) ) {
		$query->set( 'meta_query', $meta_query );
	}

	if ( '1' === $state['on_sale'] && function_exists( 'wc_get_product_ids_on_sale' ) ) {
		$on_sale_ids = wc_get_product_ids_on_sale();
		$on_sale_ids = ! empty( $on_sale_ids ) ? array_map( 'absint', $on_sale_ids ) : array( 0 );
		$existing    = $query->get( 'post__in' );

		if ( ! empty( $existing ) && is_array( $existing ) ) {
			$on_sale_ids = array_values( array_intersect( array_map( 'absint', $existing ), $on_sale_ids ) );
			$on_sale_ids = ! empty( $on_sale_ids ) ? $on_sale_ids : array( 0 );
		}

		$query->set( 'post__in', $on_sale_ids );
	}
}
add_action( 'pre_get_posts', 'oninova_home_apply_catalog_filters' );

function oninova_home_get_catalog_breadcrumbs() {
	$items = array(
		array(
			'label' => __( 'Home', 'oninova-home' ),
			'url'   => home_url( '/' ),
		),
	);

	if ( oninova_home_is_catalog_query() ) {
		$shop_url = oninova_home_shop_url();

		if ( is_shop() ) {
			$items[] = array(
				'label' => __( 'Store', 'oninova-home' ),
				'url'   => '',
			);
		} elseif ( is_product_taxonomy() ) {
			$items[] = array(
				'label' => __( 'Store', 'oninova-home' ),
				'url'   => $shop_url,
			);

			$queried = get_queried_object();

			if ( $queried instanceof WP_Term ) {
				$ancestor_ids = array_reverse( get_ancestors( $queried->term_id, 'product_cat' ) );

				foreach ( $ancestor_ids as $ancestor_id ) {
					$ancestor = get_term( $ancestor_id, 'product_cat' );

					if ( $ancestor instanceof WP_Term && ! is_wp_error( $ancestor ) ) {
						$items[] = array(
							'label' => $ancestor->name,
							'url'   => get_term_link( $ancestor ),
						);
					}
				}

				$items[] = array(
					'label' => $queried->name,
					'url'   => '',
				);
			}
		} elseif ( oninova_home_is_product_search_query() ) {
			$items[] = array(
				'label' => __( 'Store', 'oninova-home' ),
				'url'   => $shop_url,
			);
			$items[] = array(
				'label' => sprintf( __( 'Search: %s', 'oninova-home' ), get_search_query() ),
				'url'   => '',
			);
		}
	} elseif ( is_search() ) {
		$items[] = array(
			'label' => sprintf( __( 'Search: %s', 'oninova-home' ), get_search_query() ),
			'url'   => '',
		);
	}

	ob_start();
	?>
	<nav class="onh-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'oninova-home' ); ?>">
		<div class="onh-breadcrumbs__trail">
			<?php foreach ( $items as $index => $item ) : ?>
				<?php if ( ! empty( $item['url'] ) ) : ?>
					<a class="onh-breadcrumbs__item" href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['label'] ); ?></a>
				<?php else : ?>
					<span class="onh-breadcrumbs__item is-current"><?php echo esc_html( $item['label'] ); ?></span>
				<?php endif; ?>
				<?php if ( $index < count( $items ) - 1 ) : ?>
					<span class="onh-breadcrumbs__sep">/</span>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	</nav>
	<?php

	return ob_get_clean();
}

function oninova_home_get_catalog_page_title() {
	if ( is_shop() && function_exists( 'woocommerce_page_title' ) ) {
		return (string) woocommerce_page_title( false );
	}

	if ( is_product_taxonomy() ) {
		return single_term_title( '', false );
	}

	if ( oninova_home_is_product_search_query() ) {
		return sprintf(
			/* translators: %s: search query. */
			__( 'Search results for "%s"', 'oninova-home' ),
			get_search_query()
		);
	}

	return '';
}

function oninova_home_get_catalog_title_markup( $title = '' ) {
	$title = trim( (string) $title );

	if ( '' === $title ) {
		return '';
	}

	ob_start();
	?>
	<section class="onh-catalog-title">
		<div class="onh-container">
			<h1><?php echo esc_html( $title ); ?></h1>
		</div>
	</section>
	<?php

	return ob_get_clean();
}

function oninova_home_get_current_paged( $query = null ) {
	if ( null === $query ) {
		global $wp_query;
		$query = $wp_query;
	}

	$current = 1;

	if ( $query instanceof WP_Query ) {
		$current = (int) $query->get( 'paged' );

		if ( $current < 1 ) {
			$current = (int) $query->get( 'page' );
		}
	}

	if ( $current < 1 ) {
		$current = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
	}

	return max( 1, $current );
}

function oninova_home_get_load_more_markup( $query = null, $args = array() ) {
	if ( null === $query ) {
		global $wp_query;
		$query = $wp_query;
	}

	if ( ! $query instanceof WP_Query ) {
		return '';
	}

	$args = wp_parse_args(
		$args,
		array(
			'target_selector' => '.onh-shop-main .products',
			'item_selector'   => 'li.product',
			'button_label'    => __( 'Show more', 'oninova-home' ),
		)
	);

	$current_page = oninova_home_get_current_paged( $query );
	$max_pages    = max( 1, (int) $query->max_num_pages );

	if ( $current_page >= $max_pages ) {
		return '';
	}

	$next_url = get_pagenum_link( $current_page + 1 );

	ob_start();
	?>
	<div class="onh-load-more" data-load-more-root>
		<a
			class="onh-button onh-button--accented onh-load-more__button"
			href="<?php echo esc_url( $next_url ); ?>"
			data-load-more-button
			data-load-more-target="<?php echo esc_attr( $args['target_selector'] ); ?>"
			data-load-more-item="<?php echo esc_attr( $args['item_selector'] ); ?>"
			data-loading-label="<?php echo esc_attr__( 'Loading...', 'oninova-home' ); ?>"
		>
			<?php echo esc_html( $args['button_label'] ); ?>
		</a>
	</div>
	<?php

	return ob_get_clean();
}

function oninova_home_get_category_slider_markup( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'title'          => __( 'Categories', 'oninova-home' ),
			'section_class'  => 'onh-home-categories',
			'breadcrumb_html'=> '',
			'categories'     => oninova_home_get_product_categories( 20 ),
		)
	);

	$categories = is_array( $args['categories'] ) ? $args['categories'] : array();
	$slider_images = oninova_home_get_category_slider_image_urls( $categories, 'medium_large' );

	if ( empty( $categories ) && empty( $args['breadcrumb_html'] ) ) {
		return '';
	}

	ob_start();
	?>
	<section class="<?php echo esc_attr( $args['section_class'] ); ?>">
		<div class="onh-container">
			<?php if ( ! empty( $args['breadcrumb_html'] ) ) : ?>
				<?php echo $args['breadcrumb_html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php endif; ?>
			<?php if ( ! empty( $categories ) ) : ?>
				<div class="onh-header-categories__head">
					<h2><?php echo esc_html( $args['title'] ); ?></h2>
				</div>

				<div class="onh-category-strip-shell">
					<div class="onh-category-strip" data-horizontal-carousel>
						<button class="onh-category-strip__nav is-prev" type="button" data-carousel-prev aria-label="<?php esc_attr_e( 'Previous categories', 'oninova-home' ); ?>">
							<span class="onh-icon"><?php echo oninova_home_get_icon( 'chevron-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						</button>

						<div class="onh-category-strip__viewport" data-carousel-viewport>
							<div class="onh-category-strip__track" data-carousel-track>
								<?php foreach ( $categories as $term ) : ?>
									<?php
									$image_url   = isset( $slider_images[ (int) $term->term_id ] ) ? $slider_images[ (int) $term->term_id ] : '';
									$placeholder = function_exists( 'mb_substr' ) ? mb_substr( $term->name, 0, 1 ) : substr( $term->name, 0, 1 );
									?>
									<a class="onh-category-strip__item" href="<?php echo esc_url( get_term_link( $term ) ); ?>" data-carousel-item draggable="false">
										<span class="onh-category-strip__media">
											<?php if ( $image_url ) : ?>
												<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $term->name ); ?>" draggable="false">
											<?php else : ?>
												<span class="onh-category-strip__placeholder"><?php echo esc_html( strtoupper( $placeholder ) ); ?></span>
											<?php endif; ?>
										</span>
										<span class="onh-category-strip__body">
											<span class="onh-category-strip__title"><?php echo esc_html( $term->name ); ?></span>
										</span>
									</a>
								<?php endforeach; ?>
							</div>
						</div>

						<button class="onh-category-strip__nav is-next" type="button" data-carousel-next aria-label="<?php esc_attr_e( 'Next categories', 'oninova-home' ); ?>">
							<span class="onh-icon"><?php echo oninova_home_get_icon( 'chevron-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						</button>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php

	return ob_get_clean();
}

function oninova_home_get_shop_sidebar_markup() {
	$state          = oninova_home_get_catalog_filter_state();
	$search_query   = get_search_query();
	$current_term   = is_product_taxonomy() ? get_queried_object() : null;
	$current_term_link = '';
	$top_categories = oninova_home_get_product_categories( 10 );

	if ( is_product_taxonomy() && $current_term instanceof WP_Term && 0 !== (int) $current_term->parent ) {
		$top_categories = oninova_home_get_product_categories( 10, (int) $current_term->parent );
	}

	$action_url = oninova_home_shop_url();

	if ( is_product_taxonomy() && $current_term instanceof WP_Term ) {
		$current_term_link = get_term_link( $current_term );
		$action_url        = ! is_wp_error( $current_term_link ) ? $current_term_link : oninova_home_shop_url();
	} elseif ( oninova_home_is_product_search_query() ) {
		$action_url = home_url( '/' );
	}

	ob_start();
	?>
	<div class="onh-shop-sidebar__inner">
		<div class="onh-shop-sidebar__section">
			<h3><?php esc_html_e( 'Filter products', 'oninova-home' ); ?></h3>
			<form class="onh-shop-filter" method="get" action="<?php echo esc_url( $action_url ); ?>">
				<?php if ( oninova_home_is_product_search_query() ) : ?>
					<input type="hidden" name="s" value="<?php echo esc_attr( $search_query ); ?>">
					<input type="hidden" name="post_type" value="product">
				<?php endif; ?>
				<?php if ( isset( $_GET['orderby'] ) && '' !== wp_unslash( $_GET['orderby'] ) ) : ?>
					<input type="hidden" name="orderby" value="<?php echo esc_attr( sanitize_text_field( wp_unslash( $_GET['orderby'] ) ) ); ?>">
				<?php endif; ?>

				<div class="onh-shop-filter__group">
					<label for="onh-filter-min-price"><?php esc_html_e( 'Min price', 'oninova-home' ); ?></label>
					<input id="onh-filter-min-price" type="number" min="0" step="1" name="min_price" value="<?php echo esc_attr( $state['min_price'] ); ?>">
				</div>

				<div class="onh-shop-filter__group">
					<label for="onh-filter-max-price"><?php esc_html_e( 'Max price', 'oninova-home' ); ?></label>
					<input id="onh-filter-max-price" type="number" min="0" step="1" name="max_price" value="<?php echo esc_attr( $state['max_price'] ); ?>">
				</div>

				<div class="onh-shop-filter__group">
					<label for="onh-filter-stock"><?php esc_html_e( 'Stock status', 'oninova-home' ); ?></label>
					<select id="onh-filter-stock" name="stock_status">
						<option value=""><?php esc_html_e( 'All products', 'oninova-home' ); ?></option>
						<option value="instock"<?php selected( $state['stock_status'], 'instock' ); ?>><?php esc_html_e( 'In stock', 'oninova-home' ); ?></option>
						<option value="outofstock"<?php selected( $state['stock_status'], 'outofstock' ); ?>><?php esc_html_e( 'Out of stock', 'oninova-home' ); ?></option>
						<option value="onbackorder"<?php selected( $state['stock_status'], 'onbackorder' ); ?>><?php esc_html_e( 'On backorder', 'oninova-home' ); ?></option>
					</select>
				</div>

				<label class="onh-shop-filter__toggle">
					<input type="checkbox" name="on_sale" value="1"<?php checked( $state['on_sale'], '1' ); ?>>
					<span><?php esc_html_e( 'On sale only', 'oninova-home' ); ?></span>
				</label>

				<div class="onh-shop-filter__actions">
					<button class="onh-button onh-button--accented" type="submit"><?php esc_html_e( 'Apply filters', 'oninova-home' ); ?></button>
					<a class="onh-button onh-button--ghost" href="<?php echo esc_url( is_product_taxonomy() && $current_term instanceof WP_Term && ! empty( $current_term_link ) && ! is_wp_error( $current_term_link ) ? $current_term_link : ( oninova_home_is_product_search_query() ? add_query_arg( array( 's' => $search_query, 'post_type' => 'product' ), home_url( '/' ) ) : oninova_home_shop_url() ) ); ?>"><?php esc_html_e( 'Clear', 'oninova-home' ); ?></a>
				</div>
			</form>
		</div>

		<?php if ( ! empty( $top_categories ) ) : ?>
			<div class="onh-shop-sidebar__section">
				<h3><?php esc_html_e( 'Browse categories', 'oninova-home' ); ?></h3>
				<ul class="onh-shop-sidebar__categories">
					<li>
						<a class="<?php echo ! is_product_taxonomy() ? 'is-active' : ''; ?>" href="<?php echo esc_url( oninova_home_shop_url() ); ?>">
							<?php esc_html_e( 'All products', 'oninova-home' ); ?>
						</a>
					</li>
					<?php foreach ( $top_categories as $term ) : ?>
						<?php
						$is_active = $current_term instanceof WP_Term && (int) $current_term->term_id === (int) $term->term_id;
						?>
						<li>
							<a class="<?php echo $is_active ? 'is-active' : ''; ?>" href="<?php echo esc_url( get_term_link( $term ) ); ?>">
								<span><?php echo esc_html( $term->name ); ?></span>
								<small><?php echo esc_html( number_format_i18n( (int) $term->count ) ); ?></small>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
	</div>
	<?php

	return ob_get_clean();
}

function oninova_home_get_category_children( $term_id, $limit = 6 ) {
	return oninova_home_get_product_categories( $limit, (int) $term_id );
}

function oninova_home_get_term_image_url( $term, $size = 'large' ) {
	$term_id = is_object( $term ) ? $term->term_id : (int) $term;

	if ( ! $term_id ) {
		return '';
	}

	$thumbnail_id = (int) get_term_meta( $term_id, 'thumbnail_id', true );

	if ( $thumbnail_id ) {
		$image = wp_get_attachment_image_url( $thumbnail_id, $size );

		if ( $image ) {
			return $image;
		}
	}

	if ( oninova_home_is_woocommerce_active() ) {
		$term = get_term( $term_id, 'product_cat' );

		if ( ! $term instanceof WP_Term ) {
			return '';
		}

		$products = wc_get_products(
			array(
				'limit'    => 1,
				'status'   => 'publish',
				'category' => array( $term->slug ),
				'return'   => 'objects',
			)
		);

		if ( ! empty( $products ) && $products[0] instanceof WC_Product ) {
			return wp_get_attachment_image_url( $products[0]->get_image_id(), $size );
		}
	}

	return '';
}

function oninova_home_get_category_slider_image_urls( $categories, $size = 'medium_large' ) {
	if ( ! oninova_home_is_woocommerce_active() || empty( $categories ) ) {
		return array();
	}

	$images              = array();
	$used_attachment_ids = array();

	foreach ( $categories as $term ) {
		if ( ! $term instanceof WP_Term || empty( $term->slug ) ) {
			continue;
		}

		$term_thumbnail_id = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );

		if ( $term_thumbnail_id ) {
			$term_image_url = wp_get_attachment_image_url( $term_thumbnail_id, $size );

			if ( $term_image_url ) {
				$images[ (int) $term->term_id ] = $term_image_url;
				$used_attachment_ids[]          = $term_thumbnail_id;
				continue;
			}
		}

		$product_ids = wc_get_products(
			array(
				'limit'    => 12,
				'status'   => 'publish',
				'category' => array( $term->slug ),
				'orderby'  => 'rand',
				'return'   => 'ids',
			)
		);

		if ( empty( $product_ids ) ) {
			continue;
		}

		$selected_image_id  = 0;
		$selected_image_url = '';
		$fallback_image_id  = 0;
		$fallback_image_url = '';

		foreach ( $product_ids as $product_id ) {
			$candidate_ids = array();
			$thumbnail_id  = get_post_thumbnail_id( $product_id );

			if ( $thumbnail_id ) {
				$candidate_ids[] = (int) $thumbnail_id;
			}

			$gallery_ids = get_post_meta( $product_id, '_product_image_gallery', true );

			if ( is_string( $gallery_ids ) && '' !== trim( $gallery_ids ) ) {
				$candidate_ids = array_merge(
					$candidate_ids,
					array_map(
						'absint',
						array_filter(
							array_map( 'trim', explode( ',', $gallery_ids ) )
						)
					)
				);
			}

			$candidate_ids = array_values( array_unique( array_filter( $candidate_ids ) ) );

			foreach ( $candidate_ids as $candidate_id ) {
				$image_url = wp_get_attachment_image_url( $candidate_id, $size );

				if ( ! $image_url ) {
					continue;
				}

				if ( ! $fallback_image_id ) {
					$fallback_image_id  = (int) $candidate_id;
					$fallback_image_url = $image_url;
				}

				if ( in_array( $candidate_id, $used_attachment_ids, true ) ) {
					continue;
				}

				$selected_image_id  = (int) $candidate_id;
				$selected_image_url = $image_url;
				break 2;
			}
		}

		if ( ! $selected_image_id && $fallback_image_id && $fallback_image_url ) {
			$selected_image_id  = $fallback_image_id;
			$selected_image_url = $fallback_image_url;
		}

		if ( $selected_image_id && $selected_image_url ) {
			$images[ (int) $term->term_id ] = $selected_image_url;
			$used_attachment_ids[]          = $selected_image_id;
		}
	}

	return $images;
}

function oninova_home_get_home_slides() {
	return array( oninova_home_get_custom_hero_slide() );
}

function oninova_home_get_featured_categories( $limit = 4 ) {
	$cards = array();
	$terms = oninova_home_get_product_categories( $limit );

	foreach ( $terms as $term ) {
		$cards[] = array(
			'title'       => $term->name,
			'description' => $term->description ? wp_trim_words( wp_strip_all_tags( $term->description ), 16 ) : __( 'High-visibility category tile for merchandising-rich store sections.', 'oninova-home' ),
			'url'         => get_term_link( $term ),
			'count'       => (int) $term->count,
			'image'       => oninova_home_get_term_image_url( $term, 'large' ),
		);
	}

	return $cards;
}

function oninova_home_get_hero_shortcuts() {
	$shop_url = oninova_home_shop_url();
	$terms    = oninova_home_get_product_categories( 2 );

	return array(
		'primary'   => array(
			array(
				'label' => __( 'Offers', 'oninova-home' ),
				'url'   => $shop_url,
				'icon'  => 'announce',
			),
			array(
				'label' => __( 'Departments', 'oninova-home' ),
				'url'   => ! empty( $terms[0] ) ? get_term_link( $terms[0] ) : $shop_url,
				'icon'  => 'layout',
			),
			array(
				'label' => __( 'Collections', 'oninova-home' ),
				'url'   => ! empty( $terms[1] ) ? get_term_link( $terms[1] ) : $shop_url,
				'icon'  => 'box',
			),
			array(
				'label' => __( 'New In', 'oninova-home' ),
				'url'   => $shop_url,
				'icon'  => 'spark',
			),
		),
		'secondary' => array(
			array(
				'label' => __( 'Wishlist', 'oninova-home' ),
				'url'   => home_url( '/wishlist/' ),
				'icon'  => 'heart',
			),
			array(
				'label' => __( 'Account', 'oninova-home' ),
				'url'   => oninova_home_account_url(),
				'icon'  => 'user',
			),
			array(
				'label' => __( 'Cart', 'oninova-home' ),
				'url'   => oninova_home_cart_url(),
				'icon'  => 'cart',
			),
		),
	);
}

function oninova_home_get_home_sections( $limit = 3 ) {
	$sections           = array();
	$default_terms      = oninova_home_get_product_categories( 0 );
	$configured_term_ids = array();
	$used_term_ids      = array();
	$copy              = array(
		__( 'Merchandised for high-velocity products and clean category storytelling.', 'oninova-home' ),
		__( 'A strong category split with editorial copy, product highlights, and direct call-to-action.', 'oninova-home' ),
		__( 'Styled for a large-catalog WooCommerce experience with fast scanning and clear action points.', 'oninova-home' ),
	);

	for ( $slot = 1; $slot <= (int) $limit; $slot++ ) {
		$configured_term_ids[ $slot ] = oninova_home_sanitize_home_section_category(
			get_theme_mod( 'oninova_home_home_section_' . $slot . '_category', 0 )
		);
	}

	for ( $slot = 1; $slot <= (int) $limit; $slot++ ) {
		$term = oninova_home_get_home_section_term( $slot, $default_terms, $configured_term_ids, $used_term_ids );

		if ( ! $term instanceof WP_Term ) {
			continue;
		}

		$image = oninova_home_get_customizer_image_url( 'oninova_home_home_section_' . $slot . '_image' );

		if ( ! $image ) {
			$image = oninova_home_get_term_image_url( $term, 'large' );
		}

		$used_term_ids[] = (int) $term->term_id;

		$sections[] = array(
			'term_id'     => (int) $term->term_id,
			'title'       => $term->name,
			'description' => $term->description ? wp_trim_words( wp_strip_all_tags( $term->description ), 24 ) : $copy[ ( $slot - 1 ) % count( $copy ) ],
			'url'         => get_term_link( $term ),
			'image'       => $image,
			'count'       => (int) $term->count,
		);
	}

	return $sections;
}

function oninova_home_get_product_query_args( $mode = 'new', $limit = 5, $term_id = 0 ) {
	$args = array(
		'post_type'           => 'product',
		'post_status'         => 'publish',
		'posts_per_page'      => (int) $limit,
		'ignore_sticky_posts' => true,
	);

	if ( ! oninova_home_is_woocommerce_active() ) {
		return $args;
	}

	$tax_query = array();

	if ( $term_id ) {
		$tax_query[] = array(
			'taxonomy' => 'product_cat',
			'field'    => 'term_id',
			'terms'    => (int) $term_id,
		);
	}

	if ( 'featured' === $mode ) {
		$tax_query[] = array(
			'taxonomy' => 'product_visibility',
			'field'    => 'name',
			'terms'    => 'featured',
		);
	}

	if ( 'sale' === $mode ) {
		$ids            = wc_get_product_ids_on_sale();
		$args['post__in'] = ! empty( $ids ) ? $ids : array( 0 );
	}

	if ( 'top-rated' === $mode ) {
		$args['meta_key'] = '_wc_average_rating';
		$args['orderby']  = array(
			'meta_value_num' => 'DESC',
			'date'           => 'DESC',
		);
	} else {
		$args['orderby'] = 'date';
		$args['order']   = 'DESC';
	}

	if ( ! empty( $tax_query ) ) {
		$args['tax_query'] = $tax_query;
	}

	return $args;
}

function oninova_home_get_product_brand( $product ) {
	$taxonomies = array( 'product_brand', 'pa_brand', 'brand' );

	foreach ( $taxonomies as $taxonomy ) {
		if ( ! taxonomy_exists( $taxonomy ) ) {
			continue;
		}

		$terms = get_the_terms( $product->get_id(), $taxonomy );

		if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
			return $terms[0]->name;
		}
	}

	return '';
}

function oninova_home_get_product_category_line( $product, $limit = 2 ) {
	$terms = get_the_terms( $product->get_id(), 'product_cat' );

	if ( empty( $terms ) || is_wp_error( $terms ) ) {
		return '';
	}

	$terms = array_slice( $terms, 0, $limit );

	return implode( ', ', wp_list_pluck( $terms, 'name' ) );
}

function oninova_home_get_product_copy( $product ) {
	$copy = $product->get_short_description();

	if ( ! $copy ) {
		$copy = $product->get_description();
	}

	if ( ! $copy ) {
		$copy = __( 'Built for the same dense, discovery-first shopping flow as the reference storefront.', 'oninova-home' );
	}

	return wp_trim_words( wp_strip_all_tags( $copy ), 24 );
}

function oninova_home_get_product_card_price_html( $product ) {
	if ( ! $product instanceof WC_Product ) {
		return '';
	}

	$zero_decimals = static function () {
		return 0;
	};

	add_filter( 'wc_get_price_decimals', $zero_decimals );
	$price_html = $product->get_price_html();
	remove_filter( 'wc_get_price_decimals', $zero_decimals );

	return $price_html;
}
