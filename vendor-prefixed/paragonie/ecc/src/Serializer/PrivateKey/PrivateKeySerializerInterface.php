<?php
declare(strict_types=1);

namespace OpenReceive\WP\Vendor\Mdanter\Ecc\Serializer\PrivateKey;

use OpenReceive\WP\Vendor\Mdanter\Ecc\Crypto\Key\PrivateKeyInterface;

interface PrivateKeySerializerInterface
{
    /**
     *
     * @param  PrivateKeyInterface $key
     * @return string
     */
    public function serialize(
        #[\SensitiveParameter]
        PrivateKeyInterface $key
    ): string;

    /**
     *
     * @param  string $formattedKey
     * @return PrivateKeyInterface
     */
    public function parse(
        #[\SensitiveParameter]
        string $formattedKey
    ): PrivateKeyInterface;
}
