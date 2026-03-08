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


?>

    <!-- This file should primarily consist of HTML with a little bit of PHP. -->
    <div class="wrap">
        <div class="container">
            <?php
            if (isset($_POST['trendyol_user_id'])) {

                update_option('trendyol_user_id', sanitize_text_field($_POST['trendyol_user_id']));
                update_option('trendyol_api_username', sanitize_text_field($_POST['trendyol_api_username']));
                update_option('trendyol_api_key', sanitize_text_field($_POST['trendyol_api_key']));
//    update_option('trendyol_api_count', sanitize_text_field($_POST['trendyol_api_count']));
                $user_id = get_option('trendyol_user_id', '');
                $api_username = get_option('trendyol_api_username', '');
                $api_key = get_option('trendyol_api_key', '');
                trendyol_save_message();
                $trendyol = get_products( $user_id, $api_username, $api_key,array('size'=>50,'page'=>0));
                $trendyol['time']=time();
                update_option('trendyol', sanitize_text_field(json_encode($trendyol)));
            }
            trendyol_pazaryeri_header();
            trendyol_pazaryeri_navigation();
            $user_id = get_option('trendyol_user_id', '');
            $api_username = get_option('trendyol_api_username', '');
            $api_key = get_option('trendyol_api_key', '');
            $trendyol_data = json_decode(get_option('trendyol', ''), true);
            $active_class = "is-invalid";
            if (isset($trendyol_data['page'])) {
                $active_class = "is-valid";
            }
            ?>
            <div class="row">
                <div class="col-md-6">
                    <form class="card p-0" method="post" action="">
                        <header class="card-header">
                            <p><?php echo __('Aşağıdaki Bilgileri Trendyol Satıcı Hesabınızdan ', 'ty-pazaryeri'); ?>
                                <strong><?php echo __('Hesap Bilgileri > Entegrasyon Bilgileri', 'ty-pazaryeri'); ?></strong>
                                <?php echo __('Kısmından Girmelisiniz', 'ty-pazaryeri'); ?>
                            </p>
                        </header>
                        <fieldset class="card-body">
                            <legend><?php echo __('API Konfigrasyon', 'ty-pazaryeri'); ?></legend>

                            <div>
                                <label for="trendyol_user_id"
                                       class="form-label mt-4"><?php echo __('SupplierId', 'ty-pazaryeri'); ?></label>
                                <input type="trendyol_user_id" class="form-control <?php echo $active_class;?>" name="trendyol_user_id"
                                       value="<?php echo esc_attr($user_id); ?>"
                                       placeholder="<?php echo __('Satıcı ID (Cari ID) değerini giriniz', 'ty-pazaryeri'); ?>">
                                <small id="trendyol_user_id"
                                       class="form-text text-muted"><?php echo __('Satıcı ID Değerini Giriniz', 'ty-pazaryeri'); ?></small>
                            </div>


                            <div>
                                <label for="trendyol_api_username"
                                       class="form-label mt-4"><?php echo __('API Username', 'ty-pazaryeri'); ?></label>
                                <input type="trendyol_api_username" class="form-control <?php echo $active_class;?>" name="trendyol_api_username"
                                       value="<?php echo esc_attr($api_username); ?>"
                                       placeholder="<?php echo __('API Key değerini giriniz', 'ty-pazaryeri'); ?>">
                                <small id="trendyol_api_username"
                                       class="form-text text-muted"><?php echo __('API Key Değerini Giriniz', 'ty-pazaryeri'); ?></small>
                            </div>


                            <div>
                                <label for="trendyol_api_key"
                                       class="form-label mt-4"><?php echo __('API Secret', 'ty-pazaryeri'); ?></label>
                                <input type="trendyol_api_key" class="form-control <?php echo $active_class;?>" name="trendyol_api_key"
                                       value="<?php echo esc_attr($api_key); ?>"
                                       placeholder="<?php echo __('API Secret değerini giriniz', 'ty-pazaryeri'); ?>">
                                <small id="trendyol_api_key"
                                       class="form-text text-muted"><?php echo __('API Secret Değerini Giriniz', 'ty-pazaryeri'); ?></small>
                            </div>


                        </fieldset>
                        <div class="card-footer">
                            <button type="submit"
                                    class="btn btn-primary my-2 btn-sm"><?php echo $active_class == 'is-valid'  ?  __('Ürünleri Güncelle', 'ty-pazaryeri'): __('Trendyola Bağlan', 'ty-pazaryeri'); ?></button>

                        </div>
                    </form>
                </div>
                <?php if ($active_class=="is-valid"): ?>
                    <div class="col-md-6">
                        <div class="alert alert-primary" role="alert">
                            <h4 class="alert-heading"><?php echo __('API Ayarların Yapıldı', 'ty-pazaryeri'); ?></h4>
                            <p>
                                <?php echo __("API bilgilerini doğru olarak tespit ettik ve Trenyol'dan ürünlerini çekmek için her şey hazır! Şimdi tek yapan gereken ürünler sayfasında ürünlerini içeriye aktarmak", 'ty-pazaryeri'); ?>
                            </p>
                            <hr>
                            <p class="mb-0"><?php echo __('Trendyol mağazanda şu kadar ürün tespit ettik : '); ?>
                                <strong><?php echo $trendyol_data['totalElements']; ?></strong></p>
                        </div>
                        <div class="alert alert-info d-flex align-items-center" role="alert">
                            <svg class="bi flex-shrink-0 me-2" height="24" width="24" role="img" aria-label="Info:"><use xlink:href="#info-fill"/></svg>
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
                            <div>
                                <?php echo __('Trendyola Bağlan butonuna bastıktan sonra o anki ürünlerinizi çeker ondan sonraki zamanda Trendyola ürün yüklemiş iseniz tekrar soldaki formdan Trendyola bağlanıp eklentide var olan ürünlerinizi güncellemeniz gerekmektedir','ty-pazaryeri');?>
                            </div>
                        </div>

                    </div>
                <?php else: ?>
                    <div class="col-md-6">
                        <div class="alert alert-dismissible alert-warning">
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            <h4 class="alert-heading"><?php echo __('Trendyol API Bağlanılamadı','ty-pazaryeri') ?></h4>
                            <p class="mb-0"><?php echo __('Eklentiyi ilk defa kurduysanız yada API ayarlarını düzgün yapamadığınızdan dolayı bu hatayla karşılaştınız. İşlemlere devam edebilmek için ayarlarınızı kontrol edin !','ty-pazaryeri')?></p>
                        </div>
                        <h3><?php echo __('API Yardım Rehberi', 'ty-pazaryeri'); ?></h3>
                        <p><?php echo __('Aşağıda bulunan 4 adımlık rehberden yardım alarak API Bağlantınızı kolayca test edebilirsiniz', 'ty-pazaryeri'); ?></p>
                        <ul class="list-group">
                            <li class="list-group-item d-flex justify-content-between align-items-center">

                                <small>
                                    <a href="https://partner.trendyol.com/account/info" target="_blank">
                                        <?php echo __('Bu Bağlantıya Tıklayarak ilgili Hesap Bilgileri Sayfasına Ulaşınız', 'ty-pazaryeri'); ?>
                                    </a>
                                    <?php echo __('Çıkan sekmede "Entegrasyon Bilgileri" bulunan alana tıklayınız', 'ty-pazaryeri'); ?>

                                </small>
                                <span class="badge bg-primary rounded-pill">1</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <small><?php echo __('Çıkan sekmedede aşağıda bulunan formdan', 'ty-pazaryeri'); ?>
                                    <strong><?php echo __('Satıcı ID (Cari ID) , API Key , API Secret', 'ty-pazaryeri'); ?></strong>
                                    <?php echo __('yan tarafta bulunan butondan bilgilerinizi kopyalayın.', 'ty-pazaryeri'); ?>
                                </small>
                                <span class="badge bg-primary rounded-pill">2</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <small>
                                    <?php echo __('Kopyaladığınız bilgileri uygun değerler eşleşecek şekilde eklenti formundaki alana yapıştırınız', 'ty-pazaryeri'); ?>

                                </small>
                                <span class="badge bg-primary rounded-pill">3</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <small>
                                    <?php echo __('Her şey tamam ! Trendyola Bağlan butonuna tıklayarak API bağlantınızı test edin .', 'ty-pazaryeri'); ?>
                                </small>
                                <span class="badge bg-primary rounded-pill">4</span>
                            </li>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

<?php


function get_products( $user_id, $api_username, $api_key,$filters = array())
{
    $api = new Trendyol_Pazaryeri_API($user_id,$api_username,$api_key);
//    $url = "https://apigw.trendyol.com/integration/product/sellers/{$user_id}/products";
//
//    $args = array(
//        'headers' => array(
//            'Authorization' => 'Basic ' . base64_encode($api_username . ':' . $api_key),
//        ),
//        'body' => $filters,
//    );
//
//    $response = wp_remote_get($url, $args);
//    $response['time']   =   time();
//
//    if (is_wp_error($response)) {
//        return false;
//    }
    $data = $api->connect($filters);
//    echo "<pre>";
    $ty_data = $api->getTotalProducts();
//    print_r($ty_data);
//    echo "<pre>";

    return $ty_data;
}

?>