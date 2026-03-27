<?php

namespace App\Services;

class StringService
{
    public function compress(string $input): string
    {
        $freq = [];

        for($i = 0; $i < strlen($input); $i++) {
            $char = $input[$i];

            if (!isset($freq[$char])) {
                $freq[$char] = 0;
            }

            $freq[$char]++;
        }

        ksort($freq);

        $result = '';

        foreach ($freq as $char => $count) {
            $result .= $char . ($count > 1 ? $count : '');
        }

        return $result;
    }
}