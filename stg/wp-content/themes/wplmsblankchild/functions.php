<?php

if ( !defined( 'VIBE_URL' ) )
define('VIBE_URL',get_template_directory_uri());

//Ravindra - Remove byddypress profile tabs

function bp_remove_activity_from_profile()
{
	bp_core_remove_nav_item('activity');
	bp_core_remove_nav_item('dashboard');
	bp_core_remove_nav_item('bbbmeetings');
}
add_action('bp_activity_setup_nav','bp_remove_activity_from_profile');

//Ravindra - Remove related products
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );

//Ravindra - Remove Category products
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );


// Ravindra understood
add_filter( 'woocommerce_checkout_fields' , 'remove_checkout_fields' );
function remove_checkout_fields( $fields ) {
     unset($fields['billing']['billing_address_2']);
     unset($fields['billing']['billing_company']);
     unset($fields['order']['order_comments']);
     return $fields;
}


// Ravindra - Redirect to shop page link changed on cart page
add_filter( 'woocommerce_return_to_shop_redirect', 'bbloomer_change_return_shop_url' );

function bbloomer_change_return_shop_url() {
return home_url();
}

function payment_gateway_disable_for_country( $available_gateways ) {
if ( !is_admin() ){
  global $woocommerce;
  if ( isset( $available_gateways['instamojo'] ) && $woocommerce->customer->get_billing_country() != 'IN' ) {
  unset( $available_gateways['instamojo'] );
  }
  if ( isset( $available_gateways['ppec_paypal'] ) && $woocommerce->customer->get_billing_country() == 'IN' ) {
  unset( $available_gateways['ppec_paypal'] );
  }
}
  return $available_gateways;
}

add_filter( 'woocommerce_available_payment_gateways', 'payment_gateway_disable_for_country' );

/*
add_filter ('add_to_cart_redirect', 'redirect_to_checkout');

function redirect_to_checkout() {
    global $woocommerce;
    $checkout_url = $woocommerce->cart->get_checkout_url();
    return $checkout_url;
}

add_action( 'woocommerce_before_checkout_form', 'wnd_checkout_code', 10 );

function wnd_checkout_code( ) {
 echo '<a href="https://update.shashikantdhotre.com/checkout/?add-to-cart=660&quantity=1">Course Material</a>';
}

*/

function add_custom_menu_item_for_logged_in_users($items, $args) {
    // Only target a specific menu location (optional)
    // Example: only apply to the "primary" menu
    if ($args->theme_location == 'student-main-menu' || $args->theme_location == 'student-mobile-menu' ) {
        if (is_user_logged_in()) {
            $current_user = wp_get_current_user();
            $username = $current_user->user_login;

            // Construct dynamic URL
            $custom_url = 'https://stg.artclasses.shashikantdhotre.com/members/' . $username . '/course/';

            // Add menu item
            $items .= '<li class="menu-item menu-item-type-custom menu-item-object-custom">
                <a href="' . esc_url($custom_url) . '">My Courses</a>
            </li>';
        }
    }
    return $items;
}
add_filter('wp_nav_menu_items', 'add_custom_menu_item_for_logged_in_users', 10, 2);

add_action( 'woocommerce_checkout_before_customer_details', 'show_specific_cross_sell_products_on_checkout' );
function show_specific_cross_sell_products_on_checkout() {
    $product_ids = [2568, 2707]; // Add your product IDs here

    // echo '<h3>Recommended for You</h3>';
    echo '<ul class="products">';

    foreach ( $product_ids as $product_id ) {
        $product = wc_get_product( $product_id );

        if ( ! $product || ! $product->is_visible() ) {
            continue;
        }

        $post_object = get_post( $product_id );
        setup_postdata( $GLOBALS['post'] =& $post_object );
        wc_get_template_part( 'content', 'product' );
    }

    echo '</ul>';
    wp_reset_postdata();
}


add_filter('woocommerce_gateway_description', 'custom_instamojo_description', 20, 2);

function custom_instamojo_description($description, $payment_id) {
    if ($payment_id === 'instamojo') {
        $description = 'You can securely pay using <strong>Credit Card, Debit Card, UPI, or Net Banking</strong> via Instamojo. <br><br>All prices are inclusive of 18% GST. <br><br><strong>Note:</strong> Shipping is free within India. For international orders, shipping charges will apply.';
    }
    return $description;
}

// Remove default privacy policy text
remove_action('woocommerce_checkout_terms_and_conditions', 'wc_checkout_privacy_policy_text', 20);




function load_font_awesome_fix() {
    wp_enqueue_style( 'font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css' );
}
add_action( 'wp_enqueue_scripts', 'load_font_awesome_fix', 100 );


