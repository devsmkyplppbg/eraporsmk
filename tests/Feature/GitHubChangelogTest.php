<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class GitHubChangelogTest extends TestCase
{
    private const API = 'https://api.github.com/repos/devsmkyplppbg/eraporsmk/commits';

    protected function setUp(): void
    {
        parent::setUp();
        Sanctum::actingAs(new User());
        Http::preventStrayRequests();
    }

    public function test_pages_are_scoped_to_main_and_cached_separately(): void
    {
        $row = ['sha' => str_repeat('a', 40), 'commit' => ['message' => "Judul\nCatatan", 'author' => ['name' => 'Guru', 'date' => '2026-01-01T00:00:00Z']]];
        Http::fake([self::API.'?*' => Http::sequence()
            ->push([$row], 200, ['Link' => '<'.self::API.'?page=2>; rel="next"'])
            ->push([], 200)]);

        $this->getJson('/api/setting/github')->assertOk()->assertJsonPath('data.0.message', "Judul\nCatatan")->assertJsonPath('has_next', true);
        $this->getJson('/api/setting/github?page=2')->assertOk()->assertJsonPath('data', [])->assertJsonPath('has_next', false);
        $this->getJson('/api/setting/github?page=1')->assertOk()->assertJsonPath('data.0.sha', $row['sha']);
        Http::assertSentCount(2);
        Http::assertSent(static function (Request $request) {
            parse_str(parse_url($request->url(), PHP_URL_QUERY), $query);
            return $query['sha'] === 'main' && $query['page'] === '2' && $query['per_page'] === '10' && !$request->hasHeader('Authorization');
        });
    }

    public function test_upstream_failure_does_not_become_a_cached_empty_page(): void
    {
        Http::fake([self::API.'?*' => Http::sequence()->push(['message' => 'rate limited'], 403)->push([], 200)]);
        $this->getJson('/api/setting/github')->assertStatus(503);
        $this->getJson('/api/setting/github')->assertOk()->assertJsonPath('has_next', false);
    }

    public function test_invalid_page_does_not_call_github(): void
    {
        Http::fake();
        $this->getJson('/api/setting/github?page=0&per_page=101')->assertUnprocessable()->assertJsonValidationErrors(['page', 'per_page']);
        Http::assertNothingSent();
    }
}
