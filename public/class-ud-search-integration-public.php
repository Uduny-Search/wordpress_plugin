<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       https://https://unusualdope.com
 * @since      1.0.0
 *
 * @package    Ud_Search_Integration
 * @subpackage Ud_Search_Integration/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    Ud_Search_Integration
 * @subpackage Ud_Search_Integration/public
 * @author     Unusualdope <rozin@unusualdope.com>
 */
class Ud_Search_Integration_Public {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

	}

	/**
	 * Register the stylesheets for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Ud_Search_Integration_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Ud_Search_Integration_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/ud-search-integration-public.css', array(), $this->version, 'all' );

	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Ud_Search_Integration_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Ud_Search_Integration_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
		wp_enqueue_script('wc-cart-fragments');
		wp_enqueue_script('woocommerce');
		wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/ud-search-integration-public.js', array( 'jquery' ), filemtime(plugin_dir_path( __FILE__ ) . 'js/ud-search-integration-public.js'), false );
		wp_localize_script( $this->plugin_name, 'udsi_options', array(
            'ajax_url' => admin_url('admin-ajax.php'),
			'cart_hash_key' => apply_filters('woocommerce_cart_hash_key', 'wc_cart_hash_' . md5(get_current_blog_id() . '_' . get_site_url(get_current_blog_id(), '/') . get_template())),
			'fragment_name' => apply_filters('woocommerce_cart_fragment_name', 'wc_fragments_' . md5(get_current_blog_id() . '_' . get_site_url(get_current_blog_id(), '/') . get_template())),
        ) );
		$endpoint = Udsi_Config::get_option('endpoint_url');
		$is_production = Udsi_Config::get_option('is_production');
		if(!empty($endpoint) && $is_production || !empty($endpoint) && !$is_production && isset($_GET['udsi-enhance-search']) && $_GET['udsi-enhance-search'] == 'testing') {
            wp_enqueue_script('udsi_script', $endpoint, array(), null, true);
		}
	}

	public function storeSession()
	{
		$search_session = $_POST['session_id'];
		Udsi_Session::updateOrCreateSession($search_session);
		wp_send_json_success(array('status' => 'success'));
		exit;
	}

	public function startSession()
	{
		if (session_status() === PHP_SESSION_NONE) {
			session_start();
		}
	}

	public function addToCartWC($cart_item_key, $product_id, $quantity, $variation_id, $variation, $cart_item_data)
	{
		$user_session = Udsi_Session::checkSessionExistByWPSession();
		if($user_session) {
			$product = wc_get_product( $product_id );
		
			if ( $variation_id ) {
				$product = wc_get_product( $variation_id );
			}
			$price = $product->get_price();
			if ( $product->is_on_sale() ) {
				$price = $product->get_sale_price();
			}

			$data = array(
				'event' => 'add_to_cart',
				'product_id' => $product_id,
				'product_name' => $product->get_name(),
				'quantity' => $quantity,
				'price' => $price,
				'user_session' => $user_session->search_session
			);

			self::callAPI($data);
		}
	}

	public function orderProcessedWC($order_id)
	{
		$user_session = Udsi_Session::checkSessionExistByWPSession();
		if($user_session) {
			$order = wc_get_order( $order_id );
			$items = $order->get_items();
			$carts = array();
			$total_quantity = 0;
			foreach ( $items as $item_id => $item ) {
				$product = $item->get_product();
				$price = $product->get_price();
				if ( $product->is_on_sale() ) {
					$price = $product->get_sale_price();
				}
				$quantity = $item->get_quantity();
				$total_quantity += $quantity;
				$carts[] = array(
					'product_id' => $product->id,
					'product_name' => $product->get_name(),
					'quantity' => $quantity,
					'price' => $price,
				);
			}

			$data = array(
				'event' => 'purchase',
				'order_id' => $order_id,
				'total_amount' => $order->get_total(),
				'total_quantity' => $total_quantity,
				'data' => $carts,
				'user_session' => $user_session->search_session
			);

			self::callAPI($data);	
		} 
	}

	private static function callAPI($data)
	{
		$is_production = Udsi_Config::get_option('is_production');
		if($is_production) {
			$endpoint = Udsi_Config::get_option('endpoint_url');
			$url = parse_url($endpoint);
			$current_scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
			$current_host = $_SERVER['HTTP_HOST'];
			$current_origin = $current_scheme . '://' . $current_host;
			$api_url = $url['scheme']."://".$url['host']."/api/store-event-cms";
			try {
				$curl = curl_init();

				if ($curl === false) {
					throw new Exception('cURL initialization failed.');
				}

				curl_setopt($curl, CURLOPT_URL, $api_url);
				curl_setopt($curl, CURLOPT_POST, true);
				curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
				curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
				curl_setopt($curl, CURLOPT_HTTPHEADER, array(
					'Content-Type: application/json',
					'Origin: ' . $current_origin
					// 'Content-Length: ' . strlen(http_build_query($data))
				));

				$response = curl_exec($curl);

				if ($response === false) {
					throw new Exception('cURL request failed: ' . curl_error($curl));
				}

				if (empty($response)) {
					return false;
				}

				$result = json_decode($response, true);

				if ($data === null) {
					throw new Exception('Error decoding JSON: ' . json_last_error_msg());
				}

			} catch (Exception $e) {
				$error[] = $e->getMessage();
			} finally {
				if (isset($curl)) {
					curl_close($curl);
				}

				if(empty($error)){
					return true;
				}

				return false;
			}
		}
	}

}
