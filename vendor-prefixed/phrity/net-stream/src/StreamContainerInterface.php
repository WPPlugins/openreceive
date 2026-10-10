<?php

namespace OpenReceive\WP\Vendor\Phrity\Net;

/**
 * StreamContainerInterface.
 */
interface StreamContainerInterface
{
    /**
     * @return StreamInterface
     */
    public function getStream(): StreamInterface;
}
