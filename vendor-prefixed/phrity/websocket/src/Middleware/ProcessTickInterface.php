<?php

/**
 * Copyright (C) 2014-2026 Textalk and contributors.
 * This file is part of Websocket PHP and is free software under the ISC License.
 */

namespace OpenReceive\WP\Vendor\WebSocket\Middleware;

use OpenReceive\WP\Vendor\WebSocket\Connection;

/**
 * WebSocket\Middleware\ProcessTickInterface interface.
 * Interface for incoming middleware implementations.
 */
interface ProcessTickInterface extends MiddlewareInterface
{
    public function processTick(ProcessTickStack $stack, Connection $connection): void;
}
