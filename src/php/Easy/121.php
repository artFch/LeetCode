<?php
// 121. Best Time to Buy and Sell Stock
class Solution121 {
    /**
     * @param int[] $prices
     * @return int
     */
    function maxProfit($prices) {
        $n = count($prices);
        $buy = 0;
        $sell = 1;
        $maximum = 0;
        while ($sell < $n) {
            $profit = $prices[$sell] - $prices[$buy];
            if ($prices[$buy] < $prices[$sell]) {
                $maximum = max($profit, $maximum);
            } else {
                $buy = $sell;
            }
            $sell++;
        }
        return $maximum;
    }
}
