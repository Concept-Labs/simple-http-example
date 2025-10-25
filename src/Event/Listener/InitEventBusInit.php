<?php
namespace Concept\SimpleHttpExample\Event\Listener;


class InitEventBusInit extends \Concept\EventDispatcher\Listener\AbstractListener
{
    public function handle(object $event): void
    {
        //die('handled event');
    }
}