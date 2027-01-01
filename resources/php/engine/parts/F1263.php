<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1263 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0;
$l6 = ($__bloodpdfEngineG0 - 848) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
$l8 = 0;
do {
$t0 = __loadI64($l2 + 8);
$l9 = $t0;
$t1 = ($l9 === 0);
if ($t1) { break 1; }
F78::run($l6, 0, 0, 0, 104, $l9, 0, 2594031639);
$t2 = __loadI32($l6);
$l7 = $t2;
$t3 = __loadI64($l6 + 16);
$l8 = $t3;
} while (false);
__storeI64($l2 + 8, 0);
$t4 = __loadI32($l2);
$l10 = $t4;
__storeI64($l2, 0);
$t5 = __loadI64($l2 + 16);
$l11 = $t5;
__storeI64($l2 + 16, 0);
__storeI64($l6 + 840, $l8);
__storeI64($l6 + 832, 0);
__storeI32($l6 + 828, 0);
__storeI32($l6 + 824, $l7);
$l12 = $l3 + (0.01);
$l13 = $l3 + (-0.01);
$l14 = ($l0 + 1752) & 0xFFFFFFFF;
$l15 = ((($l6 + 24) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l16 = ((($l6 + 720) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t6 = ($l17 === $l9);
if ($t6) { break 1; }
__copy($__bloodpdfEngineM, ($l6 + 720) & 0xFFFFFFFF, ($l10 + (__mul32((($l17 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, 104);
do {
$t7 = ($l11 !== 0);
if ($t7) { break 1; }
F332::run(($l6 + 720) & 0xFFFFFFFF);
} while (false);
$l17 = __add64($l17, 1);
$t8 = __loadI32($l6 + 816);
$l7 = $t8;
$t9 = __loadI32($l6 + 804);
$l18 = $t9;
$t10 = __loadI64($l6 + 768);
$l19 = $t10;
$t11 = __loadI64($l6 + 760);
$l20 = $t11;
$t12 = __loadI32($l6 + 756);
$l21 = $t12;
$t13 = __loadI32($l6 + 752);
$l22 = $t13;
$t14 = __loadF64($l6 + 744);
$l23 = $t14;
$t15 = __loadF64($l6 + 736);
$l24 = $t15;
$t16 = __loadF64($l6 + 728);
$l25 = $t16;
$t17 = __loadF64($l6 + 720);
$l26 = $t17;
do {
$t18 = __loadI6416U($l6 + 820);
$l8 = $t18;
$t19 = ($l8 === 0);
if ($t19) { break 1; }
$t20 = __loadI64($l0 + 264);
$t21 = !__ltu64($l18, $t20);
if ($t21) { break 3; }
__storeI64($l6 + 696, 0);
__storeI64($l6 + 704, 0);
__storeI64($l6 + 712, 0);
$t22 = __loadI32($l0 + 256);
$t23 = __loadI328U((((($t22 + (__mul32($l18, 3128))) & 0xFFFFFFFF) + 3103) & 0xFFFFFFFF));
$l27 = $t23;
$t24 = __loadI328U($l4);
$l28 = $t24;
$l29 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t25 = ($l8 === 0);
if ($t25) { break 2; }
F1148::run(($l6 + 24) & 0xFFFFFFFF, $l14, $l29);
__copy($__bloodpdfEngineM, ($l6 + 384) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF, 312);
do {
$t26 = __loadF64($l6 + 600);
$l30 = $t26;
$t27 = ((((int)(($l30 >= $l13))) & $l28) !== 1);
if ($t27) { break 1; }
F126::run(($l6 + 384) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t28 = __loadF64($l6 + 640);
$t29 = (((int)((($l30 + $t28) <= $l12))) === 0);
if ($t29) { break 1; }
F133::run(($l6 + 696) & 0xFFFFFFFF, $l7);
$l28 = 1;
__storeI328($l4, 1);
$t30 = __loadF64($l6 + 640);
$l30 = $t30;
$t31 = __loadF64($l6 + 600);
$l31 = $t31;
F126::run(($l6 + 384) & 0xFFFFFFFF);
__storeF64($l5, $l31 + $l30);
$l8 = __add64($l8, -1);
$l29 = __add64($l29, 1);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t32 = F152::run(0.0, $l3 - $l30);
F1262::run(($l6 + 360) & 0xFFFFFFFF, $l0, $l1, ($l6 + 384) & 0xFFFFFFFF, $t32, $l27, 0);
F126::run(($l6 + 384) & 0xFFFFFFFF);
$t33 = __loadI328U($l6 + 360);
$t34 = ($t33 !== 1);
if ($t34) { break 1; }
$t35 = __loadF64($l6 + 376);
$l30 = $t35;
$t36 = __loadI32($l6 + 368);
F133::run(($l6 + 696) & 0xFFFFFFFF, $t36);
__storeF64($l5, $l30);
__storeI328($l4, 1);
} while (false);
$t37 = __loadI64($l6 + 704);
$l8 = $t37;
$l28 = ($l8 & 0xFFFFFFFF);
do {
do {
$t38 = __ltu64(1, $l8);
if ($t38) { break 1; }
do {
do {
$t39 = $l28;
if ($t39 === 0) { break 1; } elseif ($t39 === 1) { break 2; } else { break 1; }
} while (false);
do {
$t40 = __loadI64($l6 + 712);
$t41 = ($t40 === 0);
if ($t41) { break 1; }
$t42 = __loadI6432U($l6 + 696);
F85::run($t42);
} while (false);
F154::run($l22, $l20, $l19);
continue 8;
} while (false);
$t43 = __loadI32($l6 + 696);
$l7 = $t43;
$t44 = __loadI32($l7);
$l27 = $t44;
$l28 = 1;
$t45 = __loadI64($l6 + 712);
$t46 = ($t45 === 0);
if ($t46) { break 2; }
F85::run($l7);
break 2;
} while (false);
$t47 = __loadI32($l0 + 1968);
$l27 = $t47;
$t48 = __loadI32($l6 + 696);
$l32 = $t48;
$l7 = $l32;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t49 = ($l8 === 0);
if ($t49) { break 2; }
$t50 = __loadI6432U($l7);
$t51 = F1086::run($l14, $t50);
$l8 = __add64($l8, -1);
$l7 = ($l7 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t52 = __loadI64($l6 + 712);
$t53 = ($t52 === 0);
if ($t53) { break 1; }
F85::run($l32);
} while (false);
do {
$t54 = __loadF64($l5);
$l30 = $t54;
$t55 = (((int)((($l26 + $l24) > $l30))) === 0);
if ($t55) { break 1; }
$t56 = F152::run(0.0, $l30 - $l26);
$l24 = $t56;
} while (false);
$t57 = __loadI64($l16);
__storeI64($l15, $t57);
$t58 = __loadI64($l16 + 8);
__storeI64($l15 + 8, $t58);
$t59 = __loadI64($l16 + 16);
__storeI64($l15 + 16, $t59);
$t60 = __loadI32($l16 + 24);
__storeI32($l15 + 24, $t60);
__storeI64($l6 + 72, $l19);
__storeI64($l6 + 64, $l20);
__storeI32($l6 + 60, $l21);
__storeI32($l6 + 56, $l22);
__storeF64($l6 + 48, $l23);
__storeF64($l6 + 40, $l24);
__storeF64($l6 + 32, $l25);
__storeF64($l6 + 24, $l26);
__storeI32($l6 + 108, $l18);
__storeI3216($l6 + 124, $l28);
__storeI32($l6 + 120, $l27);
$t61 = __loadI64($l6 + 808);
__storeI64($l6 + 112, $t61);
$t62 = __loadI3216U($l6 + 822);
__storeI3216($l6 + 126, $t62);
F114::run(($l6 + 824) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
continue 5;
} while (false);
do {
$t63 = ($l20 === 0);
if ($t63) { break 1; }
__storeI64($l6 + 352, $l19);
__storeI64($l6 + 344, $l20);
__storeI32($l6 + 340, $l21);
__storeI32($l6 + 336, $l22);
F1263::run($l0, $l1, ($l6 + 336) & 0xFFFFFFFF, $l3, $l4, $l5);
$t64 = __loadI64($l6 + 352);
$l29 = $t64;
$t65 = __loadI32($l6 + 340);
$l22 = $t65;
$t66 = __loadI32($l6 + 336);
$l28 = $t66;
$t67 = __loadI64($l6 + 344);
$l8 = $t67;
F154::run(0, 0, 0);
$t68 = ($l8 === 0);
if ($t68) { break 4; }
do {
$t69 = __loadF64($l5);
$l30 = $t69;
$t70 = (((int)((($l26 + $l24) > $l30))) === 0);
if ($t70) { break 1; }
$t71 = F152::run(0.0, $l30 - $l26);
$l24 = $t71;
} while (false);
$t72 = __loadI64($l16);
__storeI64($l15, $t72);
$t73 = __loadI64($l16 + 8);
__storeI64($l15 + 8, $t73);
$t74 = __loadI64($l16 + 16);
__storeI64($l15 + 16, $t74);
$t75 = __loadI32($l16 + 24);
__storeI32($l15 + 24, $t75);
__storeI64($l6 + 72, $l29);
__storeI64($l6 + 64, $l8);
__storeI32($l6 + 60, $l22);
__storeI32($l6 + 56, $l28);
__storeF64($l6 + 48, $l23);
__storeF64($l6 + 40, $l24);
__storeF64($l6 + 32, $l25);
__storeF64($l6 + 24, $l26);
__storeI32($l6 + 108, $l18);
__storeI3216($l6 + 124, 0);
__storeI32($l6 + 120, $l7);
$t76 = __loadI64($l6 + 808);
__storeI64($l6 + 112, $t76);
$t77 = __loadI3216U($l6 + 822);
__storeI3216($l6 + 126, $t77);
F114::run(($l6 + 824) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
continue 5;
} while (false);
do {
$l30 = $l26 + $l24;
$t78 = (((int)(($l30 <= $l12))) === 0);
if ($t78) { break 1; }
__storeI328($l4, 1);
$t79 = __loadF64($l5);
$t80 = F152::run($t79, $l30);
__storeF64($l5, $t80);
$t81 = __loadI64($l16);
__storeI64($l15, $t81);
$t82 = __loadI64($l16 + 8);
__storeI64($l15 + 8, $t82);
$t83 = __loadI64($l16 + 16);
__storeI64($l15 + 16, $t83);
$t84 = __loadI32($l16 + 24);
__storeI32($l15 + 24, $t84);
__storeI64($l6 + 72, $l19);
__storeI64($l6 + 64, 0);
__storeI32($l6 + 60, $l21);
__storeI32($l6 + 56, $l22);
__storeF64($l6 + 48, $l23);
__storeF64($l6 + 40, $l24);
__storeF64($l6 + 32, $l25);
__storeF64($l6 + 24, $l26);
__storeI32($l6 + 108, $l18);
__storeI3216($l6 + 124, 0);
__storeI32($l6 + 120, $l7);
$t85 = __loadI64($l6 + 808);
__storeI64($l6 + 112, $t85);
$t86 = __loadI3216U($l6 + 822);
__storeI3216($l6 + 126, $t86);
F114::run(($l6 + 824) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
continue 5;
} while (false);
F154::run($l22, 0, $l19);
continue 4;
} while (false);
$t87 = __loadI64(0 + 1298392);
$l8 = $t87;
$l29 = $l8 & 4294967295;
__storeI64(0 + 1298392, ((($l29 === 4294967295)) ? 4294967295 : (__add64($l29, 1))) | ($l8 & -4294967296));
F154::run($l10, ($l10) ? ((($l11 === 0)) ? $l9 : 0) : $l9, $l11);
__storeI6432(0 + 1298392, $l8);
$t88 = __loadI32($l2);
$t89 = __loadI64($l2 + 8);
$t90 = __loadI64($l2 + 16);
F154::run($t88, $t89, $t90);
$t91 = __loadI64($l6 + 840);
__storeI64($l2 + 16, $t91);
$t92 = __loadI64($l6 + 832);
__storeI64($l2 + 8, $t92);
$t93 = __loadI64($l6 + 824);
__storeI64($l2, $t93);
$__bloodpdfEngineG0 = ($l6 + 848) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1297015819, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F154::run($l28, 0, $l29);
continue 1;
}
}
}
