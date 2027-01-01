<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F686 {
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
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l4 = ($__bloodpdfEngineG0 - 400) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
$l5 = ((($l4 + 72) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
F75::run(($l4 + 56) & 0xFFFFFFFF, 0, 0, 0, 72, 1145882689);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
if (($addr = $l4 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t2;
__storeI64($l7 + 4, 0);
__storeI32($l7, 1097352);
__storeI64($l7 + 12, 0);
__storeI32($l7 + 20, 0);
__storeI32($l7 + 24, 1097352);
__fill($__bloodpdfEngineM, ($l7 + 28) & 0xFFFFFFFF, 0, 44);
__storeI64($l4 + 392, $l6);
__storeI64($l4 + 384, 1);
__storeI32($l4 + 380, 0);
__storeI32($l4 + 376, $l7);
$l8 = ((($l4 + 72) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l9 = 1;
$l10 = 1;
$l11 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l11 === $l1);
if ($t3) { break 2; }
F688::run(($l4 + 144) & 0xFFFFFFFF, ($l0 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, 46);
$l12 = 0;
__storeI64($l4 + 352, 0);
__storeI64($l4 + 360, 0);
__storeI64($l4 + 368, 0);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$l13 = 0;
if (($addr = $l4 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t4;
if (($addr = $l4 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t5;
if (($addr = $l4 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l17 = ($l9 & 0xFFFFFFFF);
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l18 = ($l16 + (__mul32((($l12 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l15 === $l12);
if ($t7) { break 2; }
F65::run(($l4 + 32) & 0xFFFFFFFF, $l18);
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t8;
__storeI64($l4 + 344, $l6);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t9;
__storeI64($l4 + 336, $l19);
if (($addr = $l4 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 332, $t10);
if (($addr = $l4 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t11;
__storeI32($l4 + 328, $l20);
$l21 = ((($l6 >> 56) & 255)) & 31;
$t12 = (((int)((((($l6 < -6917529027641081856)) ? $l21 : $l19) === 0))) === 0);
if ($t12) { break 3; }
do {
$t13 = ($l6 < 1);
if ($t13) { break 1; }
F64::run(($l4 + 328) & 0xFFFFFFFF);
} while (false);
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
$l18 = ($l18 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
if (($addr = $l4 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t14 === 0);
if ($t15) { break 1; }
$t16 = __loadI6432U($l4 + 352);
F85::run($t16);
} while (false);
F344::run($l16, $l15, $l14);
continue 8;
} while (false);
do {
if (($addr = $l4 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t18 = ($t17 === 0);
if ($t18) { break 1; }
F99::run(($l4 + 352) & 0xFFFFFFFF, 46);
if (($addr = $l4 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t19;
$l21 = ((($l6 >> 56) & 255)) & 31;
if (($addr = $l4 + 328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t20;
if (($addr = $l4 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t21;
} while (false);
$l18 = (int)(($l6 < -6917529027641081856));
F98::run(($l4 + 352) & 0xFFFFFFFF, ($l18) ? (($l4 + 328) & 0xFFFFFFFF) : $l20, ($l18) ? $l21 : $l19);
if (($addr = $l4 + 352) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t23;
F639::run(($l4 + 8) & 0xFFFFFFFF, (($l6 === 0)) ? 1298688 : $t22, $l6);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t24;
__storeI64($l4 + 320, $l22);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 312, $t25);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 304, $t26);
$l23 = $l13;
$t27 = !(($l23 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t27) { break 2; }
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
$l24 = (($l13 * 72) & 0xFFFFFFFF);
$l18 = ($l7 + $l24) & 0xFFFFFFFF;
$t28 = __loadI32((($l18 + 48) & 0xFFFFFFFF));
$t29 = __loadI64((($l18 + 56) & 0xFFFFFFFF));
$l6 = $t29;
$l18 = (($l6 === 0)) ? 1298688 : $t28;
if (($addr = $l4 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t30;
if (($addr = $l4 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = (int)(($l25 < -6917529027641081856));
$l21 = ($l20) ? (((($l25 >> 56) & 255)) & 31) : $t31;
$l26 = ($l21 & 0xFFFFFFFF);
if (($addr = $l4 + 328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = ($l20) ? (($l4 + 328) & 0xFFFFFFFF) : $t32;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t33 = ($l6 === 0);
if ($t33) { break 2; }
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t34;
$t35 = ($l13 >= $l17);
if ($t35) { break 5; }
do {
do {
$l20 = ($l7 + ((($l13 * 72) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l20 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t36;
if (($addr = $l20 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = (int)(($l19 < -6917529027641081856));
$t38 = ((($l28) ? (((($l19 >> 56) & 255)) & 31) : $t37) !== $l21);
if ($t38) { break 1; }
$t39 = ($l21 === 0);
if ($t39) { break 2; }
if (($addr = $l20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t41 = F21::run(($l28) ? $l20 : $t40, $l27, $l26);
$t42 = ($t41 === 0);
if ($t42) { break 2; }
} while (false);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l18 = ($l18 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t43 = ($l22 < 1);
if ($t43) { break 1; }
F64::run(($l4 + 304) & 0xFFFFFFFF);
if (($addr = $l4 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t44;
} while (false);
$l10 = $l9;
$t45 = ($l25 < 1);
if ($t45) { continue 2; }
F64::run(($l4 + 328) & 0xFFFFFFFF);
$l10 = $l9;
continue 2;
} while (false);
break;
}
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, 0);
__storeI64($l5, 0);
if (($addr = $l4 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 72, $t46);
if (($addr = $l4 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 80, $t47);
if (($addr = $l4 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t48;
__storeI64($l4 + 88, $l6);
$t49 = ($l6 > 0);
if ($t49) { break 3; }
$t50 = ($l6 === -5764607523034234880);
if ($t50) { break 3; }
break 4;
} while (false);
F48::run(572941344, 64);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(572941344, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F73::run(($l4 + 72) & 0xFFFFFFFF);
if (($addr = $l4 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t51;
} while (false);
do {
$t52 = ($l25 < 1);
if ($t52) { break 1; }
F64::run(($l4 + 328) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 16, $t53);
if (($addr = $l4 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 8, $t54);
if (($addr = $l4 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8, $t55);
$t56 = F74::run(($l4 + 376) & 0xFFFFFFFF, 72, 1145882689);
__copy($__bloodpdfEngineM, $t56, ($l4 + 72) & 0xFFFFFFFF, 72);
do {
if (($addr = $l4 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t57;
$t58 = !(($l23 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t58) { break 1; }
if (($addr = $l4 + 376) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t59;
F689::run(((($l7 + $l24) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF, $l17);
$l10 = $l9;
$l13 = $l17;
continue 2;
} while (false);
break;
}
break;
}
F48::run(572941344, 113);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__fill($__bloodpdfEngineM, ($l4 + 176) & 0xFFFFFFFF, 0, 128);
__storeI32($l4 + 172, 1);
F690::run($l7, $l9, 0, ($l4 + 172) & 0xFFFFFFFF, ($l4 + 176) & 0xFFFFFFFF);
if (($addr = $l4 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F691::run($l7, $l9, $t60);
$l18 = ($l2 + 100) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t61 = ($l3 === 0);
if ($t61) { break 2; }
do {
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t63 = ($t62 === 0);
if ($t63) { break 1; }
$t64 = __loadI64((($l18 + 4294967260) & 0xFFFFFFFF));
$l6 = $t64;
$t65 = __loadI64((($l18 + 4294967252) & 0xFFFFFFFF));
$t66 = (((($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t65) === 0);
if ($t66) { break 1; }
$t67 = F378::run(($l4 + 176) & 0xFFFFFFFF, ($l18 + 4294967244) & 0xFFFFFFFF);
$l6 = $t67;
$t68 = (($l6 & 255) !== 1);
if ($t68) { break 1; }
__storeI6432($l18, (($l6 >> 32) & 4294967295));
} while (false);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l18 = ($l18 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F316::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 400) & 0xFFFFFFFF;
}
}
