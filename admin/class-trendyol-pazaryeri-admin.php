<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://https://www.hidemyas.org/
 * @since      1.0.0
 *
 * @package    Trendyol_Pazaryeri
 * @subpackage Trendyol_Pazaryeri/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Trendyol_Pazaryeri
 * @subpackage Trendyol_Pazaryeri/admin
 * @author     HidemYas <info@hidemyas.org>
 */
class Trendyol_Pazaryeri_Admin
{

    /**
     * The ID of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string $plugin_name The ID of this plugin.
     */
    private $plugin_name;

    /**
     * The version of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string $version The current version of this plugin.
     */
    public $version;

    /**
     * Initialize the class and set its properties.
     *
     * @param string $plugin_name The name of this plugin.
     * @param string $version The version of this plugin.
     * @since    1.0.0
     */
    public function __construct($plugin_name, $version)
    {

        $this->plugin_name = $plugin_name;
        $this->version = $version;

    }

    /**
     * Register the stylesheets for the admin area.
     *
     * @since    1.0.0
     */
    public function enqueue_styles()
    {

        /**
         * This function is provided for demonstration purposes only.
         *
         * An instance of this class should be passed to the run() function
         * defined in Trendyol_Pazaryeri_Loader as all of the hooks are defined
         * in that particular class.
         *
         * The Trendyol_Pazaryeri_Loader will then create the relationship
         * between the defined hooks and the functions defined in this
         * class.
         */

        wp_enqueue_style('bootstrap', plugin_dir_url(__FILE__) . 'css/bootstrap.min.css', array(), $this->version, 'all');
        wp_enqueue_style($this->plugin_name, plugin_dir_url(__FILE__) . 'css/trendyol-pazaryeri-admin.css', array(), $this->version, 'all');

    }

    /**
     * Register the JavaScript for the admin area.
     *
     * @since    1.0.0
     */
    public function enqueue_scripts()
    {

        /**
         * This function is provided for demonstration purposes only.
         *
         * An instance of this class should be passed to the run() function
         * defined in Trendyol_Pazaryeri_Loader as all of the hooks are defined
         * in that particular class.
         *
         * The Trendyol_Pazaryeri_Loader will then create the relationship
         * between the defined hooks and the functions defined in this
         * class.
         */

        wp_enqueue_script('bootstrao', plugin_dir_url(__FILE__) . 'js/bootstrap.bundle.min.js', array('jquery'), $this->version, false);
        wp_enqueue_script($this->plugin_name, plugin_dir_url(__FILE__) . 'js/trendyol-pazaryeri-admin.js', array('jquery'), $this->version, false);

    }

}


function trendyol_add_settings_page()
{
    add_menu_page(
        __('Trendyol Ayarları', 'ty-pazaryeri'),
        __('Trendyol Ayarları', 'ty-pazaryeri'),
        'manage_options',
        'trendyol-settings',
        'trendyol_settings_page',
        'dashicons-store',
        100
    );

    add_submenu_page(
        'trendyol-settings',
        __('Trendyol Ürünleri', 'ty-pazaryeri'),
        __('Trendyol Ürünleri', 'ty-pazaryeri'),
        'manage_options',
        'trendyol-products',
        'trendyol_products_page'
    );


    add_submenu_page(
        'trendyol-settings',
        __('Aktarılan Ürünler', 'ty-pazaryeri'),
        __('Aktarılan Ürünler', 'ty-pazaryeri'),
        'manage_options',
        'trendyol_transferred_products',
        'trendyol_transferred_products_page'
    );
}

add_action('admin_menu', 'trendyol_add_settings_page');

// Callback function to render the plugin settings page


function trendyol_settings_page()
{
    require_once "partials/trendyol-pazaryeri-admin-display.php";
}

function trendyol_products_page()
{
    require_once "partials/trendyol-pazaryeri-admin-product.php";
}
function trendyol_transferred_products_page()
{
    $uploaded_products = new Trendyol_Pazaryeri_WC_Products();
    $ty_sync = new Trendyol_Pazaryeri_SYNC_Products();
    require_once "partials/trendyol-pazaryeri-admin-transferred-products.php";
}




//$api_count = get_option('trendyol_api_count', '') ? get_option('trendyol_api_count', '') : 9999;


if (!function_exists('trendyol_pazaryeri_header')) {
    function trendyol_pazaryeri_header()
    {
        $plugin = new Trendyol_Pazaryeri();
        ?>
        <header class="bg-light p-3 border mb-2 rounded ">
            <div class="row">
                <div class="col-md-6">
                    <h1 class="text-primary"><?php echo __('Trendyol Pazaryeri', 'ty-pazaryeri'); ?></h1>
                    <p><?php echo __('API Entegrasyon Ayarlarınızı Bu Sayfadan Yapabilirsiniz', 'ty-pazaryeri'); ?></p>
                </div>
                <div class="col-md-6 header-right">
                    <img class='img-fluid logo' src="<?php echo $plugin->get_logo_url() ?>"><br/>
                    <small><?php echo $plugin->get_version(); ?></small>
                </div>
            </div>
        </header>
        <?php
    }
}

