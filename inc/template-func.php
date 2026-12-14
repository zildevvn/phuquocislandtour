<?php

function vm_icon_heading()
{ ?>
    <div class="vm-icon-heading d-flex align-items-center justify-content-center">
        <svg class="wave-svg" viewBox="-60 0 820 120">
            <path d="
        M-75 60

        Q -40 80, 0 40

        C 25 0, 75 0, 100 40
        S 175 80, 200 40
        S 275 0, 300 40
        S 375 80, 400 40
        S 475 0, 500 40
        S 575 80, 600 40
        S 675 0, 700 40
        S 775 80, 800 40

        L775 80
        "></path>
        </svg>
    </div>
<?php }

function vm_item_tour($class = '')
{
    $time = get_field('time_tour');
    $price = get_field('price_tour');

    if (has_term('package-tours', 'tour_cats')) {
        $location = get_field('location_tour');
    }

    ?>
    <a href="<?= the_permalink(); ?>" class="tour-item <?= $class ?>" aria-label="read more <?php the_title() ?>">
        <div class="tour-item__thumb">
            <img src="<?= get_the_post_thumbnail_url(); ?>" alt="image for <?= the_title(); ?>" width="380" height="260" />
        </div>

        <div class="tour-item-content">
            <h3 class="h5 mb-0">
                <?php the_title() ?>
            </h3>

            <?php if (isset($location) && !empty($location)): ?>
                <div class="tour-item__location d-flex">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-map-pin-check-icon lucide-map-pin-check">
                        <path
                            d="M19.43 12.935c.357-.967.57-1.955.57-2.935a8 8 0 0 0-16 0c0 4.993 5.539 10.193 7.399 11.799a1 1 0 0 0 1.202 0 32.197 32.197 0 0 0 .813-.728" />
                        <circle cx="12" cy="10" r="3" />
                        <path d="m16 18 2 2 4-4" />
                    </svg>

                    <?= $location ?>
                </div>
            <?php endif; ?>

            <div class="tour-item-meta d-flex align-items-center justify-content-between">
                <div class="vm-rating d-flex align-items-center">
                    <?php if (function_exists('kk_star_ratings')): ?>
                        <?php echo kk_star_ratings(); ?>
                    <?php endif; ?>
                </div>

                <?php if (!empty($time)): ?>
                    <div class="tour-item__time d-flex align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-clock-check-icon lucide-clock-check">
                            <path d="M12 6v6l4 2" />
                            <path d="M22 12a10 10 0 1 0-11 9.95" />
                            <path d="m22 16-5.5 5.5L14 19" />
                        </svg>

                        <?= $time; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="tour-item-action d-flex align-items-center justify-content-between">
                <button class="vm-button d-flex align-items-center justify-content-center"
                    aria-label="book now <?php the_title() ?>">
                    Book Now
                    <svg width="24px" height="24px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                        color="#000000">
                        <path d="M12 21L12 3M12 3L20.5 11.5M12 3L3.5 11.5" stroke="#000000" stroke-width="1.5"
                            stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </button>

                <?php if (!empty($price)): ?>
                    <h4 class="tour-item__price d-flex align-items-center h5">
                        From
                        <span class="h4 mb-0">
                            <span class="h5 mb-0">₫</span>
                            <?= number_format($price, 0, '.', ',') ?>
                        </span>
                    </h4>
                <?php endif; ?>
            </div>


        </div>
    </a>
<?php }

