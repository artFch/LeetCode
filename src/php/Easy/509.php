<?php
// 509. Fibonacci Number
class Solution509 {
    /**
     * @param int $n
     * @return int
     */
    function fib($n) {
        if ($n <= 1) {
            return $n;
        }
        $fib = array_fill(0, $n + 1, 0);
        $fib[0] = 0;
        $fib[1] = 1;
        for ($i = 2; $i <= $n; $i++) {
            $fib[$i] = $fib[$i - 1] + $fib[$i - 2];
        }
        return $fib[$n];
    }
}
