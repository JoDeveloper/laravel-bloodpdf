<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1111 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
__fill($__bloodpdfEngineM, ($l3 + 88) & 0xFFFFFFFF, 0, 48);
__fill($__bloodpdfEngineM, ($l3 + 8) & 0xFFFFFFFF, 0, 48);
F687::run(($l3 + 136) & 0xFFFFFFFF, $l1, 47);
$t0 = __loadI32($l3 + 136);
$l1 = $t0;
do {
do {
$t1 = __loadI64($l3 + 144);
$l5 = $t1;
$t2 = (((int)(($l5 === 0))) === 0);
if ($t2) { break 1; }
$t3 = __loadI64($l3 + 152);
F69::run($l1, 0, $t3);
break 2;
} while (false);
F1112::run(($l3 + 88) & 0xFFFFFFFF, $l1, $l2);
$t4 = __loadI64($l3 + 128);
$l6 = $t4;
$t5 = __loadI32($l3 + 112);
$l4 = $t5;
$t6 = __loadI64($l3 + 104);
$l7 = $t6;
$t7 = __loadI32($l3 + 88);
$l8 = $t7;
do {
$t8 = __loadI64($l3 + 96);
$l9 = $t8;
$t9 = ($l9 !== 0);
if ($t9) { break 1; }
do {
$t10 = ($l6 === 0);
if ($t10) { break 1; }
F70::run($l4);
} while (false);
do {
$t11 = ($l7 === 0);
if ($t11) { break 1; }
F70::run($l8);
} while (false);
$t12 = __loadI64($l3 + 152);
F69::run($l1, $l5, $t12);
$l4 = 0;
break 2;
} while (false);
$t13 = __loadI64($l3 + 120);
$l10 = $t13;
F1108::run(($l3 + 56) & 0xFFFFFFFF, $l8, $l9);
do {
$t14 = ($l7 === 0);
if ($t14) { break 1; }
F70::run($l8);
} while (false);
$t15 = __loadF64($l3 + 80);
$l11 = $t15;
$t16 = __loadF64($l3 + 72);
$l12 = $t16;
$t17 = __loadF64($l3 + 64);
$l13 = $t17;
$t18 = __loadF64($l3 + 56);
$l14 = $t18;
$t19 = F1109::run((($l10 === 0)) ? 437376 : $l4, $l10);
$l7 = $t19;
do {
$t20 = ($l6 === 0);
if ($t20) { break 1; }
F70::run($l4);
} while (false);
do {
do {
do {
$t21 = ($l5 === 1);
if ($t21) { break 1; }
F1112::run(($l3 + 8) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF, $l2);
$t22 = __loadI64($l3 + 152);
F69::run($l1, $l5, $t22);
$t23 = __loadI64($l3 + 48);
$l5 = $t23;
$t24 = __loadI32($l3 + 32);
$l1 = $t24;
$t25 = __loadI64($l3 + 24);
$l6 = $t25;
$t26 = __loadI32($l3 + 8);
$l4 = $t26;
do {
$t27 = __loadI64($l3 + 16);
$l9 = $t27;
$t28 = ($l9 === 0);
if ($t28) { break 1; }
$t29 = __loadI64($l3 + 40);
$l10 = $t29;
F1108::run(($l3 + 56) & 0xFFFFFFFF, $l4, $l9);
do {
$t30 = ($l6 === 0);
if ($t30) { break 1; }
F70::run($l4);
} while (false);
$t31 = __loadF64($l3 + 80);
$l15 = $t31;
$t32 = __loadF64($l3 + 72);
$l16 = $t32;
$t33 = __loadF64($l3 + 64);
$l17 = $t33;
$t34 = __loadF64($l3 + 56);
$l18 = $t34;
$t35 = F1109::run((($l10 === 0)) ? 437376 : $l1, $l10);
$l6 = $t35;
do {
$t36 = ($l5 === 0);
if ($t36) { break 1; }
F70::run($l1);
} while (false);
__storeI64($l0 + 64, $l6);
__storeI64($l0 + 56, $l7);
__storeF64($l0 + 32, $l11);
__storeF64($l0 + 24, $l12);
__storeF64($l0 + 16, $l13);
__storeF64($l0 + 8, $l14);
__storeF32($l0 + 40, __f32($l18));
__storeF32($l0 + 44, __f32($l17));
__storeF32($l0 + 48, __f32($l16));
__storeF32($l0 + 52, __f32($l15));
break 4;
} while (false);
do {
$t37 = ($l5 === 0);
if ($t37) { break 1; }
F70::run($l1);
} while (false);
$t38 = ($l6 === 0);
if ($t38) { break 2; }
F70::run($l4);
break 2;
} while (false);
$t39 = __loadI64($l3 + 152);
F69::run($l1, 1, $t39);
} while (false);
__storeI64($l0 + 48, -4647714812233515008);
__storeI64($l0 + 40, -4647714812233515008);
__storeI64($l0 + 64, 0);
__storeI64($l0 + 56, $l7);
__storeF64($l0 + 32, $l11);
__storeF64($l0 + 24, $l12);
__storeF64($l0 + 16, $l13);
__storeF64($l0 + 8, $l14);
} while (false);
$l4 = 1;
} while (false);
__storeI328($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 160) & 0xFFFFFFFF;
}
}
