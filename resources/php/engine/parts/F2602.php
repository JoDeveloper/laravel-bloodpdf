<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2602 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = 2;
do {
$l6 = ((($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))) ? $l3 : $l1;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
$t1 = !(($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
do {
$l7 = (\is_int($v64 = $l6 - $l3) ? $v64 : __sub64($l6, $l3));
$t2 = ((1 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$s0 = ($l4 & 255) ? 1 : 2;
return $s0;
} while (false);
do {
$t3 = __loadI328U((((($l0 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF));
$l8 = $t3;
$t4 = ($l8 === 117);
if ($t4) { break 1; }
__storeI64($l2, (\is_int($v64 = $l3 + 2) ? $v64 : __add64($l3, 2)));
$l1 = 42949672960;
do {
do {
do {
do {
do {
do {
do {
do {
$t5 = ($l8 + 4294967186) & 0xFFFFFFFF;
if ($t5 === 0) { break 7; } elseif ($t5 === 1) { break 2; } elseif ($t5 === 2) { break 2; } elseif ($t5 === 3) { break 2; } elseif ($t5 === 4) { break 5; } elseif ($t5 === 5) { break 2; } elseif ($t5 === 6) { break 6; } else { break 1; }
} while (false);
do {
$t6 = ($l8 + 4294967198) & 0xFFFFFFFF;
if ($t6 === 0) { break 4; } elseif ($t6 === 1) { break 2; } elseif ($t6 === 2) { break 2; } elseif ($t6 === 3) { break 2; } elseif ($t6 === 4) { break 3; } else { break 1; }
} while (false);
do {
$t7 = ($l8 === 34);
if ($t7) { break 1; }
$t8 = ($l8 === 92);
if ($t8) { break 1; }
$t9 = ($l8 !== 47);
if ($t9) { break 2; }
} while (false);
$l1 = $l8;
$l3 = 0;
break 7;
} while (false);
$l1 = 2;
break 5;
} while (false);
$l1 = 51539607552;
break 4;
} while (false);
$l1 = 34359738368;
break 3;
} while (false);
$l1 = 55834574848;
break 2;
} while (false);
$l1 = 38654705664;
} while (false);
$l3 = $l1 & 2;
$l1 = (($l1 >> 32) & 4294967295);
} while (false);
$s0 = ($l1 << (32 & 63)) | $l3;
return $s0;
} while (false);
do {
$t10 = ((5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t10) { break 1; }
$t11 = (($l4 & 255) === 0);
if ($t11) { break 2; }
$t12 = F2603::run($l0, $l1, (\is_int($v64 = $l3 + 2) ? $v64 : __add64($l3, 2)), $l6);
$s0 = $t12;
return $s0;
} while (false);
$l5 = 2;
$t13 = F2604::run($l0, $l1, (\is_int($v64 = $l3 + 2) ? $v64 : __add64($l3, 2)));
$l4 = $t13;
$t14 = ($l4 === 4294967295);
if ($t14) { break 1; }
$l7 = (\is_int($v64 = $l3 + 6) ? $v64 : __add64($l3, 6));
__storeI64($l2, $l7);
do {
$t15 = ((($l4 + 4294909952) & 0xFFFFFFFF) > 4294965247);
if ($t15) { break 1; }
$s0 = $l4 << (32 & 63);
return $s0;
} while (false);
$l5 = 281462091808768;
$t16 = ($l4 > 56319);
if ($t16) { break 1; }
$t17 = __ltu64(((\is_int($v64 = $l6 - $l7) ? $v64 : __sub64($l6, $l7))), 6);
if ($t17) { break 1; }
$l8 = ($l0 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$t19 = ($t18 !== 92);
if ($t19) { break 1; }
$t20 = __loadI328U((($l8 + 1) & 0xFFFFFFFF));
$t21 = ($t20 !== 117);
if ($t21) { break 1; }
$t22 = F2604::run($l0, $l1, (\is_int($v64 = $l3 + 8) ? $v64 : __add64($l3, 8)));
$l0 = $t22;
$t23 = ((($l0 + 4294909952) & 0xFFFFFFFF) < 4294966272);
if ($t23) { break 1; }
__storeI64($l2, (\is_int($v64 = $l3 + 12) ? $v64 : __add64($l3, 12)));
$l5 = ((((((($l4 << (10 & 31)) & 0xFFFFFFFF) + $l0) & 0xFFFFFFFF) + 4238353408) & 0xFFFFFFFF)) << (32 & 63);
} while (false);
return $l5;
}
}
