<?php

namespace Concept\SimpleHttpExample\Classes;

use Concept\Singularity\Contract\Initialization\InjectableInterface;
use Concept\Singularity\Plugin\Attribute\Injector;

class SomeService implements InjectableInterface
{
    public function __construct(private int $arg1, private \Concept\SimpleHttpExample\Classes\SomeDependencyServiceInterface $arg2) {
        print_r($arg2);
        echo sprintf("<hr>SomeService instantiated with arg1=%s and arg2=%s<hr>", $arg1, $arg2::class);
    }
    #[Injector]
    public function injectorhere()
    {
        echo "<hr>Injector here<hr>";
    }
    public function doSomething(): string
    {
        return "Doing something!";
    }
}
