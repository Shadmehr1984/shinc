<?php

namespace Shadmehr\Shinc\Exceptions;

class KeyLenNotInValidRangeException extends \Exception
{
	public function __construct()
	{
		Parent::__construct("key length is not in valid range(3 to 30)");
	}
}

?>