// Add percentage discount on the checkout page
// Show discount percentage per product on checkout page
// add_filter('woocommerce_cart_item_name', 'custom_show_discount_per_item_checkout', 10, 3);
// function custom_show_discount_per_item_checkout($product_name, $cart_item, $cart_item_key) {
//     $product = $cart_item['data'];
//     $regular_price = $product->get_regular_price();
//     $sale_price = $product->get_price();

//     if ($regular_price > $sale_price) {
//         $discount_percentage = round((($regular_price - $sale_price) / $regular_price) * 100);
//         $product_name .= '<br><small style="color:green;">You save ' . $discount_percentage . '%</small>';
//     }

//     return $product_name;
// }

// // Capture total discount % and output it
// add_action('woocommerce_checkout_order_review', 'custom_show_total_discount_percentage', 20);
// function custom_show_total_discount_percentage() {
//     $cart = WC()->cart;
//     $subtotal = $cart->get_subtotal(); // Total before discount
//     $discount_total = $cart->get_discount_total(); // Total discount

//     if ($discount_total > 0 && $subtotal > 0) {
//         $discount_percent = round(($discount_total / $subtotal) * 100, 2);

//         echo '<tr class="order-discount-summary">';
//         echo '<td colspan="2" style="padding: 10px 0; font-weight: bold;">';
//         echo 'Total Discount: <span style="color:red;">' . wc_price($discount_total) . '</span> ';
//         echo '(<span style="color:red;">' . $discount_percent . '%</span>)';
//         echo '</td>';
//         echo '</tr>';
//     }
// }


add_filter('woocommerce_cart_item_name', 'custom_show_discount_and_prices', 10, 3);
function custom_show_discount_and_prices($product_name, $cart_item, $cart_item_key) {
    $product = $cart_item['data'];
    $regular_price = $product->get_regular_price();
    $sale_price = $product->get_price();

    if ($regular_price > $sale_price) {
        $discount_percentage = round((($regular_price - $sale_price) / $regular_price) * 100);
        
        // Build HTML
        $product_name .= '<br>
        <span style="color:red; font-weight:bold;">-' . $discount_percentage . '%</span> 
        <span style="font-size: 18px; font-weight: bold; color:#000;">' . wc_price($sale_price) . '</span><br>
        <small style="color: #666;">M.R.P: <del>' . wc_price($regular_price) . '</del></small>';
    }

    return $product_name;
}


function scoped_products_shortcode() {
    return '<div class="custom-products-page">' . do_shortcode('[products limit="12" columns="3" paginate="true" orderby="date" order="DESC"]') . '</div>';
}
add_shortcode('custom_products_section', 'scoped_products_shortcode');


add_action('woocommerce_after_shop_loop_item_title', 'show_discount_percentage_custom_section', 5);

function show_discount_percentage_custom_section() {
    if (!is_page('product')) return; // Only apply to page slug 'product'

    global $product;

    if ($product->is_on_sale()) {
        $regular = (float) $product->get_regular_price();
        $sale = (float) $product->get_sale_price();

        if ($regular > 0) {
            $discount = round((($regular - $sale) / $regular) * 100);
            echo '<div class="custom-discount">-' . $discount . '%</div>';
        }
    }
}


/**
 * Always sanitize user_nicename (slug) to use dashes instead of dots.
 * Works for registration, profile update, and ensures BuddyPress uses correct slug.
 */
function fix_user_nicename_always( $user_id ) {
    global $wpdb;

    // Get current nicename
    $user_nicename = $wpdb->get_var( $wpdb->prepare(
        "SELECT user_nicename FROM $wpdb->users WHERE ID = %d", $user_id
    ));

    if ( strpos( $user_nicename, '.' ) !== false ) {
        // Replace dots with dashes
        $fixed_nicename = str_replace( '.', '-', $user_nicename );

        // Ensure uniqueness (append user ID if duplicate nicename exists)
        $exists = $wpdb->get_var( $wpdb->prepare(
            "SELECT ID FROM $wpdb->users WHERE user_nicename = %s AND ID != %d",
            $fixed_nicename, $user_id
        ));

        if ( $exists ) {
            $fixed_nicename .= '-' . $user_id;
        }

        // Update nicename
        $wpdb->update(
            $wpdb->users,
            array( 'user_nicename' => sanitize_title( $fixed_nicename ) ),
            array( 'ID' => $user_id )
        );
    }
}
add_action( 'user_register', 'fix_user_nicename_always' );
add_action( 'profile_update', 'fix_user_nicename_always' );
add_action( 'bp_core_signup_user', 'fix_user_nicename_always' ); // BuddyBoss/BuddyPress specific







?>
