<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2738 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
do {
do {
$t0 = ($l2 !== 0);
if ($t0) { break 1; }
$l7 = (($l5 !== 0)) ? 4294967295 : 0;
break 2;
} while (false);
$l7 = 1;
$t1 = ($l5 === 0);
if ($t1) { break 1; }
do {
do {
do {
do {
do {
do {
$l8 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$t2 = !(($l8 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$l1 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$t3 = !(($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t3) { break 2; }
$t4 = __loadI64((($l0 + (((($l8 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = __sub64(($l2 << (6 & 63)), (__clz64($t4)));
$t5 = __loadI64((($l3 + (((($l1 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = __add64((__sub64(($l5 << (6 & 63)), (__clz64($t5)))), $l6);
$t6 = (($l9 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t6) { break 6; }
$t7 = (($l1 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t7) { break 7; }
$l9 = (($l6 >> 6) & 288230376151711743);
do {
$l10 = $l6 & 63;
$t8 = ($l10 !== 0);
if ($t8) { break 1; }
$l11 = ((((($l2 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$l12 = ($l3 + (($l11 - (((($l9 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = 0 - $l9) ? $v64 : __sub64(0, $l9));
$l3 = ($l0 + $l11) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l8 === -1);
if ($t9) { break 7; }
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t10;
$l5 = 0;
do {
$t11 = (($l8 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t11) { break 1; }
$t12 = !__ltu64(((\is_int($v64 = $l6 + $l8) ? $v64 : __add64($l6, $l8))), $l4);
if ($t12) { break 6; }
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t13;
$t14 = (($l2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t14) { break 9; }
} while (false);
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l12 = ($l12 + 4294967288) & 0xFFFFFFFF;
$t15 = (($l5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t15) { break 9; }
continue 1;
}
} while (false);
$l11 = ((($l2 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l12 = ((((($l11 - (((($l9 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = 0 - $l9) ? $v64 : __sub64(0, $l9));
$l14 = (\is_int($v64 = 64 - $l10) ? $v64 : __sub64(64, $l10));
$l3 = ((($l11 + $l0) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t16 = ($l2 === 0);
if ($t16) { break 6; }
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t17;
$l8 = 0;
do {
$l6 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$t18 = (($l6 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t18) { break 1; }
$l15 = (\is_int($v64 = $l6 + $l13) ? $v64 : __add64($l6, $l13));
$l8 = 0;
do {
$l2 = (\is_int($v64 = $l13 + $l2) ? $v64 : __add64($l13, $l2));
$t19 = !__ltu64(((\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1))), $l5);
if ($t19) { break 1; }
$t20 = __loadI64((($l12 + 8) & 0xFFFFFFFF));
$l8 = $t20 << ($l10 & 63);
} while (false);
do {
$t21 = ($l15 === 0);
if ($t21) { break 1; }
$t22 = !__ltu64(((\is_int($v64 = $l2 + -2) ? $v64 : __add64($l2, -2))), $l4);
if ($t22) { break 7; }
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = (__shru64($t23, $l14)) | $l8;
} while (false);
$t24 = (($l1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t24) { break 8; }
} while (false);
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
$l12 = ($l12 + 4294967288) & 0xFFFFFFFF;
$l2 = $l6;
$t25 = (($l8 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t25) { break 8; }
continue 1;
}
} while (false);
F48::run(1253396475, 26);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1253396475, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1253396475, 94);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1253396475, 169);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$s0 = 0;
return $s0;
} while (false);
$s0 = 255;
return $s0;
} while (false);
return $l7;
}
}
