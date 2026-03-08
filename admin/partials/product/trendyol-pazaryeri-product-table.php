<?php
$uploaded_products = new Trendyol_Pazaryeri_WC_Products();
?>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<!--<pre>-->
    <?php
    $trendyol= json_decode(get_option('trendyol', ''), true);
    $trendyol=$trendyol['content']??[];
//    echo count($trendyol);
//    print_r($trendyol);
    ?>
<!--</pre>-->

<h2 class="mb-3"><?php echo __('Ürün Listesi','ty-pazaryeri');?></h2>
<table id="urunTablosu" class="table table-striped">
    <thead>
    <tr>
        <th><?php echo __('Resim','ty-pazaryeri');?></th>
        <th><?php echo __('Barkod','ty-pazaryeri');?></th>
        <th><?php echo __('Marka','ty-pazaryeri');?></th>
        <th><?php echo __('Kategori','ty-pazaryeri');?></th>
        <th><?php echo __('Ürün İsmi','ty-pazaryeri');?></th>
        <th><?php echo __('Fiyat','ty-pazaryeri');?></th>
        <th><?php echo __('Stok','ty-pazaryeri');?></th>
        <th><?php echo __('İşlem','ty-pazaryeri');?></th>
    </tr>
    </thead>
    <tbody>
    <?php
    // Önce ürünleri productMainId'ye göre gruplayalım
    $groupedProducts = [];
    foreach ($trendyol as $urun) {
        // productMainId yoksa, barkod veya id kullan
        $mainId = isset($urun['productMainId']) ? $urun['productMainId'] :
            (isset($urun['barcode']) ? $urun['barcode'] :
                (isset($urun['id']) ? $urun['id'] : uniqid('product_')));

        if (!isset($groupedProducts[$mainId])) {
            $groupedProducts[$mainId] = [
                'productMainId' => $mainId,
                'images' => $urun["images"],
                'barcode' => $urun["barcode"],
                'brand' => $urun["brand"],
                'categoryName' => $urun["categoryName"],
                'productUrl' => $urun["productUrl"],
                'title' => $urun["title"],
                'salePrice' => $urun["salePrice"],
                'listPrice' => isset($urun["listPrice"]) ? $urun["listPrice"] : $urun["salePrice"],
                'quantity' => 0, // Toplam stok miktarını hesaplayacağız
                'description' => isset($urun["description"]) ? $urun["description"] : '',
                'variations' => [],
                'colors' => [], // Mevcut renkleri saklayacağız
                'sizes' => [],   // Mevcut bedenleri saklayacağız
                'colorImages' => [] // Renk-resim eşleştirmesi için
            ];
        }

        // Varyasyon bilgilerini ekle
        $variation = [
            'id' => $urun['id'],
            'barcode' => $urun['barcode'],
            'salePrice' => $urun['salePrice'],
            'listPrice' => isset($urun["listPrice"]) ? $urun["listPrice"] : $urun["salePrice"],
            'quantity' => $urun['quantity'],
            'description' => isset($urun["description"]) ? $urun["description"] : '',
            'attributes' => [],
            'images' => isset($urun["images"]) ? $urun["images"] : []
        ];

        // Özellikleri varyasyona ekle ve renk/beden listelerini güncelle
        foreach ($urun['attributes'] as $attribute) {
            $attrName = $attribute['attributeName'];
            $attrValue = $attribute['attributeValue'];
            $variation['attributes'][$attrName] = $attrValue;

            // Renkleri listeye ekle
            if ($attrName == 'Renk') {
                if (!in_array($attrValue, $groupedProducts[$mainId]['colors'])) {
                    $groupedProducts[$mainId]['colors'][] = $attrValue;
                }

                // Renk için resim eşleştirme
                if (!isset($groupedProducts[$mainId]['colorImages'][$attrValue])) {
                    $groupedProducts[$mainId]['colorImages'][$attrValue] = $urun["images"];
                }
            }

            // Bedenleri listeye ekle
            if ($attrName == 'Beden' && !in_array($attrValue, $groupedProducts[$mainId]['sizes'])) {
                $groupedProducts[$mainId]['sizes'][] = $attrValue;
            }
        }

        $groupedProducts[$mainId]['variations'][] = $variation;
        $groupedProducts[$mainId]['quantity'] += $urun['quantity']; // Toplam stok miktarını güncelle
    }

