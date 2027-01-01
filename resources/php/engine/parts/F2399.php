<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2399 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 3440) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
F966::run(($l11 + 312) & 0xFFFFFFFF, $l1);
__storeI64($l11 + 256, 0);
__storeF64($l11 + 232, $l7);
__storeF64($l11 + 224, $l6);
__storeF64($l11 + 216, $l4);
__storeI64($l11 + 264, 0);
__storeI64($l11 + 288, 0);
__storeF64($l11 + 280, $l5);
__storeI64($l11 + 296, 0);
__storeI328($l11 + 304, 0);
$t0 = __loadF64($l1 + 2808);
$l12 = $t0;
__storeF64($l11 + 240, $l12);
__storeF64($l11 + 208, $l12);
__storeF64($l11 + 248, $l12 * (0.5));
$t1 = __loadF64($l1 + 2816);
$l13 = $t1;
$t2 = __loadI328U($l1 + 3050);
$l13 = ($t2) ? ($l12 * $l13) : $l13;
__storeF64($l11 + 272, $l13);
$l14 = $l8 & 1;
$l15 = $l9 & 255;
$l16 = $l3;
$l17 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t3 = ($l16 !== 0);
if ($t3) { break 1; }
$l14 = $l8 & 1;
$l15 = $l9 & 255;
$l16 = $l3;
$l17 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l16 === 0);
if ($t4) { break 2; }
$t5 = __loadI328U((($l17 + 72) & 0xFFFFFFFF));
$l18 = $t5;
do {
do {
do {
$t6 = ($l14 === 0);
if ($t6) { break 1; }
$t7 = ($l18 === 0);
if ($t7) { break 2; }
$t8 = ($l18 === 6);
if ($t8) { break 2; }
break 3;
} while (false);
$t9 = ($l18 < $l15);
if ($t9) { break 1; }
$t10 = ($l18 !== $l15);
if ($t10) { break 2; }
$t11 = __loadI32((($l17 + 48) & 0xFFFFFFFF));
$t12 = ($t11 >= $l10);
if ($t12) { break 2; }
} while (false);
do {
do {
$t13 = __loadI64((($l17 + 16) & 0xFFFFFFFF));
$l19 = $t13;
$t14 = __loadI64((($l17 + 8) & 0xFFFFFFFF));
$l18 = (int)(($l19 < -6917529027641081856));
$l19 = ($l18) ? ((__shru64($l19, 56)) & 31) : $t14;
$t15 = ($l19 !== 4);
if ($t15) { break 1; }
$t16 = __loadI32($l17);
$t17 = __loadI32((($l18) ? $l17 : $t16));
$t18 = ($t17 === 1953394534);
if ($t18) { break 2; }
} while (false);
$t19 = F2393::run($l17);
$t20 = (($t19 & 1) === 0);
if ($t20) { break 2; }
$t21 = ($l19 !== 12);
if ($t21) { break 1; }
$t22 = __loadI32($l17);
$t23 = F21::run(($l18) ? $l17 : $t22, 1058182, 12);
$t24 = ($t23 === 0);
if ($t24) { break 2; }
} while (false);
$t25 = F1614::run(($l11 + 312) & 0xFFFFFFFF, $l1, $l17, ($l17 + 24) & 0xFFFFFFFF, ($l11 + 208) & 0xFFFFFFFF);
} while (false);
$l16 = __add64($l16, -1);
$l17 = ($l17 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t26 = __loadI32($l11 + 2264);
$t27 = __loadI64($l11 + 2272);
$l16 = $t27;
$t28 = F2395::run((($l16 === 0)) ? 1298624 : $t26, $l16);
$l17 = $t28;
__storeI64($l11 + 152, 0);
__storeF64($l11 + 136, $l12);
__storeF64($l11 + 128, $l7);
__storeF64($l11 + 120, $l6);
__storeF64($l11 + 112, $l4);
__storeI64($l11 + 160, 0);
__storeI64($l11 + 184, 0);
__storeF64($l11 + 176, $l5);
__storeF64($l11 + 168, $l13);
__storeI64($l11 + 192, 0);
__storeI328($l11 + 200, 0);
$t29 = __loadF64($l11 + 3120);
$l13 = $t29;
__storeF64($l11 + 104, $l13);
$l20 = ($l17 & 1) ? (0.6) : (0.5);
__storeF64($l11 + 144, $l13 * $l20);
$l14 = $l9 & 255;
$l16 = $l3;
$l17 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t30 = ($l16 === 0);
if ($t30) { break 2; }
$t31 = __loadI328U((($l17 + 72) & 0xFFFFFFFF));
$l18 = $t31;
do {
do {
do {
$t32 = (($l8 & 1) === 0);
if ($t32) { break 1; }
$t33 = ($l18 === 0);
if ($t33) { break 2; }
$t34 = ($l18 === 6);
if ($t34) { break 2; }
break 3;
} while (false);
$t35 = ($l18 < $l14);
if ($t35) { break 1; }
$t36 = ($l18 !== $l14);
if ($t36) { break 2; }
$t37 = __loadI32((($l17 + 48) & 0xFFFFFFFF));
$t38 = ($t37 >= $l10);
if ($t38) { break 2; }
} while (false);
$t39 = __loadI64((($l17 + 16) & 0xFFFFFFFF));
$l19 = $t39;
$t40 = __loadI64((($l17 + 8) & 0xFFFFFFFF));
$l18 = (int)(($l19 < -6917529027641081856));
$t41 = ((($l18) ? ((__shru64($l19, 56)) & 31) : $t40) !== 11);
if ($t41) { break 1; }
$t42 = __loadI32($l17);
$t43 = F21::run(($l18) ? $l17 : $t42, 1051716, 11);
$t44 = $t43;
if ($t44) { break 1; }
$t45 = F1614::run(($l11 + 312) & 0xFFFFFFFF, $l1, 1235368, ($l17 + 24) & 0xFFFFFFFF, ($l11 + 104) & 0xFFFFFFFF);
} while (false);
$l16 = __add64($l16, -1);
$l17 = ($l17 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l11 + 48, 0);
__storeF64($l11 + 32, $l12);
__storeF64($l11 + 24, $l7);
__storeF64($l11 + 16, $l6);
__storeF64($l11 + 8, $l4);
$t46 = __loadF64($l11 + 3120);
$l12 = $t46;
__storeF64($l11, $l12);
__storeI64($l11 + 56, 0);
__storeI64($l11 + 80, 0);
__storeF64($l11 + 72, $l5);
__storeI64($l11 + 88, 0);
__storeI328($l11 + 96, 0);
__storeF64($l11 + 40, $l20 * $l12);
$t47 = __loadF64($l11 + 3128);
$l7 = $t47;
$t48 = __loadI328U($l11 + 3362);
__storeF64($l11 + 64, ($t48) ? ($l12 * $l7) : $l7);
$l18 = $l8 & 1;
$l8 = $l9 & 255;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t49 = ($l3 === 0);
if ($t49) { break 2; }
$t50 = __loadI328U((($l2 + 72) & 0xFFFFFFFF));
$l17 = $t50;
do {
do {
do {
$t51 = ($l18 === 0);
if ($t51) { break 1; }
$t52 = ($l17 === 0);
if ($t52) { break 2; }
$t53 = ($l17 === 6);
if ($t53) { break 2; }
break 3;
} while (false);
$t54 = ($l17 < $l8);
if ($t54) { break 1; }
$t55 = ($l17 !== $l8);
if ($t55) { break 2; }
$t56 = __loadI32((($l2 + 48) & 0xFFFFFFFF));
$t57 = ($t56 >= $l10);
if ($t57) { break 2; }
} while (false);
$t58 = F66::run($l2, 1240624);
$t59 = $t58 & 1;
if ($t59) { break 1; }
$t60 = F2393::run($l2);
$t61 = $t60 & 1;
if ($t61) { break 1; }
do {
$t62 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l16 = $t62;
$t63 = __loadI64((($l2 + 8) & 0xFFFFFFFF));
$l17 = (int)(($l16 < -6917529027641081856));
$t64 = ((($l17) ? ((__shru64($l16, 56)) & 31) : $t63) !== 11);
if ($t64) { break 1; }
$t65 = __loadI32($l2);
$t66 = F21::run(($l17) ? $l2 : $t65, 1051716, 11);
$t67 = ($t66 === 0);
if ($t67) { break 2; }
} while (false);
$t68 = F1614::run(($l11 + 312) & 0xFFFFFFFF, $l1, $l2, ($l2 + 24) & 0xFFFFFFFF, $l11);
} while (false);
$l3 = __add64($l3, -1);
$l2 = ($l2 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1616::run(($l11 + 312) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, $l0, ($l11 + 312) & 0xFFFFFFFF, 3128);
$__bloodpdfEngineG0 = ($l11 + 3440) & 0xFFFFFFFF;
return;
} while (false);
$t69 = __loadI328U((($l17 + 72) & 0xFFFFFFFF));
$l18 = $t69;
do {
do {
do {
$t70 = ($l14 === 0);
if ($t70) { break 1; }
$t71 = ($l18 === 0);
if ($t71) { break 2; }
$t72 = ($l18 === 6);
if ($t72) { break 2; }
break 3;
} while (false);
$t73 = ($l18 < $l15);
if ($t73) { break 1; }
$t74 = ($l18 !== $l15);
if ($t74) { break 2; }
$t75 = __loadI32((($l17 + 48) & 0xFFFFFFFF));
$t76 = ($t75 >= $l10);
if ($t76) { break 2; }
} while (false);
$t77 = __loadI64((($l17 + 16) & 0xFFFFFFFF));
$l19 = $t77;
$t78 = __loadI64((($l17 + 8) & 0xFFFFFFFF));
$l18 = (int)(($l19 < -6917529027641081856));
$t79 = ((($l18) ? ((__shru64($l19, 56)) & 31) : $t78) !== 12);
if ($t79) { break 1; }
$t80 = __loadI32($l17);
$t81 = F21::run(($l18) ? $l17 : $t80, 1058182, 12);
$t82 = $t81;
if ($t82) { break 1; }
$t83 = F1614::run(($l11 + 312) & 0xFFFFFFFF, $l1, $l17, ($l17 + 24) & 0xFFFFFFFF, ($l11 + 208) & 0xFFFFFFFF);
} while (false);
$l16 = __add64($l16, -1);
$l17 = ($l17 + 80) & 0xFFFFFFFF;
continue 1;
}
}
}
