<?php
namespace Concept\SimpleHttpExample\Request\Handler\Middleware;

use Concept\SimpleHttpExample\Classes\SomeService;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class HelloWorldMiddleware implements \Psr\Http\Server\MiddlewareInterface
{

    public function __construct(SomeService $someService) {
        //die('HelloWorldMiddleware instantiated');
        $result = $someService->doSomething();
        // echo $result; exit;
    }

    public function process(ServerRequestInterface $request, \Psr\Http\Server\RequestHandlerInterface $handler): ResponseInterface
    {
        // Pre-processing logic before passing to the next middleware or handler
        $response = $handler->handle($request);

        $response = $response->withHeader('X-Hello', 'World');
        // Post-processing logic after receiving the response

        return $response;
    }
}