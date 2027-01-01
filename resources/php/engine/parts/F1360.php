<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1360 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
do {
if (($addr = $l1 + 3608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 <= 255);
if ($t1) { break 1; }
F632::run($l0, 2, 0);
break 2;
} while (false);
do {
do {
do {
do {
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $l3;
$t3 = !(($l8 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t5 = __loadI328U((((($t4 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF));
$l9 = $t5;
F873::run(($l7 + 32) & 0xFFFFFFFF, ($l1 + 1472) & 0xFFFFFFFF, $l3);
if (($addr = $l7 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t6;
__storeI64($l7 + 312, $l10);
if (($addr = $l7 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t7;
__storeI64($l7 + 304, $l11);
if (($addr = $l7 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 300, $t8);
if (($addr = $l7 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t9;
__storeI32($l7 + 296, $l12);
do {
$t10 = F1225::run(($l7 + 296) & 0xFFFFFFFF, $l9);
$t11 = (($t10 & 1) === 0);
if ($t11) { break 1; }
do {
$t12 = ($l10 < 1);
if ($t12) { break 1; }
F64::run(($l7 + 296) & 0xFFFFFFFF);
} while (false);
F1226::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, 0, 0.0);
break 6;
} while (false);
do {
$l9 = (int)(($l10 < -6917529027641081856));
$t13 = ((($l9) ? (((($l10 >> 56) & 255)) & 31) : $l11) !== 3);
if ($t13) { break 1; }
$t14 = F21::run(($l9) ? (($l7 + 296) & 0xFFFFFFFF) : $l12, 1056982, 3);
$t15 = $t14;
if ($t15) { break 1; }
do {
$t16 = ($l10 < 1);
if ($t16) { break 1; }
F64::run(($l7 + 296) & 0xFFFFFFFF);
} while (false);
F1227::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, 0, 0.0);
break 6;
} while (false);
$t17 = F1228::run(($l7 + 296) & 0xFFFFFFFF);
$l9 = $t17;
do {
$t18 = ($l10 < 1);
if ($t18) { break 1; }
F64::run(($l7 + 296) & 0xFFFFFFFF);
} while (false);
do {
$t19 = (($l9 & 1) === 0);
if ($t19) { break 1; }
F1229::run($l0, $l1, $l2, $l3, $l4, $l5, $l6);
break 6;
} while (false);
if (($addr = $l1 + 3328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t20;
$l9 = 0;
F2120::run($l1, $l3, 0);
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t22 = !(($l8 ^ \PHP_INT_MIN) < ($t21 ^ \PHP_INT_MIN));
if ($t22) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t24 = __loadI32((($t23 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t24;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t26 = !(($l9 ^ \PHP_INT_MIN) < ($t25 ^ \PHP_INT_MIN));
if ($t26) { break 2; }
do {
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t27 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l9 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t28 = \ord($__bloodpdfEngineM[$addr]);
$t29 = ($t28 !== 9);
if ($t29) { break 1; }
F1231::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, 0, 0.0, 0, 0.0);
break 6;
} while (false);
F142::run(($l7 + 264) & 0xFFFFFFFF, $l9, $l4);
F143::run(($l7 + 232) & 0xFFFFFFFF, $l9);
F507::run(($l7 + 200) & 0xFFFFFFFF, $l9, $l4);
if (($addr = $l7 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t30;
if (($addr = $l7 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t31;
if (($addr = $l7 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t32;
if (($addr = $l7 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t33;
if (($addr = $l7 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t34;
if (($addr = $l7 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t35;
F1633::run(($l7 + 16) & 0xFFFFFFFF, $l1, $l2, $l3, $l9, ($l9 + 1448) & 0xFFFFFFFF, $l4, $l13, $l14, $l15, $l16, $l17, $l18);
$l19 = $l15 + ($l16 + ($l14 + $l13));
do {
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t37 = ($t36 !== 1);
if ($t37) { break 1; }
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = \unpack('e', \pack('q', $t38))[1];
break 5;
} while (false);
if (($addr = $l9 + 2928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t40 = (((int)(($t39 > (0.001)))) === 0);
if ($t40) { break 3; }
F508::run($l7, ($l9 + 1472) & 0xFFFFFFFF, $l5);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t42 = ($t41 !== 1);
if ($t42) { break 3; }
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t44 = F1721::run($l9, \unpack('e', \pack('q', $t43))[1], $l5, ($l7 + 264) & 0xFFFFFFFF, ($l7 + 232) & 0xFFFFFFFF);
$l20 = $t44;
break 4;
} while (false);
F48::run(724132716, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(724132716, 79);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F942::run(($l7 + 160) & 0xFFFFFFFF, $l1, $l2, $l3, 0);
$l20 = 0.0;
$l21 = 0.0;
do {
$t45 = (((int)(($l18 >= (0.0)))) === 0);
if ($t45) { break 1; }
$l21 = $l18;
$t46 = ($l18 != (0.0));
if ($t46) { break 1; }
$l21 = 0.0;
} while (false);
do {
$t47 = (((int)(($l17 >= (0.0)))) === 0);
if ($t47) { break 1; }
$l20 = $l17;
$t48 = ($l17 != (0.0));
if ($t48) { break 1; }
$l20 = 0.0;
} while (false);
$l22 = 0.0;
do {
if (($addr = $l7 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $l21 + $l20;
$l20 = $t49 - $l23;
$t50 = (((int)(($l20 >= (0.0)))) === 0);
if ($t50) { break 1; }
$l22 = $l20;
$t51 = ($l20 != (0.0));
if ($t51) { break 1; }
$l22 = 0.0;
} while (false);
$l20 = $l22;
do {
if (($addr = $l7 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t52 - $l23;
$t53 = ($l22 > $l21);
if ($t53) { break 1; }
$l20 = $l22;
$t54 = ($l21 != $l21);
if ($t54) { break 1; }
do {
$t55 = ($l22 == $l21);
if ($t55) { break 1; }
$l20 = $l21;
break 2;
} while (false);
$l20 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l21))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
} while (false);
$l21 = 0.0;
do {
$l23 = $l4 - $l23;
$t56 = (((int)(($l23 >= (0.0)))) === 0);
if ($t56) { break 1; }
$l21 = $l23;
$t57 = ($l23 != (0.0));
if ($t57) { break 1; }
$l21 = 0.0;
} while (false);
do {
$t58 = ($l22 > $l21);
if ($t58) { break 1; }
do {
$t59 = ($l22 == $l21);
if ($t59) { break 1; }
$l22 = $l21;
break 2;
} while (false);
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l21))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
} while (false);
do {
$t60 = ($l22 < $l20);
if ($t60) { break 1; }
$t61 = ($l20 != $l20);
if ($t61) { break 1; }
do {
$t62 = ($l22 == $l20);
if ($t62) { break 1; }
$l22 = $l20;
break 2;
} while (false);
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l20))[1]) | (\unpack('q', \pack('e', $l22))[1]))))[1];
} while (false);
$l20 = 0.0;
$l22 = $l22 - $l19;
$t63 = (((int)(($l22 >= (0.0)))) === 0);
if ($t63) { break 1; }
$l20 = $l22;
$t64 = ($l22 != (0.0));
if ($t64) { break 1; }
$l20 = 0.0;
} while (false);
$t65 = F1533::run($l1, $l2, $l3, $l9, $l20, $l4, $l13, $l14, $l15, $l16, $l17, $l18);
$l4 = $l19 + $t65;
do {
if (($addr = $l9 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t66 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t66;
$t67 = ($l9 !== 5);
if ($t67) { break 1; }
F1232::run($l0, $l1, $l2, $l3, ($l4 + $l18) + $l17, $l5, $l6, 1, $l4, 0, 0.0);
break 2;
} while (false);
$l22 = ($l4 + $l18) + $l17;
do {
$t68 = ($l9 !== 7);
if ($t68) { break 1; }
F1233::run($l0, $l1, $l2, $l3, $l22, $l5, $l6, 1, $l4, 0, 0.0);
break 2;
} while (false);
F513::run(($l7 + 56) & 0xFFFFFFFF, $l1, $l2, $l3, $l22, $l5, $l6, 1, $l4);
F2118::run($l1, $l10);
__storeI328($l7 + 158, 2);
__copy($__bloodpdfEngineM, $l0, ($l7 + 56) & 0xFFFFFFFF, 104);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 320) & 0xFFFFFFFF;
}
}
