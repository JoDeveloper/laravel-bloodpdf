<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2353 {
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
$l14 = 0.0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l6 = ($__bloodpdfEngineG0 - 1024) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
$t0 = __loadI6416U($l1 + 100);
$l7 = $t0;
$t1 = ($l7 === 0);
if ($t1) { break 1; }
$l8 = ($l0 + 3376) & 0xFFFFFFFF;
$l9 = ($l0 + 3440) & 0xFFFFFFFF;
$l10 = ($l0 + 5616) & 0xFFFFFFFF;
$l11 = ($l0 + 2808) & 0xFFFFFFFF;
$l12 = ($l0 + 4704) & 0xFFFFFFFF;
$l13 = ($l6 + 320) & 0xFFFFFFFF;
$t2 = __loadF64($l5 + 8);
$l14 = $t2;
$t3 = __loadI6432U($l1 + 96);
$l15 = $t3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l7 === 0);
if ($t4) { break 2; }
$t5 = __loadI64($l0 + 4920);
$t6 = !__ltu64($l15, $t5);
if ($t6) { break 2; }
F1087::run(($l6 + 968) & 0xFFFFFFFF, $l12, $l15);
$t7 = __loadI3216U($l6 + 998);
F141::run(($l6 + 948) & 0xFFFFFFFF, $l12, $t7);
$t8 = __loadI3216U($l6 + 956);
$l1 = $t8;
do {
do {
do {
do {
do {
$t9 = __loadI3216U($l6 + 960);
$t10 = (($t9 & 1) === 0);
if ($t10) { break 1; }
$t11 = ($l1 < 14);
if ($t11) { break 1; }
$t12 = __loadI64($l4 + 32);
$t13 = !__ltu64(((__add64($l1, 4294967282)) & 4294967295), $t12);
if ($t13) { break 1; }
$t14 = __loadF64($l6 + 968);
$t15 = F1546::run($t14);
$l16 = $t15;
$t16 = __loadF32($l6 + 976);
$l17 = $t16;
break 2;
} while (false);
$t17 = __loadF32($l6 + 976);
$l17 = $t17;
$t18 = __loadF64($l6 + 968);
$l16 = $t18;
$t19 = ($l1 > 13);
if ($t19) { break 1; }
$t20 = F1348::run($l5, $l17, $l16, $l17, $l16);
$t21 = (($t20 & 1) === 0);
if ($t21) { break 3; }
break 2;
} while (false);
$t22 = __loadF32($l6 + 948);
$l18 = $t22;
$t23 = __loadF32($l6 + 980);
$t24 = F1347::run($l5, $l17 - $l18, $l14, ($l17 + $t23) + $l18, $l14);
$t25 = (($t24 & 1) === 0);
if ($t25) { break 2; }
} while (false);
$t26 = F2039::run($l4, $l1);
$t27 = $t26 & 1;
if ($t27) { break 1; }
do {
$t28 = __loadI64($l0 + 5672);
$l19 = $t28;
$t29 = ($l19 === 0);
if ($t29) { break 1; }
$t30 = __loadI32($l0 + 5664);
$l1 = $t30;
do {
$t31 = __loadI64($l0 + 5680);
$t32 = ($t31 !== 0);
if ($t32) { break 1; }
__storeI64($l6 + 1016, 0);
__storeI64($l6 + 1008, $l19);
__storeI32($l6 + 1004, 0);
__storeI32($l6 + 1000, $l1);
F698::run(($l6 + 1000) & 0xFFFFFFFF, $l19, $l19, 2388262963);
$t33 = __loadI32($l6 + 1000);
$l1 = $t33;
$t34 = __loadI64($l6 + 1008);
$l19 = $t34;
$t35 = __loadI64($l6 + 1016);
__storeI64($l0 + 5680, $t35);
__storeI64($l0 + 5672, $l19);
__storeI32($l0 + 5668, 0);
__storeI32($l0 + 5664, $l1);
} while (false);
$t36 = __loadI32($l0 + 3464);
$t37 = F2192::run($l1, $l9, $l8, $t36, $l12, $l15, $l3, $l16);
$t38 = (($t37 & 1) === 0);
if ($t38) { break 2; }
break 3;
} while (false);
$t39 = __loadI32($l0 + 3464);
$t40 = F2192::run($l11, $l9, $l8, $t39, $l12, $l15, $l3, $l16);
$t41 = $t40 & 1;
if ($t41) { break 2; }
} while (false);
F1148::run(($l6 + 632) & 0xFFFFFFFF, $l12, $l15);
__storeF64($l6 + 856, $l16);
F1346::run(($l6 + 312) & 0xFFFFFFFF, ($l6 + 632) & 0xFFFFFFFF, $l5, $l4);
$t42 = __loadI328U($l6 + 312);
$t43 = ($t42 === 0);
if ($t43) { break 1; }
__copy($__bloodpdfEngineM, $l6, $l13, 312);
F1548::run($l4, $l6);
F1376::run($l10, $l6);
F2354::run($l0, $l2, $l3);
} while (false);
$l7 = __add64($l7, -1);
$l15 = __add64($l15, 1);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l6 + 1024) & 0xFFFFFFFF;
}
}
