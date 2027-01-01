<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F364 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l3 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI64($l3 + 168, 0);
__storeI64($l3 + 160, 0);
__storeI64($l3 + 152, 0);
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l4 === $l2);
if ($t0) { break 2; }
$l5 = ($l1 + (__mul32((($l4 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
F65::run(($l3 + 32) & 0xFFFFFFFF, $l5);
$t1 = __loadI64($l3 + 48);
$l6 = $t1;
__storeI64($l3 + 120, $l6);
$t2 = __loadI64($l3 + 40);
__storeI64($l3 + 112, $t2);
$t3 = __loadI64($l3 + 32);
__storeI64($l3 + 104, $t3);
F829::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF);
$t4 = __loadI64($l3 + 24);
$l7 = $t4;
$t5 = __loadI64($l3 + 16);
$l8 = $t5;
$t6 = __loadI32($l3 + 12);
$l9 = $t6;
$t7 = __loadI32($l3 + 8);
$l10 = $t7;
do {
$t8 = ($l6 < 1);
if ($t8) { break 1; }
F64::run(($l3 + 104) & 0xFFFFFFFF);
} while (false);
$l4 = __add64($l4, 1);
__storeI32($l3 + 132, $l9);
__storeI32($l3 + 128, $l10);
__storeI64($l3 + 144, $l7);
__storeI64($l3 + 136, $l8);
$l9 = 0;
do {
do {
$l11 = (int)(($l7 < -6917529027641081856));
$l8 = __add64((($l11) ? ((__shru64($l7, 56)) & 31) : $l8), -4);
$t9 = __ltu64(1, $l8);
if ($t9) { break 1; }
do {
do {
$t10 = ($l8 & 0xFFFFFFFF);
if ($t10 === 0) { break 2; } elseif ($t10 === 1) { break 1; } else { break 2; }
} while (false);
$t11 = F21::run(($l11) ? (($l3 + 128) & 0xFFFFFFFF) : $l10, 1050886, 5);
$t12 = $t11;
if ($t12) { break 2; }
$t13 = ($l7 < 1);
if ($t13) { break 3; }
F64::run(($l3 + 128) & 0xFFFFFFFF);
break 3;
} while (false);
$t14 = __loadI32((($l11) ? (($l3 + 128) & 0xFFFFFFFF) : $l10));
$l9 = (int)(($t14 === 1819112552));
} while (false);
do {
$t15 = ($l7 < 1);
if ($t15) { break 1; }
F64::run(($l3 + 128) & 0xFFFFFFFF);
} while (false);
$t16 = ($l9 === 0);
if ($t16) { continue 2; }
} while (false);
$t17 = __loadI64($l5 + 32);
$l7 = $t17;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t18 = ($l7 === 0);
if ($t18) { continue 2; }
do {
$t19 = __loadI32($l5 + 24);
$l10 = ($t19 + $l9) & 0xFFFFFFFF;
$t20 = F66::run($l10, 1240368);
$t21 = (($t20 & 1) === 0);
if ($t21) { break 1; }
$t22 = __loadI64($l10 + 16);
$l8 = $t22;
__storeI64($l3 + 96, $l8);
$t23 = __loadI64($l10 + 8);
__storeI64($l3 + 88, $t23);
$t24 = __loadI64($l10);
__storeI64($l3 + 80, $t24);
do {
do {
$t25 = ($l8 > 0);
if ($t25) { break 1; }
$t26 = ($l8 !== -5764607523034234880);
if ($t26) { break 2; }
} while (false);
F73::run(($l3 + 80) & 0xFFFFFFFF);
} while (false);
$t27 = __loadI64((($l10 + 40) & 0xFFFFFFFF));
$l8 = $t27;
__storeI64($l3 + 72, $l8);
$t28 = __loadI64((($l10 + 32) & 0xFFFFFFFF));
__storeI64($l3 + 64, $t28);
$t29 = __loadI64((($l10 + 24) & 0xFFFFFFFF));
__storeI64($l3 + 56, $t29);
do {
do {
$t30 = ($l8 > 0);
if ($t30) { break 1; }
$t31 = ($l8 !== -5764607523034234880);
if ($t31) { break 2; }
} while (false);
F73::run(($l3 + 56) & 0xFFFFFFFF);
$t32 = __loadI64($l3 + 72);
$l8 = $t32;
} while (false);
$t33 = __loadI32($l3 + 80);
$t34 = __loadI32($l3 + 84);
$t35 = __loadI64($l3 + 88);
$t36 = __loadI64($l3 + 96);
$t37 = __loadI32($l3 + 56);
$t38 = __loadI32($l3 + 60);
$t39 = __loadI64($l3 + 64);
F1615::run(($l3 + 152) & 0xFFFFFFFF, $t33, $t34, $t35, $t36, $t37, $t38, $t39, $l8);
} while (false);
$l7 = __add64($l7, -1);
$l9 = ($l9 + 56) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
$t40 = __loadI64($l3 + 168);
__storeI64($l0 + 16, $t40);
$t41 = __loadI64($l3 + 160);
__storeI64($l0 + 8, $t41);
$t42 = __loadI64($l3 + 152);
__storeI64($l0, $t42);
$__bloodpdfEngineG0 = ($l3 + 176) & 0xFFFFFFFF;
}
}
