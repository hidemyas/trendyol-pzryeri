<?php


if (isset($_POST['ty_interval'])) {
    update_option('ty_update_interval', sanitize_text_field($_POST['ty_interval']));

    // eski cron’u temizle
    wp_clear_scheduled_hook('ty_update_product_prices');

    // yeni cron’u başlat
    wp_schedule_event(time(), $_POST['ty_interval'], 'ty_update_product_prices');

    echo '<div class="updated"><p>Döngü ayarlarınız kaydedildi!</p></div>';
}

$current = get_option('ty_update_interval', 'six_hours');
?>
<div class="offcanvas offcanvas-bottom" tabindex="-1" id="offcanvasBottom" aria-labelledby="offcanvasBottomLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasBottomLabel"><?php echo __('Ürün Aktarım Ayarlarınızı Düzenleyin','ty-pazaryeri');?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body ">
        <div class="wrap">
            <form method="post">
                <table class="form-table">
                    <tr>
                        <th scope="row">Güncelleme Aralığı</th>
                        <td>
                            <select name="ty_interval">
                                <option value="every_15_minutes" <?php selected($current, 'every_15_minutes'); ?>>15 Dakika</option>
                                <option value="every_30_minutes" <?php selected($current, 'every_30_minutes'); ?>>30 Dakika</option>
                                <option value="every_45_minutes" <?php selected($current, 'every_45_minutes'); ?>>45 Dakika</option>
                                <option value="six_hours" <?php selected($current, 'six_hours'); ?>>6 Saat</option>
                                <option value="twelve_hours" <?php selected($current, 'twelve_hours'); ?>>12 Saat</option>
                                <option value="daily" <?php selected($current, 'daily'); ?>>24 Saat</option>
                                <option value="two_days" <?php selected($current, 'two_days'); ?>>2 Gün</option>
                                <option value="three_days" <?php selected($current, 'three_days'); ?>>3 Gün</option>
                                <option value="four_days" <?php selected($current, 'four_days'); ?>>4 Gün</option>
                                <option value="five_days" <?php selected($current, 'five_days'); ?>>5 Gün</option>
                                <option value="weekly" <?php selected($current, 'weekly'); ?>>7 Gün</option>
                            </select>
                        </td>
                    </tr>
                </table>
                <button type="submit" class="btn btn-primary"><?php echo __('Ayarlarımı Kayıt Et','ty-pazaryeri');?></button>
            </form>
            <p class="text-lead">Bu ayar aktardığıız ürünlerin ne sıklıkla <strong>stok ve fiyat</strong> bilgisinin güncelleneceğini belirler</p>
        </div>
    </div>
</div>