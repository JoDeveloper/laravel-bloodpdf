<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F456 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F465::run($l0, $l3);
$l5 = ($l0 + 72) & 0xFFFFFFFF;
$l6 = ($l1 + 48) & 0xFFFFFFFF;
$t0 = __loadI32($l1 + 48);
$l3 = $t0;
$t1 = __loadI64($l1 + 56);
$l7 = $t1;
$l8 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l8 === 0);
if ($t2) { break 2; }
$t3 = __loadI32($l3);
$l9 = $t3;
$t4 = F74::run($l5, 6, 2153415755);
$l10 = $t4;
__storeI328($l10 + 4, 0);
__storeI32($l10, $l9);
$l8 = __add64($l8, -1);
$l3 = ($l3 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t5 = __loadI64($l2 + 8);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$t7 = __loadF64($l1 + 120);
$t8 = __loadF64($l1 + 128);
$t9 = __loadI328U($l1 + 157);
F466::run($l0, $t7, $t8, $l2, $t9, 1);
$t10 = __loadI64($l0 + 80);
$l8 = $t10;
$l11 = __sub64($l8, $l7);
$l8 = (__ltu64($l8, $l11)) ? 0 : $l11;
$l3 = __mul32((($l7 & 0xFFFFFFFF)), 6);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t11 = ($l8 === 0);
if ($t11) { break 2; }
$t12 = __loadI32($l5);
$t13 = __loadI32((($t12 + $l3) & 0xFFFFFFFF));
$l9 = $t13;
$t14 = F74::run($l6, 4, 2153415755);
__storeI32($t14, $l9);
$l8 = __add64($l8, -1);
$l3 = ($l3 + 6) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
do {
$t15 = __loadI328U($l1 + 157);
$t16 = ($t15 !== 1);
if ($t16) { break 1; }
$t17 = __loadI328U($l1 + 152);
$t18 = $t17 & 1;
if ($t18) { break 2; }
} while (false);
$t19 = __loadI64($l0 + 640);
$l8 = $t19;
$t20 = ($l8 === 0);
if ($t20) { break 2; }
$t21 = __loadI32($l0 + 632);
$l3 = $t21;
$l10 = ($l1 + 24) & 0xFFFFFFFF;
F467::run($l10, $l8);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t22 = ($l8 === 0);
if ($t22) { break 3; }
$t23 = __loadI328U($l3);
$l9 = $t23;
$t24 = F74::run($l10, 1, 2153415755);
__storeI328($t24, $l9);
$l8 = __add64($l8, -1);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t25 = __loadI32($l0 + 632);
$l3 = $t25;
$t26 = __loadI64($l0 + 640);
$l11 = $t26;
$t27 = __loadI32($l1 + 140);
__storeI32($l4 + 8, $t27);
$t28 = __loadI6432U($l1 + 136);
__storeI64($l4, $t28);
$l9 = (int)(($l11 === 0));
$l5 = ($l9) ? 1298624 : $l3;
$l10 = ($l1 + 24) & 0xFFFFFFFF;
do {
do {
$t29 = $l9;
if ($t29) { break 1; }
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t30 = !__ltu64($l7, $l11);
if ($t30) { break 3; }
$l8 = __sub64($l11, $l7);
$l8 = (__ltu64($l8, 65535)) ? $l8 : 65535;
$l12 = __add64($l8, $l7);
F468::run($l4, $l10, (int)(!__ltu64($l12, $l11)), 3);
F372::run($l4, $l10);
$t31 = F74::run($l10, 1, 1437812315);
__storeI648($t31, $l8);
$t32 = F74::run($l10, 1, 1437812315);
__storeI648($t32, __shru64($l8, 8));
$t33 = F74::run($l10, 1, 1437812315);
$l3 = (($l8 & 0xFFFFFFFF)) ^ 65535;
__storeI328($t33, $l3);
$l9 = $l3 >> (8 & 31);
$l3 = ($l5 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t34 = F74::run($l10, 1, 1437812315);
__storeI328($t34, $l9);
do {
$t35 = (((int)(($l8 === 0))) === 0);
if ($t35) { break 1; }
$l7 = $l12;
continue 3;
} while (false);
$l8 = __add64($l8, -1);
$t36 = __loadI328U($l3);
$l9 = $t36;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
F468::run($l4, $l10, 3, 10);
F372::run($l4, $l10);
$l11 = 0;
} while (false);
$t37 = __loadI32($l1 + 144);
$t38 = __loadI32($l1 + 148);
$t39 = F469::run($t37, $t38, $l5, $l11);
$l8 = $t39;
$t40 = F74::run($l10, 1, 1437812315);
$l7 = $l8 | (__shru64($l8, 16));
__storeI648($t40, __shru64($l7, 24));
$t41 = F74::run($l10, 1, 1437812315);
__storeI648($t41, __shru64($l7, 16));
$t42 = F74::run($l10, 1, 1437812315);
__storeI648($t42, __shru64($l8, 8));
$t43 = F74::run($l10, 1, 1437812315);
__storeI648($t43, $l8);
__storeI328($l1 + 152, 0);
__storeI64($l1 + 144, 1);
__storeI64($l1 + 136, 0);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
}
}
