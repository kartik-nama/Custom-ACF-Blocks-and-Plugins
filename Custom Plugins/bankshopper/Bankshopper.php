<?php

defined('ABSPATH') OR exit;

/*
  Plugin Name: Bankshopper
  Description: Bankshopper extensions plugin.
  Version: 1.0.0
  Author: Preliot, P.M. Rol
  Author URI: http://www.preliot.nl
 */

class Bankshopper {

    /**
     * @var const   DEBUG               Debug mode for plugin (not script debugging)
     */
    const DEBUG = true;

    /**
     * @var Bankshopper              The single instance of the class
     */
    private static $_instance = null;

    /**
     * Init $_instance with singleton object
     * 
     * @author      Piet Rol    <info@preliot.nl>
     * @copyright   Preliot, Piet Rol
     * @todo        ok
     * 
     * @version     1.0.0     2018-02-15
     * 
     * @return      Bankshopper        Instance of Bankshopper
     */
    public static function init() {
        if (is_null(self::$_instance)) {
            self::$_instance = new self;
        }
        return self::$_instance;
    }

    /**
     * Constructor
     * 
     * @author      Piet Rol    <info@preliot.nl>
     * @copyright   Preliot, Piet Rol
     * @todo        ok
     * 
     * @version     1.0.0     2018-02-15
     * 
     */
    protected function __construct() {
        do_action('bs/construct');

        $this->define_constants();
        $this->requires();
        $this->init_hooks();
        $this->load_tests();

        do_action('bs/loaded');
    }

    /**
     * Define all constants
     * 
     * @author      Piet Rol    <info@preliot.nl>
     * @copyright   Preliot, Piet Rol
     * @todo        ok
     * 
     * @version     1.0.0     2018-02-15
     */
    private function define_constants() {
        $dir = dirname(__FILE__);
        $dir = str_replace('\\', '/', $dir);

        $plugin_dir_url = plugin_dir_url(__FILE__);
        $plugin_dir_url = rtrim($plugin_dir_url, '/');

        //url / dir
        self::define('BS_BASENAME', plugin_basename(__FILE__));           //Plugin base name
        self::define('BS_URL', $plugin_dir_url);                          //Full URL to plugin
        self::define('BS_DIR', $dir);                                     //Full dir to plugin

        $threshold = self::DEBUG ? 'debug' : 'warning';
        self::define('BS_LOG_THRESHOLD_LEVEL_ID', $threshold);            //Log threshold, see loglevel entity for values
     
        self::define('BS_JS_URI', BS_URL . "/library/js");                      //JS uri
        self::define('BS_JS_DIR', BS_DIR . "/library/js");                      //JS dir
        self::define('BS_CSS_URI', BS_URL . "/library/css");                    //CSS URI (gulp outputs min and !min)
    }

    /**
     * Define constant if not already set
     * 
     * @author      Woocommerce | Piet Rol    <info@preliot.nl>
     * @copyright   Preliot, Piet Rol
     * @todo        ok
     * 
     * @version     1.0.0     2018-02-15
     * 
     * @param       string          $name               Name of constant
     * @param       mixed           $value              Value of constant
     * @param       bool            $force_uppercase    Optional. Force uppercase name. Default true.
     * 
     * @return      void
     */
    public static function define($name, $value, $force_uppercase = true) {
        $final_name = $force_uppercase ? strtoupper($name) : $name;

        if (!defined($final_name)) {
            define($final_name, $value);
        }
    }

    /**
     * Require files
     * 
     * @author      Piet Rol    <info@preliot.nl>
     * @copyright   Preliot, Piet Rol
     * @todo        ok
     * 
     * @version     1.0.0     Created at 2018-02-15
     * 
     * @return      void
     */
    private function requires() {
        //entities
        require_once(BS_DIR . '/core/entities/Identifier.php');
        require_once(BS_DIR . '/core/entities/LogLevel.php');

        require_once(BS_DIR . '/core/entities/PostType.php');
        require_once(BS_DIR . '/core/entities/TermType.php');
        require_once(BS_DIR . '/core/entities/TermId.php');
        require_once(BS_DIR . '/core/entities/Table.php');

        //models
        require_once(BS_DIR . '/core/model/Table.php');

        //controller
        require_once(BS_DIR . '/core/controller/Table.php');

        //libraries / helpers 
        require_once(BS_DIR . '/core/libraries/Log.php');
        require_once(BS_DIR . '/core/libraries/admin/TableOrderOverride.php');
        //
        //libraries / helpers self hooking
        //
        //setup
        //
        //controllers

		// Added by Mark Jansen (mark@yourmark.nl)
		require_once( BS_DIR . '/classes/admin/class-options.php');
		require_once( BS_DIR . '/classes/class-shortcodes.php');
    }

    /**
     * Init hooks
     * 
     * @author      Piet Rol    <info@preliot.nl>
     * @copyright   Preliot, Piet Rol
     * @todo        ok
     * 
     * @version     1.0.0     2018-02-15
     *                                  
     * @return      void
     */
    private function init_hooks() {
        add_action('init', array('Bankshopper', 'load_plugin_textdomain'));
        add_action('wp_enqueue_scripts', array('Bankshopper', 'enqueue_scripts_and_styles'), 99);
        
        add_action('acf/load_field/name=' . Bankshopper\Entities\Identifier::BS_ACF_FIELD_TABLE_ORDER_OVERRIDE, array('\Bankshopper\libraries\admin\TableOrderOverride', 'loadChoices'));
    }

    /**
     * Load tests
     * 
     * @author      Piet Rol    <info@preliot.nl>
     * @copyright   Preliot, Piet Rol
     * @todo        ok
     * 
     * @version     1.0.0     2018-02-15
     *                                  
     * @return      void
     */
    private function load_tests() {
        if (self::DEBUG) {
            //ok    require_once(BS_DIR . '/core/tests/entities/Table.php');
        }
    }

    /**
     * Load translation file for current language
     * 
     * @author      Piet Rol    <info@preliot.nl>
     * @copyright   Preliot, Piet Rol
     * @todo        ok
     * 
     * @version     1.0.0     2018-02-15
     * 
     * @return      void
     */
    public static function load_plugin_textdomain() {
        load_plugin_textdomain(\Bankshopper\Entities\Identifier::BS_TEXT_DOMAIN, false, dirname(BS_BASENAME) . '/languages/');
    }

    /**
     * Enqueu all scripts and styles frontend
     * 
     * @author      Piet Rol    <info@preliot.nl>
     * @copyright   Preliot, Piet Rol
     * @todo        ok
     * 
     * @version     1.0.0     2018-02-15
     * 
     * @return      void
     */
    public static function enqueue_scripts_and_styles() {
        
    }

}

/**
 * Start plugin
 */
Bankshopper::init();