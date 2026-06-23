<?php
// 70. Climbing Stairs
class Solution70 {
    /**
     * @param int $n
     * @return int
     */
    function climbStairs($n) {
        if ($n <= 2) {
            return $n;
        }
        $fib = array_fill(0, $n + 1, 0);
        $fib[0] = 1;
        $fib[1] = 1;
        for ($i = 2; $i <= $n; $i++) {
            $fib[$i] = $fib[$i - 1] + $fib[$i - 2];
        }
        return $fib[$n];
    }
}
