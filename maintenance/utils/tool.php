<?php

/**
 * 拼接列名
 * 
 * @param mixed $sqllist
 * @return string
 */
function sqlConcatenation($sqllist) {
    $str = '';
    foreach ($sqllist as $key => $sqltype) {
        $str .= $key . ' ' . $sqltype . ', ';
    }
    return rtrim($str, ', ');
}