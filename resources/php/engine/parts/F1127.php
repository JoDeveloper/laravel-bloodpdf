<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1127 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l2 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = __loadI328U($l1 + 237);
$l3 = $t0;
$t1 = ($l3 !== 1);
if ($t1) { break 1; }
$t2 = __loadF64($l1 + 104);
$l4 = $t2;
$t3 = __loadF64($l1 + 96);
$l5 = $t3;
$l6 = $l4 + $l5;
$t4 = __loadF64($l1 + 120);
$l7 = $t4;
$t5 = __loadF64($l1 + 112);
$l8 = $t5;
break 2;
} while (false);
$t6 = __loadF64($l1 + 112);
$l8 = $t6;
$t7 = __loadF64($l1 + 120);
$l7 = $t7;
$l6 = $l8 + $l7;
$t8 = __loadF64($l1 + 104);
$l4 = $t8;
$t9 = __loadF64($l1 + 96);
$l5 = $t9;
} while (false);
$t10 = __loadF64($l1 + 200);
__storeF64($l2 + 104, $t10);
$t11 = __loadF64($l1 + 192);
__storeF64($l2 + 96, $t11);
$t12 = __loadF64($l1 + 184);
__storeF64($l2 + 88, $t12);
$t13 = __loadF64($l1 + 176);
__storeF64($l2 + 80, $t13);
$t14 = __loadI32($l1 + 224);
$l9 = $t14;
$t15 = __loadI328U($l1 + 236);
$l10 = $t15;
__storeI328($l2 + 57, $l3);
__storeI328($l2 + 56, $l10);
__storeF64($l2 + 48, $l4);
__storeF64($l2 + 40, $l5);
__storeF64($l2 + 32, $l7);
__storeF64($l2 + 24, $l8);
__storeI32($l2 + 16, $l9);
__storeI328($l2 + 8, 7);
$t16 = __loadI32($l1 + 228);
$t17 = __loadI32($l1 + 232);
$t18 = __loadF64($l1 + 144);
$t19 = __loadF64($l1 + 152);
$t20 = __loadF64($l1 + 160);
F1331::run($l0, ($l2 + 8) & 0xFFFFFFFF, $l1, $t16, 4294967295, $t17, $l6, $t18, $t19, $t20, ($l2 + 80) & 0xFFFFFFFF, ($l1 + 72) & 0xFFFFFFFF, 0, 0.0, 0.0);
do {
$t21 = __loadI64($l0 + 8);
$l11 = $t21;
$l12 = __add64($l11, -1);
$t22 = __ltu64($l11, $l12);
if ($t22) { break 1; }
$t23 = __loadI32($l0);
$l3 = $t23;
$t24 = __loadF64($l1 + 168);
$l4 = $t24;
do {
$t25 = __loadI64($l0 + 16);
$t26 = ($t25 !== 0);
if ($t26) { break 1; }
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, $l11);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, $l3);
F1111::run(($l2 + 8) & 0xFFFFFFFF, $l11, $l11, 1341325431);
$t27 = __loadI32($l2 + 8);
$l3 = $t27;
$t28 = __loadI64($l2 + 16);
$l11 = $t28;
$t29 = __loadI64($l2 + 24);
__storeI64($l0 + 16, $t29);
__storeI64($l0 + 8, $l11);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l3);
} while (false);
__storeF64((((($l3 + (__mul32((($l12 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF) + 224) & 0xFFFFFFFF), $l4);
$__bloodpdfEngineG0 = ($l2 + 112) & 0xFFFFFFFF;
return;
} while (false);
F45::run(670662715, 66);
throw new \RuntimeException('wasm trap: unreachable');
}
}
