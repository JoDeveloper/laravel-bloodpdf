<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F947 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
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
$l2 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F944::run(($l2 + 72) & 0xFFFFFFFF, $l1, 44);
__storeI64($l2 + 64, 0);
__storeI64($l2 + 56, 0);
__storeI64($l2 + 48, 0);
$t0 = __loadI64($l2 + 88);
$l3 = $t0;
$t1 = __loadI64($l2 + 80);
$l4 = $t1;
$l5 = $l4;
$t2 = __loadI32($l2 + 72);
$l6 = $t2;
$l1 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l5 === 0);
if ($t3) { break 2; }
F1619::run($l2, $l1);
$t4 = __loadI64($l2 + 16);
$l7 = $t4;
__storeI64($l2 + 40, $l7);
$t5 = __loadI64($l2 + 8);
$l8 = $t5;
__storeI64($l2 + 32, $l8);
$t6 = __loadI64($l2);
__storeI64($l2 + 24, $t6);
do {
do {
$t7 = (((($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $l8) === 0);
if ($t7) { break 1; }
$t8 = F74::run(($l2 + 48) & 0xFFFFFFFF, 24, 4231558281);
$l9 = $t8;
$t9 = __loadI64($l2 + 40);
__storeI64($l9 + 16, $t9);
$t10 = __loadI64($l2 + 32);
__storeI64($l9 + 8, $t10);
$t11 = __loadI64($l2 + 24);
__storeI64($l9, $t11);
break 2;
} while (false);
$t12 = ($l7 < 1);
if ($t12) { break 1; }
F64::run(($l2 + 24) & 0xFFFFFFFF);
} while (false);
$l5 = __add64($l5, -1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F347::run($l6, $l4, $l3);
$t13 = __loadI64($l2 + 64);
__storeI64($l0 + 16, $t13);
$t14 = __loadI64($l2 + 56);
__storeI64($l0 + 8, $t14);
$t15 = __loadI64($l2 + 48);
__storeI64($l0, $t15);
$__bloodpdfEngineG0 = ($l2 + 96) & 0xFFFFFFFF;
}
}
