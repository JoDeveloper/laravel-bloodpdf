<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1143 {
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
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l3 = ($__bloodpdfEngineG0 - 3392) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l1 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
$t1 = !(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l1 + 2552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2;
$l6 = ($l2 & 0xFFFFFFFF);
$l7 = ($l5 + ((($l6 * 584) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l7 + 573) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = ($t3 !== 1);
if ($t4) { break 1; }
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$t6 = $t5;
if ($t6) { break 1; }
if (($addr = $l7 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t7;
$t8 = ($l8 === 0);
if ($t8) { break 1; }
if (($addr = $l7 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t9;
$t10 = ($l9 === 0);
if ($t10) { break 1; }
$l10 = 0;
do {
if (($addr = $l1 + 2568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = ($t11 !== 0);
if ($t12) { break 1; }
__storeI64($l3 + 3384, 0);
__storeI64($l3 + 3376, $l4);
__storeI32($l3 + 3372, 0);
__storeI32($l3 + 3368, $l5);
F959::run(($l3 + 3368) & 0xFFFFFFFF, $l4, $l4, 1336536979);
if (($addr = $l3 + 3368) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t13;
if (($addr = $l3 + 3376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t14;
if (($addr = $l3 + 3384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t15;
__storeI64($l1 + 2568, $l11);
__storeI64($l1 + 2560, $l4);
__storeI32($l1 + 2556, 0);
__storeI32($l1 + 2552, $l5);
$l10 = (int)(($l11 === 0));
} while (false);
$l12 = ($l5 + ((($l6 * 584) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l7 = ($l12 + 80) & 0xFFFFFFFF;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t16;
__storeI64($l7, 0);
$l7 = ($l12 + 88) & 0xFFFFFFFF;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t17;
__storeI64($l7, 0);
$l7 = ($l12 + 96) & 0xFFFFFFFF;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t18;
__storeI64($l7, 0);
__storeI64($l3 + 3360, $l14);
__storeI64($l3 + 3352, $l13);
__storeI64($l3 + 3344, $l11);
$t19 = !(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t19) { break 2; }
do {
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t20;
$t21 = __loadI32((($l12 + 560) & 0xFFFFFFFF));
$l7 = $t21;
$t22 = !(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t22) { break 1; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t23 + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
break 2;
} while (false);
$t24 = ($l11 === 0);
if ($t24) { break 4; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t25;
} while (false);
__copy($__bloodpdfEngineM, ($l3 + 216) & 0xFFFFFFFF, $l7, 3128);
F135::run(($l3 + 216) & 0xFFFFFFFF);
$t26 = __loadI32((($l12 + 564) & 0xFFFFFFFF));
$l15 = $t26;
F75::run(($l3 + 24) & 0xFFFFFFFF, 0, 0, 0, 40, 1336536979);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t27;
if (($addr = $l3 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t28;
if (($addr = $l3 + 3360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 16, $t29);
if (($addr = $l3 + 3352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8, $t30);
if (($addr = $l3 + 3344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7, $t31);
__storeI3216($l7 + 36, 8);
__storeI32($l7 + 32, $l15);
__storeI6432($l7 + 25, 0);
__storeI328($l7 + 24, 0);
__storeI648((($l7 + 31) & 0xFFFFFFFF), 0);
__storeI6416((($l7 + 29) & 0xFFFFFFFF), 0);
$t32 = __loadI32((($l12 + 272) & 0xFFFFFFFF));
$t33 = __loadI64((($l12 + 280) & 0xFFFFFFFF));
$l13 = $t33;
$t34 = __loadI32((($l12 + 296) & 0xFFFFFFFF));
$t35 = __loadI64((($l12 + 304) & 0xFFFFFFFF));
$l14 = $t35;
$t36 = __loadI328U((($l12 + 577) & 0xFFFFFFFF));
F944::run(($l3 + 144) & 0xFFFFFFFF, $l0, $l7, 1, (($l13 === 0)) ? 1298688 : $t32, $l13, (($l14 === 0)) ? 1298688 : $t34, $l14, ($l3 + 216) & 0xFFFFFFFF, $l9, $l8, $t36);
F865::run(($l3 + 216) & 0xFFFFFFFF);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t37;
__storeI64($l7, 0);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t38;
__storeI64($l7 + 8, 0);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t39;
__storeI64($l7 + 16, 0);
__storeI64($l3 + 136, $l16);
__storeI64($l3 + 128, $l14);
__storeI64($l3 + 120, $l13);
F954::run($l7, 1, $l11);
do {
$t40 = ($l10 === 0);
if ($t40) { break 1; }
__storeI64($l3 + 3384, 0);
__storeI64($l3 + 3376, $l4);
__storeI32($l3 + 3372, 0);
__storeI32($l3 + 3368, $l5);
F959::run(($l3 + 3368) & 0xFFFFFFFF, $l4, $l4, 1336536979);
if (($addr = $l3 + 3368) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t41;
if (($addr = $l3 + 3376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t42;
if (($addr = $l3 + 3384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 2568, $t43);
__storeI64($l1 + 2560, $l4);
__storeI32($l1 + 2556, 0);
__storeI32($l1 + 2552, $l5);
} while (false);
$l7 = (($l6 * 584) & 0xFFFFFFFF);
$l0 = ($l5 + $l7) & 0xFFFFFFFF;
$l5 = ($l0 + 80) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = ($l0 + 88) & 0xFFFFFFFF;
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l0 = ($l0 + 96) & 0xFFFFFFFF;
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1155::run($t44, $t45, $t46);
if (($addr = $l3 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t47);
if (($addr = $l3 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12, $t48);
if (($addr = $l3 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5, $t49);
do {
if (($addr = $l1 + 2552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t50;
$l5 = ($l12 + $l7) & 0xFFFFFFFF;
if (($addr = $l5 + 578) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t51 = \ord($__bloodpdfEngineM[$addr]);
$t52 = ($t51 !== 1);
if ($t52) { break 1; }
$t53 = __loadI64((($l5 + 352) & 0xFFFFFFFF));
$l11 = $t53;
$l4 = ((($l11 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l11 : $l9;
if (($addr = $l5 + 344) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = (($l11 === 0)) ? 1298688 : $t54;
if (($addr = $l3 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t55;
if (($addr = $l3 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t56;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t57 = ($l4 === 0);
if ($t57) { break 2; }
$t58 = ($l11 === 0);
if ($t58) { break 6; }
F1156::run($l7, $l0, 0);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$l7 = ($l7 + 24) & 0xFFFFFFFF;
$l0 = ($l0 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l1 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t59;
$t60 = !(($l2 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t60) { break 5; }
do {
if (($addr = $l5 + 579) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t61 = \ord($__bloodpdfEngineM[$addr]);
$t62 = ($t61 !== 1);
if ($t62) { break 1; }
F20::run($l3, $l8, 0, $l9, 0);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t64 = ($t63 !== 0);
if ($t64) { break 8; }
$t65 = __loadI64((($l5 + 376) & 0xFFFFFFFF));
$l4 = $t65;
$l2 = ((($l4 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l4 : $l9;
if (($addr = $l5 + 368) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = (($l4 === 0)) ? 1298688 : $t66;
if (($addr = $l3 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t68;
$l7 = ($t67 + (__mul32((($l4 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l3 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t69;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t70 = ($l2 === 0);
if ($t70) { break 2; }
$t71 = !(($l4 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t71) { break 8; }
F1156::run($l7, $l0, 0);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$l7 = ($l7 + 24) & 0xFFFFFFFF;
$l0 = ($l0 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__copy($__bloodpdfEngineM, ($l3 + 48) & 0xFFFFFFFF, ($l3 + 144) & 0xFFFFFFFF, 72);
do {
if (($addr = $l1 + 2568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t73 = ($t72 !== 0);
if ($t73) { break 1; }
__storeI64($l3 + 3384, 0);
__storeI64($l3 + 3376, $l13);
__storeI32($l3 + 3372, 0);
__storeI32($l3 + 3368, $l12);
F959::run(($l3 + 3368) & 0xFFFFFFFF, $l13, $l13, 1336536979);
if (($addr = $l3 + 3368) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t74;
if (($addr = $l3 + 3376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t75;
if (($addr = $l3 + 3384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 2568, $t76);
__storeI64($l1 + 2560, $l2);
__storeI32($l1 + 2556, 0);
__storeI32($l1 + 2552, $l12);
} while (false);
do {
$l1 = ($l12 + ((($l6 * 584) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t77 = \ord($__bloodpdfEngineM[$addr]);
$t78 = ($t77 !== 1);
if ($t78) { break 1; }
F953::run($l1);
} while (false);
__storeI328($l1, 1);
__copy($__bloodpdfEngineM, ($l1 + 1) & 0xFFFFFFFF, ($l3 + 41) & 0xFFFFFFFF, 79);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 3392) & 0xFFFFFFFF;
return;
} while (false);
F48::run(668268489, 61);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(668268489, 83);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(668268489, 163);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(668268489, 170);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(668268489, 195);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(668268489, 188);
throw new \RuntimeException('wasm trap: unreachable');
}
}
