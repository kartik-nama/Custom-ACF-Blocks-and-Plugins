<?php

namespace Bankshopper\libraries;

defined('ABSPATH') OR exit;

/**
 * Log class
 * Requires php 5.3, bacause of late static binding
 * 
 * @author      Piet Rol    <info@preliot.nl>
 * @copyright   Preliot, Piet Rol
 * 
 */
class Log {
    /*
     * @var     string      _log_treshold_level_id      Log threshold level, everything below will not be logged
     */

    protected static $_log_treshold_level_id = BS_LOG_THRESHOLD_LEVEL_ID;

    /*
     * @var     string      _logFilePath                Path to log file
     */
    protected static $_logFilePath = WP_CONTENT_DIR . '/bankshopper.log';

    /**
     * Log debug message
     * 
     * @author      Piet Rol    <info@preliot.nl>
     * @copyright   Preliot, Piet Rol
     * @todo        ok
     * 
     * @version     1.0.0     2018-02-16
     * 
     * @param       mixed     $message      Message
     * 
     * @return      void
     */
    public static function debug($message)
    {
        return self::writeLog(\Bankshopper\Entities\LogLevel::DEBUG, $message);
    }

    /**
     * Log info message
     * 
     * @author      Piet Rol    <info@preliot.nl>
     * @copyright   Preliot, Piet Rol
     * @todo        ok
     * 
     * @version     1.0.0     2018-02-16
     * 
     * @param       mixed     $message      Message
     * 
     * @return      void
     */
    public static function info($message)
    {
        return self::writeLog(\Bankshopper\Entities\LogLevel::INFO, $message);
    }

    /**
     * Log warning message
     * 
     * @author      Piet Rol    <info@preliot.nl>
     * @copyright   Preliot, Piet Rol
     * @todo        ok
     * 
     * @version     1.0.0     2018-02-16
     * 
     * @param       mixed     $message      Message
     * 
     * @return      void
     */
    public static function warning($message)
    {
        return self::writeLog(\Bankshopper\Entities\LogLevel::WARNING, $message);
    }

    /**
     * Log error message
     * 
     * @author      Piet Rol    <info@preliot.nl>
     * @copyright   Preliot, Piet Rol
     * @todo        ok
     * 
     * @version     1.0.0     2018-02-16
     * 
     * @param       mixed     $message      Message
     * 
     * @return      void
     */
    public static function error($message)
    {
        return self::writeLog(\Bankshopper\Entities\LogLevel::ERROR, $message);
    }

    /**
     * Log function, will only log if WP_DEBUG is on
     * 
     * @author      Piet Rol    <info@preliot.nl>
     * @copyright   Preliot, Piet Rol
     * @todo        ok
     * 
     * @version     1.0.0     2018-02-16
     * 
     * @param       string    $logLevelId   Log level id, use one of this classes contstants.
     * @param       mixed     $message      Message
     * 
     * @return      void
     */
    protected static function writeLog($logLevelId, $message)
    {
        $currentLevelNumber = \Bankshopper\Entities\LogLevel::getLevelNumber($logLevelId);
        $thresHoldNumber = \Bankshopper\Entities\LogLevel::getLevelNumber(static::$_log_treshold_level_id);

        $localizedNow = new \DateTime("now", new \DateTimeZone('Europe/Amsterdam'));
        $logLocalizedTime = $localizedNow->format("Y-m-d h:i:s");

        $logLevelIdUC = strtoupper($logLevelId);

        if($currentLevelNumber >= $thresHoldNumber)
        {
            $formattedMessage = self::formatMessage($message);
            $finalMessage = "[{$logLocalizedTime}] {$logLevelIdUC} > {$formattedMessage}" . PHP_EOL;
            //$finalMessage = chr(239) . chr(187) . chr(191) . $finalMessage;

            //Make sure file is utf-8
            if(!file_exists(static::$_logFilePath))
            {
                $utf8BOM = "\xEF\xBB\xBF";
                file_put_contents(static::$_logFilePath, $utf8BOM); 
            }
            error_log($finalMessage, 3, static::$_logFilePath);
        }
        //else do nop
    }

    /**
     * Format message for logging
     * 
     * @author      Laravel | Piet Rol    <info@preliot.nl>
     * @copyright   Laravel | Preliot, Piet Rol
     * @todo        ok
     * 
     * @version     1.0.0     2018-02-16
     * 
     * @return      mixed
     */
    protected static function formatMessage($message)
    {
        if($message instanceof \Exception)
        {
            $exFile = $message->getFile();
            $exLine = $message->getLine();
            $exMessage = $message->getMessage();
            $exTrace = $message->getTraceAsString();

            $message = "message: '{$exMessage}',  file: '{$exFile}', line: '{$exLine}', stacktrace:" . PHP_EOL;
            $message .= $exTrace;
        }
        elseif(is_array($message) || is_object($message))
        {
            $message = var_export($message, true);
        }

        return $message;
    }

}