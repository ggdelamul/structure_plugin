<?php
namespace NomPlugin\Core\Bdd;
defined('ABSPATH') || die;


class Schema {
    private static  $instance = null ;
    const bdd_version = '1.0.0';
    public static function get_instance(): Schema {
        if(self::$instance == null) {
            self::$instance =  new self;
            return self::$instance;
        }
        return self::$instance;
    }

    private function __construct()
    {
        error_log("je crée ma bdd");
    }



    private function  create_table() : void  {
        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate(); 

        $table_discussion = $wpdb->prefix.'nomplugin_discussion';
        $table_demande    = $wpdb->prefix . 'nomplugin_demande';
        $table_reponse    = $wpdb->prefix . 'nomplugin_reponse';


          /**
         * IMPORTANT :
         * - Pas de FOREIGN KEY (bonne pratique WP)
         * - Relations gérées côté PHP
         * - Index sur les colonnes de jointure
         */
        $sql = "

        CREATE TABLE $table_discussion (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            titre VARCHAR(255) NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) $charset_collate;

        CREATE TABLE $table_demande (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            discussion_id BIGINT UNSIGNED NOT NULL,
            contenu LONGTEXT NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY discussion_id (discussion_id)
        ) $charset_collate;

        CREATE TABLE $table_reponse (
            demande_id BIGINT UNSIGNED NOT NULL,
            contenu LONGTEXT NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (demande_id),
            KEY demande_id (demande_id)
        ) $charset_collate;
        ";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        dbDelta($sql);

        update_option('nomplugin_db_version', self::bdd_version);
    }
}