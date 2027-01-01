<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F893 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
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
$l14 = 0;
$l15 = 0;
$l16 = 0;
$t0 = F267::run(16, 4, 3727510991);
$l4 = $t0;
$l5 = ($l4 & 0xFFFFFFFF);
$l6 = 0;
$l7 = 0;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = ($l1 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l3 === $l7);
if ($t1) { break 2; }
$t2 = ($l2 === $l7);
if ($t2) { break 4; }
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t3;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$t4 = (((($l9 + 4294967295) & 0xFFFFFFFF) & 255) > 14);
if ($t4) { continue 1; }
break;
}
$l8 = ($l5 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = ($t5 + 1) & 0xFFFFFFFF;
$t6 = ($l10 === 0);
if ($t6) { break 4; }
__storeI32($l8, $l10);
$l6 = (($l6 > $l9)) ? $l6 : $l9;
continue 2;
} while (false);
break;
}
do {
$t7 = $l6;
if ($t7) { break 1; }
F85::run($l4 & 4294967295);
$t8 = F267::run(2, 4, 3727510991);
$l7 = $t8;
__storeI32($l0 + 24, 1);
__storeI64($l0 + 16, 2);
__storeI64($l0 + 8, 2);
__storeI32($l0 + 4, 0);
__storeI6432($l0, $l7);
return;
} while (false);
$t9 = F267::run(16, 4, 3727510991);
$l11 = $t9;
$l12 = ($l11 & 0xFFFFFFFF);
$l10 = ($l12 + 4) & 0xFFFFFFFF;
$l9 = 0;
$l8 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t10 = ($l8 === 0);
if ($t10) { break 2; }
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = ($l9 + $t11) & 0xFFFFFFFF;
$t12 = ($l13 < $l9);
if ($t12) { break 5; }
$l9 = ($l13 << (1 & 31)) & 0xFFFFFFFF;
__storeI32($l10, $l9);
$l8 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$l10 = ($l10 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F85::run($l4 & 4294967295);
$l4 = 1 << ($l6 & 63);
$t13 = F267::run($l4, 4, 3727510991);
$l14 = ($t13 & 0xFFFFFFFF);
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t14 = ($l7 === $l3);
if ($t14) { break 5; }
$t15 = ($l7 === $l2);
if ($t15) { break 6; }
$l13 = ($l7 & 0xFFFFFFFF);
$t16 = __loadI328U((($l1 + $l13) & 0xFFFFFFFF));
$l10 = $t16;
$l15 = $l10;
$l16 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$l7 = $l16;
$t17 = ($l10 === 0);
if ($t17) { continue 1; }
$t18 = ($l10 >= 16);
if ($t18) { break 7; }
$l8 = ($l12 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t19;
$l5 = ($l9 + 1) & 0xFFFFFFFF;
$t20 = ($l5 === 0);
if ($t20) { break 8; }
__storeI32($l8, $l5);
$l5 = 0;
$l8 = $l10;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t21 = ($l8 === 0);
if ($t21) { break 2; }
$l5 = ($l9 & 1) | (($l5 << (1 & 31)) & 0xFFFFFFFF);
$l8 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l9 = $l9 >> (1 & 31);
continue 1;
}
} while (false);
$l8 = ($l14 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l9 = (($l13 << (5 & 31)) & 0xFFFFFFFF) | $l10;
$l15 = 1 << ($l15 & 63);
$l10 = ((($l15 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l7 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t22 = (($l7 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t22) { break 1; }
$l7 = $l16;
continue 3;
} while (false);
__storeI32($l8, $l9);
$l8 = ($l8 + $l10) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + $l15) ? $v64 : __add64($l7, $l15));
continue 1;
}
break;
}
} while (false);
F48::run(1863755495, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1863755495, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1863755495, 74);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F85::run($l11 & 4294967295);
__storeI64($l0 + 16, $l4);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l14);
__storeI32($l0 + 24, $l6);
return;
} while (false);
F48::run(1863755495, 112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1863755495, 123);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1863755495, 133);
throw new \RuntimeException('wasm trap: unreachable');
}
}
