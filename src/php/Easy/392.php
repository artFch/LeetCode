<?php
// 392. Is Subsequence
class Solution392 {
    /**
     * @param string $s
     * @param string $t
     * @return bool
     */
    function isSubsequence($s, $t) {
        $sLen = strlen($s);
        $tLen = strlen($t);
        if ($sLen > $tLen) {
            return false;
        }
        if ($sLen === 0) {
            return true;
        }
        $g = 0;
        for ($i = 0; $i < $tLen; $i++) {
            if ($g <= $sLen - 1) {
                if ($s[$g] === $t[$i]) {
                    $g++;
                }
            }
        }
        return $g === $sLen;
    }
}
