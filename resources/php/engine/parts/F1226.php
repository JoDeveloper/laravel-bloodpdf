<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1226 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0;
$l36 = 0;
$l9 = ($__bloodpdfEngineG0 - 2656) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = 0;
__fill($__bloodpdfEngineM, ($l9 + 808) & 0xFFFFFFFF, 0, 48);
__storeI64($l9 + 216, 0);
__storeI64($l9 + 208, 0);
__storeI64($l9 + 200, 0);
__storeI64($l9 + 192, 0);
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $l3;
$t1 = !(($l11 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3 = __loadI32((($t2 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t3;
} while (false);
do {
do {
do {
do {
do {
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t5 = !(($l10 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = ($t6 + ((($l10 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F142::run(($l9 + 2464) & 0xFFFFFFFF, $l12, $l4);
F143::run(($l9 + 2432) & 0xFFFFFFFF, $l12);
F507::run(($l9 + 2400) & 0xFFFFFFFF, $l12, $l4);
$l13 = 0;
$l14 = ($l1 + 1472) & 0xFFFFFFFF;
F1385::run(($l9 + 888) & 0xFFFFFFFF, $l14, $l3, 0);
if (($addr = $l12 + 2928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t7;
F508::run(($l9 + 176) & 0xFFFFFFFF, ($l12 + 1448) & 0xFFFFFFFF, $l4);
if (($addr = $l9 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t8;
F508::run(($l9 + 160) & 0xFFFFFFFF, ($l12 + 1472) & 0xFFFFFFFF, $l5);
if (($addr = $l9 + 2384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t9;
$l18 = (int)(($l17 > (0.001)));
if (($addr = $l9 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t10;
$l20 = 0.0;
if (($addr = $l9 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t11;
$l22 = 0;
$l23 = 0.0;
do {
if (($addr = $l9 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t13 = ($t12 !== 1);
if ($t13) { break 1; }
$l22 = 1;
$t14 = __loadI328U((($l12 + 3037) & 0xFFFFFFFF));
if (($addr = $l9 + 2472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t19 = F509::run($t14, \unpack('e', \pack('q', $l16))[1], $t15, $t16, $t17, $t18);
$l23 = $t19;
} while (false);
$l17 = ($l18) ? $l17 : (2.0);
$l18 = (int)(($l15 > (0.001)));
do {
$t20 = ($l19 !== 1);
if ($t20) { break 1; }
$l13 = 1;
$t21 = __loadI328U((($l12 + 3037) & 0xFFFFFFFF));
if (($addr = $l9 + 2464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t26 = F1188::run($t21, $l21, $t22, $t23, $t24, $t25);
$l20 = $t26;
} while (false);
$l17 = ($l18) ? $l15 : $l17;
$l24 = ($l19 & 0xFFFFFFFF);
if (($addr = $l9 + 2393) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t27 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t27;
do {
if (($addr = $l9 + 2392) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t28 = \ord($__bloodpdfEngineM[$addr]);
$t29 = ($t28 !== 1);
if ($t29) { break 1; }
if (($addr = $l9 + 2368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t30;
$t31 = ($l15 > (0.0));
if ($t31) { break 4; }
} while (false);
$t32 = (($l18 & 1) === 0);
if ($t32) { break 2; }
if (($addr = $l9 + 2376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t33;
$t34 = (((int)(($l15 > (0.0)))) === 0);
if ($t34) { break 2; }
if (($addr = $l9 + 2394) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t35 = \ord($__bloodpdfEngineM[$addr]);
$l15 = ($t35) ? ($l17 * $l15) : (225.0);
break 4;
} while (false);
F48::run(1855824993, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = 225.0;
if (($addr = $l9 + 2394) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t36 = \ord($__bloodpdfEngineM[$addr]);
$t37 = ($t36 === 0);
if ($t37) { break 1; }
$t38 = (((int)(($l4 < (10000000.0)))) === 0);
if ($t38) { break 1; }
$t39 = (((int)(($l4 >= (0.0)))) === 0);
if ($t39) { break 1; }
$l15 = 0.0;
if (($addr = $l9 + 2488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = ((((($l4 - $t40) - $t41) - $t42) - $t43) - $t44) - $t45;
$t46 = (((int)(($l25 >= (0.0)))) === 0);
if ($t46) { break 1; }
$l15 = $l25;
$t47 = ($l25 != (0.0));
if ($t47) { break 1; }
$l15 = 0.0;
$t48 = (($l18 & 1) === 0);
if ($t48) { break 3; }
break 2;
} while (false);
$t49 = (($l18 & 1) === 0);
if ($t49) { break 2; }
} while (false);
if (($addr = $l9 + 2376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t50;
$t51 = (((int)(($l25 > (0.0)))) === 0);
if ($t51) { break 1; }
F1386::run(($l9 + 888) & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l9 + 2394) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t52 = \ord($__bloodpdfEngineM[$addr]);
$l25 = ($t52) ? (__fdiv($l15, $l17)) : (112.5);
F1386::run(($l9 + 888) & 0xFFFFFFFF);
} while (false);
$l18 = ($l9 + 368) & 0xFFFFFFFF;
$l26 = ($l9 + 336) & 0xFFFFFFFF;
F1956::run(($l9 + 144) & 0xFFFFFFFF, $l12, $l7, $l8, $l22, $l23, $l13, $l20, $l24, $l21, $l15, $l25, $l17, $l4, $l5, ($l9 + 2464) & 0xFFFFFFFF, ($l9 + 2432) & 0xFFFFFFFF);
if (($addr = $l9 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t53;
if (($addr = $l9 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t54;
$t55 = F619::run($l20);
$l5 = $t55;
__storeI64($l9 + 864, 0);
__storeI64($l9 + 856, 0);
$t56 = F619::run($l15);
__storeF64($l9 + 880, $t56);
__storeF64($l9 + 872, $l5);
__fill($__bloodpdfEngineM, ($l9 + 2528) & 0xFFFFFFFF, 0, 128);
if (($addr = $l12 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1389::run(($l9 + 808) & 0xFFFFFFFF, $l14, $l3, ($l9 + 856) & 0xFFFFFFFF, $l2, $t57, $l1, ($l9 + 2528) & 0xFFFFFFFF, 0);
$l13 = ($l9 + 832) & 0xFFFFFFFF;
$l19 = 0;
do {
if (($addr = $l9 + 840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t59 = ($t58 === 0);
if ($t59) { break 1; }
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t60;
__storeI64($l13, 0);
if (($addr = $l13 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t61;
__storeI64($l13 + 8, 0);
if (($addr = $l13 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t62;
__storeI64($l13 + 16, 0);
__storeI64($l9 + 2544, $l27);
__storeI64($l9 + 2536, $l16);
__storeI64($l9 + 2528, $l19);
F1390::run(($l9 + 680) & 0xFFFFFFFF, $l1, ($l9 + 2528) & 0xFFFFFFFF);
if (($addr = $l12 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1389::run(($l9 + 2528) & 0xFFFFFFFF, $l14, $l3, ($l9 + 856) & 0xFFFFFFFF, $l2, $t63, $l1, ($l9 + 680) & 0xFFFFFFFF, 0);
if (($addr = $l9 + 808) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1391::run($t64, $t65, $t66, 0, 0, 0);
__copy($__bloodpdfEngineM, ($l9 + 808) & 0xFFFFFFFF, ($l9 + 2528) & 0xFFFFFFFF, 48);
if (($addr = $l9 + 840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t67;
} while (false);
if (($addr = $l9 + 832) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1392::run($t68, $l19, $t69);
__storeI64($l13 + 16, 0);
__storeI64($l13 + 8, 0);
__storeI64($l13, 0);
if (($addr = $l9 + 808) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t70;
if (($addr = $l9 + 812) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t71;
__storeI64($l9 + 808, 0);
if (($addr = $l9 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t72;
__storeI64($l9 + 816, 0);
if (($addr = $l9 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t73;
__storeI64($l9 + 824, 0);
if (($addr = $l9 + 2448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t74;
if (($addr = $l9 + 2432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t75;
if (($addr = $l9 + 2480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t76;
if (($addr = $l9 + 2464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t77;
if (($addr = $l9 + 2488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t78;
if (($addr = $l9 + 2472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 2456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t80;
if (($addr = $l9 + 2440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = ((($l20 + $l8) + $t79) + $l30) + $t81;
F1958::run($l12, $l4, $l31, $l7, ($l9 + 2400) & 0xFFFFFFFF);
if (($addr = $l9 + 2464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26, $t82);
if (($addr = $l9 + 2472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26 + 8, $t83);
if (($addr = $l9 + 2480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26 + 16, $t84);
if (($addr = $l9 + 2488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26 + 24, $t85);
if (($addr = $l9 + 2432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18, $t86);
if (($addr = $l9 + 2440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18 + 8, $t87);
if (($addr = $l9 + 2448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18 + 16, $t88);
if (($addr = $l9 + 2456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18 + 24, $t89);
if (($addr = $l9 + 2424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 328, $t90);
if (($addr = $l9 + 2416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 320, $t91);
if (($addr = $l9 + 2408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 312, $t92);
if (($addr = $l9 + 2400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 304, $t93);
$t94 = F144::run(($l1 + 2000) & 0xFFFFFFFF, ($l9 + 304) & 0xFFFFFFFF);
$l7 = $t94;
__storeI64($l9 + 672, 0);
__storeI64($l9 + 664, 0);
__storeI64($l9 + 656, 0);
F1978::run(($l9 + 2528) & 0xFFFFFFFF, $l14, $l3);
$l4 = $l21 + ($l15 + $l17);
do {
do {
if (($addr = $l9 + 2528) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t95 = \ord($__bloodpdfEngineM[$addr]);
$t96 = ($t95 === 1);
if ($t96) { break 1; }
$l32 = 0.0;
$l21 = 0.75;
$l23 = 0.75;
$l33 = 0.0;
break 2;
} while (false);
if (($addr = $l9 + 2544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t97;
if (($addr = $l9 + 2536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t98;
if (($addr = $l9 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = __fdiv($l15, $t99);
if (($addr = $l9 + 2552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = __fdiv($l20, $t100);
} while (false);
$l4 = $l4 + $l5;
$l12 = 4294967295;
do {
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t101;
$t102 = !(($l11 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t102) { break 1; }
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t104 = __loadI32((((($t103 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l12 = $t104;
} while (false);
$l25 = $l4 + $l25;
$l34 = $l5 + $l17;
$l8 = $l30 + $l8;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t105 = ($l12 === 4294967295);
if ($t105) { break 2; }
$l11 = $l12;
$t106 = !(($l11 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t106) { break 3; }
do {
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = (($l12 * 28) & 0xFFFFFFFF);
$t108 = __loadI328U((((($t107 + $l13) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t109 = ($t108 !== 1);
if ($t109) { break 1; }
F873::run(($l9 + 120) & 0xFFFFFFFF, $l14, $l12);
if (($addr = $l9 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t110;
__storeI64($l9 + 296, $l19);
if (($addr = $l9 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 288, $t111);
if (($addr = $l9 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 280, $t112);
$t113 = F299::run(($l9 + 280) & 0xFFFFFFFF, 1248432);
$l18 = $t113;
do {
$t114 = ($l19 < 1);
if ($t114) { break 1; }
F64::run(($l9 + 280) & 0xFFFFFFFF);
} while (false);
$t115 = (($l18 & 1) === 0);
if ($t115) { break 1; }
F2219::run(($l9 + 104) & 0xFFFFFFFF, $l14, $l12, 1243920);
if (($addr = $l9 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t116;
if (($addr = $l9 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t117;
F2219::run(($l9 + 88) & 0xFFFFFFFF, $l14, $l12, 1243992);
if (($addr = $l9 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t118;
if (($addr = $l9 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t119;
F2219::run(($l9 + 72) & 0xFFFFFFFF, $l14, $l12, 1246992);
if (($addr = $l9 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t120;
if (($addr = $l9 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t121;
F2219::run(($l9 + 56) & 0xFFFFFFFF, $l14, $l12, 1240312);
$l17 = $l21 * ((($l19 === 0)) ? (0.0) : $l4);
$t122 = (((int)(($l17 > (0.0)))) === 0);
if ($t122) { break 1; }
if (($addr = $l9 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $l23 * ((($t124 === 0)) ? (0.0) : $t123);
$t125 = (((int)(($l20 > (0.0)))) === 0);
if ($t125) { break 1; }
if (($addr = $l1 + 3608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t126;
$t127 = ($l26 > 255);
if ($t127) { break 1; }
if (($addr = $l1 + 3612) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t128;
$l12 = ($l18 + 10) & 0xFFFFFFFF;
$t129 = ($l12 < $l18);
if ($t129) { break 5; }
$t130 = ($l12 > 560);
if ($t130) { break 1; }
$l4 = $l21 * (((($l16 === 0)) ? (0.0) : $l15) - $l32);
$l15 = $l23 * (((($l27 === 0)) ? (0.0) : $l5) - $l33);
__storeI32($l1 + 3612, $l12);
__storeI32($l1 + 3608, ($l26 + 1) & 0xFFFFFFFF);
$l12 = 4294967295;
do {
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t131;
$t132 = !(($l11 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t132) { break 1; }
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t134 = __loadI32((((($t133 + $l13) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l12 = $t134;
} while (false);
$l15 = $l15 + $l34;
$l5 = $l4 + $l8;
$l4 = 0.0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t135 = ($l12 === 4294967295);
if ($t135) { break 2; }
$l16 = $l12;
$t136 = !(($l16 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t136) { break 8; }
do {
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = (($l12 * 28) & 0xFFFFFFFF);
$t138 = __loadI328U((((($t137 + $l18) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t139 = ($t138 !== 1);
if ($t139) { break 1; }
__storeI64($l9 + 648, 0);
__storeI64($l9 + 640, 0);
__storeI64($l9 + 632, 0);
F753::run($l1, $l2, $l12, $l17, $l20, $l6, 0, 0.0, ($l9 + 632) & 0xFFFFFFFF);
if (($addr = $l9 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t140;
if (($addr = $l9 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t141;
$l19 = $l35;
if (($addr = $l9 + 632) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t142;
$l12 = $l26;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t143 = ($l19 === 0);
if ($t143) { break 2; }
__copy($__bloodpdfEngineM, ($l9 + 528) & 0xFFFFFFFF, $l12, 104);
if (($addr = $l9 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F112::run($l1, ($l9 + 528) & 0xFFFFFFFF, $l5 - $t144, ($l4 + $l15) - $t145);
$l19 = (\is_int($v64 = $l19 + -1) ? $v64 : __add64($l19, -1));
$l12 = ($l12 + 104) & 0xFFFFFFFF;
if (($addr = $l9 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $l4 + $t146;
F113::run(($l9 + 656) & 0xFFFFFFFF, ($l9 + 528) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t147 = __loadI64(0 + 1298456);
$l19 = $t147;
$l36 = $l19 & 4294967295;
__storeI64(0 + 1298456, ((($l36 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l36 + 1) ? $v64 : __add64($l36, 1)))) | ($l19 & -4294967296));
F153::run($l26, ($l26) ? ((($l27 === 0)) ? $l35 : 0) : $l35, $l27);
__storeI6432(0 + 1298456, $l19);
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t148;
} while (false);
$l12 = 4294967295;
$t149 = !(($l16 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t149) { continue 1; }
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t151 = __loadI32((((($t150 + $l18) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l12 = $t151;
continue 1;
}
} while (false);
if (($addr = $l1 + 3612) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t152;
$l18 = ($l12 + 4294967286) & 0xFFFFFFFF;
$t153 = ($l18 > $l12);
if ($t153) { break 7; }
__storeI32($l1 + 3612, $l18);
if (($addr = $l1 + 3608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t154;
$l18 = ($l12 + 4294967295) & 0xFFFFFFFF;
$t155 = ($l18 > $l12);
if ($t155) { break 8; }
__storeI32($l1 + 3608, $l18);
} while (false);
$l12 = 4294967295;
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t156;
$t157 = !(($l11 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t157) { continue 1; }
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t159 = __loadI32((((($t158 + $l13) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l12 = $t159;
continue 1;
}
} while (false);
__storeI64($l9 + 256, 0);
__storeI64($l9 + 248, 0);
__storeF64($l9 + 272, $l25);
__storeF64($l9 + 264, $l31);
F145::run(($l9 + 424) & 0xFFFFFFFF, 13, ($l9 + 248) & 0xFFFFFFFF, $l10, $l7, 0, 0, ($l9 + 656) & 0xFFFFFFFF);
do {
do {
$t160 = ($l28 === 0);
if ($t160) { break 1; }
$t161 = F147::run(($l9 + 424) & 0xFFFFFFFF, ($l1 + 3080) & 0xFFFFFFFF);
$l19 = $t161;
if (($addr = $l1 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t162;
$t163 = !(($l19 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t163) { break 8; }
if (($addr = $l1 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t164;
do {
if (($addr = $l1 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t166 = ($t165 !== 0);
if ($t166) { break 1; }
__storeI64($l9 + 2544, 0);
__storeI64($l9 + 2536, $l11);
__storeI32($l9 + 2532, 0);
__storeI32($l9 + 2528, $l12);
F148::run(($l9 + 2528) & 0xFFFFFFFF, $l11, $l11, 3711649987);
if (($addr = $l9 + 2528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t167;
if (($addr = $l9 + 2536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t168;
if (($addr = $l9 + 2544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 3096, $t169);
__storeI64($l1 + 3088, $l11);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l12);
} while (false);
$l12 = ($l12 + (__mul32((($l19 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l13 = ($l12 + 240) & 0xFFFFFFFF;
if (($addr = $l13) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = ($l12 + 248) & 0xFFFFFFFF;
if (($addr = $l18) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = ($l12 + 256) & 0xFFFFFFFF;
if (($addr = $l26) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F349::run($t170, $t171, $t172);
__storeI64($l26, $l29);
__storeI64($l18, $l28);
__storeI32((($l12 + 244) & 0xFFFFFFFF), $l24);
__storeI32($l13, $l22);
break 2;
} while (false);
F349::run($l22, 0, $l29);
} while (false);
F872::run($l1, ($l9 + 424) & 0xFFFFFFFF, $l3, $l6);
do {
if (($addr = $l9 + 504) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t174 = ($t173 === 0);
if ($t174) { break 1; }
$l12 = 0;
__fill($__bloodpdfEngineM, ($l9 + 2528) & 0xFFFFFFFF, 0, 128);
__storeI328($l9 + 2527, 0);
F667::run(($l9 + 32) & 0xFFFFFFFF, $l14, $l3, ($l9 + 2528) & 0xFFFFFFFF, ($l9 + 2527) & 0xFFFFFFFF);
if (($addr = $l9 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t175;
__storeI64($l9 + 2512, $l19);
if (($addr = $l9 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 2504, $t176);
if (($addr = $l9 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 2496, $t177);
F316::run(($l9 + 2528) & 0xFFFFFFFF);
F674::run(($l9 + 192) & 0xFFFFFFFF, $l14, $l3, 1, ($l9 + 2496) & 0xFFFFFFFF);
do {
$t178 = ($l19 < 1);
if ($t178) { break 1; }
F64::run(($l9 + 2496) & 0xFFFFFFFF);
} while (false);
do {
do {
if (($addr = $l9 + 192) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t179 = \ord($__bloodpdfEngineM[$addr]);
$t180 = $t179;
if ($t180) { break 1; }
$l19 = 0;
$l1 = 1097352;
$l11 = 0;
break 2;
} while (false);
if (($addr = $l9 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t181;
if (($addr = $l9 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t182;
if (($addr = $l9 + 204) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t183;
if (($addr = $l9 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t184;
} while (false);
__storeI64($l9 + 408, $l19);
__storeI32($l9 + 404, $l12);
__storeI32($l9 + 400, $l1);
__storeI64($l9 + 416, $l11);
F65::run(($l9 + 8) & 0xFFFFFFFF, ($l9 + 400) & 0xFFFFFFFF);
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t185;
__storeI64($l9 + 240, $l19);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t186;
__storeI64($l9 + 232, $l16);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 224, $t187);
do {
$t188 = ($l11 < 1);
if ($t188) { break 1; }
F64::run(($l9 + 400) & 0xFFFFFFFF);
} while (false);
$l11 = (($l19 < -6917529027641081856)) ? (((($l19 >> 56) & 255)) & 31) : $l16;
do {
$t189 = ($l19 < 1);
if ($t189) { break 1; }
F64::run(($l9 + 224) & 0xFFFFFFFF);
} while (false);
$t190 = ($l11 !== 0);
if ($t190) { break 1; }
if (($addr = $l9 + 527) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t191 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l9 + 527, $t191 | 2);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l9 + 424) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l9 + 2656) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1855824993, 313);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1855824993, 385);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1855824993, 422);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1855824993, 494);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1855824993, 501);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1855824993, 539);
throw new \RuntimeException('wasm trap: unreachable');
}
}
