<?php

namespace Concept\SimpleHttpExample\Classes;

class SomeDependencyService implements SomeDependencyServiceInterface
{
   
    
    public function __construct()
    {
        echo "<hr>Doing something from dependency!<hr>";
    }
}
