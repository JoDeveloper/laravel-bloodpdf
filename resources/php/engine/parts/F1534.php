<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1534 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$t0 = F70::run($l9);
__storeI32($l1 + 656, $t0);
__storeI3216($l2 + 272, 0);
__storeI32($l2 + 264, $l3);
__storeI64($l2 + 8, 0);
__storeI64($l2, 4607182418800017408);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 32, 0);
__storeI64($l2 + 24, 4607182418800017408);
__storeI64($l2 + 40, 0);
$t1 = __loadI328U($l1 + 272);
$l9 = $t1;
$t2 = __loadI328U($l2 + 864);
$l3 = $t2;
do {
$t3 = __loadI64($l2 + 248);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
__storeI64($l2 + 248, 0);
} while (false);
$l11 = $l9 | $l3;
$l12 = ($l1 + 568) & 0xFFFFFFFF;
F660::run($l12);
__fill($__bloodpdfEngineM, $l12, 0, 59);
do {
$t5 = __loadI64($l1 + 640);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
__storeI64($l1 + 640, 0);
} while (false);
$l9 = ($l1 + 632) & 0xFFFFFFFF;
$l3 = $l11 & 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l8 === 0);
if ($t7) { break 2; }
$t8 = __loadF64((($l7 + 16) & 0xFFFFFFFF));
$l13 = $t8;
$t9 = __loadF64((($l7 + 8) & 0xFFFFFFFF));
$l14 = $t9;
$t10 = __loadI6432U($l7);
$l15 = $t10;
do {
$t11 = ($l3 === 0);
if ($t11) { break 1; }
F98::run($l9, 1094939, 14);
} while (false);
F98::run($l9, 1094018, 2);
do {
do {
$t12 = ($l14 != (0.0));
if ($t12) { break 1; }
$t13 = ($l13 == (0.0));
if ($t13) { break 2; }
} while (false);
F98::run($l9, 1093640, 8);
F1404::run($l9, $l14, -$l13, 1220624);
} while (false);
F1382::run($l9, 1220816, $l15);
F98::run($l9, 1094856, 6);
do {
$t14 = ($l3 === 0);
if ($t14) { break 1; }
F98::run($l9, 1094934, 4);
} while (false);
$l8 = __add64($l8, -1);
$l7 = ($l7 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t15 = __loadI64($l6 + 8);
$l8 = $t15;
$t16 = ($l8 === 0);
if ($t16) { break 1; }
do {
do {
$t17 = (($l11 & 1) === 0);
if ($t17) { break 1; }
F98::run($l9, 1094939, 14);
$t18 = __loadI32($l6);
$t19 = __loadI32($l1 + 656);
F1070::run(($l2 + 280) & 0xFFFFFFFF, $l2, $l9, $l12, $t18, $l8, 0, $l8, $l4, $l5, 1298368, 0, 1298368, 0, 1298368, 0, 1298368, 0, 1298368, 0, $l10, 0, $t19);
F1071::run(0, 0, 0);
F1072::run($l12, $l9);
F98::run($l9, 1094934, 4);
break 2;
} while (false);
$t20 = __loadI32($l6);
$t21 = __loadI32($l1 + 656);
F1070::run(($l2 + 280) & 0xFFFFFFFF, $l2, $l9, $l12, $t20, $l8, 0, $l8, $l4, $l5, 1298368, 0, 1298368, 0, 1298368, 0, 1298368, 0, 1298368, 0, $l10, 0, $t21);
F1071::run(0, 0, 0);
F1072::run($l12, $l9);
} while (false);
F455::run($l6, 0);
} while (false);
F1078::run($l2);
$t22 = __loadI32($l1 + 632);
$t23 = __loadI64($l1 + 640);
$l8 = $t23;
$l9 = (($l8 === 0)) ? 1298368 : $t22;
do {
$t24 = (($l10 & 1) === 0);
if ($t24) { break 1; }
F1535::run($l0, $l9, $l8, ($l2 + 280) & 0xFFFFFFFF);
return;
} while (false);
F1536::run($l0, $l9, $l8);
}
}
