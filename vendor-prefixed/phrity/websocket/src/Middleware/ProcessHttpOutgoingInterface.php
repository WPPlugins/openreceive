<?php

/**
 * Copyright (C) 2014-2026 Textalk and contributors.
 * This file is part of Websocket PHP and is free software under the ISC License.
 */

namespace OpenReceive\WP\Vendor\WebSocket\Middleware;

use OpenReceive\WP\Vendor\WebSocket\Connection;
use OpenReceive\WP\Vendor\Psr\Http\Message\MessageInterface;

/**
 * WebSocket\Middleware\ProcessHttpOutgoingInterface interface.
 * Interface for outgoing middleware implementations.
 */
interface ProcessHttpOutgoingInterface extends MiddlewareInterface
{
    public function processHttpOutgoing(
        ProcessHttpStack $stack,
        Connection $connection,
        MessageInterface $message
    ): MessageInterface;
}
