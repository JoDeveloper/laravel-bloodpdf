<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1418 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l8 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = 0;
__storeI64($l8 + 88, 0);
__storeI64($l8 + 80, 0);
__storeI64($l8 + 72, 0);
$l10 = __sub64($l2, (((int)(($l2 !== 0)))));
$l11 = $l4 - $l6;
$l12 = $l4 + $l6;
$t0 = F2412::run($l4, $l11, $l12);
$l13 = $t0;
$l14 = $l5 - $l6;
$l15 = $l5 + $l6;
$t1 = F2412::run($l5, $l14, $l15);
$l16 = $t1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l9 === $l10);
if ($t2) { break 2; }
$l17 = __add64($l9, 1);
$l18 = ($l1 + (__mul32((($l17 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t3 = __loadI328U($l18 + 35);
$l19 = $t3;
$t4 = __loadF64($l18);
$l20 = $t4;
$l21 = ($l1 + (__mul32((($l9 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t5 = __loadF64($l21);
$l22 = $t5;
do {
do {
do {
do {
$t6 = __loadI328U($l21 + 35);
$t7 = $t6;
if ($t7) { break 1; }
do {
$t8 = $l19 & 255;
if ($t8) { break 1; }
$t9 = __loadI32($l21 + 32);
$l23 = $t9;
__storeI32($l8 + 68, $l23);
$l24 = $l23 >> (16 & 31);
$l25 = $l23 >> (8 & 31);
break 3;
} while (false);
$t10 = __loadI328U($l18 + 34);
$l24 = $t10;
$t11 = __loadI328U($l18 + 32);
$l23 = $t11;
$t12 = __loadI328U($l18 + 33);
$l25 = $t12;
__storeI32($l8 + 68, ((($l24 << (16 & 31)) & 0xFFFFFFFF) | $l23) | (($l25 << (8 & 31)) & 0xFFFFFFFF));
break 2;
} while (false);
$t13 = __loadI32($l21 + 32);
$l23 = $t13;
__storeI32($l8 + 68, $l23);
$l24 = $l23 >> (16 & 31);
$l25 = $l23 >> (8 & 31);
$t14 = (($l19 & 255) === 0);
if ($t14) { break 2; }
} while (false);
$t15 = __loadI32($l18 + 32);
$l26 = $t15;
break 2;
} while (false);
$l26 = $l23 & 16777215;
} while (false);
__storeI32($l8 + 64, $l26);
$l9 = $l17;
$l27 = $l20 - $l22;
$t16 = ($l27 <= (1.0E-6));
if ($t16) { continue 1; }
$l28 = $l26 >> (16 & 31);
$l29 = $l26 >> (8 & 31);
$l9 = __sat_u64((\ceil((($l27 * (360.0)) * (0.5)))));
$l30 = (__ltu64(1, $l9)) ? $l9 : 1;
$l31 = __u64tof($l30);
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t17 = ($l2 !== $l30);
if ($t17) { break 1; }
$l9 = $l17;
continue 3;
} while (false);
$l20 = __fdiv((__u64tof($l2)), $l31);
F826::run(($l8 + 60) & 0xFFFFFFFF, ($l8 + 68) & 0xFFFFFFFF, ($l8 + 64) & 0xFFFFFFFF, $l20);
$l20 = $l3 + (($l22 + ($l27 * $l20)) * (360.0));
$l2 = __add64($l2, 1);
$l32 = __fdiv((__u64tof($l2)), $l31);
F826::run(($l8 + 56) & 0xFFFFFFFF, ($l8 + 68) & 0xFFFFFFFF, ($l8 + 64) & 0xFFFFFFFF, $l32);
$l32 = $l3 + (($l22 + ($l27 * $l32)) * (360.0));
do {
$t18 = __loadI328U($l8 + 63);
$l18 = $t18;
$t19 = $l18;
if ($t19) { break 1; }
__storeI328($l8 + 62, $l24);
__storeI328($l8 + 61, $l25);
__storeI328($l8 + 60, $l23);
$l18 = 0;
} while (false);
$l20 = $l20 * (0.017453292519943295);
$l32 = $l32 * (0.017453292519943295);
do {
$t20 = __loadI328U($l8 + 59);
$l21 = $t20;
$t21 = $l21;
if ($t21) { break 1; }
__storeI328($l8 + 58, $l28);
__storeI328($l8 + 57, $l29);
__storeI328($l8 + 56, $l26);
$l21 = 0;
} while (false);
$t22 = F221::run($l20);
$l33 = $t22;
$t23 = F220::run($l20);
$l20 = $t23;
$t24 = F221::run($l32);
$l34 = $t24;
$t25 = F220::run($l32);
$l32 = $t25;
$t26 = F74::run(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075);
__storeI328($t26, 0);
$l9 = 4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t27 = ($l9 === 0);
if ($t27) { break 2; }
F2413::run(($l8 + 72) & 0xFFFFFFFF, $l13);
F2413::run(($l8 + 72) & 0xFFFFFFFF, $l16);
$l9 = __add64($l9, -1);
continue 1;
}
} while (false);
$l34 = $l4 + ($l6 * $l34);
$l32 = $l5 + ($l6 * $l32);
F2414::run(($l8 + 72) & 0xFFFFFFFF, $l4, $l5, $l34, $l32, $l11, $l12, $l14, $l15, 1);
$l33 = $l4 + ($l6 * $l33);
$l20 = $l5 + ($l6 * $l20);
F2414::run(($l8 + 72) & 0xFFFFFFFF, $l34, $l32, $l33, $l20, $l11, $l12, $l14, $l15, 1);
F2414::run(($l8 + 72) & 0xFFFFFFFF, $l33, $l20, $l4, $l5, $l11, $l12, $l14, $l15, 0);
$l19 = $l21;
$l35 = $l18;
do {
$t28 = $l7 & 1;
if ($t28) { break 1; }
$t29 = __loadI328U($l8 + 60);
$l21 = $t29;
$t30 = F74::run(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075);
__storeI328($t30, $l21);
$t31 = __loadI328U($l8 + 61);
$l19 = $t31;
$t32 = F74::run(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075);
__storeI328($t32, $l19);
$t33 = __loadI328U($l8 + 62);
$l35 = $t33;
$t34 = F74::run(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075);
__storeI328($t34, $l35);
$t35 = __loadI328U($l8 + 56);
$l36 = $t35;
$t36 = F74::run(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075);
__storeI328($t36, $l36);
$t37 = __loadI328U($l8 + 57);
$l37 = $t37;
$t38 = F74::run(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075);
__storeI328($t38, $l37);
$t39 = __loadI328U($l8 + 58);
$l18 = $t39;
$t40 = F74::run(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075);
__storeI328($t40, $l18);
$t41 = F74::run(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075);
__storeI328($t41, $l36);
$t42 = F74::run(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075);
__storeI328($t42, $l37);
} while (false);
$t43 = F74::run(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075);
__storeI328($t43, $l18);
$t44 = F74::run(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075);
__storeI328($t44, $l21);
$t45 = F74::run(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075);
__storeI328($t45, $l19);
$t46 = F74::run(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075);
__storeI328($t46, $l35);
continue 1;
}
break;
}
} while (false);
__storeI64($l8 + 48, 0);
__storeI64($l8 + 40, 0);
__storeI64($l8 + 32, 0);
F98::run(($l8 + 32) & 0xFFFFFFFF, 1092901, 27);
$l13 = $l7 & 1;
F98::run(($l8 + 32) & 0xFFFFFFFF, ($l13) ? 1050065 : 1067334, ($l13) ? 11 : 10);
F98::run(($l8 + 32) & 0xFFFFFFFF, 1060901, 67);
__storeI64($l8 + 24, 0);
__storeI64($l8 + 16, ($l13) ? 5 : 13);
__storeI32($l8 + 12, 0);
__storeI32($l8 + 8, ($l13) ? 1060391 : 1060383);
F1409::run(($l8 + 32) & 0xFFFFFFFF, $l11, $l12, $l14, $l15, ($l8 + 8) & 0xFFFFFFFF);
$t47 = __loadI32($l8 + 32);
$l16 = $t47;
$t48 = __loadI64($l8 + 40);
$l9 = $t48;
$t49 = __loadI32($l8 + 72);
$l18 = $t49;
$t50 = __loadI64($l8 + 80);
$l2 = $t50;
$t51 = F1077::run($l0, (($l9 === 0)) ? 1298368 : $l16, $l9, (($l2 === 0)) ? 1298368 : $l18, $l2, 1);
$l13 = $t51;
do {
$t52 = __loadI64($l8 + 48);
$t53 = ($t52 === 0);
if ($t53) { break 1; }
F85::run($l16);
} while (false);
do {
$t54 = __loadI64($l8 + 88);
$t55 = ($t54 === 0);
if ($t55) { break 1; }
F85::run($l18);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 96) & 0xFFFFFFFF;
return $l13;
}
}
