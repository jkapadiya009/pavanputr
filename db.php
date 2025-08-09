<?php
require 'vendor/autoload.php';
use Medoo\Medoo;

$config = require 'config.php';

$database = new Medoo($config);
?>
