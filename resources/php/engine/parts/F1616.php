<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1616 {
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
$l20 = 0;
$l21 = 0.0;
$l22 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F879::run(($l3 + 32) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l3 + 48);
$l4 = $t0;
$t1 = __loadI32($l3 + 32);
$l5 = $t1;
do {
do {
$t2 = __loadI64($l3 + 40);
$l6 = $t2;
$t3 = __ltu64(2, $l6);
if ($t3) { break 1; }
F347::run($l5, $l6, $l4);
F1013::run(($l3 + 176) & 0xFFFFFFFF, $l1, $l2, 0.0);
$t4 = __loadI64($l3 + 192);
__storeI64($l0 + 16, $t4);
$t5 = __loadI64($l3 + 184);
__storeI64($l0 + 8, $t5);
$t6 = __loadI64($l3 + 176);
__storeI64($l0, $t6);
$t7 = __loadI64($l3 + 200);
__storeI64($l0 + 24, $t7);
$t8 = __loadI64($l3 + 208);
__storeI64($l0 + 32, $t8);
$t9 = __loadI64($l3 + 216);
__storeI64($l0 + 40, $t9);
break 2;
} while (false);
__storeI64($l3 + 128, 0);
__storeI328($l3 + 144, 2);
__storeI64($l3 + 136, 0);
__storeI328($l3 + 168, 2);
__storeI64($l3 + 152, 0);
__storeI64($l3 + 160, 0);
$l7 = ($l5 + 24) & 0xFFFFFFFF;
$l8 = ($l3 + 89) & 0xFFFFFFFF;
$l9 = ($l5 + 40) & 0xFFFFFFFF;
$l10 = ($l5 + 32) & 0xFFFFFFFF;
$l11 = 0;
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
do {
$t10 = !__ltu64($l11, $l6);
if ($t10) { break 1; }
$l1 = 24;
F829::run(($l3 + 8) & 0xFFFFFFFF, ($l5 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t11 = __loadI64($l3 + 24);
$l12 = $t11;
__storeI64($l3 + 120, $l12);
$t12 = __loadI64($l3 + 16);
$l13 = $t12;
__storeI64($l3 + 112, $l13);
$t13 = __loadI32($l3 + 12);
__storeI32($l3 + 108, $t13);
$t14 = __loadI32($l3 + 8);
$l14 = $t14;
__storeI32($l3 + 104, $l14);
$l15 = __add64($l11, 1);
$l16 = 0;
$l17 = (int)(($l12 < -6917529027641081856));
$l13 = ($l17) ? ((__shru64($l12, 56)) & 31) : $l13;
$l18 = __add64($l13, -4);
$t15 = __ltu64(2, $l18);
if ($t15) { break 4; }
do {
$t16 = ($l18 & 0xFFFFFFFF);
if ($t16 === 0) { break 1; } elseif ($t16 === 1) { break 3; } elseif ($t16 === 2) { break 4; } else { break 1; }
} while (false);
$t17 = __loadI32((($l17) ? (($l3 + 104) & 0xFFFFFFFF) : $l14));
$t18 = ($t17 !== 1952867692);
if ($t18) { break 4; }
$l1 = 0;
$l16 = 0;
break 4;
} while (false);
F347::run($l5, $l6, $l4);
__copy($__bloodpdfEngineM, $l0, ($l3 + 128) & 0xFFFFFFFF, 48);
break 12;
} while (false);
$t19 = F21::run(($l17) ? (($l3 + 104) & 0xFFFFFFFF) : $l14, 1051657, 5);
$t20 = $t19;
if ($t20) { break 2; }
$l16 = 1;
$l1 = 0;
break 2;
} while (false);
$l1 = 24;
$l19 = ($l17) ? (($l3 + 104) & 0xFFFFFFFF) : $l14;
$t21 = F21::run($l19, 1053570, 6);
$l20 = $t21;
do {
$t22 = ($l11 !== 0);
if ($t22) { break 1; }
$t23 = $l20;
if ($t23) { break 1; }
$t24 = __loadI64($l9);
$l18 = $t24;
$t25 = __loadI64($l10);
$l20 = (int)(($l18 < -6917529027641081856));
$l18 = __add64((($l20) ? ((__shru64($l18, 56)) & 31) : $t25), -3);
$t26 = __ltu64(3, $l18);
if ($t26) { break 1; }
do {
do {
do {
$t27 = ($l18 & 0xFFFFFFFF);
if ($t27 === 0) { break 1; } elseif ($t27 === 1) { break 4; } elseif ($t27 === 2) { break 4; } elseif ($t27 === 3) { break 2; } else { break 1; }
} while (false);
$t28 = __loadI32($l7);
$t29 = F21::run(($l20) ? $l7 : $t28, 1054172, 3);
$t30 = $t29;
if ($t30) { break 3; }
break 2;
} while (false);
$t31 = __loadI32($l7);
$t32 = F21::run(($l20) ? $l7 : $t31, 1055137, 6);
$t33 = $t32;
if ($t33) { break 2; }
} while (false);
$l1 = 0;
} while (false);
$t34 = F21::run($l19, 1055137, 6);
$l16 = (int)(($t34 === 0));
$t35 = __ltu64($l15, $l6);
if ($t35) { break 2; }
break 4;
} while (false);
$t36 = !__ltu64($l15, $l6);
if ($t36) { break 4; }
$t37 = ($l13 !== 6);
if ($t37) { break 2; }
} while (false);
$l19 = ($l17) ? (($l3 + 104) & 0xFFFFFFFF) : $l14;
$t38 = F21::run($l19, 1053570, 6);
$t39 = ($t38 === 0);
if ($t39) { break 2; }
} while (false);
F834::run(($l3 + 64) & 0xFFFFFFFF, ($l5 + (__mul32((($l15 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, $l2);
$t40 = __loadI328U($l3 + 64);
$t41 = ($t40 !== 1);
if ($t41) { break 2; }
$t42 = __loadI32($l8);
__storeI32($l3 + 96, $t42);
$t43 = __loadI32($l8 + 3);
__storeI32($l3 + 99, $t43);
$l15 = __add64($l11, 2);
$t44 = __loadI328U($l3 + 88);
$l20 = $t44;
$t45 = __loadF64($l3 + 80);
$l21 = $t45;
$t46 = __loadF64($l3 + 72);
$l22 = $t46;
break 3;
} while (false);
$l21 = 0.0;
$l20 = 1;
$l22 = 0.0;
break 3;
} while (false);
$l21 = 0.0;
$l20 = 1;
$l22 = 0.0;
} while (false);
$l19 = 0;
do {
$t47 = ($l13 === 6);
if ($t47) { break 1; }
$l11 = $l15;
break 3;
} while (false);
$l19 = ($l17) ? (($l3 + 104) & 0xFFFFFFFF) : $l14;
} while (false);
$l11 = $l15;
$t48 = F21::run($l19, 1053570, 6);
$l19 = (int)(($t48 === 0));
} while (false);
do {
$t49 = ($l12 < 1);
if ($t49) { break 1; }
F64::run(($l3 + 104) & 0xFFFFFFFF);
} while (false);
do {
do {
$t50 = ($l19 === 0);
if ($t50) { break 1; }
$l22 = 0.0;
$l21 = 50.0;
$l20 = 2;
break 2;
} while (false);
do {
$t51 = ($l16 === 0);
if ($t51) { break 1; }
$l21 = (100.0) - $l21;
$l22 = -$l22;
$l20 = 3;
break 2;
} while (false);
$t52 = __loadI32($l3 + 99);
__storeI32($l3 + 59, $t52);
$t53 = __loadI32($l3 + 96);
__storeI32($l3 + 56, $t53);
} while (false);
$l1 = ((($l3 + 128) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
__storeI328($l1 + 16, $l20);
__storeF64($l1 + 8, $l21);
__storeF64($l1, $l22);
$t54 = __loadI32($l3 + 56);
__storeI32($l1 + 17, $t54);
$t55 = __loadI32($l3 + 59);
__storeI32($l1 + 20, $t55);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l3 + 224) & 0xFFFFFFFF;
}
}
