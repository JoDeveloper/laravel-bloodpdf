<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2612 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
do {
$t0 = !(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$t1 = __loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l6 = ($t1 + 4294967248) & 0xFFFFFFFF;
$l7 = $l6 & 255;
$t2 = ($l7 > 9);
if ($t2) { break 1; }
do {
do {
$t3 = $l7;
if ($t3) { break 1; }
$l8 = 0;
$l5 = 0;
$l9 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$t4 = F2609::run($l0, $l1, $l9);
$t5 = $t4 & 1;
if ($t5) { break 2; }
break 3;
} while (false);
__storeI64($l4 + 8, $l6 & 255);
do {
$t6 = F2606::run($l0, $l1, $l2, ($l4 + 8) & 0xFFFFFFFF);
$l9 = $t6;
$t7 = ($l9 !== ((\is_int($v64 = $l2 + 19) ? $v64 : __add64($l2, 19))));
if ($t7) { break 1; }
$t8 = !(($l9 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
$t9 = __loadI328U((($l0 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l7 = ($t9 + 4294967248) & 0xFFFFFFFF;
$t10 = (($l7 & 255) > 9);
if ($t10) { break 1; }
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t11;
$l8 = $l7 & 255;
$t12 = __ltu64((__divu64(($l8 ^ -1), 10)), $l2);
if ($t12) { break 3; }
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
$t13 = F2609::run($l0, $l1, $l9);
$t14 = (($t13 & 1) === 0);
if ($t14) { break 3; }
$l8 = __add64(((\is_int($v64 = $l2 * 10) ? $v64 : __mul64($l2, 10))), $l8);
break 2;
} while (false);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t15;
$t16 = F2609::run($l0, $l1, $l9);
$t17 = (($t16 & 1) === 0);
if ($t17) { break 2; }
} while (false);
__storeI64($l3, $l8);
$l5 = $l9;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
return $l5;
}
}
