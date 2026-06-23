<?php
// 1672. Richest Customer Wealth
class Solution1672 {
    /**
     * @param int[][] $accounts
     * @return int
     */
    function maximumWealth($accounts) {
        $result = 0;
        foreach ($accounts as $customer) {
            $sum = array_sum($customer);
            if ($sum > $result) {
                $result = $sum;
            }
        }
        return $result;
    }
}
