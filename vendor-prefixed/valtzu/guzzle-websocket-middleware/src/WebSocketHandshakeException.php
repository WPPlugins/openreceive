<?php

namespace OpenReceive\WP\Vendor\Valtzu\WebSocketMiddleware;

use OpenReceive\WP\Vendor\Psr\Http\Client\ClientExceptionInterface;
use RuntimeException;

class WebSocketHandshakeException extends RuntimeException implements ClientExceptionInterface
{
}
