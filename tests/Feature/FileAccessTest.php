<?php

namespace Tests\Feature;

use App\Http\Middleware\AuthenticateFileAccess;
use App\Http\Middleware\EnsureSameSchool;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class FileAccessTest extends TestCase
{
    public function test_download_and_print_require_token(): void
    {
        $this->get('/downloads/template-tp')->assertStatus(401);
        $this->get('/cetak/sertifikat/1/1')->assertStatus(401);
        $this->get('/downloads/backup/backup/rapor.zip')->assertStatus(401);
    }

    public function test_http_requests_redirect_to_https(): void
    {
        $this->withHeader('X-Forwarded-Proto', 'http')
            ->get('/up')
            ->assertStatus(301)
            ->assertRedirect('https://localhost/up');
    }

    public function test_file_routes_are_scoped_to_the_user_school(): void
    {
        $user = new User(['sekolah_id' => 'school-a']);
        $user->user_id = (string) Str::uuid();
        $request = Request::create('/__school/school-a');
        $request->setUserResolver(fn () => $user);
        $route = new Route('GET', '/__school/{sekolah_id}', []);
        $route->bind($request);
        $request->setRouteResolver(fn () => $route);

        $response = (new EnsureSameSchool)->handle($request, fn () => response('ok'));
        $this->assertSame(200, $response->getStatusCode());

        $request = Request::create('/__school/school-b');
        $request->setUserResolver(fn () => $user);
        $route = new Route('GET', '/__school/{sekolah_id}', []);
        $route->bind($request);
        $request->setRouteResolver(fn () => $route);

        try {
            (new EnsureSameSchool)->handle($request, fn () => response('ok'));
            $this->fail('Sekolah lain seharusnya ditolak.');
        } catch (HttpException $exception) {
            $this->assertSame(403, $exception->getStatusCode());
        }
    }

    public function test_file_access_middleware_handles_binary_downloads(): void
    {
        $user = new User(['sekolah_id' => 'school-a']);
        $user->user_id = (string) Str::uuid();
        $request = Request::create('/');
        $request->setUserResolver(fn () => $user);

        $file = tempnam(sys_get_temp_dir(), 'erapor');
        file_put_contents($file, 'x');

        try {
            $response = (new AuthenticateFileAccess)->handle(
                $request,
                fn () => new BinaryFileResponse($file)
            );
            $this->assertSame('no-referrer', $response->headers->get('Referrer-Policy'));
        } finally {
            @unlink($file);
        }
    }

    public function test_security_headers_present(): void
    {
        $this->get('/up')
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
    }
}
