<?php

/**
 * no updates
 */
class Modules extends Controller
{
    private $module;

    public function __construct() {

        $this->module = new Module();

    }

    public function getModules() {

        return $this->module->getAllModules();

    }
}
