<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F665 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l2 = ($__bloodpdfEngineG0 - 11536) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
do {
$t0 = __loadI328U($l1 + 12905);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadI328U($l1);
$l3 = $t2;
__storeI328($l1, 0);
do {
$t3 = ($l3 === 0);
if ($t3) { break 1; }
__copy($__bloodpdfEngineM, ($l2 + 5648) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 5640);
$t4 = __loadI328U($l2 + 8168);
$l3 = $t4;
__storeI328($l2 + 8168, 0);
do {
do {
$t5 = ($l3 === 0);
if ($t5) { break 1; }
$t6 = __loadI64($l2 + 8640);
$l4 = $t6;
$t7 = __loadI64($l2 + 8432);
$l5 = $t7;
$t8 = __loadI64($l2 + 8424);
$l6 = $t8;
$t9 = __loadI32($l2 + 8416);
$l3 = $t9;
$l7 = 0;
do {
do {
$t10 = __loadI64($l2 + 8440);
$l8 = $t10;
$t11 = ($l8 !== 0);
if ($t11) { break 1; }
$t12 = __loadI32($l2 + 8420);
$l9 = $t12;
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
$l10 = __add64($l4, $l8);
$t13 = __ltu64($l10, $l4);
if ($t13) { break 6; }
F520::run(($l2 + 11288) & 0xFFFFFFFF, 65536);
$t14 = __loadI64($l2 + 11312);
$l7 = $t14;
$t15 = __loadI64($l2 + 11304);
$l11 = $t15;
$t16 = __loadI64($l2 + 11296);
$l12 = $t16;
$t17 = __loadI32($l2 + 11292);
$l9 = $t17;
$t18 = __loadI32($l2 + 11288);
$l13 = $t18;
__storeI64($l0 + 16, $l5);
__storeI64($l0 + 8, ($l3) ? ((__ltu64($l8, $l6)) ? $l8 : $l6) : $l6);
__storeI32($l0, $l3);
$l3 = $l13;
$l4 = $l10;
$l6 = $l12;
$l5 = $l11;
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 11295) & 0xFFFFFFFF, ($l1 + 2536) & 0xFFFFFFFF, 240);
__storeI328($l2 + 8168, 1);
__copy($__bloodpdfEngineM, ($l2 + 8169) & 0xFFFFFFFF, ($l2 + 11288) & 0xFFFFFFFF, 247);
__storeI64($l2 + 8440, $l7);
__storeI64($l2 + 8432, $l5);
__storeI64($l2 + 8424, $l6);
__storeI32($l2 + 8420, $l9);
__storeI32($l2 + 8416, $l3);
__copy($__bloodpdfEngineM, ($l2 + 8448) & 0xFFFFFFFF, ($l1 + 2808) & 0xFFFFFFFF, 192);
__storeI64($l2 + 8640, $l4);
$l0 = ($l1 + 3008) & 0xFFFFFFFF;
$t19 = __loadI64($l0);
__storeI64($l2 + 8648, $t19);
$t20 = __loadI64($l0 + 8);
__storeI64($l2 + 8656, $t20);
$t21 = __loadI64($l0 + 16);
__storeI64($l2 + 8664, $t21);
$t22 = __loadI64($l0 + 24);
__storeI64($l2 + 8672, $t22);
break 2;
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, ($l2 + 5648) & 0xFFFFFFFF, 5640);
__storeI328($l1, 1);
__copy($__bloodpdfEngineM, ($l1 + 1) & 0xFFFFFFFF, ($l2 + 1) & 0xFFFFFFFF, 5647);
break 4;
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 3;
} while (false);
$t23 = __loadI64($l1 + 12880);
__storeI64($l0 + 16, $t23);
$t24 = __loadI64($l1 + 12872);
__storeI64($l0 + 8, $t24);
$t25 = __loadI64($l1 + 12864);
__storeI64($l0, $t25);
__storeI64($l1 + 12864, 0);
__storeI64($l1 + 12872, 0);
__storeI64($l1 + 12880, 0);
break 2;
} while (false);
F38::run(1882104019, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l2 + 11536) & 0xFFFFFFFF;
}
}
