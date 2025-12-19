<?php
namespace NomPlugin\Admin;
use NomPlugin\Core\AbstractPage;
class ViewerPage extends AbstractPage {
    public function initialise() :void
    {
        //ici le add_action pour lancer la page 
        add_action('admin_menu', [$this, 'register_admin_page']);

    }
    //ici enregistrement de la page aurpès de WP
    public function register_admin_page() :void
    {
        add_submenu_page(MAINSLUG, 'Page Viewer', 'Page Viewer', 'manage_options', 'viewer', [$this, 'render_html']);
    }
    

  public function render_html() :void {
    $this->include_header();
    $file   = NOMPLUGIN_DIR . 'src/NomPlugin/Front/viewer.php';
    if (file_exists($file)) {
        include $file;
    }
}
}