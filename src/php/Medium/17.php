<?php
// 17. Letter Combinations of a Phone Number
class Solution17 {
    /**
     * @param string $digits
     * @return string[]
     */
    function letterCombinations($digits) {
        if ($digits === "" || strpos($digits, "0") !== false || strpos($digits, "1") !== false) {
            return [];
        }
        $map = [
            "2" => ["a", "b", "c"],
            "3" => ["d", "e", "f"],
            "4" => ["g", "h", "i"],
            "5" => ["j", "k", "l"],
            "6" => ["m", "n", "o"],
            "7" => ["p", "q", "r", "s"],
            "8" => ["t", "u", "v"],
            "9" => ["w", "x", "y", "z"],
        ];
        $output = $map[$digits[0]];
        $len = strlen($digits);
        for ($i = 1; $i < $len; $i++) {
            $next = [];
            foreach ($output as $prefix) {
                foreach ($map[$digits[$i]] as $letter) {
                    $next[] = $prefix . $letter;
                }
            }
            $output = $next;
        }
        return $output;
    }
}
