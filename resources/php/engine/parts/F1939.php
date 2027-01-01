<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1939 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = __add64($l1, 1);
$l7 = ($l0 + 4294967272) & 0xFFFFFFFF;
$l8 = $l3 & 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l6 = __add64($l6, -1);
$t0 = (((int)(($l6 === 0))) === 0);
if ($t0) { break 1; }
$l8 = 2;
break 3;
} while (false);
$l7 = ($l7 + 24) & 0xFFFFFFFF;
$t1 = F302::run($l7, $l2);
$t2 = (($t1 & 1) === 0);
if ($t2) { continue 1; }
break;
}
__storeI64($l5 + 120, 0);
__storeI64($l5 + 112, 0);
__storeI64($l5 + 104, 0);
$l9 = ($l4 + 1) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l1 === 0);
if ($t3) { break 2; }
do {
do {
$t4 = F302::run($l0, $l2);
$t5 = (($t4 & 1) === 0);
if ($t5) { break 1; }
$t6 = __loadI32($l5 + 104);
$l4 = $t6;
$t7 = __loadI64($l5 + 112);
$l6 = $t7;
F642::run(($l5 + 32) & 0xFFFFFFFF, (($l6 === 0)) ? 1298624 : $l4, $l6);
$t8 = __loadI64($l5 + 48);
__storeI64($l5 + 96, $t8);
$t9 = __loadI64($l5 + 40);
__storeI64($l5 + 88, $t9);
$t10 = __loadI64($l5 + 32);
__storeI64($l5 + 80, $t10);
$t11 = F1780::run(($l5 + 80) & 0xFFFFFFFF, $l9);
$l7 = $t11;
do {
$t12 = __loadI64($l5 + 96);
$t13 = ($t12 < 1);
if ($t13) { break 1; }
F64::run(($l5 + 80) & 0xFFFFFFFF);
} while (false);
$t14 = __loadI64($l5 + 120);
$l6 = $t14;
do {
$t15 = ($l3 ^ $l7) & 1;
if ($t15) { break 1; }
$t16 = ($l6 === 0);
if ($t16) { break 6; }
F85::run($l4);
break 6;
} while (false);
do {
$t17 = ($l6 === 0);
if ($t17) { break 1; }
F85::run($l4);
} while (false);
__storeI64($l5 + 120, 0);
__storeI64($l5 + 112, 0);
__storeI64($l5 + 104, 0);
break 2;
} while (false);
do {
$t18 = __loadI64($l5 + 112);
$t19 = ($t18 === 0);
if ($t19) { break 1; }
F99::run(($l5 + 104) & 0xFFFFFFFF, 32);
} while (false);
$t20 = __loadI32($l0);
$t21 = __loadI64((($l0 + 16) & 0xFFFFFFFF));
$l6 = $t21;
$l7 = (int)(($l6 < -6917529027641081856));
$t22 = __loadI64((($l0 + 8) & 0xFFFFFFFF));
F98::run(($l5 + 104) & 0xFFFFFFFF, ($l7) ? $l0 : $t20, ($l7) ? ((__shru64($l6, 56)) & 31) : $t22);
} while (false);
$l1 = __add64($l1, -1);
$l0 = ($l0 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t23 = __loadI32($l5 + 104);
$l0 = $t23;
$t24 = __loadI64($l5 + 112);
$l6 = $t24;
F642::run(($l5 + 8) & 0xFFFFFFFF, (($l6 === 0)) ? 1298624 : $l0, $l6);
$t25 = __loadI64($l5 + 24);
$l6 = $t25;
__storeI64($l5 + 72, $l6);
$t26 = __loadI64($l5 + 16);
__storeI64($l5 + 64, $t26);
$t27 = __loadI64($l5 + 8);
__storeI64($l5 + 56, $t27);
do {
$t28 = __loadI64($l5 + 120);
$t29 = ($t28 === 0);
if ($t29) { break 1; }
F85::run($l0);
} while (false);
$t30 = F1780::run(($l5 + 56) & 0xFFFFFFFF, $l9);
$l0 = $t30;
do {
$t31 = ($l6 < 1);
if ($t31) { break 1; }
F64::run(($l5 + 56) & 0xFFFFFFFF);
} while (false);
$l8 = $l0 & 1;
} while (false);
$__bloodpdfEngineG0 = ($l5 + 128) & 0xFFFFFFFF;
return $l8;
}
}
