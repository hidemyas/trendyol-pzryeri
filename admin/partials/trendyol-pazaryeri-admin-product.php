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
$trendyol_settings = get_option('trendyol_settings', '');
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


$galeri =   isset($_POST['trendyol_settings_urun_galeri']) ? $_POST['trendyol_settings_urun_galeri'] : false ;
$ozellikler =   isset($_POST['trendyol_settings_urun_prototype']) ? $_POST['trendyol_settings_urun_prototype']  : false ;
$kategori   =   isset($_POST['trendyol_settings_urun_cat']) ?  $_POST['trendyol_settings_urun_cat'] : false;
$marka   =   isset($_POST['trendyol_settings_urun_marka']) ? $_POST['trendyol_settings_urun_marka'] : false;
$stok   =   isset($_POST['trendyol_settings_urun_stock']) ? $_POST['trendyol_settings_urun_stock'] : false;

if($galeri OR $ozellikler OR $kategori OR $marka OR $stok){
    $trendyol_settings=array(
        'galeri'=>$galeri,
        'cat'=>$kategori,
        'ozellik'=>$ozellikler,
        'marka'=>$marka,
        'stok'=>$stok,
    );
        update_option('trendyol_settings', sanitize_text_field(json_encode($trendyol_settings)));
    trendyol_save_message();

}

require_once "trendyol-pazaryeri-product-settings.php";

$trendyol = json_decode(get_option('trendyol', ''), true);

if (isset($_GET['trendyol_products'])){
    if ($_GET['trendyol_products']=="all"){
//        echo "<pre>";
//        print_r($trendyol);
//        echo "</pre>";
        $total_page=$trendyol['totalPages'];
        $started_page=0;
    }
}
?>

<!-- This file should primarily consist of HTML with a little bit of PHP. -->

<pre>
<!--    --><?php //= print_r($trendyol); ?>
</pre>

<div class="wrap">
    <div class="container">
        <?php
        trendyol_pazaryeri_header();
        trendyol_pazaryeri_navigation();
        if (isset($trendyol['totalElements'])):
        ?>
        <div class="d-flex justify-content-between">
            <div class="">
                <button class="btn btn-outline-info" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasBottom" aria-controls="offcanvasBottom">
                    <?php echo __('Ürün Aktarım Ayarlarınızı Düzenleyin','ty-pazaryeri');?>
                </button>
                <button class="btn btn-light"> Toplu Ürün Aktar </button>
            </div>
            <div class="">
                <a href="?page=trendyol-products&trendyol_products=all" class="btn btn-warning">  <?php echo __('Mağazadaki Bütün Ürünleri Getir','ty-pazaryeri');?> </a>
            </div>
        </div>

        <table class="table table-bordered my-2">
            <tbody>
            <tr>
                <td>
                    <?php echo __('En Son Ürün Güncelleme Tarihiniz','ty-pazaryeri') ?> : <?php echo date('d/m/y H:i',$trendyol['time']); ?>
                </td>
                <td>
                    <?php echo __('Toplam Ürün Sayınız','ty-pazaryeri') ?> : <?php echo $trendyol['totalElements']; ?>
                </td>
                <td>
                    <?php echo __('Ürün Çekme Limitiniz','ty-pazaryeri') ?> : 9999
                </td>
                <td>
                    <?php echo __('Çekilen Ürün Sayısı','ty-pazaryeri');?> : <strong><?= count($trendyol['content']) ?></strong>
                </td>
            </tr>
            </tbody>
        </table>
        <?php else: ?>
            <svg xmlns="http://www.w3.org/2000/svg" class="d-none">
                <symbol id="check-circle-fill" viewBox="0 0 16 16">
                    <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                </symbol>
                <symbol id="info-fill" viewBox="0 0 16 16">
                    <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"/>
                </symbol>
                <symbol id="exclamation-triangle-fill" viewBox="0 0 16 16">
                    <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
                </symbol>
            </svg>
            <div class="alert alert-danger d-flex align-items-center" role="alert">
                <svg class="bi flex-shrink-0 me-2 text-danger" height="24" width="24" role="img" aria-label="Danger:"><use xlink:href="#exclamation-triangle-fill"/></svg>
                <div>
                   <?php echo __('Trendyol API ayarlarınızı yapılandırıp tekrar kontrol ediniz !','ty-pazaryeri');?>
                </div>
            </div>
        <?php endif; ?>
        <?php include "product/trendyol-pazaryeri-product-table.php";?>
    </div>
</div>