<?php

/**
 * The file that defines the core plugin class
 *
 * A class definition that includes attributes and functions used across both the
 * public-facing side of the site and the admin area.
 *
 * @link       https://https://www.hidemyas.org/
 * @since      1.0.0
 *
 * @package    Trendyol_Pazaryeri
 * @subpackage Trendyol_Pazaryeri/includes
 */

/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @since      1.0.0
 * @package    Trendyol_Pazaryeri
 * @subpackage Trendyol_Pazaryeri/includes
 * @author     HidemYas <info@hidemyas.org>
 */
class Trendyol_Pazaryeri
{

    /**
     * The loader that's responsible for maintaining and registering all hooks that power
     * the plugin.
     *
     * @since    1.0.0
     * @access   protected
     * @var      Trendyol_Pazaryeri_Loader $loader Maintains and registers all hooks for the plugin.
     */
    protected $loader;

    /**
     * The unique identifier of this plugin.
     *
     * @since    1.0.0
     * @access   protected
     * @var      string $plugin_name The string used to uniquely identify this plugin.
     */
    protected $plugin_name;

    /**
     * The current version of the plugin.
     *
     * @since    1.0.0
     * @access   protected
     * @var      string $version The current version of the plugin.
     */
    protected $version;


    /**
     * Define the core functionality of the plugin.
     *
     * Set the plugin name and the plugin version that can be used throughout the plugin.
     * Load the dependencies, define the locale, and set the hooks for the admin area and
     * the public-facing side of the site.
     *
     * @since    1.0.0
     */

    public $trendyol_settings;

    public function __construct()
    {
        if (defined('TRENDYOL_PAZARYERI_VERSION')) {
            $this->version = TRENDYOL_PAZARYERI_VERSION;
        } else {
            $this->version = '1.0.0';
        }
        $this->plugin_name = 'trendyol-pazaryeri';

        $this->load_dependencies();
        $this->set_locale();
        $this->define_admin_hooks();
        $this->define_public_hooks();

        $trendyol = json_decode(get_option('trendyol_settings', ''), true);
        $this->trendyol_settings = $trendyol;

    }

    /**
     * Load the required dependencies for this plugin.
     *
     * Include the following files that make up the plugin:
     *
     * - Trendyol_Pazaryeri_Loader. Orchestrates the hooks of the plugin.
     * - Trendyol_Pazaryeri_i18n. Defines internationalization functionality.
     * - Trendyol_Pazaryeri_Admin. Defines all hooks for the admin area.
     * - Trendyol_Pazaryeri_Public. Defines all hooks for the public side of the site.
     *
     * Create an instance of the loader which will be used to register the hooks
     * with WordPress.
     *
     * @since    1.0.0
     * @access   private
     */
    private function load_dependencies()
    {

        /**
         * The class responsible for orchestrating the actions and filters of the
         * core plugin.
         */
        require_once plugin_dir_path(dirname(__FILE__)) . 'includes/class-trendyol-pazaryeri-loader.php';

        /**
         * The class responsible for defining internationalization functionality
         * of the plugin.
         */
        require_once plugin_dir_path(dirname(__FILE__)) . 'includes/class-trendyol-pazaryeri-i18n.php';

        /**
         * The class responsible for defining all actions that occur in the admin area.
         */
        require_once plugin_dir_path(dirname(__FILE__)) . 'admin/class-trendyol-pazaryeri-admin.php';

        /**
         * The class responsible for defining all actions that occur in the public-facing
         * side of the site.
         */
        require_once plugin_dir_path(dirname(__FILE__)) . 'public/class-trendyol-pazaryeri-public.php';

        $this->loader = new Trendyol_Pazaryeri_Loader();

    }

    /**
     * Define the locale for this plugin for internationalization.
     *
     * Uses the Trendyol_Pazaryeri_i18n class in order to set the domain and to register the hook
     * with WordPress.
     *
     * @since    1.0.0
     * @access   private
     */
    private function set_locale()
    {

        $plugin_i18n = new Trendyol_Pazaryeri_i18n();

        $this->loader->add_action('plugins_loaded', $plugin_i18n, 'load_plugin_textdomain');

    }

    /**
     * Register all of the hooks related to the admin area functionality
     * of the plugin.
     *
     * @since    1.0.0
     * @access   private
     */
    private function define_admin_hooks()
    {

        $plugin_admin = new Trendyol_Pazaryeri_Admin($this->get_plugin_name(), $this->get_version());

        $this->loader->add_action('admin_enqueue_scripts', $plugin_admin, 'enqueue_styles');
        $this->loader->add_action('admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts');

    }

