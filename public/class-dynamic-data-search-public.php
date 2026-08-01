<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
/**
 * The public-facing functionality of the plugin.
 * enqueue the public-facing stylesheet and JavaScript.
 */
class DDSP_Dynamic_Data_Search_Public {

	private $ddsp_plugin_name;
	private $ddsp_version;
	
	// Design settings
	private $ddsp_font_color;
    private $ddsp_button_bg;
    private $ddsp_grid_bg;
	private $ddsp_button_hover;
	private $ddsp_button_text;
	private $ddsp_button_hover_text;

	/**
	 * Initialize the class and set its properties.
	 */
	public function __construct( $ddsp_plugin_name, $ddsp_version ) {

		$this->ddsp_plugin_name = $ddsp_plugin_name;
		$this->ddsp_version = $ddsp_version;

		// Initialize properties
		$this->ddsp_font_color        = '';
		$this->ddsp_button_bg         = '';
		$this->ddsp_grid_bg           = '';
		$this->ddsp_button_hover      = '';
		$this->ddsp_button_text       = '';
		$this->ddsp_button_hover_text = '';

		add_shortcode('ddsp_data_search', array($this, 'ddsp_data_search_display'));

		// AJAX Actions
        add_action( 'wp_ajax_ddsp_data_search_callback', array( $this, 'ddsp_data_search_callback' ) );
        add_action( 'wp_ajax_nopriv_ddsp_data_search_callback', array( $this, 'ddsp_data_search_callback' ) );

		add_action('wp_ajax_ddsp_load_more_results', [$this, 'ddsp_load_more_results']);
    	add_action('wp_ajax_nopriv_ddsp_load_more_results', [$this, 'ddsp_load_more_results']);

		// Override search.php with our plugin template
		add_filter('template_include', array($this, 'ddsp_override_search_template'));

		// Load saved design settings after WP is ready
        add_action( 'wp', array( $this, 'ddsp_load_design_settings' ) );
	}

	public function ddsp_load_design_settings() {
        $this->ddsp_font_color = get_option( 'ddsp_font_color', '#000000' );
        $this->ddsp_button_bg  = get_option( 'ddsp_button_bg_color', '#2271b1' );
        $this->ddsp_grid_bg    = get_option( 'ddsp_grid_bg_color', '#ffffff' );
        $this->ddsp_button_hover    = get_option( 'ddsp_button_hover_color', '#1a5a91' );
        $this->ddsp_button_text    = get_option( 'ddsp_button_text_color', '#ffffff' );
		$this->ddsp_button_hover_text = get_option( 'ddsp_button_hover_text_color', '#ffffff' );
    }

