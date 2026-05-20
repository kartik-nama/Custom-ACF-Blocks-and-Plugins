<?php

namespace Bankshopper\Entities;

defined('ABSPATH') OR exit;

/**
 * Entity LogLevel, use as enum
 * Contains loglevels, some are currently not used and commented out. From lowest -> highest.
 * 
 * @since 2018-02-16
 * 
 * @author Piet Rol <info@preliot.nl>
 * @version 1.0
 */
abstract class LogLevel {
    /*
     * @const   DEBUG       Error level id for debug
     */

    const DEBUG = 'debug';

    /*
     * @const   INFO       Error level id for info
     */
    const INFO = 'info';
    
    //const NOTICE = 'notice';

    /*
     * @const   WARNING       Error level id for warning
     */
    const WARNING = 'warning';

    /*
     * @const   ERROR       Error level id for error
     */
    const ERROR = 'error';

    //const CRITICAL = 'critical';
    //const ALERT = 'alert';
    //const EMERGENCY = 'emergency';

    /**
     * Get level number for given log level id,, could be used to determine order in error levels.
     * 0 is lowest level, x highest.
     * 
     * @author      Piet Rol    <info@preliot.nl>
     * @copyright   Preliot, Piet Rol
     * @todo        ok
     * 
     * @version     1.0.0     2018-02-16
     * 
     * @return      int       Level number
     */
    public static function getLevelNumber($logLevelId)
    {
        $levelNumber = 0;

        switch ($logLevelId)
        {
            case self::DEBUG:
                $levelNumber = 1;
                break;
            case self::INFO:
                $levelNumber = 2;
                break;
            //            case self::NOTICE:
            //                $levelNumber = 3;
            //                break;
            case self::WARNING:
                $levelNumber = 4;
                break;
            case self::ERROR:
                $levelNumber = 5;
                break;
            //            case self::CRITICAL:
            //                $levelNumber = 6;
            //                break;
            //            case self::ALERT:
            //                $levelNumber = 7;
            //                break;
            //            case self::EMERGENCY:
            //                $levelNumber = 8;
            //                break;
            default:    //ok
                $levelNumber = 0;
                break;
        }

        return $levelNumber;
    }

}
/* End of file LogLevel.php */