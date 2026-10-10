<?php
declare(strict_types=1);

namespace OpenReceive\WP\Vendor\Mdanter\Ecc\Serializer\PrivateKey;

use Exception;
use GMP;
use OpenReceive\WP\Vendor\FG\ASN1\ASNObject;
use OpenReceive\WP\Vendor\FG\ASN1\Universal\Sequence;
use OpenReceive\WP\Vendor\FG\ASN1\Universal\Integer;
use OpenReceive\WP\Vendor\FG\ASN1\Universal\BitString;
use OpenReceive\WP\Vendor\FG\ASN1\Universal\OctetString;
use OpenReceive\WP\Vendor\Mdanter\Ecc\Crypto\Key\PrivateKeyInterface;
use OpenReceive\WP\Vendor\Mdanter\Ecc\Curves\NamedCurveFp;
use OpenReceive\WP\Vendor\Mdanter\Ecc\Exception\UnsupportedCurveException;
use OpenReceive\WP\Vendor\Mdanter\Ecc\Math\GmpMathInterface;
use OpenReceive\WP\Vendor\Mdanter\Ecc\Math\MathAdapterFactory;
use OpenReceive\WP\Vendor\Mdanter\Ecc\Serializer\Util\CurveOidMapper;
use OpenReceive\WP\Vendor\Mdanter\Ecc\Serializer\PublicKey\DerPublicKeySerializer;
use OpenReceive\WP\Vendor\FG\ASN1\ExplicitlyTaggedObject;

/**
 * PEM Private key formatter
 *
 * @link https://tools.ietf.org/html/rfc5915
 */
class DerPrivateKeySerializer implements PrivateKeySerializerInterface
{

    const VERSION = 1;

    /**
     * @var GmpMathInterface|null
     */
    private $adapter;

    /**
     * @var DerPublicKeySerializer
     */
    private $pubKeySerializer;

    /**
     * @param ?GmpMathInterface       $adapter
     * @param ?DerPublicKeySerializer $pubKeySerializer
     */
    public function __construct(
        ?GmpMathInterface $adapter = null,
        ?DerPublicKeySerializer $pubKeySerializer = null
    ) {
        $this->adapter = $adapter ?: MathAdapterFactory::getAdapter();
        $this->pubKeySerializer = $pubKeySerializer ?: new DerPublicKeySerializer($this->adapter);
    }

    /**
     * {@inheritDoc}
     * @see PrivateKeySerializerInterface::serialize
     *
     * @throws Exception
     */
    public function serialize(
        #[\SensitiveParameter]
        PrivateKeyInterface $key
    ): string {
        $curve = $key->getPoint()->getCurve();
        if (!($curve instanceof NamedCurveFp)) {
            throw new UnsupportedCurveException('The curve is not a named curve');
        }
        $privateKeyInfo = new Sequence(
            new Integer(self::VERSION),
            new OctetString($this->formatKey($key)),
            new ExplicitlyTaggedObject(0, CurveOidMapper::getCurveOid($curve)),
            new ExplicitlyTaggedObject(1, $this->encodePubKey($key))
        );

        return $privateKeyInfo->getBinary();
    }

    /**
     * @param PrivateKeyInterface $key
     * @return BitString
     *
     * @throws Exception
     */
    private function encodePubKey(
        #[\SensitiveParameter]
        PrivateKeyInterface $key
    ): BitString {
        return new BitString(
            $this->pubKeySerializer->getUncompressedKey($key->getPublicKey())
        );
    }

    /**
     * @param PrivateKeyInterface $key
     * @return string
     */
    private function formatKey(
        #[\SensitiveParameter]
        PrivateKeyInterface $key
    ): string {
        return gmp_strval($key->getSecret(), 16);
    }

    /**
     * {@inheritDoc}
     * @throws \OpenReceive\WP\Vendor\FG\ASN1\Exception\ParserException
     *@see PrivateKeySerializerInterface::parse
     */
    public function parse(
        #[\SensitiveParameter]
        string $formattedKey
    ): PrivateKeyInterface
    {
        $asnObject = ASNObject::fromBinary($formattedKey);

        if (! ($asnObject instanceof Sequence) || $asnObject->getNumberofChildren() !== 4) {
            throw new \RuntimeException('Invalid data.');
        }

        $children = $asnObject->getChildren();

        $version = $children[0];

        if ($version->getContent() != 1) {
            throw new \RuntimeException('Invalid data: only version 1 (RFC5915) keys are supported.');
        }

        /** @var GMP $key */
        $key = gmp_init($children[1]->getContent(), 16);
        $oid = $children[2]->getContent()[0];
        $generator = CurveOidMapper::getGeneratorFromOid($oid);

        return $generator->getPrivateKeyFrom($key);
    }
}
