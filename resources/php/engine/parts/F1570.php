<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1570 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 80, 0);
__storeI64($l2 + 72, 0);
__storeI64($l2 + 64, 0);
__storeI64($l2 + 56, 0);
$l3 = 1;
do {
$t0 = F1565::run($l0, $l1, 1243592);
$t1 = $t0 & 1;
if ($t1) { break 1; }
$l3 = 1;
$t2 = F1565::run($l0, $l1, 1220720);
$t3 = $t2 & 1;
if ($t3) { break 1; }
$l3 = 0;
$t4 = F1565::run($l0, $l1, 1243688);
$t5 = (($t4 & 1) === 0);
if ($t5) { break 1; }
F672::run(($l2 + 56) & 0xFFFFFFFF, $l0, $l1, 1245848);
do {
do {
$t6 = __loadI328U($l2 + 56);
$t7 = $t6;
if ($t7) { break 1; }
$l4 = 0;
$l5 = 4;
$l1 = 0;
$l0 = 1050532;
break 2;
} while (false);
$t8 = __loadI64($l2 + 80);
$l4 = $t8;
$t9 = __loadI64($l2 + 72);
$l5 = $t9;
$t10 = __loadI32($l2 + 68);
$l1 = $t10;
$t11 = __loadI32($l2 + 64);
$l0 = $t11;
} while (false);
__storeI64($l2 + 120, $l5);
__storeI32($l2 + 116, $l1);
__storeI32($l2 + 112, $l0);
__storeI64($l2 + 128, $l4);
F65::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 112) & 0xFFFFFFFF);
$t12 = __loadI64($l2 + 48);
$l5 = $t12;
__storeI64($l2 + 104, $l5);
$t13 = __loadI64($l2 + 40);
__storeI64($l2 + 96, $t13);
$t14 = __loadI64($l2 + 32);
__storeI64($l2 + 88, $t14);
do {
$t15 = ($l4 < 1);
if ($t15) { break 1; }
F64::run(($l2 + 112) & 0xFFFFFFFF);
} while (false);
F829::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 88) & 0xFFFFFFFF);
$t16 = __loadI64($l2 + 24);
$l4 = $t16;
__storeI64($l2 + 152, $l4);
$t17 = __loadI64($l2 + 16);
__storeI64($l2 + 144, $t17);
$t18 = __loadI64($l2 + 8);
__storeI64($l2 + 136, $t18);
do {
$t19 = ($l5 < 1);
if ($t19) { break 1; }
F64::run(($l2 + 88) & 0xFFFFFFFF);
} while (false);
$t20 = F386::run(1220600, ($l2 + 136) & 0xFFFFFFFF);
$l1 = $t20;
do {
$t21 = ($l4 < 1);
if ($t21) { break 1; }
F64::run(($l2 + 136) & 0xFFFFFFFF);
} while (false);
$l3 = $l1 ^ 1;
} while (false);
$__bloodpdfEngineG0 = ($l2 + 160) & 0xFFFFFFFF;
return $l3;
}
}
