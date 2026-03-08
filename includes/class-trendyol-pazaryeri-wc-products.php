<?php
/**
 * WooCommerce ürünlerini Trendyol ile senkronize ederken kullanılacak sınıf.
 *
 * @since      1.0.0
 * @package    Trendyol_Pazaryeri
 * @subpackage Trendyol_Pazaryeri/includes
 * @author
 */
class Trendyol_Pazaryeri_WC_Products {

    /**
     * Eklenti tarafından yüklenen ürünler (cache gibi tutulur).
     *
     * @var array
     */
    private $uploaded_products = [];

    /**
     * options tablosunda kullanılacak key
     *
     * @var string
     */
    private $option_slug = "trendyol_wc_uploaded";

    /**
     * Constructor
     */
    public function __construct() {
        $products = get_option($this->option_slug, []);
        $this->uploaded_products = $products; // bu aktarım olmalı
        if (!is_array($products)) {
            $products = [];
        }else{
            foreach ($products as $key => $product){
                if (!$this->checkProductByName($product['name'])){
                    unset($products[$key]);
                }
            }
        }

        $this->uploaded_products = $products;

    }

    /**
     * Yüklenmiş ürünleri getir
     *
     * @return array
     */
    public function getUploadedProducts() {
        return $this->uploaded_products;
    }

    /**
     * Yüklenmiş ürünlerin sayısını getir
     *
     * @return int
     */
    public function getUploadedProductsCount() {
        return count($this->uploaded_products);
    }

    /**
     * Ürünleri kaydet
     *
     * @return void
     */
    private function saveProducts() {
        update_option($this->option_slug, $this->uploaded_products);
    }

    /**
     * Yeni ürün ekle
     *
     * @param string $name
     * @param int $id
     * @return bool
     */
    public function addProduct($name, $id) {
        $slug = $this->createSlug($name);
        if (!$this->checkProductByName($name)) {
            $product_info = [
                'slug'  => $slug,
                'name'  => $name,
                'id'    => $id,
                'time'  => current_time('mysql')
            ];
            $this->uploaded_products[$slug] = $product_info;
            $this->saveProducts();
            return true;
        }
        return false;
    }

    /**
     * Yeni ürün ekle
     *
     * @param int $id : ürün id değeri
     * @return bool
     */
    public function updateProductUpTime( $id) {
        $products = $this->getUploadedProducts();
        foreach ($products as $product){
            if ($product['id']==$id){
                $this->uploaded_products[$product['slug']]['update_time']=current_time('mysql');
                $this->saveProducts();
            }
        }
    }

    /**
     * İsim ile ürün var mı kontrol et
     *
     * @param string $name
     * @return bool
     */
    public function checkProductByName($name) {
        $slug = $this->createSlug($name);
        if (isset($this->uploaded_products[$slug])){
            $product_info = $this->uploaded_products[$slug];
            if ($this->otom_product_exists($product_info['id'])==1){
                return  true;
            }else{
                // delete product
                $this->deleteProduct($name);
                return  false;
            }
        }
        return isset($this->uploaded_products[$slug]);
    }

    private function otom_product_exists( $product_id ) {
        $product = wc_get_product( $product_id );
        return ( $product && $product->get_id() > 0 );
    }

    /**
     * Slug oluşturucu
     *
     * @param string $string
     * @return string
     */
    public function createSlug($string) {
        // Türkçe karakterleri İngilizce karşılıklarına çevir
        $turkish = ['ç', 'Ç', 'ğ', 'Ğ', 'ı', 'İ', 'ö', 'Ö', 'ş', 'Ş', 'ü', 'Ü'];
        $english = ['c', 'c', 'g', 'g', 'i', 'i', 'o', 'o', 's', 's', 'u', 'u'];
        $string = str_replace($turkish, $english, $string);

        // Küçük harfe çevir
        $string = mb_strtolower($string, 'UTF-8');

        // Harf ve rakam dışındaki karakterleri tire yap
        $string = preg_replace('/[^a-z0-9\s-]/', '', $string);

        // Boşlukları ve fazla tireleri düzenle
        $string = preg_replace('/[\s-]+/', '-', $string);

        // Baş ve sondaki tireleri sil
        $string = trim($string, '-');

        return $string;
    }

    /**
     * Slug ile ürün sil
     *
     * @param string $name
     * @return bool
     */
    public function deleteProduct($name) {
        $slug = $this->createSlug($name);
        if (isset($this->uploaded_products[$slug])) {
            unset($this->uploaded_products[$slug]);
            $this->saveProducts();
            return true;
        }
        return false;
    }

    /**
     * Belirli bir ürünü getir
     *
     * @param string $name
     * @return array|false
     */
    public function getProduct($name) {
        $slug = $this->createSlug($name);
        return $this->uploaded_products[$slug] ?? false;
    }

    /**
     * Tüm kayıtları sıfırla
     *
     * @return void
     */
    public function resetProducts() {
        $this->uploaded_products = [];
        delete_option($this->option_slug);
    }
}
