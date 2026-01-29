<?php

require('./vendor/autoload.php');

use PhpMqtt\Client\ConnectionSettings;
use PhpMqtt\Client\MqttClient;

$server     = '127.0.0.1';
$port       = 1883;
$clientId   = 'php-mqtt-client' . rand(5, 20);
$topic      = 'loop/test';

$mqtt       = new MqttClient($server, $port, $clientId);
$settings   = (new ConnectionSettings()->setUsername('local')->setPassword('local'));

try {
    $mqtt->connect($settings);

    for ($i = 0; $i <= 10; $i++) {
        $message = "Hello Mom $i . Time " . date('Y-m-d H:i:s');
        echo "Message sent successfully to {$topic}: $message\n";

        $mqtt->publish($topic, $message, 2);
        $mqtt->loop(true, true);

        sleep(1);
    }



    $mqtt->disconnect();
} catch (\Exception $e) {
    echo "Message failed " . $e->getMessage();
}
