<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1294 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l7 = ($__bloodpdfEngineG0 - 304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = !(($l3 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3 = __loadI32((($t2 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $t3;
} while (false);
do {
do {
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t5 = !(($l8 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($t6 + ((($l8 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F142::run(($l7 + 272) & 0xFFFFFFFF, $l8, $l4);
F143::run(($l7 + 240) & 0xFFFFFFFF, $l8);
F507::run(($l7 + 208) & 0xFFFFFFFF, $l8, $l4);
if (($addr = $l7 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t7;
if (($addr = $l7 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t8;
if (($addr = $l7 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t9;
if (($addr = $l7 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t10;
if (($addr = $l7 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t11;
if (($addr = $l7 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t12;
F1633::run(($l7 + 16) & 0xFFFFFFFF, $l1, $l2, $l3, $l8, ($l8 + 1448) & 0xFFFFFFFF, $l4, $l9, $l10, $l11, $l12, $l13, $l14);
$l15 = $l11 + ($l12 + ($l10 + $l9));
do {
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t14 = ($t13 !== 1);
if ($t14) { break 1; }
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = \unpack('e', \pack('q', $t15))[1];
break 4;
} while (false);
if (($addr = $l8 + 2928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t17 = (((int)(($t16 > (0.001)))) === 0);
if ($t17) { break 2; }
F508::run($l7, ($l8 + 1472) & 0xFFFFFFFF, $l5);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t19 = ($t18 !== 1);
if ($t19) { break 2; }
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t21 = F1721::run($l8, \unpack('e', \pack('q', $t20))[1], $l5, ($l7 + 272) & 0xFFFFFFFF, ($l7 + 240) & 0xFFFFFFFF);
$l16 = $t21;
break 3;
} while (false);
F48::run(256447900, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F942::run(($l7 + 168) & 0xFFFFFFFF, $l1, $l2, $l3, 0);
$l17 = 0.0;
$l18 = 0.0;
do {
$t22 = (((int)(($l14 >= (0.0)))) === 0);
if ($t22) { break 1; }
$l18 = $l14;
$t23 = ($l14 != (0.0));
if ($t23) { break 1; }
$l18 = 0.0;
} while (false);
do {
$t24 = (((int)(($l13 >= (0.0)))) === 0);
if ($t24) { break 1; }
$l17 = $l13;
$t25 = ($l13 != (0.0));
if ($t25) { break 1; }
$l17 = 0.0;
} while (false);
$l16 = 0.0;
do {
if (($addr = $l7 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $l18 + $l17;
$l17 = $t26 - $l18;
$t27 = (((int)(($l17 >= (0.0)))) === 0);
if ($t27) { break 1; }
$l16 = $l17;
$t28 = ($l17 != (0.0));
if ($t28) { break 1; }
$l16 = 0.0;
} while (false);
$l19 = $l14 + $l13;
$l17 = $l16;
do {
if (($addr = $l7 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t29 - $l18;
$t30 = ($l16 > $l18);
if ($t30) { break 1; }
$l17 = $l16;
$t31 = ($l18 != $l18);
if ($t31) { break 1; }
do {
$t32 = ($l16 == $l18);
if ($t32) { break 1; }
$l17 = $l18;
break 2;
} while (false);
$l17 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) & (\unpack('q', \pack('e', $l16))[1]))))[1];
} while (false);
$l18 = 1.0;
do {
$l19 = $l4 - $l19;
$t33 = ($l19 < (1.0));
if ($t33) { break 1; }
$t34 = ($l19 != $l19);
if ($t34) { break 1; }
$l18 = $l19;
$t35 = ($l19 != (1.0));
if ($t35) { break 1; }
$l18 = 1.0;
} while (false);
$l20 = (int)(($l17 > ($l15 + (0.001))));
do {
$t36 = ($l16 > $l18);
if ($t36) { break 1; }
do {
$t37 = ($l16 == $l18);
if ($t37) { break 1; }
$l16 = $l18;
break 2;
} while (false);
$l16 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) & (\unpack('q', \pack('e', $l16))[1]))))[1];
} while (false);
$l18 = ($l20) ? (0.05) : (0.0);
do {
$t38 = ($l17 < $l16);
if ($t38) { break 1; }
$t39 = ($l16 != $l16);
if ($t39) { break 1; }
do {
$t40 = ($l17 == $l16);
if ($t40) { break 1; }
$l17 = $l16;
break 2;
} while (false);
$l17 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) | (\unpack('q', \pack('e', $l17))[1]))))[1];
} while (false);
$l16 = 0.0;
$l17 = ($l18 + $l17) - $l15;
$t41 = (((int)(($l17 >= (0.0)))) === 0);
if ($t41) { break 1; }
$l16 = $l17;
$t42 = ($l17 != (0.0));
if ($t42) { break 1; }
$l16 = 0.0;
} while (false);
$t43 = F1533::run($l1, $l2, $l3, $l8, $l16, $l4, $l9, $l10, $l11, $l12, $l13, $l14);
F317::run(($l7 + 64) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6, 1, $l15 + $t43);
if (($addr = $l7 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F110::run(($l7 + 32) & 0xFFFFFFFF, $t44, ($l1 + 2000) & 0xFFFFFFFF);
if (($addr = $l7 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t45;
if (($addr = $l7 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t46;
if (($addr = $l7 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t47;
if (($addr = $l7 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t48;
if (($addr = $l7 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t49;
if (($addr = $l7 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t50;
__copy($__bloodpdfEngineM, $l0, ($l7 + 64) & 0xFFFFFFFF, 104);
if (($addr = $l7 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 128, $t51);
if (($addr = $l7 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 120, $t52);
if (($addr = $l7 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 112, $t53);
if (($addr = $l7 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 104, $t54);
__storeF64($l0 + 144, $l14 + ($l10 + $l9));
__storeF64($l0 + 136, $l4 + ($l13 + $l16));
$__bloodpdfEngineG0 = ($l7 + 304) & 0xFFFFFFFF;
}
}
