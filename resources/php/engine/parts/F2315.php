<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2315 {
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
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 2752) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
$t0 = __loadI6416U($l1 + 100);
$l7 = $t0;
$t1 = ($l7 === 0);
if ($t1) { break 1; }
$l8 = ($l0 + 2816) & 0xFFFFFFFF;
$l9 = ($l0 + 4256) & 0xFFFFFFFF;
$l10 = ($l0 + 4320) & 0xFFFFFFFF;
$l11 = ($l0 + 6496) & 0xFFFFFFFF;
$l12 = ($l0 + 2809) & 0xFFFFFFFF;
$l13 = ($l0 + 3688) & 0xFFFFFFFF;
$l14 = ($l0 + 2808) & 0xFFFFFFFF;
$l15 = ($l0 + 5584) & 0xFFFFFFFF;
$l16 = ($l6 + 320) & 0xFFFFFFFF;
$l17 = ($l6 + 1008) & 0xFFFFFFFF;
$t2 = __loadF64($l5 + 8);
$l18 = $t2;
$t3 = __loadI6432U($l1 + 96);
$l19 = $t3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l7 === 0);
if ($t4) { break 2; }
$t5 = __loadI64($l0 + 5800);
$t6 = !__ltu64($l19, $t5);
if ($t6) { break 2; }
F1111::run(($l6 + 968) & 0xFFFFFFFF, $l15, $l19);
$t7 = __loadI3216U($l6 + 998);
F141::run(($l6 + 948) & 0xFFFFFFFF, $l15, $t7);
do {
do {
$t8 = __loadI328U($l6 + 960);
$t9 = (($t8 & 1) === 0);
if ($t9) { break 1; }
$t10 = __loadI6416U($l6 + 956);
$l20 = $t10;
$t11 = __ltu64($l20, 14);
if ($t11) { break 1; }
$t12 = __loadI64($l4 + 32);
$t13 = !__ltu64(((__add64($l20, 4294967282)) & 4294967295), $t12);
if ($t13) { break 1; }
$t14 = __loadF64($l6 + 968);
$t15 = F1550::run($t14);
$l21 = $t15;
break 2;
} while (false);
$t16 = __loadF64($l6 + 968);
$l21 = $t16;
} while (false);
do {
do {
$t17 = __loadF32($l6 + 976);
$l22 = $t17;
$t18 = __loadF32($l6 + 948);
$l23 = $t18;
$t19 = __loadF32($l6 + 980);
$t20 = F1337::run($l5, $l22 - $l23, $l18, ($l22 + $t19) + $l23, $l18);
$t21 = (($t20 & 1) === 0);
if ($t21) { break 1; }
$t22 = __loadI3216U($l6 + 956);
$t23 = F2037::run($l4, $t22);
$t24 = $t23 & 1;
if ($t24) { break 1; }
$t25 = __loadI328U($l14);
$l1 = $t25;
__storeI328($l14, 0);
do {
$t26 = ($l1 === 0);
if ($t26) { break 1; }
__copy($__bloodpdfEngineM, ($l6 + 1880) & 0xFFFFFFFF, $l8, 872);
$t27 = __loadI32($l0 + 4344);
$t28 = F2191::run(($l6 + 1880) & 0xFFFFFFFF, $l10, $l9, $t27, $l15, $l19, $l3, $l21);
$l1 = $t28;
__copy($__bloodpdfEngineM, $l17, ($l6 + 1880) & 0xFFFFFFFF, 872);
do {
$t29 = __loadI328U($l0 + 2808);
$t30 = ($t29 !== 1);
if ($t30) { break 1; }
F431::run($l14);
} while (false);
__storeI328($l14, 1);
__copy($__bloodpdfEngineM, $l12, ($l6 + 1001) & 0xFFFFFFFF, 879);
$t31 = (($l1 & 1) === 0);
if ($t31) { break 2; }
break 3;
} while (false);
$t32 = __loadI32($l0 + 4344);
$t33 = F2191::run($l13, $l10, $l9, $t32, $l15, $l19, $l3, $l21);
$t34 = $t33 & 1;
if ($t34) { break 2; }
} while (false);
F1172::run(($l6 + 632) & 0xFFFFFFFF, $l15, $l19);
__storeF64($l6 + 856, $l21);
F1336::run(($l6 + 312) & 0xFFFFFFFF, ($l6 + 632) & 0xFFFFFFFF, $l5, $l4);
$t35 = __loadI328U($l6 + 312);
$t36 = ($t35 === 0);
if ($t36) { break 1; }
__copy($__bloodpdfEngineM, $l6, $l16, 312);
F1552::run($l4, $l6);
F1368::run($l11, $l6);
F2316::run($l0, $l2, $l3);
} while (false);
$l7 = __add64($l7, -1);
$l19 = __add64($l19, 1);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l6 + 2752) & 0xFFFFFFFF;
}
}
