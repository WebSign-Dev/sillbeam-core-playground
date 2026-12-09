<?php

declare(strict_types=1);

use Sillbeam\Core\SillbeamCoreBundle;
use Symfony\Bundle\FrameworkBundle\FrameworkBundle;

return [
    FrameworkBundle::class => ['all' => true],
    SillbeamCoreBundle::class => ['all' => true],
];
