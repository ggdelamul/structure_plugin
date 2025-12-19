<?php

namespace NomPlugin\Admin;
class PageContainer
{
    private $page_listes =[];
    private $pages_containers = [];

    public function add_pages($page_container)
    {
        $this->pages_containers[] = $page_container;
    }
    /**
     * Initialise toutes les pages ajoutées
     */
    public function initializePages()
    {
        $this-> page_listes = [
            MainPage::class,
            ViewerPage::class,
            ChatPage::class
        ];
        foreach ($this->page_listes as $index => $class) {

        if(method_exists($class, 'bootpages'))
        {
            //error_log('les classes'.$class.'ont une methode boot');
            $current_class = new $class($this);
            //$current_class->to_string();
            $current_class->bootpages();
        }
    }
    }
}