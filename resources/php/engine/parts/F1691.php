<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1691 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 528) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
if (($addr = $l1 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
$t2 = !(($l5 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l1 + 2128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t3 + ((($l5 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l5 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
if (($addr = $l5 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t5;
if (($addr = $l5 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t6;
if (($addr = $l5 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t7;
if (($addr = $l1 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t9;
F410::run(($l4 + 496) & 0xFFFFFFFF, $l2, ($l1 + 2000) & 0xFFFFFFFF, (($l10 === 0)) ? 1298688 : $t8, $l10);
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t10;
__storeI64($l2 + 32, 0);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t11;
__storeI64($l2 + 40, 0);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t12;
__storeI64($l2 + 48, 0);
__storeI64($l4 + 472, 0);
__storeI64($l4 + 480, 0);
__storeI64($l4 + 488, 0);
__storeI64($l4 + 448, 0);
__storeI64($l4 + 456, 0);
__storeI64($l4 + 464, 0);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t13;
$l15 = ($l3 + $l14) + (0.5);
if (($addr = $l2 + 100) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l16 = $t14;
if (($addr = $l2 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t15;
$l10 = $l12;
$l5 = $l11;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t16 = ($l10 === 0);
if ($t16) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 344) & 0xFFFFFFFF, $l5, 104);
do {
$t17 = ($l13 !== 0);
if ($t17) { break 1; }
F329::run(($l4 + 344) & 0xFFFFFFFF);
} while (false);
$l18 = ($l4 + 448) & 0xFFFFFFFF;
do {
if (($addr = $l4 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t19 = ($t18 !== 0);
if ($t19) { break 1; }
if (($addr = $l4 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t22 = (((int)((($t20 + $t21) <= $l15))) === 0);
if ($t22) { break 1; }
$l18 = ($l4 + 472) & 0xFFFFFFFF;
} while (false);
F113::run($l18, ($l4 + 344) & 0xFFFFFFFF);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l5 = ($l5 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t23 = __loadI64(0 + 1298456);
$l10 = $t23;
$l19 = $l10 & 4294967295;
__storeI64(0 + 1298456, ((($l19 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l19 + 1) ? $v64 : __add64($l19, 1)))) | ($l10 & -4294967296));
F153::run($l11, ($l11) ? ((($l13 === 0)) ? $l12 : 0) : $l12, $l13);
__storeI6432(0 + 1298456, $l10);
$l9 = $l9 + $l7;
if (($addr = $l4 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t24;
$t25 = ($l10 === 0);
if ($t25) { break 3; }
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t26;
do {
if (($addr = $l4 + 472) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t27 + (__mul32((($l10 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t28 = __loadF64((($l5 + 4294967200) & 0xFFFFFFFF));
$t29 = __loadF64((($l5 + 4294967216) & 0xFFFFFFFF));
$l15 = ($t28 + $t29) - $l14;
$t30 = ($l3 > $l15);
if ($t30) { break 1; }
$t31 = ($l15 != $l15);
if ($t31) { break 1; }
do {
$t32 = ($l3 == $l15);
if ($t32) { break 1; }
$l3 = $l15;
break 2;
} while (false);
$l3 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l15))[1]) & (\unpack('q', \pack('e', $l3))[1]))))[1];
} while (false);
$t33 = ($l7 < $l3);
if ($t33) { break 2; }
$t34 = ($l3 != $l3);
if ($t34) { break 2; }
$t35 = ($l7 != $l3);
if ($t35) { break 3; }
$l3 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | (\unpack('q', \pack('e', $l7))[1]))))[1];
break 3;
} while (false);
F48::run(1906615346, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = $l7;
} while (false);
__storeF64($l4 + 320, $l14);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t36;
__storeF64($l4 + 328, $l20);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t37;
__storeF64($l4 + 312, $l21);
__storeF64($l4 + 336, $l3);
$l7 = 0.0;
$l15 = 0.0;
do {
$l9 = $l3 - $l9;
$t38 = (((int)(($l9 >= (0.0)))) === 0);
if ($t38) { break 1; }
$l15 = $l9;
$t39 = ($l9 != (0.0));
if ($t39) { break 1; }
$l15 = 0.0;
} while (false);
__storeF64($l4 + 304, $l15);
if (($addr = $l4 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t40;
__storeF64($l4 + 296, $l9);
if (($addr = $l4 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l4 + 288, $t41);
if (($addr = $l4 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t42;
__storeF64($l4 + 280, $l22);
F1693::run(($l4 + 176) & 0xFFFFFFFF, $l1, $l2, ($l4 + 312) & 0xFFFFFFFF, ($l4 + 280) & 0xFFFFFFFF, 1, 0, ($l4 + 472) & 0xFFFFFFFF);
__storeI3216($l4 + 276, $l16);
__storeI32($l4 + 272, $l17);
do {
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t43 - $l3;
$t44 = (((int)(($l15 >= (0.0)))) === 0);
if ($t44) { break 1; }
$l7 = $l15;
$t45 = ($l15 != (0.0));
if ($t45) { break 1; }
$l7 = 0.0;
} while (false);
$l6 = $l8 + $l6;
do {
if (($addr = $l4 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t46;
$t47 = ($l13 === 0);
if ($t47) { break 1; }
do {
if (($addr = $l4 + 448) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t48;
if (($addr = $l18 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $l14 - $t49;
$l15 = -$l3;
$t50 = ($l8 < $l15);
if ($t50) { break 1; }
$t51 = ($l8 != $l8);
if ($t51) { break 1; }
do {
$t52 = ($l8 == $l15);
if ($t52) { break 1; }
$l15 = $l8;
break 2;
} while (false);
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) & (\unpack('q', \pack('e', $l15))[1]))))[1];
} while (false);
$l10 = $l13;
$l5 = $l18;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t53 = ($l10 === 0);
if ($t53) { break 2; }
F112::run($l1, $l5, 0.0, $l15);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l5 = ($l5 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l5 = ($l18 + (__mul32((($l13 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t54 = __loadF64((($l5 + 4294967200) & 0xFFFFFFFF));
$t55 = __loadF64((($l5 + 4294967216) & 0xFFFFFFFF));
$l15 = $l6 + (($t54 + $t55) - $l14);
$t56 = ($l7 > $l15);
if ($t56) { break 1; }
$t57 = ($l15 != $l15);
if ($t57) { break 1; }
do {
$t58 = ($l7 == $l15);
if ($t58) { break 1; }
$l7 = $l15;
break 2;
} while (false);
$l7 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l15))[1]) & (\unpack('q', \pack('e', $l7))[1]))))[1];
} while (false);
__storeF64($l4 + 160, $l20);
__storeF64($l4 + 152, $l14);
__storeF64($l4 + 144, $l21);
__storeF64($l4 + 168, $l7);
$l15 = 0.0;
do {
$l3 = $l7 - $l6;
$t59 = (((int)(($l3 >= (0.0)))) === 0);
if ($t59) { break 1; }
$l15 = $l3;
$t60 = ($l3 != (0.0));
if ($t60) { break 1; }
$l15 = 0.0;
} while (false);
__storeF64($l4 + 136, $l15);
__storeF64($l4 + 128, $l9);
__storeF64($l4 + 120, $l14);
__storeF64($l4 + 112, $l22);
F1693::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l2, ($l4 + 144) & 0xFFFFFFFF, ($l4 + 112) & 0xFFFFFFFF, 0, 1, ($l4 + 448) & 0xFFFFFFFF);
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t61, $t62, $t63);
__copy($__bloodpdfEngineM, $l0, ($l4 + 176) & 0xFFFFFFFF, 104);
__copy($__bloodpdfEngineM, ($l0 + 104) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l4 + 528) & 0xFFFFFFFF;
}
}
