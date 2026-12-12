<?php

/**
 * Plugin Name: Coffee House Core
 * Description: Core functionality for the Coffee House website.
 * Version: 1.1.0
 * Requires at least: 6.5
 * Requires PHP: 8.0
 * Text Domain: coffee-house-core
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Drink custom post type.
 */
function coffee_house_register_drink_post_type(): void
{
    $labels = [
        'name'                  => 'Drinks',
        'singular_name'         => 'Drink',
        'menu_name'             => 'Drinks',
        'name_admin_bar'        => 'Drink',
        'add_new'               => 'Add New',
        'add_new_item'          => 'Add New Drink',
        'new_item'              => 'New Drink',
        'edit_item'             => 'Edit Drink',
        'view_item'             => 'View Drink',
        'all_items'             => 'All Drinks',
        'search_items'          => 'Search Drinks',
        'not_found'             => 'No drinks found.',
        'not_found_in_trash'    => 'No drinks found in Trash.',
        'featured_image'        => 'Drink Image',
        'set_featured_image'    => 'Set drink image',
        'remove_featured_image' => 'Remove drink image',
        'use_featured_image'    => 'Use as drink image',
    ];

    $args = [
        'labels'       => $labels,
        'public'       => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-food',
        'has_archive'  => 'menu',
        'rewrite'      => [
            'slug'       => 'menu',
            'with_front' => false,
        ],
        'supports'     => [
            'title',
            'editor',
            'thumbnail',
            'excerpt',
            'revisions',
            'comments',
        ],
        'taxonomies'   => [
            'drink_category',
        ],
    ];

    register_post_type('drink', $args);
}

add_action('init', 'coffee_house_register_drink_post_type');


/**
 * Register Drink Category taxonomy.
 */
function coffee_house_register_drink_category_taxonomy(): void
{
    $labels = [
        'name'              => 'Drink Categories',
        'singular_name'     => 'Drink Category',
        'search_items'      => 'Search Drink Categories',
        'all_items'         => 'All Drink Categories',
        'parent_item'       => 'Parent Drink Category',
        'parent_item_colon' => 'Parent Drink Category:',
        'edit_item'         => 'Edit Drink Category',
        'update_item'       => 'Update Drink Category',
        'add_new_item'      => 'Add New Drink Category',
        'new_item_name'     => 'New Drink Category Name',
        'menu_name'         => 'Categories',
    ];

    $args = [
        'labels'            => $labels,
        'public'            => true,
        'hierarchical'      => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'rewrite'           => [
            'slug' => 'drink-category',
        ],
    ];

    register_taxonomy(
        'drink_category',
        ['drink'],
        $args
    );
}

add_action('init', 'coffee_house_register_drink_category_taxonomy');


/**
 * Add Drink Details meta box.
 */
function coffee_house_add_drink_meta_box(): void
{
    add_meta_box(
        'coffee_house_drink_details',
        'Drink Details',
        'coffee_house_render_drink_meta_box',
        'drink',
        'normal',
        'high'
    );
}

add_action('add_meta_boxes', 'coffee_house_add_drink_meta_box');


/**
 * Render Drink Details fields.
 */
function coffee_house_render_drink_meta_box(WP_Post $post): void
{
    $price = get_post_meta(
        $post->ID,
        '_coffee_house_price',
        true
    );

    $size = get_post_meta(
        $post->ID,
        '_coffee_house_size',
        true
    );

    $caffeine_level = get_post_meta(
        $post->ID,
        '_coffee_house_caffeine_level',
        true
    );

    wp_nonce_field(
        'coffee_house_save_drink_details',
        'coffee_house_drink_nonce'
    );
?>

    <p>
        <label for="coffee_house_price">
            <strong>Price</strong>
        </label>
        <br>

        <input
            type="number"
            id="coffee_house_price"
            name="coffee_house_price"
            value="<?php echo esc_attr($price); ?>"
            min="0"
            step="0.01"
            style="width: 100%;">

        <small>Price in your local currency.</small>
    </p>

    <p>
        <label for="coffee_house_size">
            <strong>Size</strong>
        </label>
        <br>

        <input
            type="text"
            id="coffee_house_size"
            name="coffee_house_size"
            value="<?php echo esc_attr($size); ?>"
            placeholder="250 ml"
            style="width: 100%;">
    </p>

    <p>
        <label for="coffee_house_caffeine_level">
            <strong>Caffeine Level</strong>
        </label>
        <br>

        <select
            id="coffee_house_caffeine_level"
            name="coffee_house_caffeine_level"
            style="width: 100%;">
            <option value="">Select caffeine level</option>

            <option
                value="low"
                <?php selected($caffeine_level, 'low'); ?>>
                Low
            </option>

            <option
                value="medium"
                <?php selected($caffeine_level, 'medium'); ?>>
                Medium
            </option>

            <option
                value="high"
                <?php selected($caffeine_level, 'high'); ?>>
                High
            </option>
        </select>
    </p>

<?php
}


