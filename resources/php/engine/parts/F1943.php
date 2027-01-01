<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1943 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F65::run(($l2 + 80) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l2 + 96);
$l3 = $t0;
__storeI64($l2 + 216, $l3);
$t1 = __loadI64($l2 + 88);
$l4 = $t1;
__storeI64($l2 + 208, $l4);
$t2 = __loadI32($l2 + 84);
__storeI32($l2 + 204, $t2);
$t3 = __loadI32($l2 + 80);
$l1 = $t3;
__storeI32($l2 + 200, $l1);
F1846::run(($l2 + 176) & 0xFFFFFFFF, ($l2 + 200) & 0xFFFFFFFF, 0);
do {
do {
$t4 = __loadI328U($l2 + 176);
$t5 = ($t4 !== 1);
if ($t5) { break 1; }
$t6 = __loadI64($l2 + 192);
$l5 = $t6;
$t7 = __loadF64($l2 + 184);
$l6 = $t7;
__storeI32($l2 + 108, 0);
__storeI64($l2 + 120, (($l3 === 0)) ? 0 : -5764607523034234880);
$l7 = (int)(($l3 < -6917529027641081856));
__storeI32($l2 + 104, ($l7) ? (($l2 + 200) & 0xFFFFFFFF) : $l1);
$l3 = ($l7) ? ((__shru64($l3, 56)) & 31) : $l4;
__storeI64($l2 + 112, $l3);
do {
$t8 = __ltu64($l3, $l5);
if ($t8) { break 1; }
F531::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 104) & 0xFFFFFFFF, $l5, $l3, 1, 1479926413);
$t9 = __loadI64($l2 + 72);
__storeI64($l2 + 168, $t9);
$t10 = __loadI64($l2 + 64);
__storeI64($l2 + 160, $t10);
$t11 = __loadI64($l2 + 56);
__storeI64($l2 + 152, $t11);
F65::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 152) & 0xFFFFFFFF);
$t12 = __loadI64($l2 + 48);
$l3 = $t12;
__storeI64($l2 + 144, $l3);
$t13 = __loadI64($l2 + 40);
__storeI64($l2 + 136, $t13);
$t14 = __loadI64($l2 + 32);
__storeI64($l2 + 128, $t14);
do {
$t15 = __loadI64($l2 + 216);
$t16 = ($t15 < 1);
if ($t16) { break 1; }
F64::run(($l2 + 200) & 0xFFFFFFFF);
} while (false);
F1701::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 128) & 0xFFFFFFFF);
$t17 = __loadI32($l2 + 8);
$l1 = $t17;
$t18 = __loadI64($l2 + 16);
$l4 = $t18;
$t19 = __loadI64($l2 + 24);
__storeI64($l0 + 32, $t19);
__storeI64($l0 + 24, $l4);
__storeI32($l0 + 20, 0);
__storeI32($l0 + 16, $l1);
do {
$t20 = ($l3 < 1);
if ($t20) { break 1; }
F64::run(($l2 + 128) & 0xFFFFFFFF);
} while (false);
__storeF64($l0 + 8, $l6);
$l1 = 1;
break 3;
} while (false);
F48::run(739963206, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = 0;
$t21 = ($l3 < 1);
if ($t21) { break 1; }
F64::run(($l2 + 200) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l2 + 224) & 0xFFFFFFFF;
}
}
