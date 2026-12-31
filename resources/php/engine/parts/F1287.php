<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1287 {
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
$l2 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = __loadI64($l0 + 224);
$l3 = $t0;
$l4 = __shru64($l3, 13);
$t1 = __loadI64($l0 + 32);
$l5 = $t1;
$t2 = !__ltu64($l4, $l5);
if ($t2) { break 1; }
$t3 = __loadI32($l0 + 24);
$l6 = $t3;
$l7 = $l5;
break 2;
} while (false);
F138::run(($l2 + 16) & 0xFFFFFFFF, 0, 0, 0, 2, (($l5 === 0)) ? 256 : 8192, 0, 3564409411);
$t4 = __loadI32($l0 + 24);
$l6 = $t4;
$t5 = __loadI32($l2 + 16);
$l8 = $t5;
$t6 = __loadI64($l2 + 32);
$l9 = $t6;
do {
$t7 = __loadI64($l0 + 40);
$l7 = $t7;
$t8 = __ltu64($l5, $l7);
if ($t8) { break 1; }
F68::run($l2, $l6, $l5, $l7, 24, 3564409411);
$t9 = __loadI32($l2);
$l6 = $t9;
$t10 = __loadI64($l2 + 8);
$l7 = $t10;
__storeI64($l0 + 24, 0);
__storeI64($l0 + 40, $l7);
__storeI32($l0 + 24, $l6);
} while (false);
$l7 = __add64($l5, 1);
__storeI64($l0 + 32, $l7);
$l10 = ($l6 + (__mul32((($l5 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
__storeI64($l10 + 16, $l9);
__storeI64($l10 + 8, 0);
__storeI32($l10 + 4, 0);
__storeI32($l10, $l8);
} while (false);
do {
do {
$t11 = !__ltu64($l4, $l7);
if ($t11) { break 1; }
$l10 = ($l4 & 0xFFFFFFFF);
do {
$t12 = __loadI64($l0 + 40);
$t13 = ($t12 !== 0);
if ($t13) { break 1; }
__storeI64($l2 + 40, 0);
__storeI64($l2 + 56, 0);
__storeI64($l2 + 48, $l7);
__storeI32($l2 + 40, $l6);
F1284::run(($l2 + 40) & 0xFFFFFFFF, $l7, $l7, 3564409411);
$t14 = __loadI32($l2 + 40);
$l6 = $t14;
__storeI32($l0 + 24, $l6);
$t15 = __loadI64($l2 + 48);
__storeI64($l0 + 32, $t15);
$t16 = __loadI64($l2 + 56);
__storeI64($l0 + 40, $t16);
} while (false);
F1285::run(($l6 + (__mul32($l10, 24))) & 0xFFFFFFFF, $l1);
$l4 = __add64($l3, 1);
$t17 = ($l4 === 0);
if ($t17) { break 2; }
__storeI64($l0 + 224, $l4);
$__bloodpdfEngineG0 = ($l2 + 64) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1782204705, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1782204705, 34);
throw new \RuntimeException('wasm trap: unreachable');
}
}
