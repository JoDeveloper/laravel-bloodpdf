<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1128 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l4 = ($__bloodpdfEngineG0 - 3120) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = __loadI64($l0 + 264);
$t1 = !__ltu64($l1, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 256);
__copy($__bloodpdfEngineM, ($l4 + 184) & 0xFFFFFFFF, ($t2 + (__mul32($l1, 2936))) & 0xFFFFFFFF, 2936);
F167::run(($l4 + 184) & 0xFFFFFFFF);
do {
$t3 = __loadI328U($l4 + 3036);
$t4 = __loadI328U($l4 + 3084);
$t5 = __loadI328U($l4 + 3035);
$l5 = (((int)(($t3 === 2))) & $t4) & ((int)(($t5 !== 20)));
$t6 = $l5;
if ($t6) { break 1; }
F918::run(($l4 + 184) & 0xFFFFFFFF);
break 3;
} while (false);
$t7 = __loadI32($l4 + 2224);
$t8 = __loadI64($l4 + 2232);
$l6 = $t8;
F1113::run(($l4 + 24) & 0xFFFFFFFF, $l0, ($l4 + 184) & 0xFFFFFFFF, (($l6 === 0)) ? 437376 : $t7, $l6, $l2);
$t9 = __loadI64($l4 + 40);
$l6 = $t9;
$t10 = __loadI64($l4 + 32);
$l7 = $t10;
$t11 = __loadI32($l4 + 28);
$l8 = $t11;
$t12 = __loadI32($l4 + 24);
$l9 = $t12;
F918::run(($l4 + 184) & 0xFFFFFFFF);
$l10 = ($l4 + 88) & 0xFFFFFFFF;
$t13 = __loadI64($l3 + 16);
__storeI64($l10 + 16, $t13);
$t14 = __loadI64($l3);
__storeI64($l10, $t14);
$t15 = __loadI64($l3 + 8);
__storeI64($l10 + 8, $t15);
__storeI328($l4 + 48, 0);
do {
do {
$t16 = __loadI64($l4 + 104);
$l11 = $t16;
$t17 = ($l11 > 0);
if ($t17) { break 1; }
$t18 = ($l11 !== -5764607523034234880);
if ($t18) { break 2; }
} while (false);
F179::run($l10);
} while (false);
__storeI32($l4 + 168, $l2);
__storeI32($l4 + 172, $l1);
__storeI3216($l4 + 180, 1);
__storeI64($l4 + 128, $l6);
__storeI64($l4 + 120, $l7);
__storeI32($l4 + 116, $l8);
__storeI32($l4 + 112, $l9);
__storeI32($l4 + 176, 0);
__storeI64($l4 + 136, 0);
__storeI64($l4 + 144, 0);
__storeI64($l4 + 152, 0);
__storeI64($l4 + 160, 0);
$t19 = __loadI32($l0 + 2904);
$l1 = $t19;
do {
$t20 = __loadI64($l0 + 2912);
$l6 = $t20;
$t21 = __loadI64($l0 + 2920);
$l7 = $t21;
$t22 = __ltu64($l6, $l7);
if ($t22) { break 1; }
F68::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l6, $l7, 136, 1039423351);
$t23 = __loadI32($l4 + 8);
$l1 = $t23;
$t24 = __loadI64($l4 + 16);
$l7 = $t24;
__storeI64($l0 + 2904, 0);
__storeI64($l0 + 2920, $l7);
__storeI32($l0 + 2904, $l1);
} while (false);
__copy($__bloodpdfEngineM, ($l1 + (__mul32((($l6 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF, 136);
__storeI64($l0 + 2912, __add64($l6, 1));
break 2;
} while (false);
F41::run(519711675, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 3120) & 0xFFFFFFFF;
return $l5;
}
}
