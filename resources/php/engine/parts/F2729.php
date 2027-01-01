<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2729 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0.0;
$l3 = 0;
$l4 = 0;
$l2 = __u64tof($l0);
do {
do {
$l3 = (int)(((9007199254740992 ^ \PHP_INT_MIN) < ($l0 ^ \PHP_INT_MIN)));
$t0 = $l3;
if ($t0) { break 1; }
$t1 = __ltu64(((\is_int($v64 = $l1 + 22) ? $v64 : __add64($l1, 22))), 45);
if ($t1) { break 2; }
} while (false);
do {
do {
do {
do {
$t2 = $l3;
if ($t2) { break 1; }
$t3 = __ltu64(((\is_int($v64 = $l1 + -23) ? $v64 : __add64($l1, -23))), 15);
if ($t3) { break 2; }
} while (false);
$t4 = ($l1 >= 0);
if ($t4) { break 2; }
$l1 = (\is_int($v64 = 0 - $l1) ? $v64 : __sub64(0, $l1));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t5 = ($l1 < 23);
if ($t5) { break 1; }
$t6 = ($l2 > (0.0));
if ($t6) { break 2; }
} while (false);
$l1 = (($l1 < 22)) ? $l1 : 22;
$t7 = !((22 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t7) { break 3; }
F48::run(1763545609, 125);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = __fdiv($l2, (1.0E+22));
$l1 = (\is_int($v64 = $l1 + -22) ? $v64 : __add64($l1, -22));
continue 1;
}
} while (false);
$t8 = __loadF64((((((($l1 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 1288128) & 0xFFFFFFFF));
$s0 = __fdiv($l2, $t8);
return $s0;
} while (false);
$t9 = __loadF64((((((($l1 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 1287952) & 0xFFFFFFFF));
$l4 = __sat_u64($t9);
$t10 = ($l4 === 0);
if ($t10) { break 2; }
$t11 = __ltu64((__divu64(9007199254740992, $l4)), $l0);
if ($t11) { break 1; }
$s0 = (__u64tof(((\is_int($v64 = $l4 * $l0) ? $v64 : __mul64($l4, $l0))))) * (1.0E+22);
return $s0;
} while (false);
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t12 = ($l1 < 23);
if ($t12) { break 2; }
do {
$t13 = ((((int)(($l2 > (INF)))) | ((int)(($l2 < (INF))))) !== 1);
if ($t13) { break 1; }
$l2 = $l2 * (1.0E+22);
$l1 = (\is_int($v64 = $l1 + -22) ? $v64 : __add64($l1, -22));
continue 2;
} while (false);
break;
}
$l3 = 22;
break 2;
} while (false);
$l3 = ($l1 & 0xFFFFFFFF);
} while (false);
$t14 = __loadF64((((($l3 << (3 & 31)) & 0xFFFFFFFF) + 1288128) & 0xFFFFFFFF));
$s0 = $l2 * $t14;
return $s0;
} while (false);
F46::run(1763545609, 48);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = ($l1 & 0xFFFFFFFF);
do {
$t15 = ($l1 < 0);
if ($t15) { break 1; }
$t16 = __loadF64((((($l3 << (3 & 31)) & 0xFFFFFFFF) + 1288128) & 0xFFFFFFFF));
$s0 = $t16 * $l2;
return $s0;
} while (false);
$t17 = __loadF64(((1288128 - (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
return __fdiv($l2, $t17);
}
}
