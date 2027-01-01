<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2590 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = __add64($l1, -16);
$l8 = ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = __ltu64($l7, $l2);
if ($t0) { break 2; }
$t1 = __loadI328U($l8);
$t2 = __loadI328U($l8 + 1);
$t3 = __loadI328U($l8 + 2);
$t4 = __loadI328U($l8 + 3);
$t5 = __loadI328U($l8 + 4);
$t6 = __loadI328U($l8 + 5);
$t7 = __loadI328U($l8 + 6);
$t8 = __loadI328U($l8 + 7);
$t9 = __loadI328U($l8 + 8);
$t10 = __loadI328U($l8 + 9);
$t11 = __loadI328U($l8 + 10);
$t12 = __loadI328U($l8 + 11);
$t13 = __loadI328U($l8 + 12);
$t14 = __loadI328U($l8 + 13);
$t15 = __loadI328U($l8 + 14);
$t16 = __loadI328U($l8 + 15);
F2589::run(($l6 + 16) & 0xFFFFFFFF, $t1, $t2, $t3, $t4, $t5, $t6, $t7, $t8, $t9, $t10, $t11, $t12, $t13, $t14, $t15, $t16, $l3, $l4, $l5);
do {
$t17 = __loadI64($l6 + 16);
$l9 = $t17;
$l10 = ($l9 & 0xFFFFFFFF);
$t18 = (($l10 & 1) | (($l10 & 256) >> (7 & 31))) | ((((($l10 >> (16 & 31)) & 1) | (($l10 >> (23 & 31)) & 2)) << (2 & 31)) & 0xFFFFFFFF);
$l10 = ((__shru64($l9, 32)) & 0xFFFFFFFF);
$t19 = __loadI64($l6 + 24);
$t20 = $t18 | ((((((((__shru64($l9, 48)) & 0xFFFFFFFF)) & 1) | ((((__shru64($l9, 55)) & 0xFFFFFFFF)) & 2)) << (6 & 31)) & 0xFFFFFFFF) | (((($l10 & 1) | (($l10 & 256) >> (7 & 31))) << (4 & 31)) & 0xFFFFFFFF));
$l9 = $t19;
$l10 = ($l9 & 0xFFFFFFFF);
$t21 = (($l10 & 1) | (($l10 & 256) >> (7 & 31))) | ((((($l10 >> (16 & 31)) & 1) | (($l10 >> (23 & 31)) & 2)) << (2 & 31)) & 0xFFFFFFFF);
$l10 = ((__shru64($l9, 32)) & 0xFFFFFFFF);
$l10 = $t20 | ((($t21 | ((((((((__shru64($l9, 48)) & 0xFFFFFFFF)) & 1) | ((((__shru64($l9, 55)) & 0xFFFFFFFF)) & 510)) << (6 & 31)) & 0xFFFFFFFF) | (((($l10 & 1) | (($l10 & 256) >> (7 & 31))) << (4 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF);
$t22 = (($l10 & 65535) === 0);
if ($t22) { break 1; }
$l1 = __add64($l2, ((__ctz32($l10))));
break 4;
} while (false);
$l8 = ($l8 + 16) & 0xFFFFFFFF;
$l2 = __add64($l2, 16);
continue 1;
}
} while (false);
$t23 = !__ltu64($l2, $l1);
if ($t23) { break 1; }
$l8 = ($l0 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t24 = __loadI328U($l8);
$t25 = __loadI328U($l8 + 1);
$t26 = __loadI328U($l8 + 2);
$t27 = __loadI328U($l8 + 3);
$t28 = __loadI328U($l8 + 4);
$t29 = __loadI328U($l8 + 5);
$t30 = __loadI328U($l8 + 6);
$t31 = __loadI328U($l8 + 7);
$t32 = __loadI328U($l8 + 8);
$t33 = __loadI328U($l8 + 9);
$t34 = __loadI328U($l8 + 10);
$t35 = __loadI328U($l8 + 11);
$t36 = __loadI328U($l8 + 12);
$t37 = __loadI328U($l8 + 13);
$t38 = __loadI328U($l8 + 14);
$t39 = __loadI328U($l8 + 15);
F2589::run($l6, $t24, $t25, $t26, $t27, $t28, $t29, $t30, $t31, $t32, $t33, $t34, $t35, $t36, $t37, $t38, $t39, $l3, $l4, $l5);
$t40 = __loadI64($l6);
$l9 = $t40;
$l8 = ($l9 & 0xFFFFFFFF);
$t41 = (($l8 & 1) | (($l8 & 256) >> (7 & 31))) | ((((($l8 >> (16 & 31)) & 1) | (($l8 >> (23 & 31)) & 2)) << (2 & 31)) & 0xFFFFFFFF);
$l8 = ((__shru64($l9, 32)) & 0xFFFFFFFF);
$t42 = __loadI64($l6 + 8);
$t43 = $t41 | ((((((((__shru64($l9, 48)) & 0xFFFFFFFF)) & 1) | ((((__shru64($l9, 55)) & 0xFFFFFFFF)) & 2)) << (6 & 31)) & 0xFFFFFFFF) | (((($l8 & 1) | (($l8 & 256) >> (7 & 31))) << (4 & 31)) & 0xFFFFFFFF));
$l9 = $t42;
$l8 = ($l9 & 0xFFFFFFFF);
$t44 = (($l8 & 1) | (($l8 & 256) >> (7 & 31))) | ((((($l8 >> (16 & 31)) & 1) | (($l8 >> (23 & 31)) & 2)) << (2 & 31)) & 0xFFFFFFFF);
$l8 = ((__shru64($l9, 32)) & 0xFFFFFFFF);
$l8 = ($t43 | ((($t44 | ((((((((__shru64($l9, 48)) & 0xFFFFFFFF)) & 1) | ((((__shru64($l9, 55)) & 0xFFFFFFFF)) & 510)) << (6 & 31)) & 0xFFFFFFFF) | (((($l8 & 1) | (($l8 & 256) >> (7 & 31))) << (4 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)) & 65535;
$t45 = ($l8 === 0);
if ($t45) { break 1; }
$l8 = $l8 >> ((((__sub64($l2, $l7)) & 0xFFFFFFFF)) & 31);
$t46 = ($l8 === 0);
if ($t46) { break 1; }
$l1 = __add64($l2, ((__ctz32($l8))));
} while (false);
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
return $l1;
}
}
