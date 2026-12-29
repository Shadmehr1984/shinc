<?php

namespace Shadmehr\Shinc\Exceptions;

class KeyLenIsGreaterThanTextLenException extends \Exception
{
	public function __construct()
	{
		Parent::__construct("key length is greater than text length");
	}
}

?>
