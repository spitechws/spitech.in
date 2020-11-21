<?php

defined('BASEPATH') OR exit('No direct script access allowed');


$active_group = 'default';
$query_builder = TRUE;
$db['default'] = array(
    'dsn' => '',
    'dbdriver' => 'mysqli',
    'dbprefix' => '',
    'pconnect' => FALSE,
    'db_debug' => (ENVIRONMENT !== 'production'),
    'cache_on' => FALSE,
    'cachedir' => '',
    'char_set' => 'utf8',
    'dbcollat' => 'utf8_general_ci',
    'swap_pre' => '',
    'encrypt' => FALSE,
    'compress' => FALSE,
    'stricton' => FALSE,
    'failover' => array(),
    'save_queries' => TRUE
);

if (is_localhost()) {
    $db['default']['hostname'] = 'localhost:3308';
    $db['default']['username'] = 'root';
    $db['default']['password'] = '';
    $db['default']['database'] = 'spitech_cms';
} else {
    $db['default']['hostname'] = 'localhost';
    $db['default']['username'] = 'u103431999_spitechcms';
    $db['default']['password'] = 'Mb%$3d4pbVOGs';
    $db['default']['database'] = 'u103431999_spitechcms';
}
	