<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F225 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l6 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F238::run(($l6 + 136) & 0xFFFFFFFF, $l1);
do {
do {
do {
$t0 = __loadI328U($l6 + 136);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l6 + 160);
__storeI64($l6 + 184, $t2);
$t3 = __loadI64($l6 + 152);
__storeI64($l6 + 176, $t3);
$t4 = __loadI64($l6 + 144);
__storeI64($l6 + 168, $t4);
$l7 = 0;
__storeI64($l6 + 112, 0);
__storeI64($l6 + 120, 0);
__storeI64($l6 + 128, 0);
break 2;
} while (false);
$t5 = __loadI64($l4 + 16);
$l7 = $t5;
__storeI64($l6 + 80, $l7);
$t6 = __loadI64($l4 + 8);
__storeI64($l6 + 72, $t6);
$t7 = __loadI64($l4);
__storeI64($l6 + 64, $t7);
do {
do {
$t8 = ($l7 > 0);
if ($t8) { break 1; }
$t9 = ($l7 !== -5764607523034234880);
if ($t9) { break 2; }
} while (false);
F73::run(($l6 + 64) & 0xFFFFFFFF);
$t10 = __loadI64($l6 + 80);
$l7 = $t10;
} while (false);
$t11 = __loadI64($l6 + 72);
$l8 = $t11;
$t12 = __loadI32($l6 + 68);
$l1 = $t12;
$t13 = __loadI32($l6 + 64);
$l9 = $t13;
break 2;
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t14 = __loadI64($l6 + 184);
$l8 = $t14;
$t15 = __loadI64($l6 + 176);
$l1 = (int)(($l8 < -6917529027641081856));
$l10 = ($l1) ? ((__shru64($l8, 56)) & 31) : $t15;
$t16 = !__ltu64($l7, $l10);
if ($t16) { break 1; }
$t17 = __loadI32($l6 + 168);
$l9 = ($l7 & 0xFFFFFFFF);
$l11 = ((($l1) ? (($l6 + 168) & 0xFFFFFFFF) : $t17) + $l9) & 0xFFFFFFFF;
$t18 = __loadI328U($l11);
$l1 = $t18;
$t19 = ($l1 !== 123);
if ($t19) { break 3; }
$l1 = 123;
$l8 = __add64($l7, 2);
$t20 = !__ltu64($l8, $l10);
if ($t20) { break 3; }
$l12 = __add64($l7, 7);
$t21 = __ltu64($l10, $l12);
if ($t21) { break 2; }
$t22 = __loadI328U((($l11 + 6) & 0xFFFFFFFF));
$t23 = ($t22 !== 125);
if ($t23) { break 2; }
F531::run(($l6 + 8) & 0xFFFFFFFF, ($l6 + 168) & 0xFFFFFFFF, $l7, $l12, 1, 179529115);
$t24 = __loadI32($l6 + 12);
__storeI32($l6 + 92, $t24);
$t25 = __loadI32($l6 + 8);
$l1 = $t25;
__storeI32($l6 + 88, $l1);
$t26 = __loadI64($l6 + 24);
$l10 = $t26;
$t27 = __loadI64($l6 + 16);
$l11 = (int)(($l10 < -6917529027641081856));
$t28 = ((($l11) ? ((__shru64($l10, 56)) & 31) : $t27) !== 7);
if ($t28) { break 2; }
$t29 = F21::run(($l11) ? (($l6 + 88) & 0xFFFFFFFF) : $l1, 1049788, 7);
$t30 = $t29;
if ($t30) { break 2; }
F189::run(($l6 + 112) & 0xFFFFFFFF, $l4);
$l7 = $l12;
continue 5;
} while (false);
do {
$t31 = ($l8 < 1);
if ($t31) { break 1; }
F64::run(($l6 + 168) & 0xFFFFFFFF);
} while (false);
$t32 = __loadI32($l6 + 112);
$l11 = $t32;
$t33 = __loadI64($l6 + 120);
F235::run(($l6 + 32) & 0xFFFFFFFF, $l11, $t33);
$t34 = __loadI328U($l6 + 32);
$t35 = $t34;
if ($t35) { break 5; }
$t36 = __loadI64($l6 + 56);
$l7 = $t36;
$t37 = __loadI64($l6 + 48);
$l8 = $t37;
$t38 = __loadI32($l6 + 44);
$l1 = $t38;
$t39 = __loadI32($l6 + 40);
$l9 = $t39;
$t40 = __loadI64($l6 + 128);
$t41 = ($t40 === 0);
if ($t41) { break 6; }
F85::run($l11);
break 6;
} while (false);
$t42 = __loadI32($l6 + 168);
$t43 = __loadI64($l6 + 184);
$l1 = (($t43 < -6917529027641081856)) ? (($l6 + 168) & 0xFFFFFFFF) : $t42;
$t44 = __loadI328U((($l1 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t45 = ($t44 === 125);
if ($t45) { break 2; }
$t46 = __loadI328U((($l1 + $l9) & 0xFFFFFFFF));
$l1 = $t46;
} while (false);
F228::run(($l6 + 112) & 0xFFFFFFFF, $l1);
$l7 = __add64($l7, 1);
continue 2;
} while (false);
$l11 = $l2;
do {
do {
do {
do {
do {
$l8 = __add64($l7, 1);
$t47 = __loadI328U((($l1 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t48 = ($t47 + 4294967199) & 0xFFFFFFFF;
if ($t48 === 0) { break 5; } elseif ($t48 === 1) { break 4; } elseif ($t48 === 2) { break 2; } elseif ($t48 === 3) { break 3; } else { break 1; }
} while (false);
$t49 = __loadI328U((($l1 + $l9) & 0xFFFFFFFF));
F228::run(($l6 + 112) & 0xFFFFFFFF, $t49);
$l7 = $l8;
continue 5;
} while (false);
$l11 = $l4;
break 3;
} while (false);
$l11 = $l5;
break 2;
} while (false);
$l11 = $l3;
} while (false);
F189::run(($l6 + 112) & 0xFFFFFFFF, $l11);
$l7 = __add64($l7, 3);
continue 1;
}
} while (false);
$l8 = 0;
$l1 = 0;
$l9 = 1097374;
do {
$t50 = __loadI64($l6 + 128);
$t51 = ($t50 === 0);
if ($t51) { break 1; }
F85::run($l11);
} while (false);
$l7 = 0;
} while (false);
__storeI64($l0 + 16, $l7);
__storeI64($l0 + 8, $l8);
__storeI32($l0 + 4, $l1);
__storeI32($l0, $l9);
$__bloodpdfEngineG0 = ($l6 + 192) & 0xFFFFFFFF;
}
}
