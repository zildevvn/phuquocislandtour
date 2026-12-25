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
 * Inline SVG icons for the [vm_recommended] shortcode.
 *
 * @param string $name Icon identifier.
 * @return string
 */
function vm_recommended_svg($name)
{
    switch ($name) {
        case 'award':
            return '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>';
        case 'star':
            return '<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>';
        case 'arrow-right':
            return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>';
        case 'calendar':
            return '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>';
        case 'whatsapp':
            return '<svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.531.078-1.203.109-1.938-.125-.453-.141-1.031-.328-1.766-.641-3.109-1.344-5.141-4.484-5.297-4.688-.156-.203-1.266-1.688-1.266-3.219 0-1.531.797-2.281 1.078-2.594.281-.313.609-.391.813-.391.203 0 .406.016.578.016.188 0 .438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.109.203-.156.344-.313.531-.156.188-.328.422-.469.563-.156.156-.328.328-.141.656.188.328.844 1.391 1.813 2.25 1.25 1.109 2.297 1.453 2.625 1.609.328.156.516.141.703-.078.188-.219.813-.938 1.031-1.266.219-.328.438-.266.734-.156.297.109 1.891.891 2.219 1.047.328.156.547.234.625.375.078.141.078.813-.172 1.516z"/></svg>';
        default:
            return '';
    }
}

/**
 * Shortcode: [vm_recommended]
 * Reads ACF fields on the current post (`*_recommended_ss`).
 */
