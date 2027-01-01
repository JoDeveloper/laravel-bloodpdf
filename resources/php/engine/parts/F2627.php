<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2627 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l3 : $l2;
$t0 = F2702::run($l1, $l2, $l5);
$l3 = $t0;
F97::run(($l4 + 24) & 0xFFFFFFFF, (\is_int($v64 = $l2 + 16) ? $v64 : __add64($l2, 16)));
do {
do {
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$t2 = (($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t2) { break 2; }
F212::run(($l4 + 24) & 0xFFFFFFFF, $l1, $l3);
} while (false);
F187::run(($l4 + 24) & 0xFFFFFFFF, 1276640);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$l3 = ((($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l5 : $l3;
$l6 = 64;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
do {
$t3 = !(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
$t4 = F2705::run($l1, $l2, $l3);
$l5 = $t4;
$t5 = ($l2 !== $l5);
if ($t5) { break 2; }
F212::run(($l4 + 24) & 0xFFFFFFFF, ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l2 - $l3) ? $v64 : __sub64($l2, $l3)));
} while (false);
$l2 = 0;
if (($addr = $l4 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t6;
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t7;
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t8;
$t9 = ($l5 === 0);
if ($t9) { break 2; }
$l2 = $l3;
$l1 = $l7;
break 3;
} while (false);
$l8 = (__ltu64($l6, ((\is_int($v64 = $l2 - $l5) ? $v64 : __sub64($l2, $l5))))) ? ((\is_int($v64 = $l5 + $l6) ? $v64 : __add64($l5, $l6))) : $l2;
$t10 = (($l8 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t10) { break 3; }
$t11 = (($l2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t11) { break 3; }
$l7 = ($l1 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l8 - $l5) ? $v64 : __sub64($l8, $l5));
F2598::run(($l4 + 8) & 0xFFFFFFFF, $l7, $l9);
do {
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t13 = ($t12 !== 0);
if ($t13) { break 1; }
$t14 = (($l8 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t14) { break 5; }
F212::run(($l4 + 24) & 0xFFFFFFFF, ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l8 - $l3) ? $v64 : __sub64($l8, $l3)));
$l6 = $l6 << ((((int)((($l6 ^ \PHP_INT_MIN) < (65536 ^ \PHP_INT_MIN))))) & 63);
$l3 = $l8;
continue 8;
} while (false);
do {
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t15;
$l11 = ((($l10 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l10 : $l9;
$t16 = F2702::run($l7, $l9, $l11);
$l12 = $t16;
$l13 = (\is_int($v64 = $l12 + $l5) ? $v64 : __add64($l12, $l5));
$t17 = !(($l3 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t17) { break 1; }
$t18 = (($l2 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t18) { break 6; }
F212::run(($l4 + 24) & 0xFFFFFFFF, ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l13 - $l3) ? $v64 : __sub64($l13, $l3)));
} while (false);
$t19 = !(($l8 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t19) { break 6; }
$t20 = (($l10 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t20) { break 6; }
$t21 = ($l12 === 0);
if ($t21) { break 6; }
$l6 = $l6 << ((((int)((($l6 ^ \PHP_INT_MIN) < (65536 ^ \PHP_INT_MIN))))) & 63);
$l3 = $l13;
continue 7;
} while (false);
$l1 = 0;
$t22 = ($l3 === 0);
if ($t22) { break 1; }
F85::run($l7);
} while (false);
__storeI64($l0 + 16, $l2);
__storeI64($l0 + 8, $l5);
__storeI32($l0, $l1);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
return;
} while (false);
F48::run(189348183, 87);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(189348183, 99);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(189348183, 140);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F187::run(($l4 + 24) & 0xFFFFFFFF, 1276640);
$l3 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
$l3 = __add64((((($l3 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : $l3), $l5);
$l6 = ((($l12 ^ \PHP_INT_MIN) < (256 ^ \PHP_INT_MIN))) ? 64 : 256;
continue 1;
}
} while (false);
F48::run(189348183, 26);
throw new \RuntimeException('wasm trap: unreachable');
}
}