function vm_post_item()
{ ?>
    <article class="post-item-card">
        <a href="<?= the_permalink(); ?>" class="post-item-card__link" aria-label="read more <?= the_title(); ?>">
            <div class="post-item-card__thumbnail">
                <img src="<?= get_the_post_thumbnail_url(); ?>" alt="<?= esc_attr(get_the_title()); ?>" loading="lazy">
                <div class="post-item-card__overlay">

                </div>
                <?php
                $categories = get_the_category();
                if (!empty($categories)): ?>
                    <div class="post-item-card__category">
                        <?= esc_html($categories[0]->name); ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="post-item-card__body">
                <div class="post-item-card__meta">
                    <span class="meta-date">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                        <?= get_the_date('F j, Y'); ?>
                    </span>
                </div>

                <h3 class="post-item-card__title">
                    <?= the_title(); ?>
                </h3>

                <div class="post-item-card__excerpt">
                    <?= wp_trim_words(get_the_excerpt(), 18, '...'); ?>
                </div>

                <div class="post-item-card__footer">
                    <span class="read-more-link">
                        Continue Reading
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </span>
                </div>
            </div>
        </a>
    </article>
<?php }

function vm_breadcrumbs($title)
{
    ?>
    <p class="vm-breadcrumbs d-flex align-items-center mb-0">
        <a href="<?= home_url() ?>">Home</a>
        <span>
            <svg width="24px" height="24px" viewBox="0 0 24 24" stroke-width="1.5" fill="none"
                xmlns="http://www.w3.org/2000/svg" color="#000000">
                <path d="M13 6L19 12L13 18" stroke="#000000" stroke-width="1.5" stroke-linecap="round"
                    stroke-linejoin="round"></path>
                <path d="M5 6L11 12L5 18" stroke="#000000" stroke-width="1.5" stroke-linecap="round"
                    stroke-linejoin="round"></path>
            </svg>
        </span>

        <?php if (is_singular('tours')): ?>
            <a href="<?= home_url('/phu-quoc-tours/') ?>">Tours</a>
            <span>
                <svg width="24px" height="24px" viewBox="0 0 24 24" stroke-width="1.5" fill="none"
                    xmlns="http://www.w3.org/2000/svg" color="#000000">
                    <path d="M13 6L19 12L13 18" stroke="#000000" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round"></path>
                    <path d="M5 6L11 12L5 18" stroke="#000000" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round"></path>
                </svg>
            </span>
        <?php endif; ?>

        <?php if (is_singular('cars')): ?>
            <a href="<?= home_url('/car-rental-in-phu-quoc/') ?>">Cars</a>
            <span>
                <svg width="24px" height="24px" viewBox="0 0 24 24" stroke-width="1.5" fill="none"
                    xmlns="http://www.w3.org/2000/svg" color="#000000">
                    <path d="M13 6L19 12L13 18" stroke="#000000" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round"></path>
                    <path d="M5 6L11 12L5 18" stroke="#000000" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round"></path>
                </svg>
            </span>
        <?php endif; ?>

        <?php if (is_singular('post')): ?>
            <a href="<?= home_url('/phu-quoc-island-travel-guide/') ?>">Blog</a>
            <span>
                <svg width="24px" height="24px" viewBox="0 0 24 24" stroke-width="1.5" fill="none"
                    xmlns="http://www.w3.org/2000/svg" color="#000000">
                    <path d="M13 6L19 12L13 18" stroke="#000000" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round"></path>
                    <path d="M5 6L11 12L5 18" stroke="#000000" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round"></path>
                </svg>
            </span>
        <?php endif; ?>

        <?= $title ?>
    </p>
<?php }


function vm_hero_section_shared($title = '', $image = '', $desc = '')
{ ?>
    <section class="vm-section hero-section-shared">
        <div class="vm-section__bg">
            <img src="<?= $image ?>" alt="background image for hero <?= $title ?>" />
        </div>

        <div class="container">
            <div class="hero-section-shared__box">
                <?php vm_breadcrumbs($title) ?>
                <h1 class="vm-heading"><?= $title ?></h1>

                <?php if (!empty($desc)): ?>
                    <div class="hero-section-shared__desc">
                        <?= $desc ?>
                    </div>
                <?php endif; ?>

                <?php if (is_singular('post')): ?>
                    <div class="hero-section-shared__ratings">
                        <?php if (function_exists('kk_star_ratings')): ?>
                            <?= kk_star_ratings(); ?>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php }


