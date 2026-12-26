<?php
namespace Zamhb;
use Zamhb\Admin\Dashboard\DashboardPage;
use Zamhb\Admin\Dashboard\DashboardRest;
use Zamhb\Admin\Calendar\CalendarPage;
use Zamhb\Admin\Calendar\CalendarRest;
use Zamhb\Admin\Settings\SettingsPage;
use Zamhb\Admin\Settings\SettingsRest;
if(!defined('ABSPATH'))exit;
final class Plugin{
    private static ?Plugin $instance=null;
    public static function instance():Plugin{
        if(null===self::$instance)self::$instance=new self();
        return self::$instance;}
    private function __construct(){
        $this->boot();
        add_action('rest_api_init',[$this,'boot_rest']);
        add_action('admin_menu',[$this,'boot_admin_menu']);
        add_filter('plugin_action_links_'.ZAMHB_PLUGIN_BASE,[$this,'action_links']);
        add_action('pre_get_posts',[$this,'archive_query']);
        add_filter('admin_body_class',[$this,'admin_body_class']);
        add_action('init',[$this,'add_image_sizes']);
        add_action('init',[$this,'enable_elementor']);}
    public function boot():void{
        require_once ZAMHB_PATH.'admin/includes/admin-init.php';
        if(file_exists(ZAMHB_PATH.'class.session-manager.php'))require_once ZAMHB_PATH.'class.session-manager.php';
        if ( file_exists( ZAMHB_PATH . 'public/includes/scripts/Zamhb_Public_Scripts.php' ) ) {
            require_once ZAMHB_PATH . 'public/includes/scripts/Zamhb_Public_Scripts.php';
            if ( class_exists( '\Zamhb\Public\Scripts\Zamhb_Public_Scripts' ) ) {
                \Zamhb\Public\Scripts\Zamhb_Public_Scripts::register();
            }
        } else {
            // Fallback to the legacy procedural loader only if the refactored
            // class is missing (e.g. during a partial upgrade).
            require_once ZAMHB_PATH . 'public/includes/plugin-scripts.php';
        }
        require_once ZAMHB_PATH.'public/includes/classes/FrontendView.php';
        require_once ZAMHB_PATH.'public/includes/dynamic-css.php';
        if(file_exists(ZAMHB_PATH.'admin/includes/woocommerce-filters.php'))require_once ZAMHB_PATH.'admin/includes/woocommerce-filters.php';}
    public function boot_rest():void{(new DashboardRest())->register_routes();(new CalendarRest())->register_routes();(new SettingsRest())->register_routes();}
    public function boot_admin_menu():void{(new DashboardPage())->register();(new CalendarPage())->register();(new SettingsPage())->register();}
    public function action_links(array $links):array{
        $url=esc_url(admin_url('edit.php?post_type=zamhb_accomodation&page=zamhb-settings'));
        return array_merge(['settings'=>'<a href="'.$url.'">Settings</a>'],$links);}
    public function archive_query(\WP_Query $q):void{
        if(is_admin()||!$q->is_main_query()||!$q->is_post_type_archive('zamhb_accomodation'))return;
        $s=get_option('zamhb_settings',[]);
        $q->set('posts_per_page',(int)($s['accomodation_posts_per_page']??6));
        $q->set('orderby',$s['accomodation_posts_order_by']??'date');
        $q->set('order',$s['accomodation_posts_order']??'DESC');}
    public function admin_body_class(string $classes):string{
        $screen=get_current_screen();
        $slugs=['edit-zamhb_booking','zamhb_booking','edit-zamhb_accomodation','zamhb_accomodation',
            'edit-zamhb_payment','zamhb_payment','edit-zamhb_service','zamhb_service',
            'edit-zamhb_session','zamhb_session','edit-zamhb_coupon','zamhb_coupon'];
        if($screen&&in_array($screen->id,$slugs,true))$classes.=' zamhb-plugin-page';
        return $classes;}
    public function add_image_sizes():void{add_image_size('zamhb_thumbnail',533,533,true);}
    public function enable_elementor():void{add_post_type_support('zamhb_accomodation','elementor');}
}