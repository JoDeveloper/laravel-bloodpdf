<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1877 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = $l1 + $l3;
$l6 = $l3 * (0.5522847498);
$t0 = __loadI32($l0);
$l7 = $t0;
do {
$t1 = __loadI64($l0 + 8);
$l8 = $t1;
$t2 = __loadI64($l0 + 16);
$l9 = $t2;
$t3 = __ltu64($l8, $l9);
if ($t3) { break 1; }
F68::run(($l4 + 80) & 0xFFFFFFFF, $l7, $l8, $l9, 56, 2266148889);
$t4 = __loadI32($l4 + 80);
$l7 = $t4;
$t5 = __loadI64($l4 + 88);
$l9 = $t5;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l9);
__storeI32($l0, $l7);
} while (false);
$l10 = ($l7 + (__mul32((($l8 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeF64($l10 + 16, $l2);
__storeF64($l10 + 8, $l5);
__storeI328($l10, 0);
$l11 = $l2 + $l3;
$l12 = $l1 + $l6;
$l13 = $l2 + $l6;
do {
$l14 = __add64($l8, 1);
$t6 = __ltu64($l14, $l9);
if ($t6) { break 1; }
F68::run(($l4 + 64) & 0xFFFFFFFF, $l7, $l14, $l9, 56, 2266148889);
$t7 = __loadI32($l4 + 64);
$l7 = $t7;
$t8 = __loadI64($l4 + 72);
$l9 = $t8;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l9);
__storeI32($l0, $l7);
} while (false);
$l7 = ($l7 + (__mul32((($l14 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeF64($l7 + 48, $l11);
__storeF64($l7 + 40, $l1);
__storeF64($l7 + 32, $l11);
__storeF64($l7 + 24, $l12);
__storeF64($l7 + 16, $l13);
__storeF64($l7 + 8, $l5);
__storeI328($l7, 2);
$l9 = __add64($l8, 2);
__storeI64($l0 + 8, $l9);
$l15 = $l1 - $l3;
$l16 = $l1 - $l6;
$t9 = __loadI32($l0);
$l10 = $t9;
do {
$t10 = __loadI64($l0 + 16);
$l14 = $t10;
$t11 = __ltu64($l9, $l14);
if ($t11) { break 1; }
F68::run(($l4 + 48) & 0xFFFFFFFF, $l10, $l9, $l14, 56, 2266148889);
$t12 = __loadI32($l4 + 48);
$l10 = $t12;
$t13 = __loadI64($l4 + 56);
$l14 = $t13;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l14);
__storeI32($l0, $l10);
} while (false);
$l7 = ($l10 + (__mul32((($l9 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeF64($l7 + 48, $l2);
__storeF64($l7 + 40, $l15);
__storeF64($l7 + 32, $l13);
__storeF64($l7 + 24, $l15);
__storeF64($l7 + 16, $l11);
__storeF64($l7 + 8, $l16);
__storeI328($l7, 2);
$l3 = $l2 - $l3;
$l6 = $l2 - $l6;
do {
$l9 = __add64($l8, 3);
$t14 = __ltu64($l9, $l14);
if ($t14) { break 1; }
F68::run(($l4 + 32) & 0xFFFFFFFF, $l10, $l9, $l14, 56, 2266148889);
$t15 = __loadI32($l4 + 32);
$l10 = $t15;
$t16 = __loadI64($l4 + 40);
$l14 = $t16;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l14);
__storeI32($l0, $l10);
} while (false);
$l7 = ($l10 + (__mul32((($l9 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeF64($l7 + 48, $l3);
__storeF64($l7 + 40, $l1);
__storeF64($l7 + 32, $l3);
__storeF64($l7 + 24, $l16);
__storeF64($l7 + 16, $l6);
__storeF64($l7 + 8, $l15);
__storeI328($l7, 2);
$l9 = __add64($l8, 4);
__storeI64($l0 + 8, $l9);
$t17 = __loadI32($l0);
$l10 = $t17;
do {
$t18 = __loadI64($l0 + 16);
$l14 = $t18;
$t19 = __ltu64($l9, $l14);
if ($t19) { break 1; }
F68::run(($l4 + 16) & 0xFFFFFFFF, $l10, $l9, $l14, 56, 2266148889);
$t20 = __loadI32($l4 + 16);
$l10 = $t20;
$t21 = __loadI64($l4 + 24);
$l14 = $t21;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l14);
__storeI32($l0, $l10);
} while (false);
$l7 = ($l10 + (__mul32((($l9 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeF64($l7 + 48, $l2);
__storeF64($l7 + 40, $l5);
__storeF64($l7 + 32, $l6);
__storeF64($l7 + 24, $l5);
__storeF64($l7 + 16, $l3);
__storeF64($l7 + 8, $l12);
__storeI328($l7, 2);
do {
$l9 = __add64($l8, 5);
$t22 = __ltu64($l9, $l14);
if ($t22) { break 1; }
F68::run($l4, $l10, $l9, $l14, 56, 2266148889);
$t23 = __loadI32($l4);
$l10 = $t23;
$t24 = __loadI64($l4 + 8);
$l14 = $t24;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l14);
__storeI32($l0, $l10);
} while (false);
__storeI328((($l10 + (__mul32((($l9 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF), 3);
__storeI64($l0 + 8, __add64($l8, 6));
$__bloodpdfEngineG0 = ($l4 + 96) & 0xFFFFFFFF;
}
}
