<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2191 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l8 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
F1111::run(($l8 + 32) & 0xFFFFFFFF, $l4, $l5);
$t0 = __loadI3216U($l8 + 62);
F141::run(($l8 + 12) & 0xFFFFFFFF, $l4, $t0);
$l9 = 0;
do {
$t1 = __loadI328U($l8 + 29);
$l10 = $t1;
$t2 = ($l10 === 0);
if ($t2) { break 1; }
$t3 = ($l10 !== 255);
if ($t3) { break 1; }
$t4 = __loadI3216U($l8 + 60);
$l11 = $t4;
$t5 = (($l11 & 65535) === 0);
if ($t5) { break 1; }
$t6 = __loadI3216U($l8 + 20);
$l10 = $t6;
$t7 = ($l10 < 14);
if ($t7) { break 1; }
$t8 = ($l3 <= $l10);
if ($t8) { break 1; }
$t9 = __loadI3216U($l8 + 24);
$l3 = $t9;
$t10 = $l3 & 18;
if ($t10) { break 1; }
$t11 = (($l3 & 12) === 4);
if ($t11) { break 1; }
$t12 = __loadF32($l8 + 16);
$t13 = ($t12 != (0.0));
if ($t13) { break 1; }
$t14 = __loadI3216U($l8 + 22);
$t15 = $t14 & 65535;
if ($t15) { break 1; }
$l9 = ($l8 + 26) & 0xFFFFFFFF;
do {
$t16 = __loadI64($l1 + 8);
$t17 = ($t16 !== 0);
if ($t17) { break 1; }
F98::run($l1, 1093833, 32);
F2070::run($l1, $l6 * (4.166666667249075E-8));
F98::run($l1, 1094062, 4);
} while (false);
$l12 = $l11;
F1431::run($l2, $l1, $l9);
$t18 = __loadF32($l8 + 12);
F2192::run($l2, $l1, $l10, $t18);
do {
$t19 = __loadI328U($l0 + 272);
$t20 = ($t19 !== 1);
if ($t20) { break 1; }
$t21 = __loadI32($l8 + 56);
F1375::run($l0, $l1, $t21);
} while (false);
$l9 = $l3 & 8;
$l13 = $l12 & 65535;
$t22 = __loadF32($l8 + 40);
$l14 = $t22;
$l7 = $l6 - $l7;
F2193::run($l2, $l1, $l14, $l7);
$t23 = __loadI6432U($l8 + 48);
$l15 = $t23;
do {
do {
$t24 = __loadI32($l8 + 52);
$l10 = $t24;
$t25 = ($l10 === 4294967295);
if ($t25) { break 1; }
$l16 = __add64($l13, -1);
$l12 = $l16;
$l17 = $l10;
$l18 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t26 = ($l12 === 0);
if ($t26) { break 2; }
$l12 = __add64($l12, -1);
$t27 = F1285::run($l4, $l18);
$l19 = $t27;
$l18 = __add64($l18, 1);
$t28 = (((int)((((\abs($l19))) > (0.001)))) === 0);
if ($t28) { continue 1; }
break;
}
F98::run($l1, 1068325, 2);
$l20 = __add64($l15, 1);
$l21 = 0;
$l18 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = $l18;
$t29 = ($l16 === $l12);
if ($t29) { break 2; }
$l18 = __add64($l12, 1);
$t30 = F1285::run($l4, __add64($l17, $l12));
$l6 = $t30;
$t31 = (((int)(((\abs($l6)) > (0.001)))) === 0);
if ($t31) { continue 1; }
F2194::run($l1, $l4, __add64($l21, $l15), __add64($l20, $l12));
F98::run($l1, 1093531, 2);
F668::run($l1, -$l6);
F98::run($l1, 1068456, 2);
$l21 = $l18;
continue 1;
}
} while (false);
F2194::run($l1, $l4, __add64($l21, $l15), __add64($l15, $l13));
F98::run($l1, 1094892, 6);
break 2;
} while (false);
F99::run($l1, 60);
F2194::run($l1, $l4, $l15, __add64($l15, $l13));
F98::run($l1, 1094136, 5);
} while (false);
do {
$t32 = ($l9 === 0);
if ($t32) { break 1; }
F2195::run($l8, $l4, ($l5 & 0xFFFFFFFF));
$t33 = __loadI328U($l8);
$t34 = ($t33 !== 1);
if ($t34) { break 1; }
$t35 = __loadI6416U($l8 + 8);
$l12 = $t35;
$t36 = __loadI32($l8 + 4);
$l9 = $t36;
$t37 = __loadI64($l4 + 128);
$l18 = $t37;
$t38 = __ltu64($l18, (__add64($l12, $l9)));
if ($t38) { break 1; }
$t39 = __loadI32($l4 + 120);
F1438::run($l2, $l1, (((($l18 === 0)) ? 1298368 : $t39) + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l12, $l14, $l7);
} while (false);
$l9 = 1;
$t40 = __loadI328U($l0 + 272);
$t41 = ($t40 !== 1);
if ($t41) { break 1; }
F98::run($l1, 1094934, 4);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 64) & 0xFFFFFFFF;
return $l9;
}
}
