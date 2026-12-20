<?php

namespace App\Policies;

/** Orders hold customer data: super-admin only. */
class OrderPolicy extends SuperAdminOnlyPolicy
{
}
