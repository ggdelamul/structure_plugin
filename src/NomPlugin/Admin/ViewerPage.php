<?php
namespace NomPlugin\Admin;

class ViewerPage {
    public function initialise() 
    {
        //ici le add_action pour lancer la page 
        add_action('admin_menu', [$this, 'register_admin_page']);

    }
    //ici enregistrement de la page aurpès de WP
    public function register_admin_page(){
        add_submenu_page(MAINSLUG, 'Page Viewer', 'Page Viewer', 'manage_options', 'viewer', [$this, 'render_html']);
    }
    

  public function render_html() {
    $header = NOMPLUGIN_DIR . 'src/NomPlugin/Front/header.php';
    $file   = NOMPLUGIN_DIR . 'src/NomPlugin/Front/viewer.php';

    if (file_exists($header)) {
        include $header;
    }

    if (file_exists($file)) {
        include $file;
    }
}
}