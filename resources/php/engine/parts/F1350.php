<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1350 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
do {
do {
$t0 = __loadI328U($l0);
$t1 = ($t0 === 5);
if ($t1) { break 1; }
$l2 = 0;
break 2;
} while (false);
__storeI64($l1 + 312, 0);
__storeI64($l1 + 304, 6);
__storeI32($l1 + 300, 0);
__storeI32($l1 + 296, 264939);
F297::run(($l1 + 240) & 0xFFFFFFFF, $l0, ($l1 + 296) & 0xFFFFFFFF);
$l2 = 1;
do {
do {
do {
$t2 = __loadI328U($l1 + 240);
$l3 = $t2;
$t3 = ($l3 <= 1);
if ($t3) { break 1; }
$l0 = ($l1 + 240) & 0xFFFFFFFF;
break 2;
} while (false);
$t4 = $l3;
if ($t4) { break 2; }
__storeI64($l1 + 232, 0);
__storeI64($l1 + 224, 5);
__storeI32($l1 + 220, 0);
__storeI32($l1 + 216, 269884);
F297::run(($l1 + 160) & 0xFFFFFFFF, $l0, ($l1 + 216) & 0xFFFFFFFF);
$l2 = 1;
do {
$t5 = __loadI328U($l1 + 160);
$l3 = $t5;
$t6 = ($l3 <= 1);
if ($t6) { break 1; }
$l0 = ($l1 + 160) & 0xFFFFFFFF;
break 2;
} while (false);
$t7 = $l3;
if ($t7) { break 2; }
__storeI64($l1 + 152, 0);
__storeI64($l1 + 144, 5);
__storeI32($l1 + 140, 0);
__storeI32($l1 + 136, 263324);
F297::run(($l1 + 80) & 0xFFFFFFFF, $l0, ($l1 + 136) & 0xFFFFFFFF);
$l2 = 1;
do {
$t8 = __loadI328U($l1 + 80);
$l3 = $t8;
$t9 = ($l3 <= 1);
if ($t9) { break 1; }
$l0 = ($l1 + 80) & 0xFFFFFFFF;
break 2;
} while (false);
$t10 = $l3;
if ($t10) { break 2; }
__storeI64($l1 + 72, 0);
__storeI64($l1 + 64, 5);
__storeI32($l1 + 60, 0);
__storeI32($l1 + 56, 270515);
F297::run($l1, $l0, ($l1 + 56) & 0xFFFFFFFF);
$t11 = __loadI328U($l1);
$l0 = $t11;
$t12 = __loadI328U($l1 + 8);
$l2 = ((int)(($l0 === 1))) & $t12;
$t13 = ($l0 < 2);
if ($t13) { break 3; }
$l0 = $l1;
} while (false);
F292::run($l0);
break 2;
} while (false);
$l2 = 1;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 320) & 0xFFFFFFFF;
return $l2;
}
}