function vm_car_tour_item($class = '')
{
    $duration = get_field('duration_car');
    $group_size = get_field('group_size_car');
    $original_price = get_field('original_price_car');
    $discount_price = get_field('discount_price_car');
    $thumb_url = get_the_post_thumbnail_url('', 'large');
    ?>
    <a class="car-item <?= esc_attr($class) ?>" href="<?= the_permalink(); ?>"
        aria-label="View details for <?= esc_attr(get_the_title()); ?>">

        <!-- Image Panel -->
        <div class="car-item__image-wrap">
            <div class="car-item__image-inner">
                <?php if ($thumb_url): ?>
                    <img src="<?= esc_url($thumb_url) ?>" alt="<?= esc_attr(get_the_title()); ?>" loading="lazy">
                <?php endif; ?>
                <div class="car-item__image-overlay" aria-hidden="true"></div>
            </div>
        </div>

        <!-- Content Panel -->
        <div class="car-item__body">

            <h3 class="car-item__title h5"><?= get_the_title(); ?></h3>

            <div class="car-item__excerpt"> <?php the_content(); ?></div>

            <!-- Icon Badges -->
            <?php if (!empty($duration) || !empty($group_size)): ?>
                <div class="car-item__badges">
                    <?php if (!empty($duration)): ?>
                        <span class="car-item__badge">
                            <svg width="24px" height="24px" stroke-width="1.5" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg" color="#000000">
                                <path d="M17 13H12V8" stroke="#000000" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                                <path d="M5 3.5L7 2" stroke="#000000" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                                <path d="M19 3.5L17 2" stroke="#000000" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                                <path
                                    d="M12 22C16.9706 22 21 17.9706 21 13C21 8.02944 16.9706 4 12 4C7.02944 4 3 8.02944 3 13C3 17.9706 7.02944 22 12 22Z"
                                    stroke="#000000" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                            <?= esc_html($duration) ?>
                        </span>
                    <?php endif; ?>

                    <?php if (!empty($group_size)): ?>
                        <span class="car-item__badge">
                            <svg width="24px" height="24px" viewBox="0 0 24 24" stroke-width="1.5" fill="none"
                                xmlns="http://www.w3.org/2000/svg" color="#000000">
                                <path d="M7 18V17C7 14.2386 9.23858 12 12 12V12C14.7614 12 17 14.2386 17 17V18" stroke="#000000"
                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M1 18V17C1 15.3431 2.34315 14 4 14V14" stroke="#000000" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M23 18V17C23 15.3431 21.6569 14 20 14V14" stroke="#000000" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round"></path>
                                <path
                                    d="M12 12C13.6569 12 15 10.6569 15 9C15 7.34315 13.6569 6 12 6C10.3431 6 9 7.34315 9 9C9 10.6569 10.3431 12 12 12Z"
                                    stroke="#000000" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path
                                    d="M4 14C5.10457 14 6 13.1046 6 12C6 10.8954 5.10457 10 4 10C2.89543 10 2 10.8954 2 12C2 13.1046 2.89543 14 4 14Z"
                                    stroke="#000000" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path
                                    d="M20 14C21.1046 14 22 13.1046 22 12C22 10.8954 21.1046 10 20 10C18.8954 10 18 10.8954 18 12C18 13.1046 18.8954 14 20 14Z"
                                    stroke="#000000" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                            <?= esc_html($group_size) ?>
                        </span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="car-item__meta d-flex align-items-center justify-content-between">
                <!-- Price -->
                <?php if ($original_price || $discount_price): ?>
                    <div class="car-item__pricing">
                        <?php if ($discount_price): ?>
                            <?php if ($original_price): ?>
                                <span class="car-item__price-original">
                                    <?= esc_html($original_price) ?>$
                                </span>
                            <?php endif; ?>
                            <span class="car-item__price-discount">
                                <?= esc_html($discount_price) ?>$
                            </span>
                        <?php else: ?>
                            <span class="car-item__price-discount">
                                <?= esc_html($original_price) ?>$
                            </span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <!-- CTA -->
                <span class="car-item__cta vm-button" role="button"
                    aria-label="Book now for <?= esc_attr(get_the_title()); ?>">
                    Book Now
                </span>

            </div>
        </div>
    </a>
<?php }


