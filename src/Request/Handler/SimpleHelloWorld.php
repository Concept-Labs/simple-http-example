<?php
namespace Concept\SimpleHttpExample\Request\Handler;

use Concept\Http\App\Config\AppConfigInterface;
use Concept\SimpleHttp\Handler\PageHandler;
use Concept\SimpleHttp\Layout\LayoutBuilderInterface;
use Concept\SimpleHttp\Request\SimpleRequestInterface;
use Concept\Singularity\Contract\Initialization\InjectableInterface;
use Concept\Singularity\Plugin\Attribute\Injector;
use Psr\EventDispatcher\EventDispatcherInterface;

class SimpleHelloWorld extends PageHandler implements InjectableInterface
{
    public function __construct(
        SimpleRequestInterface $simpleRequest,
        AppConfigInterface $appConfig,
        private LayoutBuilderInterface $layoutBuilder,
        private EventDispatcherInterface $eventDispatcher
    ) {
        parent::__construct($simpleRequest, $appConfig, $layoutBuilder);
    }

    #[Injector]
    public function depends(EventDispatcherInterface $eventDispatcher): void
    {
        $this->eventDispatcher = $eventDispatcher;
    }

    /**
     * The simple handler method that returns a simple HTML response.
     *
     * @return static
     */
    public function act(SimpleRequestInterface $request): void
    {
//          $expression = new \Concept\Expression\Expression();

//         $expression->push('SELECT', 'column');
        
        
//         $prototype = $expression->prototype();
//         $prototype->push('FROM', 'table');

// echo "<hr>";
            //die((string)$expression);

        $this->getLayout()       
            ->with('pageTitle', 'Hello from Body')
            ->context('example-escaped-message', '<h1>Body example message!</h1>')
            ->with('something-raw', '<script>alert("something")</script><h2>Script should do alert</h2>')
            ->with('some_json', ['one' => 1, 'two' => 2, 'three' => 3])

            ->getPluginManager()
                ->register('example.div.red', fn($arg, $component) => "<div style='border: 1px solid red; padding: 10px; margin: 10px;'>Example Plugin Output with arg: " . $arg . "</div>")
                ->register('example.div.nested', fn($arg, $component) => "<div style='border: 1px solid green; padding: 10px; margin: 10px;'>" . $component($arg) . "</div>");

        // Example of raw response without layout
        // return $this
        //     ->status(StatusCodeInterface::STATUS_OK)
        //     ->header(HeaderUtilInterface::HEADER_CONTENT_TYPE, HeaderUtilInterface::CONTENT_TYPE_HTML)
        //     ->body('<html><body><h1>Simple hello world</h1></body></html>');

    }
}