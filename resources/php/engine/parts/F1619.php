<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1619 {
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
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F64::run(($l3 + 200) & 0xFFFFFFFF, $l1);
do {
do {
$t0 = __loadI64($l3 + 208);
$l4 = $t0;
$t1 = __ltu64(2, $l4);
if ($t1) { break 1; }
$t2 = __loadI32($l3 + 200);
$t3 = __loadI64($l3 + 216);
F69::run($t2, $l4, $t3);
F1623::run(($l3 + 152) & 0xFFFFFFFF, $l1, $l2, 0.0);
$t4 = __loadI64($l3 + 168);
__storeI64($l0 + 16, $t4);
$t5 = __loadI64($l3 + 160);
__storeI64($l0 + 8, $t5);
$t6 = __loadI64($l3 + 152);
__storeI64($l0, $t6);
$t7 = __loadI64($l3 + 176);
__storeI64($l0 + 24, $t7);
$t8 = __loadI64($l3 + 184);
__storeI64($l0 + 32, $t8);
$t9 = __loadI64($l3 + 192);
__storeI64($l0 + 40, $t9);
break 2;
} while (false);
__storeI64($l3 + 104, 0);
__storeI328($l3 + 120, 2);
__storeI64($l3 + 112, 0);
__storeI328($l3 + 144, 2);
__storeI64($l3 + 128, 0);
__storeI64($l3 + 136, 0);
$t10 = __loadI32($l3 + 200);
$l5 = $t10;
$l6 = ($l5 + 24) & 0xFFFFFFFF;
$l7 = ($l3 + 65) & 0xFFFFFFFF;
$l8 = ($l5 + 40) & 0xFFFFFFFF;
$l9 = ($l5 + 32) & 0xFFFFFFFF;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t11 = !__ltu64($l10, $l4);
if ($t11) { break 1; }
$l1 = 24;
F60::run(($l3 + 8) & 0xFFFFFFFF, ($l5 + (__mul32((($l10 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t12 = __loadI64($l3 + 24);
$l11 = $t12;
__storeI64($l3 + 96, $l11);
$t13 = __loadI64($l3 + 16);
$l12 = $t13;
__storeI64($l3 + 88, $l12);
$t14 = __loadI32($l3 + 12);
__storeI32($l3 + 84, $t14);
$t15 = __loadI32($l3 + 8);
$l13 = $t15;
__storeI32($l3 + 80, $l13);
$l14 = __add64($l10, 1);
$l15 = 0;
$l16 = (int)(($l11 < -6917529027641081856));
$l12 = ($l16) ? ((__shru64($l11, 56)) & 31) : $l12;
$l17 = __add64($l12, -4);
$t16 = __ltu64(2, $l17);
if ($t16) { break 4; }
do {
$t17 = ($l17 & 0xFFFFFFFF);
if ($t17 === 0) { break 1; } elseif ($t17 === 1) { break 3; } elseif ($t17 === 2) { break 4; } else { break 1; }
} while (false);
$t18 = __loadI32((($l16) ? (($l3 + 80) & 0xFFFFFFFF) : $l13));
$t19 = ($t18 !== 1952867692);
if ($t19) { break 4; }
$l1 = 0;
$l15 = 0;
break 4;
} while (false);
$t20 = __loadI64($l3 + 216);
F69::run($l5, $l4, $t20);
__copy($__bloodpdfEngineM, $l0, ($l3 + 104) & 0xFFFFFFFF, 48);
break 11;
} while (false);
$t21 = F20::run(($l16) ? (($l3 + 80) & 0xFFFFFFFF) : $l13, 264594, 5);
$t22 = $t21;
if ($t22) { break 2; }
$l15 = 1;
$l1 = 0;
break 2;
} while (false);
$l1 = 24;
$l18 = ($l16) ? (($l3 + 80) & 0xFFFFFFFF) : $l13;
$t23 = F20::run($l18, 266334, 6);
$l19 = $t23;
do {
$t24 = ($l10 !== 0);
if ($t24) { break 1; }
$t25 = $l19;
if ($t25) { break 1; }
$t26 = __loadI64($l8);
$l17 = $t26;
$t27 = __loadI64($l9);
$l19 = (int)(($l17 < -6917529027641081856));
$l17 = __add64((($l19) ? ((__shru64($l17, 56)) & 31) : $t27), -3);
$t28 = __ltu64(3, $l17);
if ($t28) { break 1; }
do {
do {
do {
$t29 = ($l17 & 0xFFFFFFFF);
if ($t29 === 0) { break 1; } elseif ($t29 === 1) { break 4; } elseif ($t29 === 2) { break 4; } elseif ($t29 === 3) { break 2; } else { break 1; }
} while (false);
$t30 = __loadI32($l6);
$t31 = F20::run(($l19) ? $l6 : $t30, 266919, 3);
$t32 = $t31;
if ($t32) { break 3; }
break 2;
} while (false);
$t33 = __loadI32($l6);
$t34 = F20::run(($l19) ? $l6 : $t33, 267791, 6);
$t35 = $t34;
if ($t35) { break 2; }
} while (false);
$l1 = 0;
} while (false);
$t36 = F20::run($l18, 267791, 6);
$l15 = (int)(($t36 === 0));
$t37 = __ltu64($l14, $l4);
if ($t37) { break 2; }
break 5;
} while (false);
do {
$t38 = __ltu64($l14, $l4);
if ($t38) { break 1; }
$l20 = 0.0;
$l19 = 1;
$l21 = 0.0;
break 4;
} while (false);
$t39 = ($l12 !== 6);
if ($t39) { break 2; }
} while (false);
$l18 = ($l16) ? (($l3 + 80) & 0xFFFFFFFF) : $l13;
$t40 = F20::run($l18, 266334, 6);
$t41 = ($t40 === 0);
if ($t41) { break 3; }
} while (false);
F82::run(($l3 + 40) & 0xFFFFFFFF, ($l5 + (__mul32((($l14 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, $l2);
$l19 = 1;
do {
$t42 = __loadI328U($l3 + 40);
$t43 = ($t42 === 1);
if ($t43) { break 1; }
$l20 = 0.0;
$l21 = 0.0;
break 2;
} while (false);
$t44 = __loadI32($l7);
__storeI32($l3 + 72, $t44);
$t45 = __loadI32($l7 + 3);
__storeI32($l3 + 75, $t45);
$l14 = __add64($l10, 2);
$t46 = __loadF64($l3 + 48);
$l21 = $t46;
$t47 = __loadF64($l3 + 56);
$l20 = $t47;
$t48 = __loadI328U($l3 + 64);
$l19 = $t48;
} while (false);
$l18 = 0;
do {
$t49 = ($l12 === 6);
if ($t49) { break 1; }
$l10 = $l14;
break 4;
} while (false);
$l18 = ($l16) ? (($l3 + 80) & 0xFFFFFFFF) : $l13;
break 2;
} while (false);
$l20 = 0.0;
$l19 = 1;
$l21 = 0.0;
} while (false);
$l10 = $l14;
$t50 = F20::run($l18, 266334, 6);
$l18 = (int)(($t50 === 0));
} while (false);
do {
$t51 = ($l11 < 1);
if ($t51) { break 1; }
F61::run(($l3 + 80) & 0xFFFFFFFF);
} while (false);
do {
do {
$t52 = ($l18 === 0);
if ($t52) { break 1; }
$l21 = 0.0;
$l20 = 50.0;
$l19 = 2;
break 2;
} while (false);
do {
$t53 = ($l15 === 0);
if ($t53) { break 1; }
$l20 = (100.0) - $l20;
$l21 = -$l21;
$l19 = 3;
break 2;
} while (false);
$t54 = __loadI32($l3 + 75);
__storeI32($l3 + 35, $t54);
$t55 = __loadI32($l3 + 72);
__storeI32($l3 + 32, $t55);
} while (false);
$l1 = ((($l3 + 104) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
__storeI328($l1 + 16, $l19);
__storeF64($l1 + 8, $l20);
__storeF64($l1, $l21);
$t56 = __loadI32($l3 + 32);
__storeI32($l1 + 17, $t56);
$t57 = __loadI32($l3 + 35);
__storeI32($l1 + 20, $t57);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l3 + 224) & 0xFFFFFFFF;
}
}