    /**
     * Register all of the hooks related to the public-facing functionality
     * of the plugin.
     *
     * @since    1.0.0
     * @access   private
     */
    private function define_public_hooks()
    {

        $plugin_public = new Trendyol_Pazaryeri_Public($this->get_plugin_name(), $this->get_version());

        $this->loader->add_action('wp_enqueue_scripts', $plugin_public, 'enqueue_styles');
        $this->loader->add_action('wp_enqueue_scripts', $plugin_public, 'enqueue_scripts');

    }

    /**
     * Run the loader to execute all of the hooks with WordPress.
     *
     * @since    1.0.0
     */
    public function run()
    {
        $this->loader->run();
    }

    /**
     * The name of the plugin used to uniquely identify it within the context of
     * WordPress and to define internationalization functionality.
     *
     * @return    string    The name of the plugin.
     * @since     1.0.0
     */
    public function get_plugin_name()
    {
        return $this->plugin_name;
    }

    /**
     * The reference to the class that orchestrates the hooks with the plugin.
     *
     * @return    Trendyol_Pazaryeri_Loader    Orchestrates the hooks of the plugin.
     * @since     1.0.0
     */
    public function get_loader()
    {
        return $this->loader;
    }

    /**
     * Retrieve the version number of the plugin.
     *
     * @return    string    The version number of the plugin.
     * @since     1.0.0
     */
    public function get_version()
    {
        return $this->version;
    }

    /**
     * Retrieve the version number of the plugin.
     *
     * @return    string    The version number of the plugin.
     * @since     1.0.0
     */
    public function get_logo_url()
    {
        return plugin_dir_url(__DIR__) . "public/images/Trendyol-Pazaryeri.png";
    }

// Marka varsa getir, yoksa oluştur
    private function get_or_create_brand($brand_name)
    {
        try {
            $brand_name = trim(wp_strip_all_tags($brand_name));
            if (empty($brand_name)) {
                return 0;
            }

            // önce slug üzerinden kontrol et
            $slug = sanitize_title($brand_name);
            $term = get_term_by('slug', $slug, 'product_brand');

            if (!$term) {
                $new_term = wp_insert_term($brand_name, 'product_brand', ['slug' => $slug]);
                if (!is_wp_error($new_term)) {
                    return (int) $new_term['term_id'];
                } else {
                    error_log('Marka oluşturulamadı: ' . $new_term->get_error_message());
                    return 0;
                }
            }

            return (int) $term->term_id;
        } catch (Exception $e) {
            error_log('Marka hatası: ' . $e->getMessage());
            return 0;
        }
    }



    // Ana ürün ID'sini productMainId ile bulan yardımcı fonksiyon
    private function get_product_id_by_main_id($main_id)
    {
        global $wpdb;
        $product_id = $wpdb->get_var($wpdb->prepare(
            "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_trendyol_main_product_id' AND meta_value = %s",
            $main_id
        ));
        return $product_id ? (int)$product_id : 0;
    }

