<?php
declare(strict_types=1);

namespace OpenReceive\WP\Vendor\Mdanter\Ecc\Serializer\Signature\Der;

use GMP;
use OpenReceive\WP\Vendor\FG\ASN1\ASNObject;
use OpenReceive\WP\Vendor\FG\ASN1\Identifier;
use OpenReceive\WP\Vendor\FG\ASN1\Universal\Integer;
use OpenReceive\WP\Vendor\Mdanter\Ecc\Crypto\Signature\Signature;
use OpenReceive\WP\Vendor\Mdanter\Ecc\Crypto\Signature\SignatureInterface;
use OpenReceive\WP\Vendor\Mdanter\Ecc\Exception\SignatureDecodeException;

class Parser
{
    /**
     * @param string $binary
     * @return SignatureInterface
     * @throws \OpenReceive\WP\Vendor\FG\ASN1\Exception\ParserException
     */
    public function parse(string $binary): SignatureInterface
    {
        $offsetIndex = 0;
        $asnObject = ASNObject::fromBinary($binary, $offsetIndex);

        if ($offsetIndex != strlen($binary)) {
            throw new SignatureDecodeException('Invalid data.');
        }

        // Set inherits from Sequence, so use getType!
        if ($asnObject->getType() !== Identifier::SEQUENCE) {
            throw new SignatureDecodeException('Invalid tag for sequence.');
        }

        if ($asnObject->getNumberofChildren() !== 2) {
            throw new SignatureDecodeException('Invalid data.');
        }

        if (!($asnObject[0] instanceof Integer && $asnObject[1] instanceof Integer)) {
            throw new SignatureDecodeException('Invalid data.');
        }

        /** @var GMP $r */
        $r = gmp_init($asnObject[0]->getContent(), 10);

        /** @var GMP $s */
        $s = gmp_init($asnObject[1]->getContent(), 10);

        $signature = new Signature($r, $s);

        if ((new Formatter())->serialize($signature) !== $binary) {
            throw new SignatureDecodeException('Invalid data.');
        }

        return $signature;
    }
}
