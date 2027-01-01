<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1871 {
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
$l3 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F65::run(($l3 + 104) & 0xFFFFFFFF, $l0);
$t0 = __loadI64($l3 + 120);
$l4 = $t0;
__storeI64($l3 + 144, $l4);
$t1 = __loadI64($l3 + 112);
__storeI64($l3 + 136, $t1);
$t2 = __loadI64($l3 + 104);
__storeI64($l3 + 128, $t2);
F831::run(($l3 + 80) & 0xFFFFFFFF, ($l3 + 128) & 0xFFFFFFFF);
$t3 = __loadI64($l3 + 96);
$l5 = $t3;
__storeI64($l3 + 192, $l5);
$t4 = __loadI64($l3 + 88);
$l6 = $t4;
__storeI64($l3 + 184, $l6);
$t5 = __loadI64($l3 + 80);
__storeI64($l3 + 176, $t5);
$l7 = $l5;
do {
$t6 = ($l4 < 1);
if ($t6) { break 1; }
F64::run(($l3 + 128) & 0xFFFFFFFF);
$t7 = __loadI64($l3 + 192);
$l7 = $t7;
$t8 = __loadI64($l3 + 184);
$l6 = $t8;
} while (false);
do {
do {
$t9 = (((($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $l6) !== 0);
if ($t9) { break 1; }
$l0 = 1;
$t10 = ($l5 < 1);
if ($t10) { break 2; }
F64::run(($l3 + 176) & 0xFFFFFFFF);
break 2;
} while (false);
F944::run(($l3 + 152) & 0xFFFFFFFF, ($l3 + 176) & 0xFFFFFFFF, 44);
do {
$t11 = ($l5 < 1);
if ($t11) { break 1; }
F64::run(($l3 + 176) & 0xFFFFFFFF);
} while (false);
$t12 = __loadI64($l3 + 168);
$l8 = $t12;
$t13 = __loadI64($l3 + 160);
$l9 = $t13;
$t14 = __loadI32($l3 + 152);
$l10 = $t14;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t15 = ($l6 === $l9);
if ($t15) { break 1; }
F65::run(($l3 + 56) & 0xFFFFFFFF, ($l10 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t16 = __loadI64($l3 + 72);
$l4 = $t16;
__storeI64($l3 + 264, $l4);
$t17 = __loadI64($l3 + 64);
__storeI64($l3 + 256, $t17);
$t18 = __loadI64($l3 + 56);
__storeI64($l3 + 248, $t18);
F831::run(($l3 + 32) & 0xFFFFFFFF, ($l3 + 248) & 0xFFFFFFFF);
$t19 = __loadI64($l3 + 48);
$l7 = $t19;
__storeI64($l3 + 312, $l7);
$t20 = __loadI64($l3 + 40);
$l5 = $t20;
__storeI64($l3 + 304, $l5);
$t21 = __loadI64($l3 + 32);
__storeI64($l3 + 296, $t21);
do {
$t22 = ($l4 < 1);
if ($t22) { break 1; }
F64::run(($l3 + 248) & 0xFFFFFFFF);
$t23 = __loadI64($l3 + 312);
$l7 = $t23;
$t24 = __loadI64($l3 + 304);
$l5 = $t24;
} while (false);
do {
do {
do {
$t25 = (((($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $l5) !== 0);
if ($t25) { break 1; }
$t26 = ($l7 >= 1);
if ($t26) { break 2; }
break 8;
} while (false);
F880::run(($l3 + 200) & 0xFFFFFFFF, ($l3 + 296) & 0xFFFFFFFF);
$t27 = __loadI64($l3 + 216);
$l11 = $t27;
$t28 = __loadI32($l3 + 200);
$l0 = $t28;
$t29 = __loadI64($l3 + 208);
$l5 = $t29;
$t30 = ($l5 !== 0);
if ($t30) { break 2; }
F347::run($l0, 0, $l11);
$t31 = __loadI64($l3 + 312);
$t32 = ($t31 < 1);
if ($t32) { break 7; }
} while (false);
F64::run(($l3 + 296) & 0xFFFFFFFF);
break 6;
} while (false);
$l12 = 0;
$t33 = __loadI64($l0 + 16);
$l7 = $t33;
$t34 = __loadI64($l0 + 8);
$l13 = (int)(($l7 < -6917529027641081856));
$l7 = __add64((($l13) ? ((__shru64($l7, 56)) & 31) : $t34), -3);
$t35 = __ltu64(1, $l7);
if ($t35) { break 3; }
do {
$t36 = ($l7 & 0xFFFFFFFF);
if ($t36 === 0) { break 1; } elseif ($t36 === 1) { break 3; } else { break 1; }
} while (false);
$t37 = __loadI32($l0);
$t38 = F21::run(($l13) ? $l0 : $t37, 1050904, 3);
$l14 = $t38;
$t39 = ($l5 === 1);
if ($t39) { break 3; }
$l13 = 0;
$t40 = $l14;
if ($t40) { break 4; }
$t41 = F66::run(($l0 + 24) & 0xFFFFFFFF, 1235704);
$l13 = $t41 ^ 1;
$l12 = $l13;
break 4;
} while (false);
F347::run($l10, $l9, $l8);
$l0 = 0;
break 7;
} while (false);
$t42 = __loadI32($l0);
$t43 = __loadI32((($l13) ? $l0 : $t42));
$l13 = (int)(($t43 === 2037149295));
break 2;
} while (false);
$l13 = 0;
} while (false);
do {
do {
do {
$l7 = $l13 & 1;
$t44 = !__ltu64($l7, $l5);
if ($t44) { break 1; }
$l14 = $l13 & 1;
$l13 = ($l0 + (__mul32($l14, 24))) & 0xFFFFFFFF;
$t45 = F66::run($l13, 1235704);
$t46 = $t45 & 1;
if ($t46) { break 1; }
do {
$t47 = __loadI64($l13 + 16);
$l4 = $t47;
$l15 = (__shru64($l4, 56)) & 31;
$t48 = __loadI64($l13 + 8);
$l16 = $t48;
$l17 = (int)(($l4 < -6917529027641081856));
$t49 = ((($l17) ? $l15 : $l16) !== 3);
if ($t49) { break 1; }
$t50 = __loadI32($l13);
$t51 = F21::run(($l17) ? $l13 : $t50, 1050904, 3);
$t52 = ($t51 === 0);
if ($t52) { break 2; }
} while (false);
do {
$t53 = __loadI64($l3 + 312);
$t54 = ($t53 < 1);
if ($t54) { break 1; }
F64::run(($l3 + 296) & 0xFFFFFFFF);
$t55 = __loadI64($l13 + 16);
$l4 = $t55;
$l15 = (__shru64($l4, 56)) & 31;
$t56 = __loadI64($l13 + 8);
$l16 = $t56;
} while (false);
do {
$l17 = (int)(($l4 < -6917529027641081856));
$l4 = __add64((($l17) ? $l15 : $l16), -3);
$t57 = __ltu64(2, $l4);
if ($t57) { break 1; }
do {
do {
$t58 = ($l4 & 0xFFFFFFFF);
if ($t58 === 0) { break 2; } elseif ($t58 === 1) { break 3; } elseif ($t58 === 2) { break 1; } else { break 2; }
} while (false);
$t59 = __loadI32($l13);
$t60 = F21::run(($l17) ? $l13 : $t59, 1051139, 5);
$t61 = $t60;
if ($t61) { break 2; }
break 4;
} while (false);
$t62 = __loadI32($l13);
$t63 = F21::run(($l17) ? $l13 : $t62, 1055687, 3);
$t64 = ($t63 === 0);
if ($t64) { break 3; }
} while (false);
$l18 = 0;
break 3;
} while (false);
F347::run($l0, $l5, $l11);
$t65 = F1744::run(($l3 + 296) & 0xFFFFFFFF, $l1, $l2, 12.0, 0, 1, 0);
$l0 = $t65;
do {
$t66 = __loadI64($l3 + 312);
$t67 = ($t66 < 1);
if ($t67) { break 1; }
F64::run(($l3 + 296) & 0xFFFFFFFF);
$t68 = $l0 & 1;
if ($t68) { break 4; }
break 5;
} while (false);
$t69 = $l0 & 1;
if ($t69) { break 3; }
break 4;
} while (false);
$l18 = 1;
} while (false);
do {
do {
$l15 = ($l14) ? 2 : 1;
$t70 = !__ltu64($l15, $l5);
if ($t70) { break 1; }
do {
$l13 = ($l0 + (__mul32((($l15 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t71 = __loadI64($l13 + 16);
$l4 = $t71;
$t72 = __loadI64($l13 + 8);
$l14 = (int)(($l4 < -6917529027641081856));
$t73 = ((($l14) ? ((__shru64($l4, 56)) & 31) : $t72) !== 3);
if ($t73) { break 1; }
$t74 = __loadI32($l13);
$t75 = F21::run(($l14) ? $l13 : $t74, 1059343, 3);
$l15 = ($t75) ? $l15 : ($l7 | 2);
} while (false);
$t76 = !__ltu64($l15, $l5);
if ($t76) { break 1; }
__storeI64($l3 + 288, 0);
__storeI64($l3 + 280, 0);
__storeI64($l3 + 272, 0);
$l14 = __mul32((($l15 & 0xFFFFFFFF)), 24);
$l7 = $l15;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t77 = ($l5 === $l7);
if ($t77) { break 2; }
do {
$t78 = !__ltu64($l15, $l7);
if ($t78) { break 1; }
F99::run(($l3 + 272) & 0xFFFFFFFF, 32);
} while (false);
$l13 = ($l0 + $l14) & 0xFFFFFFFF;
$t79 = __loadI32($l13);
$t80 = __loadI64((($l13 + 16) & 0xFFFFFFFF));
$l4 = $t80;
$l17 = (int)(($l4 < -6917529027641081856));
$t81 = __loadI64((($l13 + 8) & 0xFFFFFFFF));
F98::run(($l3 + 272) & 0xFFFFFFFF, ($l17) ? $l13 : $t79, ($l17) ? ((__shru64($l4, 56)) & 31) : $t81);
$l7 = __add64($l7, 1);
$l14 = ($l14 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F347::run($l0, $l5, $l11);
$t82 = __loadI32($l3 + 272);
$l0 = $t82;
$t83 = __loadI64($l3 + 280);
$l7 = $t83;
F642::run(($l3 + 8) & 0xFFFFFFFF, (($l7 === 0)) ? 1298624 : $l0, $l7);
$t84 = __loadI64($l3 + 24);
$l7 = $t84;
__storeI64($l3 + 240, $l7);
$t85 = __loadI64($l3 + 16);
__storeI64($l3 + 232, $t85);
$t86 = __loadI64($l3 + 8);
__storeI64($l3 + 224, $t86);
do {
$t87 = __loadI64($l3 + 288);
$t88 = ($t87 === 0);
if ($t88) { break 1; }
F85::run($l0);
} while (false);
$t89 = F1744::run(($l3 + 224) & 0xFFFFFFFF, $l1, $l2, 12.0, 0, 1, 0);
$l0 = $t89;
$t90 = ($l7 < 1);
if ($t90) { break 2; }
F64::run(($l3 + 224) & 0xFFFFFFFF);
break 2;
} while (false);
F347::run($l0, $l5, $l11);
$l0 = 1;
} while (false);
$t91 = (($l12 & 1) === ($l18 & $l0));
if ($t91) { break 2; }
} while (false);
F347::run($l10, $l9, $l8);
$l0 = 1;
break 3;
} while (false);
$l6 = __add64($l6, 1);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l3 + 320) & 0xFFFFFFFF;
return $l0;
}
}
