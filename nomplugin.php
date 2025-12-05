<?php
/**
 * Plugin Name: NomPlugin
 * Plugin URI:  https://example.org/nomplugin
 * Description: Exemple de plugin WordPress utilisant PSR-4 et Composer autoload.
 * Version:     0.1.0
 * Author:      Votre Nom
 * Author URI:  https://example.org
 * Text Domain: nomplugin
 * Domain Path: /languages
 */

// Ne pas permettre un accès direct.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Chemin vers le répertoire du plugin.
define( 'NOMPLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'NOMPLUGIN_FILE', __FILE__ );

//definir le slug de la page principale du plugin 
define('MAINSLUG', 'main');

// Chargement de l'autoloader généré par Composer, s'il existe.
if ( file_exists( __DIR__ . '/vendor/autoload.php' ) ) {
    require_once __DIR__ . '/vendor/autoload.php';
} else {
    // En développement local, on pourrait avertir dans les logs.
    error_log( 'NomPlugin: vendor/autoload.php introuvable. Lancez composer install.' );
    return;
}

// Instancie la classe principale.
// On utilise le namespace complet.
$plugin = new \NomPlugin\Main();
register_activation_hook( __FILE__, [\NomPlugin\Main::class, 'activate'] );
register_deactivation_hook( __FILE__, [\NomPlugin\Main::class, 'deactivate'] );
register_uninstall_hook( __FILE__, [\NomPlugin\Main::class, 'uninstall'] );
// Initialisation du plugin.
add_action( 'plugins_loaded', [ $plugin, 'init' ] );


error_log(NOMPLUGIN_DIR);
error_log(NOMPLUGIN_FILE);


