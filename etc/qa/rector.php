<?php

declare(strict_types=1);

use WyriHaximus\RectorPHP\RectorConfig;

return RectorConfig::configure(dirname(__DIR__, 2))
    // Fixtures hold the very code the rules exist to catch
    ->withSkip([dirname(__DIR__, 2) . '/tests/Fixtures']);
