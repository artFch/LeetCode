<?php
// 242. Valid Anagram
class Solution242 {
    /**
     * @param string $s
     * @param string $t
     * @return bool
     */
    function isAnagram($s, $t) {
        if (strlen($s) !== strlen($t)) {
            return false;
        }
        $counts = [];
        $len = strlen($s);
        for ($i = 0; $i < $len; $i++) {
            $c = $s[$i];
            $counts[$c] = ($counts[$c] ?? 0) + 1;
        }
        for ($j = 0; $j < $len; $j++) {
            $c = $t[$j];
            if (!isset($counts[$c])) {
                return false;
            }
            $counts[$c]--;
        }
        foreach ($counts as $value) {
            if ($value !== 0) {
                return false;
            }
        }
        return true;
    }
}
