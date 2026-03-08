<?php
/**
 * WooCommerce ürünlerini Trendyol ile senkronize ederken kullanılacak sınıf.
 *
 * @since      1.0.0
 * @package    Trendyol_Pazaryeri
 * @subpackage Trendyol_Pazaryeri/includes
 * @author
 */
class Trendyol_Pazaryeri_Cron_Jobs {

    /**
     * Eklenti Döngü Süresinin keyini tutar
     *
     * @var string
     */
    private $cron_interval;


    /**
     * Eklenti Döngü Süresinin array
     *
     * @var array
     */
    private $cron_interval_arr;


    /**
     * Trendyol SYNC
     *
     * @var mixed
     */
    private $TY_SYNC;

    public function __construct() {
        $interval = get_option('ty_update_interval', '');
        if (!empty($interval)){
            $this->cron_interval_arr = trendyol_cron_loop_times($interval);
        }
        $this->TY_SYNC = new Trendyol_Pazaryeri_SYNC_Products();
        $this->cron_interval = $interval;
    }

    public  function getInterval(){
        return $this->cron_interval;
    }


    public function trendyol_update_stock_pricies() {
        $ty_sync = $this->TY_SYNC;
        $ty_sync->checkkUpdatesProducts()->loadUpdateProducts();
        error_log('Ürün Güncelleme İşlemi Çalıştı : ' .current_time('mysql'));
    }

}
