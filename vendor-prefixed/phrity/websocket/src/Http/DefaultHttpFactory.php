<?php

/**
 * Copyright (C) 2014-2026 Textalk and contributors.
 * This file is part of Websocket PHP and is free software under the ISC License.
 */

namespace OpenReceive\WP\Vendor\WebSocket\Http;

use OpenReceive\WP\Vendor\Phrity\Http\HttpFactory;
use OpenReceive\WP\Vendor\Phrity\Net\UriFactory;
use OpenReceive\WP\Vendor\Psr\Http\Message\{
    RequestFactoryInterface,
    RequestInterface,
    ResponseFactoryInterface,
    ResponseInterface,
    ServerRequestFactoryInterface,
    ServerRequestInterface,
    UriFactoryInterface,
    UriInterface,
};

/**
 * WebSocket\Http\DefaultHttpFactory
 * Only used for handshake procedure.
 */
class DefaultHttpFactory extends HttpFactory
{
    private UriFactory $uriFactory;

    public function __construct()
    {
        $this->uriFactory = new UriFactory();
    }

    /**
     * Create a new request.
     * @param string $method
     * @param UriInterface|string $uri
     */
    public function createRequest(string $method, mixed $uri): RequestInterface
    {
        return new Request($method, $uri);
    }

    /**
     * @param int $code
     * @param string $reasonPhrase
     */
    public function createResponse(int $code = 200, string $reasonPhrase = ''): ResponseInterface
    {
        return new Response($code, $reasonPhrase);
    }

    /**
     * @param string $method
     * @param UriInterface|string $uri
     * @param array<string, mixed> $serverParams
     */
    public function createServerRequest(string $method, mixed $uri, array $serverParams = []): ServerRequestInterface
    {
        return new ServerRequest($method, $uri);
    }

    /**
     * @param string $uri The URI to parse.
     */
    public function createUri(string $uri = ''): UriInterface
    {
        return $this->uriFactory->createUri($uri);
    }
}
