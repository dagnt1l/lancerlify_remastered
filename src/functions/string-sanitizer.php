<?php

// String sanitizer
function stringSanitizer($string)
{
    $string = preg_replace('/\x00|<[^>]*>?/', '', $string);
    return $string;
}
