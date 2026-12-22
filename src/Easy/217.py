class Solution:
    def containsDuplicate(self, nums: List[int]) -> bool:
        set_nums = set(nums)  # a set cannot hold duplicate numbers
        return len(set_nums) != len(nums)
