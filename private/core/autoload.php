<?php

require "config.php";
require "functions.php";
require "database.php";
require "controller.php";
require "model.php";
require "app.php";

spl_autoload_register(function($class_name) {
    // Load models first
    if (file_exists("../private/models/" . ucfirst($class_name) . ".php")) {
        require "../private/models/" . ucfirst($class_name) . ".php";
    }
    // Load controllers second
    elseif (file_exists("../private/controllers/" . ucfirst($class_name) .
            ".php")) {
        require "../private/controllers/" . ucfirst($class_name) . ".php";
    }
});
