use binary_search_704::Solution;

fn main() {
    let nums = vec![-1, 0, 3, 5, 9, 12];
    let target = 9;
    println!(
        "search({:?}, {}) = {}",
        nums,
        target,
        Solution::search(nums.clone(), target)
    );
}
