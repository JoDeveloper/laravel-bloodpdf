<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1794 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0;
$l35 = 0.0;
$l36 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 368) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
__storeI64($l7 + 128, 0);
$l8 = (__ltu64($l2, $l3)) ? $l3 : $l2;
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
$l19 = $l3;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0;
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
$t0 = ($l19 === $l8);
if ($t0) { break 1; }
F64::run(($l7 + 104) & 0xFFFFFFFF, ($l1 + (__mul32((($l19 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l19 = __add64($l19, 1);
$t1 = __loadI32($l7 + 104);
$l24 = $t1;
do {
$t2 = __loadI64($l7 + 112);
$l25 = $t2;
$t3 = ($l25 !== 0);
if ($t3) { break 1; }
$t4 = __loadI64($l7 + 120);
F69::run($l24, 0, $t4);
continue 13;
} while (false);
do {
do {
do {
$t5 = F67::run($l24, $l4);
$l26 = $t5;
$t6 = (($l26 & 0xFFFFFFFF)) & 255;
if ($t6 === 0) { break 1; } elseif ($t6 === 1) { break 2; } else { break 3; }
} while (false);
$t7 = ($l25 !== 1);
if ($t7) { break 4; }
$t8 = ($l11 === 0);
if ($t8) { break 5; }
$t9 = $l22 & 1;
if ($t9) { break 6; }
F1795::run(($l7 + 344) & 0xFFFFFFFF, $l24, $l6, $l5);
$t10 = __loadI64($l7 + 120);
F69::run($l24, 1, $t10);
$l18 = $l11;
$l22 = 0;
$t11 = __loadI328U($l7 + 344);
$t12 = ($t11 !== 1);
if ($t12) { continue 14; }
$t13 = __loadF64($l7 + 352);
$l21 = $t13;
$t14 = __loadF64($l7 + 360);
$l20 = $t14;
$l23 = ((int)(($l20 != (0.0)))) | $l23;
break 13;
} while (false);
$l27 = ((__shru64($l26, 8)) & 0xFFFFFFFF);
$t15 = ($l25 === 1);
if ($t15) { break 11; }
$l24 = ($l24 + 24) & 0xFFFFFFFF;
$l28 = __mul32((($l18 & 0xFFFFFFFF)), 40);
$l29 = __add64(((__ltu64($l25, 3)) ? $l25 : 3), -1);
$l25 = 0;
$l30 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l26 = __add64($l18, $l25);
$t16 = ($l29 === $l25);
if ($t16) { break 7; }
F1795::run(($l7 + 344) & 0xFFFFFFFF, $l24, $l6, $l5);
$l31 = $l22 & ((int)(($l25 === 0)));
$l32 = ($l31) ? $l20 : (0.0);
$l33 = ($l31) ? $l21 : (0.0);
$t17 = __loadF64($l7 + 352);
$t18 = __loadI328U($l7 + 344);
$l34 = (int)(($t18 !== 1));
$l35 = ($l34) ? (0.0) : $t17;
$t19 = __loadF64($l7 + 360);
$l36 = ($l34) ? (0.0) : $t19;
$l17 = (int)(($l36 != (0.0)));
do {
$t20 = __ltu64($l26, $l14);
if ($t20) { break 1; }
F68::run(($l7 + 88) & 0xFFFFFFFF, $l15, $l26, $l14, 40, 4079906685);
__storeI64($l7 + 128, 0);
$t21 = __loadI32($l7 + 88);
$l13 = $t21;
__storeI32($l7 + 128, $l13);
$t22 = __loadI64($l7 + 96);
$l10 = $t22;
$l12 = $l10;
$l14 = $l10;
$l15 = $l13;
} while (false);
$l23 = $l17 | $l23;
$l17 = ($l15 + $l28) & 0xFFFFFFFF;
__storeF64($l17, $l35);
__storeI328((($l17 + 38) & 0xFFFFFFFF), $l31);
__storeI328((($l17 + 37) & 0xFFFFFFFF), $l34);
__storeI328((($l17 + 36) & 0xFFFFFFFF), 0);
__storeI32((($l17 + 32) & 0xFFFFFFFF), $l27);
__storeF64((($l17 + 24) & 0xFFFFFFFF), $l32);
__storeF64((($l17 + 16) & 0xFFFFFFFF), $l33);
__storeF64((($l17 + 8) & 0xFFFFFFFF), $l36);
$l24 = ($l24 + 24) & 0xFFFFFFFF;
$l25 = __add64($l25, 1);
$l28 = ($l28 + 40) & 0xFFFFFFFF;
$l9 = __add64($l30, 1);
$l11 = $l9;
$l16 = $l14;
$l17 = $l15;
$l30 = $l9;
continue 1;
}
} while (false);
$t23 = __loadI64($l7 + 120);
F69::run($l24, $l25, $t23);
continue 12;
} while (false);
__storeI64($l7 + 136, $l9);
__storeI64($l7 + 144, $l10);
do {
$t24 = __ltu64(1, $l18);
if ($t24) { break 1; }
do {
$t25 = ($l16 === 0);
if ($t25) { break 1; }
F70::run($l17);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 9;
} while (false);
__storeI328($l17 + 37, 0);
do {
$l24 = __mul32((((($l18 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF), 40);
$l28 = ($l17 + $l24) & 0xFFFFFFFF;
$t26 = __loadI328U($l28 + 37);
$t27 = ($t26 !== 1);
if ($t27) { break 1; }
__storeI64($l28, 4607182418800017408);
$t28 = __loadI32($l7 + 128);
$l17 = $t28;
__storeI328((($l17 + $l24) & 0xFFFFFFFF) + 37, 0);
} while (false);
do {
do {
do {
$t29 = ($l3 === 0);
if ($t29) { break 1; }
$t30 = ($l2 === 0);
if ($t30) { break 8; }
F60::run(($l7 + 48) & 0xFFFFFFFF, $l1);
$t31 = __loadI64($l7 + 64);
__storeI64($l7 + 336, $t31);
$t32 = __loadI64($l7 + 56);
__storeI64($l7 + 328, $t32);
$t33 = __loadI64($l7 + 48);
__storeI64($l7 + 320, $t33);
F64::run(($l7 + 152) & 0xFFFFFFFF, ($l7 + 320) & 0xFFFFFFFF);
do {
$t34 = __loadI64($l7 + 336);
$t35 = ($t34 < 1);
if ($t35) { break 1; }
F61::run(($l7 + 320) & 0xFFFFFFFF);
} while (false);
$t36 = __loadI64($l7 + 160);
$l26 = $t36;
$l25 = __add64(((__ltu64(1, $l26)) ? $l26 : 1), -1);
$t37 = __loadI64($l7 + 168);
$l14 = $t37;
$t38 = __loadI32($l7 + 152);
$l34 = $t38;
$l24 = $l34;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t39 = ($l25 === 0);
if ($t39) { break 2; }
$l28 = ($l24 + 24) & 0xFFFFFFFF;
do {
do {
$t40 = __loadI64((($l24 + 16) & 0xFFFFFFFF));
$l9 = $t40;
$t41 = __loadI64((($l24 + 8) & 0xFFFFFFFF));
$l31 = (int)(($l9 < -6917529027641081856));
$t42 = ((($l31) ? ((__shru64($l9, 56)) & 31) : $t41) !== 2);
if ($t42) { break 1; }
$t43 = __loadI32($l24);
$t44 = __loadI3216U((($l31) ? $l24 : $t43));
$t45 = ($t44 === 28265);
if ($t45) { break 2; }
} while (false);
$l25 = __add64($l25, -1);
$l24 = $l28;
continue 2;
} while (false);
break;
}
do {
$t46 = __loadI64($l28 + 16);
$l25 = $t46;
$t47 = __loadI64($l28 + 8);
$l24 = (int)(($l25 < -6917529027641081856));
$l9 = ($l24) ? ((__shru64($l25, 56)) & 31) : $t47;
$t48 = ($l9 === 11);
if ($t48) { break 1; }
$t49 = ($l9 !== 5);
if ($t49) { break 5; }
do {
$t50 = __loadI32($l28);
$l24 = (($l25 < -6917529027641081856)) ? $l28 : $t50;
$t51 = F20::run($l24, 272321, 5);
$t52 = $t51;
if ($t52) { break 1; }
F69::run($l34, $l26, $l14);
break 5;
} while (false);
$t53 = F20::run($l24, 269310, 5);
$t54 = $t53;
if ($t54) { break 5; }
F69::run($l34, $l26, $l14);
$l24 = 3;
break 11;
} while (false);
$t55 = __loadI32($l28);
$t56 = F20::run(($l24) ? $l28 : $t55, 266758, 11);
$l24 = $t56;
F69::run($l34, $l26, $l14);
$t57 = $l24;
if ($t57) { break 11; }
$l24 = 1;
break 10;
} while (false);
F69::run($l34, $l26, $l14);
} while (false);
$l9 = __add64((__sub64($l8, $l3)), 1);
$l24 = ($l1 + (__mul32((($l3 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = __add64($l9, -1);
$t58 = ($l9 === 0);
if ($t58) { break 10; }
F59::run(($l7 + 24) & 0xFFFFFFFF, $l24);
$t59 = __loadI64($l7 + 40);
$l26 = $t59;
__storeI64($l7 + 312, $l26);
$t60 = __loadI64($l7 + 32);
__storeI64($l7 + 304, $t60);
$t61 = __loadI64($l7 + 24);
__storeI64($l7 + 296, $t61);
F60::run($l7, ($l7 + 296) & 0xFFFFFFFF);
$t62 = __loadI64($l7 + 16);
$l25 = $t62;
$t63 = __loadI64($l7 + 8);
$l14 = $t63;
$t64 = __loadI32($l7 + 4);
$l28 = $t64;
$t65 = __loadI32($l7);
$l31 = $t65;
do {
$t66 = ($l26 < 1);
if ($t66) { break 1; }
F61::run(($l7 + 296) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 360, $l25);
__storeI64($l7 + 352, $l14);
__storeI32($l7 + 348, $l28);
__storeI32($l7 + 344, $l31);
__storeI64($l7 + 288, 0);
__storeI64($l7 + 280, 6);
__storeI32($l7 + 276, 0);
__storeI32($l7 + 272, 302707);
do {
$t67 = F165::run(($l7 + 344) & 0xFFFFFFFF, ($l7 + 272) & 0xFFFFFFFF);
$t68 = (($t67 & 1) === 0);
if ($t68) { break 1; }
$l24 = 2;
$t69 = ($l25 < 1);
if ($t69) { break 10; }
F61::run(($l7 + 344) & 0xFFFFFFFF);
break 10;
} while (false);
__storeI64($l7 + 264, 0);
__storeI64($l7 + 256, 6);
__storeI32($l7 + 252, 0);
__storeI32($l7 + 248, 302613);
do {
$t70 = F165::run(($l7 + 344) & 0xFFFFFFFF, ($l7 + 248) & 0xFFFFFFFF);
$t71 = (($t70 & 1) === 0);
if ($t71) { break 1; }
$l24 = 2;
$t72 = ($l25 < 1);
if ($t72) { break 10; }
F61::run(($l7 + 344) & 0xFFFFFFFF);
break 10;
} while (false);
__storeI64($l7 + 240, 0);
__storeI64($l7 + 232, 6);
__storeI32($l7 + 228, 0);
__storeI32($l7 + 224, 302534);
do {
$t73 = F165::run(($l7 + 344) & 0xFFFFFFFF, ($l7 + 224) & 0xFFFFFFFF);
$t74 = (($t73 & 1) === 0);
if ($t74) { break 1; }
$l24 = 2;
$t75 = ($l25 < 1);
if ($t75) { break 10; }
F61::run(($l7 + 344) & 0xFFFFFFFF);
break 10;
} while (false);
__storeI64($l7 + 216, 0);
__storeI64($l7 + 208, 4);
__storeI32($l7 + 204, 0);
__storeI32($l7 + 200, 302709);
do {
$t76 = F165::run(($l7 + 344) & 0xFFFFFFFF, ($l7 + 200) & 0xFFFFFFFF);
$t77 = (($t76 & 1) === 0);
if ($t77) { break 1; }
$l24 = 2;
$t78 = ($l25 < 1);
if ($t78) { break 10; }
F61::run(($l7 + 344) & 0xFFFFFFFF);
break 10;
} while (false);
__storeI64($l7 + 192, 0);
__storeI64($l7 + 184, 4);
__storeI32($l7 + 180, 0);
__storeI32($l7 + 176, 302615);
$t79 = F165::run(($l7 + 344) & 0xFFFFFFFF, ($l7 + 176) & 0xFFFFFFFF);
$l28 = $t79;
do {
$t80 = ($l25 < 1);
if ($t80) { break 1; }
F61::run(($l7 + 344) & 0xFFFFFFFF);
} while (false);
$l24 = ($l24 + 24) & 0xFFFFFFFF;
$t81 = (($l28 & 1) === 0);
if ($t81) { continue 1; }
break;
}
} while (false);
$l24 = 2;
break 7;
} while (false);
F69::run($l34, $l26, $l14);
break 7;
} while (false);
$t82 = __loadI64($l7 + 120);
F69::run($l24, $l25, $t82);
continue 10;
} while (false);
$t83 = __loadI64($l7 + 120);
F69::run($l24, 1, $t83);
$l11 = 0;
$l18 = 0;
continue 9;
} while (false);
$t84 = __loadI64($l7 + 120);
F69::run($l24, 1, $t84);
break 7;
} while (false);
$t85 = __loadI32($l7 + 104);
$t86 = __loadI64($l7 + 112);
$t87 = __loadI64($l7 + 120);
F69::run($t85, $t86, $t87);
$l18 = $l26;
$l22 = 0;
continue 7;
} while (false);
F41::run(1224820938, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l17 = ($l17 + 76) & 0xFFFFFFFF;
$l25 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t88 = ($l18 === $l25);
if ($t88) { break 2; }
do {
$t89 = __loadI64($l7 + 136);
$t90 = !__ltu64($l25, $t89);
if ($t90) { break 1; }
__storeI328($l17, $l24);
$l17 = ($l17 + 40) & 0xFFFFFFFF;
$l25 = __add64($l25, 1);
continue 2;
} while (false);
break;
}
F41::run(2039953342, 214);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t91 = $l23 & 1;
if ($t91) { break 1; }
F1750::run(($l7 + 128) & 0xFFFFFFFF, 1.0);
} while (false);
$t92 = __loadI64($l7 + 144);
__storeI64($l0 + 16, $t92);
$t93 = __loadI64($l7 + 136);
__storeI64($l0 + 8, $t93);
$t94 = __loadI64($l7 + 128);
__storeI64($l0, $t94);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 368) & 0xFFFFFFFF;
return;
} while (false);
$t95 = __loadI64($l7 + 120);
F69::run($l24, 1, $t95);
do {
$t96 = __ltu64($l18, $l12);
if ($t96) { break 1; }
F68::run(($l7 + 72) & 0xFFFFFFFF, $l13, $l18, $l12, 40, 4079906685);
__storeI64($l7 + 128, 0);
$t97 = __loadI32($l7 + 72);
$l13 = $t97;
__storeI32($l7 + 128, $l13);
$t98 = __loadI64($l7 + 80);
$l10 = $t98;
$l12 = $l10;
} while (false);
$l17 = ($l13 + (__mul32((($l18 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
__storeI64($l17 + 8, 0);
__storeI64($l17, 0);
__storeI328($l17 + 38, $l22 & 1);
__storeI3216($l17 + 36, 256);
__storeI32($l17 + 32, $l27);
__storeF64($l17 + 24, $l20);
__storeF64($l17 + 16, $l21);
$l9 = __add64($l18, 1);
$l11 = $l9;
$l14 = $l12;
$l15 = $l13;
$l16 = $l12;
$l17 = $l13;
$l18 = $l9;
$l22 = 0;
continue 2;
} while (false);
$l22 = 1;
$l18 = $l11;
continue 1;
}
}
}
