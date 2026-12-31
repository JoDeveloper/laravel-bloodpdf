<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F465 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l5 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = ($l0 + 96) & 0xFFFFFFFF;
do {
do {
do {
$t0 = (($l3 & 1) === 0);
if ($t0) { break 1; }
$t1 = __loadI32($l0 + 96);
$l7 = $t1;
__storeI64($l6, 0);
$t2 = __loadI64($l0 + 104);
$l8 = $t2;
__storeI64($l6 + 8, 0);
$t3 = __loadI64($l0 + 112);
$l9 = $t3;
__storeI64($l6 + 16, 0);
$t4 = __loadI64($l4 + 16);
$l10 = $t4;
$t5 = __loadI64($l4 + 8);
$l11 = $t5;
$l12 = (($l5 + 296) & 0xFFFFFFFF);
$l13 = 0;
break 2;
} while (false);
$t6 = __loadI32($l6);
$t7 = __loadI64($l6 + 8);
$t8 = __loadI64($l6 + 16);
F741::run($t6, $t7, $t8);
__storeI64($l6 + 16, 0);
__storeI64($l6 + 8, 0);
__storeI64($l6, 0);
$t9 = __loadI64($l4 + 16);
$l10 = $t9;
$t10 = __loadI64($l4 + 8);
$l14 = $t10;
break 2;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = $l11;
$l6 = ($l7 + (((($l13 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t11 = ($l8 === $l13);
if ($t11) { break 2; }
__copy($__bloodpdfEngineM, ($l5 + 232) & 0xFFFFFFFF, $l6, 64);
do {
$t12 = ($l9 !== 0);
if ($t12) { break 1; }
F742::run(($l5 + 232) & 0xFFFFFFFF);
} while (false);
$t13 = __loadI64($l5 + 248);
$l11 = $t13;
__storeI64($l5 + 104, $l11);
$t14 = __loadI64($l5 + 240);
__storeI64($l5 + 96, $t14);
$t15 = __loadI64($l5 + 232);
__storeI64($l5 + 88, $t15);
do {
do {
$t16 = ($l11 > 0);
if ($t16) { break 1; }
$t17 = ($l11 !== -5764607523034234880);
if ($t17) { break 2; }
} while (false);
F179::run(($l5 + 88) & 0xFFFFFFFF);
} while (false);
$t18 = __loadI64($l5 + 104);
__storeI64($l5 + 224, $t18);
$t19 = __loadI64($l5 + 96);
__storeI64($l5 + 216, $t19);
$t20 = __loadI64($l5 + 88);
__storeI64($l5 + 208, $t20);
$l0 = 0;
F715::run(($l5 + 56) & 0xFFFFFFFF, $l2, ($l5 + 232) & 0xFFFFFFFF, 0);
do {
do {
$t21 = __loadI328U($l5 + 56);
$t22 = $t21;
if ($t22) { break 1; }
$l15 = 0;
$l3 = 309776;
$l11 = 0;
break 2;
} while (false);
$t23 = __loadI64($l5 + 80);
$l11 = $t23;
$t24 = __loadI64($l5 + 72);
$l15 = $t24;
$t25 = __loadI32($l5 + 68);
$l0 = $t25;
$t26 = __loadI32($l5 + 64);
$l3 = $t26;
} while (false);
__storeI32($l5 + 188, $l0);
__storeI32($l5 + 184, $l3);
__storeI64($l5 + 200, $l11);
__storeI64($l5 + 192, $l15);
do {
$t27 = (((($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $l15) === 0);
if ($t27) { break 1; }
__storeI64($l5 + 176, 0);
__storeI64($l5 + 168, 6);
__storeI32($l5 + 164, 0);
__storeI32($l5 + 160, 302744);
F300::run(($l5 + 208) & 0xFFFFFFFF, ($l5 + 160) & 0xFFFFFFFF);
do {
$t28 = __loadI64($l5 + 224);
$t29 = ($t28 < 1);
if ($t29) { break 1; }
F61::run(($l5 + 208) & 0xFFFFFFFF);
} while (false);
$t30 = __loadI64($l5 + 168);
$l11 = $t30;
do {
do {
$t31 = __loadI64($l5 + 176);
$l15 = $t31;
$t32 = ($l15 < 1);
if ($t32) { break 1; }
$l16 = __add64($l11, 3);
$t33 = __ltu64($l15, $l16);
if ($t33) { break 1; }
$t34 = __loadI32($l5 + 160);
$l6 = ($t34 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t35 = __loadI3216U(0 + 306306);
__storeI3216($l6, $t35);
$t36 = __loadI328U(0 + 306308);
__storeI328($l6 + 2, $t36);
__storeI64($l5 + 168, $l16);
break 2;
} while (false);
__storeI64($l5 + 312, $l15);
__storeI64($l5 + 304, $l11);
$t37 = __loadI64($l5 + 160);
__storeI64($l5 + 296, $t37);
F301::run(($l5 + 32) & 0xFFFFFFFF, $l12, 306306, 3, 1085635961);
$t38 = __loadI64($l5 + 48);
__storeI64($l5 + 176, $t38);
$t39 = __loadI64($l5 + 40);
__storeI64($l5 + 168, $t39);
$t40 = __loadI64($l5 + 32);
__storeI64($l5 + 160, $t40);
} while (false);
F300::run(($l5 + 184) & 0xFFFFFFFF, ($l5 + 160) & 0xFFFFFFFF);
do {
$t41 = __loadI64($l5 + 200);
$t42 = ($t41 < 1);
if ($t42) { break 1; }
F61::run(($l5 + 184) & 0xFFFFFFFF);
} while (false);
$t43 = __loadI32($l4);
$l6 = $t43;
do {
$t44 = __ltu64($l14, $l10);
if ($t44) { break 1; }
F68::run(($l5 + 16) & 0xFFFFFFFF, $l6, $l14, $l10, 24, 1085635961);
$t45 = __loadI32($l5 + 16);
$l6 = $t45;
$t46 = __loadI64($l5 + 24);
$l10 = $t46;
__storeI64($l4, 0);
__storeI64($l4 + 16, $l10);
__storeI32($l4, $l6);
} while (false);
$l13 = __add64($l13, 1);
$l11 = __add64($l14, 1);
__storeI64($l4 + 8, $l11);
$l6 = ($l6 + (__mul32((($l14 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t47 = __loadI64($l5 + 176);
__storeI64($l6 + 16, $t47);
$t48 = __loadI64($l5 + 168);
__storeI64($l6 + 8, $t48);
$t49 = __loadI64($l5 + 160);
__storeI64($l6, $t49);
continue 4;
} while (false);
do {
$t50 = ($l11 < 1);
if ($t50) { break 1; }
F61::run(($l5 + 184) & 0xFFFFFFFF);
} while (false);
do {
$t51 = __loadI64($l5 + 224);
$t52 = ($t51 < 1);
if ($t52) { break 1; }
F61::run(($l5 + 208) & 0xFFFFFFFF);
} while (false);
$l13 = __add64($l13, 1);
$l6 = ($l6 + 64) & 0xFFFFFFFF;
continue 1;
}
} while (false);
break;
}
$t53 = __loadI64(0 + 437080);
$l11 = $t53;
$l13 = $l11 & 4294967295;
__storeI64(0 + 437080, ((($l13 === 4294967295)) ? 4294967295 : (__add64($l13, 1))) | ($l11 & -4294967296));
F741::run($l7, ($l7) ? ((($l9 === 0)) ? $l8 : 0) : $l8, $l9);
__storeI6432(0 + 437080, $l11);
} while (false);
$t54 = __loadI32($l1 + 48);
$t55 = __loadI64($l1 + 56);
F576::run(($l5 + 136) & 0xFFFFFFFF, $l2, $t54, $t55);
$t56 = __loadI32($l1 + 48);
$t57 = __loadI64($l1 + 56);
$t58 = __loadI64($l1 + 64);
F743::run($t56, $t57, $t58);
__storeI64($l1 + 64, 0);
__storeI64($l1 + 56, 0);
__storeI64($l1 + 48, 0);
$l2 = __mul32((($l14 & 0xFFFFFFFF)), 24);
$l6 = 0;
$t59 = __loadI64($l5 + 152);
$l8 = $t59;
$t60 = __loadI32($l5 + 136);
$l3 = $t60;
$t61 = __loadI64($l5 + 144);
$l15 = $t61;
$l11 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t62 = ($l15 === $l11);
if ($t62) { break 2; }
$l0 = ($l3 + $l6) & 0xFFFFFFFF;
$t63 = __loadI64($l0 + 16);
__storeI64($l5 + 128, $t63);
$t64 = __loadI64($l0 + 8);
__storeI64($l5 + 120, $t64);
$t65 = __loadI64($l0);
__storeI64($l5 + 112, $t65);
do {
$t66 = ($l8 !== 0);
if ($t66) { break 1; }
do {
$t67 = __loadI64($l5 + 128);
$l13 = $t67;
$t68 = ($l13 > 0);
if ($t68) { break 1; }
$t69 = ($l13 !== -5764607523034234880);
if ($t69) { break 2; }
} while (false);
F179::run(($l5 + 112) & 0xFFFFFFFF);
} while (false);
$t70 = __loadI32($l4);
$l0 = $t70;
do {
$l13 = __add64($l14, $l11);
$t71 = __ltu64($l13, $l10);
if ($t71) { break 1; }
F68::run($l5, $l0, $l13, $l10, 24, 1085635961);
$t72 = __loadI32($l5);
$l0 = $t72;
$t73 = __loadI64($l5 + 8);
$l10 = $t73;
__storeI64($l4, 0);
__storeI64($l4 + 16, $l10);
__storeI32($l4, $l0);
} while (false);
$l0 = ((($l0 + $l2) & 0xFFFFFFFF) + $l6) & 0xFFFFFFFF;
$t74 = __loadI64($l5 + 128);
__storeI64($l0 + 16, $t74);
$t75 = __loadI64($l5 + 120);
__storeI64($l0 + 8, $t75);
$t76 = __loadI64($l5 + 112);
__storeI64($l0, $t76);
__storeI64($l4 + 8, __add64($l13, 1));
$l11 = __add64($l11, 1);
$l6 = ($l6 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t77 = __loadI64(0 + 437080);
$l11 = $t77;
$l13 = $l11 & 4294967295;
__storeI64(0 + 437080, ((($l13 === 4294967295)) ? 4294967295 : (__add64($l13, 1))) | ($l11 & -4294967296));
F69::run($l3, ($l3) ? ((($l8 === 0)) ? $l15 : 0) : $l15, $l8);
__storeI6432(0 + 437080, $l11);
$__bloodpdfEngineG0 = ($l5 + 320) & 0xFFFFFFFF;
}
}