function vm_recommended_shortcode()
{
    if (!function_exists('get_field')) {
        return '';
    }

    $heading = get_field('heading_recommended_ss');
    $desc = get_field('desc_recommended_ss');
    $img = get_field('img_recommended_ss');
    $post_type = get_field('post_type_recommended_ss');
    $posts_per_page = get_field('posts_per_page_recommended_ss');
    if ($posts_per_page === null || $posts_per_page === '') {
        $posts_per_page = get_field('posts_per_page_secommended_ss');
    }
    $cate_post = get_field('categories_recommended_ss');
    $cate_tour = get_field('cate_tour_recommended_ss');
    $locations_tour = get_field('locations_tour_recommended_ss');
    $post_custom = get_field('custom_posts_recommended_ss');
    $tours_custom = get_field('custom_tours_recommended_ss');

    $img_url = is_array($img) ? (string) ($img['url'] ?? '') : (string) $img;
    $img_alt = is_array($img) && !empty($img['alt']) ? (string) $img['alt'] : (string) ($heading ?: 'Recommended Tour');
    $has_img = trim($img_url) !== '';

    // Normalize post type ('posts' from ACF -> 'post' in WP_Query).
    if (is_array($post_type)) {
        $post_type = $post_type['value'] ?? ($post_type['label'] ?? reset($post_type));
    }
    $raw_pt = is_string($post_type) ? trim(strtolower($post_type)) : '';
    if ($raw_pt === 'posts') {
        $raw_pt = 'post';
    } elseif ($raw_pt === 'tour') {
        $raw_pt = 'tours';
    }
    $allowed_pts = ['post', 'tours'];
    $wp_post_type = in_array($raw_pt, $allowed_pts, true) ? $raw_pt : '';

    $recommended_items = [];
    if ($wp_post_type !== '') {
        $custom_raw = ($wp_post_type === 'tours') ? $tours_custom : $post_custom;
        $custom_ids = [];
        if (!empty($custom_raw)) {
            $custom_items = is_array($custom_raw) ? $custom_raw : [$custom_raw];
            $custom_ids = array_values(array_unique(array_filter(array_map(static function ($item) {
                return is_object($item) && isset($item->ID) ? (int) $item->ID : (int) $item;
            }, $custom_items))));
        }

        $query_args = [
            'post_type' => $wp_post_type,
            'post_status' => 'publish',
            'ignore_sticky_posts' => true,
            'no_found_rows' => true,
        ];

        if (!empty($custom_ids)) {
            $query_args['post__in'] = $custom_ids;
            $query_args['orderby'] = 'post__in';
            $query_args['posts_per_page'] = count($custom_ids);
        } else {
            $limit = is_numeric($posts_per_page) ? (int) $posts_per_page : 1;
            if ($limit === 0) {
                $limit = 1;
            }
            $query_args['posts_per_page'] = $limit;

            $tax_query = [];
            if ($wp_post_type === 'post' && !empty($cate_post)) {
                $tax_query[] = [
                    'taxonomy' => 'category',
                    'field' => 'term_id',
                    'terms' => array_filter(array_map('intval', (array) $cate_post)),
                ];
            } elseif ($wp_post_type === 'tours') {
                if (!empty($cate_tour)) {
                    $tax_query[] = [
                        'taxonomy' => 'tour_cats',
                        'field' => 'term_id',
                        'terms' => array_filter(array_map('intval', (array) $cate_tour)),
                    ];
                }
                if (!empty($locations_tour)) {
                    $tax_query[] = [
                        'taxonomy' => 'tour_locations',
                        'field' => 'term_id',
                        'terms' => array_filter(array_map('intval', (array) $locations_tour)),
                    ];
                }
            }

            if (!empty($tax_query)) {
                if (count($tax_query) > 1) {
                    $tax_query['relation'] = 'AND';
                }
                $query_args['tax_query'] = $tax_query;
            }
        }

        $rec_query = new WP_Query($query_args);
        if ($rec_query->have_posts()) {
            $resolve_tax_labels = static function ($pid, $taxonomy, $selected_ids) {
                $terms = get_the_terms($pid, $taxonomy);
                if (empty($terms) || is_wp_error($terms)) {
                    return [];
                }
                $selected_ids = array_filter(array_map('intval', (array) $selected_ids));
                if (!empty($selected_ids)) {
                    $matched = [];
                    foreach ($terms as $t) {
                        if (in_array((int) $t->term_id, $selected_ids, true)) {
                            $matched[] = $t->name;
                        }
                    }
                    if (!empty($matched)) {
                        return $matched;
                    }
                }
                return [$terms[0]->name];
            };

            while ($rec_query->have_posts()) {
                $rec_query->the_post();
                $pid = get_the_ID();
                $meta_parts = [];

                if ($wp_post_type === 'tours') {
                    $meta_parts = array_merge(
                        $meta_parts,
                        $resolve_tax_labels($pid, 'tour_cats', $cate_tour),
                        $resolve_tax_labels($pid, 'tour_locations', $locations_tour)
                    );
                    $time_val = trim((string) get_field('time_tour', $pid));
                    if ($time_val !== '') {
                        $meta_parts[] = $time_val;
                    }
                    $price_val = get_field('price_tour', $pid);
                    if (!empty($price_val) && is_numeric($price_val) && (float) $price_val > 0) {
                        $meta_parts[] = __('From', 'vm') . ' ₫' . number_format((float) $price_val, 0, '.', ',');
                    }
                } else {
                    $meta_parts = array_merge(
                        $meta_parts,
                        $resolve_tax_labels($pid, 'category', $cate_post)
                    );
                }

                $meta_parts = array_values(array_unique(array_filter($meta_parts)));

                if (empty($meta_parts)) {
                    $excerpt = wp_trim_words(wp_strip_all_tags((string) get_the_excerpt($pid)), 14, '...');
                    if ($excerpt !== '') {
                        $meta_parts[] = $excerpt;
                    }
                }

                $recommended_items[] = [
                    'title' => get_the_title($pid),
                    'url' => get_permalink($pid),
                    'meta' => implode(' • ', $meta_parts),
                ];
            }
            wp_reset_postdata();
        }
    }

    // Build dynamic WhatsApp URL from ACF Options (`whatsapp` fallback `phone`).
    $raw_wa = trim((string) get_field('whatsapp', 'option'));
    if ($raw_wa === '') {
        $raw_wa = trim((string) get_field('phone', 'option'));
    }
    $clean_digits = preg_replace('/\D/', '', $raw_wa);
    if ($clean_digits !== '' && strpos($clean_digits, '0') === 0) {
        $clean_digits = '84' . substr($clean_digits, 1);
    }
    $whatsapp_url = 'https://wa.me/' . ($clean_digits !== '' ? $clean_digits : '84705243243');

    ob_start();
    ?>
    <aside class="vm-recommended-ss<?php echo $has_img ? '' : ' vm-recommended-ss--no-media'; ?>"
        aria-label="<?php echo esc_attr($heading ?: 'Recommended Tour'); ?>">
        <?php if ($has_img): ?>
            <div class="vm-recommended-ss__media">
                <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($img_alt); ?>" loading="lazy" />
                <span class="vm-recommended-ss__top-badge">
                    <span aria-hidden="true">
                        <?php echo vm_recommended_svg('award'); ?>
                    </span>
                    <span>Top Rated</span>
                </span>
            </div>
        <?php endif; ?>

        <div class="vm-recommended-ss__body">
            <div class="vm-recommended-ss__meta">
                <span class="vm-recommended-ss__tag">RECOMMENDED TOUR</span>
                <span class="vm-recommended-ss__rating">
                    <span aria-hidden="true">
                        <?php echo vm_recommended_svg('star'); ?>
                    </span>
                    <span>4.9/5 (over 2,700 TripAdvisor Reviews)</span>
                </span>
            </div>

            <?php if (!empty($heading)): ?>
                <h3 class="vm-recommended-ss__title h4">
                    <?php echo esc_html($heading); ?>
                </h3>
            <?php endif; ?>

            <?php if (!empty($desc)): ?>
                <p class="vm-recommended-ss__desc">
                    <?php echo nl2br(esc_html($desc)); ?>
                </p>
            <?php endif; ?>

            <?php if (!empty($recommended_items)): ?>
                <div class="vm-recommended-ss__cards">
                    <?php foreach ($recommended_items as $rec_item): ?>
                        <a href="<?php echo esc_url($rec_item['url']); ?>" class="vm-recommended-ss__card-link">
                            <div class="vm-recommended-ss__card-info">
                                <strong class="vm-recommended-ss__card-title">
                                    <?php echo esc_html($rec_item['title']); ?>
                                </strong>
                                <?php if (!empty($rec_item['meta'])): ?>
                                    <span class="vm-recommended-ss__card-meta">
                                        <?php echo esc_html($rec_item['meta']); ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <span class="vm-recommended-ss__card-arrow" aria-hidden="true">
                                <?php echo vm_recommended_svg('arrow-right'); ?>
                            </span>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="vm-recommended-ss__actions">
                <button type="button" class="vm-button vm-recommended-ss__btn vm-recommended-ss__btn--primary"
                    data-vm-modal-open="vm-recommended-booking-modal">
                    <span class="vm-recommended-ss__btn-icon" aria-hidden="true">
                        <?php echo vm_recommended_svg('calendar'); ?>
                    </span>
                    <span><?php esc_html_e('Book Now', 'vm'); ?></span>
                </button>

                <a href="<?php echo esc_url($whatsapp_url); ?>" class="vm-button vm-recommended-ss__btn vm-recommended-ss__btn--whatsapp"
                    target="_blank" rel="noopener noreferrer">
                    <span class="vm-recommended-ss__btn-icon" aria-hidden="true">
                        <?php echo vm_recommended_svg('whatsapp'); ?>
                    </span>
                    <span>Chat on WhatsApp</span>
                </a>
            </div>
        </div>
    </aside>
    <?php
    if (function_exists('vm_register_booking_modal')) {
        vm_register_booking_modal('vm-recommended-booking-modal', __('Book Now', 'vm'), 1);
    }

    return trim((string) ob_get_clean());
}
add_shortcode('vm_recommended', 'vm_recommended_shortcode');

