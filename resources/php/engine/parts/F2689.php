<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2689 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
do {
$t0 = ($l2 === $l1);
if ($t0) { break 1; }
$l3 = (\is_int($v64 = $l3 - $l2) ? $v64 : __sub64($l3, $l2));
$t1 = (($l3 ^ \PHP_INT_MIN) < (256 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$l1 = (\is_int($v64 = $l2 - $l1) ? $v64 : __sub64($l2, $l1));
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t2;
do {
do {
$t3 = !(($l3 ^ \PHP_INT_MIN) < (4503599627370496 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
$l2 = __divu64(((\is_int($v64 = $l2 * $l3) ? $v64 : __mul64($l2, $l3))), $l1);
break 2;
} while (false);
do {
$t4 = (((int)(($l2 === 0))) === 0);
if ($t4) { break 1; }
F46::run(1455049326, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = __add64((__divu64($l1, $l2)), 1);
$t5 = ($l2 === 0);
if ($t5) { break 3; }
$l2 = __divu64($l3, $l2);
} while (false);
$l3 = __shru64((((($l3 ^ \PHP_INT_MIN) < (1048607 ^ \PHP_INT_MIN))) ? $l3 : 1048607), 5);
$l2 = __add64((__add64($l2, ((($l2 >> 4) & 1152921504606846975)))), 8);
$l2 = ((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l3 : $l2;
$t6 = (($l2 ^ \PHP_INT_MIN) < (5 ^ \PHP_INT_MIN));
if ($t6) { break 1; }
F2186::run($l0, $l2);
} while (false);
return;
} while (false);
F46::run(1455049326, 29);
throw new \RuntimeException('wasm trap: unreachable');
}
}
