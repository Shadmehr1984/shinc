<?php

namespace Shadmehr\Shinc;

require "vendor/autoload.php";

use Shadmehr\Shinc\Exceptions\InvalidArgsCountException;
use Shadmehr\Shinc\Exceptions\InvalidArgsValueException;
use Shadmehr\Shinc\Exceptions\KeyLenNotInValidRangeException;
use Shadmehr\Shinc\Exceptions\KeyLenIsGreaterThanTextLenException;
use Shadmehr\Shinc\Shinc\Shinc;

function validate_args($argc, $argv)
{
	if ($argc == 2 && $argv[1] == '-help') return;
	
	if ($argc != 7){
		throw new InvalidArgsCountException($argc);
	}
	
	$expected_argv = [
	1 => ['-op'],
	2 => ['enc', 'dec'],
	3 => ['-key'],
	5 => ['-text']
	];
	
	foreach($expected_argv as $index => $valid_values){
		if (! in_array($argv[$index], $valid_values)){
			throw new InvalidArgsValueException($index, $valid_values);
		}
	}
	
	$key_len = strlen($argv[4]);
	$text_len = strlen($argv[6]);
	
	if ($key_len >= $text_len){
		throw new KeyLenIsGreaterThanTextLenException();
	}
	
	if ($key_len < 3 || $key_len > 30){
		throw new KeyLenNotInValidRangeException();
	}
}

if ($argv[1] == '-help'){
	$result = "
usage: -op 'dec or enc' -key 'your key' -text 'actual text in single quote'
rules:
	-op is only 'dec' or 'enc'
	key must be lower than text
	key length is between 3 and 30
	enter the text and key in single quote, it maybe work without single quote but its best practice
	";
	echo $result;
	return;
}

try{
validate_args($argc, $argv);
} catch(\Exception $e){
	echo "\033[41m".$e->getMessage()."\033[m\n";
	return -1;
}

$op = $argv[2];
$key = $argv[4];
$text = $argv[6];

$result = null;
switch($op){
	case 'enc':
		$result = Shinc::enc($key, $text);
		break;
	case 'dec':
		$result = Shinc::dec($key, $text);
		break;
}

echo "'".$result."'";

?>
