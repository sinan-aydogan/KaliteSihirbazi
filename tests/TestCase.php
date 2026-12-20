<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Storage;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();
        // Uploads of tests never reach the real storage
        Storage::fake('private_media');
        // Nor do tests see the models or the engine installed on the developer's machine (an installed
        // embedding model would silently change which search mode the tests get)
        $sandbox = sys_get_temp_dir().'/ks-tests-'.getmypid();
        config(['ai.local.models_path' => $sandbox.'/models', 'ai.local.engine_path' => $sandbox.'/engine']);
    }
}
