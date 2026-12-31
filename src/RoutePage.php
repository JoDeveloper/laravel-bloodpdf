<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf;

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Http\Request;
use Illuminate\Routing\Pipeline;
use Illuminate\Routing\Route;
use Illuminate\Routing\Router;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Request as RequestFacade;
use Illuminate\Support\Facades\Route as RouteFacade;
use Illuminate\Support\Facades\Vite;
use InvalidArgumentException;
use JoDeveloper\LaravelPdf\Assets\RouteAssets;
use Symfony\Component\HttpFoundation\Response;

/** @internal */
final class RoutePage
{
    public function render(string $name, mixed $parameters): string
    {
        $parent = request();
        if ($parent->attributes->has(self::class)) {
            throw new RenderException('A PDF route cannot export another route.');
        }

        $isUrl = str_contains($name, '://') || str_starts_with($name, '/');
        if ($isUrl && $parameters !== []) {
            throw new InvalidArgumentException('Pass parameters to the route name or include them in the URL.');
        }

        $url = $isUrl ? $name : route($name, $parameters);
        if (str_starts_with($url, '/') && ! str_starts_with($url, '//')) {
            $url = $parent->getSchemeAndHttpHost().$url;
        }
        $parts = parse_url($url);
        if (! filter_var($url, FILTER_VALIDATE_URL) || ! isset($parts['host'])
            || ! in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true)
            || isset($parts['user']) || isset($parts['pass'])) {
            throw new InvalidArgumentException('Expected an HTTP(S) URL without embedded credentials.');
        }

        $request = Request::create($url, 'GET', server: [
            'REMOTE_ADDR' => $parent->ip(),
            'HTTP_ACCEPT_LANGUAGE' => $parent->header('Accept-Language'),
            'HTTP_USER_AGENT' => $parent->userAgent(),
            'HTTP_AUTHORIZATION' => $parent->header('Authorization'),
        ]);
        if ($request->getSchemeAndHttpHost() !== $parent->getSchemeAndHttpHost()) {
            throw new InvalidArgumentException('PDF routes must belong to the current application origin.');
        }
        if ($parent->route()?->matches($request)) {
            throw new RenderException('Export a separate HTML route instead of the current PDF route.');
        }

        $route = app('router')->getRoutes()->match($request);
        if ($route->getName() === null || (! $isUrl && $route->getName() !== $name)) {
            throw new InvalidArgumentException('Expected a named GET route matching the requested page.');
        }

        $response = $this->dispatch($request, $parent, $route);
        $type = strtolower(trim(explode(';', $response->headers->get('Content-Type', ''))[0]));
        $html = $response->getContent();
        if (! $response->isOk() || ! in_array($type, ['text/html', 'application/xhtml+xml'], true)
            || $html === false || trim($html) === '') {
            throw new RenderException("The PDF route must return an HTML page (HTTP {$response->getStatusCode()}).");
        }

        return (new RouteAssets($url))->embed($html);
    }

    private function dispatch(Request $request, Request $parent, Route $route): Response
    {
        $app = app();
        $kernel = $app->make(Kernel::class);
        $original = $app['router'];
        $router = clone $original;
        $user = $parent->getUserResolver();
        $guard = $app['auth']->getDefaultDriver();
        $resolver = $app['auth']->userResolver();
        $locale = $app->getLocale();
        $proxies = Request::getTrustedProxies();
        $headers = Request::getTrustedHeaderSet();
        $vite = Vite::getFacadeRoot();
        $request->attributes->set(self::class, true);

        if ($parent->hasSession()) {
            $this->reuseSession($router, $request, $parent);
        }

        // The cloned router shares route objects. A cached controller can hold
        // a previous invoice's request in its constructor.
        $route->flushController();
        try {
            RouteFacade::swap($router);
            RequestFacade::swap($request);
            $request->setUserResolver($user);

            // Use the last local build for @vite even while the app is running HMR.
            if ($vite->isRunningHot()) {
                $built = (clone $vite)->useHotFile('');
                if ($built->manifestHash() !== null) {
                    Vite::swap($built);
                }
            }

            return (new Pipeline($app))
                ->send($request)
                ->through($kernel->getGlobalMiddleware())
                ->then($router->dispatch(...));
        } finally {
            if (isset($built)) {
                Vite::swap($vite);
            }
            $route->flushController();
            Request::setTrustedProxies($proxies, $headers);
            RouteFacade::swap($original);
            $app->forgetInstance(Route::class);
            if ($parent->route()) {
                $app->instance(Route::class, $parent->route());
            }
            $app['auth']->setDefaultDriver($guard);
            $app['auth']->resolveUsersUsing($resolver);
            RequestFacade::swap($parent);
            $parent->setUserResolver($user);
            if ($app->getLocale() !== $locale) {
                $app->setLocale($locale);
            }
        }
    }

    private function reuseSession(Router $router, Request $request, Request $parent): void
    {
        // Running these middleware twice can lock the session or invalidate cookies.
        $request->setLaravelSession($parent->session());
        $handled = [StartSession::class];
        if ($parent->route() && in_array(EncryptCookies::class, $router->gatherRouteMiddleware($parent->route()), true)) {
            $request->cookies->replace($parent->cookies->all());
            $handled[] = EncryptCookies::class;
        }

        foreach ($router->getMiddlewareGroups() as $group => $middleware) {
            $router->middlewareGroup($group, array_values(array_filter(
                $middleware, static fn ($item) => ! in_array($item, $handled, true)
            )));
        }
    }
}
