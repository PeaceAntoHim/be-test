<?php

namespace App\Services;

class SortService
{
    public function sort(array $arr): array
    {
        $n = count($arr);

        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n - $i -1; $j++) {
                if ($arr[$j] > $arr[$j + 1]) {
                    $temp = $arr[$j];
                    $arr[$j] = $arr[$j + 1];
                    $arr[$j + 1] = $temp;
                }
            }
        }
        return $arr;
    }
}