<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2330 {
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
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__storeI64($l4 + 72, 0);
__storeI64($l4 + 64, 0);
__storeI64($l4 + 56, 0);
$l5 = $l3 & 1;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l2 === 0);
if ($t0) { break 2; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
do {
do {
$t2 = ($l5 === 0);
if ($t2) { break 1; }
$t3 = ($l6 === 65039);
if ($t3) { break 2; }
} while (false);
do {
$t4 = F79::run($l0, $l6);
$l7 = $t4;
$t5 = $l7 & 65535;
if ($t5) { break 1; }
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t7 = (((int)(($t6 === 0))) === 0);
if ($t7) { break 5; }
break 7;
} while (false);
$t8 = F74::run(($l4 + 56) & 0xFFFFFFFF, 28, 2649095989);
$l3 = $t8;
__storeI64($l3 + 4, 0);
__storeI32($l3, $l6);
__storeI64($l3 + 12, 0);
__storeI32($l3 + 22, 0);
__storeI3216($l3 + 20, $l7);
__storeI3216($l3 + 26, 0);
} while (false);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l1 = ($l1 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t10 = ($t9 !== 1);
if ($t10) { break 1; }
if (($addr = $l4 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t11;
if (($addr = $l3 + 20) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l1 = $t12;
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t14 = (((int)(($t13 === 0))) === 0);
if ($t14) { break 3; }
break 5;
} while (false);
__storeI32($l4 + 52, 1667460464);
$t15 = __loadI6432U($l0 + 736);
$l8 = $t15;
if (($addr = $l0 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t17;
$l7 = (($l9 === 0)) ? 1298688 : $t16;
$t18 = __loadI6432U($l0 + 728);
$l2 = $t18;
$t19 = __loadI6432U($l0 + 732);
$l10 = (\is_int($v64 = $l2 + $t19) ? $v64 : __add64($l2, $t19));
F278::run(($l4 + 24) & 0xFFFFFFFF, $l7, $l9, $l2, $l10, 1145457748, ($l4 + 52) & 0xFFFFFFFF, 1);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t20;
if (($addr = $l4 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t21;
$l1 = $l11;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t22 = ($l2 === 0);
if ($t22) { break 2; }
do {
if (($addr = $l0 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l3 = $t24;
$t25 = !(($l3 ^ \PHP_INT_MIN) < ($t23 ^ \PHP_INT_MIN));
if ($t25) { break 1; }
if (($addr = $l0 + 568) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t27 = __loadI32((($t26 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l6 = $t27;
$l5 = $l6 >> (16 & 31);
$t28 = ($l5 >= ($l6 & 65535));
if ($t28) { break 1; }
if (($addr = $l0 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (($l5 * 5) & 0xFFFFFFFF);
$t30 = !(($l6 ^ \PHP_INT_MIN) < ($t29 ^ \PHP_INT_MIN));
if ($t30) { break 5; }
if (($addr = $l0 + 544) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t32 = __loadI328U((($t31 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 3);
$t33 = ((($t32 << (24 & 31)) & 0xFFFFFFFF) !== 67108864);
if ($t33) { break 1; }
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t34;
$l13 = $l12 << (6 & 63);
$l13 = (((4096 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? $l13 : 4096;
__storeI32($l4 + 20, (((2048 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))) ? 131072 : (((((($l13 ^ \PHP_INT_MIN) < (131072 ^ \PHP_INT_MIN))) ? $l13 : 131072) & 0xFFFFFFFF)));
$t35 = __loadI6432U($l0 + 740);
$l12 = (((($l12 ^ \PHP_INT_MIN) < (512 ^ \PHP_INT_MIN))) ? $l12 : 512) << (3 & 63);
F1906::run($l4, $l0, $l7, $l9, $l10, $l8, (\is_int($v64 = $t35 + $l8) ? $v64 : __add64($t35, $l8)), $l3, 0, 0, 0, (((64 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))) ? $l12 : 64, ($l4 + 20) & 0xFFFFFFFF, ($l4 + 56) & 0xFFFFFFFF);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t37 = ($t36 !== 0);
if ($t37) { break 4; }
} while (false);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l1 = ($l1 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t39 = ($t38 === 0);
if ($t39) { break 1; }
F85::run($l11);
} while (false);
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t41 = ($t40 === 0);
if ($t41) { break 6; }
break 4;
} while (false);
do {
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t43 = ($t42 === 0);
if ($t43) { break 1; }
F85::run($l11);
} while (false);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t45 = ($t44 !== 1);
if ($t45) { break 2; }
if (($addr = $l4 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t46;
if (($addr = $l3 + 20) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l1 = $t47;
if (($addr = $l0 + 772) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l1 = (($l1 < $t48)) ? $l1 : 0;
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t50 = (((int)(($t49 === 0))) === 0);
if ($t50) { break 4; }
break 6;
} while (false);
F48::run(1324547994, 110);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t52 = ($t51 === 0);
if ($t52) { break 3; }
} while (false);
$l1 = 0;
if (($addr = $l4 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t53;
} while (false);
F85::run($l3);
break 2;
} while (false);
$l1 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
return $l1;
}
}
