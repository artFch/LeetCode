//! LeetCode 704. Binary Search
//!
//! Given a sorted (ascending) array of integers `nums` and an integer
//! `target`, return the index of `target` if it is in `nums`, otherwise
//! return -1. Runs in O(log n) time.

pub struct Solution;

impl Solution {
    pub fn search(nums: Vec<i32>, target: i32) -> i32 {
        let mut left: usize = 0;
        let mut right: usize = nums.len();
        while left < right {
            let mid = left + (right - left) / 2;
            if nums[mid] == target {
                return mid as i32;
            } else if nums[mid] < target {
                left = mid + 1;
            } else {
                right = mid;
            }
        }
        -1
    }
}

#[cfg(test)]
mod tests {
    use super::Solution;

    #[test]
    fn finds_target_in_middle() {
        // LeetCode example 1: nums = [-1,0,3,5,9,12], target = 9 -> 4
        assert_eq!(Solution::search(vec![-1, 0, 3, 5, 9, 12], 9), 4);
    }

    #[test]
    fn returns_minus_one_when_absent() {
        // LeetCode example 2: nums = [-1,0,3,5,9,12], target = 2 -> -1
        assert_eq!(Solution::search(vec![-1, 0, 3, 5, 9, 12], 2), -1);
    }

    #[test]
    fn finds_first_element() {
        assert_eq!(Solution::search(vec![-1, 0, 3, 5, 9, 12], -1), 0);
    }

    #[test]
    fn finds_last_element() {
        assert_eq!(Solution::search(vec![-1, 0, 3, 5, 9, 12], 12), 5);
    }

    #[test]
    fn single_element_match() {
        assert_eq!(Solution::search(vec![5], 5), 0);
    }

    #[test]
    fn single_element_no_match() {
        assert_eq!(Solution::search(vec![5], -3), -1);
    }

    #[test]
    fn empty_array() {
        assert_eq!(Solution::search(vec![], 1), -1);
    }

    #[test]
    fn target_smaller_than_all() {
        assert_eq!(Solution::search(vec![2, 4, 6, 8], 1), -1);
    }

    #[test]
    fn target_larger_than_all() {
        assert_eq!(Solution::search(vec![2, 4, 6, 8], 100), -1);
    }
}
