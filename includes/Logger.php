<?php
namespace ASP;

class Logger
{

    private static $table_name;

    public static function get_table_name()
    {
        global $wpdb;
        return $wpdb->prefix . 'asp_security_logs';
    }

    public static function create_table()
    {
        global $wpdb;
        $table_name = self::get_table_name();
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE $table_name (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            time datetime DEFAULT '0000-00-00 00:00:00' NOT NULL,
            ip_address varchar(100) NOT NULL,
            attack_type varchar(100) NOT NULL,
            request_data text NOT NULL,
            url varchar(255) NOT NULL,
            user_agent varchar(255) NOT NULL,
            PRIMARY KEY  (id)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }

    public static function log($type, $data = '')
    {
        global $wpdb;
        $table_name = self::get_table_name();

        $wpdb->insert(
            $table_name,
            array(
                'time' => current_time('mysql'),
                'ip_address' => self::get_ip(),
                'attack_type' => $type,
                'request_data' => is_array($data) ? json_encode($data) : $data,
                'url' => $_SERVER['REQUEST_URI'],
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? ''
            )
        );
    }

    private static function get_ip()
    {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            return $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            return $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            return $_SERVER['REMOTE_ADDR'];
        }
    }
}
