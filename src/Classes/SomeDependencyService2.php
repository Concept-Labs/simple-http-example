<?php

namespace Concept\SimpleHttpExample\Classes;

class SomeDependencyService2 implements SomeDependencyServiceInterface
{
   
    
    public function __construct()
    {
        echo "<hr>Doing something from dependency 22222222222!<hr>";
    }
}
