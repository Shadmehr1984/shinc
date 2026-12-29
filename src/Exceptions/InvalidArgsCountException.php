<?php

namespace Shadmehr\Shinc\Exceptions;

class InvalidArgsCountException extends \Exception
{
	public function __construct($argc){
		Parent::__construct("invalid args count, count:".($argc - 1));
	}
}

?>
