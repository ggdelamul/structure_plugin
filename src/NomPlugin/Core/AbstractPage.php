<?php
namespace NomPlugin\Core;

abstract class AbstractPage {

    public function boot() {
        //déroulé ici tout le cheminement de frabrication de la page iniatilise() et plus tard l'enregistrement auprès du conteneur add();
        $this->initialise();
    }

    abstract function initialise():void;

    abstract function is_submenu_page():bool;
    
    /* tester avec is_submenu_page add_menu_page ou add_submenu_page*/
    abstract function register_admin_page():void;

    abstract function render_html():void;

    protected function include_header():void {
        $header = NOMPLUGIN_DIR . 'src/NomPlugin/Front/header.php';
        if (file_exists($header)) {
            include $header;
        }
    }
}
