<?php
    function calc_min_instructions(string $barCode)
    {
        $lenBarCode = strlen($barCode);

        for ($tryLen = 1; $tryLen < $lenBarCode; $tryLen++) {
            $pattern = substr($barCode, 0, $tryLen);
            $patternPos = 0;

            for ($i = $tryLen; $i < $lenBarCode; $i++) {
                if ($pattern[$patternPos] == '?') {
                    $pattern[$patternPos] = $barCode[$i];
                }

                if ($barCode[$i] != '?' && $pattern[$patternPos] != $barCode[$i]) {
                    break;
                }

                if (++$patternPos >= $tryLen) {
                    $patternPos = 0;
                }
            }

            if ($i == $lenBarCode) {
                break;
            }
        }

        return  $tryLen;
    }
?>