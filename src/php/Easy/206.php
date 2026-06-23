<?php
// 206. Reverse Linked List

// Definition for singly-linked list.
class ListNode {
    public $val;
    public $next;
    function __construct($val = 0, $next = null) {
        $this->val = $val;
        $this->next = $next;
    }
}

class Solution206 {
    /**
     * @param ListNode|null $head
     * @return ListNode|null
     */
    function reverseList($head) {
        $prev = null;
        while ($head !== null) {
            $curr = $head;
            $head = $head->next;
            $curr->next = $prev;
            $prev = $curr;
        }
        return $prev;
    }
}