/**
 * Save Drink Details.
 */
function coffee_house_save_drink_details(int $post_id): void
{
    // Check whether the nonce exists.
    if (!isset($_POST['coffee_house_drink_nonce'])) {
        return;
    }

    // Verify the nonce.
    if (
        !wp_verify_nonce(
            sanitize_text_field(
                wp_unslash($_POST['coffee_house_drink_nonce'])
            ),
            'coffee_house_save_drink_details'
        )
    ) {
        return;
    }

    // Do not save during autosave.
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    // Check user permissions.
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Save price.
    if (isset($_POST['coffee_house_price'])) {
        $price = sanitize_text_field(
            wp_unslash($_POST['coffee_house_price'])
        );

        if ($price === '') {
            delete_post_meta(
                $post_id,
                '_coffee_house_price'
            );
        } elseif (is_numeric($price) && (float) $price >= 0) {
            update_post_meta(
                $post_id,
                '_coffee_house_price',
                $price
            );
        }
    }

    // Save size.
    if (isset($_POST['coffee_house_size'])) {
        $size = sanitize_text_field(
            wp_unslash($_POST['coffee_house_size'])
        );

        if ($size === '') {
            delete_post_meta(
                $post_id,
                '_coffee_house_size'
            );
        } else {
            update_post_meta(
                $post_id,
                '_coffee_house_size',
                $size
            );
        }
    }

    // Save caffeine level.
    if (isset($_POST['coffee_house_caffeine_level'])) {
        $caffeine_level = sanitize_text_field(
            wp_unslash($_POST['coffee_house_caffeine_level'])
        );

        $allowed_levels = [
            'low',
            'medium',
            'high',
        ];

        if (in_array($caffeine_level, $allowed_levels, true)) {
            update_post_meta(
                $post_id,
                '_coffee_house_caffeine_level',
                $caffeine_level
            );
        } else {
            delete_post_meta(
                $post_id,
                '_coffee_house_caffeine_level'
            );
        }
    }
}

add_action(
    'save_post_drink',
    'coffee_house_save_drink_details'
);

/**
 * Display Drink Details using a shortcode.
 */
function coffee_house_drink_details_shortcode(): string
{
    $post_id = get_the_ID();

    if (!$post_id || get_post_type($post_id) !== 'drink') {
        return '';
    }

    $price = get_post_meta(
        $post_id,
        '_coffee_house_price',
        true
    );

    $size = get_post_meta(
        $post_id,
        '_coffee_house_size',
        true
    );

    $caffeine_level = get_post_meta(
        $post_id,
        '_coffee_house_caffeine_level',
        true
    );

    $caffeine_labels = [
        'low'    => 'Low',
        'medium' => 'Medium',
        'high'   => 'High',
    ];

    ob_start();
?>

    <div class="coffee-house-drink-details">

        <?php if ($price !== '') : ?>
            <p class="coffee-house-drink-details__price">
                <strong>Price:</strong>
                <?php echo esc_html($price); ?>
            </p>
        <?php endif; ?>

        <?php if ($size !== '') : ?>
            <p class="coffee-house-drink-details__size">
                <strong>Size:</strong>
                <?php echo esc_html($size); ?>
            </p>
        <?php endif; ?>

        <?php if (isset($caffeine_labels[$caffeine_level])) : ?>
            <p class="coffee-house-drink-details__caffeine">
                <strong>Caffeine:</strong>
                <?php echo esc_html($caffeine_labels[$caffeine_level]); ?>
            </p>
        <?php endif; ?>

    </div>

<?php

    return (string) ob_get_clean();
}

add_shortcode(
    'coffee_house_drink_details',
    'coffee_house_drink_details_shortcode'
);

/**
 * Filter and sort the Drink archive query.
 */
function coffee_house_filter_drink_archive(WP_Query $query): void
{
    if (is_admin() || !$query->is_main_query()) {
        return;
    }

    if (!$query->is_post_type_archive('drink')) {
        return;
    }

    // Show 9 drinks per page.
    $query->set('posts_per_page', 9);

    // Filter by category.
    $category = isset($_GET['drink_category'])
        ? sanitize_title(wp_unslash($_GET['drink_category']))
        : '';

    if ($category !== '') {
        $query->set('tax_query', [
            [
                'taxonomy' => 'drink_category',
                'field'    => 'slug',
                'terms'    => $category,
            ],
        ]);
    }

    // Search drinks by title.
    $search = isset($_GET['drink_search'])
        ? sanitize_text_field(wp_unslash($_GET['drink_search']))
        : '';

    if ($search !== '') {
        $query->set('s', $search);
        $query->set('search_columns', ['post_title']);
    }

    // Sorting.
    $sort = isset($_GET['drink_sort'])
        ? sanitize_key(wp_unslash($_GET['drink_sort']))
        : '';

    $allowed_sorts = [
        'price_asc',
        'price_desc',
    ];

    if (!in_array($sort, $allowed_sorts, true)) {
        return;
    }

    $query->set('meta_key', '_coffee_house_price');
    $query->set('orderby', 'meta_value_num');

    $query->set(
        'order',
        $sort === 'price_asc' ? 'ASC' : 'DESC'
    );
}
add_action('pre_get_posts', 'coffee_house_filter_drink_archive');


