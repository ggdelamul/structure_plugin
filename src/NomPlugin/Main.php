<?php
namespace NomPlugin;

use NomPlugin\Admin\PageContainer;

/**
 * Classe principale du plugin NomPlugin.
 */
class Main
{
    /**
     * Constructeur du plugin.
     * Utilisé uniquement pour vérifier que l’autoload et l’instanciation fonctionnent.
     */
    public function __construct()
    {
        //error_log('NomPlugin : constructeur exécuté (autoload OK)');
    }
    public static function activate() {
        // Code à exécuter lors de l'activation du plugin
        //error_log('NomPlugin : plugin activé');
    }
    public static function deactivate() {
        // Code à exécuter lors de la désactivation du plugin
        //error_log('NomPlugin : plugin désactivé');
    }
    public static function uninstall() {
        // Code à exécuter lors de la désinstallation du plugin
        //error_log('NomPlugin : plugin désinstallé');
    }

    public function init() {
        //error_log('NomPlugin : méthode init appelée ici vont démarrer les fonctionnalités du plugin');
        $pageContainer = new PageContainer();
        $pageContainer->initializePages();
        
    }
}
