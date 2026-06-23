<?php
// 104. Maximum Depth of Binary Tree

// Definition for a binary tree node.
class TreeNode {
    public $val;
    public $left;
    public $right;
    function __construct($val = 0, $left = null, $right = null) {
        $this->val = $val;
        $this->left = $left;
        $this->right = $right;
    }
}

class Solution104 {
    /**
     * @param TreeNode|null $root
     * @return int
     */
    function maxDepth($root) {
        if ($root === null) {
            return 0;
        }
        $depthLeft = $this->maxDepth($root->left);
        $depthRight = $this->maxDepth($root->right);
        return max($depthLeft, $depthRight) + 1;
    }
}