if (!function_exists('trendyol_pazaryeri_navigation')) {
    function trendyol_pazaryeri_navigation()
    {
        $uploaded_ty_products = new Trendyol_Pazaryeri_WC_Products();
        ?>
        <ul class="nav nav-pills">
            <li class="nav-item">
                <a class="nav-link <?php echo $_GET['page'] == 'trendyol-settings' ? 'active' : ''; ?>"
                   href="?page=trendyol-settings">
                    <i class="wp-menu-image dashicons-before dashicons-admin-generic" aria-hidden="true"></i>
                    <?php echo __('API Ayarları', 'ty-pazaryeri'); ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $_GET['page'] == 'trendyol-products' ? 'active' : ''; ?>"
                   href="?page=trendyol-products">
                    <i class="wp-menu-image dashicons-before dashicons-store" aria-hidden="true"></i>
                    <?php echo __('Ürünler', 'ty-pazaryeri'); ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $_GET['page'] == 'trendyol_transferred_products' ? 'active' : ''; ?>"
                   href="?page=trendyol_transferred_products">
                    <i class="wp-menu-image dashicons-before dashicons-randomize" aria-hidden="true"></i>
                    <?php echo __('Aktarılan Ürünler', 'ty-pazaryeri'); ?>
                    <span class="badge text-bg-light">
                        <?php echo $uploaded_ty_products->getUploadedProductsCount();?>
                    </span>



                </a>
            </li>
        </ul>
        <hr>
        <?php
    }
}

