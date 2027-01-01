<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1675 {
public static function run($l0, $l1) {
$l2 = 0.0;
$l3 = 0;
$l4 = 0.0;
$l5 = 0;
$l6 = 0;
do {
$l2 = \abs($l1);
$l3 = \unpack('q', \pack('e', $l2))[1];
$t0 = __ltu64(9218868437227405310, ((\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1))));
if ($t0) { break 1; }
$l4 = \abs($l0);
$l5 = \unpack('q', \pack('e', $l4))[1];
$t1 = __ltu64(9218868437227405311, $l5);
if ($t1) { break 1; }
$l6 = \unpack('q', \pack('e', $l0))[1];
do {
$t2 = ((\unpack('q', \pack('e', $l1))[1]) < 0);
if ($t2) { break 1; }
do {
do {
$t3 = __ltu64(4611686018427387903, ((__add64($l3, -2305843009213693952)) | (__add64($l5, -2305843009213693952))));
if ($t3) { break 1; }
$t4 = F2753::run($l1, $l4);
$l1 = $t4;
break 2;
} while (false);
$t5 = F2754::run($l3, $l5);
$l1 = $t5;
} while (false);
$s0 = \unpack('e', \pack('q', (($l6 & (PHP_INT_MIN)) | (\unpack('q', \pack('e', $l1))[1]))))[1];
return $s0;
} while (false);
do {
do {
$t6 = !(($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t6) { break 1; }
$t7 = F2755::run(__fdiv($l2, $l4));
$l1 = ($t7 + (6.123233995736766E-17)) + (1.5707963267948966);
break 2;
} while (false);
$t8 = F2755::run(__fdiv($l4, $l2));
$l1 = (3.141592653589793) - ($t8 + (-1.2246467991473532E-16));
} while (false);
$s0 = \unpack('e', \pack('q', (($l6 & (PHP_INT_MIN)) | (\unpack('q', \pack('e', $l1))[1]))))[1];
return $s0;
} while (false);
$t9 = F2756::run($l0, $l1);
return $t9;
}
}
