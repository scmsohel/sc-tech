<?php

namespace App\Policies;

/** Only super-admin can list, create, edit or delete users. */
class UserPolicy extends SuperAdminOnlyPolicy {}
