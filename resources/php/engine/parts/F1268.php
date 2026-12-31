<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1268 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l7 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
__storeI64($l7 + 48, $l5);
__storeI64($l7 + 40, $l4);
__storeI32($l7 + 36, $l3);
__storeI32($l7 + 32, $l2);
do {
do {
do {
$t0 = F492::run($l0, ($l7 + 32) & 0xFFFFFFFF);
$l8 = $t0;
$t1 = (($l8 & 255) !== 1);
if ($t1) { break 1; }
$l4 = __shru64($l8, 32);
do {
$t2 = ($l5 < 1);
if ($t2) { break 1; }
F61::run(($l7 + 32) & 0xFFFFFFFF);
} while (false);
$t3 = __loadI64($l1 + 8);
$l5 = $t3;
$t4 = __ltu64($l4, $l5);
if ($t4) { break 2; }
F41::run(1080536743, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t5 = __loadI64($l1 + 8);
$l8 = $t5;
F68::run(($l7 + 16) & 0xFFFFFFFF, 0, 0, 0, 4, 2161073487);
$t6 = __loadI64($l7 + 24);
$l9 = $t6;
$t7 = __loadI32($l7 + 16);
$l10 = $t7;
__storeI32($l10, $l6);
$l6 = ($l8 & 0xFFFFFFFF);
$t8 = __loadI32($l1);
$l11 = $t8;
do {
$t9 = __loadI64($l1 + 16);
$l12 = $t9;
$t10 = __ltu64($l8, $l12);
if ($t10) { break 1; }
F68::run($l7, $l11, $l8, $l12, 24, 2161073487);
$t11 = __loadI32($l7);
$l11 = $t11;
$t12 = __loadI64($l7 + 8);
$l12 = $t12;
__storeI64($l1, 0);
__storeI64($l1 + 16, $l12);
__storeI32($l1, $l11);
} while (false);
__storeI64($l1 + 8, __add64($l8, 1));
$l1 = ($l11 + (__mul32($l6, 24))) & 0xFFFFFFFF;
__storeI64($l1 + 16, $l9);
__storeI64($l1 + 8, 1);
__storeI32($l1 + 4, 0);
__storeI32($l1, $l10);
F403::run($l0, $l2, $l3, $l4, $l5, $l6);
break 2;
} while (false);
$l2 = ($l4 & 0xFFFFFFFF);
$t13 = __loadI32($l1);
$l3 = $t13;
do {
$t14 = __loadI64($l1 + 16);
$t15 = ($t14 !== 0);
if ($t15) { break 1; }
__storeI64($l7 + 56, 0);
__storeI64($l7 + 72, 0);
__storeI64($l7 + 64, $l5);
__storeI32($l7 + 56, $l3);
F1269::run(($l7 + 56) & 0xFFFFFFFF, $l5, $l5);
$t16 = __loadI32($l7 + 56);
$l3 = $t16;
__storeI32($l1, $l3);
$t17 = __loadI64($l7 + 64);
__storeI64($l1 + 8, $t17);
$t18 = __loadI64($l7 + 72);
__storeI64($l1 + 16, $t18);
} while (false);
F688::run(($l3 + (__mul32($l2, 24))) & 0xFFFFFFFF, $l6);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 80) & 0xFFFFFFFF;
}
}
