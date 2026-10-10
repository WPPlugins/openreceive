<?php
declare(strict_types=1);

namespace OpenReceive\WP\Vendor\Mdanter\Ecc\Serializer\PublicKey\Der;

use Exception;
use OpenReceive\WP\Vendor\FG\ASN1\Universal\Sequence;
use OpenReceive\WP\Vendor\FG\ASN1\Universal\ObjectIdentifier;
use OpenReceive\WP\Vendor\FG\ASN1\Universal\BitString;
use OpenReceive\WP\Vendor\Mdanter\Ecc\Primitives\PointInterface;
use OpenReceive\WP\Vendor\Mdanter\Ecc\Crypto\Key\PublicKeyInterface;
use OpenReceive\WP\Vendor\Mdanter\Ecc\Curves\NamedCurveFp;
use OpenReceive\WP\Vendor\Mdanter\Ecc\Serializer\Util\CurveOidMapper;
use OpenReceive\WP\Vendor\Mdanter\Ecc\Serializer\PublicKey\DerPublicKeySerializer;
use OpenReceive\WP\Vendor\Mdanter\Ecc\Serializer\Point\PointSerializerInterface;
use OpenReceive\WP\Vendor\Mdanter\Ecc\Serializer\Point\UncompressedPointSerializer;

class Formatter
{
    /**
     * @var UncompressedPointSerializer
     */
    private $pointSerializer;

    /**
     * Formatter constructor.
     * @param PointSerializerInterface|null $pointSerializer
     */
    public function __construct(?PointSerializerInterface $pointSerializer = null)
    {
        $this->pointSerializer = $pointSerializer ?: new UncompressedPointSerializer();
    }

    /**
     * @param PublicKeyInterface $key
     * @return string
     * @throws Exception
     */
    public function format(PublicKeyInterface $key): string
    {
        $curve = $key->getCurve();
        if (!($curve instanceof NamedCurveFp)) {
            throw new \RuntimeException('Not implemented for unnamed curves');
        }

        $sequence = new Sequence(
            new Sequence(
                new ObjectIdentifier(DerPublicKeySerializer::X509_ECDSA_OID),
                CurveOidMapper::getCurveOid($curve)
            ),
            new BitString($this->encodePoint($key->getPoint()))
        );

        return $sequence->getBinary();
    }

    /**
     * @param PointInterface $point
     * @return string
     */
    public function encodePoint(PointInterface $point): string
    {
        return $this->pointSerializer->serialize($point);
    }
}
