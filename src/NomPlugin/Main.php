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
    // Log pour debug
    error_log('NomPlugin : plugin activé');
    if ( get_option( 'plugin_active' ) === false ) {
        add_option(
            'plugin_active', 
            true,            
            'option pour dtéterminer l\'activation du plugin',              
            false            
        );
    }
}

    public static function deactivate() {
        error_log('NomPlugin : plugin désactivé');
        update_option('plugin_active', false);
    }
    public static function uninstall() {
        // Code à exécuter lors de la désinstallation du plugin
        error_log('NomPlugin : plugin désinstallé');
    }

    public function init() {
        //error_log('NomPlugin : méthode init appelée ici vont démarrer les fonctionnalités du plugin');
        $pageContainer = new PageContainer();
        $pageContainer->initializePages();
        
    }
}