/**
 * Registry for booking modals rendered once in wp_footer.
 *
 * @param array|null $register Optional modal registration payload.
 * @return array
 */
function vm_booking_modal_registry($register = null)
{
    static $modals = [];
    if (is_array($register) && !empty($register['id'])) {
        $modals[$register['id']] = $register;
    }
    return $modals;
}

/**
 * Register a booking modal from any template part or shortcode.
 *
 * @param string $modal_id Unique modal DOM ID.
 * @param string $title    Modal heading text.
 * @param int    $gf_id    Fallback Gravity Forms ID.
 * @return void
 */
function vm_register_booking_modal($modal_id, $title, $gf_id = 1)
{
    vm_booking_modal_registry([
        'id' => sanitize_key($modal_id),
        'title' => (string) $title,
        'gf_id' => absint($gf_id),
    ]);
}

/**
 * Render all registered booking modals once at the end of <body>.
 *
 * @return void
 */
function vm_render_registered_booking_modals()
{
    $modals = vm_booking_modal_registry();
    if (empty($modals)) {
        return;
    }

    $form_booking_option = function_exists('get_field') ? trim((string) get_field('form_booking', 'option')) : '';

    foreach ($modals as $modal) {
        $modal_id = $modal['id'];
        $title = $modal['title'];
        $gf_id = $modal['gf_id'] ?: 1;
        $form_shortcode = $form_booking_option !== ''
            ? $form_booking_option
            : sprintf('[gravityform id="%d" title="false" description="false" ajax="true"]', $gf_id);
        ?>
        <div id="<?= esc_attr($modal_id); ?>" class="vm-booking-modal" role="dialog" aria-modal="true"
            aria-labelledby="<?= esc_attr($modal_id); ?>-title" aria-hidden="true" hidden>
            <div class="vm-booking-modal__backdrop" data-vm-modal-close></div>
            <div class="vm-booking-modal__dialog">
                <div class="vm-booking-modal__header">
                    <h3 id="<?= esc_attr($modal_id); ?>-title" class="vm-booking-modal__title">
                        <?= esc_html($title); ?>
                    </h3>
                    <button type="button" id="<?= esc_attr($modal_id); ?>-close" class="vm-booking-modal__close"
                        aria-label="<?php esc_attr_e('Close modal', 'vm'); ?>" data-vm-modal-close>&times;</button>
                </div>
                <div class="vm-booking-modal__body">
                    <?= do_shortcode($form_shortcode); ?>
                </div>
            </div>
        </div>
        <?php
    }
}
add_action('wp_footer', 'vm_render_registered_booking_modals', 20);