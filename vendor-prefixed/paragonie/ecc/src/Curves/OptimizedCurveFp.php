<?php
declare(strict_types=1);
namespace OpenReceive\WP\Vendor\Mdanter\Ecc\Curves;

use OpenReceive\WP\Vendor\Mdanter\Ecc\Optimized\OptimizedCurveOpsInterface;
use OpenReceive\WP\Vendor\Mdanter\Ecc\Primitives\OptimizedCurveInterface;

class OptimizedCurveFp extends NamedCurveFp implements OptimizedCurveInterface
{
    /**
     * @var ?OptimizedCurveOpsInterface $optimizedOps
     */
    private $optimizedOps;

    public function setOptimizedCurveOps(OptimizedCurveOpsInterface $ops): OptimizedCurveInterface
    {
        $this->optimizedOps = $ops;
        return $this;
    }

    public function getOptimizedCurveOps(): OptimizedCurveOpsInterface
    {
        if (is_null($this->optimizedOps)) {
            throw new \TypeError('Optimized ops was not set');
        }
        return $this->optimizedOps;
    }
}
