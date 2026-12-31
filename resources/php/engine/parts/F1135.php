<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1135 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l2 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = ($l2 + 144) & 0xFFFFFFFF;
do {
do {
$t0 = __loadI328U($l1 + 237);
$l4 = $t0;
$t1 = ($l4 !== 1);
if ($t1) { break 1; }
$t2 = __loadF64($l1 + 104);
$l5 = $t2;
$t3 = __loadF64($l1 + 96);
$l6 = $t3;
$l7 = $l5 + $l6;
$t4 = __loadF64($l1 + 120);
$l8 = $t4;
$t5 = __loadF64($l1 + 112);
$l9 = $t5;
break 2;
} while (false);
$t6 = __loadF64($l1 + 112);
$l9 = $t6;
$t7 = __loadF64($l1 + 120);
$l8 = $t7;
$l7 = $l9 + $l8;
$t8 = __loadF64($l1 + 104);
$l5 = $t8;
$t9 = __loadF64($l1 + 96);
$l6 = $t9;
} while (false);
__storeI328($l2 + 137, $l4);
__storeF64($l2 + 128, $l5);
__storeF64($l2 + 120, $l6);
__storeF64($l2 + 112, $l8);
__storeF64($l2 + 104, $l9);
__storeI328($l2 + 88, 7);
$t10 = __loadI328U($l1 + 236);
__storeI328($l2 + 136, $t10);
$t11 = __loadI32($l1 + 224);
__storeI32($l2 + 96, $t11);
__copy($__bloodpdfEngineM, ($l2 + 16) & 0xFFFFFFFF, $l1, 72);
$t12 = __loadI64($l1 + 88);
__storeI64($l3 + 16, $t12);
$t13 = __loadI64($l1 + 72);
__storeI64($l3, $t13);
$t14 = __loadI64($l1 + 80);
__storeI64($l3 + 8, $t14);
$t15 = __loadF64($l1 + 200);
$l5 = $t15;
$t16 = __loadF64($l1 + 192);
$l6 = $t16;
$t17 = __loadF64($l1 + 184);
$l8 = $t17;
$t18 = __loadF64($l1 + 176);
$l9 = $t18;
$t19 = __loadF64($l1 + 168);
$l10 = $t19;
$t20 = __loadF64($l1 + 160);
$l11 = $t20;
$t21 = __loadF64($l1 + 152);
$l12 = $t21;
$t22 = __loadF64($l1 + 144);
$l13 = $t22;
$t23 = __loadI32($l1 + 232);
$l4 = $t23;
$t24 = __loadI32($l1 + 228);
$l1 = $t24;
do {
do {
$t25 = __loadI64($l2 + 160);
$l14 = $t25;
$t26 = ($l14 > 0);
if ($t26) { break 1; }
$t27 = ($l14 !== -5764607523034234880);
if ($t27) { break 2; }
} while (false);
F179::run($l3);
} while (false);
__storeF64($l2 + 208, $l9);
__storeF64($l2 + 176, $l13);
__storeI32($l2 + 296, $l4);
__storeI32($l2 + 292, 4294967295);
__storeI32($l2 + 288, $l1);
__storeI328($l2 + 316, 0);
__storeF64($l2 + 168, $l7);
__storeF64($l2 + 216, $l8);
__storeF64($l2 + 184, $l12);
__storeF64($l2 + 224, $l6);
__storeF64($l2 + 192, $l11);
__storeF64($l2 + 232, $l5);
__storeF64($l2 + 200, $l10);
__fill($__bloodpdfEngineM, ($l2 + 240) & 0xFFFFFFFF, 0, 48);
__storeI64($l2 + 308, -1);
__storeI64($l2 + 300, -4294967296);
$t28 = __loadI32($l0);
$l1 = $t28;
do {
$t29 = __loadI64($l0 + 8);
$l14 = $t29;
$t30 = __loadI64($l0 + 16);
$l15 = $t30;
$t31 = __ltu64($l14, $l15);
if ($t31) { break 1; }
F68::run($l2, $l1, $l14, $l15, 304, 1341325431);
$t32 = __loadI32($l2);
$l1 = $t32;
$t33 = __loadI64($l2 + 8);
$l15 = $t33;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l15);
__storeI32($l0, $l1);
} while (false);
__copy($__bloodpdfEngineM, ($l1 + (__mul32((($l14 & 0xFFFFFFFF)), 304))) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF, 304);
__storeI64($l0 + 8, __add64($l14, 1));
$__bloodpdfEngineG0 = ($l2 + 320) & 0xFFFFFFFF;
}
}
