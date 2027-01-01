<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2398 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__bloodpdfEngineG0 - 3152) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
$t0 = __loadI64($l3 + 16);
$l5 = $t0;
$t1 = __loadI64($l3 + 8);
$l6 = __add64(((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t1), -6);
$t2 = __ltu64(1, $l6);
if ($t2) { break 1; }
do {
do {
$t3 = ($l6 & 0xFFFFFFFF);
if ($t3 === 0) { break 2; } elseif ($t3 === 1) { break 1; } else { break 2; }
} while (false);
do {
$t4 = __loadI32($l3);
$l3 = (($l5 < -6917529027641081856)) ? $l3 : $t4;
$t5 = F21::run($l3, 1055786, 7);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$t7 = F21::run($l3, 1051369, 7);
$t8 = $t7;
if ($t8) { break 3; }
__copy($__bloodpdfEngineM, ($l4 + 24) & 0xFFFFFFFF, $l1, 3128);
F135::run(($l4 + 24) & 0xFFFFFFFF);
break 5;
} while (false);
F784::run(($l4 + 24) & 0xFFFFFFFF);
break 4;
} while (false);
$t9 = __loadI32($l3);
$t10 = F21::run((($l5 < -6917529027641081856)) ? $l3 : $t9, 1050758, 6);
$t11 = ($t10 === 0);
if ($t11) { break 2; }
} while (false);
F966::run(($l4 + 24) & 0xFFFFFFFF, $l1);
break 2;
} while (false);
do {
$t12 = __loadI328U($l2);
$t13 = ($t12 === 0);
if ($t13) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 24) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF, 3128);
F135::run(($l4 + 24) & 0xFFFFFFFF);
break 2;
} while (false);
F966::run(($l4 + 24) & 0xFFFFFFFF, $l1);
} while (false);
$t14 = __loadF64($l4 + 2832);
__storeF64($l0 + 2808, $t14);
$t15 = __loadI64($l4 + 1976);
__storeI64($l4, $t15);
$t16 = __loadI64($l4 + 1984);
__storeI64($l4 + 8, $t16);
$t17 = __loadI64($l4 + 1992);
__storeI64($l4 + 16, $t17);
F1790::run($l4);
$t18 = __loadI32($l0 + 1952);
$t19 = __loadI64($l0 + 1960);
$t20 = __loadI64($l0 + 1968);
F347::run($t18, $t19, $t20);
$t21 = __loadI64($l4 + 16);
__storeI64($l0 + 1968, $t21);
$t22 = __loadI64($l4 + 8);
__storeI64($l0 + 1960, $t22);
$t23 = __loadI64($l4);
__storeI64($l0 + 1952, $t23);
$t24 = __loadI32($l4 + 3052);
__storeI32($l0 + 3028, $t24);
$t25 = __loadF64($l4 + 2840);
__storeF64($l0 + 2816, $t25);
$t26 = __loadI328U($l4 + 3074);
__storeI328($l0 + 3050, $t26);
$t27 = __loadI328U($l4 + 3075);
$l3 = $t27;
F807::run(($l4 + 24) & 0xFFFFFFFF);
__storeI328($l0 + 3051, $l3);
$__bloodpdfEngineG0 = ($l4 + 3152) & 0xFFFFFFFF;
}
}
