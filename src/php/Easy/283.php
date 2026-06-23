<?php
// 283. Move Zeroes
class Solution283 {
    /**
     * Modifies $nums in place and returns it.
     * @param int[] $nums
     * @return int[]
     */
    function moveZeroes($nums) {
        $j = 0;
        $n = count($nums);
        for ($i = 0; $i < $n; $i++) {
            if ($nums[$i] !== 0) {
                $tmp = $nums[$i];
                $nums[$i] = $nums[$j];
                $nums[$j] = $tmp;
                $j++;
            }
        }
        return $nums;
    }
}
