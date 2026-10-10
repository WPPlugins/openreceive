<?php
declare(strict_types=1);

namespace OpenReceive\WP\Vendor\Mdanter\Ecc\Serializer\Signature;

use OpenReceive\WP\Vendor\FG\ASN1\Exception\ParserException;
use OpenReceive\WP\Vendor\Mdanter\Ecc\Crypto\Signature\SignatureInterface;

interface DerSignatureSerializerInterface
{
    /**
     * @param SignatureInterface $signature
     * @return string
     */
    public function serialize(SignatureInterface $signature): string;

    /**
     * @param string $binary
     * @return SignatureInterface
     * @throws ParserException
     */
    public function parse(string $binary): SignatureInterface;
}
