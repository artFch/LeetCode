<?php
// 191. Number of 1 Bits
class Solution191 {
    /**
     * @param int $n
     * @return int
     */
    function hammingWeight($n) {
        $count = 0;
        while ($n) {
            if ($n & 1) {
                $count++;
            }
            $n = $n >> 1;
        }
        return $count;
    }
}
