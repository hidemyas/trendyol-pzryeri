<?php

/**
 * Provide a admin area view for the plugin
 *
 * This file is used to markup the admin-facing aspects of the plugin.
 *
 * @link       https://https://www.hidemyas.org/
 * @since      1.0.0
 *
 * @package    Trendyol_Pazaryeri
 * @subpackage Trendyol_Pazaryeri/admin/partials
 */

/*İLK Ayar */
$trendyol_settings = get_option('trendyol_loop_settings', '');
if ($trendyol_settings==''){
    $trendyol_settings=array(
      'galeri'=>'on',
      'cat'=>'on',
      'ozellik'=>'on',
      'marka'=>'on',
      'stok'=>'on',
    );
    update_option('trendyol_settings', sanitize_text_field(json_encode($trendyol_settings)));
}


require_once "trendyol-pazaryeri-transferred-product-settings.php";
require_once "trendyol-pazaryeri-transferred-product-logs.php";

if(isset($_GET['sync_products'])):
    if ($_GET['sync_products']=="all"){
        do_action('ty_update_product_stock_prices');
        echo '<div class="updated"><p>Ürün Stok ve Fiyat Güncelleme İşlemi Gerçekleştiriliyor!</p></div>';
    }
endif;

?>


<div class="wrap">
    <div class="container">
        <?php
        trendyol_pazaryeri_header();
        trendyol_pazaryeri_navigation();
        ?>
        <div class="d-flex justify-content-between">
            <div class="">
                <button class="btn btn-info" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasBottom" aria-controls="offcanvasBottom">
                    <?php echo __('Döngü Ayarlarınızı Düzenleyin','ty-pazaryeri');?>
                </button>
                <button class="btn btn-dark" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasBottomLogs" aria-controls="offcanvasBottomLogs">
                    <?php echo __('Log','ty-pazaryeri');?>
                </button>
            </div>
            <div class="">
                <a href="?page=trendyol_transferred_products&sync_products=all" class="btn btn-primary">Ürün Fiyat&Stok Senkronize Et</a>
            </div>
        </div>

        <table class="table table-bordered my-2">
            <tbody>
            <tr>
                <td>
                    <?php echo __('Aktarılan Ürün Sayısı','ty-pazaryeri') ?> : <?php echo  $uploaded_products->getUploadedProductsCount(); ?>
                </td>
                <td>
                    <?php $current = $ty_sync->setLoopTime()->getLoopTime();
                    ?>
                    <?php echo __('Fiyat ve Stok Döngünüz','ty-pazaryeri') ?> : <strong><?= $current['display'] ?></strong>
                </td>
                <td>
                    <?php echo __('En Son Döngü Zamanı','ty-pazaryeri');?> : <strong><?=
                        $time = get_option('trendyol_pazaryeri_sync_last_time','-');
                        echo $time;
                        ?></strong>
                </td>
            </tr>
            </tbody>
        </table>

        <?php include "product/trendyol-pazaryeri-admin-transferred-products-table.php";?>
    </div>
</div>