<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1599 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l5 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = $l1 + $l3;
$l7 = $l4 * (0.5522847498);
$l8 = $l3 * (0.5522847498);
$t0 = __loadI32($l0);
$l9 = $t0;
do {
$t1 = __loadI64($l0 + 8);
$l10 = $t1;
$t2 = __loadI64($l0 + 16);
$l11 = $t2;
$t3 = __ltu64($l10, $l11);
if ($t3) { break 1; }
F68::run(($l5 + 80) & 0xFFFFFFFF, $l9, $l10, $l11, 56, 3712316917);
$t4 = __loadI32($l5 + 80);
$l9 = $t4;
$t5 = __loadI64($l5 + 88);
$l11 = $t5;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l11);
__storeI32($l0, $l9);
} while (false);
$l12 = ($l9 + (__mul32((($l10 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeF64($l12 + 16, $l2);
__storeF64($l12 + 8, $l6);
__storeI328($l12, 0);
$l13 = $l2 + $l4;
$l14 = $l1 + $l8;
$l15 = $l2 + $l7;
do {
$l16 = __add64($l10, 1);
$t6 = __ltu64($l16, $l11);
if ($t6) { break 1; }
F68::run(($l5 + 64) & 0xFFFFFFFF, $l9, $l16, $l11, 56, 3712316917);
$t7 = __loadI32($l5 + 64);
$l9 = $t7;
$t8 = __loadI64($l5 + 72);
$l11 = $t8;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l11);
__storeI32($l0, $l9);
} while (false);
$l9 = ($l9 + (__mul32((($l16 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeF64($l9 + 48, $l13);
__storeF64($l9 + 40, $l1);
__storeF64($l9 + 32, $l13);
__storeF64($l9 + 24, $l14);
__storeF64($l9 + 16, $l15);
__storeF64($l9 + 8, $l6);
__storeI328($l9, 2);
$l11 = __add64($l10, 2);
__storeI64($l0 + 8, $l11);
$l3 = $l1 - $l3;
$l8 = $l1 - $l8;
$t9 = __loadI32($l0);
$l12 = $t9;
do {
$t10 = __loadI64($l0 + 16);
$l16 = $t10;
$t11 = __ltu64($l11, $l16);
if ($t11) { break 1; }
F68::run(($l5 + 48) & 0xFFFFFFFF, $l12, $l11, $l16, 56, 3712316917);
$t12 = __loadI32($l5 + 48);
$l12 = $t12;
$t13 = __loadI64($l5 + 56);
$l16 = $t13;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l16);
__storeI32($l0, $l12);
} while (false);
$l9 = ($l12 + (__mul32((($l11 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeF64($l9 + 48, $l2);
__storeF64($l9 + 40, $l3);
__storeF64($l9 + 32, $l15);
__storeF64($l9 + 24, $l3);
__storeF64($l9 + 16, $l13);
__storeF64($l9 + 8, $l8);
__storeI328($l9, 2);
$l4 = $l2 - $l4;
$l13 = $l2 - $l7;
do {
$l11 = __add64($l10, 3);
$t14 = __ltu64($l11, $l16);
if ($t14) { break 1; }
F68::run(($l5 + 32) & 0xFFFFFFFF, $l12, $l11, $l16, 56, 3712316917);
$t15 = __loadI32($l5 + 32);
$l12 = $t15;
$t16 = __loadI64($l5 + 40);
$l16 = $t16;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l16);
__storeI32($l0, $l12);
} while (false);
$l9 = ($l12 + (__mul32((($l11 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeF64($l9 + 48, $l4);
__storeF64($l9 + 40, $l1);
__storeF64($l9 + 32, $l4);
__storeF64($l9 + 24, $l8);
__storeF64($l9 + 16, $l13);
__storeF64($l9 + 8, $l3);
__storeI328($l9, 2);
$l11 = __add64($l10, 4);
__storeI64($l0 + 8, $l11);
$t17 = __loadI32($l0);
$l12 = $t17;
do {
$t18 = __loadI64($l0 + 16);
$l16 = $t18;
$t19 = __ltu64($l11, $l16);
if ($t19) { break 1; }
F68::run(($l5 + 16) & 0xFFFFFFFF, $l12, $l11, $l16, 56, 3712316917);
$t20 = __loadI32($l5 + 16);
$l12 = $t20;
$t21 = __loadI64($l5 + 24);
$l16 = $t21;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l16);
__storeI32($l0, $l12);
} while (false);
$l9 = ($l12 + (__mul32((($l11 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeF64($l9 + 48, $l2);
__storeF64($l9 + 40, $l6);
__storeF64($l9 + 32, $l13);
__storeF64($l9 + 24, $l6);
__storeF64($l9 + 16, $l4);
__storeF64($l9 + 8, $l14);
__storeI328($l9, 2);
do {
$l11 = __add64($l10, 5);
$t22 = __ltu64($l11, $l16);
if ($t22) { break 1; }
F68::run($l5, $l12, $l11, $l16, 56, 3712316917);
$t23 = __loadI32($l5);
$l12 = $t23;
$t24 = __loadI64($l5 + 8);
$l16 = $t24;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l16);
__storeI32($l0, $l12);
} while (false);
__storeI328((($l12 + (__mul32((($l11 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF), 3);
__storeI64($l0 + 8, __add64($l10, 6));
$__bloodpdfEngineG0 = ($l5 + 96) & 0xFFFFFFFF;
}
}
