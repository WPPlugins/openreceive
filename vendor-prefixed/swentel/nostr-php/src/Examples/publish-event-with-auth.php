<?php

declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';

use OpenReceive\WP\Vendor\swentel\nostr\Event\Event;
use OpenReceive\WP\Vendor\swentel\nostr\Key\Key;
use OpenReceive\WP\Vendor\swentel\nostr\Message\EventMessage;
use OpenReceive\WP\Vendor\swentel\nostr\Relay\Relay;
use OpenReceive\WP\Vendor\swentel\nostr\RelayResponse\RelayResponse;
use OpenReceive\WP\Vendor\swentel\nostr\RelayResponse\RelayResponseOk;
use OpenReceive\WP\Vendor\swentel\nostr\Request\Request;
use OpenReceive\WP\Vendor\swentel\nostr\Sign\Sign;

try {
    $note = new Event();
    $note->setKind(1);
    $note->addTag(['t', 'introduction']);
    $note->addTag(['r', 'wss://nostr.wine']);
    $content = 'Hello Nostr world! This is just a test, please ignore.';
    $note->setContent($content);
    // Sign event.
    $private_key = new Key();
    $private_key = $private_key->generatePrivateKey();
    $signer = new Sign();
    $signer->signEvent($note, $private_key);
    // Optional, verify event.
    $isValid = $note->verify();
    // Transmit the event to a relay.
    $relay = new Relay('wss://nostr.wine');
    $eventMessage = new EventMessage($note);
    $relay->setMessage($eventMessage);
    $request = new Request($relay, $eventMessage);
    $response = $request->send();
    // Handle response.
    foreach ($response as $relayUrl => $relayResponses) {
        foreach ($relayResponses as $relayResponse) {
            if (!isset($relayResponse->isSuccess) && $relayResponse[0] === 'ERROR') {
                $errorMessage = $relayResponse[3];
                throw new \RuntimeException($errorMessage);
            }
            if ($relayResponse instanceof RelayResponseOk) {
                print 'The event has been transmitted to the relay ' . $relayUrl . PHP_EOL;
                $eventId = $relayResponse->eventId;
                print 'The received event id from the relay: ' . $relayResponse->eventId;
                // Now we could request the event with this id.
            }
        }
    }
} catch (Exception $e) {
    print 'Exception error: ' . $e->getMessage() . PHP_EOL;
}
