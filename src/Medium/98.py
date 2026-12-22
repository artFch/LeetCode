# Definition for a binary tree node.
# class TreeNode:
#     def __init__(self, val=0, left=None, right=None):
#         self.val = val
#         self.left = left
#         self.right = right
class Solution:
    def isValidBST(self, root: Optional[TreeNode]) -> bool:
        INF = sys.maxsize

        def is_bst(node, min_value, max_value):
            # Is the tree empty?
            if node is None:
                return True

            # Is the root value within the allowed range?
            if node.val < min_value or node.val > max_value:
                return False

            # Check the left subtree: all values must be smaller than the root
            if not is_bst(node.left, min_value, node.val - 1):
                return False

            # Check the right subtree: all values must be larger than the root
            if not is_bst(node.right, node.val + 1, max_value):
                return False

            # All conditions hold: this is a binary search tree
            return True
        return is_bst(node=root, min_value=-INF, max_value=INF)