//    echo "<pre>";
//    print_r($groupedProducts);
//    echo "</pre>";
    // Gruplanmış ürünleri tabloya yazdırma
    foreach ($groupedProducts as $mainId => $urun) {
        echo "<tr>";
        echo "<td><img src='{$urun["images"][0]["url"]}' width='50'></td>";
        echo "<td>{$urun["barcode"]}</td>";
        echo "<td>{$urun["brand"]}</td>";
        echo "<td>{$urun["categoryName"]}</td>";
        echo "<td><a href='{$urun["productUrl"]}' target='_blank'>{$urun["title"]}</a></td>";
        echo "<td>{$urun["salePrice"]} TL</td>";
        echo "<td>" . ($urun["quantity"] > 0 ? $urun["quantity"] : __(" - ",'ty-pazaryeri')) . "</td>";

        // Varyasyon bilgilerini göster
        $variationInfo = "";
        if (!empty($urun['colors'])) {
            $variationInfo .= "<strong>Renkler:</strong> " . implode(", ", $urun['colors']) . "<br>";
        }
        if (!empty($urun['sizes'])) {
            $variationInfo .= "<strong>Bedenler:</strong> " . implode(", ", $urun['sizes']);
        }

        // Varyasyon detaylarını göstermek için bir buton ekle
        $variationDetails = json_encode($urun['variations']);

        if (!$uploaded_products->checkProductByName($urun["title"])):
            echo '<td>
                    <div class="variation-info">' . $variationInfo . '</div>
                    <button type="button" class="btn btn-info btn-sm mb-2" onclick="showVariationDetails(\'' . esc_js($variationDetails) . '\')">Varyasyon Detayları</button>
                    <form method="post" action="">
                        ' . wp_nonce_field('trendyol_import_product', 'trendyol_import_nonce', true, false) . '
                        <input type="hidden" name="import_product" value="' . esc_attr(json_encode($urun)) . '">
                        <input type="submit" name="import_product_" class="btn btn-primary btn-sm" value="' . __("Ürün Aktar", "ty-pazaryeri") . '">
                    </form>
                </td>';
        else:
            $product = $uploaded_products->getProduct($urun["title"]);
            $product_link = get_permalink($product['id']);
            echo '<td>
                    <div class="variation-info">' . $variationInfo . '</div>
                    <button type="button" class="btn btn-info btn-sm mb-2" onclick="showVariationDetails(\'' . esc_js($variationDetails) . '\')">Varyasyon Detayları</button>
                    <form action="">  
                        <a href="'.$product_link.'" class="btn btn-dark" target="_blank">Ürüne Git</a>
                        <span class="badge bg-light">Tekrar Aktarmak için ürünü kalıcı olarak silin</span>
                    </form>
                </td>';
        endif;
        echo "</tr>";
    }
    ?>

    <!-- Varyasyon detaylarını göstermek için modal -->
    <div class="modal fade" id="variationModal" tabindex="-1" role="dialog" aria-labelledby="variationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="variationModalLabel">Varyasyon Detayları</h5>
                </div>
                <div class="modal-body">
                    <div class="table-responsive" id="variationDetailsBody">


                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Kapat</button>

                </div>
            </div>
        </div>
    </div>

    <script>
        function showVariationDetails(variations) {
            var variations = JSON.parse(variations);
            var html = '<table class="table table-striped"> <thead> <tr> <th>Renk</th> <th>Beden</th> <th>Barkod</th> <th>Fiyat</th> <th>Stok</th> </tr> </thead> <tbody >';

            variations.forEach(function(variation) {
                var renk = variation.attributes && variation.attributes.Renk ? variation.attributes.Renk : '-';
                var beden = variation.attributes && variation.attributes.Beden ? variation.attributes.Beden : '-';
                var barkod = variation.barcode || '-';
                var fiyat = variation.salePrice ? variation.salePrice + ' TL' : '-';
                var stok = variation.quantity || 0;

                html += '<tr>';
                html += '<td>' + renk + '</td>';
                html += '<td>' + beden + '</td>';
                html += '<td>' + barkod + '</td>';
                html += '<td>' + fiyat + '</td>';
                html += '<td>' + stok + '</td>';
                html += '</tr>';
            });
            html+='</tbody></table>';

            console.log(html);
            document.getElementById('variationDetailsBody').innerHTML = html;
            $('#variationModal').modal('show');
        }
    </script>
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
