<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2100 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
__storeI64($l3 + 112, 0);
__storeI64($l3 + 104, 0);
__storeI64($l3 + 96, 0);
__storeI64($l3 + 88, 0);
F1857::run(($l3 + 88) & 0xFFFFFFFF, $l0, $l1, $l2);
do {
do {
$t0 = __loadI328U($l3 + 88);
$t1 = $t0;
if ($t1) { break 1; }
$l2 = 0;
$l1 = 1097374;
$l5 = 0;
break 2;
} while (false);
$t2 = __loadI64($l3 + 112);
$l5 = $t2;
$t3 = __loadI64($l3 + 104);
$l4 = $t3;
$t4 = __loadI32($l3 + 100);
$l2 = $t4;
$t5 = __loadI32($l3 + 96);
$l1 = $t5;
} while (false);
__storeI64($l3 + 128, $l4);
__storeI32($l3 + 124, $l2);
__storeI32($l3 + 120, $l1);
__storeI64($l3 + 136, $l5);
F1943::run(($l3 + 48) & 0xFFFFFFFF, ($l3 + 120) & 0xFFFFFFFF);
do {
$t6 = ($l5 < 1);
if ($t6) { break 1; }
F64::run(($l3 + 120) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l3 + 168) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF, 40);
__copy($__bloodpdfEngineM, ($l3 + 8) & 0xFFFFFFFF, ($l3 + 168) & 0xFFFFFFFF, 40);
F1944::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 168) & 0xFFFFFFFF);
do {
do {
$t7 = __loadI328U($l3 + 8);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = __loadI64($l3 + 200);
__storeI64($l3 + 160, $t9);
$t10 = __loadI64($l3 + 192);
__storeI64($l3 + 152, $t10);
$t11 = __loadI64($l3 + 184);
__storeI64($l3 + 144, $t11);
__storeI64($l3 + 184, 0);
__storeI64($l3 + 192, 0);
__storeI64($l3 + 200, 0);
$t12 = F344::run(($l3 + 144) & 0xFFFFFFFF, 1228944);
$l2 = $t12;
$t13 = __loadI64($l3 + 160);
$t14 = ($t13 < 1);
if ($t14) { break 2; }
F64::run(($l3 + 144) & 0xFFFFFFFF);
break 2;
} while (false);
$l2 = 0;
$t15 = __loadI328U($l3 + 168);
$t16 = ($t15 !== 1);
if ($t16) { break 1; }
F1946::run(($l3 + 168) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 208) & 0xFFFFFFFF;
return $l2;
}
}
