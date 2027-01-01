<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1114 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0;
$l13 = ($__bloodpdfEngineG0 - 480) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
__storeI64($l13 + 328, 0);
__storeI64($l13 + 320, 0);
__storeI64($l13 + 312, 0);
__storeI64($l13 + 304, 0);
do {
do {
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t0;
$l15 = $l3;
$t1 = !(($l15 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = ($t2 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F142::run(($l13 + 448) & 0xFFFFFFFF, $l16, $l6);
F143::run(($l13 + 416) & 0xFFFFFFFF, $l16);
F507::run(($l13 + 384) & 0xFFFFFFFF, $l16, $l6);
if (($addr = $l13 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t3;
if (($addr = $l13 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t4;
if (($addr = $l13 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t5;
if (($addr = $l13 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t6;
if (($addr = $l13 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t7;
if (($addr = $l13 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t8;
if (($addr = $l13 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t9;
if (($addr = $l13 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t10;
$l25 = (($l21 + $l22) + $l23) + $l24;
do {
do {
$t11 = (($l9 & 255) === 0);
if ($t11) { break 1; }
$l6 = 0.0;
$l10 = $l10 - $l25;
$t12 = (((int)(($l10 >= (0.0)))) === 0);
if ($t12) { break 2; }
$l6 = $l10;
$t13 = ($l10 != (0.0));
if ($t13) { break 2; }
$l6 = 0.0;
break 2;
} while (false);
F508::run(($l13 + 16) & 0xFFFFFFFF, ($l16 + 1448) & 0xFFFFFFFF, $l6);
do {
if (($addr = $l13 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t14 !== 1);
if ($t15) { break 1; }
$t16 = __loadI328U((($l16 + 3037) & 0xFFFFFFFF));
if (($addr = $l13 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t18 = F509::run($t16, \unpack('e', \pack('q', $t17))[1], $l22, $l21, $l24, $l23);
$t19 = F510::run($l16, $t18, $l6, $l22, $l21, $l24, $l23);
$l6 = $t19;
break 2;
} while (false);
$l10 = 0.0;
$l26 = 0.0;
do {
if (($addr = $l13 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l13 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = (($l6 - $l25) - $t20) - $t21;
$t22 = (((int)(($l27 >= (0.0)))) === 0);
if ($t22) { break 1; }
$l26 = $l27;
$t23 = ($l27 != (0.0));
if ($t23) { break 1; }
$l26 = 0.0;
} while (false);
do {
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t24;
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t26 = (((($l28 < -6917529027641081856)) ? (((($l28 >> 56) & 255)) & 31) : $t25) === 0);
if ($t26) { break 1; }
F1541::run(($l13 + 32) & 0xFFFFFFFF, $l2, $l5, $l16);
if (($addr = $l13 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t27;
} while (false);
do {
$t28 = ($l10 < $l26);
if ($t28) { break 1; }
do {
$t29 = ($l10 == $l26);
if ($t29) { break 1; }
$l10 = $l26;
break 2;
} while (false);
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l26))[1]) | (\unpack('q', \pack('e', $l10))[1]))))[1];
} while (false);
$t30 = F510::run($l16, $l10, $l6, $l22, $l21, $l24, $l23);
$l6 = $t30;
} while (false);
__storeI64($l13 + 376, 0);
__storeI64($l13 + 368, 0);
__storeI64($l13 + 360, 0);
do {
do {
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t31;
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t33 = (((int)((((($l28 < -6917529027641081856)) ? (((($l28 >> 56) & 255)) & 31) : $t32) === 0))) === 0);
if ($t33) { break 1; }
$l23 = 0.0;
break 2;
} while (false);
__storeI64($l13 + 352, 0);
__storeI64($l13 + 344, 0);
__storeI64($l13 + 336, 0);
F1212::run(($l13 + 336) & 0xFFFFFFFF, $l2, $l5, $l16, $l3, $l4, $l8);
F1213::run(($l13 + 304) & 0xFFFFFFFF, $l1, $l2, ($l13 + 336) & 0xFFFFFFFF, $l23 + $l21, $l19 + $l18, $l6, $l3, 1298688, 0);
if (($addr = $l13 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 376, $t34);
if (($addr = $l13 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 368, $t35);
if (($addr = $l13 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 360, $t36);
if (($addr = $l13 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t37;
F153::run(0, 0, 0);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t38;
} while (false);
$t39 = !(($l15 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t39) { break 2; }
$l16 = ($l13 + 168) & 0xFFFFFFFF;
$l5 = ($l13 + 136) & 0xFFFFFFFF;
$l21 = (($l18 + $l17) + $l19) + $l20;
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t40 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
$t41 = (($l11 & 255) === 0);
if ($t41) { break 1; }
$l18 = 0.0;
$l19 = $l12 - $l21;
$t42 = (((int)(($l19 >= (0.0)))) === 0);
if ($t42) { break 2; }
$l18 = $l19;
$t43 = ($l19 != (0.0));
if ($t43) { break 2; }
$l18 = 0.0;
break 2;
} while (false);
F508::run($l13, ($l9 + 1472) & 0xFFFFFFFF, $l7);
do {
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t45 = ($t44 !== 1);
if ($t45) { break 1; }
$t46 = __loadI328U((($l9 + 3037) & 0xFFFFFFFF));
if (($addr = $l13 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t48 = F1188::run($t46, \unpack('e', \pack('q', $t47))[1], $l18, $l17, $l19, $l20);
$t49 = F1113::run($l9, $t48, $l7, $l18, $l17, $l19, $l20);
$l18 = $t49;
break 2;
} while (false);
do {
$t50 = (((int)(($l6 > (0.0)))) === 0);
if ($t50) { break 1; }
if (($addr = $l9 + 2928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t51;
$t52 = (((int)(($l10 > (0.001)))) === 0);
if ($t52) { break 1; }
$l10 = __fdiv($l6, $l10);
$t53 = ($l23 > $l10);
if ($t53) { break 1; }
$t54 = ($l10 != $l10);
if ($t54) { break 1; }
do {
$t55 = ($l23 == $l10);
if ($t55) { break 1; }
$l23 = $l10;
break 2;
} while (false);
$l23 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) & (\unpack('q', \pack('e', $l23))[1]))))[1];
} while (false);
$t56 = F1113::run($l9, $l23, $l7, $l18, $l17, $l19, $l20);
$l18 = $t56;
} while (false);
if (($addr = $l13 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 24, $t57);
if (($addr = $l13 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 16, $t58);
if (($addr = $l13 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 8, $t59);
if (($addr = $l13 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5, $t60);
if (($addr = $l13 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16, $t61);
if (($addr = $l13 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 8, $t62);
if (($addr = $l13 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 16, $t63);
if (($addr = $l13 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 24, $t64);
if (($addr = $l13 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 104, $t65);
if (($addr = $l13 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 112, $t66);
if (($addr = $l13 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 120, $t67);
if (($addr = $l13 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 128, $t68);
$t69 = F144::run(($l1 + 2000) & 0xFFFFFFFF, ($l13 + 104) & 0xFFFFFFFF);
$l16 = $t69;
__storeI64($l13 + 80, 0);
__storeI64($l13 + 72, 0);
__storeF64($l13 + 96, $l21 + $l18);
__storeF64($l13 + 88, $l25 + $l6);
F145::run(($l13 + 200) & 0xFFFFFFFF, 0, ($l13 + 72) & 0xFFFFFFFF, $l3, $l16, 0, 0, ($l13 + 360) & 0xFFFFFFFF);
do {
if (($addr = $l9 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t70 = \ord($__bloodpdfEngineM[$addr]);
$t71 = ($t70 === 0);
if ($t71) { break 1; }
if (($addr = $l9 + 2984) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t73 = ($t72 === 2294967296);
if ($t73) { break 1; }
$t74 = F147::run(($l13 + 200) & 0xFFFFFFFF, ($l1 + 3080) & 0xFFFFFFFF);
$l14 = $t74;
if (($addr = $l1 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t75;
$t76 = !(($l14 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t76) { break 4; }
if (($addr = $l1 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t77;
if (($addr = $l9 + 2984) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t78;
do {
if (($addr = $l1 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t80 = ($t79 !== 0);
if ($t80) { break 1; }
__storeI64($l13 + 48, 0);
__storeI64($l13 + 40, $l15);
__storeI32($l13 + 36, 0);
__storeI32($l13 + 32, $l3);
F148::run(($l13 + 32) & 0xFFFFFFFF, $l15, $l15, 2292641235);
if (($addr = $l13 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t81;
if (($addr = $l13 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t82;
if (($addr = $l13 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 3096, $t83);
__storeI64($l1 + 3088, $l15);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l3);
} while (false);
__storeI32((((($l3 + (__mul32((($l14 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF), $l16);
} while (false);
F961::run($l1, $l2, ($l13 + 200) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, $l0, ($l13 + 200) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l13 + 480) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1146320617, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1146320617, 160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1146320617, 263);
throw new \RuntimeException('wasm trap: unreachable');
}
}
