<?php
/**
 * Plugin Name: WP Safe Update Lab
 * Description: Учебный чек-лист безопасного обновления WordPress.
 * Version: 1.0.0
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 */
if (!defined('ABSPATH')) { exit; }
final class WP_Safe_Update_Lab {
 const OPTION='wpsul_progress';
 private function items(){return [
 'backup_files'=>'Создана копия файлов сайта',
 'backup_db'=>'Создана копия базы данных той же версии',
 'restore'=>'Проверена возможность восстановления',
 'staging'=>'Подготовлена staging-среда',
 'compat'=>'Проверены версии WordPress, PHP, темы и плагинов',
 'release'=>'Изучены release notes',
 'staging_test'=>'Обновление проверено на staging',
 'monitor'=>'Подготовлен мониторинг',
 'home'=>'Проверена главная страница',
 'login'=>'Проверен вход в админ-панель',
 'content'=>'Проверены публикации и изображения',
 'forms'=>'Проверены формы',
 'rollback'=>'Подготовлен план отката'];}
 public function __construct(){add_action('admin_menu',[$this,'menu']);add_action('admin_post_wpsul_save',[$this,'save']);add_action('admin_post_wpsul_reset',[$this,'reset']);}
 public function menu(){add_management_page('Safe Update Lab','Safe Update Lab','manage_options','wp-safe-update-lab',[$this,'render']);}
 public function save(){if(!current_user_can('manage_options'))wp_die('Недостаточно прав');check_admin_referer('wpsul_save');$p=isset($_POST['wpsul'])?(array)wp_unslash($_POST['wpsul']):[];$clean=[];foreach($this->items() as $k=>$v)$clean[$k]=!empty($p[$k])?1:0;update_option(self::OPTION,$clean,false);wp_safe_redirect(add_query_arg(['page'=>'wp-safe-update-lab','saved'=>'1'],admin_url('tools.php')));exit;}
 public function reset(){if(!current_user_can('manage_options'))wp_die('Недостаточно прав');check_admin_referer('wpsul_reset');delete_option(self::OPTION);wp_safe_redirect(add_query_arg(['page'=>'wp-safe-update-lab','reset'=>'1'],admin_url('tools.php')));exit;}
 public function render(){if(!current_user_can('manage_options'))return;$items=$this->items();$saved=get_option(self::OPTION,[]);$done=0;foreach($items as $k=>$v)if(!empty($saved[$k]))$done++;$pct=(int)round(100*$done/count($items));
 echo '<div class="wrap"><h1>WP Safe Update Lab</h1><p>Административный чек-лист. Плагин документирует действия, но не запускает обновление автоматически.</p>';
 if(isset($_GET['saved']))echo '<div class="notice notice-success"><p>Прогресс сохранён.</p></div>';
 echo '<h2>Прогресс: '.esc_html($done).' / '.esc_html(count($items)).' ('.esc_html($pct).'%)</h2><div style="height:12px;background:#ddd;max-width:800px"><div style="height:12px;width:'.esc_attr($pct).'%;background:#2271b1"></div></div>';
 echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'"><input type="hidden" name="action" value="wpsul_save">';wp_nonce_field('wpsul_save');
 foreach($items as $k=>$label){$checked=!empty($saved[$k])?' checked':'';echo '<p><label><input type="checkbox" name="wpsul['.esc_attr($k).']" value="1"'.$checked.'> '.esc_html($label).'</label></p>';}
 submit_button('Сохранить чек-лист');echo '</form><form method="post" action="'.esc_url(admin_url('admin-post.php')).'"><input type="hidden" name="action" value="wpsul_reset">';wp_nonce_field('wpsul_reset');submit_button('Сбросить отметки','secondary');echo '</form>';
 echo '<div class="notice notice-warning"><p><strong>Важно:</strong> чек-лист не создаёт резервную копию и не обновляет WordPress. Используйте инструменты хостинга, staging и штатную панель обновлений. При откате восстанавливайте согласованные файлы и БД.</p></div></div>';
 }
}
new WP_Safe_Update_Lab();