    public function set_product($grouped_product)
    {
        $wc_setted_products = new  Trendyol_Pazaryeri_WC_Products();
//        echo "<pre>";
//        print_r($grouped_product);
//        echo "</pre>";
//        die();
        // WooCommerce'in yüklü olup olmadığını kontrol et
        if (!class_exists('WooCommerce')) {
            error_log('Wooocommerce yüklü değil!');
            return false;
        }

        // Gelen verinin yapısını kontrol et ve düzelt
        if (!isset($grouped_product['productMainId'])) {
            // Eğer productMainId yoksa, barkod veya id kullan
            $grouped_product['productMainId'] = isset($grouped_product['barcode']) ?
                $grouped_product['barcode'] :
                (isset($grouped_product['id']) ? $grouped_product['id'] : uniqid('product_'));
        }

        // Ana ürünün var olup olmadığını productMainId ile kontrol et
        $product_id = $this->get_product_id_by_main_id($grouped_product['productMainId']);
        if (!$product_id) {
            try {
                // Yeni değişken ürün oluştur
                if (count($grouped_product['variations']) > 1) {
                    $product = new WC_Product_Variable();
                } else {
                    $product = new WC_Product_Simple();
                }
                $product->set_name($grouped_product['title']);
                $product->set_sku($grouped_product['productMainId']); // Ana SKU olarak productMainId kullan
                $product->set_status('publish');


                // Fiyatları ayarla
                $regular_price = isset($grouped_product['listPrice']) ? $grouped_product['listPrice'] : $grouped_product['salePrice'];
                $sale_price = isset($grouped_product['salePrice']) ? $grouped_product['salePrice'] : $regular_price;
                $product->set_regular_price($regular_price);
                $product->set_sale_price($sale_price);

                // Kategoriyi ayarla

                if ($this->trendyol_settings['cat'] == "on"):
                    $category_name = !empty($grouped_product['categoryName']) ? $grouped_product['categoryName'] : 'Genel';
                    $category_id = $this->get_or_create_category($category_name);
                    if ($category_id) {
                        $product->set_category_ids([$category_id]);
                    }
                endif;



                // Açıklamayı ayarla
                $description = '';
                if (isset($grouped_product['variations'][0]['description'])) {
                    $description = $grouped_product['variations'][0]['description'];
                } elseif (isset($grouped_product['description'])) {
                    $description = $grouped_product['description'];
                }

                if (!empty($description)) {
                    $product->set_description($description);
                }

                // Resimleri yükle
                if ($this->trendyol_settings['galeri'] == "on"):
//                            echo "<pre>";
//                            print_r($grouped_product['images']);
//                            echo "</pre>";
//                            die();
                    if (isset($grouped_product['images']) && !empty($grouped_product['images'])) {
                        $this->set_product_images($product, $grouped_product['images']);
                    }
                endif;

                // Ürünü kaydet
                $product_id = $product->save();
                $wc_setted_products->addProduct($grouped_product['title'], $product_id);

                // trendyol_settings ayarından marka atamasının etkin olup olmadığını kontrol edin
                // Marka ürünle eşleştirme
                if ($this->trendyol_settings['marka'] == "on") {
                    $brand_name = !empty($grouped_product['brand']) ? $grouped_product['brand'] : 'Genel Marka';

                    $brand_id = $this->get_or_create_brand($brand_name);

                    if ($brand_id) {
                        // marka tek olsun diye false
                        wp_set_object_terms($product->get_id(), (int) $brand_id, 'product_brand', false);

                        // debug için
                        $terms = wp_get_object_terms($product->get_id(), 'product_brand');
                        error_log('Ürün ' . $product->get_id() . ' için marka eşleşti: ' . print_r($terms, true));
                    }
                }

                if (count($grouped_product['variations']) > 1) {
//                 Varyasyon özelliklerini oluştur
                    if ($this->trendyol_settings['ozellik'] == "on"):
                        if (isset($grouped_product['variations']) && !empty($grouped_product['variations'])) {
                            $this->create_variation_attributes($product_id, $grouped_product['variations']);

//                         Varyasyonları oluştur
                            $this->create_variations($product_id, $grouped_product['variations'], $grouped_product['salePrice']);
                        }
                    endif;
                }

                // Sadece varyasyonlu ürünler için varyasyonları oluştur
//            if (count($grouped_product['variations'])>1) {
//                if ($this->trendyol_settings['ozellik'] == "on") {
//                    $this->create_variation_attributes($product_id, $grouped_product['variations']);
//                    $this->create_variations($product_id, $grouped_product['variations']);
//                }
//            } else {
//                // Basit ürünse stok ve diğer özelliklerini doğrudan ayarla
//                if ($this->trendyol_settings['stok'] == "on") {
//                    $quantity = isset($grouped_product['quantity']) ? $grouped_product['quantity'] : 0;
//                    $product->set_stock_quantity($quantity);
//                    $product->set_manage_stock(true);
//                    $product->set_stock_status($quantity > 0 ? 'instock' : 'outofstock');
//                    $product->save();
//                }
//            }


                // Ana ürün ID'sini meta olarak kaydet
                update_post_meta($product_id, '_trendyol_main_product_id', $grouped_product['productMainId']);

            } catch (Exception $e) {
                error_log('Ürün oluşturma hatası: ' . $e->getMessage());
                return false;
            }
        } else {
            // Mevcut ürünü güncelle
            try {
                $product = wc_get_product($product_id);
                if ($product) {
                    $this->update_existing_product($product, $grouped_product);
                }
            } catch (Exception $e) {
                error_log('Ürün güncelleme hatası: ' . $e->getMessage());
                return false;
            }
        }

        return $product_id;
    }


// Varyasyonları oluşturan yardımcı fonksiyon
    private function create_variations($product_id, $variations)
    {
        try {
            $parent_product = wc_get_product($product_id);
            if (!$parent_product) {
                return;
            }


            foreach ($variations as $variation_data) {
                $variation_id = $this->get_variation_id_by_barcode($parent_product->get_id(), $variation_data['barcode']);

                $variation = wc_get_product_object('variation', $variation_id);

                // Mevcut varyasyon yoksa yenisini oluştur
                if (!$variation || !$variation->get_id()) {
                    $variation = new WC_Product_Variation();
                    $variation->set_parent_id($product_id);
                }

                // Gelen verideki fiyat ve stok bilgilerini ayarla
                $variation->set_regular_price($variation_data['listPrice']);
                $variation->set_sale_price($variation_data['salePrice']);
                $variation->set_sku($variation_data['barcode']);

                // Stok Yönetimi
                if ($this->trendyol_settings['stok'] == "on"):
                    $variation->set_manage_stock(true);
                    $variation->set_stock_quantity($variation_data['quantity']);
                    $variation->set_stock_status($variation_data['quantity'] > 0 ? 'instock' : 'outofstock');
                endif;


                // Renk ve beden özelliklerini eşleştir
                $variation_attributes = [];
                foreach ($variation_data['attributes'] as $attr_name => $attr_value) {
                    if (in_array($attr_name, ['Renk', 'Beden'])) {
                        // WooCommerce taksonomi slug'ını oluştur
                        $taxonomy_slug = 'pa_' . sanitize_title($attr_name);

                        // Değeri küçük harfe çevir ve slug formatına getir
                        $term_slug = sanitize_title($attr_value);

                        // Eşleştirilmiş özelliği varyasyonun özelliklerine ekle
                        $variation_attributes[$taxonomy_slug] = $term_slug;
                    }
                }
                // Varyasyonun özelliklerini ayarla
                $variation->set_attributes($variation_attributes);

                // Varyasyon resmini ayarla
                if (!empty($variation_data['images'])) {
                    $first_image = $variation_data['images'][0];
                    if (isset($first_image['url'])) {
                        $image_id = $this->upload_variation_image($first_image['url'], $product_id);
                        if ($image_id > 0) {
                            $variation->set_image_id($image_id);
                        }
                    }
                }

                // Varyasyonu kaydet
                $variation->save();
            }
//            $this->sync_product_variations($product_id);
            if (!empty($variations)) {
                $first_variation_data = $variations[0];
                $default_attributes = [];

                foreach ($first_variation_data['attributes'] as $attr_name => $attr_value) {
                    // Sadece Renk ve Beden gibi taksonomiye eklenen özellikleri al
                    if (in_array($attr_name, ['Renk', 'Beden'])) {
                        // Özellik adını ve değerini slug formatına dönüştür
                        $attribute_slug = 'pa_' . sanitize_title($attr_name);
                        $term_slug = sanitize_title($attr_value);
                        $default_attributes[$attribute_slug] = $term_slug;
                    }
                }

                // Varsayılan özellikleri ana ürüne kaydet
                $parent_product->set_default_attributes($default_attributes);
                $parent_product->save();
            }
            $this->sync_product_variations($parent_product);

        } catch (Exception $e) {
            error_log('Varyasyon oluşturma/güncelleme hatası: ' . $e->getMessage());
        }
    }