	/**
	 * Register the stylesheets for the public-facing side of the site.
	 */
	public function ddsp_enqueue_styles() {
		wp_enqueue_style( $this->ddsp_plugin_name, plugin_dir_url( __FILE__ ) . 'css/dynamic-data-search-public.css', array(), $this->ddsp_version, 'all' );

		// Fetch color options
		$ddsp_font_color   = get_option( 'ddsp_font_color', '#000000' );
		$ddsp_button_bg    = get_option( 'ddsp_button_bg_color', '#2271b1' );
		$ddsp_button_hover = get_option( 'ddsp_button_hover_color', '#1a5a91' );
		$ddsp_button_text  = get_option( 'ddsp_button_text_color', '#ffffff' );
		$ddsp_grid_bg      = get_option( 'ddsp_grid_bg_color', '#ffffff' );
		$ddsp_button_hover_text = get_option( 'ddsp_button_hover_text_color', '#ffffff' );

		// Create CSS variables block
		$custom_css = "
			:root {
				--ddsp-font-color: {$ddsp_font_color};
				--ddsp-button-bg: {$ddsp_button_bg};
				--ddsp-button-hover: {$ddsp_button_hover};
				--ddsp-button-text: {$ddsp_button_text};
				--ddsp-grid-bg: {$ddsp_grid_bg};
				--ddsp-button-hover-text: {$ddsp_button_hover_text};
			}
		";
		// Add the inline CSS *after* your stylesheet
		wp_add_inline_style( $this->ddsp_plugin_name, $custom_css );
	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
	 */
	public function ddsp_enqueue_scripts() {
		wp_enqueue_script( $this->ddsp_plugin_name, plugin_dir_url( __FILE__ ) . 'js/dynamic-data-search-public.js', array( 'jquery' ), $this->ddsp_version, true );
		wp_localize_script( $this->ddsp_plugin_name, 'ddsp_search_ajax_obj', array('ajaxurl'=> admin_url('admin-ajax.php'), 'nonce'     => wp_create_nonce('ddsp_search_nonce'), 'site_url'  => home_url('/')));
	}

	public function ddsp_data_search_display() {
		ob_start(); ?>
		<div class="ddsp-search_bar">
			<div class="ddsp-search_input">
				<?php 
				// phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized ?>
				<input type="text" name="s" placeholder="<?php esc_attr_e( 'Search', 'dynamic-data-search' ); ?>" value="<?php echo ( isset($_GET['s']) && !empty($_GET['s']) )? esc_attr( wp_unslash( $_GET['s'] ) ) : ''; ?>" id="ddsp-input-btn">
				<a href="javascript:void(0)" id="ddsp-search-btn" aria-label="Search">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="ddsp-icon-search">
						<path d="M10 2a8 8 0 105.293 14.707l4.5 4.5a1 1 0 001.414-1.414l-4.5-4.5A8 8 0 0010 2zm0 2a6 6 0 110 12A6 6 0 0110 4z"/>
					</svg>
				</a>
				<a href="javascript:void(0)" id="ddsp-close-btn" class="ddsp-hide" aria-label="Close">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="ddsp-icon-close">
						<path d="M18.3 5.71a1 1 0 00-1.41 0L12 10.59 7.11 5.7a1 1 0 10-1.41 1.42L10.59 12l-4.9 4.89a1 1 0 101.41 1.42L12 13.41l4.89 4.9a1 1 0 001.42-1.42L13.41 12l4.9-4.89a1 1 0 000-1.4z"/>
					</svg>
				</a>
			</div>
			<div class="ddsp-search_result"></div>
		</div>
		<?php return ob_get_clean();
	}

	public function ddsp_highlight_keyword( $ddsp_text, $ddsp_keyword ) {
		$ddsp_safe_text = esc_html( $ddsp_text );
		return preg_replace( "/(" . preg_quote( $ddsp_keyword, '/' ) . ")/i", '<mark>$1</mark>', $ddsp_safe_text );
	}

	public function ddsp_data_search_callback() {
		check_ajax_referer('ddsp_search_nonce', 'nonce');
	
		// $ddsp_keyword = sanitize_text_field( wp_unslash( $_POST['keyword'] ) );
		$ddsp_keyword = isset( $_POST['keyword'] ) ? sanitize_text_field( wp_unslash( $_POST['keyword'] ) ) : '';

	
		if (empty($ddsp_keyword)) {
			wp_send_json_success(['html' => '<p>No keyword provided.</p>', 'total_results' => 0]);
		}
	
		ob_start();
		$ddsp_total_results = 0;
	
		echo '<div class="ddsp-result-list">';

		// Get selected taxonomies from settings
		$ddsp_allowed_taxonomies = get_option('ddsp_allowed_taxonomies', []);

		// If none selected → use all
		if (empty($ddsp_allowed_taxonomies)) {
			$ddsp_allowed_taxonomies = get_taxonomies(['public' => true], 'names');
		}
		$ddsp_taxonomies = $ddsp_allowed_taxonomies;
	
		foreach ($ddsp_taxonomies as $ddsp_taxonomy) {
			$ddsp_terms = get_terms([
				'taxonomy'   => $ddsp_taxonomy,
				'hide_empty' => false,
				'number'     => 2,
				'search'     => $ddsp_keyword,
			]);
	
			if (!empty($ddsp_terms) && !is_wp_error($ddsp_terms)) {
				$ddsp_total_results += count($ddsp_terms);
                $ddsp_tax_obj = get_taxonomy($ddsp_taxonomy);
                $ddsp_tax_label = $ddsp_tax_obj->labels->name;
                ?>
				<?php
				// Display group title
				echo '<div class="ddsp-search-group"><h4 class="ddsp-headings">' . esc_html($ddsp_tax_label) . '</h4><div class="ddsp-search-list"><ul>';
	
				foreach ($ddsp_terms as $ddsp_term) {
					$ddsp_name = $this->ddsp_highlight_keyword($ddsp_term->name, $ddsp_keyword);
					$ddsp_desc = !empty($ddsp_term->description) ? $this->ddsp_highlight_keyword(wp_trim_words($ddsp_term->description, 15), $ddsp_keyword) : '';
	
					echo '<li class="ddsp-search-item ddsp-item-border">'
						. '<a href="' . esc_url( get_term_link( $ddsp_term ) ) . '">'
							. '<h6 class="ddsp-headings">' . wp_kses( $ddsp_name, ['mark' => []] ) . '</h6>';

							if ( ! empty( $ddsp_desc ) ) {
								echo '<p>' . wp_kses( $ddsp_desc, ['mark' => []] ) . '</p>';
							}

					echo    '</a>' . '</li>';
				}
	
				echo '</ul></div></div>';
			}
		}
		// Get selected post types from settings
		$ddsp_allowed_post_types = get_option('ddsp_allowed_post_types', []);
				
		// If no post types selected, use all public post types
		if (empty($ddsp_allowed_post_types)) {
			$ddsp_post_types = get_post_types(['public' => true], 'names');
		} else {
			$ddsp_post_types = $ddsp_allowed_post_types;
		}
		$ddsp_post_types = $ddsp_post_types; // already set above based on settings
	
		foreach ($ddsp_post_types as $ddsp_post_type) {
			$ddsp_query = new WP_Query([
				'post_type'      => $ddsp_post_type,
				'posts_per_page' => 2,
				's'              => $ddsp_keyword,
				'post_status'    => 'publish'
			]);
			if ($ddsp_query->have_posts()) {
				$ddsp_total_results += $ddsp_query->found_posts;
	
				echo '<div class="ddsp-search-group"><h4 class="ddsp-headings">' . esc_html( ucfirst( $ddsp_post_type ) ) . '</h4>';
				echo '<div class="ddsp-search-list"><ul>';
	
				while ($ddsp_query->have_posts()) {
					$ddsp_query->the_post();
	
					$ddsp_title = $this->ddsp_highlight_keyword(get_the_title(), $ddsp_keyword);
					$ddsp_excerpt = $this->ddsp_highlight_keyword(wp_trim_words(get_the_excerpt(), 15), $ddsp_keyword);
					
					echo '<li class="ddsp-item-border ddsp-search-item"><a href="' . esc_url( get_permalink() ) . '"><h6 class="ddsp-headings">' . wp_kses($ddsp_title, array( 'mark' => array() )) . '</h6></a>';
					$ddsp_content = wp_strip_all_tags(get_the_content());
					if (stripos($ddsp_content, $ddsp_keyword) !== false) {
						$ddsp_start = stripos($ddsp_content, $ddsp_keyword);
						$ddsp_excerpt = substr($ddsp_content, max(0, $ddsp_start - 50), strlen($ddsp_keyword) + 100);
						if ( !empty( $ddsp_excerpt ) ) {
							$ddsp_highlighted = preg_replace("/(" . preg_quote($ddsp_keyword, '/') . ")/i", '<mark>$1</mark>', $ddsp_excerpt);
							echo '<p class="ddsp-exerpt-content"><a href="' . esc_url( get_permalink() ) . '">... '. wp_kses($ddsp_highlighted, array('mark' => array())) . ' ...</a></p>';
						}
					}
					if ( function_exists('wc_get_product') && get_post_type() === 'product' ) {
						$ddsp_product = wc_get_product( get_the_ID() );
						$ddsp_short_desc = wp_strip_all_tags( $ddsp_product->get_short_description() );
					
						if ( stripos( $ddsp_short_desc, $ddsp_keyword ) !== false ) {
							if ( !empty( $ddsp_short_desc ) ) {
								$ddsp_highlighted = preg_replace("/(" . preg_quote($ddsp_keyword, '/') . ")/i", '<mark>$1</mark>', $ddsp_short_desc);
								echo '<p class="ddsp-exerpt-content"><a href="' . esc_url( get_permalink() ) . '">' . wp_kses($ddsp_highlighted, array('mark' => array())) . '</a></p></li>';
							}
						}
					}
				}
				echo '</ul></div></div>';
			}
			wp_reset_postdata();
		}

		/* ---------------------------------------------------------
		*  NEW: Search Gutenberg Templates (wp_template + wp_template_part)
		* --------------------------------------------------------- */
		$ddsp_enable_gutenberg_search = ( get_option( 'ddsp_search_gutenberg_templates', '0' ) === '1' );
		if ( $ddsp_enable_gutenberg_search ) {
			// Gutenberg search enabled		

			$ddsp_gb_templates = new WP_Query([
				'post_type'      => ['wp_template', 'wp_template_part'],
				'posts_per_page' => 2,
				's'              => $ddsp_keyword,
				'post_status'    => 'publish'
			]);
			if ($ddsp_gb_templates->have_posts()) {
				$ddsp_total_results += $ddsp_gb_templates->found_posts;
				echo '<div class="ddsp-search-group wp_template_part"><h4 class="ddsp-headings">Templates</h4>';
				echo '<div class="ddsp-search-list"><ul>';
		
				while ($ddsp_gb_templates->have_posts()) {
					$ddsp_gb_templates->the_post();
		
					$ddsp_title = $this->ddsp_highlight_keyword(get_the_title(), $ddsp_keyword);
					/* ------------------------------------------------
					* SMART URL DETECTION FOR TEMPLATES
					* ------------------------------------------------ */
					$ddsp_slug = get_post_field( 'post_name', get_the_ID() );
					$ddsp_url  = get_edit_post_link(); // fallback (template has no real URL)

					// Map template usage to front-end pages
					if ( strpos( $ddsp_slug, 'front' ) !== false || strpos( $ddsp_slug, 'home' ) !== false ) {
						$ddsp_url = home_url('/');
					}
					elseif ( strpos( $ddsp_slug, 'archive' ) !== false ) {
						$ddsp_url = get_post_type_archive_link( 'post' ); // default posts archive
					}
					elseif ( strpos( $ddsp_slug, 'search' ) !== false ) {
						$ddsp_url = home_url('/?s=');
					}
					elseif ( strpos( $ddsp_slug, '404' ) !== false ) {
						$ddsp_url = home_url('/404');
					}
					// template parts do not have URLs → keep edit link

					echo '<li class="ddsp-item-border ddsp-search-item"><a href="' . esc_url( get_permalink() ) . '"><h6 class="ddsp-headings">' . wp_kses($ddsp_title, array( 'mark' => array() )) . '</h6></a>';
					$ddsp_content = wp_strip_all_tags(get_the_content());
					if (stripos($ddsp_content, $ddsp_keyword) !== false) {
						$ddsp_start = stripos($ddsp_content, $ddsp_keyword);
						$ddsp_excerpt = substr($ddsp_content, max(0, $ddsp_start - 50), strlen($ddsp_keyword) + 100);
						if ( ! empty( $ddsp_excerpt ) ) {
							$ddsp_highlighted = preg_replace("/(" . preg_quote($ddsp_keyword, '/') . ")/i", '<mark>$1</mark>', $ddsp_excerpt);
							echo '<p class="ddsp-exerpt-content"><a href="' . esc_url( get_permalink() ) . '">... '. wp_kses($ddsp_highlighted, array('mark' => array())) . ' ...</a></p>';
						}
					}
					echo '</li>';

				}
		
				echo '</ul></div></div>';
			}
		
			wp_reset_postdata();
		}

		
	
		echo '</div>';
	
		$ddsp_html = ob_get_clean();
	
		if ($ddsp_total_results === 0) {
			wp_send_json_success(['html' => '<p>No results found.</p>', 'total_results' => 0]);
		} else {
			wp_send_json_success(['html' => $ddsp_html, 'total_results' => $ddsp_total_results]);
		}    
	}

	public function ddsp_override_search_template($ddsp_template) {

		// Check if admin has disabled custom search override
		$ddsp_enable_custom_search = get_option('ddsp_enable_custom_search', '1');
		if ( $ddsp_enable_custom_search !== '1' ) {
			return $ddsp_template; // Use theme’s search.php
		}
		// If enabled & it's a search page → use plugin template
		if ( is_search() ) {
			$ddsp_custom_template = plugin_dir_path(__FILE__) . 'partials/custom-search-template.php';
	
			if ( file_exists( $ddsp_custom_template ) ) {
				return $ddsp_custom_template;
			}
		}
		return $ddsp_template;		
	}

	public function ddsp_load_more_results() {
		check_ajax_referer('ddsp_search_nonce', 'nonce');
	
		$ddsp_paged     = isset($_POST['page']) ? intval($_POST['page']) : 1;
		$ddsp_post_type = isset($_POST['post_type']) ? sanitize_text_field( wp_unslash( $_POST['post_type'] ) ) : '';
		$ddsp_keyword = isset($_POST['keyword']) ? sanitize_text_field( wp_unslash( $_POST['keyword'] ) ) : '';
	
		// Get layout from admin setting (grid / list)
		$ddsp_layout = get_option('ddsp_search_layout', 'grid');
	
		// Posts per page based on WP Reading Settings
		$ddsp_posts_per_page = get_option('posts_per_page');
	
		$ddsp_args = [
			'post_type'      => $ddsp_post_type,
			'posts_per_page' => $ddsp_posts_per_page,
			'paged'          => $ddsp_paged,
			's'              => $ddsp_keyword,
			'post_status'    => 'publish',
		];
	
		$ddsp_query = new WP_Query($ddsp_args);
		
		ob_start();
	
		if ($ddsp_query->have_posts()) {
				
			while ($ddsp_query->have_posts()) : $ddsp_query->the_post();
	
				if ($ddsp_layout === 'grid') : ?>
	
					<!-- GRID Layout Card (same as template) -->
					<article class="ddsp-search-card">
						<a href="<?php the_permalink(); ?>" class="ddsp-search-thumb">
							<?php
							if (has_post_thumbnail()) {
								the_post_thumbnail('medium');
							} else {
								echo '<img src="' . esc_url(plugin_dir_url(__FILE__) . 'images/woocommerce-placeholder.webp'). '" alt="Default Image" title="Default Image" class="ddsp-default-image" />';
							}
							?>
						</a>
						<div class="ddsp-search-content">
							<h2 class="ddsp-headings">
								<a href="<?php the_permalink(); ?>">
									<?php echo wp_kses($this->ddsp_highlight_keyword(get_the_title(), $ddsp_keyword), array('mark'=> array())); ?>
								</a>
							</h2>
							<?php
							$ddsp_content = wp_strip_all_tags(get_the_content());
							if (stripos($ddsp_content, $ddsp_keyword) !== false) {
								$ddsp_start = stripos($ddsp_content, $ddsp_keyword);
								$ddsp_excerpt = substr($ddsp_content, max(0, $ddsp_start - 50), strlen($ddsp_keyword) + 100);
								if ( !empty( $ddsp_excerpt ) ) {
									echo '<p class="ddsp-exerpt-content"><a href="' . esc_url( get_permalink() ) . '">... ' . wp_kses($this->ddsp_highlight_keyword($ddsp_excerpt, $ddsp_keyword), array('mark' => array())) . ' ...</a></p>';
								}
							}
	
							if ( function_exists('wc_get_product') && get_post_type() === 'product' ) {
								$ddsp_product = wc_get_product( get_the_ID() );
								$ddsp_short_desc = wp_strip_all_tags( $ddsp_product->get_short_description() );
							
								if ( stripos( $ddsp_short_desc, $ddsp_keyword ) !== false ) {
									if ( !empty( $ddsp_short_desc ) ) {
										echo '<p class="ddsp-exerpt-content"><a href="' . esc_url( get_permalink() ) . '">' . wp_kses($this->ddsp_highlight_keyword($ddsp_short_desc, $ddsp_keyword), array('mark' => array())) . '</a></p>';
									}
								}
							}
							?>
						</div>
					</article>
	
				<?php else : ?>
	
					<!-- LIST Layout (same as template) -->
					<li class="ddsp-item-border ddsp-search-item">
						<a href="<?php the_permalink(); ?>">
							<h6 class="ddsp-headings"><?php echo wp_kses($this->ddsp_highlight_keyword(get_the_title(), $ddsp_keyword), array('mark' => array())); ?></h6>
						</a>
						<?php
						$ddsp_content = wp_strip_all_tags(get_the_content());
						if (stripos($ddsp_content, $ddsp_keyword) !== false) {
							$ddsp_start = stripos($ddsp_content, $ddsp_keyword);
							$ddsp_excerpt = substr($ddsp_content, max(0, $ddsp_start - 50), strlen($ddsp_keyword) + 100);
							if ( !empty( $ddsp_excerpt ) ) {
								$ddsp_highlighted = preg_replace("/(" . preg_quote($ddsp_keyword, '/') . ")/i", '<mark>$1</mark>', esc_html($ddsp_excerpt));
								echo '<p class="ddsp-exerpt-content"><a href="' . esc_url( get_permalink() ) . '">... ' . wp_kses($ddsp_highlighted, array('mark' => array())) . ' ...</a></p>';
							}
						}
						if ( function_exists('wc_get_product') && get_post_type() === 'product' ) {
							$ddsp_product = wc_get_product( get_the_ID() );
							$ddsp_short_desc = wp_strip_all_tags( $ddsp_product->get_short_description() );
						
							if ( stripos( $ddsp_short_desc, $ddsp_keyword ) !== false ) {
								if ( !empty( $ddsp_short_desc ) ) {
								$ddsp_highlighted = preg_replace("/(" . preg_quote($ddsp_keyword, '/') . ")/i", '<mark>$1</mark>', esc_html($ddsp_short_desc));
									echo '<p class="ddsp-exerpt-content"><a href="' . esc_url( get_permalink() ) . '">' . wp_kses($ddsp_highlighted, array('mark' => array())) . '</a></p>';
								}
							}
						}
						?>
					</li>
	
				<?php endif;
	
			endwhile;
	
			wp_reset_postdata();
		}
			
		$html = ob_get_clean();
		
		wp_send_json_success(
			array(
				'html' => $html,
			)
		);
		
		wp_die();
	}	
}