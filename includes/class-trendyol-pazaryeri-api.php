<?php
/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @package    Trendyol_Pazaryeri
 * @subpackage Trendyol_Pazaryeri/includes
 * @author     HidemYas <info@hidemyas.org>
 */
class Trendyol_Pazaryeri_API {

	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
    private $user_id;
    private $api_username;
    private $api_key;
    private $baseURL;
    private $connectInfo=[];

    public function __construct($trendyol_user_id="",$trendyol_api_username="",$trendyol_api_key="")
    {
        $user_id = get_option('trendyol_user_id', $trendyol_user_id);
        $this->user_id = $user_id;
        $this->setBaseURL($user_id);
        $this->api_username = get_option('trendyol_api_username', $trendyol_api_username);
        $this->api_key = get_option('trendyol_api_key', $trendyol_api_key);
    }

    /**
     * @param array $filters : Trendyol için bazı filtreler
     */
    public function connect(array $filters=array()){
        $url = $this->getBaseURL();

        $args = array(
            'headers' => array(
                'Authorization' => 'Basic ' . base64_encode($this->getApiUsername() . ':' . $this->getApiKey()),
            ),
            'body' => $filters,
        );

        $response = wp_remote_get($url, $args);
        $response['time']   =   time();

        if (is_wp_error($response)) {
            return false;
        }

        $ty_data = json_decode(wp_remote_retrieve_body($response), true);

        $this->setConnectInfo($ty_data);
        return $ty_data;
    }

    /**
     * @param mixed $user_id : Trendyol Hesap Sahibi İD(SELLER)
     */
    public function setBaseURL($user_id)
    {
        $uri = "https://apigw.trendyol.com/integration/product/sellers/{$user_id}/products";
        $this->baseURL =$uri ;
    }

    /**
     * @return string
     */
    public function getBaseURL()
    {
        return $this->baseURL;
    }

    /**
     * @return mixed
     */
    private function getApiUsername()
    {
        return $this->api_username;
    }
    /**
     * @return mixed
     */
    private function getApiKey()
    {
        return $this->api_key;
    }

    public function setConnectInfo(array $ty_data){
        $conn = [
            'page'=>$ty_data['page'],
            'size'=>$ty_data['size'],
            'totalElements'=>$ty_data['totalElements'],
            'totalPages'=>$ty_data['totalPages']
        ];
        $this->connectInfo = $conn;
    }

    public function getConnectInfo(string $query=''){
        if (empty($query)){
            return $this->connectInfo;
        }else{
            return  $this->connectInfo[$query]??null;
        }
    }

    public function getTotalProducts(){
        $page = $this->getConnectInfo('page');
        $total_page = $this->getConnectInfo('totalPages');
        $size = $this->getConnectInfo('size');
        $ty_total_products=$this->getConnectInfo();
        $contents=[];
        for ($i = $page;$i<=5;$i++){
            $filter = array(
                'size'=>$size,
                'page'=>$i
            );
            $ty_data = $this->connect($filter);

            $contents = array_merge($ty_data['content'],$contents);
        }
        $ty_total_products['content']=$contents;
        return $ty_total_products;
    }
}