    private function upload_variation_image($image_url, $product_id)
    {
        if (empty($image_url)) {
            return 0;
        }

        // Yükleme dizinini al
        $upload_dir = wp_upload_dir();
        $image_data = file_get_contents($image_url);
        $filename = basename($image_url);

        // Dosya adını benzersiz hale getir
        $unique_filename = wp_unique_filename($upload_dir['path'], $filename);
        $file_path = $upload_dir['path'] . '/' . $unique_filename;

        // Dosya yolu klasörü yoksa oluştur
        if (!wp_mkdir_p($upload_dir['path'])) {
            error_log('Klasör oluşturulamadı: ' . $upload_dir['path']);
            return 0;
        }

        // Resmi kaydet
        if (file_put_contents($file_path, $image_data) === false) {
            error_log('Dosya yazılamadı: ' . $file_path);
            return 0;
        }

        // Medya kütüphanesine eklemek için gerekli verileri hazırla
        $wp_filetype = wp_check_filetype($unique_filename, null);
        $attachment = [
            'post_mime_type' => $wp_filetype['type'],
            'post_title' => sanitize_file_name($unique_filename),
            'post_content' => '',
            'post_status' => 'inherit',
        ];

        $attach_id = wp_insert_attachment($attachment, $file_path, $product_id);

        if (is_wp_error($attach_id)) {
            error_log('Medya kütüphanesine dosya eklenirken hata: ' . $attach_id->get_error_message());
            return 0;
        }

        require_once(ABSPATH . 'wp-admin/includes/image.php');
        $attach_data = wp_generate_attachment_metadata($attach_id, $file_path);
        wp_update_attachment_metadata($attach_id, $attach_data);

        return $attach_id;
    }

// Kategoriyi getiren veya oluşturan yardımcı fonksiyon
    private function get_or_create_category($category_name)
    {
        try {
            $category = get_term_by('name', $category_name, 'product_cat');
            if (!$category) {
                $new_category = wp_insert_term($category_name, 'product_cat');
                if (!is_wp_error($new_category)) {
                    return $new_category['term_id'];
                } else {
                    error_log('Kategori oluşturma hatası: ' . $new_category->get_error_message());
                }
            } else {
                return $category->term_id;
            }
        } catch (Exception $e) {
            error_log('Kategori işleme hatası: ' . $e->getMessage());
        }
        return 0;
    }

// Mevcut ürünü güncelleyen yardımcı fonksiyon
    private function update_existing_product($product, $grouped_product)
    {
        try {
            // Ana ürün bilgilerini güncelle
            $product->set_name($grouped_product['title']);

            // Fiyatları güncelle
            $regular_price = isset($grouped_product['listPrice']) ? $grouped_product['listPrice'] : $grouped_product['salePrice'];
            $sale_price = isset($grouped_product['salePrice']) ? $grouped_product['salePrice'] : $regular_price;
            $product->set_regular_price($regular_price);
            $product->set_sale_price($sale_price);

            // Kategoriyi güncelle
            $category_name = !empty($grouped_product['categoryName']) ? $grouped_product['categoryName'] : 'Genel';
            $category_id = $this->get_or_create_category($category_name);
            if ($category_id) {
                $product->set_category_ids([$category_id]);
            }

            // Açıklamayı güncelle
            $description = '';
            if (isset($grouped_product['variations'][0]['description'])) {
                $description = $grouped_product['variations'][0]['description'];
            } elseif (isset($grouped_product['description'])) {
                $description = $grouped_product['description'];
            }

            if (!empty($description)) {
                $product->set_description($description);
            }

            // Resimleri güncelle
            if (isset($grouped_product['images']) && !empty($grouped_product['images'])) {
                $this->set_product_images($product, $grouped_product['images']);
            }

            // Ürünü kaydet
            $product->save();

            // Varyasyonları güncelle
            if (isset($grouped_product['variations']) && !empty($grouped_product['variations'])) {
                $this->update_variations($product->get_id(), $grouped_product['variations'], $grouped_product['salePrice']);
            }
        } catch (Exception $e) {
            error_log('Ürün güncelleme hatası: ' . $e->getMessage());
        }
    }

