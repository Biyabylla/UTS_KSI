<?php

function triDec($text)
{
    $text = str_replace(
        ['@','!','#','~','*','^','&','?','<','>'],
        ['a','i','u','e','o','A','I','U','E','O'],
        $text
    );
    $hasil = "";
    for ($i = 0; $i < strlen($text); $i++) {
        $char = $text[$i];
        if (ctype_lower($char)) {
            $char = chr(((ord($char) - ord('a') - 7 + 26) % 26) + ord('a'));
        } 
        elseif (ctype_upper($char)) {
            $char = chr(((ord($char) - ord('A') - 7 + 26) % 26) + ord('A'));
        }
        $hasil .= $char;
    }
    return strrev($hasil);
}
?>