<?php
namespace NomPlugin\Admin;

use NomPlugin\Core\AbstractPage;

class ChatPage extends AbstractPage {
    public function  initialise() :void {
        add_action('admin_menu', [$this, 'register_admin_page']);
    }

   public function register_admin_page():void {
        add_submenu_page(MAINSLUG, 'Page Chat', 'Page Chat', 'manage_options', 'chat', [$this, 'render_html']);
   }

   public function render_html(): void
   {
    $this->include_header();
    $file = NOMPLUGIN_DIR.'src/NomPlugin/Front/chat.php';
     if (file_exists($file)) {
        include $file;
    }
   }
    
}