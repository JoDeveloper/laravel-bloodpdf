<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1008 {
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
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
__fill($__bloodpdfEngineM, ($l3 + 112) & 0xFFFFFFFF, 0, 48);
__fill($__bloodpdfEngineM, ($l3 + 32) & 0xFFFFFFFF, 0, 48);
F944::run(($l3 + 8) & 0xFFFFFFFF, $l1, 47);
$t0 = __loadI64($l3 + 24);
$l5 = $t0;
$t1 = __loadI32($l3 + 8);
$l1 = $t1;
do {
do {
$t2 = __loadI64($l3 + 16);
$l6 = $t2;
$t3 = (((int)(($l6 === 0))) === 0);
if ($t3) { break 1; }
F347::run($l1, 0, $l5);
break 2;
} while (false);
F1888::run(($l3 + 112) & 0xFFFFFFFF, $l1, $l2);
$t4 = __loadI64($l3 + 152);
$l7 = $t4;
$t5 = __loadI32($l3 + 136);
$l4 = $t5;
$t6 = __loadI64($l3 + 128);
$l8 = $t6;
$t7 = __loadI32($l3 + 112);
$l9 = $t7;
do {
$t8 = __loadI64($l3 + 120);
$l10 = $t8;
$t9 = ($l10 !== 0);
if ($t9) { break 1; }
do {
$t10 = ($l7 === 0);
if ($t10) { break 1; }
F85::run($l4);
} while (false);
do {
$t11 = ($l8 === 0);
if ($t11) { break 1; }
F85::run($l9);
} while (false);
F347::run($l1, $l6, $l5);
$l4 = 0;
break 2;
} while (false);
$t12 = __loadI64($l3 + 144);
$l11 = $t12;
F1889::run(($l3 + 80) & 0xFFFFFFFF, $l9, $l10);
do {
$t13 = ($l8 === 0);
if ($t13) { break 1; }
F85::run($l9);
} while (false);
$t14 = __loadF64($l3 + 104);
$l12 = $t14;
$t15 = __loadF64($l3 + 96);
$l13 = $t15;
$t16 = __loadF64($l3 + 88);
$l14 = $t16;
$t17 = __loadF64($l3 + 80);
$l15 = $t17;
$t18 = F1890::run((($l11 === 0)) ? 1298624 : $l4, $l11);
$l8 = $t18;
do {
$t19 = ($l7 === 0);
if ($t19) { break 1; }
F85::run($l4);
} while (false);
do {
do {
do {
$t20 = ($l6 === 1);
if ($t20) { break 1; }
F1888::run(($l3 + 32) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF, $l2);
F347::run($l1, $l6, $l5);
$t21 = __loadI64($l3 + 72);
$l5 = $t21;
$t22 = __loadI32($l3 + 56);
$l1 = $t22;
$t23 = __loadI64($l3 + 48);
$l6 = $t23;
$t24 = __loadI32($l3 + 32);
$l4 = $t24;
do {
$t25 = __loadI64($l3 + 40);
$l11 = $t25;
$t26 = ($l11 === 0);
if ($t26) { break 1; }
$t27 = __loadI64($l3 + 64);
$l7 = $t27;
F1889::run(($l3 + 80) & 0xFFFFFFFF, $l4, $l11);
do {
$t28 = ($l6 === 0);
if ($t28) { break 1; }
F85::run($l4);
} while (false);
$t29 = __loadF64($l3 + 104);
$l16 = $t29;
$t30 = __loadF64($l3 + 96);
$l17 = $t30;
$t31 = __loadF64($l3 + 88);
$l18 = $t31;
$t32 = __loadF64($l3 + 80);
$l19 = $t32;
$t33 = F1890::run((($l7 === 0)) ? 1298624 : $l1, $l7);
$l6 = $t33;
do {
$t34 = ($l5 === 0);
if ($t34) { break 1; }
F85::run($l1);
} while (false);
__storeI64($l0 + 64, $l6);
__storeI64($l0 + 56, $l8);
__storeF64($l0 + 32, $l12);
__storeF64($l0 + 24, $l13);
__storeF64($l0 + 16, $l14);
__storeF64($l0 + 8, $l15);
__storeF32($l0 + 52, __f32($l16));
__storeF32($l0 + 48, __f32($l17));
__storeF32($l0 + 44, __f32($l18));
__storeF32($l0 + 40, __f32($l19));
break 4;
} while (false);
do {
$t35 = ($l5 === 0);
if ($t35) { break 1; }
F85::run($l1);
} while (false);
$t36 = ($l6 === 0);
if ($t36) { break 2; }
F85::run($l4);
break 2;
} while (false);
F347::run($l1, 1, $l5);
} while (false);
__storeI64($l0 + 64, 0);
__storeI64($l0 + 56, $l8);
__storeI64($l0 + 48, -4647714812233515008);
__storeI64($l0 + 40, -4647714812233515008);
__storeF64($l0 + 32, $l12);
__storeF64($l0 + 24, $l13);
__storeF64($l0 + 16, $l14);
__storeF64($l0 + 8, $l15);
} while (false);
$l4 = 1;
} while (false);
__storeI328($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 160) & 0xFFFFFFFF;
}
}
