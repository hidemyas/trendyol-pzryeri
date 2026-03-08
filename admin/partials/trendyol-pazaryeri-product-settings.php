<?php  $trendyol_settings = json_decode(get_option('trendyol_settings', ''),true);
//echo "<pre>";
//print_r($trendyol_settings);
//echo "</pre>";
$galeri =   $trendyol_settings['galeri']=="on" ? "checked" : "" ;
$ozellikler =    $trendyol_settings['ozellik']=="on" ? "checked" : "" ;
$kategori   =    $trendyol_settings['cat']=="on" ? "checked" : "" ;
$marka   =    $trendyol_settings['marka']=="on" ? "checked" : "" ;
$stok   =    $trendyol_settings['stok']=="on" ? "checked" : "" ;

?>
<div class="offcanvas offcanvas-bottom" tabindex="-1" id="offcanvasBottom" aria-labelledby="offcanvasBottomLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasBottomLabel"><?php echo __('Ürün Aktarım Ayarlarınızı Düzenleyin','ty-pazaryeri');?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body small">
        <form action="" method="post" class="d-flex justify-content-between">
            <div class="form-check d-flex align-items-center">
                <input type="checkbox" class="form-check-input" name="trendyol_settings_urun_galeri" id="trendyol_settings_urun_galeri" <?php echo $galeri;?>
                <label class="form-check-label" for="trendyol_settings_urun_galeri"><?php echo __('Ürün Görsel ve Galerisini Aktar','ty-pazaryeri')?></label>
            </div>
            <div class="form-check d-flex align-items-center">
                <input type="checkbox" class="form-check-input" name="trendyol_settings_urun_prototype" id="trendyol_settings_urun_prototype"  <?php echo $ozellikler;?>>
                <label class="form-check-label" for="trendyol_settings_urun_prototype"><?php echo __('Ürün Özelliklerini Aktar','ty-pazaryeri');?></label>
            </div>
            <div class="form-check d-flex align-items-center">
                <input type="checkbox" class="form-check-input" name="trendyol_settings_urun_cat" id="trendyol_settings_urun_cat"  <?php echo $kategori;?>>
                <label class="form-check-label" for="trendyol_settings_urun_cat"><?php echo __('Ürün Kategorisini Aktar','ty-pazaryeri');?></label>
            </div>
            <div class="form-check d-flex align-items-center">
                <input type="checkbox" class="form-check-input" name="trendyol_settings_urun_marka" id="trendyol_settings_urun_marka"  <?php echo $marka;?>>
                <label class="form-check-label" for="trendyol_settings_urun_marka"><?php echo __('Ürün Markasını Aktar','ty-pazaryeri');?></label>
            </div>
            <div class="form-check d-flex align-items-center">
                <input type="checkbox" class="form-check-input" name="trendyol_settings_urun_stock" id="trendyol_settings_urun_stock"  <?php echo $stok;?>>
                <label class="form-check-label" for="trendyol_settings_urun_stock"><?php echo __('Stok Bilgisini Aktar','ty-pazaryeri'); ?></label>
            </div>
            <button type="submit" class="btn btn-primary"><?php echo __('Ayarlarımı Kayıt Et','ty-pazaryeri');?></button>
        </form>
        <strong><?php echo __('Stok Bilgisini Aktar','ty-pazaryeri') ?> : </strong> <?php echo __('Bu seçenek stok özelliğindeki stok miktarınızıda çeker','ty-pazaryeri');?>

    </div>
</div>