<?php
require('./vendor/autoload.php');

use PhpMqtt\Client\ConnectionSettings;
use PhpMqtt\Client\MqttClient;

$server     = '127.0.0.1';
$port       = 1883;
$clientId   = 'php-mqtt-client' . rand(5, 20);
$topic      = 'loop/test';

$mqtt = new MqttClient($server, $port, $clientId);
$settings   = (new ConnectionSettings()->setUsername('local')->setPassword('local'));

try {
    $mqtt->connect($settings);

    echo "Subscribe to topic $topic";

    $mqtt->subscribe($topic, function ($topic, $message) {
        echo sprintf("Message received: [%s] %s\n", $topic, $message);
    }, 2);

    $mqtt->loop(true);
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage();
}
