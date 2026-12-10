<?php

use App\Registers\Compliance\LegalRequirementRegister;

/*
 * Registers: modules made of one record type, described by a class in
 * App\Registers and served by RegisterController. Each needs its model and
 * migration, a permission module (config/permission_modules.php), a menu
 * link (resources/js/Sources/mainMenu.js) and, for roles, an entry in
 * config/role_templates.php.
 */
return [
    LegalRequirementRegister::class,
];