    // Ürün resimlerini ayarlayan yardımcı fonksiyon
    private function set_product_images($product, $images)
    {
        if (empty($images)) return;

        try {
            // Ana resim
            if (isset($images[0]['url'])) {
                $image_url = $images[0]['url'];
                $image_id = $this->trendyol_pazaryeri_upload_image_from_url($image_url);
                if ($image_id) {
                    $product->set_image_id($image_id);
                }
            }

            // Galeri resimleri
            $gallery_ids = [];
            for ($i = 1; $i < count($images); $i++) {
                if (isset($images[$i]['url'])) {
                    $gallery_id = $this->trendyol_pazaryeri_upload_image_from_url($images[$i]['url']);
                    if ($gallery_id) {
                        $gallery_ids[] = $gallery_id;
                    }
                }
            }
            if (!empty($gallery_ids)) {
                $product->set_gallery_image_ids($gallery_ids);
            }
        } catch (Exception $e) {
            error_log('Resim yükleme hatası: ' . $e->getMessage());
        }
    }

// Resim yükleme fonksiyonu
    private function trendyol_pazaryeri_upload_image_from_url($image_url)
    {
        if (empty($image_url)) return 0;

        try {
            $image_data = file_get_contents($image_url);
            if (!$image_data) {
                error_log('Resim indirilemedi: ' . $image_url);
                return 0;
            }

            $upload_dir = wp_upload_dir();
            $filename = basename($image_url);
            $filename = sanitize_file_name($filename);

            // Benzersiz bir dosya adı oluşturmak için bu satırı ekleyin:
            $unique_filename = wp_unique_filename($upload_dir['path'], $filename);
            $filepath = $upload_dir['path'] . '/' . $unique_filename;

            if (!wp_mkdir_p($upload_dir['path'])) {
                error_log('Klasör oluşturulamadı: ' . $upload_dir['path']);
                return 0;
            }

            file_put_contents($filepath, $image_data);

            $filetype = wp_check_filetype_and_ext($filepath, $unique_filename);

            if (!in_array(strtolower($filetype['ext']), array('jpg', 'jpeg', 'png', 'gif'))) {
                error_log('Desteklenmeyen dosya türü: ' . $filetype['ext']);
                unlink($filepath); // Hatalı dosyayı sil
                return 0;
            }

            $attachment = array(
                'post_mime_type' => $filetype['type'],
                'post_title' => preg_replace('/\.[^.]+$/', '', $unique_filename),
                'post_content' => '',
                'post_status' => 'inherit'
            );

            $attach_id = wp_insert_attachment($attachment, $filepath);
            if (!is_wp_error($attach_id)) {
                require_once(ABSPATH . 'wp-admin/includes/image.php');
                $attach_data = wp_generate_attachment_metadata($attach_id, $filepath);
                wp_update_attachment_metadata($attach_id, $attach_data);
                return $attach_id;
            } else {
                error_log('Resim eklenemedi: ' . $attach_id->get_error_message());
                unlink($filepath);
                return 0;
            }
        } catch (Exception $e) {
            error_log('Resim yükleme hatası: ' . $e->getMessage());
            return 0;
        }
    }

// Varyasyon ID'sini barkod ile bulan yardımcı fonksiyon
    private function get_variation_id_by_barcode($barcode)
    {
        global $wpdb;
        $variation_id = $wpdb->get_var($wpdb->prepare(
            "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_sku' AND meta_value = %s",
            $barcode
        ));
        return $variation_id ? (int)$variation_id : 0;
    }

// Varyasyonları güncelleyen yardımcı fonksiyon
    private function update_variations($product_id, $variations, $base_price = 0)
    {
        try {
            foreach ($variations as $variation_data) {
                $barcode = isset($variation_data['barcode']) ? $variation_data['barcode'] : '';
                $variation_id = $this->get_variation_id_by_barcode($barcode);

                if ($variation_id) {
                    $variation = wc_get_product($variation_id);
                    if ($variation) {
                        $price = isset($variation_data['salePrice']) ? $variation_data['salePrice'] :
                            (isset($variation_data['price']) ? $variation_data['price'] : $base_price);
                        $variation->set_regular_price($price);
                        $variation->set_sale_price($price);

                        $quantity = isset($variation_data['quantity']) ? $variation_data['quantity'] : 0;
                        $variation->set_stock_quantity($quantity);
                        $variation->set_manage_stock(true);
                        $variation->set_stock_status($quantity > 0 ? 'instock' : 'outofstock');
                        $variation->save();
                    }
                } else {
                    // Yeni varyasyon ekle
                    $this->create_variations($product_id, [$variation_data], $base_price);
                }
            }
        } catch (Exception $e) {
            error_log('Varyasyon güncelleme hatası: ' . $e->getMessage());
        }
    }


// Ürün açıklamasını getiren yardımcı fonksiyon
    private function get_product_description($grouped_product)
    {
        $description = '';

        // Öncelikle ana üründe açıklama var mı kontrol et
        if (isset($grouped_product['description']) && !empty($grouped_product['description'])) {
            $description = $grouped_product['description'];
        } // Yoksa varyasyonlardan açıklama ara
        elseif (isset($grouped_product['variations']) && !empty($grouped_product['variations'])) {
            foreach ($grouped_product['variations'] as $variation) {
                if (isset($variation['description']) && !empty($variation['description'])) {
                    $description = $variation['description'];
                    break;
                }
            }
        }

        // Eğer hala açıklama yoksa, özelliklerden oluştur
        if (empty($description) && isset($grouped_product['variations']) && !empty($grouped_product['variations'])) {
            $description = $this->generate_description_from_attributes($grouped_product['variations'][0]);
        }

        return $description;
    }

// Özelliklerden açıklama oluşturan yardımcı fonksiyon
    private function generate_description_from_attributes($variation)
    {
        $description = "Ürün Özellikleri:\n";

        if (isset($variation['attributes']) && is_array($variation['attributes'])) {
            foreach ($variation['attributes'] as $key => $value) {
                $description .= "- " . $key . ": " . $value . "\n";
            }
        }

        return $description;
    }


// Renk-resim eşleştirmesi yapan yardımcı fonksiyon
    private function process_color_images($main_product_images, $variations)
    {
        $color_images = [];

        // Ana resimleri işle
        if (!empty($main_product_images)) {
            foreach ($main_product_images as $index => $image) {
                $color_images['default'][] = [
                    'url' => $image['url'],
                    'index' => $index
                ];
            }
        }

        // Varyasyonlardan renk bilgilerini topla
        $colors = [];
        foreach ($variations as $variation) {
            if (isset($variation['attributes']['Renk'])) {
                $colors[] = $variation['attributes']['Renk'];
            }
        }
        $colors = array_unique($colors);

        // Her renk için varsayılan resim ata
        foreach ($colors as $color) {
            if (!isset($color_images[$color])) {
                $color_images[$color] = $color_images['default'];
            }
        }

        return $color_images;
    }

// Varyasyon için uygun resmi getiren yardımcı fonksiyon
    private function get_variation_image($variation_data, $color_images, $main_product_images)
    {
        $image_id = 0;

        // Öncelikle varyasyona özel resim var mı kontrol et
        if (isset($variation_data['images']) && !empty($variation_data['images'])) {
            $image_id = trendyol_pazaryeri_upload_image_from_url($variation_data['images'][0]['url']);
        }

        // Yoksa, renge uygun resmi bul
        if (!$image_id && isset($variation_data['attributes']['Renk'])) {
            $color = $variation_data['attributes']['Renk'];
            if (isset($color_images[$color]) && !empty($color_images[$color])) {
                $image_id = trendyol_pazaryeri_upload_image_from_url($color_images[$color][0]['url']);
            }
        }

        // Hala resim yoksa, ana ürünün ilk resmini kullan
        if (!$image_id && !empty($main_product_images)) {
            $image_id = trendyol_pazaryeri_upload_image_from_url($main_product_images[0]['url']);
        }

        return $image_id;
    }

// Varyasyon sırasını belirleyen yardımcı fonksiyon
    private function get_variation_order($variation_data)
    {
        $order = 0;

        // Renk sırası
        if (isset($variation_data['attributes']['Renk'])) {
            $color_order = [
                'Siyah' => 1,
                'Beyaz' => 2,
                'Kırmızı' => 3,
                'Mavi' => 4,
                'Yeşil' => 5,
                'Sarı' => 6,
                'Turuncu' => 7,
                'Mor' => 8,
                'Pembe' => 9,
                'Kahverengi' => 10,
                'Gri' => 11,
                'Bej' => 12,
                'Ekru' => 13,
                'Lacivert' => 14,
                'Bordo' => 15
            ];

            $color = $variation_data['attributes']['Renk'];
            if (isset($color_order[$color])) {
                $order += $color_order[$color] * 100;
            }
        }

        // Beden sırası
        if (isset($variation_data['attributes']['Beden'])) {
            $size_order = [
                '35' => 1,
                '36' => 2,
                '37' => 3,
                '38' => 4,
                '39' => 5,
                '40' => 6,
                '41' => 7,
                '42' => 8,
                '43' => 9,
                '44' => 10,
                '45' => 11,
                '46' => 12
            ];

            $size = $variation_data['attributes']['Beden'];
            if (isset($size_order[$size])) {
                $order += $size_order[$size];
            }
        }

        return $order;
    }


// Özellik taksonomisini oluşturan yardımcı fonksiyon
    private function create_attribute_taxonomy($attr_name, $taxonomy)
    {
        try {
            // Global özellik olarak oluştur
            $attribute_name = wc_sanitize_taxonomy_name($attr_name);

            // Özellik var mı kontrol et
            $attribute_id = wc_attribute_taxonomy_id_by_name($attr_name);

            if (!$attribute_id) {
                // Yeni özellik oluştur
                $args = array(
                    'slug' => $attribute_name,
                    'name' => $attr_name,
                    'type' => 'select',
                    'orderby' => 'menu_order',
                    'has_archives' => false,
                );

                $result = wc_create_attribute($args);

                if (is_wp_error($result)) {
                    error_log('Özellik oluşturma hatası: ' . $result->get_error_message());
                    return false;
                }

                // Taksonomiyi kaydet
                register_taxonomy(
                    $taxonomy,
                    'product',
                    array(
                        'label' => $attr_name,
                        'rewrite' => false,
                        'hierarchical' => false,
                    )
                );

                return true;
            }

            return true;
        } catch (Exception $e) {
            error_log('Taksonomi oluşturma hatası: ' . $e->getMessage());
            return false;
        }
    }


// Varyasyonları senkronize eden yardımcı fonksiyon
    private function sync_product_variations($parent_product)
    {
        try {
            if (!is_a($parent_product, 'WC_Product_Variable')) {
                error_log('Senkronizasyon hatası: Ürün nesnesi bir WC_Product_Variable değil.');
                return;
            }

            WC_Data_Store::load('product-' . $parent_product->get_type())->sync_price($parent_product);

        } catch (Exception $e) {
            error_log('Varyasyon senkronizasyon hatası: ' . $e->getMessage());
        }
    }

