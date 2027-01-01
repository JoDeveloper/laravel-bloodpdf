<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2155 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
do {
$t0 = __loadI64($l0 + 88);
$l6 = $t0;
$t1 = !__ltu64($l4, $l6);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 80);
$t3 = __loadI32((($t2 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t4 = ($t3 === $l1);
if ($t4) { break 2; }
} while (false);
do {
$t5 = __loadI64($l0 + 8);
$t6 = !__ltu64($t5, 2);
if ($t6) { break 1; }
F2157::run($l0, $l1, $l2, $l3);
break 3;
} while (false);
$t7 = __loadI32($l0 + 80);
F539::run($l5, $l0, $t7, $l6, $l1, $l3);
$t8 = __loadI32($l5 + 12);
$l7 = $t8;
do {
$t9 = __loadI328U($l5);
$t10 = $t9;
if ($t10) { break 1; }
$l4 = $l7;
break 2;
} while (false);
$t11 = __loadI32($l5 + 8);
$t12 = __loadI64($l5 + 16);
$t13 = __loadI328U($l5 + 24);
F2158::run($l0, $t11, $l7, $t12, $t13, $l1, $l2);
break 2;
} while (false);
do {
$t14 = __loadI64($l0 + 112);
$t15 = __ltu64($l4, $t14);
if ($t15) { break 1; }
F48::run(908190259, 53);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t16 = __loadI32($l0 + 104);
$l0 = ($t16 + (__mul32((($l4 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t17 = __loadI64($l2);
__storeI64($l0, $t17);
$t18 = __loadI64($l2 + 8);
__storeI64($l0 + 8, $t18);
$t19 = __loadI64($l2 + 16);
__storeI64($l0 + 16, $t19);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}
