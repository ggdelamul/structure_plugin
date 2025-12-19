<?php
namespace NomPlugin\Admin;
use NomPlugin\Core\AbstractPage;

class MainPage  extends AbstractPage {
    protected function initialise() :void 
    {
        //ici le add_action pour lancer la page 
        add_action('admin_menu', [$this, 'register_admin_page']);

    }
    //ici enregistrement de la page aurpès de WP
    public function register_admin_page() :void
    {
        add_menu_page(MAINSLUG, 'Page principale', 'manage_options', MAINSLUG, [$this, 'render_html']);
    }
    

    public function render_html() :void
   {

        $this->include_header();
        //$header = NOMPLUGIN_DIR . 'src/NomPlugin/Front/header.php';
        $file   = NOMPLUGIN_DIR . 'src/NomPlugin/Front/main.php';

        /*if (file_exists($header)) {
            include $header;
        }*/

        if (file_exists($file)) {
            include $file;
        }
    }
}