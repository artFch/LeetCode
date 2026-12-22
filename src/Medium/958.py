# Definition for a binary tree node.
# class TreeNode:
#     def __init__(self, val=0, left=None, right=None):
#         self.val = val
#         self.left = left
#         self.right = right
class Solution:
    def isCompleteTree(self, root: Optional[TreeNode]) -> bool:
        if not root:
            return True

        queue = deque([root])
        found_gap = False

        while queue:
            node = queue.popleft()

            if found_gap and (node.left or node.right):
                return False

            if node.left:
                if found_gap and not node.right:
                    return False
                queue.append(node.left)
            else:
                found_gap = True

            if node.right:
                if found_gap:
                    return False
                queue.append(node.right)
            else:
                found_gap = True

            # Also check whether the next node in the queue has children
            if queue and not (node.left and node.right):
                next_node = queue[0]
                if next_node.left or next_node.right:
                    found_gap = True

        return True


# isCompleteTree takes root, the root of a binary tree of TreeNode objects.

# A queue is used to traverse all nodes of the tree.

# found_gap starts as False and tracks whether a missing node has been seen.

# Loop while the queue is not empty.

# Take the first node with pop(0) and check it against the completeness conditions.

# If there was already a gap and this node has a child, the tree is not complete.

# Enqueue the left child; after a gap, a left child without a right one means the tree is not complete.

# Enqueue the right child; a right child after a gap means the tree is not complete.

# A leaf after a gap is fine; keep traversing, more leaves may follow.

# If the node has both children, enqueue them.

# A node without children marks the first gap: set found_gap to True.

# The queue is empty and no rule was broken, so the tree is complete.
