<?php
/**
 * Lightweight test runner for the PHP LeetCode solutions.
 *
 * Usage:  php src/tests/run_tests.php
 * Exits with code 0 if all assertions pass, 1 otherwise.
 */

error_reporting(E_ALL);
ini_set('display_errors', '1');

$BASE = __DIR__ . '/../php';

require_once $BASE . '/Easy/70.php';
require_once $BASE . '/Easy/121.php';
require_once $BASE . '/Easy/217.php';
require_once $BASE . '/Easy/242.php';
require_once $BASE . '/Easy/283.php';
require_once $BASE . '/Easy/191.php';
require_once $BASE . '/Easy/202.php';
require_once $BASE . '/Easy/412.php';
require_once $BASE . '/Easy/392.php';
require_once $BASE . '/Easy/1672.php';
require_once $BASE . '/Easy/1480.php';
require_once $BASE . '/Easy/509.php';
require_once $BASE . '/Easy/704.php';
require_once $BASE . '/Easy/104.php';
require_once $BASE . '/Easy/206.php';
require_once $BASE . '/Medium/17.php';

$passed = 0;
$failed = 0;

function check($name, $expected, $actual) {
    global $passed, $failed;
    if ($expected === $actual) {
        $passed++;
        echo "  PASS: $name\n";
    } else {
        $failed++;
        echo "  FAIL: $name\n";
        echo "        expected: " . json_encode($expected) . "\n";
        echo "        actual:   " . json_encode($actual) . "\n";
    }
}

// Helpers for linked list
function buildList(array $vals) {
    $dummy = new ListNode(0);
    $tail = $dummy;
    foreach ($vals as $v) {
        $tail->next = new ListNode($v);
        $tail = $tail->next;
    }
    return $dummy->next;
}
function listToArray($head) {
    $out = [];
    while ($head !== null) {
        $out[] = $head->val;
        $head = $head->next;
    }
    return $out;
}

echo "70. Climbing Stairs\n";
$s = new Solution70();
check("n=2", 2, $s->climbStairs(2));
check("n=3", 3, $s->climbStairs(3));
check("n=5", 8, $s->climbStairs(5));

echo "121. Best Time to Buy and Sell Stock\n";
$s = new Solution121();
check("rising/falling", 5, $s->maxProfit([7,1,5,3,6,4]));
check("monotonic decreasing", 0, $s->maxProfit([7,6,4,3,1]));

echo "217. Contains Duplicate\n";
$s = new Solution217();
check("has dup", true, $s->containsDuplicate([1,2,3,1]));
check("no dup", false, $s->containsDuplicate([1,2,3,4]));

echo "242. Valid Anagram\n";
$s = new Solution242();
check("anagram", true, $s->isAnagram("anagram", "nagaram"));
check("not anagram", false, $s->isAnagram("rat", "car"));
check("different length", false, $s->isAnagram("a", "ab"));

echo "283. Move Zeroes\n";
$s = new Solution283();
check("mixed", [1,3,12,0,0], $s->moveZeroes([0,1,0,3,12]));
check("single zero", [0], $s->moveZeroes([0]));

echo "191. Number of 1 Bits\n";
$s = new Solution191();
check("11", 3, $s->hammingWeight(11));
check("128", 1, $s->hammingWeight(128));

echo "202. Happy Number\n";
$s = new Solution202();
check("19 happy", true, $s->isHappy(19));
check("2 not happy", false, $s->isHappy(2));

echo "412. Fizz Buzz\n";
$s = new Solution412();
check("n=15", ["1","2","Fizz","4","Buzz","Fizz","7","8","Fizz","Buzz","11","Fizz","13","14","FizzBuzz"], $s->fizzBuzz(15));

echo "392. Is Subsequence\n";
$s = new Solution392();
check("abc/ahbgdc", true, $s->isSubsequence("abc", "ahbgdc"));
check("axc/ahbgdc", false, $s->isSubsequence("axc", "ahbgdc"));
check("empty s", true, $s->isSubsequence("", "abc"));

echo "1672. Richest Customer Wealth\n";
$s = new Solution1672();
check("two customers", 6, $s->maximumWealth([[1,2,3],[3,2,1]]));
check("max second", 10, $s->maximumWealth([[1,5],[7,3],[3,5]]));

echo "1480. Running Sum\n";
$s = new Solution1480();
check("1,2,3,4", [1,3,6,10], $s->runningSum([1,2,3,4]));

echo "509. Fibonacci\n";
$s = new Solution509();
check("fib(2)", 1, $s->fib(2));
check("fib(10)", 55, $s->fib(10));

echo "704. Binary Search\n";
$s = new Solution704();
check("found", 4, $s->search([-1,0,3,5,9,12], 9));
check("not found", -1, $s->search([-1,0,3,5,9,12], 2));
check("first", 0, $s->search([5], 5));

echo "104. Maximum Depth of Binary Tree\n";
$s = new Solution104();
$root = new TreeNode(3, new TreeNode(9), new TreeNode(20, new TreeNode(15), new TreeNode(7)));
check("depth 3", 3, $s->maxDepth($root));
check("empty", 0, $s->maxDepth(null));

echo "206. Reverse Linked List\n";
$s = new Solution206();
check("1..5 reversed", [5,4,3,2,1], listToArray($s->reverseList(buildList([1,2,3,4,5]))));
check("empty", [], listToArray($s->reverseList(buildList([]))));

echo "17. Letter Combinations\n";
$s = new Solution17();
check("'23'", ["ad","ae","af","bd","be","bf","cd","ce","cf"], $s->letterCombinations("23"));
check("empty", [], $s->letterCombinations(""));

echo "\n----------------------------------------\n";
echo "Passed: $passed  Failed: $failed\n";

exit($failed === 0 ? 0 : 1);
