<?php
global $config;
/**
 * Automatic PagSeguro payment system gateway.
 *
 * @name      myaac-pagseguro
 * @author    Ivens Pontes <ivenscardoso@hotmail.com>
 * @author    Slawkens <slawkens@gmail.com>
 * @author    Elson <elsongabriel@hotmail.com>
 * @author    OpenTibiaBR
 * @copyright 2024 MyAAC
 * @link      https://github.com/opentibiabr/myaac
 * @version   2.0
 */
defined('MYAAC') or die('Direct access not allowed!');
$title = 'Donate with Pagseguro';

if (!$code = $_POST['code'] ?? null) {
    echo 'Please select item.';
    return;
}
if (!isset($_POST['reference'])) {
    echo 'Please enter reference.';
    return;
}

require_once(PLUGINS . 'pagseguro/config.php');
require_once(LIBS . 'PagSeguroLibrary/PagSeguroLibrary.php');

$paymentRequest = new PagSeguroPaymentRequest();

// Custom amount handling
if ($code === 'custom') {
    $customValue = isset($_POST['custom_value']) ? (float)$_POST['custom_value'] : 0;
    if ($customValue < 5) {
        echo 'Valor mínimo para doação personalizada: R$ 5,00.';
        return;
    }
    if ($customValue > 99999) {
        echo 'Valor máximo para doação personalizada: R$ 99.999,00.';
        return;
    }
    $baseCoins = (int)floor($customValue * 10);
    if      ($customValue >= 2000) $bonusPct = 50;
    elseif  ($customValue >= 1000) $bonusPct = 40;
    elseif  ($customValue >= 500)  $bonusPct = 35;
    elseif  ($customValue >= 200)  $bonusPct = 30;
    elseif  ($customValue >= 100)  $bonusPct = 20;
    elseif  ($customValue >= 50)   $bonusPct = 15;
    elseif  ($customValue >= 20)   $bonusPct = 10;
    else                           $bonusPct = 0;
    $value = round($customValue, 2);
    $qtd   = (int)floor($baseCoins * (1 + $bonusPct / 100));
    $code  = 'custom_' . $value;
} else {
    $donateSelected = $config['pagSeguro']['donates'][$code];
    $value = $donateSelected['value'];
    $qtd = $donateSelected['coins'];
}
$double = $config['pagSeguro']['doubleCoins'] && $qtd >= (int)$config['pagSeguro']['doubleCoinsStart'];
$desc = ($double ? $qtd * 2 : $qtd) . " {$config['pagSeguro']['productName']}" . ($double ? "\r\n DOUBLE COINS" : '');
$paymentRequest->addItem($code, $desc, $qtd, $config['pagSeguro']['value']);
$paymentRequest->setCurrency("BRL");
$paymentRequest->setReference($_POST['reference']);
$paymentRequest->setRedirectUrl(BASE_URL . $config['pagSeguro']['urlRedirect']);
$paymentRequest->addParameter('notificationURL', "https://YOUR_SITE/payments/donate.php");

try {
    $credentials = PagSeguroConfig::getAccountCredentials();
    $checkoutUrl = $paymentRequest->register($credentials);
    header('Location:' . $checkoutUrl);
} catch (PagSeguroServiceException $e) {
    die($e->getMessage());
}
