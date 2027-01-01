<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1352 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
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
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0;
$l34 = 0;
$l35 = 0.0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l11 = ($__bloodpdfEngineG0 - 1200) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
do {
do {
do {
if (($addr = $l0 + 3608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t0;
$t1 = ($l12 >= 256);
if ($t1) { break 1; }
__storeI32($l0 + 3608, ($l12 + 1) & 0xFFFFFFFF);
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l0 + 3612) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t2;
$l13 = ($l12 + 2) & 0xFFFFFFFF;
$t3 = ($l13 < $l12);
if ($t3) { break 1; }
__storeI32($l0 + 3612, $l13);
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $l3;
$t5 = !(($l14 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN));
if ($t5) { break 2; }
$l12 = ($l0 + 1472) & 0xFFFFFFFF;
do {
do {
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = ($t6 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l13 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$l15 = $t7;
$t8 = ($l15 + 4294967294) & 0xFFFFFFFF;
if ($t8 === 0) { break 1; } elseif ($t8 === 1) { break 29; } else { break 2; }
} while (false);
if (($addr = $l13 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t9;
F471::run(($l11 + 272) & 0xFFFFFFFF, $l12, $l3);
if (($addr = $l11 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t10;
__storeI64($l11 + 928, $l16);
if (($addr = $l11 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 920, $t11);
if (($addr = $l11 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 912, $t12);
F1197::run(($l11 + 320) & 0xFFFFFFFF, $l0, $l1, $l4);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t14 = !(($l4 ^ \PHP_INT_MIN) < ($t13 ^ \PHP_INT_MIN));
if ($t14) { break 4; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1186::run($l2, $l1, ($l11 + 912) & 0xFFFFFFFF, ($t15 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l4, $l8, $l9, 0, 0, ($l11 + 320) & 0xFFFFFFFF, $l10);
$t16 = ($l16 < 1);
if ($t16) { break 28; }
F64::run(($l11 + 912) & 0xFFFFFFFF);
break 28;
} while (false);
if (($addr = $l13 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t17;
F873::run(($l11 + 248) & 0xFFFFFFFF, $l12, $l3);
if (($addr = $l11 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t18;
__storeI64($l11 + 872, $l16);
if (($addr = $l11 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t19;
__storeI64($l11 + 864, $l17);
if (($addr = $l11 + 252) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l11 + 860, $t20);
if (($addr = $l11 + 248) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t21;
__storeI32($l11 + 856, $l18);
do {
do {
$t22 = ($l15 !== 1);
if ($t22) { break 1; }
$t23 = F1353::run(($l11 + 856) & 0xFFFFFFFF);
$t24 = (($t23 & 1) === 0);
if ($t24) { break 2; }
} while (false);
$t25 = ($l16 < 1);
if ($t25) { break 28; }
F64::run(($l11 + 856) & 0xFFFFFFFF);
break 28;
} while (false);
$l15 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t27 = !(($l14 ^ \PHP_INT_MIN) < ($t26 ^ \PHP_INT_MIN));
if ($t27) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t29 = __loadI32((($t28 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t29;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t30;
$l20 = $l15;
$t31 = !(($l20 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t31) { break 4; }
do {
do {
do {
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t32;
$l22 = ($l21 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l22 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t33 = \ord($__bloodpdfEngineM[$addr]);
$l23 = $t33;
$t34 = ($l23 + 4294967277) & 0xFFFFFFFF;
if ($t34 === 0) { break 2; } elseif ($t34 === 1) { break 1; } else { break 3; }
} while (false);
$t35 = ($l16 < 1);
if ($t35) { break 29; }
F64::run(($l11 + 856) & 0xFFFFFFFF);
break 29;
} while (false);
do {
$t36 = ($l16 < 1);
if ($t36) { break 1; }
F64::run(($l11 + 856) & 0xFFFFFFFF);
} while (false);
F937::run(($l11 + 224) & 0xFFFFFFFF, $l12, $l3, $l9);
if (($addr = $l11 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 928, $t37);
if (($addr = $l11 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 920, $t38);
if (($addr = $l11 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 912, $t39);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t41 = !(($l20 ^ \PHP_INT_MIN) < ($t40 ^ \PHP_INT_MIN));
if ($t41) { break 6; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t43 = F1354::run($l0, ($t42 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l3);
$l22 = $t43;
F880::run(($l11 + 208) & 0xFFFFFFFF, $l0, $l3);
do {
$t44 = __loadI648U($l11 + 208);
$t45 = ($t44 === 0);
if ($t45) { break 1; }
F1355::run($l0, $l1, $l2, $l3, $l15, 1, $l5, $l6, $l7, $l8, ($l11 + 912) & 0xFFFFFFFF, $l10);
} while (false);
F1197::run(($l11 + 320) & 0xFFFFFFFF, $l0, $l1, $l4);
$l4 = 4294967295;
do {
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t46;
$t47 = !(($l14 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t47) { break 1; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t49 = __loadI32((((($t48 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l4 = $t49;
} while (false);
$l18 = (($l15 * 3128) & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t50 = ($l4 === 4294967295);
if ($t50) { break 2; }
$l14 = $l4;
$t51 = !(($l14 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t51) { break 9; }
do {
do {
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = (($l4 * 28) & 0xFFFFFFFF);
$l9 = ($t52 + $l13) & 0xFFFFFFFF;
if (($addr = $l9 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t53 = \ord($__bloodpdfEngineM[$addr]);
$t54 = ($t53 !== 2);
if ($t54) { break 1; }
if (($addr = $l9 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t55;
F471::run(($l11 + 184) & 0xFFFFFFFF, $l12, $l4);
if (($addr = $l11 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1080, $t56);
if (($addr = $l11 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1072, $t57);
if (($addr = $l11 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1064, $t58);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t60 = !(($l20 ^ \PHP_INT_MIN) < ($t59 ^ \PHP_INT_MIN));
if ($t60) { break 12; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1186::run($l2, $l1, ($l11 + 1064) & 0xFFFFFFFF, ($t61 + $l18) & 0xFFFFFFFF, $l15, $l9, ($l11 + 912) & 0xFFFFFFFF, 0, 0, ($l11 + 320) & 0xFFFFFFFF, $l10);
if (($addr = $l11 + 1080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t63 = ($t62 < 1);
if ($t63) { break 2; }
F64::run(($l11 + 1064) & 0xFFFFFFFF);
break 2;
} while (false);
F1352::run($l0, $l1, $l2, $l4, $l15, $l5, $l6, $l7, $l8, ($l11 + 912) & 0xFFFFFFFF, $l10);
} while (false);
$l4 = 4294967295;
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t64;
$t65 = !(($l14 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t65) { continue 1; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t67 = __loadI32((((($t66 + $l13) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l4 = $t67;
continue 1;
}
} while (false);
F881::run(($l11 + 168) & 0xFFFFFFFF, $l0, $l3);
do {
do {
do {
$t68 = __loadI648U($l11 + 168);
$t69 = ($t68 === 0);
if ($t69) { break 1; }
F1355::run($l0, $l1, $l2, $l3, $l15, 0, $l5, $l6, $l7, $l8, ($l11 + 912) & 0xFFFFFFFF, $l10);
if (($addr = $l11 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t71 = ($t70 >= 1);
if ($t71) { break 2; }
break 3;
} while (false);
if (($addr = $l11 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t73 = ($t72 < 1);
if ($t73) { break 2; }
} while (false);
F64::run(($l11 + 912) & 0xFFFFFFFF);
} while (false);
F1356::run($l0, $l22);
break 28;
} while (false);
$l24 = ($l11 + 360) & 0xFFFFFFFF;
do {
do {
do {
if (($addr = $l22 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t74 = \ord($__bloodpdfEngineM[$addr]);
$t75 = ($t74 + 4294967294) & 0xFFFFFFFF;
if ($t75 === 0) { break 2; } elseif ($t75 === 1) { break 1; } else { break 3; }
} while (false);
do {
$t76 = ($l16 < 1);
if ($t76) { break 1; }
F64::run(($l11 + 856) & 0xFFFFFFFF);
} while (false);
$l4 = 0;
do {
if (($addr = $l0 + 3232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t77;
$t78 = ($l16 === 0);
if ($t78) { break 1; }
if (($addr = $l0 + 3224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t80 = __loadI32((((($t79 + (((($l16 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l4 = $t80;
} while (false);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l24 + 16, $t81);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l24, $t82);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l24 + 8, $t83);
__storeI328($l11 + 320, 0);
do {
do {
if (($addr = $l11 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t84;
$t85 = ($l16 > 0);
if ($t85) { break 1; }
$t86 = ($l16 !== -5764607523034234880);
if ($t86) { break 2; }
} while (false);
F73::run($l24);
} while (false);
__storeI32($l11 + 440, $l3);
__storeI32($l11 + 444, 0);
__storeI3216($l11 + 452, 0);
__storeI32($l11 + 384, 1097352);
__fill($__bloodpdfEngineM, ($l11 + 388) & 0xFFFFFFFF, 0, 52);
__storeI32($l11 + 448, $l4);
F485::run(($l0 + 3200) & 0xFFFFFFFF, ($l11 + 320) & 0xFFFFFFFF);
break 29;
} while (false);
do {
$t87 = ($l16 < 1);
if ($t87) { break 1; }
F64::run(($l11 + 856) & 0xFFFFFFFF);
} while (false);
$l4 = 0;
do {
if (($addr = $l0 + 3232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t88;
$t89 = ($l16 === 0);
if ($t89) { break 1; }
if (($addr = $l0 + 3224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t91 = __loadI32((((($t90 + (((($l16 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l4 = $t91;
} while (false);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l24 + 16, $t92);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l24, $t93);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l24 + 8, $t94);
__storeI328($l11 + 320, 0);
do {
do {
if (($addr = $l11 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t95;
$t96 = ($l16 > 0);
if ($t96) { break 1; }
$t97 = ($l16 !== -5764607523034234880);
if ($t97) { break 2; }
} while (false);
F73::run($l24);
} while (false);
__storeI32($l11 + 440, $l3);
__storeI32($l11 + 444, 0);
__storeI3216($l11 + 452, 0);
__storeI32($l11 + 384, 1097352);
__fill($__bloodpdfEngineM, ($l11 + 388) & 0xFFFFFFFF, 0, 52);
__storeI32($l11 + 448, $l4);
F485::run(($l0 + 3176) & 0xFFFFFFFF, ($l11 + 320) & 0xFFFFFFFF);
break 28;
} while (false);
do {
if (($addr = $l22 + 3115) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t98 = \ord($__bloodpdfEngineM[$addr]);
$t99 = ($t98 !== 1);
if ($t99) { break 1; }
if (($addr = $l0 + 3668) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t100 = \ord($__bloodpdfEngineM[$addr]);
$t101 = $t100 & 1;
if ($t101) { break 1; }
do {
$t102 = ($l16 < 1);
if ($t102) { break 1; }
F64::run(($l11 + 856) & 0xFFFFFFFF);
} while (false);
F1357::run($l0, $l1, $l2, $l3, $l15, $l4, $l5, $l9, $l10);
break 28;
} while (false);
do {
$t103 = __loadI64((($l22 + 2592) & 0xFFFFFFFF));
$l25 = $t103;
$t104 = __loadI64((($l22 + 2584) & 0xFFFFFFFF));
$t105 = (((($l25 < -6917529027641081856)) ? (((($l25 >> 56) & 255)) & 31) : $t104) === 0);
if ($t105) { break 1; }
if (($addr = $l0 + 3669) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t106 = \ord($__bloodpdfEngineM[$addr]);
$t107 = $t106 & 1;
if ($t107) { break 1; }
do {
$t108 = ($l16 < 1);
if ($t108) { break 1; }
F64::run(($l11 + 856) & 0xFFFFFFFF);
} while (false);
$t109 = F1358::run($l0, $l1, $l3, $l15, $l9);
$l10 = $t109;
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t111 = !(($l4 ^ \PHP_INT_MIN) < ($t110 ^ \PHP_INT_MIN));
if ($t111) { break 9; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($t112 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l3 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t114 = __loadI64((($l3 + 1960) & 0xFFFFFFFF));
if (($addr = $l3 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t116 = \ord($__bloodpdfEngineM[$addr]);
$t117 = F1173::run($l1, $t113, $t114, $t115, $t116, 100.0);
$l4 = $t117;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t118;
__storeI64($l11 + 924, 0);
__storeI32($l11 + 920, 1097352);
__storeI328($l11 + 912, 0);
__storeI64($l11 + 932, 0);
__storeI32($l11 + 940, 0);
F1205::run(($l11 + 320) & 0xFFFFFFFF, $l3);
F1191::run($l2, ($l11 + 912) & 0xFFFFFFFF, ($l11 + 320) & 0xFFFFFFFF, $l4, 0.0, 0.0, 0.0, 0.0, $l9);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t119;
$t120 = !(($l16 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t120) { break 10; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t121;
do {
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t123 = ($t122 !== 0);
if ($t123) { break 1; }
__storeI64($l11 + 896, 0);
__storeI64($l11 + 888, $l14);
__storeI32($l11 + 884, 0);
__storeI32($l11 + 880, $l3);
F1182::run(($l11 + 880) & 0xFFFFFFFF, $l14, $l14, 3654861445);
if (($addr = $l11 + 880) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t124;
if (($addr = $l11 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t125;
if (($addr = $l11 + 896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t126);
__storeI64($l2 + 8, $l14);
__storeI32($l2 + 4, 0);
__storeI32($l2, $l3);
} while (false);
__storeI32((((($l3 + (__mul32((($l16 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF) + 340) & 0xFFFFFFFF), $l10);
break 28;
} while (false);
do {
$t127 = __loadI328U((($l22 + 3087) & 0xFFFFFFFF));
$l22 = $t127;
$t128 = ($l22 === 0);
if ($t128) { break 1; }
do {
$t129 = ($l16 < 1);
if ($t129) { break 1; }
F64::run(($l11 + 856) & 0xFFFFFFFF);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t130;
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t131;
} while (false);
$t132 = !(($l20 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t132) { break 11; }
$t133 = !(($l4 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t133) { break 12; }
$t134 = __loadI328U((((($l21 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3088) & 0xFFFFFFFF));
$l10 = $t134;
$l4 = ($l21 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l4 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t136 = __loadI64((($l4 + 1960) & 0xFFFFFFFF));
if (($addr = $l4 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t138 = \ord($__bloodpdfEngineM[$addr]);
$t139 = F1173::run($l1, $t135, $t136, $t137, $t138, 100.0);
$l12 = $t139;
$l1 = ($l11 + 928) & 0xFFFFFFFF;
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t140);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t141);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t142);
do {
do {
if (($addr = $l11 + 944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t143;
$t144 = ($l16 > 0);
if ($t144) { break 1; }
$t145 = ($l16 !== -5764607523034234880);
if ($t145) { break 2; }
} while (false);
F73::run($l1);
} while (false);
__storeI64($l11 + 964, 0);
__storeI32($l11 + 960, 1097352);
__storeI32($l11 + 952, 4294967295);
__storeI328($l11 + 925, $l10);
__storeI328($l11 + 924, $l22);
__storeI32($l11 + 920, $l3);
__storeI328($l11 + 912, 9);
__storeI64($l11 + 972, 0);
__storeI32($l11 + 980, 0);
F1205::run(($l11 + 320) & 0xFFFFFFFF, $l4);
F1191::run($l2, ($l11 + 912) & 0xFFFFFFFF, ($l11 + 320) & 0xFFFFFFFF, $l12, 0.0, 0.0, 0.0, 0.0, $l9);
break 28;
} while (false);
F937::run(($l11 + 144) & 0xFFFFFFFF, $l12, $l3, $l9);
if (($addr = $l11 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 848, $t146);
if (($addr = $l11 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 840, $t147);
if (($addr = $l11 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 832, $t148);
do {
$l9 = (int)(($l16 < -6917529027641081856));
$l17 = __add64((($l9) ? (((($l16 >> 56) & 255)) & 31) : $l17), -2);
$t149 = ((1 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t149) { break 1; }
$l9 = ($l9) ? (($l11 + 856) & 0xFFFFFFFF) : $l18;
do {
do {
$t150 = ($l17 & 0xFFFFFFFF);
if ($t150 === 0) { break 1; } elseif ($t150 === 1) { break 2; } else { break 1; }
} while (false);
if (($addr = $l9) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t152 = ($t151 !== 29282);
if ($t152) { break 2; }
do {
$t153 = ($l16 < 1);
if ($t153) { break 1; }
F64::run(($l11 + 856) & 0xFFFFFFFF);
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t155 = !(($l20 ^ \PHP_INT_MIN) < ($t154 ^ \PHP_INT_MIN));
if ($t155) { break 14; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1359::run($l2, $l1, ($t156 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l11 + 832) & 0xFFFFFFFF, 1);
do {
if (($addr = $l11 + 848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t158 = ($t157 < 1);
if ($t158) { break 1; }
F64::run(($l11 + 832) & 0xFFFFFFFF);
} while (false);
__storeI328($l10, 0);
break 29;
} while (false);
$t159 = F21::run($l9, 1053963, 3);
$t160 = $t159;
if ($t160) { break 1; }
do {
$t161 = ($l16 < 1);
if ($t161) { break 1; }
F64::run(($l11 + 856) & 0xFFFFFFFF);
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t163 = !(($l20 ^ \PHP_INT_MIN) < ($t162 ^ \PHP_INT_MIN));
if ($t163) { break 14; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1359::run($l2, $l1, ($t164 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l11 + 832) & 0xFFFFFFFF, 0);
if (($addr = $l11 + 848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t166 = ($t165 < 1);
if ($t166) { break 28; }
F64::run(($l11 + 832) & 0xFFFFFFFF);
break 28;
} while (false);
$t167 = F1166::run(($l11 + 856) & 0xFFFFFFFF, $l13);
$l9 = $t167;
do {
$t168 = ($l16 < 1);
if ($t168) { break 1; }
F64::run(($l11 + 856) & 0xFFFFFFFF);
} while (false);
do {
do {
$t169 = $l9 & 1;
if ($t169) { break 1; }
$t170 = ($l23 > 9);
if ($t170) { break 2; }
$t171 = ((((1 << ($l23 & 31)) & 0xFFFFFFFF) & 680) === 0);
if ($t171) { break 2; }
} while (false);
__fill($__bloodpdfEngineM, ($l11 + 320) & 0xFFFFFFFF, 0, 112);
__storeI64($l11 + 904, 0);
__storeI64($l11 + 896, 0);
__storeI64($l11 + 888, 0);
__storeI64($l11 + 880, 0);
do {
do {
$t172 = F483::run($l12, $l3, 1243848);
$t173 = (($t172 & 1) === 0);
if ($t173) { break 1; }
F1224::run(($l11 + 320) & 0xFFFFFFFF, $l0, $l1, $l3, $l5, $l6, ($l11 + 832) & 0xFFFFFFFF, 0, 0.0);
if (($addr = $l11 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t174;
break 2;
} while (false);
F1360::run(($l11 + 320) & 0xFFFFFFFF, $l0, $l1, $l3, $l5, $l6, ($l11 + 832) & 0xFFFFFFFF);
__storeI64($l11 + 424, -4616189618054758400);
$l26 = -1.0;
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 1096) & 0xFFFFFFFF, ($l11 + 320) & 0xFFFFFFFF, 104);
$l9 = 0;
__fill($__bloodpdfEngineM, ($l11 + 320) & 0xFFFFFFFF, 0, 104);
if (($addr = $l11 + 1184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l23 = $t175;
$l21 = ($l0 + 2000) & 0xFFFFFFFF;
F110::run(($l11 + 1064) & 0xFFFFFFFF, $l23, $l21);
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t177 = !(($l14 ^ \PHP_INT_MIN) < ($t176 ^ \PHP_INT_MIN));
if ($t177) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t179 = __loadI32((($t178 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t179;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t181 = !(($l9 ^ \PHP_INT_MIN) < ($t180 ^ \PHP_INT_MIN));
if ($t181) { break 15; }
if (($addr = $l11 + 1064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t182;
if (($addr = $l11 + 1120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t183;
if (($addr = $l11 + 1080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t184;
if (($addr = $l11 + 1072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t185;
if (($addr = $l11 + 1088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t186;
if (($addr = $l11 + 1112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t187;
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t188;
F1197::run(($l11 + 1032) & 0xFFFFFFFF, $l0, $l1, $l4);
$l4 = ($l13 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l4 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t190 = __loadI64((($l4 + 1960) & 0xFFFFFFFF));
if (($addr = $l4 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t192 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 2960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t194 = F1173::run($l1, $t189, $t190, $t191, $t192, $t193);
$l15 = $t194;
$t195 = F1174::run($l1, $l15, $l4);
$l32 = $t195;
$l18 = 0;
do {
do {
$t196 = F483::run($l12, $l3, 1243968);
$t197 = $t196 & 1;
if ($t197) { break 1; }
$l14 = 0;
$l9 = 1097352;
$l13 = 0;
$l16 = 0;
break 2;
} while (false);
F666::run(($l11 + 880) & 0xFFFFFFFF, $l12, $l3, 1246128);
do {
do {
if (($addr = $l11 + 880) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t198 = \ord($__bloodpdfEngineM[$addr]);
$t199 = $t198;
if ($t199) { break 1; }
$l20 = 0;
$l16 = 4;
$l9 = 0;
$l13 = 1050532;
break 2;
} while (false);
if (($addr = $l11 + 904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t200;
if (($addr = $l11 + 896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t201;
if (($addr = $l11 + 892) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t202;
if (($addr = $l11 + 888) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t203;
} while (false);
__storeI64($l11 + 992, $l16);
__storeI32($l11 + 988, $l9);
__storeI32($l11 + 984, $l13);
__storeI64($l11 + 1000, $l20);
F670::run(($l11 + 32) & 0xFFFFFFFF, ($l11 + 984) & 0xFFFFFFFF);
if (($addr = $l11 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t204;
if (($addr = $l11 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t205 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t205;
if (($addr = $l11 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t206 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t206;
if (($addr = $l11 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t207;
$t208 = ($l20 < 1);
if ($t208) { break 1; }
F64::run(($l11 + 984) & 0xFFFFFFFF);
} while (false);
__storeI32($l11 + 1012, $l13);
__storeI32($l11 + 1008, $l9);
__storeI64($l11 + 1024, $l16);
__storeI64($l11 + 1016, $l14);
do {
do {
$l20 = (($l16 < -6917529027641081856)) ? (((($l16 >> 56) & 255)) & 31) : $l14;
$l14 = (\is_int($v64 = $l20 + -5) ? $v64 : __add64($l20, -5));
$t209 = !((3 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t209) { break 1; }
$l13 = 0;
break 2;
} while (false);
$l13 = 0;
do {
do {
$t210 = ($l14 & 0xFFFFFFFF);
if ($t210 === 0) { break 2; } elseif ($t210 === 1) { break 3; } elseif ($t210 === 2) { break 3; } elseif ($t210 === 3) { break 1; } else { break 2; }
} while (false);
$t211 = __loadI64(((($l16 < -6917529027641081856)) ? (($l11 + 1008) & 0xFFFFFFFF) : $l9));
$l13 = (int)(($t211 === 8678263220334848099));
break 2;
} while (false);
do {
do {
$l18 = (($l16 < -6917529027641081856)) ? (($l11 + 1008) & 0xFFFFFFFF) : $l9;
$t212 = F21::run($l18, 1054359, 5);
$t213 = ($t212 === 0);
if ($t213) { break 1; }
$l13 = 0;
$t214 = F21::run($l18, 1058812, 5);
$t215 = $t214;
if ($t215) { break 2; }
} while (false);
$l13 = 1;
} while (false);
$t216 = F21::run($l18, 1053372, 5);
$l18 = (int)(($t216 === 0));
} while (false);
$t217 = F483::run($l12, $l3, 1243968);
$t218 = (($t217 & 1) === 0);
if ($t218) { break 16; }
$t219 = $l13;
if ($t219) { break 17; }
do {
$t220 = $l18;
if ($t220) { break 1; }
$l22 = 1;
do {
$t221 = ($l20 !== 6);
if ($t221) { break 1; }
$t222 = F21::run((($l16 < -6917529027641081856)) ? (($l11 + 1008) & 0xFFFFFFFF) : $l9, 1054891, 6);
$l22 = (int)(($t222 !== 0));
} while (false);
$t223 = ($l16 >= 1);
if ($t223) { break 27; }
break 28;
} while (false);
$l22 = 0;
$t224 = ($l16 < 1);
if ($t224) { break 27; }
break 26;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t226 = !(($l20 ^ \PHP_INT_MIN) < ($t225 ^ \PHP_INT_MIN));
if ($t226) { break 17; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t227 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = (($l15 * 3128) & 0xFFFFFFFF);
$t228 = F1354::run($l0, ($t227 + $l9) & 0xFFFFFFFF, $l3);
$l33 = $t228;
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t229;
$t230 = !(($l20 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t230) { break 18; }
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t231;
$l34 = 0;
do {
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t232;
$t233 = F154::run(($l13 + $l9) & 0xFFFFFFFF);
$t234 = (($t233 & 1) === 0);
if ($t234) { break 1; }
$t235 = F1361::run($l0, $l3, 0);
$l34 = $t235;
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t236 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t236;
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t237 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t237;
} while (false);
$t238 = !(($l20 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t238) { break 19; }
$t239 = !(($l4 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t239) { break 20; }
$l18 = 1;
do {
$l9 = ($l13 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l9 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t240;
$l13 = ($l13 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l13 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t241;
$t242 = ($l26 > ($l27 + (0.01)));
if ($t242) { break 1; }
$l18 = 1;
if (($addr = $l9 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t243 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t243;
if (($addr = $l9 + 3050) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t244 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l13 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t246 = ($t244) ? ($l26 * $l35) : $l35;
$l26 = $t245;
if (($addr = $l13 + 3050) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t247 = \ord($__bloodpdfEngineM[$addr]);
$t248 = ($t246 > ((($t247) ? ($l27 * $l26) : $l26) + (0.01)));
if ($t248) { break 1; }
$l18 = 0;
} while (false);
do {
do {
$t249 = F134::run($l9, $l5);
$l36 = $l34 | $t249;
$t250 = (($l36 & 1) === 0);
if ($t250) { break 1; }
F1196::run(($l11 + 592) & 0xFFFFFFFF, $l0, $l1, $l2, $l15, $l4, $l5, ($l11 + 832) & 0xFFFFFFFF);
$l13 = 1;
if (($addr = $l11 + 816) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t251 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l37 = $t251;
break 2;
} while (false);
do {
do {
$t252 = $l18;
if ($t252) { break 1; }
$l13 = 0;
break 2;
} while (false);
if (($addr = $l9 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t253 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t254 = __loadI64((($l9 + 1960) & 0xFFFFFFFF));
if (($addr = $l9 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t255 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t256 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l9 + 2960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t257 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t258 = F1173::run($l1, $t253, $t254, $t255, $t256, $t257);
$l18 = $t258;
if (($addr = $l9 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t259 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t260 = F116::run($l1, $l18, $t259);
$l26 = $t260;
if (($addr = $l9 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t262 = F117::run($l1, $l18, $t261);
$l27 = $t262;
$t263 = F1174::run($l1, $l18, $l9);
$l35 = $t263;
F1197::run(($l11 + 1064) & 0xFFFFFFFF, $l0, $l1, $l4);
__storeI64($l11 + 332, 0);
__storeI32($l11 + 328, 1097352);
$l13 = 0;
__storeI328($l11 + 320, 0);
__storeI64($l11 + 340, 0);
__storeI32($l11 + 348, 0);
F1205::run(($l11 + 912) & 0xFFFFFFFF, $l9);
F1362::run($l2, ($l11 + 320) & 0xFFFFFFFF, ($l11 + 912) & 0xFFFFFFFF, 4294967295, 4294967295, $l18, 0.0, $l26, -$l27, $l35, ($l11 + 1064) & 0xFFFFFFFF, ($l11 + 832) & 0xFFFFFFFF, 0, 0.0, 0.0);
} while (false);
} while (false);
__storeI328($l11 + 584, $l13);
do {
$t264 = (($l34 & 1) === 0);
if ($t264) { break 1; }
F133::run(($l0 + 3224) & 0xFFFFFFFF, $l37);
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t265 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t266 = !(($l20 ^ \PHP_INT_MIN) < ($t265 ^ \PHP_INT_MIN));
if ($t266) { break 21; }
__storeI64($l11 + 1012, 0);
__storeI32($l11 + 1008, 1097352);
__storeI64($l11 + 1020, 0);
__storeI32($l11 + 1028, 0);
do {
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t267 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t267 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t268 = __loadI328U((($l9 + 3106) & 0xFFFFFFFF));
$l38 = $t268;
$t269 = ($l38 === 0);
if ($t269) { break 1; }
if (($addr = $l9 + 3104) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t270 = \ord($__bloodpdfEngineM[$addr]);
$l22 = $t270;
if (($addr = $l9 + 3105) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t271 = \ord($__bloodpdfEngineM[$addr]);
$l21 = $t271;
$l13 = 1048916;
$l18 = 1048912;
$l16 = 3;
do {
do {
do {
do {
do {
do {
$t272 = ($l38 + 4294967295) & 0xFFFFFFFF;
if ($t272 === 0) { break 4; } elseif ($t272 === 1) { break 1; } elseif ($t272 === 2) { break 2; } elseif ($t272 === 3) { break 3; } elseif ($t272 === 4) { break 6; } else { break 4; }
} while (false);
$l13 = ($l21 & 1) ? 1048916 : (($l22 & 255) ? 1048920 : 1048947);
break 5;
} while (false);
$l13 = ($l22 & 255) ? 1048865 : 1048879;
break 3;
} while (false);
$l13 = $l22 & 255;
$l13 = ($l21 & 1) ? (($l13) ? 1048855 : 1048869) : (($l13) ? 1048862 : 1048876);
$l18 = 1048909;
$l16 = 6;
break 3;
} while (false);
$l13 = ($l22 & 255) ? 1048894 : 1048905;
} while (false);
$l18 = 1048886;
} while (false);
__storeI64($l11 + 1000, 0);
__storeI64($l11 + 992, $l16);
__storeI32($l11 + 988, 0);
__storeI32($l11 + 984, $l13);
F1363::run($l2, $l1, $l9, ($l11 + 984) & 0xFFFFFFFF);
__storeI64($l11 + 1024, 0);
__storeI64($l11 + 1016, $l16);
__storeI32($l11 + 1012, 0);
__storeI32($l11 + 1008, $l18);
} while (false);
F880::run(($l11 + 128) & 0xFFFFFFFF, $l0, $l3);
do {
$t273 = __loadI648U($l11 + 128);
$t274 = ($t273 === 0);
if ($t274) { break 1; }
F1355::run($l0, $l1, $l2, $l3, $l15, 1, $l5, $l6, $l7, $l8, ($l11 + 832) & 0xFFFFFFFF, $l10);
} while (false);
F1197::run(($l11 + 1032) & 0xFFFFFFFF, $l0, $l1, $l4);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t276 = !(($l20 ^ \PHP_INT_MIN) < ($t275 ^ \PHP_INT_MIN));
if ($t276) { break 22; }
$l13 = 1;
do {
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t277 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($t277 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l4 + 3058) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t278 = \ord($__bloodpdfEngineM[$addr]);
$l23 = $t278;
$t279 = ($l23 !== 1);
if ($t279) { break 1; }
$t280 = __loadI328U((($l4 + 2568) & 0xFFFFFFFF));
$l13 = (int)(($t280 !== 0));
$l22 = 1;
break 24;
} while (false);
$l22 = (int)(($l23 === 4));
do {
$t281 = $l23;
if ($t281 === 0) { break 1; } elseif ($t281 === 1) { break 24; } elseif ($t281 === 2) { break 24; } elseif ($t281 === 3) { break 24; } elseif ($t281 === 4) { break 1; } else { break 24; }
} while (false);
$l39 = 0;
$t282 = __loadI328U((($l4 + 2568) & 0xFFFFFFFF));
$l9 = $t282;
$l13 = (int)(($l9 !== 0));
$t283 = ($l23 === 4);
if ($t283) { break 23; }
$t284 = $l9;
if ($t284) { break 23; }
$l31 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
break 24;
} while (false);
F45::run(1822462048, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1827430722, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1827430722, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1827430722, 81);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1827430722, 119);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1827430722, 165);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1827430722, 186);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1827430722, 370);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1827430722, 402);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1827430722, 426);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1827430722, 435);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1827430722, 488);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1827430722, 511);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1353416569, 55);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l22 = 0;
$t285 = ($l16 >= 1);
if ($t285) { break 10; }
break 11;
} while (false);
$l22 = 0;
$t286 = ($l16 >= 1);
if ($t286) { break 9; }
break 10;
} while (false);
F48::run(1827430722, 565);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1827430722, 578);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1827430722, 591);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1827430722, 599);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1827430722, 711);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1827430722, 782);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l4 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t287 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t288 = __loadI64((($l4 + 1960) & 0xFFFFFFFF));
if (($addr = $l4 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t289 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t290 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 2960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t291 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t292 = F1173::run($l1, $t287, $t288, $t289, $t290, $t291);
$l9 = $t292;
if (($addr = $l4 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t293 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t294 = F116::run($l1, $l9, $t293);
$l26 = $t294;
if (($addr = $l4 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t295 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t296 = F117::run($l1, $l9, $t295);
$l35 = $t296;
$l28 = -$l35;
$l18 = 0;
$t297 = F1174::run($l1, $l9, $l4);
$l27 = $t297;
do {
$t298 = ($l9 < 14);
if ($t298) { break 1; }
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t299 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = (int)(__ltu64(((($l9 + 4294967282) & 0xFFFFFFFF)), $t299));
} while (false);
F140::run(($l11 + 112) & 0xFFFFFFFF, $l18, $l27, $l26, $l28);
if (($addr = $l11 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t300 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t300 - $l35;
if (($addr = $l11 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t301 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $l26 + $t301;
do {
do {
$t302 = $l13;
if ($t302) { break 1; }
$l31 = 0.0;
break 2;
} while (false);
if (($addr = $l11 + 1032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t303 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t304 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t305 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t306 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t307 = F111::run($l23, ($l4 + 2552) & 0xFFFFFFFF, $l30, $l29, $l27, $t303, $t304, $t305, $t306);
$l31 = $t307;
} while (false);
$l39 = $l22;
} while (false);
$l4 = 4294967295;
do {
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t308 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t308;
$t309 = !(($l14 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t309) { break 1; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t310 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t311 = __loadI32((((($t310 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l4 = $t311;
} while (false);
$l40 = ($l11 + 820) & 0xFFFFFFFF;
$l32 = \abs($l31);
$l41 = (($l15 * 3128) & 0xFFFFFFFF);
$l24 = (int)(($l23 === 1));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t312 = ($l4 === 4294967295);
if ($t312) { break 1; }
$l19 = $l4;
$t313 = !(($l19 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t313) { break 2; }
do {
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t314 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l42 = (($l4 * 28) & 0xFFFFFFFF);
$l9 = ($t314 + $l42) & 0xFFFFFFFF;
if (($addr = $l9 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t315 = \ord($__bloodpdfEngineM[$addr]);
$t316 = ($t315 !== 2);
if ($t316) { break 1; }
if (($addr = $l9 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t317 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t317;
F471::run(($l11 + 72) & 0xFFFFFFFF, $l12, $l4);
if (($addr = $l11 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t318 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 576, $t318);
if (($addr = $l11 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t319 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 568, $t319);
if (($addr = $l11 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t320 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 560, $t320);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t321 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t322 = !(($l20 ^ \PHP_INT_MIN) < ($t321 ^ \PHP_INT_MIN));
if ($t322) { break 4; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t323 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1186::run($l2, $l1, ($l11 + 560) & 0xFFFFFFFF, ($t323 + $l41) & 0xFFFFFFFF, $l15, $l9, ($l11 + 832) & 0xFFFFFFFF, 0, 0, ($l11 + 1032) & 0xFFFFFFFF, $l10);
if (($addr = $l11 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t324 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t325 = ($t324 < 1);
if ($t325) { break 10; }
F64::run(($l11 + 560) & 0xFFFFFFFF);
break 10;
} while (false);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t326 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t326;
F1352::run($l0, $l1, $l2, $l4, $l15, $l5, $l6, $l7, $l8, ($l11 + 832) & 0xFFFFFFFF, $l10);
do {
$t327 = ($l39 === 0);
if ($t327) { break 1; }
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t328 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t328;
$l14 = ((($l14 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN))) ? $l16 : $l14;
$l4 = __mul32((($l16 & 0xFFFFFFFF)), 352);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t329 = ($l14 === $l16);
if ($t329) { break 11; }
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t330 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t330;
$t331 = !(($l16 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t331) { break 6; }
do {
do {
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t332 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t332;
$l9 = ($l13 + $l4) & 0xFFFFFFFF;
$t333 = __loadI328U((($l9 + 132) & 0xFFFFFFFF));
$l18 = $t333;
$t334 = ($l18 + 4294967295) & 0xFFFFFFFF;
if ($t334 === 0) { break 2; } elseif ($t334 === 1) { break 1; } elseif ($t334 === 2) { break 1; } elseif ($t334 === 3) { break 2; } else { break 1; }
} while (false);
$l22 = 0;
do {
$t335 = __loadI32((($l9 + 324) & 0xFFFFFFFF));
$l21 = $t335;
$t336 = ($l21 < 14);
if ($t336) { break 1; }
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t337 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = (int)(__ltu64(((($l21 + 4294967282) & 0xFFFFFFFF)), $t337));
} while (false);
$t338 = __loadF64((($l9 + 216) & 0xFFFFFFFF));
$l26 = $t338;
$t339 = __loadF64((($l9 + 200) & 0xFFFFFFFF));
$l27 = $t339;
$t340 = __loadF64((($l9 + 208) & 0xFFFFFFFF));
$l35 = $t340;
F140::run(($l11 + 96) & 0xFFFFFFFF, $l22, $l26, $l27, $l35);
if (($addr = $l11 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t341 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $l27 + $t341;
if (($addr = $l11 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t342 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t342 + $l35;
$t343 = __loadF64((($l9 + 224) & 0xFFFFFFFF));
$l28 = $t343;
$t344 = __loadF64((($l9 + 232) & 0xFFFFFFFF));
$t345 = __loadF64((($l9 + 240) & 0xFFFFFFFF));
$t346 = __loadF64((($l9 + 248) & 0xFFFFFFFF));
$t347 = __loadF64((($l9 + 256) & 0xFFFFFFFF));
$t348 = F111::run($l18, ($l9 + 72) & 0xFFFFFFFF, $l27, $l35, (($l28 > (0.0))) ? $l28 : $l26, $t344, $t345, $t346, $t347);
$t349 = __loadF64((($l9 + 304) & 0xFFFFFFFF));
$l26 = $t348 + ((($l24) ? ($l30 - $l27) : ($l35 - $l29)) + $t349);
do {
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t350 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t351 = ($t350 !== 0);
if ($t351) { break 1; }
__storeI64($l11 + 896, 0);
__storeI64($l11 + 888, $l17);
__storeI32($l11 + 884, 0);
__storeI32($l11 + 880, $l13);
F1182::run(($l11 + 880) & 0xFFFFFFFF, $l17, $l17, 3654861445);
if (($addr = $l11 + 880) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t352 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t352;
if (($addr = $l11 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t353 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t353;
if (($addr = $l11 + 896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t354 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t354);
__storeI64($l2 + 8, $l17);
__storeI32($l2 + 4, 0);
__storeI32($l2, $l13);
} while (false);
__storeF64((((($l13 + $l4) & 0xFFFFFFFF) + 304) & 0xFFFFFFFF), $l26);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t355 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI328((((($t355 + $l4) & 0xFFFFFFFF) + 132) & 0xFFFFFFFF), $l23);
__storeI64($l11 + 296, 0);
__storeI64($l11 + 304, 0);
__storeI328($l11 + 312, 0);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t356 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t356;
$t357 = !(($l16 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t357) { break 8; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t358 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t358;
do {
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t359 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t360 = ($t359 !== 0);
if ($t360) { break 1; }
__storeI64($l11 + 896, 0);
__storeI64($l11 + 888, $l17);
__storeI32($l11 + 884, 0);
__storeI32($l11 + 880, $l9);
F1182::run(($l11 + 880) & 0xFFFFFFFF, $l17, $l17, 3654861445);
if (($addr = $l11 + 880) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t361 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t361;
if (($addr = $l11 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t362 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t362;
if (($addr = $l11 + 896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t363 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t363);
__storeI64($l2 + 8, $l17);
__storeI32($l2 + 4, 0);
__storeI32($l2, $l9);
} while (false);
$l9 = ($l9 + $l4) & 0xFFFFFFFF;
if (($addr = $l11 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t364 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l9 + 88) & 0xFFFFFFFF), $t364);
if (($addr = $l11 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t365 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l9 + 80) & 0xFFFFFFFF), $t365);
if (($addr = $l11 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t366 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64((($l9 + 72) & 0xFFFFFFFF), $t366);
} while (false);
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
$l4 = ($l4 + 352) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t367 = ($l32 > (0.001));
if ($t367) { break 8; }
break 9;
} while (false);
F881::run(($l11 + 56) & 0xFFFFFFFF, $l0, $l3);
do {
do {
do {
$t368 = __loadI648U($l11 + 56);
$t369 = ($t368 === 0);
if ($t369) { break 1; }
F1355::run($l0, $l1, $l2, $l3, $l15, 0, $l5, $l6, $l7, $l8, ($l11 + 832) & 0xFFFFFFFF, $l10);
if (($addr = $l11 + 848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t370 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t371 = ($t370 >= 1);
if ($t371) { break 2; }
break 3;
} while (false);
if (($addr = $l11 + 848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t372 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t373 = ($t372 < 1);
if ($t373) { break 2; }
} while (false);
F64::run(($l11 + 832) & 0xFFFFFFFF);
} while (false);
do {
$t374 = ($l38 === 0);
if ($t374) { break 1; }
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t375 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t376 = !(($l20 ^ \PHP_INT_MIN) < ($t375 ^ \PHP_INT_MIN));
if ($t376) { break 6; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t377 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1363::run($l2, $l1, ($t377 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l11 + 1008) & 0xFFFFFFFF);
} while (false);
do {
$t378 = (($l36 & 1) === 0);
if ($t378) { break 1; }
__copy($__bloodpdfEngineM, ($l11 + 320) & 0xFFFFFFFF, ($l11 + 592) & 0xFFFFFFFF, 224);
__storeI32($l11 + 544, $l37);
if (($addr = $l40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t379 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 548, $t379);
if (($addr = $l40 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t380 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l11 + 556, $t380);
F1198::run($l2, ($l11 + 320) & 0xFFFFFFFF);
F64::run(($l11 + 392) & 0xFFFFFFFF);
$t381 = (($l34 & 1) === 0);
if ($t381) { break 1; }
$t382 = F1220::run(($l0 + 3224) & 0xFFFFFFFF);
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t383 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t384 = !(($l20 ^ \PHP_INT_MIN) < ($t383 ^ \PHP_INT_MIN));
if ($t384) { break 6; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t385 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1364::run($l2, $l25, ($t385 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l5, $l7, $l8);
F1356::run($l0, $l33);
break 13;
} while (false);
F48::run(1827430722, 900);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1827430722, 921);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1827430722, 959);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1827430722, 1057);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1827430722, 1137);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1827430722, 1168);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t386 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t386;
$l14 = ((($l14 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN))) ? $l16 : $l14;
$l4 = ((__mul32((($l16 & 0xFFFFFFFF)), 352)) + 304) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t387 = ($l14 === $l16);
if ($t387) { break 2; }
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t388 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t388;
$t389 = !(($l16 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t389) { break 4; }
do {
do {
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t390 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t390;
$l13 = ($l9 + $l4) & 0xFFFFFFFF;
$t391 = __loadI328U((($l13 + 4294967124) & 0xFFFFFFFF));
$t392 = ($t391 + 4294967295) & 0xFFFFFFFF;
if ($t392 === 0) { break 2; } elseif ($t392 === 1) { break 1; } elseif ($t392 === 2) { break 1; } elseif ($t392 === 3) { break 2; } else { break 1; }
} while (false);
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t393 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $l31 + $t393;
do {
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t394 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t395 = ($t394 !== 0);
if ($t395) { break 1; }
__storeI64($l11 + 896, 0);
__storeI64($l11 + 888, $l17);
__storeI32($l11 + 884, 0);
__storeI32($l11 + 880, $l9);
F1182::run(($l11 + 880) & 0xFFFFFFFF, $l17, $l17, 3654861445);
if (($addr = $l11 + 880) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t396 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t396;
if (($addr = $l11 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t397 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t397;
if (($addr = $l11 + 896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t398 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t398);
__storeI64($l2 + 8, $l17);
__storeI32($l2 + 4, 0);
__storeI32($l2, $l9);
} while (false);
__storeF64((($l9 + $l4) & 0xFFFFFFFF), $l26);
} while (false);
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
$l4 = ($l4 + 352) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l4 = 4294967295;
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t399 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t399;
$t400 = !(($l19 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t400) { continue 1; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t401 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t402 = __loadI32((((($t401 + $l42) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l4 = $t402;
continue 1;
}
} while (false);
F48::run(1827430722, 1075);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F64::run(($l11 + 1008) & 0xFFFFFFFF);
} while (false);
$l35 = $l27 + $l6;
$l9 = 0;
do {
$t403 = F483::run($l12, $l3, 1243872);
$t404 = (($t403 & 1) === 0);
if ($t404) { break 1; }
$l9 = 1;
$t405 = F672::run($l12, $l3, 1243896);
$t406 = $t405 & 1;
if ($t406) { break 1; }
$t407 = F1365::run($l12, $l3, 1244088, 0);
$l9 = (int)(($t407 > 1));
} while (false);
$l27 = $l35 + $l28;
$t408 = F923::run($l4);
$l3 = $t408;
do {
do {
$t409 = (((int)(($l26 >= (0.0)))) === 0);
if ($t409) { break 1; }
$l26 = $l26 + $l6;
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l11 + 1198) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t410 = \ord($__bloodpdfEngineM[$addr]);
$l12 = $t410;
$t411 = ($l12 === 6);
if ($t411) { break 1; }
if (($addr = $l4 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t412 = \ord($__bloodpdfEngineM[$addr]);
$l24 = $t412;
$t413 = ($l24 === 5);
if ($t413) { break 1; }
$t414 = (($l9 | ((int)(($l24 !== 7)))) === 0);
if ($t414) { break 2; }
$t415 = (((((int)(($l12 !== 2))) | $l3) & 1) === 0);
if ($t415) { break 3; }
$t416 = ($l9 === 0);
if ($t416) { break 4; }
break 6;
} while (false);
$t417 = $l9;
if ($t417) { break 5; }
} while (false);
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t418 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t419 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t420 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t420;
F1366::run($l11, ($l11 + 1096) & 0xFFFFFFFF, ($l0 + 1752) & 0xFFFFFFFF, $t418, (($l16 === 0)) ? 1298688 : $t419, $l16, 0);
$l26 = $l27;
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t421 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t422 = ($t421 !== 1);
if ($t422) { break 6; }
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t423 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t424 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $l6 + ((\unpack('e', \pack('q', $t423))[1]) - $t424);
break 6;
} while (false);
$t425 = $l9;
if ($t425) { break 3; }
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t426 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t427 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t428 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t428;
F1367::run(($l11 + 16) & 0xFFFFFFFF, ($l11 + 1096) & 0xFFFFFFFF, $l21, ($l0 + 1752) & 0xFFFFFFFF, $t426, (($l16 === 0)) ? 1298688 : $t427, $l16, 0);
do {
if (($addr = $l11 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t429 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t430 = ($t429 !== 1);
if ($t430) { break 1; }
if (($addr = $l11 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t431 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 1104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t432 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $l6 + ((\unpack('e', \pack('q', $t431))[1]) - $t432);
break 6;
} while (false);
$l26 = $l27;
$t433 = ($l22 === 0);
if ($t433) { break 5; }
if (($addr = $l0 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t434 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t435 = !(($l23 ^ \PHP_INT_MIN) < ($t434 ^ \PHP_INT_MIN));
if ($t435) { break 2; }
if (($addr = $l0 + 2128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t436 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($t436 + ((($l23 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t437 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t437;
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t438 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t438;
if (($addr = $l4 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t439 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t439;
$t440 = F116::run($l1, $l15, (($l28 > (0.0))) ? $l28 : (10.0));
$l26 = $t440 + ($l35 + ($l26 + $l6));
break 5;
} while (false);
do {
$t441 = ((($l13 | ($l18 ^ 4294967295)) & 1) === 0);
if ($t441) { break 1; }
$l26 = ($l13) ? $l35 : $l27;
break 5;
} while (false);
$l26 = 0.0;
$l6 = $l35 + (-4.5);
$t442 = (((int)(($l6 >= (0.0)))) === 0);
if ($t442) { break 4; }
$l26 = $l6;
$t443 = ($l6 != (0.0));
if ($t443) { break 4; }
break 3;
} while (false);
F48::run(1353416569, 247);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l26 = 0.0;
$l6 = $l35 + (-2.25);
$t444 = (((int)(($l6 >= (0.0)))) === 0);
if ($t444) { break 2; }
$l26 = $l6;
$t445 = ($l6 != (0.0));
if ($t445) { break 2; }
} while (false);
$l26 = 0.0;
} while (false);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t446 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t446;
F1205::run(($l11 + 912) & 0xFFFFFFFF, $l4);
F1368::run($l2, ($l11 + 1096) & 0xFFFFFFFF, $l26, ($l11 + 912) & 0xFFFFFFFF, $l15, ($l31 + $l30) + $l29, $l27, $l32, ($l11 + 1032) & 0xFFFFFFFF, ($l11 + 832) & 0xFFFFFFFF);
F1364::run($l2, $l16, $l4, $l5, $l7, $l8);
do {
if (($addr = $l11 + 848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t447 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t448 = ($t447 < 1);
if ($t448) { break 1; }
F64::run(($l11 + 832) & 0xFFFFFFFF);
} while (false);
__storeI328($l10, 0);
} while (false);
if (($addr = $l0 + 3612) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t449 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t449;
$l4 = ($l3 + 4294967294) & 0xFFFFFFFF;
$t450 = ($l4 > $l3);
if ($t450) { break 2; }
__storeI32($l0 + 3612, $l4);
if (($addr = $l0 + 3608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t451 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t451;
$l4 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t452 = ($l4 > $l3);
if ($t452) { break 3; }
__storeI32($l0 + 3608, $l4);
} while (false);
$__bloodpdfEngineG0 = ($l11 + 1200) & 0xFFFFFFFF;
return;
} while (false);
F45::run(1822462048, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1822462048, 45);
throw new \RuntimeException('wasm trap: unreachable');
}
}