if (!function_exists('trendyol_save_message')) {
    function trendyol_save_message()
    {
        ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                 class="bi bi-check-circle" viewBox="0 0 16 16">
                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                <path d="m10.97 4.97-.02.022-3.473 4.425-2.093-2.094a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05"/>
            </svg>
            <strong><?php echo __('Tebrikler !', 'ty-pazaryeri'); ?></strong> <?php echo __('Ayarlarınız başarılı şekilde kayıt edildi . ', 'ty-pazaryeri'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php
    }
}

if (!function_exists('trendyol_cron_loop_times')) {
    function trendyol_cron_loop_times($current)
    {
        $schedules['every_minute'] = array(
            'interval' => 60, // 1 dakika
            'display'  => __('Her 1 Dakika')
        );
        $schedules['every_15_minutes'] = array(
            'interval' => 900, // 15 dakika
            'display'  => __('Her 15 Dakika')
        );
        $schedules['every_30_minutes'] = array(
            'interval' => 1800, // 30 dakika
            'display'  => __('Her 30 Dakika')
        );
        $schedules['every_45_minutes'] = array(
            'interval' => 2700, // 45 dakika
            'display'  => __('Her 45 Dakika')
        );
        $schedules['six_hours'] = array(
            'interval' => 21600, // 6 saat
            'display'  => __('Her 6 Saat')
        );
        $schedules['twelve_hours'] = array(
            'interval' => 43200, // 12 saat
            'display'  => __('Her 12 Saat')
        );
        $schedules['daily'] = array(
            'interval' => 86400, // 24 saat
            'display'  => __('Günde 1 Kez')
        );
        $schedules['two_days'] = array(
            'interval' => 172800, // 2 gün
            'display'  => __('2 Günde 1')
        );
        $schedules['three_days'] = array(
            'interval' => 259200, // 3 gün
            'display'  => __('3 Günde 1')
        );
        $schedules['four_days'] = array(
            'interval' => 345600, // 4 gün
            'display'  => __('4 Günde 1')
        );
        $schedules['five_days'] = array(
            'interval' => 432000, // 5 gün
            'display'  => __('5 Günde 1')
        );
        $schedules['weekly'] = array(
            'interval' => 604800, // 7 gün
            'display'  => __('Haftada 1')
        );

        return $schedules[$current]??[];
    }
}

if (!function_exists('trenyol_pazaryeri_import_woocommerce')) {

    function trenyol_pazaryeri_import_woocommerce($product)
    {
        $product_id = wc_get_product_id_by_sku($product['barcode']);

        if (!$product_id) {
            $new_product = new WC_Product_Simple();
            $new_product->set_name($product['title']);
            $new_product->set_sku($product['barcode']);
            $new_product->set_sale_price((string)$product['salePrice']);
            $new_product->set_regular_price((string)$product['listPrice']);
            $new_product->set_stock_quantity((int)$product['quantity']);
            $new_product->set_status(!empty($product['approved']) && $product['approved'] == 1 ? 'publish' : 'draft');
            $new_product->set_manage_stock(true);

            // Kategori
            $category_name = !empty($product['categoryName']) ? $product['categoryName'] : 'Genel';
            $category_id = 0;
            $category = get_term_by('name', $category_name, 'product_cat');
            if (!$category) {
                $new_category = wp_insert_term($category_name, 'product_cat');
                if (!is_wp_error($new_category)) {
                    $category_id = $new_category['term_id'];
                }
            } else {
                $category_id = $category['term_id'] ?? 0;
            }
            if ($category_id) {
                $new_product->set_category_ids([$category_id]);
            }

            // Attribute
            $attributes = [];
            foreach ($product['attributes'] as $attr) {
                $attribute = new WC_Product_Attribute();
                $attribute->set_name($attr['attributeName']);
                $attribute->set_options([$attr['attributeValue']]);
                $attribute->set_visible(true);
                $attribute->set_variation(false);
                $attributes[] = $attribute;
            }
            $new_product->set_attributes($attributes);

            // Açıklama
            if (!empty($product['description'])) {
                $new_product->set_description($product['description']);
            }

            // Görseller
            if (!empty($product['images'])) {
                $image_id = trendyol_pazaryeri_upload_image_from_url($product['images'][0]['url']);
                if ($image_id) $new_product->set_image_id($image_id);

                $gallery_ids = [];
                foreach ($product['images'] as $img) {
                    if ($img['url'] != $product['images'][0]['url']) {
                        $gallery_id = trendyol_pazaryeri_upload_image_from_url($img['url']);
                        if ($gallery_id) $gallery_ids[] = $gallery_id;
                    }
                }
                if ($gallery_ids) $new_product->set_gallery_image_ids($gallery_ids);
            }

            $product_id = $new_product->save();
        }

        return $product_id;
    }


}
if (!function_exists('trendyol_pazaryeri_upload_image_from_url')) {
    function trendyol_pazaryeri_upload_image_from_url($image_url)
    {
        require_once(ABSPATH . 'wp-admin/includes/media.php');
        require_once(ABSPATH . 'wp-admin/includes/file.php');
        require_once(ABSPATH . 'wp-admin/includes/image.php');

        $image_id = media_sideload_image($image_url, 0, '', 'id');
        return is_wp_error($image_id) ? false : $image_id;
    }
}


add_action('admin_init', function() {
    // WooCommerce'in yüklü olup olmadığını kontrol et
    if (!class_exists('WooCommerce')) {
        return;
    }

    // Form gönderildi mi ve gerekli veriler var mı kontrol et
    if (isset($_POST['import_product']) && !empty($_POST['import_product'])) {
        // Güvenlik kontrolü (nonce)
        if (!isset($_POST['trendyol_import_nonce']) || !wp_verify_nonce($_POST['trendyol_import_nonce'], 'trendyol_import_product')) {
            wp_die('Güvenlik doğrulaması başarısız.');
        }

        // JSON verisini güvenli bir şekilde çöz
        $json_data = stripslashes($_POST['import_product']);
        $product_data = json_decode($json_data, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            wp_die('Geçersiz ürün verisi: ' . json_last_error_msg());
        }

        // Trendyol_Pazaryeri sınıfını başlat
        global $trendyol_pazaryeri;
        if (!$trendyol_pazaryeri) {
            $trendyol_pazaryeri = new Trendyol_Pazaryeri();
        }

        // Ürünü aktar
        try {
            $product_id = $trendyol_pazaryeri->set_product($product_data);

            // Sonucu session'a kaydet
            if (!session_id()) {
                session_start();
            }
            $_SESSION['trendyol_import_result'] = [
                'success' => $product_id ? true : false,
                'product_id' => $product_id,
                'message' => $product_id ? 'Ürün başarıyla aktarıldı!' : 'Ürün aktarımı başarısız oldu.'
            ];

        } catch (Exception $e) {
            // Hata durumunda session'a kaydet
            if (!session_id()) {
                session_start();
            }
            $_SESSION['trendyol_import_result'] = [
                'success' => false,
                'product_id' => 0,
                'message' => 'Hata: ' . $e->getMessage()
            ];
        }

        // Aynı sayfaya yönlendir (form tekrar gönderimini önlemek için)
        wp_redirect(remove_query_arg(['import_product', 'trendyol_import_nonce']));
        exit;
    }
});

// Admin bildirimlerini göster
add_action('admin_notices', function() {
    if (!session_id()) {
        session_start();
    }

    if (isset($_SESSION['trendyol_import_result'])) {
        $result = $_SESSION['trendyol_import_result'];
        unset($_SESSION['trendyol_import_result']);

        $class = $result['success'] ? 'notice-success' : 'notice-error';
        $message = $result['message'];

        echo '<div class="notice ' . $class . ' is-dismissible">';
        echo '<p>' . esc_html($message) . '</p>';

        if ($result['success'] && $result['product_id']) {
            echo '<p>';
            echo '<a href="' . get_edit_post_link($result['product_id']) . '" class="button button-primary">';
            echo 'Ürünü Düzenle';
            echo '</a>';
            echo ' ';
            echo '<a href="' . get_permalink($result['product_id']) . '" class="button" target="_blank">';
            echo 'Ürünü Görüntüle';
            echo '</a>';
            echo '</p>';
        }

        echo '</div>';
    }
});