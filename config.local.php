<?php
// place for your configuration directives, so you can later easily update myaac
$config['installed'] = true;
$config['env'] = 'prod'; // dev or prod
$config['mail_enabled'] = true;
$config['server_path'] = '/home/riibeirol/tfs-war/';
$config['mail_admin'] = 'no-reply@tfswar.local';
$config['mail_address'] = 'no-reply@tfswar.local';
$config['date_timezone'] = 'America/Sao_Paulo';
$config['client'] = '860';
$config['session_prefix'] = 'myaac_ajixbtau_';
$config['cache_prefix'] = 'myaac_87odqvqz_';
$config['template'] = 'tibiacom';
$config['serverName'] = 'TFS War';
$config['server_ip'] = '127.0.0.1';
$config['game_port'] = 7174;
$config['lua'] = [];
$config['client_link'] = 'http://172.28.22.79:8086/tfswar-client.zip';

// Security fixes
$config['account_mail_verify'] = false; // habilitar quando tiver SMTP configurado
$config['account_create_auto_login'] = false;
$config['recaptcha_enabled'] = false; // habilitar com chave reCAPTCHA válida
$config['show_online_record'] = true;