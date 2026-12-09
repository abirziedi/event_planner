<?php

namespace Tests\Unit;

use App\Http\Middleware\EnsureUserIsNotBlocked;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class EnsureUserIsNotBlockedTest extends TestCase
{
    public function test_guest_request_continues_to_the_next_middleware(): void
    {
        Auth::shouldReceive('check')->once()->andReturn(false);

        $response = (new EnsureUserIsNotBlocked())->handle(
            Request::create('/events'),
            fn (Request $request): Response => new Response('continued')
        );

        $this->assertSame('continued', $response->getContent());
    }

    public function test_blocked_user_is_logged_out_and_redirected_to_login(): void
    {
        $user = new User();
        $user->forceFill(['blocked_at' => now()]);

        Auth::shouldReceive('check')->once()->andReturn(true);
        Auth::shouldReceive('user')->once()->andReturn($user);
        Auth::shouldReceive('logout')->once();

        $request = Request::create('/my-registrations');
        $request->setLaravelSession(app('session')->driver());
        $request->session()->start();

        $response = (new EnsureUserIsNotBlocked())->handle(
            $request,
            fn (Request $request): Response => new Response('should not continue')
        );

        $this->assertSame(302, $response->getStatusCode());
        $this->assertSame(route('login'), $response->headers->get('Location'));
    }
}
