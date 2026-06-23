<?php
// 1480. Running Sum of 1d Array
class Solution1480 {
    /**
     * @param int[] $nums
     * @return int[]
     */
    function runningSum($nums) {
        $result = [];
        $k = 0;
        foreach ($nums as $num) {
            $k += $num;
            $result[] = $k;
        }
        return $result;
    }
}
