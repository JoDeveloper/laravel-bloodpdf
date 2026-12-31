<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F694 {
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
$l3 = ($__bloodpdfEngineG0 - 384) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F59::run(($l3 + 112) & 0xFFFFFFFF, $l0);
$t0 = __loadI64($l3 + 128);
$l4 = $t0;
__storeI64($l3 + 152, $l4);
$t1 = __loadI64($l3 + 120);
__storeI64($l3 + 144, $t1);
$t2 = __loadI64($l3 + 112);
__storeI64($l3 + 136, $t2);
F60::run(($l3 + 88) & 0xFFFFFFFF, ($l3 + 136) & 0xFFFFFFFF);
$t3 = __loadI64($l3 + 104);
$l5 = $t3;
__storeI64($l3 + 200, $l5);
$t4 = __loadI64($l3 + 96);
$l6 = $t4;
__storeI64($l3 + 192, $l6);
$t5 = __loadI64($l3 + 88);
__storeI64($l3 + 184, $t5);
$l7 = $l5;
do {
$t6 = ($l4 < 1);
if ($t6) { break 1; }
F61::run(($l3 + 136) & 0xFFFFFFFF);
$t7 = __loadI64($l3 + 200);
$l7 = $t7;
$t8 = __loadI64($l3 + 192);
$l6 = $t8;
} while (false);
do {
do {
$t9 = (((($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $l6) !== 0);
if ($t9) { break 1; }
$l0 = 1;
$t10 = ($l5 < 1);
if ($t10) { break 2; }
F61::run(($l3 + 184) & 0xFFFFFFFF);
break 2;
} while (false);
F687::run(($l3 + 160) & 0xFFFFFFFF, ($l3 + 184) & 0xFFFFFFFF, 44);
do {
$t11 = ($l5 < 1);
if ($t11) { break 1; }
F61::run(($l3 + 184) & 0xFFFFFFFF);
} while (false);
$t12 = __loadI32($l3 + 160);
$l8 = $t12;
$t13 = __loadI64($l3 + 168);
$l9 = $t13;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t14 = ($l6 === $l9);
if ($t14) { break 1; }
F59::run(($l3 + 64) & 0xFFFFFFFF, ($l8 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t15 = __loadI64($l3 + 80);
$l4 = $t15;
__storeI64($l3 + 296, $l4);
$t16 = __loadI64($l3 + 72);
__storeI64($l3 + 288, $t16);
$t17 = __loadI64($l3 + 64);
__storeI64($l3 + 280, $t17);
F60::run(($l3 + 40) & 0xFFFFFFFF, ($l3 + 280) & 0xFFFFFFFF);
$t18 = __loadI64($l3 + 56);
$l7 = $t18;
__storeI64($l3 + 376, $l7);
$t19 = __loadI64($l3 + 48);
$l5 = $t19;
__storeI64($l3 + 368, $l5);
$t20 = __loadI64($l3 + 40);
__storeI64($l3 + 360, $t20);
do {
$t21 = ($l4 < 1);
if ($t21) { break 1; }
F61::run(($l3 + 280) & 0xFFFFFFFF);
$t22 = __loadI64($l3 + 376);
$l7 = $t22;
$t23 = __loadI64($l3 + 368);
$l5 = $t23;
} while (false);
do {
do {
do {
$t24 = (((($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $l5) !== 0);
if ($t24) { break 1; }
$t25 = ($l7 >= 1);
if ($t25) { break 2; }
break 8;
} while (false);
F64::run(($l3 + 336) & 0xFFFFFFFF, ($l3 + 360) & 0xFFFFFFFF);
$t26 = __loadI32($l3 + 336);
$l0 = $t26;
$t27 = __loadI64($l3 + 344);
$l5 = $t27;
$t28 = ($l5 !== 0);
if ($t28) { break 2; }
$t29 = __loadI64($l3 + 352);
F69::run($l0, 0, $t29);
$t30 = __loadI64($l3 + 376);
$t31 = ($t30 < 1);
if ($t31) { break 7; }
} while (false);
F61::run(($l3 + 360) & 0xFFFFFFFF);
break 6;
} while (false);
$l10 = 0;
$t32 = __loadI64($l0 + 16);
$l7 = $t32;
$t33 = __loadI64($l0 + 8);
$l11 = (int)(($l7 < -6917529027641081856));
$l7 = __add64((($l11) ? ((__shru64($l7, 56)) & 31) : $t33), -3);
$t34 = __ltu64(1, $l7);
if ($t34) { break 3; }
do {
$t35 = ($l7 & 0xFFFFFFFF);
if ($t35 === 0) { break 1; } elseif ($t35 === 1) { break 3; } else { break 1; }
} while (false);
$t36 = __loadI32($l0);
$t37 = F20::run(($l11) ? $l0 : $t36, 263852, 3);
$l12 = $t37;
$t38 = ($l5 === 1);
if ($t38) { break 3; }
$l11 = 0;
$t39 = $l12;
if ($t39) { break 4; }
__storeI64($l3 + 272, 0);
__storeI64($l3 + 264, 1);
__storeI32($l3 + 260, 0);
__storeI32($l3 + 256, 302742);
$t40 = F165::run(($l0 + 24) & 0xFFFFFFFF, ($l3 + 256) & 0xFFFFFFFF);
$l11 = $t40 ^ 1;
$l10 = $l11;
break 4;
} while (false);
$t41 = __loadI64($l3 + 176);
F69::run($l8, $l9, $t41);
$l0 = 0;
break 7;
} while (false);
$t42 = __loadI32($l0);
$t43 = __loadI32((($l11) ? $l0 : $t42));
$l11 = (int)(($t43 === 2037149295));
break 2;
} while (false);
$l11 = 0;
} while (false);
do {
do {
do {
$t44 = !__ltu64(($l11 & 1), $l5);
if ($t44) { break 1; }
__storeI64($l3 + 248, 0);
__storeI64($l3 + 240, 1);
__storeI32($l3 + 236, 0);
__storeI32($l3 + 232, 302742);
$l12 = $l11 & 1;
$l11 = ($l0 + (__mul32($l12, 24))) & 0xFFFFFFFF;
$t45 = F165::run($l11, ($l3 + 232) & 0xFFFFFFFF);
$t46 = $t45 & 1;
if ($t46) { break 1; }
do {
$t47 = __loadI64($l11 + 16);
$l7 = $t47;
$l4 = (__shru64($l7, 56)) & 31;
$t48 = __loadI64($l11 + 8);
$l13 = $t48;
$l14 = (int)(($l7 < -6917529027641081856));
$t49 = ((($l14) ? $l4 : $l13) !== 3);
if ($t49) { break 1; }
$t50 = __loadI32($l11);
$t51 = F20::run(($l14) ? $l11 : $t50, 263852, 3);
$t52 = ($t51 === 0);
if ($t52) { break 2; }
} while (false);
do {
$t53 = __loadI64($l3 + 376);
$t54 = ($t53 < 1);
if ($t54) { break 1; }
F61::run(($l3 + 360) & 0xFFFFFFFF);
$t55 = __loadI64($l11 + 16);
$l7 = $t55;
$l4 = (__shru64($l7, 56)) & 31;
$t56 = __loadI64($l11 + 8);
$l13 = $t56;
} while (false);
do {
$l14 = (int)(($l7 < -6917529027641081856));
$l7 = __add64((($l14) ? $l4 : $l13), -3);
$t57 = __ltu64(2, $l7);
if ($t57) { break 1; }
do {
do {
$t58 = ($l7 & 0xFFFFFFFF);
if ($t58 === 0) { break 2; } elseif ($t58 === 1) { break 3; } elseif ($t58 === 2) { break 1; } else { break 2; }
} while (false);
$t59 = __loadI32($l11);
$t60 = F20::run(($l14) ? $l11 : $t59, 264078, 5);
$t61 = $t60;
if ($t61) { break 2; }
break 4;
} while (false);
$t62 = __loadI32($l11);
$t63 = F20::run(($l14) ? $l11 : $t62, 268339, 3);
$t64 = ($t63 === 0);
if ($t64) { break 3; }
} while (false);
$l14 = 0;
break 3;
} while (false);
$t65 = __loadI64($l3 + 352);
F69::run($l0, $l5, $t65);
$t66 = F1651::run(($l3 + 360) & 0xFFFFFFFF, $l1, $l2, 0, 1, 0);
$l0 = $t66;
do {
$t67 = __loadI64($l3 + 376);
$t68 = ($t67 < 1);
if ($t68) { break 1; }
F61::run(($l3 + 360) & 0xFFFFFFFF);
$t69 = $l0 & 1;
if ($t69) { break 4; }
break 5;
} while (false);
$t70 = $l0 & 1;
if ($t70) { break 3; }
break 4;
} while (false);
$l14 = 1;
} while (false);
do {
do {
do {
$l4 = ($l12) ? 2 : 1;
$t71 = !__ltu64($l4, $l5);
if ($t71) { break 1; }
do {
$l11 = ($l0 + (__mul32((($l4 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t72 = __loadI64($l11 + 16);
$l7 = $t72;
$t73 = __loadI64($l11 + 8);
$l15 = (int)(($l7 < -6917529027641081856));
$t74 = ((($l15) ? ((__shru64($l7, 56)) & 31) : $t73) !== 3);
if ($t74) { break 1; }
$t75 = __loadI32($l11);
$t76 = F20::run(($l15) ? $l11 : $t75, 271681, 3);
$l4 = ($t76) ? $l4 : (($l12) ? 3 : 2);
} while (false);
$t77 = !__ltu64($l4, $l5);
if ($t77) { break 2; }
__storeI64($l3 + 328, 0);
__storeI64($l3 + 320, 0);
__storeI64($l3 + 312, 0);
__storeI64($l3 + 304, 0);
$l11 = ($l0 + (__mul32((($l4 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l7 = $l4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t78 = ($l5 === $l7);
if ($t78) { break 2; }
do {
$t79 = !__ltu64($l4, $l7);
if ($t79) { break 1; }
F88::run(($l3 + 304) & 0xFFFFFFFF, 32);
} while (false);
$l7 = __add64($l7, 1);
F89::run(($l3 + 304) & 0xFFFFFFFF, $l11);
$l11 = ($l11 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t80 = __loadI64($l3 + 352);
F69::run($l0, $l5, $t80);
F120::run(($l3 + 24) & 0xFFFFFFFF, ($l3 + 304) & 0xFFFFFFFF);
$t81 = __loadI32($l3 + 24);
$t82 = __loadI64($l3 + 32);
F598::run($l3, $t81, $t82);
$t83 = __loadI64($l3 + 16);
$l7 = $t83;
__storeI64($l3 + 224, $l7);
$t84 = __loadI64($l3 + 8);
__storeI64($l3 + 216, $t84);
$t85 = __loadI64($l3);
__storeI64($l3 + 208, $t85);
F118::run(($l3 + 304) & 0xFFFFFFFF);
$t86 = F1651::run(($l3 + 208) & 0xFFFFFFFF, $l1, $l2, 0, 1, 0);
$l0 = $t86;
do {
$t87 = ($l7 < 1);
if ($t87) { break 1; }
F61::run(($l3 + 208) & 0xFFFFFFFF);
} while (false);
$l14 = $l14 & $l0;
break 3;
} while (false);
$t88 = __loadI64($l3 + 352);
F69::run($l0, $l5, $t88);
break 2;
} while (false);
$t89 = __loadI64($l3 + 352);
F69::run($l0, $l5, $t89);
} while (false);
$t90 = ((($l10 ^ $l14) & 1) === 0);
if ($t90) { break 2; }
} while (false);
$t91 = __loadI64($l3 + 176);
F69::run($l8, $l9, $t91);
$l0 = 1;
break 3;
} while (false);
$l6 = __add64($l6, 1);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l3 + 384) & 0xFFFFFFFF;
return $l0;
}
}
