<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1322 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
do {
do {
$t0 = __loadI64($l1 + 16);
$l5 = $t0;
$t1 = __loadI64($l1 + 8);
$l6 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t1;
$t2 = ($l6 !== 0);
if ($t2) { break 1; }
$l1 = 0;
$l2 = 1097345;
$l5 = 0;
break 2;
} while (false);
do {
$l7 = $l2 & 255;
$t3 = ($l7 > 5);
if ($t3) { break 1; }
$t4 = ((((1 << ($l7 & 31)) & 0xFFFFFFFF) & 44) === 0);
if ($t4) { break 1; }
do {
$t5 = F344::run($l1, 1220288);
$t6 = $t5 & 1;
if ($t6) { break 1; }
$t7 = __loadI64($l1 + 16);
$l5 = $t7;
__storeI64($l3 + 72, $l5);
$t8 = __loadI64($l1 + 8);
__storeI64($l3 + 64, $t8);
$t9 = __loadI64($l1);
__storeI64($l3 + 56, $t9);
do {
do {
$t10 = ($l5 > 0);
if ($t10) { break 1; }
$t11 = ($l5 !== -5764607523034234880);
if ($t11) { break 2; }
} while (false);
F73::run(($l3 + 56) & 0xFFFFFFFF);
$t12 = __loadI64($l3 + 72);
$l5 = $t12;
} while (false);
$t13 = __loadI64($l3 + 64);
$l4 = $t13;
$t14 = __loadI32($l3 + 60);
$l1 = $t14;
$t15 = __loadI32($l3 + 56);
$l2 = $t15;
break 3;
} while (false);
F97::run(($l3 + 104) & 0xFFFFFFFF, $l6);
__storeI64($l3 + 96, 0);
__storeI64($l3 + 88, $l6);
$t16 = __loadI32($l1);
__storeI32($l3 + 80, (($l5 < -6917529027641081856)) ? $l1 : $t16);
$l1 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t17 = F659::run(($l3 + 80) & 0xFFFFFFFF);
$l2 = $t17;
$t18 = ($l2 + 4294967286) & 0xFFFFFFFF;
if ($t18 === 0) { break 4; } elseif ($t18 === 1) { break 3; } elseif ($t18 === 2) { break 3; } elseif ($t18 === 3) { break 1; } else { break 2; }
} while (false);
F99::run(($l3 + 104) & 0xFFFFFFFF, 10);
$l1 = 1;
continue 4;
} while (false);
$t19 = ($l2 === 1114112);
if ($t19) { break 4; }
} while (false);
F953::run(($l3 + 104) & 0xFFFFFFFF, $l2);
$l1 = 0;
continue 2;
} while (false);
$l2 = $l1 & 1;
$l1 = 0;
$t20 = $l2;
if ($t20) { continue 1; }
F99::run(($l3 + 104) & 0xFFFFFFFF, 10);
$l1 = 0;
continue 1;
}
} while (false);
F267::run(($l3 + 32) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF);
$t21 = __loadI64($l3 + 48);
$l5 = $t21;
$t22 = __loadI64($l3 + 40);
$l4 = $t22;
$t23 = __loadI32($l3 + 36);
$l1 = $t23;
$t24 = __loadI32($l3 + 32);
$l2 = $t24;
break 2;
} while (false);
F1323::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l2, 8.0);
$t25 = __loadI64($l3 + 24);
$l5 = $t25;
$t26 = __loadI64($l3 + 16);
$l4 = $t26;
$t27 = __loadI32($l3 + 12);
$l1 = $t27;
$t28 = __loadI32($l3 + 8);
$l2 = $t28;
} while (false);
__storeI32($l0, $l2);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l4);
__storeI64($l0 + 16, $l5);
$__bloodpdfEngineG0 = ($l3 + 128) & 0xFFFFFFFF;
}
}
