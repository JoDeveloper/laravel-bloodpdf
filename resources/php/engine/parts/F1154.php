<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1154 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22, $l23, $l24, $l25, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, $l34, $l35, $l36, $l37, $l38, $l39, $l40) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l41 = ($__bloodpdfEngineG0 - 384) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l41;
__storeI64($l41 + 352, 0);
__storeI64($l41 + 344, 0);
__storeI64($l41 + 336, 0);
__storeI64($l41 + 328, 0);
do {
do {
do {
do {
do {
do {
$t0 = !(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$l42 = 0;
do {
$l43 = ($l3 + (((($l5 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l43 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l44 = $t1;
$t2 = ($l44 === 4294967295);
if ($t2) { break 1; }
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t4 = !(($l44 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t6 = __loadI32((($t5 + (($l44 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l42 = $t6;
} while (false);
do {
if (($addr = $l43 + 28) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
__storeI64($l41 + 216, 0);
__storeF64($l41 + 208, $l31);
__storeF64($l41 + 200, $l35);
__storeF64($l41 + 192, $l34);
__storeI64($l41 + 136, 0);
__storeI64($l41 + 144, 0);
__storeI64($l41 + 152, 0);
F145::run($l0, 10, ($l41 + 192) & 0xFFFFFFFF, $l42, 0, 0, 0, ($l41 + 136) & 0xFFFFFFFF);
break 7;
} while (false);
$l45 = ($l41 + 8) & 0xFFFFFFFF;
$l46 = 0;
F1144::run(($l41 + 328) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, 0, $l21, $l22, $l23, $l24, $l25, $l26, $l27, $l28, $l29, $l30, $l32, $l33, $l36, $l37, $l38, $l39, $l40);
$l24 = ((($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l9 : $l7;
if (($addr = $l41 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t9;
if (($addr = $l41 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t10;
if (($addr = $l41 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t11;
if (($addr = $l41 + 332) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l29 = $t12;
if (($addr = $l41 + 328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t13;
$l30 = $l20 & 1;
$l40 = $l6;
$l3 = 0;
$l5 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t14 = ($l26 === $l5);
if ($t14) { break 2; }
do {
$l39 = ($l36 + $l46) & 0xFFFFFFFF;
$t15 = __loadI328U((($l39 + 103) & 0xFFFFFFFF));
$t16 = $t15 & 4;
if ($t16) { break 1; }
if (($addr = $l43 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t17;
do {
$t18 = !(($l5 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t18) { break 1; }
$t19 = $l30;
if ($t19) { break 1; }
$t20 = !(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t20) { break 6; }
if (($addr = $l43) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t22 = __loadI6432U((((($t21 + $l3) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$t23 = ($l5 !== $t22);
if ($t23) { break 1; }
$t24 = __loadI64((($l39 + 40) & 0xFFFFFFFF));
$t25 = ($t24 !== 0);
if ($t25) { break 1; }
$t26 = __loadI32((($l39 + 92) & 0xFFFFFFFF));
$t27 = ($t26 !== 4294967295);
if ($t27) { break 1; }
$t28 = __loadF64((($l39 + 24) & 0xFFFFFFFF));
$t29 = ($t28 != $l32);
if ($t29) { break 1; }
$t30 = __loadF64((($l39 + 8) & 0xFFFFFFFF));
$t31 = ($t30 != $l35);
if ($t31) { break 1; }
if (($addr = $l39) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t34 = ($t32 == $t33);
if ($t34) { break 2; }
} while (false);
$t35 = !(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t35) { break 6; }
if (($addr = $l43) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1147::run($l1, $l2, $l39, ($t36 + $l3) & 0xFFFFFFFF, $l9, $l6, $l7, $l20, $l32, $l35);
} while (false);
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
$l46 = ($l46 + 104) & 0xFFFFFFFF;
$l40 = ($l40 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeF64($l41 + 184, $l32);
__storeF64($l41 + 176, $l31);
__storeF64($l41 + 168, $l35);
__storeF64($l41 + 160, $l34);
__storeI64($l41 + 128, $l16);
__storeI64($l41 + 120, $l26);
__storeI32($l41 + 116, $l29);
__storeI32($l41 + 112, $l36);
F145::run(($l41 + 224) & 0xFFFFFFFF, 10, ($l41 + 160) & 0xFFFFFFFF, $l42, 0, 0, 0, ($l41 + 112) & 0xFFFFFFFF);
if (($addr = $l37) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t37 = \ord($__bloodpdfEngineM[$addr]);
$t38 = $t37;
if ($t38) { break 4; }
break 5;
} while (false);
F48::run(826120960, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(826120960, 108);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(826120960, 159);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t39 = F147::run(($l41 + 224) & 0xFFFFFFFF, ($l1 + 3080) & 0xFFFFFFFF);
$l5 = $t39;
F1148::run($l45, ($l37 + 8) & 0xFFFFFFFF, $l38, $l6, $l7, $l8, $l9, $l20);
__storeI328($l41, 1);
do {
if (($addr = $l1 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t40;
$t41 = (($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t41) { break 1; }
F48::run(826120960, 187);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l1 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l46 = $t42;
do {
if (($addr = $l1 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t44 = ($t43 !== 0);
if ($t44) { break 1; }
__storeI64($l41 + 376, 0);
__storeI64($l41 + 368, $l4);
__storeI32($l41 + 364, 0);
__storeI32($l41 + 360, $l46);
F148::run(($l41 + 360) & 0xFFFFFFFF, $l4, $l4, 1652241921);
if (($addr = $l41 + 360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l46 = $t45;
if (($addr = $l41 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t46;
if (($addr = $l41 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 3096, $t47);
__storeI64($l1 + 3088, $l4);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l46);
} while (false);
do {
$l46 = ($l46 + (__mul32((($l5 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
if (($addr = $l46) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t48 = \ord($__bloodpdfEngineM[$addr]);
$t49 = ($t48 !== 1);
if ($t49) { break 1; }
F766::run($l46);
} while (false);
__copy($__bloodpdfEngineM, $l46, $l41, 112);
} while (false);
do {
$t50 = ($l44 === 4294967295);
if ($t50) { break 1; }
F872::run($l1, ($l41 + 224) & 0xFFFFFFFF, $l44, $l33);
F961::run($l1, $l2, ($l41 + 224) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l41 + 224) & 0xFFFFFFFF, 104);
} while (false);
$__bloodpdfEngineG0 = ($l41 + 384) & 0xFFFFFFFF;
}
}
