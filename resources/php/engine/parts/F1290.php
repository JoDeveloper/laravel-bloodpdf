<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1290 {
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
$l2 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = __loadI64($l0 + 232);
$l3 = $t0;
$l4 = __shru64($l3, 11);
$t1 = __loadI64($l0 + 56);
$l5 = $t1;
$t2 = !__ltu64($l4, $l5);
if ($t2) { break 1; }
$t3 = __loadI32($l0 + 48);
$l6 = $t3;
$l7 = $l5;
break 2;
} while (false);
F138::run(($l2 + 32) & 0xFFFFFFFF, 0, 0, 0, 4, (($l5 === 0)) ? 256 : 2048, 0, 3065408097);
$t4 = __loadI32($l0 + 48);
$l6 = $t4;
$t5 = __loadI32($l2 + 32);
$l8 = $t5;
$t6 = __loadI64($l2 + 48);
$l9 = $t6;
do {
$t7 = __loadI64($l0 + 64);
$l7 = $t7;
$t8 = __ltu64($l5, $l7);
if ($t8) { break 1; }
F68::run(($l2 + 16) & 0xFFFFFFFF, $l6, $l5, $l7, 24, 3065408097);
$t9 = __loadI32($l2 + 16);
$l6 = $t9;
$t10 = __loadI64($l2 + 24);
$l7 = $t10;
__storeI64($l0 + 48, 0);
__storeI64($l0 + 64, $l7);
__storeI32($l0 + 48, $l6);
} while (false);
$l7 = __add64($l5, 1);
__storeI64($l0 + 56, $l7);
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
$t12 = __loadI64($l0 + 64);
$t13 = ($t12 !== 0);
if ($t13) { break 1; }
__storeI64($l2 + 56, 0);
__storeI64($l2 + 72, 0);
__storeI64($l2 + 64, $l7);
__storeI32($l2 + 56, $l6);
F1304::run(($l2 + 56) & 0xFFFFFFFF, $l7, $l7, 3065408097);
$t14 = __loadI32($l2 + 56);
$l6 = $t14;
__storeI32($l0 + 48, $l6);
$t15 = __loadI64($l2 + 64);
__storeI64($l0 + 56, $t15);
$t16 = __loadI64($l2 + 72);
__storeI64($l0 + 64, $t16);
} while (false);
$l6 = ($l6 + (__mul32($l10, 24))) & 0xFFFFFFFF;
$t17 = __loadI32($l6);
$l10 = $t17;
do {
$t18 = __loadI64($l6 + 8);
$l4 = $t18;
$t19 = __loadI64($l6 + 16);
$l5 = $t19;
$t20 = __ltu64($l4, $l5);
if ($t20) { break 1; }
F68::run($l2, $l10, $l4, $l5, 4, 1402923039);
$t21 = __loadI32($l2);
$l10 = $t21;
$t22 = __loadI64($l2 + 8);
$l5 = $t22;
__storeI64($l6, 0);
__storeI64($l6 + 16, $l5);
__storeI32($l6, $l10);
} while (false);
__storeI64($l6 + 8, __add64($l4, 1));
__storeF32((($l10 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l1);
$l4 = __add64($l3, 1);
$t23 = ($l4 === 0);
if ($t23) { break 2; }
__storeI64($l0 + 232, $l4);
$__bloodpdfEngineG0 = ($l2 + 80) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1532704048, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1532704048, 34);
throw new \RuntimeException('wasm trap: unreachable');
}
}
