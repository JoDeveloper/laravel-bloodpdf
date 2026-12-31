<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1130 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 1072) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = 0;
do {
$t0 = F248::run($l3, $l7);
$t1 = (($t0 & 1) === 0);
if ($t1) { break 1; }
F1131::run(($l10 + 832) & 0xFFFFFFFF, $l0, $l1, $l2, $l4, $l5, $l7, $l8);
$l11 = 1;
} while (false);
$l12 = ($l10 + 328) & 0xFFFFFFFF;
$l13 = ($l10 + 280) & 0xFFFFFFFF;
__storeI328($l10 + 824, $l11);
F1132::run(($l10 + 792) & 0xFFFFFFFF, $l0, $l1, $l5);
$t2 = __loadI32($l3 + 1848);
$t3 = __loadI64((($l3 + 1856) & 0xFFFFFFFF));
$t4 = __loadI3216U($l3 + 2828);
$t5 = __loadI328U($l3 + 2865);
$t6 = F158::run($l1, $t2, $t3, $t4, $t5, 100.0);
$l11 = $t6;
$t7 = __loadF64($l3 + 2632);
$l14 = $t7;
$t8 = F235::run($l1, $l11, $l14);
$l15 = $t8;
$t9 = F236::run($l1, $l11, $l14);
$l16 = -$t9;
$l17 = ($l10 + 424) & 0xFFFFFFFF;
$l18 = $l6;
$l19 = $l4;
$t10 = F159::run($l1, $l11, $l3);
$l7 = $t10;
$t11 = __loadI64($l3 + 2048);
$l20 = $t11;
$t12 = __loadF64($l10 + 816);
$l21 = $t12;
$t13 = __loadF64($l10 + 808);
$l22 = $t13;
$t14 = __loadF64($l10 + 800);
$l23 = $t14;
$t15 = __loadF64($l10 + 792);
$l24 = $t15;
$l25 = __mul32($l6, 28);
$l26 = __mul32($l4, 2936);
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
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
$t16 = ($l30 === $l20);
if ($t16) { break 1; }
$l31 = __add64($l30, 1);
do {
do {
$t17 = __loadI32($l3 + 2040);
$l32 = ($t17 + (__mul32((($l30 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$t18 = __loadI328U($l32);
$t19 = ($t18 !== 15);
if ($t19) { break 1; }
$t20 = (((int)(($l28 === 0))) === 0);
if ($t20) { break 2; }
break 10;
} while (false);
__copy($__bloodpdfEngineM, ($l10 + 88) & 0xFFFFFFFF, $l32, 112);
F1115::run(($l10 + 88) & 0xFFFFFFFF);
do {
$t21 = __ltu64($l28, $l29);
if ($t21) { break 1; }
F68::run(($l10 + 72) & 0xFFFFFFFF, $l27, $l28, $l29, 112, 2208199793);
$t22 = __loadI32($l10 + 72);
$l27 = $t22;
$t23 = __loadI64($l10 + 80);
$l29 = $t23;
} while (false);
__copy($__bloodpdfEngineM, ($l27 + (__mul32((($l28 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF, ($l10 + 88) & 0xFFFFFFFF, 112);
$l28 = __add64($l28, 1);
$l30 = $l31;
continue 10;
} while (false);
F1113::run(($l10 + 48) & 0xFFFFFFFF, $l0, $l3, $l27, $l28, $l6);
$t24 = __loadI64($l10 + 64);
$l30 = $t24;
__storeI64($l10 + 784, $l30);
$t25 = __loadI64($l10 + 56);
$l33 = $t25;
__storeI64($l10 + 776, $l33);
$t26 = __loadI64($l10 + 48);
__storeI64($l10 + 768, $t26);
do {
do {
do {
$t27 = (((($l30 < -6917529027641081856)) ? ((__shru64($l30, 56)) & 31) : $l33) === 0);
if ($t27) { break 1; }
$t28 = __loadI64($l0 + 264);
$t29 = !__ltu64($l19, $t28);
if ($t29) { break 5; }
$t30 = __loadI64($l0 + 1512);
$t31 = !__ltu64($l18, $t30);
if ($t31) { break 6; }
$t32 = __loadI32($l0 + 256);
$t33 = __loadI32($l0 + 1504);
$t34 = __loadI32((($t33 + $l25) & 0xFFFFFFFF) + 20);
F1133::run($l2, $l1, ($l10 + 768) & 0xFFFFFFFF, ($t32 + $l26) & 0xFFFFFFFF, $l4, $t34, $l8, 0, 0, $l24, $l23, $l22, $l21, $l9);
$t35 = __loadI64($l10 + 784);
$t36 = ($t35 >= 1);
if ($t36) { break 2; }
break 3;
} while (false);
$t37 = ($l30 < 1);
if ($t37) { break 2; }
} while (false);
F61::run(($l10 + 768) & 0xFFFFFFFF);
} while (false);
$l5 = $l27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t38 = ($l28 === 0);
if ($t38) { break 9; }
$l28 = __add64($l28, -1);
F1123::run($l5);
$l5 = ($l5 + 112) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t39 = ($l28 === 0);
if ($t39) { break 3; }
F1113::run(($l10 + 8) & 0xFFFFFFFF, $l0, $l3, $l27, $l28, $l6);
$t40 = __loadI64($l10 + 24);
$l30 = $t40;
__storeI64($l10 + 760, $l30);
$t41 = __loadI64($l10 + 16);
$l31 = $t41;
__storeI64($l10 + 752, $l31);
$t42 = __loadI64($l10 + 8);
__storeI64($l10 + 744, $t42);
F1134::run($l27, $l28, $l29);
do {
$t43 = (((($l30 < -6917529027641081856)) ? ((__shru64($l30, 56)) & 31) : $l31) === 0);
if ($t43) { break 1; }
$t44 = __loadI64($l0 + 264);
$t45 = !__ltu64($l19, $t44);
if ($t45) { break 5; }
$t46 = __loadI64($l0 + 1512);
$t47 = !__ltu64($l18, $t46);
if ($t47) { break 6; }
$t48 = __loadI32($l0 + 256);
$t49 = __loadI32($l0 + 1504);
$t50 = __loadI32((($t49 + (__mul32($l6, 28))) & 0xFFFFFFFF) + 20);
F1133::run($l2, $l1, ($l10 + 744) & 0xFFFFFFFF, ($t48 + (__mul32($l4, 2936))) & 0xFFFFFFFF, $l4, $t50, $l8, 0, 0, $l24, $l23, $l22, $l21, $l9);
$t51 = ($l30 < 1);
if ($t51) { break 7; }
F61::run(($l10 + 744) & 0xFFFFFFFF);
break 7;
} while (false);
$t52 = ($l30 < 1);
if ($t52) { break 6; }
F61::run(($l10 + 744) & 0xFFFFFFFF);
break 6;
} while (false);
F41::run(1104099896, 84);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1104099896, 92);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1134::run($l27, 0, $l29);
break 3;
} while (false);
F41::run(1104099896, 186);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1104099896, 194);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t53 = __loadI328U($l10 + 824);
$t54 = ($t53 === 0);
if ($t54) { break 1; }
$l5 = ($l10 + 832) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l10 + 504) & 0xFFFFFFFF, $l5, 240);
F1135::run($l2, $l5);
F61::run(($l10 + 576) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l10 + 1072) & 0xFFFFFFFF;
return;
} while (false);
$l5 = ($l32 + 8) & 0xFFFFFFFF;
$t55 = __loadF64($l3 + 2648);
$t56 = __loadI328U($l3 + 2916);
$t57 = F160::run($l1, $l11, $l5, $l14, $t55, $t56);
$l34 = $t57;
$t58 = __loadI64($l5 + 16);
__storeI64($l13 + 16, $t58);
$t59 = __loadI64($l5 + 8);
__storeI64($l13 + 8, $t59);
$t60 = __loadI64($l5);
__storeI64($l13, $t60);
do {
do {
$t61 = __loadI64($l10 + 296);
$l28 = $t61;
$t62 = ($l28 > 0);
if ($t62) { break 1; }
$t63 = ($l28 !== -5764607523034234880);
if ($t63) { break 2; }
} while (false);
F179::run($l13);
} while (false);
__storeI328($l10 + 272, 3);
F1124::run(($l10 + 200) & 0xFFFFFFFF, $l3);
$t64 = __loadI64($l8 + 16);
__storeI64($l12 + 16, $t64);
$t65 = __loadI64($l8 + 8);
__storeI64($l12 + 8, $t65);
$t66 = __loadI64($l8);
__storeI64($l12, $t66);
do {
do {
$t67 = __loadI64($l10 + 344);
$l28 = $t67;
$t68 = ($l28 > 0);
if ($t68) { break 1; }
$t69 = ($l28 !== -5764607523034234880);
if ($t69) { break 2; }
} while (false);
F179::run($l12);
} while (false);
do {
$t70 = __loadI64($l0 + 1512);
$t71 = !__ltu64($l18, $t70);
if ($t71) { break 1; }
__storeF64($l10 + 392, $l24);
__storeI32($l10 + 480, $l11);
__storeI32($l10 + 476, 4294967295);
__storeI32($l10 + 472, $l4);
__storeI328($l10 + 500, 0);
__storeF64($l10 + 384, $l7);
__storeF64($l10 + 376, $l7);
__storeF64($l10 + 368, $l16);
__storeF64($l10 + 360, $l15);
__storeF64($l10 + 352, $l34);
__storeF64($l10 + 400, $l23);
__storeF64($l10 + 408, $l22);
__storeF64($l10 + 416, $l21);
$t72 = __loadI32($l0 + 1504);
$t73 = __loadI32((($t72 + $l25) & 0xFFFFFFFF) + 20);
__storeI32($l10 + 484, $t73);
__fill($__bloodpdfEngineM, $l17, 0, 48);
__storeI32($l10 + 496, 4294967295);
__storeI64($l10 + 488, -1);
$t74 = __loadI32($l2);
$l5 = $t74;
do {
$t75 = __loadI64($l2 + 8);
$l28 = $t75;
$t76 = __loadI64($l2 + 16);
$l30 = $t76;
$t77 = __ltu64($l28, $l30);
if ($t77) { break 1; }
F68::run(($l10 + 32) & 0xFFFFFFFF, $l5, $l28, $l30, 304, 2208199793);
$t78 = __loadI32($l10 + 32);
$l5 = $t78;
$t79 = __loadI64($l10 + 40);
$l30 = $t79;
__storeI64($l2, 0);
__storeI64($l2 + 16, $l30);
__storeI32($l2, $l5);
} while (false);
__copy($__bloodpdfEngineM, ($l5 + (__mul32((($l28 & 0xFFFFFFFF)), 304))) & 0xFFFFFFFF, ($l10 + 200) & 0xFFFFFFFF, 304);
__storeI64($l2 + 8, __add64($l28, 1));
$l28 = 0;
$l30 = $l31;
continue 2;
} while (false);
break;
}
F41::run(1104099896, 152);
throw new \RuntimeException('wasm trap: unreachable');
}
}