function header_booking_top($original_price, $discount_price)
{ ?>
    <div id="header-booking-top" class="vm-header-booking-top d-md-none">
        <div class="d-flex align-items-center justify-content-between">
            <?php if (!empty($original_price)): ?>
                <h2 class="h4 mb-0">From:
                    <?php if ($discount_price): ?>
                        <span class="car-item__price-discount">
                            <?= esc_html($discount_price) ?>$
                        </span>
                        <?php if ($original_price): ?>
                            <span class="car-item__price-original">
                                <?= esc_html($original_price) ?>$
                            </span>
                        <?php endif; ?>
                    <?php else: ?>
                        <span class="car-item__price-discount">
                            <?= esc_html($original_price) ?>$
                        </span>
                    <?php endif; ?>
                </h2>
            <?php endif; ?>

            <a href="#vm-booking-form" class="vm-button" label="Book a tour" data-scroll-target="#vm-booking-form">
                Book Now
            </a>
        </div>
    </div>
<?php }

function vm_table_of_content_shortcode()
{
    return '<div id="vm-table-of-content"></div>';
}
add_shortcode('vm_table_of_content', 'vm_table_of_content_shortcode');

/**
 * Normalize an ACF Post Object field value (single or multiple, ID or WP_Post) into an array of post IDs.
 */
function vm_extract_acf_post_ids($value)
{
    if (empty($value)) {
        return [];
    }

    $items = is_array($value) ? $value : [$value];
    $ids = [];

    foreach ($items as $item) {
        if ($item instanceof WP_Post) {
            $ids[] = (int) $item->ID;
        } elseif (is_numeric($item)) {
            $ids[] = (int) $item;
        }
    }

    return array_values(array_unique(array_filter($ids)));
}

/**
 * Normalize an ACF Taxonomy field value (single or multiple, ID or WP_Term) into a WP_Query tax_query array.
 */
function vm_extract_acf_tax_query($value, $fallback_taxonomy)
{
    if (empty($value)) {
        return [];
    }

    $items = is_array($value) ? $value : [$value];
    $grouped_terms = [];

    foreach ($items as $item) {
        if ($item instanceof WP_Term) {
            $grouped_terms[$item->taxonomy][] = (int) $item->term_id;
        } elseif (is_numeric($item)) {
            $term = get_term((int) $item);
            $taxonomy = ($term instanceof WP_Term) ? $term->taxonomy : $fallback_taxonomy;
            $grouped_terms[$taxonomy][] = (int) $item;
        }
    }

    if (empty($grouped_terms)) {
        return [];
    }

    $tax_query = [];
    foreach ($grouped_terms as $taxonomy => $term_ids) {
        $tax_query[] = [
            'taxonomy' => $taxonomy,
            'field' => 'term_id',
            'terms' => array_values(array_unique($term_ids)),
        ];
    }

    if (count($tax_query) > 1) {
        $tax_query['relation'] = 'OR';
    }

    return $tax_query;
}

/**
 * Shortcode: [vm_recommended title="Recommended For You" limit="6" columns="2"]
 * Reads ACF fields on the current post:
 * - select_post_type (Select: post | tours)
 * - category_post / category_tour (Taxonomy)
 * - custom_posts / custom_tours (Post Object)
 */
