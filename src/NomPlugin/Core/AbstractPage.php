<?php
namespace NomPlugin\Core;

abstract class AbstractPage {

    protected $pagecontainer;

    public function __construct($container) {
        $this->pagecontainer = $container;
        $this->pagecontainer->add_pages($this);
    }

    public function bootpages() {
        $this->initialise();
    }

    abstract protected function initialise():void;
    
    /* tester avec is_submenu_page add_menu_page ou add_submenu_page*/
    abstract protected function register_admin_page():void;

    abstract protected function render_html():void;

    protected function include_header():void {
        $header = NOMPLUGIN_DIR . 'src/NomPlugin/Front/header.php';
        if (file_exists($header)) {
            include $header;
        }
    }


    public function to_string() {
        error_log("i'm here");
    }
}