/**
 * Display Drink filters.
 */
function coffee_house_drink_filters_shortcode(): string
{
    $archive_url = get_post_type_archive_link('drink');

    if (!$archive_url) {
        return '';
    }

    $categories = get_terms([
        'taxonomy'   => 'drink_category',
        'hide_empty' => false,
    ]);

    if (is_wp_error($categories)) {
        return '';
    }

    $current_category = isset($_GET['drink_category'])
        ? sanitize_title(wp_unslash($_GET['drink_category']))
        : '';

    $current_sort = isset($_GET['drink_sort'])
        ? sanitize_key(wp_unslash($_GET['drink_sort']))
        : '';

    $current_search = isset($_GET['drink_search'])
        ? sanitize_text_field(wp_unslash($_GET['drink_search']))
        : '';

    $allowed_sorts = [
        'price_asc',
        'price_desc',
    ];

    if (!in_array($current_sort, $allowed_sorts, true)) {
        $current_sort = '';
    }

    ob_start();
?>

    <section class="coffee-house-drink-filters">

        <div class="coffee-house-drink-filters__header">
            <div>
                <span class="coffee-house-drink-filters__eyebrow">
                    COFFEE HOUSE MENU
                </span>

                <h2>Find Your Favourite</h2>

                <p>
                    Explore our drinks and find something delicious.
                </p>
            </div>
        </div>

        <form
            class="coffee-house-drink-filters__form"
            method="get"
            action="<?php echo esc_url($archive_url); ?>">

            <?php if ($current_category !== '') : ?>
                <input
                    type="hidden"
                    name="drink_category"
                    value="<?php echo esc_attr($current_category); ?>">
            <?php endif; ?>

            <div class="coffee-house-drink-filters__search">

                <label for="drink-search">
                    Search drinks
                </label>

                <div class="coffee-house-drink-filters__search-field">

                    <input
                        type="search"
                        id="drink-search"
                        name="drink_search"
                        value="<?php echo esc_attr($current_search); ?>"
                        placeholder="Search coffee, tea, cold drinks...">

                    <button type="submit">
                        Search
                    </button>

                </div>

            </div>

            <div class="coffee-house-drink-filters__bottom">

                <div class="coffee-house-drink-filters__categories">

                    <span class="coffee-house-drink-filters__label">
                        Categories
                    </span>

                    <div class="coffee-house-drink-filters__category-list">

                        <?php
                        $all_url = add_query_arg(
                            array_filter([
                                'drink_sort'   => $current_sort,
                                'drink_search' => $current_search,
                            ]),
                            $archive_url
                        );
                        ?>

                        <a
                            href="<?php echo esc_url($all_url); ?>"
                            class="<?php echo $current_category === '' ? 'is-active' : ''; ?>">
                            All Drinks
                        </a>

                        <?php foreach ($categories as $category) : ?>

                            <?php
                            $category_args = [
                                'drink_category' => $category->slug,
                            ];

                            if ($current_sort !== '') {
                                $category_args['drink_sort'] = $current_sort;
                            }

                            if ($current_search !== '') {
                                $category_args['drink_search'] = $current_search;
                            }

                            $category_url = add_query_arg(
                                $category_args,
                                $archive_url
                            );
                            ?>

                            <a
                                href="<?php echo esc_url($category_url); ?>"
                                class="<?php echo $current_category === $category->slug ? 'is-active' : ''; ?>">
                                <?php echo esc_html($category->name); ?>
                            </a>

                        <?php endforeach; ?>

                    </div>

                </div>

                <div class="coffee-house-drink-filters__sort">

                    <label for="drink-sort">
                        Sort by
                    </label>

                    <select
                        id="drink-sort"
                        name="drink_sort">

                        <option value="" <?php selected($current_sort, ''); ?>>
                            Default
                        </option>

                        <option value="price_asc" <?php selected($current_sort, 'price_asc'); ?>>
                            Price: Low to High
                        </option>

                        <option value="price_desc" <?php selected($current_sort, 'price_desc'); ?>>
                            Price: High to Low
                        </option>

                    </select>

                    <button type="submit">
                        Apply
                    </button>

                </div>

            </div>

        </form>

    </section>

<?php

    return (string) ob_get_clean();
}

add_shortcode(
    'coffee_house_drink_filters',
    'coffee_house_drink_filters_shortcode'
);
