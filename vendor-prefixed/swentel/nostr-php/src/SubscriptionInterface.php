<?php

declare(strict_types=1);

namespace OpenReceive\WP\Vendor\swentel\nostr;

interface SubscriptionInterface
{
    public function setId($length): string;
}
