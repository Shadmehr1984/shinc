<?php

namespace Shadmehr\Shinc\Exceptions;

class InvalidArgsValueException extends \Exception
{
	public function __construct($index, $expected_values){
		Parent::__construct("invalid arg value for position ".$index.", expected values:".implode(',', $expected_values));
	}
}

?>
