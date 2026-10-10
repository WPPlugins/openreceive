<?php

namespace OpenReceive\WP\Vendor\Mdanter\Ecc\Serializer\Signature;

use OpenReceive\WP\Vendor\Mdanter\Ecc\Crypto\Signature\SignatureInterface;
/**
 * Interface IEEEP1363SerializerInterface
 * @package \OpenReceive\WP\Vendor\Mdanter\Ecc\Serializer\Signature
 */
interface IEEEP1363SerializerInterface
{
    /**
     * @param SignatureInterface $signature
     * @return string
     */
    public function serialize(SignatureInterface $signature): string;
    /**
     * @param string $binary
     * @return SignatureInterface
     */
    public function parse(string $binary): SignatureInterface;
}