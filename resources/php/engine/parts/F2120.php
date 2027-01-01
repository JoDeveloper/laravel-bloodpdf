<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2120 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l3 = ($__bloodpdfEngineG0 - 3200) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
do {
if (($addr = $l0 + 3612) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 < 560);
if ($t1) { break 1; }
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2;
$l5 = $l1;
$t3 = !(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t3) { break 4; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
$l7 = ($l6 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t5 = __loadI328U((($l7 + 26) & 0xFFFFFFFF));
$t6 = ($t5 !== 1);
if ($t6) { break 1; }
F873::run($l3, ($l0 + 1472) & 0xFFFFFFFF, $l1);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t7;
__storeI64($l3 + 3168, $l8);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t8;
__storeI64($l3 + 3160, $l9);
if (($addr = $l3 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l3 + 3156, $t9);
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t10;
__storeI32($l3 + 3152, $l10);
do {
$t11 = __loadI328U((($l7 + 27) & 0xFFFFFFFF));
$t12 = F1166::run(($l3 + 3152) & 0xFFFFFFFF, $t11);
$t13 = (($t12 & 1) === 0);
if ($t13) { break 1; }
$t14 = ($l8 < 1);
if ($t14) { break 2; }
F64::run(($l3 + 3152) & 0xFFFFFFFF);
break 2;
} while (false);
$l11 = 0;
do {
$l12 = (int)(($l8 < -6917529027641081856));
$l9 = __add64((($l12) ? (((($l8 >> 56) & 255)) & 31) : $l9), -2);
$t15 = ((1 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t15) { break 1; }
$l10 = ($l12) ? (($l3 + 3152) & 0xFFFFFFFF) : $l10;
do {
do {
$t16 = ($l9 & 0xFFFFFFFF);
if ($t16 === 0) { break 1; } elseif ($t16 === 1) { break 2; } else { break 1; }
} while (false);
if (($addr = $l10) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t18 = ($t17 !== 29282);
if ($t18) { break 2; }
$t19 = ($l8 < 1);
if ($t19) { break 3; }
F64::run(($l3 + 3152) & 0xFFFFFFFF);
break 3;
} while (false);
$t20 = F21::run($l10, 1053963, 3);
$l11 = (int)(($t20 === 0));
} while (false);
do {
$t21 = ($l8 < 1);
if ($t21) { break 1; }
F64::run(($l3 + 3152) & 0xFFFFFFFF);
} while (false);
$t22 = $l11;
if ($t22) { break 1; }
$l10 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t24 = !(($l5 ^ \PHP_INT_MIN) < ($t23 ^ \PHP_INT_MIN));
if ($t24) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t26 = __loadI32((($t25 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t26;
} while (false);
F497::run(($l3 + 24) & 0xFFFFFFFF, $l0, $l10);
do {
if (($addr = $l3 + 3059) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t27 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t27;
$t28 = ($l11 < 19);
if ($t28) { break 1; }
F865::run(($l3 + 24) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t29 = (($l2 & 1) === 0);
if ($t29) { break 1; }
do {
if (($addr = $l3 + 2616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t30;
if (($addr = $l3 + 2608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t32 = (((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t31) === 0);
if ($t32) { break 1; }
if (($addr = $l0 + 3669) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t33 = \ord($__bloodpdfEngineM[$addr]);
$t34 = $t33 & 1;
if ($t34) { break 1; }
F865::run(($l3 + 24) & 0xFFFFFFFF);
break 3;
} while (false);
__storeI328($l3 + 3111, 0);
__storeI328($l3 + 3060, 0);
} while (false);
$l2 = ($l7 + 4) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t35;
$t36 = ($l2 === 4294967295);
if ($t36) { break 2; }
$t37 = !(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t37) { break 4; }
$l7 = ($l6 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t38 = __loadI328U((($l7 + 26) & 0xFFFFFFFF));
$t39 = ($t38 === 1);
if ($t39) { break 2; }
$l2 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
$t40 = ($l11 === 18);
if ($t40) { break 1; }
do {
$t41 = ($l2 !== 4294967295);
if ($t41) { break 1; }
$t42 = ($l11 === 2);
if ($t42) { break 3; }
} while (false);
__storeI328($l3 + 3059, 0);
} while (false);
$t43 = ($l2 === 4294967295);
if ($t43) { break 1; }
if (($addr = $l3 + 1352) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 1360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 1368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F931::run($t44, $t45, $t46);
__storeI64($l3 + 1368, 0);
__storeI64($l3 + 1360, 0);
__storeI64($l3 + 1352, 0);
do {
if (($addr = $l3 + 360) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t47 = \ord($__bloodpdfEngineM[$addr]);
$t48 = ($t47 !== 1);
if ($t48) { break 1; }
F920::run(($l3 + 360) & 0xFFFFFFFF);
} while (false);
__storeI64($l3 + 1496, 0);
__storeI328($l3 + 360, 0);
__storeI64($l3 + 1504, 0);
__storeI328($l3 + 1512, 0);
__storeI64($l3 + 1592, 0);
__storeI64($l3 + 1600, 0);
__storeI328($l3 + 3071, 0);
__storeI328($l3 + 3064, 0);
__storeI3216($l3 + 3062, 0);
__storeI64($l3 + 2952, 0);
__storeI328($l3 + 1608, 4);
do {
if (($addr = $l3 + 24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t49 = \ord($__bloodpdfEngineM[$addr]);
$t50 = (((($t49 + 4294967291) & 0xFFFFFFFF) & 255) > 1);
if ($t50) { break 1; }
F1096::run(($l3 + 24) & 0xFFFFFFFF);
} while (false);
__storeI32($l3 + 3032, 0);
__storeI328($l3 + 24, 0);
} while (false);
$t51 = F74::run(($l0 + 3320) & 0xFFFFFFFF, 8, 3707274973);
$l2 = $t51;
__storeI32($l2 + 4, $l10);
__storeI32($l2, $l1);
if (($addr = $l0 + 3665) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t52 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l0 + 3669) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t53 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l0 + 3665, ($t52 | $t53) & 1);
$t54 = F139::run($l0, ($l3 + 24) & 0xFFFFFFFF);
$l6 = $t54;
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t55;
$t56 = !(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t56) { break 3; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t57;
do {
if (($addr = $l0 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t59 = ($t58 !== 0);
if ($t59) { break 1; }
__storeI64($l3 + 3192, 0);
__storeI64($l3 + 3184, $l4);
__storeI32($l3 + 3180, 0);
__storeI32($l3 + 3176, $l2);
F527::run(($l3 + 3176) & 0xFFFFFFFF, $l4, $l4, 3707274973);
if (($addr = $l3 + 3176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t60;
if (($addr = $l3 + 3184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t61;
if (($addr = $l3 + 3192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1432, $t62);
__storeI64($l0 + 1424, $l4);
__storeI32($l0 + 1420, 0);
__storeI32($l0 + 1416, $l2);
} while (false);
__storeI32((($l2 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l6);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 3200) & 0xFFFFFFFF;
return;
} while (false);
F48::run(488982825, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1853637486, 183);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1853637486, 9);
throw new \RuntimeException('wasm trap: unreachable');
}
}
