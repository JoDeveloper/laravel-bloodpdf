<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1091 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = ($l0 + 48) & 0xFFFFFFFF;
do {
$t0 = __loadI64($l0 + 232);
$l4 = __shru64($t0, 11);
$t1 = __loadI64($l0 + 56);
$l5 = $t1;
$t2 = __ltu64($l4, $l5);
if ($t2) { break 1; }
F78::run($l2, 0, 0, 0, 4, (($l5 === 0)) ? 256 : 2048, 0, 3065408097);
$t3 = __loadI64($l2);
$l5 = $t3;
$t4 = __loadI64($l2 + 16);
$l6 = $t4;
$t5 = F74::run($l3, 24, 3065408097);
$l7 = $t5;
__storeI64($l7 + 16, $l6);
__storeI64($l7 + 8, 0);
__storeI32($l7 + 4, 0);
__storeI6432($l7, $l5);
$t6 = __loadI64($l0 + 56);
$l5 = $t6;
} while (false);
do {
do {
$t7 = !__ltu64($l4, $l5);
if ($t7) { break 1; }
$t8 = __loadI32($l3);
$l3 = $t8;
$l7 = ($l4 & 0xFFFFFFFF);
do {
$t9 = __loadI64($l0 + 64);
$t10 = ($t9 !== 0);
if ($t10) { break 1; }
__storeI64($l2 + 40, 0);
__storeI64($l2 + 32, $l5);
__storeI32($l2 + 28, 0);
__storeI32($l2 + 24, $l3);
F1307::run(($l2 + 24) & 0xFFFFFFFF, $l5, $l5, 3065408097);
$t11 = __loadI32($l2 + 24);
$l3 = $t11;
$t12 = __loadI64($l2 + 32);
$l4 = $t12;
$t13 = __loadI64($l2 + 40);
__storeI64($l0 + 64, $t13);
__storeI64($l0 + 56, $l4);
__storeI32($l0 + 52, 0);
__storeI32($l0 + 48, $l3);
} while (false);
$t14 = F74::run(($l3 + (__mul32($l7, 24))) & 0xFFFFFFFF, 4, 2263002861);
__storeF32($t14, $l1);
$t15 = __loadI64($l0 + 232);
$l4 = __add64($t15, 1);
$t16 = ($l4 === 0);
if ($t16) { break 2; }
__storeI64($l0 + 232, $l4);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1532704048, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1532704048, 34);
throw new \RuntimeException('wasm trap: unreachable');
}
}
