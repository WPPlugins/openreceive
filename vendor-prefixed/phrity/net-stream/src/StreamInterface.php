<?php

namespace OpenReceive\WP\Vendor\Phrity\Net;

use OpenReceive\WP\Vendor\Psr\Http\Message\StreamInterface as PsrStreamInterface;

/**
 * StreamInterface.
 */
interface StreamInterface extends PsrStreamInterface
{
    /**
     * @return Context
     */
    public function getContext(): Context;

    /**
     * @return resource|null
     */
    public function getResource(): mixed;
}
