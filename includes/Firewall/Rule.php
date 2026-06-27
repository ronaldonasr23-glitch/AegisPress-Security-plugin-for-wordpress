<?php
namespace ASP\Firewall;

abstract class Rule
{
    abstract public function check();
    abstract public function get_name();
}