    // Özelliklerin doğru oluşturulduğunu kontrol eden yardımcı fonksiyon
    private function verify_product_attributes($product_id)
    {
        try {
            $product = wc_get_product($product_id);
            if (!$product) return false;

            $attributes = $product->get_attributes();
            $valid = true;

            foreach ($attributes as $attribute) {
                if ($attribute->is_taxonomy()) {
                    $taxonomy = $attribute->get_name();
                    $options = $attribute->get_options();

                    // Terimlerin varlığını kontrol et
                    foreach ($options as $option) {
                        $term = get_term_by('name', $option, $taxonomy);
                        if (!$term || is_wp_error($term)) {
                            error_log('Terim bulunamadı: ' . $option . ' in ' . $taxonomy);
                            $valid = false;
                        }
                    }
                }
            }

            return $valid;
        } catch (Exception $e) {
            error_log('Özellik doğrulama hatası: ' . $e->getMessage());
            return false;
        }
    }


    private function create_variation_attributes($product_id, $variations)
    {
        try {
            $product = wc_get_product($product_id);
            if (!$product) return;

            $attribute_names = ['Renk', 'Beden'];
            $attributes = [];

            foreach ($attribute_names as $attr_name) {
                $taxonomy = 'pa_' . sanitize_title($attr_name);

                // Gelen verilere göre dinamik olarak terimleri oluştur
                $options = [];
                foreach ($variations as $variation) {
                    if (isset($variation['attributes'][$attr_name])) {
                        $option = $variation['attributes'][$attr_name];
                        $options[] = $option;
                    }
                }


                // Eğer hiç seçenek yoksa, bu attribute'u atla
                if (empty($options)) {
                    continue;
                }

                $options = array_unique($options);

                // Eğer taksonomi yoksa, oluştur
                if (!taxonomy_exists($taxonomy)) {
                    $this->create_attribute_taxonomy($attr_name, $taxonomy);
                }

                // Terimlerin veritabanında var olduğundan emin ol
                foreach ($options as $option) {
                    if (!term_exists($option, $taxonomy)) {
                        wp_insert_term($option, $taxonomy);
                    }
                }


                $attribute = new WC_Product_Attribute();
                $attribute->set_id(wc_attribute_taxonomy_id_by_name($attr_name));
                $attribute->set_name($taxonomy);
                $attribute->set_options($options);
                $attribute->set_visible(true);
                $attribute->set_variation(true);
                $attributes[] = $attribute;
            }

            $product->set_attributes($attributes);
            $product->save();

        } catch (Exception $e) {
            error_log('Varyasyon özellikleri oluşturma hatası: ' . $e->getMessage());
        }

        // Burası varyasyın seçiciliği olmayanlar

        try {
            $product = wc_get_product($product_id);
            if (!$product) {
                return;
            }

            $new_attributes = [];
            $variation_attributes_to_skip = ['Renk', 'Beden', 'Web Color'];

            foreach ($variations as $variation) {
                if (isset($variation['attributes']) && is_array($variation['attributes'])) {
                    foreach ($variation['attributes'] as $attr_name => $attr_value) {
                        if (!in_array($attr_name, $variation_attributes_to_skip)) {
                            if (!isset($new_attributes[$attr_name])) {
                                $new_attributes[$attr_name] = [];
                            }
                            $new_attributes[$attr_name][] = $attr_value;
                        }
                    }
                }
            }

            $attributes_to_set = [];

            // Önce ürünün mevcut özelliklerini koru
            $existing_attributes = $product->get_attributes();
            foreach ($existing_attributes as $existing_attribute) {
                $attributes_to_set[$existing_attribute->get_name()] = $existing_attribute;
            }

            // Yeni özellikleri ekle veya mevcutları güncelle
            foreach ($new_attributes as $attr_name => $options) {
                $options = array_unique($options);
                $taxonomy = 'pa_' . sanitize_title($attr_name);

                // Taksonomi ve terimleri oluşturma
                if (!taxonomy_exists($taxonomy)) {
                    $this->create_attribute_taxonomy($attr_name, $taxonomy);
                }
                foreach ($options as $option) {
                    if (!term_exists($option, $taxonomy)) {
                        wp_insert_term($option, $taxonomy);
                    }
                }

                // Yeni özelliği oluştur
                $attribute = new WC_Product_Attribute();
                $attribute->set_id(wc_attribute_taxonomy_id_by_name($attr_name));
                $attribute->set_name($taxonomy);
                $attribute->set_options($options);
                $attribute->set_visible(true); // Ürün sayfasında görünür yap
                $attribute->set_variation(false); // Varyasyon için kullanılmaz

                // Mevcut bir özellikse üzerine yaz
                $attributes_to_set[$taxonomy] = $attribute;
            }

            $product->set_attributes($attributes_to_set);
            $product->save();

        } catch (Exception $e) {
            error_log('Ürün özellikleri oluşturma hatası: ' . $e->getMessage());
        }

    }

}
