//! LeetCode 1. Two Sum
//!
//! Given an array of integers `nums` and an integer `target`, return the
//! indices of the two numbers such that they add up to `target`.
//!
//! Each input has exactly one solution, and the same element may not be
//! used twice. The answer can be returned in any order.
//!
//! This implementation runs in O(n) time and O(n) space by keeping a hash
//! map from "value already seen" to "its index". For each element we check
//! whether its complement (`target - value`) was seen earlier.

use std::collections::HashMap;

pub struct Solution;

impl Solution {
    pub fn two_sum(nums: Vec<i32>, target: i32) -> Vec<i32> {
        let mut seen: HashMap<i32, i32> = HashMap::with_capacity(nums.len());
        for (i, &value) in nums.iter().enumerate() {
            let complement = target - value;
            if let Some(&j) = seen.get(&complement) {
                return vec![j, i as i32];
            }
            seen.insert(value, i as i32);
        }
        // Per problem constraints exactly one solution always exists, so this
        // is only reached for malformed input.
        Vec::new()
    }
}

#[cfg(test)]
mod tests {
    use super::Solution;

    /// Normalize an answer so order does not matter when comparing.
    fn sorted(mut v: Vec<i32>) -> Vec<i32> {
        v.sort_unstable();
        v
    }

    #[test]
    fn example_1() {
        // nums = [2,7,11,15], target = 9 -> indices of 2 and 7
        assert_eq!(sorted(Solution::two_sum(vec![2, 7, 11, 15], 9)), vec![0, 1]);
    }

    #[test]
    fn example_2() {
        // nums = [3,2,4], target = 6 -> indices of 2 and 4
        assert_eq!(sorted(Solution::two_sum(vec![3, 2, 4], 6)), vec![1, 2]);
    }

    #[test]
    fn example_3() {
        // nums = [3,3], target = 6 -> the two 3s
        assert_eq!(sorted(Solution::two_sum(vec![3, 3], 6)), vec![0, 1]);
    }

    #[test]
    fn handles_negative_numbers() {
        // nums = [-3, 4, 3, 90], target = 0 -> -3 and 3
        assert_eq!(sorted(Solution::two_sum(vec![-3, 4, 3, 90], 0)), vec![0, 2]);
    }

    #[test]
    fn uses_first_valid_pair() {
        // nums = [0, 4, 3, 0], target = 0 -> the two zeros at indices 0 and 3
        assert_eq!(sorted(Solution::two_sum(vec![0, 4, 3, 0], 0)), vec![0, 3]);
    }
}
