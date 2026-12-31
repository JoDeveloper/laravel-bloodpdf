<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1441 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l5 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
$t0 = (($l4 & 1) === 0);
if ($t0) { break 1; }
F145::run(($l5 + 24) & 0xFFFFFFFF, $l1, $l3);
$t1 = __loadI64($l5 + 24);
$l6 = $t1;
break 2;
} while (false);
F146::run(($l5 + 40) & 0xFFFFFFFF, $l1, $l3);
$t2 = __loadI64($l5 + 40);
$l6 = $t2;
} while (false);
do {
do {
$t3 = (($l6 & 255) !== 1);
if ($t3) { break 1; }
do {
$l6 = __shru64($l6, 32);
$t4 = __loadI64($l1 + 264);
$t5 = __ltu64($l6, $t4);
if ($t5) { break 1; }
F41::run(1889243560, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t6 = __loadI32($l1 + 256);
$l4 = ($t6 + (__mul32((($l6 & 0xFFFFFFFF)), 2936))) & 0xFFFFFFFF;
$t7 = __loadI328U($l4 + 2900);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = __loadI328U($l4 + 2851);
$t10 = ($t9 === 20);
if ($t10) { break 1; }
$t11 = __loadI328U($l4 + 2852);
$t12 = ($t11 === 2);
if ($t12) { break 1; }
$t13 = __loadI32($l4 + 2040);
$t14 = __loadI64($l4 + 2048);
$l6 = $t14;
F147::run($l5, $l1, $l4, (($l6 === 0)) ? 437376 : $t13, $l6, $l3);
$t15 = __loadI64($l5 + 16);
$l6 = $t15;
__storeI64($l5 + 72, $l6);
$t16 = __loadI64($l5 + 8);
__storeI64($l5 + 64, $t16);
$t17 = __loadI64($l5);
__storeI64($l5 + 56, $t17);
F152::run($l0, $l2, ($l5 + 56) & 0xFFFFFFFF, $l4);
$t18 = ($l6 < 1);
if ($t18) { break 2; }
F61::run(($l5 + 56) & 0xFFFFFFFF);
break 2;
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 33);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 80) & 0xFFFFFFFF;
}
}
