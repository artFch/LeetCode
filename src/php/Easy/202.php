<?php
// 202. Happy Number
class Solution202 {
    /**
     * @param int $n
     * @return bool
     */
    function isHappy($n) {
        $slow = $n;
        $fast = $n;
        do {
            $slow = $this->happy($slow);
            $fast = $this->happy($this->happy($fast));
        } while ($slow !== $fast);
        return $slow === 1;
    }

    private function happy($n) {
        $sum = 0;
        while ($n > 0) {
            $digit = $n % 10;
            $sum += $digit * $digit;
            $n = intdiv($n, 10);
        }
        return $sum;
    }
}
