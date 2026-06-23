use two_sum_1::Solution;

fn main() {
    let nums = vec![2, 7, 11, 15];
    let target = 9;
    println!(
        "two_sum({:?}, {}) = {:?}",
        nums,
        target,
        Solution::two_sum(nums.clone(), target)
    );
}
