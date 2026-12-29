<?php

namespace Shadmehr\Shinc\Shinc;

class Shinc{
	private const SH = 8;
	private const MIN_VALID_ASCII = 32;
	private const MAX_VALID_ASCII = 126;
	
	public static function enc($key, $text): string
	{
			$key_codes = array_map(fn($n) => ord($n), str_split($key));
			
			$text_codes = array_map(fn($n) => ord($n), str_split($text));
			$original_text_size = sizeof($text_codes);
			
			//manipulate chars ascii
			foreach($key_codes as $key_index => $key_code){
				$first_handle = $key_code % static::SH;
				$second_handle_index = ($key_code * static::SH) % $original_text_size;
				$second_handle = $text_codes[$second_handle_index] % static::SH;
				foreach($text_codes as $text_index => $text_code){
					if ($text_index == $second_handle_index){
						continue;
					}
					$diff = ($first_handle * sizeof($key_codes)) - $second_handle;
					
					$text_codes[$text_index] = $text_code + $diff;
				}
				//key special random swap
				for($i = 0; $i < static::SH; $i++){
					$first_index = round(($key_code * $i) * static::SH) % $original_text_size;
					$second_index = round(($key_code * $i) / static::SH) % $original_text_size;
					
					$temp = $text_codes[$first_index];
					$text_codes[$first_index] = $text_codes[$second_index];
					$text_codes[$second_index] = $temp;
				}
				
			}
			//make codes normal in ascii
			$handle = static::MAX_VALID_ASCII - static::MIN_VALID_ASCII + 1;
			for($i = 0; $i < $original_text_size; $i++){
				$text_codes[] = ($text_codes[$i] % $handle) + static::MIN_VALID_ASCII;
				$text_codes[$i] = floor($text_codes[$i] / $handle) + static::MIN_VALID_ASCII;
			}
			
			//finall random swap
			$text_codes_size = sizeof($text_codes);
			foreach($key_codes as $key_code){
				foreach($text_codes as $text_index => $text_code){
					$first_index = $text_index;
					$second_index = ($key_code * static::SH + ($text_index + static::SH) * static::SH) % $text_codes_size;
					
					if ($first_index != $second_index){
						$temp = $text_codes[$first_index];
						$text_codes[$first_index] = $text_codes[$second_index];
						$text_codes[$second_index] = $temp;
					}
				}
			}
			
			$text = implode('', array_map(fn($n) => chr($n), $text_codes));
			
			return $text;
	}
	
	public static function dec($key, $text): string
	{
		$key_codes = array_map(fn($n) => ord($n), str_split($key));
		
		$text_codes = array_map(fn($n) => ord($n), str_split($text));
		$text_codes_size = sizeof($text_codes);
		
		//reverse finall random swap
		foreach(array_reverse($key_codes) as $key_code){
				foreach(array_reverse($text_codes, true) as $text_index => $text_code){
					$first_index = $text_index;
					$second_index = ($key_code * static::SH + ($text_index + static::SH) * static::SH) % $text_codes_size;
					
					if ($first_index != $second_index){
						$temp = $text_codes[$first_index];
						$text_codes[$first_index] = $text_codes[$second_index];
						$text_codes[$second_index] = $temp;
					}
				}
			}
		
		//denormal ascii codes
		$original_text_size = sizeof($text_codes) / 2;
		
		$handle = static::MAX_VALID_ASCII - static::MIN_VALID_ASCII + 1;
		for($i = 0; $i < $original_text_size; $i++){
			$remainder = $text_codes[$i + $original_text_size] - static::MIN_VALID_ASCII;
			$quotient  = $text_codes[$i] - static::MIN_VALID_ASCII;
			$text_codes[$i] = $handle * $quotient + $remainder;
		}
		
		$text_codes = array_slice($text_codes, 0, $original_text_size);
		
		//reverse chars ascii manipulate
		foreach(array_reverse($key_codes) as $key_code){
			//reverse key special random swap
				for($i = static::SH - 1; $i >= 0; $i--){
					$first_index = round(($key_code * $i) * static::SH) % $original_text_size;
					$second_index = round(($key_code * $i) / static::SH) % $original_text_size;
					
					$temp = $text_codes[$first_index];
					$text_codes[$first_index] = $text_codes[$second_index];
					$text_codes[$second_index] = $temp;
				}
			
			$first_handle = $key_code % static::SH;
			$second_handle_index = ($key_code * static::SH) % $original_text_size;
			$second_handle = $text_codes[$second_handle_index] % static::SH;
			foreach(array_reverse($text_codes, true) as $text_index => $text_code){
				if ($text_index == $second_handle_index){
					continue;
				}
				$diff = ($first_handle * sizeof($key_codes)) - $second_handle;
				
				$text_codes[$text_index] = $text_code - $diff;
			}
		}
		
		$text = implode('', array_map(fn($n) => chr($n), $text_codes));
		
		return $text;
	}
}

?>
