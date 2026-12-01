<?php
/** Real WordPress content-plugin activation and independent-theme checks. */
wp_set_current_user(1);
$checks = array();
$check = function($name,$pass,$detail='') use (&$checks) { $checks[]=array('name'=>$name,'pass'=>(bool)$pass,'detail'=>$detail); };
require_once ABSPATH.'wp-admin/includes/plugin.php';
require_once ABSPATH.'wp-admin/includes/theme.php';
require_once ABSPATH.'wp-admin/includes/file.php';
require_once ABSPATH.'wp-admin/includes/class-wp-upgrader.php';
$check('C01 theme and content plugin bootstrap together',is_plugin_active('gnn-content/gnn-content.php')&&gnn_content_ready());
$role_caps=array('gnn_client'=>'gnn_manage_brand','gnn_designer'=>'gnn_manage_design','gnn_support'=>'gnn_view_diagnostics');
foreach($role_caps as $key=>$cap){
 $role=get_role($key);
 $check('C12 activation creates '.$key,$role instanceof WP_Role && $role->has_cap($cap) && !$role->has_cap('unfiltered_html'));
}
$check('C13 roles are not recreated on each request',false===has_action('init','gnn_content_create_roles') && false===has_action('admin_init','gnn_content_create_roles'));
$imports=apply_filters('ocdi/import_files',array());
$check('C14 imported demo files are owned by the plugin',isset($imports[0]['local_import_file']) && $imports[0]['local_import_file']===GNN_CONTENT_PATH.'demo/gnn-demo-content.xml' && is_readable($imports[0]['local_import_file'])&&is_readable(GNN_CONTENT_PATH.'demo/customizer.json'));
$check('C15 font uploads keep the administrator boundary',isset(apply_filters('upload_mimes',array())['woff2']));
wp_set_current_user(0);
$check('C16 visitors do not get the font MIME exception',!isset(apply_filters('upload_mimes',array())['woff2']));
wp_set_current_user(1);
// A fresh HTTP request is essential: themes and plugins load in their real order.
$probe = <<<'PHP'
<?php
$notices=array();
set_error_handler(function($level,$message)use(&$notices){if(error_reporting() & $level){$notices[]=$message;}return false;});
require __DIR__.'/wp-load.php';
wp_set_current_user(1);
$types=array();$tax=array();$meta=array();
foreach(array('gnn_project','gnn_product','gnn_album','gnn_slide','gnn_layout') as $name){
 $o=get_post_type_object($name);
 $types[$name]=$o ? (array)$o : null;
 if($o){$types[$name]['cap']=(array)$o->cap;$types[$name]['supports']=get_all_post_type_supports($name);}
 $meta[$name]=get_registered_meta_keys('post',$name);
}
foreach(array('gnn_project_category','gnn_product_category','gnn_slide_group') as $name){
 $o=get_taxonomy($name);$tax[$name]=$o ? (array)$o : null;
 if($o){$tax[$name]['cap']=(array)$o->cap;}
}
$blocks=array();foreach(array('portfolio','catalog','gallery','products','slider') as $module){$block=WP_Block_Type_Registry::get_instance()->get_registered('gnn/'.$module);$blocks[$module]=$block?$block->attributes:null;}
$widgets=class_exists('\Elementor\Plugin')?array_keys(\Elementor\Plugin::$instance->widgets_manager->get_widget_types()):array();
$roles=array();foreach(array('gnn_client','gnn_designer','gnn_support')as $role){$roles[$role]=(bool)get_role($role);}
$id=wp_insert_post(array('post_type'=>'gnn_layout','post_status'=>'publish','post_title'=>'QA shared','post_content'=>'Content probe'));
$shared=do_shortcode('[gnn_block id="'.$id.'"]');wp_delete_post($id,true);
$slide=wp_insert_post(array('post_type'=>'gnn_slide','post_status'=>'publish','post_title'=>'Slide probe'));
$slider=gnn_render_module('slider',array());wp_delete_post($slide,true);
$render=array();foreach(array('portfolio','catalog','gallery','products','slider')as $module){$render[$module]=is_string(gnn_render_module($module,array()));}
if(function_exists('gnn_content_sanitize_settings')){$prior_options=get_option('gnn_options');update_option('gnn_options',array('unrelated'=>'preserved','custom_js_head'=>'keep'));$saved=gnn_content_sanitize_settings(array('ga4_id'=>'G-ABCD1234'));$merge=isset($saved['unrelated'])&&'preserved'===$saved['unrelated']&&'keep'===$saved['custom_js_head'];update_option('gnn_options',$prior_options);}else{$merge=null;}
echo 'CONTENT_PROBE:'.wp_json_encode(compact('types','tax','meta','blocks','widgets','roles','shared','slider','render','merge','notices'));
PHP;
file_put_contents(ABSPATH.'gnn-content-qa.php',$probe);
$fetch=function() {
 $response=wp_remote_get(site_url('/gnn-content-qa.php'),array('timeout'=>90));
 if(is_wp_error($response)){return array('error'=>$response->get_error_message());}
 $body=wp_remote_retrieve_body($response);$marker=strpos($body,'CONTENT_PROBE:');
 return false===$marker?array('error'=>substr($body,0,2000)):json_decode(substr($body,$marker+14),true);
};
$original=get_stylesheet();
try{
 $themed=$fetch();
 $check('C02 GNN fresh request has no PHP notices',isset($themed['notices'])&&!$themed['notices'],wp_json_encode($themed['error']??$themed['notices']??null));
 $check('C17 GNN shared shortcode renders published content',false!==strpos($themed['shared']??'','Content probe'));
 $check('C18 GNN slider renders with the theme template',false!==strpos($themed['slider']??'','Slide probe'));
 if(!wp_get_theme('twentytwentyfive')->exists()){
  $upgrader=new Theme_Upgrader(new Automatic_Upgrader_Skin());
  $installed=$upgrader->install('https://downloads.wordpress.org/theme/twentytwentyfive.latest-stable.zip');
  $check('C03 WordPress.org theme installed',!is_wp_error($installed)&&$installed,wp_json_encode($installed));
 }
 switch_theme('twentytwentyfive');
 $independent=$fetch();
 $check('C04 independent theme fresh request has no PHP notices',isset($independent['notices'])&&!$independent['notices'],wp_json_encode($independent['error']??$independent['notices']??null));
 $expected_keys=array(
  'types'=>array('gnn_project','gnn_product','gnn_album','gnn_slide','gnn_layout'),
  'tax'=>array('gnn_project_category','gnn_product_category','gnn_slide_group'),
  'meta'=>array('gnn_project','gnn_product','gnn_album','gnn_slide','gnn_layout'),
  'blocks'=>array('portfolio','catalog','gallery','products','slider'),
 );
 foreach($expected_keys as $group=>$names){
  foreach($names as $name){
   $args=$themed[$group][$name]??null;
   $check('C05 '.$group.' '.$name.' is registered in both themes',isset($independent[$group][$name])&&null!==$args&&$args===$independent[$group][$name],wp_json_encode(array('expected'=>$args,'actual'=>$independent[$group][$name]??null)));
  }
 }
 foreach(array('portfolio','catalog','gallery','products','slider','block')as $widget){$check('C06 independent widget '.$widget,in_array('gnn-'.$widget,$independent['widgets']??array(),true));}
 foreach(array('gnn_client','gnn_designer','gnn_support')as $role){$check('C07 independent role '.$role,!empty($independent['roles'][$role]));}
 $check('C08 shared shortcode renders published content',false!==strpos($independent['shared']??'','Content probe'));
 $check('C11 slider renders independent template',false!==strpos($independent['slider']??'','Slide probe'));
 $check('C09 all renderers return strings',5===count(array_filter($independent['render']??array())));
 $check('C10 settings preserve unrelated fields',!empty($independent['merge']));
}finally{switch_theme($original);unlink(ABSPATH.'gnn-content-qa.php');}
echo 'GNN_QA_RESULT:'.wp_json_encode($checks);
