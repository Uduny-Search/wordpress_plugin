<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://https://unusualdope.com
 * @since      1.0.0
 *
 * @package    Ud_Search_Integration
 * @subpackage Ud_Search_Integration/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Ud_Search_Integration
 * @subpackage Ud_Search_Integration/admin
 * @author     Unusualdope <rozin@unusualdope.com>
 */
class Ud_Search_Integration_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	public $export_group = 'ud-search-integration-group';
	public $post_types_slug = 'ud-search-integration-post-types';
	public $config = 'ud-search-integration-config';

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
	 * @param      string    $plugin_name       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

	}

	/**
	 * Register the stylesheets for the admin area.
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
		wp_enqueue_style('select-2', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css');
		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/ud-search-integration-admin.css', array(), $this->version, 'all' );

	}

	/**
	 * Register the JavaScript for the admin area.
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
		wp_enqueue_script('select-2', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js');
		wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/ud-search-integration-admin.js', array( 'jquery' ), $this->version, false );

	}

	public function createAdminMenuTab()
	{
		$icon_url = 'data:image/svg+xml;base64,' . base64_encode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><polygon points="13,1 3,14 11,14 11,23 21,10 13,10" fill="#8B31E3"/></svg>');
		add_menu_page(
			'Uduny Integration',
			'Uduny Integration',
			'manage_options',
			$this->config,
			[$this, 'renderMainPage'],
			$icon_url
		);
		add_submenu_page(
			$this->config,
			esc_html__('Config', 'ud-search-integration'),
			esc_html__('Config', 'ud-search-integration'),
			'manage_options',
			$this->config,
			[$this, 'renderMainPage'],
			1
		);
		add_submenu_page(
			$this->config,
			esc_html__('Export Group', 'ud-search-integration'),
			esc_html__('Export Group', 'ud-search-integration'),
			'manage_options',
			$this->export_group,
			[$this, 'renderMainPage'],
			2
		);
		add_submenu_page(
			$this->config,
			esc_html__('Post Types', 'ud-search-integration'),
			esc_html__('Post Types', 'ud-search-integration'),
			'manage_options',
			$this->post_types_slug,
			[$this, 'renderMainPage'],
			3
		);
	}

	public function renderMainPage()
	{
		$export_group_url = $this->export_group;
		$config_url = $this->config;

		$posted_data = $this->getPostedData();
		if ($posted_data && !empty($posted_data['resource'])) {
			$this->{$posted_data['resource']}($posted_data['action']);
		}

		$default_tab = null;
		$current_page = $_GET['page'];
		$action = isset($_GET['tab']) ? $_GET['tab'] : null;

		include_once plugin_dir_path(dirname(__FILE__)) . 'admin/partials/ud-search-integration-admin-display.php';

		if ($current_page == $export_group_url) {
			$this->renderExportGroup($action);
		}else if($current_page == $config_url) {
			$this->renderExportConfig($action);
		}else if($current_page == $this->post_types_slug) {
			$this->renderPostTypes($action);
		}
	}

	public function renderExportGroup($action = null)
	{
		$page_url = $this->export_group;
		$gtranslate_languages = $this->getGtranslateLanguages();
		$dynamic_post_types = Udsi_Post_Type::get_all_dynamic();
		$post_types = [];
		$post_type_taxonomies = [];
		foreach ($dynamic_post_types as $pt) {
			$label = $pt->post_type_label ?: $pt->post_type;
			if (isset($pt->source_type) && $pt->source_type == 'taxonomy') {
				$label .= ' (' . __('Taxonomy', 'ud-search-integration') . ')';
			}
			$post_types[$pt->post_type] = $label;
			$post_type_taxonomies[$pt->post_type] = unserialize($pt->taxonomies) ?: [];
		}
		switch ($action) {
			case 'edit':
				//update data
				if (isset($_POST['udsi_update'])) {
					$this->getOrSaveGroup(true, $_POST['id']);
				}
				$id = isset($_GET['id']) ? $_GET['id'] : 0;
				$group = $this->getOrSaveGroup(false, $id);
				if (!$group) {
					wp_redirect(admin_url('admin.php?page=' . $page_url));
					exit;
				}
				$taxonomy_data = [];
				if (isset($post_type_taxonomies[$group->post_type])) {
					foreach ($post_type_taxonomies[$group->post_type] as $tax_slug => $tax_label) {
						$taxonomy_data[$tax_slug] = $this->getTaxonomyValues($tax_slug);
					}
				}
				$post_status = $this->getPostStatus();
				$configs = json_decode($group->configs, true);

				$languages_wpml = [];
				$wpml_active_langs = apply_filters('wpml_active_languages', NULL, 'orderby=id&order=desc');
				if ($wpml_active_langs) {
					foreach ($wpml_active_langs as $lang) {
						if(isset($lang['code']) && isset($lang['display_name'])) {
							$languages_wpml[$lang['code']] = $lang['display_name'];
						}
					}
				}

				$languages_polylang = [];
				if (function_exists('pll_languages_list')) {
					$pll_langs = pll_languages_list(array('fields' => false));
					foreach ($pll_langs as $lang) {
						$languages_polylang[$lang->slug] = $lang->name;
					}
				}

				$languages = [];
				if ($group->translation_type == 'wpml') {
					$languages = $wpml_active_langs ?: [];
				} else if ($group->translation_type == 'polylang') {
					foreach ($languages_polylang as $slug => $name) {
						$languages[$slug] = ['code' => $slug, 'display_name' => $name];
					}
				} else if ($group->translation_type == 'gtranslate') {
					foreach ($gtranslate_languages as $slug => $name) {
						$languages[$slug] = ['code' => $slug, 'display_name' => $name];
					}
				}

				include_once plugin_dir_path(dirname(__FILE__)) . 'admin/partials/group/edit.php';
				break;

			case 'new':
				if (isset($_POST['udsi_save_group'])) {
					$this->getOrSaveGroup(true);
					wp_redirect(admin_url('admin.php?page=' . $page_url));
					exit;
				} else {
					$taxonomy_data = [];
					if (isset($post_type_taxonomies)) {
						foreach ($post_type_taxonomies as $pt_slug => $tax_slugs) {
							foreach ($tax_slugs as $tax_slug => $tax_label) {
								if (!isset($taxonomy_data[$tax_slug])) {
									$taxonomy_data[$tax_slug] = $this->getTaxonomyValues($tax_slug);
								}
							}
						}
					}
					$post_status = $this->getPostStatus();
					$languages = [];
					$wpml_langs = apply_filters('wpml_active_languages', NULL, 'orderby=id&order=desc');
					if ($wpml_langs) {
						foreach ($wpml_langs as $lang) {
							if(isset($lang['code']) && isset($lang['display_name'])) {
								$languages['wpml'][$lang['code']] = $lang['display_name'];
							}
						}
					}
					if (function_exists('pll_languages_list')) {
						$pll_langs = pll_languages_list(array('fields' => false));
						foreach ($pll_langs as $lang) {
							$languages['polylang'][$lang->slug] = $lang->name;
						}
					}
					if (!empty($gtranslate_languages)) {
						$languages['gtranslate'] = $gtranslate_languages;
					}

					include_once plugin_dir_path(dirname(__FILE__)) . 'admin/partials/group/new.php';
				}

				break;

			case 'delete':
				$id = isset($_GET['id']) ? $_GET['id'] : 0;
				$object = new Udsi_Group($id);
				$object->delete();

				exit(wp_redirect(admin_url('/admin.php?page=' . $page_url)));
				break;

			default:
				$object = new Udsi_Group();
				$pagination = $this->get_pagination_data($object);
				$query = array(
					'offset' => $pagination['offset'],
					'limit'  => $pagination['limit'],
					'orderby'  => 'id DESC'
				);
				$lists = $object->getBySimpleQuery(null, $query);
				$languages_wpml_map = [];
				$wpml_for_list = apply_filters('wpml_active_languages', null, 'orderby=id&order=desc');
				if (is_array($wpml_for_list)) {
					foreach ($wpml_for_list as $lang) {
						if (isset($lang['code'], $lang['display_name'])) {
							$languages_wpml_map[ $lang['code'] ] = $lang['display_name'];
						}
					}
				}
				$languages_polylang_map = [];
				if (function_exists('pll_languages_list')) {
					$pll_for_list = pll_languages_list(array('fields' => false));
					foreach ($pll_for_list as $lang) {
						$languages_polylang_map[ $lang->slug ] = $lang->name;
					}
				}
				include_once plugin_dir_path(dirname(__FILE__)) . 'admin/partials/group/list.php';
				break;
		};

		return true;
	}

	public function renderPostTypes($action = null)
	{
		$page_url = $this->post_types_slug;
		switch ($action) {
			case 'edit':
				if (isset($_POST['udsi_save_post_type'])) {
					$this->getOrSavePostType(true, $_POST['id']);
					wp_redirect(admin_url('admin.php?page=' . $page_url));
					exit;
				}
				$id = isset($_GET['id']) ? $_GET['id'] : 0;
				$post_type_obj = new Udsi_Post_Type($id);
				if (!$post_type_obj->id) {
					wp_redirect(admin_url('admin.php?page=' . $page_url));
					exit;
				}
				$all_post_types = get_post_types(['public' => true], 'objects');
				$all_taxonomies = get_taxonomies(['public' => true], 'objects');
				$taxonomies = get_object_taxonomies($post_type_obj->post_type, 'objects');
				include_once plugin_dir_path(dirname(__FILE__)) . 'admin/partials/post-types/edit.php';
				break;

			case 'new':
				if (isset($_POST['udsi_save_post_type'])) {
					$this->getOrSavePostType(true);
					wp_redirect(admin_url('admin.php?page=' . $page_url));
					exit;
				} else {
					$all_post_types = get_post_types(['public' => true], 'objects');
					$all_taxonomies = get_taxonomies(['public' => true], 'objects');
					include_once plugin_dir_path(dirname(__FILE__)) . 'admin/partials/post-types/new.php';
				}
				break;

			case 'delete':
				$id = isset($_GET['id']) ? $_GET['id'] : 0;
				$object = new Udsi_Post_Type($id);
				$object->delete();
				exit(wp_redirect(admin_url('/admin.php?page=' . $page_url)));
				break;

			default:
				$object = new Udsi_Post_Type();
				$pagination = $this->get_pagination_data($object);
				$query = array(
					'offset' => $pagination['offset'],
					'limit'  => $pagination['limit'],
					'orderby'  => 'id DESC'
				);
				$lists = $object->getBySimpleQuery(null, $query);
				include_once plugin_dir_path(dirname(__FILE__)) . 'admin/partials/post-types/list.php';
				break;
		}
	}

	public function getOrSavePostType($save = false, $id = 0)
	{
		if ($id == 0 && isset($_POST['id'])) {
			$id = (int)$_POST['id'];
		}
		$object = new Udsi_Post_Type($id);
		if ($save) {
			global $wpdb;
			$table_name = $wpdb->prefix . 'udsi_post_types';
			if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") != $table_name) {
				require_once plugin_dir_path(dirname(__FILE__)) . 'includes/class-ud-search-integration-activator.php';
				Ud_Search_Integration_Activator::activate();
			}

			$source_type = $_POST['udsi_source_type'] ?? 'post';
			$object->source_type = $source_type;

			if ($source_type == 'post') {
				$post_type_slug = $_POST['udsi_post_type'];
				$post_type_obj = get_post_type_object($post_type_slug);
				$object->post_type = $post_type_slug;
				$object->post_type_label = $post_type_obj ? $post_type_obj->label : $post_type_slug;

				$tax_slugs = $_POST['udsi_taxonomies'] ?? [];
				$taxonomies_data = [];
				foreach ($tax_slugs as $slug) {
					$tax_obj = get_taxonomy($slug);
					$taxonomies_data[$slug] = $tax_obj ? $tax_obj->label : $slug;
				}
				$object->taxonomies = serialize($taxonomies_data);

				if ($post_type_slug != 'product') {
					$object->taxonomy_category = $_POST['udsi_taxonomy_category'] ?? '';
					$object->taxonomy_tag = $_POST['udsi_taxonomy_tag'] ?? '';
				} else {
					$object->taxonomy_category = '';
					$object->taxonomy_tag = '';
				}
			} else {
				$taxonomy_slug = $_POST['udsi_taxonomy_source'];
				$tax_obj = get_taxonomy($taxonomy_slug);
				$object->post_type = $taxonomy_slug;
				$object->post_type_label = $tax_obj ? $tax_obj->label : $taxonomy_slug;
				$object->taxonomies = serialize([]); // No sub-taxonomies for taxonomy export
			}

			$object->insert();
		}
		return $object;
	}

	public function renderExportConfig()
	{
		if (isset($_POST['save_config'])) {
			$this->getOrSaveConfig(true);
			wp_redirect(admin_url('/admin.php?page='. $this->config));
		} else {
			$data = $this->getOrSaveConfig();
			include_once plugin_dir_path(dirname(__FILE__)) . 'admin/partials/config.php';
		}
	}

	public function getOrSaveGroup($save = false, $id = 0)
	{
		$post = $_POST;
		if (isset($post['id']) && is_numeric($post['id']) && (int) $post['id'] > 0) {
			$id = (int) $post['id'];
		}

		$object = new Udsi_Group($id);

		if ($save) {
			$object->name = stripslashes($post['udsi_name']);

			$object->slug = $post['udsi_slug'];
			$object->post_type = $post['udsi_post_type'];
			$object->post_status = $post['udsi_post_status'];
			
			$configs = [];
			if (isset($post['udsi_taxonomies'])) {
				foreach ($post['udsi_taxonomies'] as $tax_slug => $terms) {
					$configs[$tax_slug] = $terms;
				}
			}
			if (isset($post['udsi_product_availability'])) {
				$configs['product_availability'] = $post['udsi_product_availability'];
			}
			$object->configs = json_encode($configs);

			$object->translation_type = $post['udsi_translation_type'] ?? 'off';
			$object->translation_lang = $post['udsi_translation_lang'] ?? '';

			$object->insert();
		}

		return $object;
	}

	private function isGTranslateActive()
	{
		if (!function_exists('is_plugin_active')) {
			include_once(ABSPATH . 'wp-admin/includes/plugin.php');
		}
		return is_plugin_active('gtranslate/gtranslate.php');
	}

	private function getGtranslateLanguageLabels()
	{
		return [
			'af' => 'Afrikaans',
			'ar' => 'Arabic',
			'az' => 'Azerbaijani',
			'be' => 'Belarusian',
			'bg' => 'Bulgarian',
			'bn' => 'Bengali',
			'bs' => 'Bosnian',
			'ca' => 'Catalan',
			'ceb' => 'Cebuano',
			'co' => 'Corsican',
			'cs' => 'Czech',
			'cy' => 'Welsh',
			'da' => 'Danish',
			'de' => 'German',
			'el' => 'Greek',
			'en' => 'English',
			'eo' => 'Esperanto',
			'es' => 'Spanish',
			'et' => 'Estonian',
			'eu' => 'Basque',
			'fa' => 'Persian',
			'fi' => 'Finnish',
			'fr' => 'French',
			'fy' => 'Frisian',
			'ga' => 'Irish',
			'gd' => 'Scots Gaelic',
			'gl' => 'Galician',
			'gu' => 'Gujarati',
			'ha' => 'Hausa',
			'haw' => 'Hawaiian',
			'he' => 'Hebrew',
			'hi' => 'Hindi',
			'hmn' => 'Hmong',
			'hr' => 'Croatian',
			'ht' => 'Haitian Creole',
			'hu' => 'Hungarian',
			'hy' => 'Armenian',
			'id' => 'Indonesian',
			'ig' => 'Igbo',
			'is' => 'Icelandic',
			'it' => 'Italian',
			'ja' => 'Japanese',
			'jw' => 'Javanese',
			'ka' => 'Georgian',
			'kk' => 'Kazakh',
			'km' => 'Khmer',
			'kn' => 'Kannada',
			'ko' => 'Korean',
			'ku' => 'Kurdish',
			'ky' => 'Kyrgyz',
			'la' => 'Latin',
			'lb' => 'Luxembourgish',
			'lo' => 'Lao',
			'lt' => 'Lithuanian',
			'lv' => 'Latvian',
			'mg' => 'Malagasy',
			'mi' => 'Maori',
			'mk' => 'Macedonian',
			'ml' => 'Malayalam',
			'mn' => 'Mongolian',
			'mr' => 'Marathi',
			'ms' => 'Malay',
			'mt' => 'Maltese',
			'my' => 'Myanmar (Burmese)',
			'ne' => 'Nepali',
			'nl' => 'Dutch',
			'no' => 'Norwegian',
			'ny' => 'Nyanja',
			'pa' => 'Punjabi',
			'pl' => 'Polish',
			'ps' => 'Pashto',
			'pt' => 'Portuguese',
			'ro' => 'Romanian',
			'ru' => 'Russian',
			'sd' => 'Sindhi',
			'si' => 'Sinhala',
			'sk' => 'Slovak',
			'sl' => 'Slovenian',
			'sm' => 'Samoan',
			'sn' => 'Shona',
			'so' => 'Somali',
			'sq' => 'Albanian',
			'sr' => 'Serbian',
			'st' => 'Sesotho',
			'su' => 'Sundanese',
			'sv' => 'Swedish',
			'sw' => 'Swahili',
			'ta' => 'Tamil',
			'te' => 'Telugu',
			'tg' => 'Tajik',
			'th' => 'Thai',
			'tl' => 'Filipino',
			'tr' => 'Turkish',
			'uk' => 'Ukrainian',
			'ur' => 'Urdu',
			'uz' => 'Uzbek',
			'vi' => 'Vietnamese',
			'xh' => 'Xhosa',
			'yi' => 'Yiddish',
			'yo' => 'Yoruba',
			'zh-CN' => 'Chinese (Simplified)',
			'zh-TW' => 'Chinese (Traditional)',
			'zu' => 'Zulu',
		];
	}

	private function getGtranslateLanguages()
	{
		if (!$this->isGTranslateActive()) {
			return [];
		}

		$config = get_option('GTranslate', []);
		$available_langs = [];

		if (is_array($config)) {
			if (!empty($config['fincl_langs']) && is_array($config['fincl_langs'])) {
				$available_langs = $config['fincl_langs'];
			}
		}

		$labels = $this->getGtranslateLanguageLabels();
		$languages = [];
		foreach ($available_langs as $lang_slug) {
			if (!is_string($lang_slug) || $lang_slug === '') {
				continue;
			}
			$languages[$lang_slug] = $labels[$lang_slug] ?? strtoupper($lang_slug);
		}

		return $languages;
	}

	public function ajax_fetch_taxonomies()
	{
		$post_type = $_GET['post_type'] ?? '';
		if ($post_type) {
			$taxonomies = get_object_taxonomies($post_type, 'objects');
			$data = [];
			foreach ($taxonomies as $tax) {
				$data[] = [
					'slug' => $tax->name,
					'name' => $tax->label
				];
			}
			wp_send_json_success($data);
		}
		wp_send_json_error();
	}

	public function getOrSaveConfig($save = false)
	{
		$post = $_POST;
		$object = new Udsi_Config();
		if ($save) {
			foreach ($post as $name => $value) {
				if ($name == 'save_config') continue;
				$object->save_or_update($name, $value);
			}
			if(!isset($post['is_production'])){
				$object->save_or_update('is_production', 0);
			}
		} else {
			$object = $object->get_options();
		}

		return $object;
	}

	public function get_pagination_data($object)
	{
		$current_page = isset($_GET['p']) && $_GET['p'] > 0 ? $_GET['p'] : 1;
		$total = $object->count();
		$show_perpage = 20;
		$pages = 1;
		$offset = 0;
		if ($total > $show_perpage) {
			$offset = $current_page > 1 ? (($current_page * $show_perpage) - $show_perpage) : 0;
		}

		if ($total > $show_perpage) {
			$pages = $total / $show_perpage;
			$pages = floor($pages);
			if ($total % $show_perpage > 0) {
				$pages++;
			}
		}

		return [
			'limit' => $show_perpage,
			'offset' => $offset,
			'total' => $total,
			'pages' => $pages,
			'current_page' => $current_page
		];
	}

	public static function renderSetting(): void
	{
	}

	public static function getPostStatus()
	{
		$post_status = [];
        $post_status['all'] = __('All', 'ud-search-integration');
        $post_status['publish'] = __('Published', 'ud-search-integration');
        $post_status['draft'] = __('Draft', 'ud-search-integration');
        $post_status['pending'] = __('Pending', 'ud-search-integration');
        return $post_status;
	}

	public function getTaxonomyValues($taxonomy)
	{
		$taxonomy_options = [];
		$taxonomy_values = get_terms(array(
            'taxonomy'   => $taxonomy,
            'hide_empty' => false,
        ));
        foreach ($taxonomy_values as $value) {
			if(!is_object($value)) continue;
            $taxonomy_options[$value->term_id] = $value->name;
        }
        return $taxonomy_options;
	}

	public function getPostedData()
	{
		$post = $_POST;
		$action = null;
		$resource = null;

		if (isset($post['udsi_resource'])) {
			$resource = $post['udsi_resource'];
		}

		if (isset($post['udsi_action'])) {
			$action = $post['udsi_action'];
		}

		if ($resource && $action) {
			return array('action' => $action, 'resource' => $resource);
		}

		return false;
	}

}
