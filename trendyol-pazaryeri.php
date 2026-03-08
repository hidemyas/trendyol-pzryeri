<?php
/**
 * Plugin Name:       Trendyol Pazaryeri Ürün Entegrasyonu
 * Plugin URI:        https://www.hidemyas.org/
 * Description:       Trendyol pazaryerinden ürünleri tek tıkla WooCommerce'a aktarır.
 * Version:           1.0.0
 * Author:            HidemYas
 * Author URI:        https://www.hidemyas.org/
 * License:           GPL-2.0+
 * Text Domain:       ty-pazaryeri
 * RequiresPlugins:   woocommerce
 */

if ( ! defined( 'WPINC' ) ) {
    die;
}

define( 'TRENDYOL_PAZARYERI_VERSION', '1.0.0' );


// Activation / Deactivation
register_activation_hook(__FILE__, function() {
    require_once plugin_dir_path(__FILE__) . 'includes/class-trendyol-pazaryeri-activator.php';
    Trendyol_Pazaryeri_Activator::activate();
});
register_deactivation_hook(__FILE__, function() {
    require_once plugin_dir_path(__FILE__) . 'includes/class-trendyol-pazaryeri-deactivator.php';
    Trendyol_Pazaryeri_Deactivator::deactivate();
});

// Plugin Textdomain
add_action('init', function() {
    load_plugin_textdomain('ty-pazaryeri', false, dirname(plugin_basename(__FILE__)) . '/languages/');
});

// Plugin Başlatma: WooCommerce yüklendikten sonra
add_action('woocommerce_init', function() {
    require_once plugin_dir_path(__FILE__) . 'includes/class-trendyol-pazaryeri.php';
    require_once plugin_dir_path(__FILE__) . 'includes/class-trendyol-pazaryeri-api.php';
    require_once plugin_dir_path(__FILE__) . 'includes/class-trendyol-pazaryeri-wc-products.php';
    require_once plugin_dir_path(__FILE__) . 'includes/class-trendyol-pazaryeri-sync-products.php';
    require_once plugin_dir_path(__FILE__) . 'includes/class-trendyol-pazaryeri-cron.php';
    $plugin = new Trendyol_Pazaryeri();
    $plugin->run();

    $CronJobs = new Trendyol_Pazaryeri_Cron_Jobs();
    $inertval = $CronJobs->getInterval();
    if (!empty($inertval)){

        add_action('wp', 'my_schedule_cron_job');

        function my_schedule_cron_job() {
            global $inertval;
            // Eğer daha önce zamanlanmadıysa cron job'ı oluştur
            if (!wp_next_scheduled('my_custom_cron_hook')) {
                // Her saatte bir çalışacak şekilde ayarla (hourly, daily, twicedaily)
                wp_schedule_event(time(), $inertval, 'ty_update_product_prices');
            }
        }

        add_action('ty_update_product_prices', 'my_custom_cron_function');
        function my_custom_cron_function()
        {
            global $CronJobs;
            $CronJobs->trendyol_update_stock_pricies();
        }

    }
});
