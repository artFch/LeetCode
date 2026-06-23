<?php
// 704. Binary Search
class Solution704 {
    /**
     * @param int[] $nums  (sorted ascending)
     * @param int $target
     * @return int  index of target, or -1 if not found
     */
    function search($nums, $target) {
        $left = 0;
        $right = count($nums) - 1;
        while ($left <= $right) {
            $mid = intdiv($left + $right, 2);
            if ($nums[$mid] === $target) {
                return $mid;
            } elseif ($target > $nums[$mid]) {
                $left = $mid + 1;
            } else {
                $right = $mid - 1;
            }
        }
        return -1;
    }
}
