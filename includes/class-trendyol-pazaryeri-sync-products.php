<?php
/**
 * WooCommerce ürünlerini Trendyol ile senkronize ederken kullanılacak sınıf.
 *
 * @since      1.0.0
 * @package    Trendyol_Pazaryeri
 * @subpackage Trendyol_Pazaryeri/includes
 * @author
 */
class Trendyol_Pazaryeri_SYNC_Products {

    /**
     * Eklenti tarafından yüklenen ürünler (cache gibi tutulur).
     *
     * @var array
     */
    private $uploaded_products = [];

    /**
     * Güncellenecek Barkod Listesi
     *
     * @var array
     */
    private $barcode_list = [];

    /**
     * Güncellenecek Barkod Listesi
     *
     * @var string
     */
    private $sync_logs = "Trendyol Pazaryeri Ürün Aktarım Logları<br/>=======================================================================================";

    /**
     * Sistemin Ürün stok ve fiyat güncelleme sıklığı
     *
     * @var array
     */
    private $loop_time ;
    /**
     * Yüklenen Ürünleri Taşıyan Ana Class
     *
     * @var class
     */
    private $ty_wc_products;

    /**
     * Trendyola Bağlanılacak API Sınıfı
     *
     * @var class
     */
    private $ty_api;


    /**
     * Constructor
     */
    public function __construct() {
        $ty_wc_products = new Trendyol_Pazaryeri_WC_Products();
        $this->ty_api = new Trendyol_Pazaryeri_API();

        $this->uploaded_products = $ty_wc_products->getUploadedProducts();
        $this->ty_wc_products = $ty_wc_products;
        $this->setLoopTime();
    }

    /**
     * Güncellenecek Ürünleri Tespit Et
     * @return $this
     * */
    public function checkkUpdatesProducts(){
        $product_list = $this->uploaded_products;
        $barcode_list = [];

        foreach ($product_list as $product){
            $product_id = $product['id'];
            $wc_product = wc_get_product($product_id);

            if (!$wc_product) {
                continue;
            }

            // Varyasyonlu ürün mü?
            if ($wc_product->is_type('variable')) {
                $children_ids = $wc_product->get_children();
                foreach ($children_ids as $child_id) {
                    $variation = wc_get_product($child_id);
                    if ($variation && $variation->get_sku()) {
                        $barcode_list[$product_id][] = $variation->get_sku();
                    }
                }
            } else {
                // Basit ürün
                if ($wc_product->get_sku()) {
                    $barcode_list[$product_id][] = $wc_product->get_sku();
                }
            }
        }

        $this->barcode_list =  $barcode_list;

        return $this;
    }

    public function loadUpdateProducts(){
        $uploaded_products_cls = $this->ty_wc_products;
        $barcodes = $this->barcode_list;
        $update_list = [];
        foreach ($barcodes as $product_id => $codes){
            foreach ($codes as $barcode){
                $filter = ['barcode' =>$barcode ];
                $product_response = $this->ty_api->connect($filter);
                if (isset($product_response['content'][0])){
                    $product_data = $product_response['content'][0];

                    $product_info=['product_id'=>$product_id,'barcode'=>$barcode];
                    $stock = $product_data['quantity'];
                    $list_price = $product_data['listPrice'];
                    $sale_price = $product_data['salePrice'];
                    $this->updateProductStockPrice($product_info,$stock,$list_price,$sale_price);
                    $update_list[$product_id][]=[$product_info,$stock,$list_price,$sale_price];
                    // product id göre güncelleme zamanı ekleme
                    $uploaded_products_cls->updateProductUpTime($product_id);

                }
            }
        }
        $this->saveSyncLog();
        return $update_list;
    }

    public function updateProductStockPrice($product_info, $stock, $list_price, $sale_price) {
        $product_id = $product_info['product_id'];
        $barcode    = $product_info['barcode'];

        // Öncelikle ürün objesini ID üzerinden getir
        $product = wc_get_product($product_id);

        // Eğer ürün bulunamadıysa barkodu SKU gibi dene
        if (!$product && !empty($barcode)) {
            $product_id = wc_get_product_id_by_sku($barcode);
            if ($product_id) {
                $product = wc_get_product($product_id);
            }
        }

        // Ürün yoksa direkt çık
        if (!$product) {
            $this->addSyncLog("Ürün bulunamadı -> ID: {$product_info['product_id']} Barkod/SKU: {$barcode}");
            error_log("Ürün bulunamadı -> ID: {$product_info['product_id']} Barkod/SKU: {$barcode}");
            return false;
        }

        // Stok güncelleme
        if ($stock !== null) {
            $product->set_manage_stock(true); // stok yönetimini aç
            $product->set_stock_quantity(intval($stock)); // stok adedi
            $product->set_stock_status($stock > 0 ? 'instock' : 'outofstock'); // stok durumunu ayarla
        }

        // Fiyat güncelleme
        if ($list_price !== null) {
            $product->set_regular_price($list_price); // normal fiyat
        }
        if ($sale_price !== null && $sale_price > 0 && $sale_price < $list_price) {
            $product->set_sale_price($sale_price); // indirimli fiyat
        } else {
            $product->set_sale_price(''); // geçersizse kaldır
        }

        // Değişiklikleri kaydet
        $product->save();
        $this->addSyncLog("Ürün Güncellendi -> ID: {$product_info['product_id']} Barkod/SKU: {$barcode}");

        return true;
    }


    private  function addSyncLog(string $txt){
        $this->sync_logs.=$txt;
    }

    /**
     * İlgili Loglara kayıt eder
     * @return  void
     * */
    private function saveSyncLog(){
        $txt_data = $this->sync_logs;
        update_option('ty_update_sync_log', $txt_data);
    }
    public  function getSyncLog(){
        return $this->sync_logs;
    }

    public function getLoopTime(){
        $sure = $this->loop_time;
        return $sure;
    }
    public function setLoopTime(){
        $current = get_option('ty_update_interval', 'six_hours');
        $this->loop_time = trendyol_cron_loop_times($current);
        return $this;
    }


}
