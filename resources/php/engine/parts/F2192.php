<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2192 {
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
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0;
$l8 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
F1087::run(($l8 + 96) & 0xFFFFFFFF, $l4, $l5);
$t0 = __loadI3216U($l8 + 126);
F141::run(($l8 + 76) & 0xFFFFFFFF, $l4, $t0);
do {
do {
$t1 = __loadI328U($l8 + 93);
$l9 = $t1;
$t2 = $l9;
if ($t2) { break 1; }
$l10 = 0;
break 2;
} while (false);
$l11 = 0;
do {
do {
$t3 = __loadI3216U($l8 + 84);
$l12 = $t3;
$t4 = __loadI3216U($l8 + 124);
$l13 = $t4;
$l14 = ((int)(($l12 < 14))) & ((int)(($l13 === 0)));
$t5 = ($l14 === 1);
if ($t5) { break 1; }
$l15 = 0;
$l10 = 1097345;
$l16 = 0;
$l17 = 0;
break 2;
} while (false);
F2193::run(($l8 + 8) & 0xFFFFFFFF, $l4, $l5);
$t6 = __loadI64($l8 + 24);
$l17 = $t6;
$t7 = __loadI64($l8 + 16);
$l15 = $t7;
$t8 = __loadI32($l8 + 12);
$l16 = $t8;
$t9 = __loadI32($l8 + 8);
$l10 = $t9;
} while (false);
__storeI64($l8 + 64, $l17);
__storeI64($l8 + 56, $l15);
__storeI32($l8 + 52, $l16);
__storeI32($l8 + 48, $l10);
do {
$t10 = ($l14 === 0);
if ($t10) { break 1; }
$l14 = (int)(($l17 < -6917529027641081856));
$l15 = ($l14) ? ((__shru64($l17, 56)) & 31) : $l15;
$t11 = ($l15 === 0);
if ($t11) { break 1; }
$l10 = ($l14) ? (($l8 + 48) & 0xFFFFFFFF) : $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t12 = (((int)(($l15 === 0))) === 0);
if ($t12) { break 1; }
$l11 = 1;
break 3;
} while (false);
$l15 = __add64($l15, -1);
$t13 = __loadI328U($l10);
$l14 = $t13;
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$t14 = (((($l14 + 4294967169) & 0xFFFFFFFF) & 255) > 160);
if ($t14) { continue 1; }
break;
}
} while (false);
do {
do {
$t15 = ($l9 !== 255);
if ($t15) { break 1; }
$t16 = __loadI3216U($l8 + 88);
$l10 = $t16;
$l14 = $l10 & 8;
do {
do {
$t17 = ($l12 < 14);
if ($t17) { break 1; }
$t18 = ($l3 <= $l12);
if ($t18) { break 3; }
$t19 = $l13 & 65535;
if ($t19) { break 2; }
break 3;
} while (false);
$t20 = ($l11 ^ 1) | ((int)(($l14 !== 0)));
if ($t20) { break 2; }
} while (false);
$t21 = $l10 & 18;
if ($t21) { break 1; }
$t22 = (($l10 & 12) === 4);
if ($t22) { break 1; }
$t23 = __loadF32($l8 + 80);
$t24 = ($t23 != (0.0));
if ($t24) { break 1; }
$t25 = __loadI3216U($l8 + 86);
$t26 = (($t25 & 65535) === 0);
if ($t26) { break 2; }
} while (false);
$l10 = 0;
$t27 = ($l17 < 1);
if ($t27) { break 2; }
F64::run(($l8 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
$l10 = ((($l8 + 76) & 0xFFFFFFFF) + 14) & 0xFFFFFFFF;
do {
$t28 = __loadI64($l1 + 8);
$t29 = ($t28 !== 0);
if ($t29) { break 1; }
F98::run($l1, 1093804, 32);
F1529::run($l1, $l6 * (4.166666667249075E-8));
F98::run($l1, 1094033, 4);
} while (false);
$l15 = $l13;
F1439::run($l2, $l1, $l10);
$t30 = __loadF32($l8 + 76);
F2194::run($l2, $l1, $l12, $t30);
do {
$t31 = __loadI328U($l0 + 272);
$t32 = __loadI328U($l0 + 273);
$l9 = $t31 & ($t32 ^ 1);
$t33 = (($l9 & 1) === 0);
if ($t33) { break 1; }
$t34 = __loadI32($l8 + 120);
F1383::run($l0, $l1, $t34);
} while (false);
$l18 = $l15 & 65535;
$t35 = __loadF32($l8 + 104);
$l19 = $t35;
$l7 = $l6 - $l7;
F2195::run($l2, $l1, $l19, $l7);
$l10 = 0;
$t36 = __loadI6432U($l8 + 112);
$l20 = $t36;
do {
do {
do {
do {
do {
$t37 = __loadI32($l8 + 116);
$l16 = $t37;
$t38 = (($l11 | ((int)(($l16 === 4294967295)))) === 0);
if ($t38) { break 1; }
$l21 = 0;
break 2;
} while (false);
$l15 = __add64($l18, -1);
$t39 = __ltu64($l18, $l15);
if ($t39) { break 2; }
$l21 = $l16;
$l22 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t40 = ($l15 === 0);
if ($t40) { break 2; }
$l15 = __add64($l15, -1);
$t41 = F1298::run($l4, $l22);
$l23 = $t41;
$l22 = __add64($l22, 1);
$t42 = (((int)((((\abs($l23))) > (0.001)))) === 0);
if ($t42) { continue 1; }
break;
}
$l10 = 1;
} while (false);
do {
$t43 = ($l11 === 0);
if ($t43) { break 1; }
F1593::run($l1, ($l8 + 48) & 0xFFFFFFFF);
do {
$t44 = ($l17 < 1);
if ($t44) { break 1; }
F64::run(($l8 + 48) & 0xFFFFFFFF);
} while (false);
F98::run($l1, 1094108, 4);
break 4;
} while (false);
do {
$t45 = ($l17 < 1);
if ($t45) { break 1; }
F64::run(($l8 + 48) & 0xFFFFFFFF);
} while (false);
$t46 = ($l10 === 0);
if ($t46) { break 2; }
F98::run($l1, 1068325, 2);
$l24 = __add64($l20, 1);
$l22 = __add64($l18, -1);
$l25 = 0;
$l17 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = $l17;
$t47 = ($l22 === $l15);
if ($t47) { break 2; }
$l17 = __add64($l15, 1);
$t48 = F1298::run($l4, __add64($l21, $l15));
$l6 = $t48;
$t49 = (((int)(((\abs($l6)) > (0.001)))) === 0);
if ($t49) { continue 1; }
F2196::run($l1, $l4, __add64($l25, $l20), __add64($l24, $l15));
F98::run($l1, 1093502, 2);
F669::run($l1, -$l6);
F98::run($l1, 1068456, 2);
$l25 = $l17;
continue 1;
}
} while (false);
F2196::run($l1, $l4, __add64($l25, $l20), __add64($l20, $l18));
F98::run($l1, 1094863, 6);
break 3;
} while (false);
F45::run(741830988, 231);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F99::run($l1, 60);
F2196::run($l1, $l4, $l20, __add64($l20, $l18));
F98::run($l1, 1094107, 5);
} while (false);
do {
$t50 = ($l14 === 0);
if ($t50) { break 1; }
F2197::run(($l8 + 36) & 0xFFFFFFFF, $l4, ($l5 & 0xFFFFFFFF));
$t51 = __loadI328U($l8 + 36);
$t52 = ($t51 !== 1);
if ($t52) { break 1; }
$t53 = __loadI6416U($l8 + 44);
$l15 = $t53;
$t54 = __loadI32($l8 + 40);
$l10 = $t54;
$t55 = __loadI64($l4 + 128);
$l17 = $t55;
$t56 = __ltu64($l17, (__add64($l15, $l10)));
if ($t56) { break 1; }
$t57 = __loadI32($l4 + 120);
F1446::run($l2, $l1, (((($l17 === 0)) ? 1298624 : $t57) + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l15, $l19, $l7);
} while (false);
$l10 = 1;
$t58 = (($l9 & 1) === 0);
if ($t58) { break 1; }
F98::run($l1, 1094905, 4);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 128) & 0xFFFFFFFF;
return $l10;
}
}
