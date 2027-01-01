<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F520 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = __loadI328U($l1 + 824);
$l4 = $t0;
$t1 = $l4;
if ($t1) { break 1; }
$t2 = __loadI328U($l1 + 888);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = __loadI328U($l1 + 952);
$t5 = $t4;
if ($t5) { break 1; }
$t6 = __loadI32($l1 + 1904);
$t7 = __loadI64($l1 + 1912);
$l5 = $t7;
F1561::run($l0, (($l5 === 0)) ? 1298368 : $t6, $l5, $l2, ($l1 + 1184) & 0xFFFFFFFF);
break 2;
} while (false);
$t8 = __loadI64($l1 + 1912);
$l6 = $t8;
F78::run(($l3 + 8) & 0xFFFFFFFF, 0, 0, 0, 56, __add64($l6, 3), 0, 3864769737);
__storeI64($l3 + 96, 0);
__storeI32($l3 + 92, 0);
$t9 = __loadI64($l3 + 24);
__storeI64($l3 + 104, $t9);
$t10 = __loadI64($l3 + 8);
__storeI6432($l3 + 88, $t10);
do {
$t11 = ($l4 === 0);
if ($t11) { break 1; }
$t12 = F74::run(($l3 + 88) & 0xFFFFFFFF, 56, 3864769737);
__copy($__bloodpdfEngineM, $t12, ($l1 + 832) & 0xFFFFFFFF, 56);
} while (false);
do {
$t13 = __loadI328U($l1 + 888);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
$t15 = F74::run(($l3 + 88) & 0xFFFFFFFF, 56, 3864769737);
__copy($__bloodpdfEngineM, $t15, ($l1 + 896) & 0xFFFFFFFF, 56);
} while (false);
do {
do {
do {
$t16 = __loadI328U($l1 + 952);
$t17 = $t16;
if ($t17) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l7 = ($l1 + 960) & 0xFFFFFFFF;
$l5 = 0;
$l4 = 0;
break 2;
} while (false);
$l4 = 1;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t18 = $l4;
if ($t18 === 0) { break 1; } elseif ($t18 === 1) { break 2; } else { break 2; }
} while (false);
$t19 = F74::run(($l3 + 88) & 0xFFFFFFFF, 56, 3864769737);
__copy($__bloodpdfEngineM, $t19, $l7, 56);
$l4 = 1;
continue 2;
} while (false);
do {
do {
$t20 = ($l5 === $l6);
if ($t20) { break 1; }
$t21 = __loadI32($l1 + 1904);
__copy($__bloodpdfEngineM, ($l3 + 32) & 0xFFFFFFFF, ($t21 + (__mul32((($l5 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF, 56);
$l5 = __add64($l5, 1);
$l7 = ($l3 + 32) & 0xFFFFFFFF;
break 2;
} while (false);
$t22 = __loadI32($l3 + 88);
$l4 = $t22;
$t23 = __loadI64($l3 + 96);
$l5 = $t23;
F1561::run($l0, (($l5 === 0)) ? 1298368 : $l4, $l5, $l2, ($l1 + 1184) & 0xFFFFFFFF);
$t24 = __loadI64($l3 + 104);
$t25 = ($t24 === 0);
if ($t25) { break 3; }
F85::run($l4);
break 3;
} while (false);
$l4 = 0;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l3 + 112) & 0xFFFFFFFF;
}
}
