<?php
// 217. Contains Duplicate
class Solution217 {
    /**
     * @param int[] $nums
     * @return bool
     */
    function containsDuplicate($nums) {
        $unique = array_unique($nums);
        return count($unique) !== count($nums);
    }
}
