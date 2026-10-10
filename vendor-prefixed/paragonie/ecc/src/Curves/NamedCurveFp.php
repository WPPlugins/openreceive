<?php
declare(strict_types=1);

namespace OpenReceive\WP\Vendor\Mdanter\Ecc\Curves;

use OpenReceive\WP\Vendor\Mdanter\Ecc\Math\GmpMathInterface;
use OpenReceive\WP\Vendor\Mdanter\Ecc\Primitives\CurveFp;
use OpenReceive\WP\Vendor\Mdanter\Ecc\Primitives\CurveParameters;

class NamedCurveFp extends CurveFp
{
    use OpensslTrait;

    /**
     * @var string
     */
    private $name;

    /**
     * @param string           $name
     * @param CurveParameters  $parameters
     * @param GmpMathInterface $adapter
     */
    public function __construct(string $name, CurveParameters $parameters, GmpMathInterface $adapter)
    {
        $this->name = $name;

        parent::__construct($parameters, $adapter);
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
}
