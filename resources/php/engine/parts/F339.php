<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F339 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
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
$l26 = 0;
$l6 = ($__bloodpdfEngineG0 - 1360) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
do {
do {
$t0 = __loadI64($l2 + 1784);
$t1 = !__ltu64($l3, $t0);
if ($t1) { break 1; }
$t2 = __loadI64($l1 + 3056);
$l7 = $t2;
$t3 = __loadI32($l2 + 1776);
$l8 = ($l3 & 0xFFFFFFFF);
$l9 = __mul32($l8, 288);
$l10 = ($t3 + $l9) & 0xFFFFFFFF;
$t4 = __loadI328U($l10 + 287);
$l11 = $t4;
$t5 = __loadI328U($l10 + 286);
$l12 = $t5;
$t6 = __loadI328U($l10 + 285);
$l13 = $t6;
$t7 = __loadI328U($l10 + 284);
$l14 = $t7;
$t8 = __loadF64($l10 + 240);
$l15 = $t8;
$t9 = __loadI64($l10 + 80);
$l16 = $t9;
$t10 = __loadI32($l10);
$l17 = $t10;
$t11 = __loadI64($l10 + 8);
$l18 = $t11;
$t12 = __loadI32($l10 + 24);
$l19 = $t12;
$t13 = __loadI64($l10 + 32);
$l20 = $t13;
$t14 = __loadI32($l10 + 48);
$l21 = $t14;
$t15 = __loadI64($l10 + 56);
$l22 = $t15;
$t16 = __loadI32($l10 + 96);
$l23 = $t16;
$t17 = __loadI64($l10 + 104);
$l24 = $t17;
$t18 = __loadI32($l10 + 120);
$l25 = $t18;
$t19 = __loadI64($l10 + 128);
$l26 = $t19;
__copy($__bloodpdfEngineM, ($l6 + 944) & 0xFFFFFFFF, $l10, 288);
F344::run(($l6 + 944) & 0xFFFFFFFF, $l10);
__copy($__bloodpdfEngineM, ($l6 + 656) & 0xFFFFFFFF, $l10, 288);
F344::run(($l6 + 656) & 0xFFFFFFFF, $l10);
__copy($__bloodpdfEngineM, ($l6 + 368) & 0xFFFFFFFF, $l10, 288);
F344::run(($l6 + 368) & 0xFFFFFFFF, $l10);
__copy($__bloodpdfEngineM, ($l6 + 80) & 0xFFFFFFFF, $l10, 288);
F344::run(($l6 + 80) & 0xFFFFFFFF, $l10);
__storeI328($l6, 0);
$t20 = (($l18 === 0)) ? 437376 : $l17;
$l17 = (($l22 === 0)) ? 437376 : $l21;
$t21 = __loadF64($l10 + 256);
$t22 = __loadF64($l10 + 264);
$t23 = __loadF64($l10 + 272);
F345::run(($l6 + 1232) & 0xFFFFFFFF, $l1, $l5, $t20, $l18, $l4, (($l20 === 0)) ? 437376 : $l19, $l20, $l17, $l22, $l17, $l22, 437376, 0, $l16, 437376, 0, 0, $l15, $l14, $l13, $l12, $l11, (($l24 === 0)) ? 437376 : $l23, $l24, (($l26 === 0)) ? 437376 : $l25, $l26, ($l6 + 1112) & 0xFFFFFFFF, ($l6 + 840) & 0xFFFFFFFF, ($l6 + 568) & 0xFFFFFFFF, ($l6 + 296) & 0xFFFFFFFF, $t21, $t22, ($l10 + 144) & 0xFFFFFFFF, $t23, 0.0, ($l2 + 1800) & 0xFFFFFFFF, $l6, 0, 0);
$t24 = __loadI64($l2 + 1784);
$l22 = $t24;
$t25 = !__ltu64($l3, $l22);
if ($t25) { break 2; }
do {
$t26 = __loadI32($l2 + 1776);
$l10 = $t26;
$t27 = __loadI64((($l10 + $l9) & 0xFFFFFFFF) + 232);
$t28 = !__ltu64($l4, $t27);
if ($t28) { break 1; }
F346::run(($l1 + 3048) & 0xFFFFFFFF, $l7);
break 5;
} while (false);
$l3 = __add64($l4, 1);
$t29 = (((int)(($l3 === 0))) === 0);
if ($t29) { break 3; }
F38::run(1620812892, 150);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1620812892, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1620812892, 135);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t30 = __loadI64($l2 + 1792);
$t31 = ($t30 !== 0);
if ($t31) { break 1; }
__storeI64($l6 + 1336, 0);
__storeI64($l6 + 1352, 0);
__storeI64($l6 + 1344, $l22);
__storeI32($l6 + 1336, $l10);
F340::run(($l6 + 1336) & 0xFFFFFFFF, $l22, $l22, 3241625785);
$t32 = __loadI32($l6 + 1336);
$l10 = $t32;
__storeI32($l2 + 1776, $l10);
$t33 = __loadI64($l6 + 1344);
__storeI64($l2 + 1784, $t33);
$t34 = __loadI64($l6 + 1352);
__storeI64($l2 + 1792, $t34);
} while (false);
__storeI64((($l10 + (__mul32($l8, 288))) & 0xFFFFFFFF) + 232, $l3);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l6 + 1232) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l6 + 1360) & 0xFFFFFFFF;
}
}
