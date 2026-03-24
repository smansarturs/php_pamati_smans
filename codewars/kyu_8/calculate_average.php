<?php

function find_average($array): float {
    if (empty($array)) {
        return 0.0;
    } else {
        return array_sum($array) / count($array);
    }
}

var_dump(0.0, find_average([]));
var_dump(1.0, find_average([1, 1, 1]));
var_dump(2.0, find_average([1, 2, 3]));
var_dump(2.5, find_average([1, 2, 3, 4]));