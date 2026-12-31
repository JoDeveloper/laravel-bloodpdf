<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1198 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l3 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = __loadI64($l1 + 152);
$t1 = __ltu64($l2, $t0);
if ($t1) { break 1; }
$l2 = 0;
$l4 = 2.0;
$l5 = 112.5;
$l6 = 225.0;
$l1 = 0;
$l7 = 0;
break 2;
} while (false);
__storeI64($l3 + 80, 0);
__storeI64($l3 + 72, 5);
$l8 = 0;
__storeI32($l3 + 68, 0);
__storeI32($l3 + 64, 269094);
F1005::run(($l3 + 184) & 0xFFFFFFFF, $l1, $l2, ($l3 + 64) & 0xFFFFFFFF);
$l5 = 0.0;
$l9 = 0;
$l4 = 0.0;
do {
$t2 = __loadI328U($l3 + 184);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = __loadI64($l3 + 208);
__storeI64($l3 + 232, $t4);
$t5 = __loadI64($l3 + 200);
__storeI64($l3 + 224, $t5);
$t6 = __loadI64($l3 + 192);
__storeI64($l3 + 216, $t6);
F1426::run(($l3 + 24) & 0xFFFFFFFF, ($l3 + 216) & 0xFFFFFFFF);
$t7 = __loadI64($l3 + 32);
$l10 = $t7;
$t8 = __loadI64($l3 + 24);
$l11 = $t8;
do {
$t9 = __loadI64($l3 + 232);
$t10 = ($t9 < 1);
if ($t10) { break 1; }
F61::run(($l3 + 216) & 0xFFFFFFFF);
} while (false);
$l4 = \unpack('e', \pack('q', $l10))[1];
$l9 = ($l11 & 0xFFFFFFFF);
} while (false);
__storeI64($l3 + 56, 0);
__storeI64($l3 + 48, 6);
__storeI32($l3 + 44, 0);
__storeI32($l3 + 40, 264658);
F1005::run(($l3 + 128) & 0xFFFFFFFF, $l1, $l2, ($l3 + 40) & 0xFFFFFFFF);
do {
$t11 = __loadI328U($l3 + 128);
$t12 = ($t11 === 0);
if ($t12) { break 1; }
$t13 = __loadI64($l3 + 152);
__storeI64($l3 + 176, $t13);
$t14 = __loadI64($l3 + 144);
__storeI64($l3 + 168, $t14);
$t15 = __loadI64($l3 + 136);
__storeI64($l3 + 160, $t15);
F1426::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 160) & 0xFFFFFFFF);
$t16 = __loadI64($l3 + 16);
$l10 = $t16;
$t17 = __loadI64($l3 + 8);
$l11 = $t17;
do {
$t18 = __loadI64($l3 + 176);
$t19 = ($t18 < 1);
if ($t19) { break 1; }
F61::run(($l3 + 160) & 0xFFFFFFFF);
} while (false);
$l5 = \unpack('e', \pack('q', $l10))[1];
$l8 = ($l11 & 0xFFFFFFFF);
} while (false);
F1328::run(($l3 + 88) & 0xFFFFFFFF, $l1, $l2);
$l12 = $l8 & 255;
$l7 = (int)(($l12 !== 0));
$l13 = $l9 & 255;
$l1 = (int)(($l13 !== 0));
$t20 = __loadI328U($l3 + 88);
$l2 = $t20;
$l6 = $l4;
do {
do {
do {
do {
do {
$t21 = ($l13 === 1);
if ($t21) { break 1; }
$l6 = 225.0;
$t22 = (($l2 & 255) === 0);
if ($t22) { break 1; }
$t23 = (($l8 & 255) !== 1);
if ($t23) { break 1; }
$t24 = __loadF64($l3 + 112);
$t25 = __loadF64($l3 + 120);
$l6 = $l5 * (__fdiv($t24, $t25));
break 2;
} while (false);
$t26 = ($l12 === 1);
if ($t26) { break 1; }
$t27 = (($l2 & 255) === 0);
if ($t27) { break 2; }
$t28 = __loadF64($l3 + 120);
$t29 = __loadF64($l3 + 112);
$l5 = __fdiv($t28, $t29);
do {
$t30 = (($l9 & 255) !== 1);
if ($t30) { break 1; }
$l5 = $l5 * $l4;
break 2;
} while (false);
$l5 = $l5 * (225.0);
} while (false);
do {
$t31 = (($l9 & 255) === 0);
if ($t31) { break 1; }
$t32 = $l8 & 255;
if ($t32) { break 3; }
} while (false);
$t33 = (($l2 & 255) === 0);
if ($t33) { break 3; }
$t34 = __loadF64($l3 + 112);
$t35 = __loadF64($l3 + 120);
$l4 = __fdiv($t34, $t35);
$l2 = 1;
break 4;
} while (false);
$l5 = 112.5;
$t36 = (($l9 & 255) === 0);
if ($t36) { break 2; }
$t37 = (($l8 & 255) === 0);
if ($t37) { break 2; }
} while (false);
$l4 = (($l5 > (0.0))) ? (__fdiv($l6, $l5)) : (1.0);
break 2;
} while (false);
$l4 = (($l5 > (0.0))) ? (__fdiv($l6, $l5)) : (2.0);
} while (false);
__storeI328($l0 + 25, $l7);
__storeI328($l0 + 24, $l1);
__storeF64($l0 + 8, $l5);
__storeF64($l0, $l6);
__storeI328($l0 + 26, $l2);
__storeF64($l0 + 16, $l4);
$__bloodpdfEngineG0 = ($l3 + 240) & 0xFFFFFFFF;
}
}
