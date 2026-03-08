<?php

?>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<h2 class="mb-3"><?php echo __('Aktarılan Ürün Listesi','ty-pazaryeri');?></h2>
<table id="urunTablosu" class="table table-striped">
    <thead>
    <tr>
        <th><?php echo __('Resim','ty-pazaryeri');?></th>
        <th><?php echo __('Barkod','ty-pazaryeri');?></th>
        <th><?php echo __('Son Stok&Fiyat Güncelleme','ty-pazaryeri');?></th>
        <th><?php echo __('Kategori','ty-pazaryeri');?></th>
        <th><?php echo __('Ürün İsmi','ty-pazaryeri');?></th>
        <th><?php echo __('Fiyat','ty-pazaryeri');?></th>
        <th><?php echo __('Aktarma Zamanı','ty-pazaryeri');?></th>
        <th><?php echo __('İşlem','ty-pazaryeri');?></th>
    </tr>
    </thead>
    <tbody>
    <?php
    $products = $uploaded_products->getUploadedProducts();

    foreach ($products as $urun) {
        $product_id = $urun['id'];
        $product    = wc_get_product($product_id);

        if (!$product) {
            continue; // ürün bulunamazsa atla
        }

        $resim      = $product->get_image('thumbnail'); // ürün resmi
        $barkod     = get_post_meta($product_id, '_sku', true); // sku barkod olarak kullanılıyor
        $kategori   = wc_get_product_category_list($product_id);
        $isim       = $product->get_name();
        $fiyat      = $product->get_price_html();
        $stok       = $product->get_stock_quantity();
        $son_guncelleme = $urun['update_time']??'- (Stok 0 Olabilir)';
        echo "<tr>
                <td>{$resim}</td>
                <td>{$barkod}</td>
                <td>{$son_guncelleme}</td>
                <td>{$kategori}</td>
                <td>{$isim}</td>
                <td>{$fiyat}</td>
                <td>{$urun['time']}</td>
                <td><a href='".get_edit_post_link($product_id)."' class='btn btn-sm btn-primary'>".__('Düzenle','ty-pazaryeri')."</a></td>
             </tr>";
    }
    ?>
    </tbody>
</table>

<!-- Gerekli JS Kütüphaneleri -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function() {
        $('#urunTablosu').DataTable();
    });
</script>
