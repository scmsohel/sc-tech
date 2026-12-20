<?php

namespace App\Policies;

/** Only super-admin can see and change site settings. */
class SettingPolicy extends SuperAdminOnlyPolicy {}
