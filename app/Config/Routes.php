<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'Welcome::index');
//$routes->get('status', 'Welcome::index');

$routes->post('script-exchange/inbounds', 'V2\\InboundMessageController::saveScriptExchangeMessage');

$routes->post('script-exchange/outbounds', 'ScriptExchangeController::sendMessage');

$routes->post('sureScripts/outbounds/(:segment)', 'V2\\SureScriptsOutController::sendMessage/$1');

$routes->post('messages', 'V2\\InboundMessageController::saveSurescriptMessage');
$routes->post('Messages', 'V2\\InboundMessageController::saveSurescriptMessage');
$routes->get('messages', 'V2\\InboundMessageController::saveSurescriptMessage');
$routes->get('Messages', 'V2\\InboundMessageController::saveSurescriptMessage');

$routes->post('messages/getHealthStatus', 'Welcome::index');

$routes->post('messages/getDirectory', 'Directory::GetDirectory');
