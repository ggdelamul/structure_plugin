<?php

namespace NomPlugin\Admin;

class PageContainer
{

    /**
     * Initialise toutes les pages ajoutées
     */
    public function initializePages()
    {
        //lancement des pages du plugin
        $mainPage = new MainPage();
        $mainPage->initialise();

        $pageViewer = new ViewerPage();
        $pageViewer->initialise();
    }
}