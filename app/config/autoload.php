<?php

defined('BASEPATH') OR exit('No direct script access allowed');

$autoload['packages'] = array();

$autoload['libraries'] = array(
    'cart', 'database', 'session', 'form_validation', 'AppSecurity',
    'encryption', 'PHPExcel', 'MY_Form_validation', 'MailgunMail'
);

$autoload['drivers'] = array();

$autoload['helper'] = array(
    'url', 'app', 'html', 'db', 'form', 'app_export', 'common',
    'ckeditor', 'dropzone', 'api', 'module', 'language',
    'file', 'dataset', 'setting', 'sms_email'
);

$autoload['config'] = array();

$autoload['language'] = array();

$autoload['model'] = array('admin/common_model');
