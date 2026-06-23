//! LeetCode #1: Two Sum
//!
//! Given an array of integers `nums` and an integer `target`, return the
//! indices of the two numbers such that they add up to `target`.
//!
//! You may assume that each input has exactly one solution, and you may not
//! use the same element twice. The answer can be returned in any order.

use std::collections::HashMap;

/// Returns the indices of the two numbers in `nums` that sum to `target`.
///
/// Runs in O(n) time and O(n) space by remembering, for each value seen so
/// far, the index where it occurred. For every element we check whether its
/// complement (`target - num`) has already been recorded.
fn two_sum(nums: &[i32], target: i32) -> Option<(usize, usize)> {
    let mut seen: HashMap<i32, usize> = HashMap::with_capacity(nums.len());

    for (i, &num) in nums.iter().enumerate() {
        let complement = target - num;
        if let Some(&j) = seen.get(&complement) {
            return Some((j, i));
        }
        seen.insert(num, i);
    }

    None
}

fn main() {
    let cases: &[(&[i32], i32)] = &[
        (&[2, 7, 11, 15], 9),
        (&[3, 2, 4], 6),
        (&[3, 3], 6),
        (&[1, 2, 3], 7),
    ];

    for &(nums, target) in cases {
        match two_sum(nums, target) {
            Some((i, j)) => println!(
                "nums = {:?}, target = {} -> indices ({}, {}) => {} + {} = {}",
                nums, target, i, j, nums[i], nums[j], nums[i] + nums[j]
            ),
            None => println!("nums = {:?}, target = {} -> no solution", nums, target),
        }
    }
}

#[cfg(test)]
mod tests {
    use super::two_sum;

    #[test]
    fn finds_pair_in_order() {
        assert_eq!(two_sum(&[2, 7, 11, 15], 9), Some((0, 1)));
    }

    #[test]
    fn finds_pair_unordered_input() {
        assert_eq!(two_sum(&[3, 2, 4], 6), Some((1, 2)));
    }

    #[test]
    fn handles_duplicate_values() {
        assert_eq!(two_sum(&[3, 3], 6), Some((0, 1)));
    }

    #[test]
    fn returns_none_when_no_solution() {
        assert_eq!(two_sum(&[1, 2, 3], 7), None);
    }
}
