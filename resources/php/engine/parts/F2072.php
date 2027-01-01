<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2072 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l11 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
do {
do {
do {
if (($addr = $l0 + 3608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 < 256);
if ($t1) { break 1; }
do {
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = __loadI6432U($l9);
F85::run($t4);
} while (false);
F1222::run($l10);
break 2;
} while (false);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 80, $t5);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 72, $t6);
F1167::run(($l11 + 48) & 0xFFFFFFFF, $l0, $l2);
do {
if (($addr = $l11 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$t8 = ($t7 !== 1);
if ($t8) { break 1; }
__storeI64($l11 + 72, 0);
__storeI64($l11 + 80, 0);
$l7 = 0.0;
$l6 = 0;
if (($addr = $l11 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t9;
if (($addr = $l11 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t10;
} while (false);
if (($addr = $l0 + 3328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t11;
F2120::run($l0, $l2, 0);
F873::run($l11, ($l0 + 1472) & 0xFFFFFFFF, $l2);
if (($addr = $l11 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t12;
__storeI64($l11 + 40, $l13);
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 32, $t13);
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 24, $t14);
do {
do {
do {
do {
do {
do {
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $l2;
$t16 = !(($l14 ^ \PHP_INT_MIN) < ($t15 ^ \PHP_INT_MIN));
if ($t16) { break 1; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t18 = __loadI328U((((($t17 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF));
$t19 = F1166::run(($l11 + 24) & 0xFFFFFFFF, $t18);
$l15 = $t19;
do {
$t20 = ($l13 < 1);
if ($t20) { break 1; }
F64::run(($l11 + 24) & 0xFFFFFFFF);
} while (false);
$l8 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t22 = !(($l14 ^ \PHP_INT_MIN) < ($t21 ^ \PHP_INT_MIN));
if ($t22) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t24 = __loadI32((($t23 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $t24;
} while (false);
do {
$t25 = F1230::run($l0, $l8, $l3, $l4);
$l16 = $t25;
$l17 = (int)(($l16 === $l8));
$t26 = $l17;
if ($t26) { break 1; }
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t27;
$t28 = !(($l14 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t28) { break 3; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t29;
do {
if (($addr = $l0 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t31 = ($t30 !== 0);
if ($t31) { break 1; }
__storeI64($l11 + 104, 0);
__storeI64($l11 + 96, $l13);
__storeI32($l11 + 92, 0);
__storeI32($l11 + 88, $l18);
F527::run(($l11 + 88) & 0xFFFFFFFF, $l13, $l13, 1652309399);
if (($addr = $l11 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t32;
if (($addr = $l11 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t33;
if (($addr = $l11 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1432, $t34);
__storeI64($l0 + 1424, $l13);
__storeI32($l0 + 1420, 0);
__storeI32($l0 + 1416, $l18);
} while (false);
__storeI32((($l18 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l16);
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t36 = !(($l16 ^ \PHP_INT_MIN) < ($t35 ^ \PHP_INT_MIN));
if ($t36) { break 3; }
do {
do {
do {
do {
do {
do {
do {
do {
$t37 = $l15 & 1;
if ($t37) { break 1; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t39 = __loadI328U((((($t38 + ((($l16 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF));
$t40 = ($t39 + 4294967292) & 0xFFFFFFFF;
if ($t40 === 0) { break 2; } elseif ($t40 === 1) { break 3; } elseif ($t40 === 2) { break 4; } elseif ($t40 === 3) { break 5; } elseif ($t40 === 4) { break 6; } elseif ($t40 === 5) { break 7; } else { break 8; }
} while (false);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t42 = ($t41 === 0);
if ($t42) { break 12; }
break 11;
} while (false);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t44 = (((int)(($t43 === 0))) === 0);
if ($t44) { break 10; }
break 11;
} while (false);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t46 = (((int)(($t45 === 0))) === 0);
if ($t46) { break 9; }
break 10;
} while (false);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t48 = (((int)(($t47 === 0))) === 0);
if ($t48) { break 8; }
break 9;
} while (false);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t50 = (((int)(($t49 === 0))) === 0);
if ($t50) { break 7; }
break 8;
} while (false);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t52 = (((int)(($t51 === 0))) === 0);
if ($t52) { break 6; }
break 7;
} while (false);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t54 = (((int)(($t53 === 0))) === 0);
if ($t54) { break 5; }
break 6;
} while (false);
F1234::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, ($l11 + 72) & 0xFFFFFFFF, $l9, $l10);
break 6;
} while (false);
F48::run(826154699, 61);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(826154699, 83);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(826154699, 92);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t55 = __loadI6432U($l9);
F85::run($t55);
} while (false);
F1223::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, ($l11 + 72) & 0xFFFFFFFF, $l10);
} while (false);
do {
$t56 = $l17;
if ($t56) { break 1; }
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t57;
$t58 = !(($l14 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t58) { break 3; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t59;
do {
if (($addr = $l0 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t61 = ($t60 !== 0);
if ($t61) { break 1; }
__storeI64($l11 + 104, 0);
__storeI64($l11 + 96, $l13);
__storeI32($l11 + 92, 0);
__storeI32($l11 + 88, $l9);
F527::run(($l11 + 88) & 0xFFFFFFFF, $l13, $l13, 1652309399);
if (($addr = $l11 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t62;
if (($addr = $l11 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t63;
if (($addr = $l11 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1432, $t64);
__storeI64($l0 + 1424, $l14);
__storeI32($l0 + 1420, 0);
__storeI32($l0 + 1416, $l9);
} while (false);
__storeI32((($l9 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l8);
} while (false);
F2118::run($l0, $l12);
} while (false);
$__bloodpdfEngineG0 = ($l11 + 112) & 0xFFFFFFFF;
return;
} while (false);
F48::run(826154699, 153);
throw new \RuntimeException('wasm trap: unreachable');
}
}