function vm_recommended_shortcode($atts)
{
    if (!function_exists('get_field')) {
        return '';
    }

    $current_id = get_the_ID() ?: get_queried_object_id();
    if (!$current_id) {
        return '';
    }

    $raw_post_type = get_field('select_post_type', $current_id);
    if (is_array($raw_post_type)) {
        $raw_post_type = $raw_post_type['value'] ?? ($raw_post_type['label'] ?? reset($raw_post_type));
    }
    $normalized_type = is_string($raw_post_type) ? strtolower(trim($raw_post_type)) : '';

    if (empty($normalized_type) || in_array($normalized_type, ['- select -', 'select', 'none'], true)) {
        return '';
    }

    $type_map = [
        'post' => 'post',
        'posts' => 'post',
        'tour' => 'tours',
        'tours' => 'tours',
    ];

    echo "<pre>";
    echo print_r($type_map);
    echo "</pre>";


    if (!isset($type_map[$normalized_type])) {
        return '';
    }

    $target_post_type = $type_map[$normalized_type];

    $atts = shortcode_atts([
        'title' => 'Recommended For You',
        'limit' => 6,
        'columns' => 2,
    ], $atts, 'vm_recommended');

    $limit = max(1, (int) $atts['limit']);
    $columns = in_array((int) $atts['columns'], [2, 3, 4], true) ? (int) $atts['columns'] : 2;
    $title = trim((string) $atts['title']);

    $custom_field_name = ($target_post_type === 'tours') ? 'custom_tours' : 'custom_posts';
    $category_field_name = ($target_post_type === 'tours') ? 'category_tour' : 'category_post';
    $fallback_taxonomy = ($target_post_type === 'tours') ? 'tour_cats' : 'category';

    $custom_ids = vm_extract_acf_post_ids(get_field($custom_field_name, $current_id));
    $custom_ids = array_values(array_diff($custom_ids, [$current_id]));

    $query_args = [
        'post_type' => $target_post_type,
        'post_status' => 'publish',
        'ignore_sticky_posts' => true,
    ];

    echo "<pre>";
    echo print_r($query_args);
    echo "</pre>";

    if (!empty($custom_ids)) {
        $query_args['post_type'] = 'any';
        $query_args['post__in'] = $custom_ids;
        $query_args['orderby'] = 'post__in';
        $query_args['posts_per_page'] = count($custom_ids);
    } else {
        $query_args['posts_per_page'] = $limit;
        $query_args['post__not_in'] = [$current_id];

        $tax_query = vm_extract_acf_tax_query(get_field($category_field_name, $current_id), $fallback_taxonomy);
        if (!empty($tax_query)) {
            $query_args['tax_query'] = $tax_query;
        }
    }

    $recommended_query = new WP_Query($query_args);
    if (!$recommended_query->have_posts()) {
        return '';
    }

    ob_start();
    ?>
    <section class="vm-recommended-section" data-columns="<?= esc_attr($columns); ?>">
        <div class="vm-recommended-section__header">
            <?php if ($title !== ''): ?>
                <h2 class="vm-recommended-section__title"><?= esc_html($title); ?></h2>
            <?php endif; ?>

            <div class="vm-recommended-section__nav">
                <button type="button" class="vm-recommended-nav-btn vm-recommended-prev" aria-label="Previous slide">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="15 18 9 12 15 6"></polyline>
                    </svg>
                </button>
                <button type="button" class="vm-recommended-nav-btn vm-recommended-next" aria-label="Next slide">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </button>
            </div>
        </div>

        <div class="swiper vm-recommended-swiper">
            <div class="swiper-wrapper">
                <?php while ($recommended_query->have_posts()):
                    $recommended_query->the_post(); ?>
                    <div class="swiper-slide">
                        <?php
                        if (get_post_type() === 'tours') {
                            vm_item_tour();
                        } else {
                            vm_post_item();
                        }
                        ?>
                    </div>
                <?php endwhile; ?>
            </div>
            <div class="swiper-pagination vm-recommended-pagination"></div>
        </div>
    </section>
    <?php
    wp_reset_postdata();

    return ob_get_clean();
}
add_shortcode('vm_recommended', 'vm_recommended_shortcode');