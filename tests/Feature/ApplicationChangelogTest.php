<?php

namespace Tests\Feature;

use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApplicationChangelogTest extends TestCase
{
    public function test_installed_version_is_the_first_release_in_the_application_tab(): void
    {
        Sanctum::actingAs(new User());
        $notes = $this->getJson('/api/setting/changelog')->assertOk()->json('data');
        $version = trim(file_get_contents(base_path('app_version.txt')));

        $this->assertMatchesRegularExpression('/^\s*Versi\s+'.preg_quote($version, '/').'\s/u', strip_tags($notes));
    }
}
