<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1808 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l4 = ($__bloodpdfEngineG0 - 288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
$t0 = __loadI328U($l1 + 160);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 216) & 0xFFFFFFFF, ($l1 + 168) & 0xFFFFFFFF, 72);
F1514::run(($l4 + 216) & 0xFFFFFFFF);
do {
$t2 = (($l3 & 1) === 0);
if ($t2) { break 1; }
F1997::run(($l4 + 216) & 0xFFFFFFFF);
} while (false);
$t3 = F283::run($l0, 624, 2472131761);
$l1 = $t3;
__copy($__bloodpdfEngineM, ($l1 + 104) & 0xFFFFFFFF, ($l4 + 216) & 0xFFFFFFFF, 72);
__storeI328($l1, 19);
break 2;
} while (false);
do {
$t4 = __loadI328U($l1);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 64) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 152);
$l1 = ($l4 + 120) & 0xFFFFFFFF;
F1514::run($l1);
do {
$t6 = (($l3 & 1) === 0);
if ($t6) { break 1; }
F1997::run($l1);
} while (false);
$t7 = F283::run($l0, 624, 2472131761);
$l1 = $t7;
__copy($__bloodpdfEngineM, ($l1 + 104) & 0xFFFFFFFF, ($l4 + 64) & 0xFFFFFFFF, 152);
__storeI328($l1, 20);
break 2;
} while (false);
$t8 = __loadI328U($l1 + 240);
$t9 = ($t8 === 0);
if ($t9) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 8) & 0xFFFFFFFF, ($l1 + 248) & 0xFFFFFFFF, 56);
F1514::run(($l4 + 8) & 0xFFFFFFFF);
do {
$t10 = (($l3 & 1) === 0);
if ($t10) { break 1; }
F1997::run(($l4 + 8) & 0xFFFFFFFF);
} while (false);
$t11 = F283::run($l0, 624, 2472131761);
$l1 = $t11;
__copy($__bloodpdfEngineM, ($l1 + 104) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF, 56);
__storeI328($l1, 21);
} while (false);
__storeI64($l1 + 40, 0);
__storeI64($l1 + 48, 0);
__storeI64($l1 + 56, 0);
__storeI64($l1 + 64, 0);
__storeI64($l1 + 88, 0);
__storeI64($l1 + 80, -4647714812233515008);
__storeI64($l1 + 72, -4647714812233515008);
__storeI64($l1 + 96, 0);
$t12 = __loadI64($l2 + 24);
__storeI64($l1 + 32, $t12);
$t13 = __loadI64($l2 + 16);
__storeI64($l1 + 24, $t13);
$t14 = __loadI64($l2 + 8);
__storeI64($l1 + 16, $t14);
$t15 = __loadI64($l2);
__storeI64($l1 + 8, $t15);
$t16 = __loadI64($l0 + 8);
__storeI64($l0 + 8, __add64($t16, 1));
} while (false);
$__bloodpdfEngineG0 = ($l4 + 288) & 0xFFFFFFFF;
}
}
