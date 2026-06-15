<?php 
if (!function_exists('str_ends_with')) {
    function str_ends_with($haystack, $needle)
    {
        if ($needle === '') {
            return true;
        }

        return substr($haystack, -strlen($needle)) === $needle;
    }
}


function flattenArray(array $array, string $prefix = ''): array
{
    $result = [];

    foreach ($array as $key => $value) {
        $newKey = $prefix === ''
            ? $key
            : $prefix . '_' . $key;

        if (is_array($value)) {
            $result += flattenArray($value, $newKey);
        } else {
            $result[$newKey] = $value;
        }
    }

    return $result;
}

// function mask($val, $mask)
// {
//  $maskared = '';
//  $k = 0;
//  for($i = 0; $i<=strlen($mask)-1; $i++){
//  	if($mask[$i] == '#'){
// 		 if(isset($val[$k]))
// 		 	$maskared .= $val[$k++];
// 		 }else{
// 			 if(isset($mask[$i]))
// 				 $maskared .= $mask[$i];
// 		 }
// 	 }
// 	 return $maskared;
//  }