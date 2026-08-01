<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

get_header();
$ddsp_keyword = get_search_query();
$ddsp_total_results = 0;

// Get search layout from settings ('grid' or 'list')
$ddsp_layout = get_option('ddsp_search_layout', 'grid');

/* Reusable function to highlight keywords */
if (!function_exists('ddsp_highlight_text')) {
        function ddsp_highlight_text($ddsp_text, $ddsp_keyword) {
        return preg_replace("/(" . preg_quote($ddsp_keyword, '/') . ")/i", '<mark>$1</mark>', esc_html($ddsp_text));
    }
}
?>

<div class="ddsp-search-page">
    <!-- Search Bar -->
    <div class="ddsp-search_bar">
			<div class="ddsp-search_input">
                <form action="<?php echo esc_url(home_url('/')); ?>" method="get">
                    <input type="text" name="s" placeholder="<?php esc_attr_e( 'Search...', 'dynamic-data-search' ); ?>" value="<?php echo esc_attr($ddsp_keyword); ?>" class="ddsp-cus-search-tmp-bar">
                    <a href="javascript:void(0)" id="ddsp-search-btn" aria-label="Search">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="ddsp-icon-search">
						<path d="M10 2a8 8 0 105.293 14.707l4.5 4.5a1 1 0 001.414-1.414l-4.5-4.5A8 8 0 0010 2zm0 2a6 6 0 110 12A6 6 0 0110 4z"/>
					</svg>
				</a>
                </form>
			</div>
		</div>
    <?php
    /* 1. Get Taxonomy Matches */
    $ddsp_taxonomy_results = [];
    $ddsp_allowed_taxonomies = get_option('ddsp_allowed_taxonomies', []);

    if (empty($ddsp_allowed_taxonomies)) {
        $ddsp_taxonomies = get_taxonomies(['public' => true], 'names');
    } else {
        $ddsp_taxonomies = $ddsp_allowed_taxonomies;
    }
    foreach ($ddsp_taxonomies as $ddsp_taxonomy) {
        $ddsp_terms = get_terms([
            'taxonomy'   => $ddsp_taxonomy,
            'hide_empty' => false,
            'search'     => $ddsp_keyword,
        ]);
    
        if (!empty($ddsp_terms) && !is_wp_error($ddsp_terms)) {
            $ddsp_taxonomy_results[$ddsp_taxonomy] = $ddsp_terms;
            $ddsp_total_results += count($ddsp_terms);
        }
    }
    
    /* 2. Get Post Type Matches */
    $ddsp_post_results = [];
    $ddsp_allowed_post_types = get_option('ddsp_allowed_post_types', []);

    if (empty($ddsp_allowed_post_types)) {
        $ddsp_post_types = get_post_types(['public' => true], 'names');
    } else {
        $ddsp_post_types = $ddsp_allowed_post_types;
    }

    foreach ($ddsp_post_types as $ddsp_post_type) {
        $ddsp_query = new WP_Query([
            'post_type'      => $ddsp_post_type,
            'posts_per_page' => get_option('posts_per_page'),
            'paged' => 1,
            's'              => $ddsp_keyword,
            'post_status'    => 'publish'
        ]);

        if ($ddsp_query->have_posts()) {
            $ddsp_post_results[$ddsp_post_type] = $ddsp_query;
            $ddsp_total_results += $ddsp_query->found_posts;
        }
    }
    ?>

    <!-- Show Total Count -->
    <div class="ddsp-search-header">
        <h1 class="ddsp-headings"><?php echo esc_html( $ddsp_total_results ); ?><?php esc_html_e( ' Results found for ', 'dynamic-data-search' ); ?>"<strong><?php echo esc_html( $ddsp_keyword ); ?></strong>"</h1>
    </div>
 
    <div class="ddsp-search-groups ddsp-def-search_result">
        <!-- Taxonomy Results -->
        <?php foreach ($ddsp_taxonomy_results as $ddsp_taxonomy => $ddsp_terms): ?>
            <div class="ddsp-search-group">
                <?php
                $ddsp_tax_obj = get_taxonomy($ddsp_taxonomy);
                $ddsp_tax_label = $ddsp_tax_obj->labels->name;
                ?>
                <h4 class="ddsp-headings"><?php echo esc_html($ddsp_tax_label); ?></h4>
                <div class="ddsp-search-list">
                    <ul>
                        <?php foreach ($ddsp_terms as $ddsp_term): ?>
                            <?php
                            $ddsp_name = ddsp_highlight_text($ddsp_term->name, $ddsp_keyword);
                            $ddsp_desc = !empty($ddsp_term->description) ? ddsp_highlight_text(wp_trim_words($ddsp_term->description, 15), $ddsp_keyword) : '';
                            echo '<li class="ddsp-search-item ddsp-item-border">'
                                . '<a href="' . esc_url( get_term_link( $ddsp_term ) ) . '">'
                                    . '<h6 class="ddsp-headings">' . wp_kses( $ddsp_name, array( 'mark' => array() ) ) . '</h6>';

                            if ( ! empty( $ddsp_desc ) ) {
                                echo '<p>' . wp_kses( $ddsp_desc, array( 'mark' => array() ) ). '</p>';
                            }

                            echo '</a>'. '</li>';

                        endforeach; ?>
                    </ul>
                </div>
            </div>
        <?php endforeach; ?>
       <!-- Post Results -->
        <?php foreach ($ddsp_post_results as $ddsp_post_type => $ddsp_query): ?>
            <div class="ddsp-search-group">
               
                <?php if ($ddsp_layout === 'grid'): ?>
                    <h4 class="ddsp-headings"><?php echo esc_html(ucfirst(str_replace('_', ' ', $ddsp_post_type))); ?></h4>
                    <div class="ddsp-search-grid">
                        <?php while ($ddsp_query->have_posts()): $ddsp_query->the_post(); ?>
                            <article class="ddsp-search-card">
                                <a href="<?php the_permalink(); ?>" class="ddsp-search-thumb">
                                    <?php if (has_post_thumbnail()){ 
                                        the_post_thumbnail('medium');
                                    }
                                    else {
                                        echo '<img src="' . esc_url( plugin_dir_url( __FILE__ ) . '../images/default-placeholder.jpg' ) . '" alt="Default Image" title="Default Image" class="ddsp-default-image" />';
                                    }                                 
                                    ?>
                                </a>
                                <div class="ddsp-search-content">
                                    <h2 class="ddsp-headings"><a href="<?php the_permalink(); ?>">
                                    <?php echo wp_kses( ddsp_highlight_text( get_the_title(), $ddsp_keyword ), array( 'mark' => array() ) ); ?>
                                    </a></h2>
                                    <?php              
                                    $ddsp_content = wp_strip_all_tags(get_the_content());
                                    if (stripos($ddsp_content, $ddsp_keyword) !== false) {
                                        $ddsp_start = stripos($ddsp_content, $ddsp_keyword);
                                        $ddsp_excerpt = substr($ddsp_content, max(0, $ddsp_start - 50), strlen($ddsp_keyword) + 100);
                                        if ( !empty( $ddsp_excerpt ) ) {
                                            echo '<p class="ddsp-exerpt-content"><a href="' . esc_url( get_permalink() ) . '">... ' . wp_kses( ddsp_highlight_text( $ddsp_excerpt, $ddsp_keyword ), array( 'mark' => array() ) ) . ' ...</a></p>';
                                        }
                                    }

                                    if ( function_exists('wc_get_product') && get_post_type() === 'product' ) {
                                        $ddsp_product = wc_get_product( get_the_ID() );
                                        $ddsp_short_desc = wp_strip_all_tags( $ddsp_product->get_short_description() );
                                    
                                        if ( stripos( $ddsp_short_desc, $ddsp_keyword ) !== false ) {
                                            if ( !empty( $ddsp_short_desc ) ) {
                                                echo '<p class="ddsp-exerpt-content"><a href="' . esc_url( get_permalink() ) . '">' . wp_kses( ddsp_highlight_text( $ddsp_short_desc, $ddsp_keyword ), array('mark' => array())) . '</a></p>';
                                            }
                                        }
                                    }                                
                                    ?>                                
                                </div>
                            </article>
                        <?php endwhile; wp_reset_postdata(); ?>
                    </div>
                    <?php if ($ddsp_query->max_num_pages > 1): ?>
                        <div class="ddsp-load-more-wrap cus-grid-view">
                            <button class="ddsp-load-more-btn" 
                                    data-page="1" 
                                    data-max="<?php echo esc_attr($ddsp_query->max_num_pages); ?>" 
                                    data-type="<?php echo esc_attr($ddsp_post_type); ?>" 
                                    data-keyword="<?php echo esc_attr($ddsp_keyword); ?>">
                                    <?php esc_html_e( 'Load More', 'dynamic-data-search' ); ?>
                            </button>
                        </div>
                <?php endif; ?>
                <?php else: ?>
                <h4 class="ddsp-headings"><?php echo esc_html(ucfirst(str_replace('_', ' ', $ddsp_post_type))); ?></h4>
                <div class="ddsp-search-list">
                    <ul>
                        <?php while ($ddsp_query->have_posts()): $ddsp_query->the_post(); ?>
                            <li class="ddsp-item-border ddsp-search-item">
                                <?php 
                                    $ddsp_allowed_tags = array(
                                        'mark' => array(),
                                        'span' => array( 'class' => true ) // optional if your highlight function uses span
                                    );
                                ?>
                                <a href="<?php echo esc_url( get_permalink() ); ?>">
                                    <h6 class="ddsp-headings"><?php echo wp_kses( ddsp_highlight_text( get_the_title(), $ddsp_keyword ), array( 'mark' => array() ) ); ?></h6>
                                </a>
                                <?php
                                $ddsp_content = wp_strip_all_tags(get_the_content());
                                if (stripos($ddsp_content, $ddsp_keyword) !== false) {
                                    $ddsp_start = stripos($ddsp_content, $ddsp_keyword);
                                    $ddsp_excerpt = substr($ddsp_content, max(0, $ddsp_start - 50), strlen($ddsp_keyword) + 100);
                                    if ( !empty( $ddsp_excerpt ) ) {
                                    $ddsp_highlighted = preg_replace("/(" . preg_quote($ddsp_keyword, '/') . ")/i", '<mark>$1</mark>', esc_html($ddsp_excerpt));
                                        echo '<p class="ddsp-exerpt-content"><a href="' . esc_url( get_permalink() ) . '">... ' . wp_kses( $ddsp_highlighted, $ddsp_allowed_tags ) . ' ...</a></p>';
                                    }
                                }
                                if ( function_exists('wc_get_product') && get_post_type() === 'product' ) {
                                    $ddsp_product = wc_get_product( get_the_ID() );
                                    $ddsp_short_desc = wp_strip_all_tags( $ddsp_product->get_short_description() );
                                
                                    if ( stripos( $ddsp_short_desc, $ddsp_keyword ) !== false ) {
                                        if ( !empty( $ddsp_short_desc ) ) {
                                        $ddsp_highlighted = preg_replace("/(" . preg_quote($ddsp_keyword, '/') . ")/i", '<mark>$1</mark>', esc_html($ddsp_short_desc));
                                            echo '<p class="ddsp-exerpt-content"><a href="' . esc_url( get_permalink() ) . '">' . wp_kses( $ddsp_highlighted, $ddsp_allowed_tags ) . '</a></p>';
                                        }
                                    }
                                }
                                ?>
                            </li>
                        <?php endwhile; wp_reset_postdata(); ?>
                    </ul>
                </div>
                <?php if ($ddsp_query->max_num_pages > 1): ?>
                    <div class="ddsp-load-more-wrap ddsp-btn-al cus-list-view">
                        <button class="ddsp-load-more-btn" 
                                data-page="1" 
                                data-max="<?php echo esc_attr($ddsp_query->max_num_pages); ?>" 
                                data-type="<?php echo esc_attr($ddsp_post_type); ?>" 
                                data-keyword="<?php echo esc_attr($ddsp_keyword); ?>">
                                <?php esc_html_e( 'Load More', 'dynamic-data-search' ); ?>
                        </button>
                    </div>
                <?php endif; ?>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <?php 
        /* ---------------------------------------------------------
        * NEW: Search Gutenberg Templates (wp_template + wp_template_part)
        * --------------------------------------------------------- */
        $ddsp_enable_gutenberg_search = ( get_option( 'ddsp_search_gutenberg_templates', '0' ) === '1' );

        if ( $ddsp_enable_gutenberg_search && !empty($ddsp_keyword) ) {

            $ddsp_gb_templates = new WP_Query([
                'post_type'      => ['wp_template', 'wp_template_part'],
                'posts_per_page' => get_option('posts_per_page'),
                's'              => $ddsp_keyword,
                'post_status'    => 'publish'
            ]);

            if ( $ddsp_gb_templates->have_posts() ) {

                $ddsp_total_results += $ddsp_gb_templates->found_posts;

                echo '<div class="ddsp-search-group">';
                echo '<h4 class="ddsp-headings">Templates</h4>';
                echo '<div class="ddsp-search-list"><ul>';

                while ( $ddsp_gb_templates->have_posts() ) {
                    $ddsp_gb_templates->the_post();

                    $ddsp_title = ddsp_highlight_text( get_the_title(), $ddsp_keyword );

                    /* ------------------------------------------------
                    * SMART URL DETECTION FOR TEMPLATES
                    * ------------------------------------------------ */
                    $ddsp_slug = get_post_field( 'post_name', get_the_ID() );
                    $ddsp_url  = get_edit_post_link(); // fallback (template parts have no frontend URL)

                    if ( strpos( $ddsp_slug, 'front' ) !== false || strpos( $ddsp_slug, 'home' ) !== false ) {
                        $ddsp_url = home_url('/');
                    }
                    elseif ( strpos( $ddsp_slug, 'archive' ) !== false ) {
                        $ddsp_url = get_post_type_archive_link( 'post' );
                    }
                    elseif ( strpos( $ddsp_slug, 'search' ) !== false ) {
                        $ddsp_url = home_url('/?s=' . urlencode($ddsp_keyword));
                    }
                    elseif ( strpos( $ddsp_slug, '404' ) !== false ) {
                        $ddsp_url = home_url('/404');
                    }

                    echo '<li class="ddsp-item-border ddsp-search-item">';
                    echo '<a href="' . esc_url( $ddsp_url ) . '"><h6 class="ddsp-headings">'
                        . wp_kses( $ddsp_title, array( 'mark' => array() ) )
                    . '</h6></a>';

                    // Extract matched part from content
                    $ddsp_content = wp_strip_all_tags( get_the_content() );

                    if ( stripos( $ddsp_content, $ddsp_keyword ) !== false ) {
                        $ddsp_start = stripos( $ddsp_content, $ddsp_keyword );
                        $ddsp_excerpt = substr( $ddsp_content, max(0, $ddsp_start - 50), strlen($ddsp_keyword) + 100 );

                        if ( !empty( $ddsp_excerpt ) ) {
                            $ddsp_highlighted = preg_replace(
                                "/(" . preg_quote($ddsp_keyword, '/') . ")/i",
                                '<mark>$1</mark>',
                                esc_html( $ddsp_excerpt )
                            );

                            echo '<p class="ddsp-exerpt-content"><a href="' . esc_url($ddsp_url) . '">... '
                                . wp_kses( $ddsp_highlighted, array('mark'=>array()) )
                            . ' ...</a></p>';
                        }
                    }

                    echo '</li>';
                }

                echo '</ul></div></div>';
            }

            wp_reset_postdata();
        }

        ?>

        <!-- No Results -->
        <?php if ($ddsp_total_results == 0): ?>
            <p>No results found.</p>
        <?php endif; ?>

    </div>
</div>

<?php get_footer(); ?>