<?php
declare(strict_types=1);

namespace OpenReceive\WP\Vendor\Mdanter\Ecc\Exception;

use OpenReceive\WP\Vendor\Mdanter\Ecc\Primitives\CurveFpInterface;

class PointNotOnCurveException extends PointException
{
    public function __construct(\GMP $x, \GMP $y, CurveFpInterface $curve)
    {
        parent::__construct("Curve " . $curve . " does not contain point (" . gmp_strval($x) . ", " . gmp_strval($y) . ")");
    }
}
