<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1252 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0;
$l32 = 0.0;
$l33 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 800) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI64($l6 + 792, 0);
__storeI64($l6 + 784, 0);
__storeI64($l6 + 776, 0);
$l7 = $l3 + (-0.01);
$l8 = $l3 + (0.01);
$l9 = ($l0 + 1752) & 0xFFFFFFFF;
$l10 = ($l6 + 80) & 0xFFFFFFFF;
$t0 = __loadI64($l2 + 8);
$l11 = $t0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t1 = ($l11 === 0);
if ($t1) { break 1; }
$t2 = __loadI32($l2);
$l11 = __add64($l11, -1);
__copy($__bloodpdfEngineM, ($l6 + 24) & 0xFFFFFFFF, ($t2 + (__mul32((($l11 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, 104);
F332::run(($l6 + 24) & 0xFFFFFFFF);
$t3 = __loadI64($l10);
__storeI64($l6 + 744, $t3);
$t4 = __loadI64($l10 + 8);
__storeI64($l6 + 752, $t4);
$t5 = __loadI64($l10 + 16);
__storeI64($l6 + 760, $t5);
$t6 = __loadI32($l10 + 24);
__storeI32($l6 + 768, $t6);
$t7 = __loadF64($l6 + 48);
$l12 = $t7;
$t8 = __loadF64($l6 + 40);
$l13 = $t8;
$t9 = __loadF64($l6 + 32);
$l14 = $t9;
$t10 = __loadI32($l6 + 116);
$l15 = $t10;
$t11 = __loadI32($l6 + 112);
$l16 = $t11;
$t12 = __loadI328U($l6 + 127);
$l17 = $t12;
$t13 = __loadI328U($l6 + 126);
$l18 = $t13;
$t14 = __loadI64($l6 + 72);
$l19 = $t14;
$t15 = __loadI64($l6 + 64);
$l20 = $t15;
$t16 = __loadI32($l6 + 60);
$l21 = $t16;
$t17 = __loadI32($l6 + 56);
$l22 = $t17;
$t18 = __loadF64($l6 + 24);
$l23 = $t18;
$t19 = __loadI32($l6 + 108);
$l24 = $t19;
$t20 = __loadI32($l6 + 120);
$l25 = $t20;
$t21 = __loadI3216U($l6 + 124);
$l26 = $t21;
$t22 = ($l26 === 0);
if ($t22) { break 2; }
$t23 = __loadI64($l0 + 264);
$t24 = !__ltu64($l24, $t23);
if ($t24) { break 5; }
$l27 = $l26;
__storeI64($l6 + 720, 0);
__storeI64($l6 + 728, 0);
__storeI64($l6 + 736, 0);
$l26 = ((($l25 + $l26) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l28 = __add64($l25, -1);
$t25 = __loadI32($l0 + 256);
$t26 = __loadI328U((((($t25 + (__mul32($l24, 3128))) & 0xFFFFFFFF) + 3103) & 0xFFFFFFFF));
$l29 = $t26;
$t27 = __loadI328U($l4);
$l25 = $t27;
$t28 = __loadF64($l5);
$l30 = $t28;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l31 = (int)(($l27 === 0));
$t29 = $l31;
if ($t29) { break 2; }
F1172::run(($l6 + 24) & 0xFFFFFFFF, $l9, __add64($l28, $l27));
__copy($__bloodpdfEngineM, ($l6 + 408) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF, 312);
do {
$t30 = __loadF64($l6 + 624);
$l32 = $t30;
$t31 = __loadF64($l6 + 664);
$l33 = $l32 + $t31;
$t32 = ((((int)(($l33 <= $l8))) & $l25) !== 1);
if ($t32) { break 1; }
F126::run(($l6 + 408) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t33 = (((int)(($l32 >= $l7))) === 0);
if ($t33) { break 1; }
F133::run(($l6 + 720) & 0xFFFFFFFF, $l26);
$l25 = 1;
__storeI328($l4, 1);
$t34 = __loadF64($l6 + 624);
$l32 = $t34;
F126::run(($l6 + 408) & 0xFFFFFFFF);
$t35 = F157::run($l30, $l32);
$l30 = $t35;
__storeF64($l5, $l30);
$l27 = __add64($l27, -1);
$l26 = ($l26 + 4294967295) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t36 = F152::run(0.0, $l33 - $l3);
F1250::run(($l6 + 384) & 0xFFFFFFFF, $l0, $l1, ($l6 + 408) & 0xFFFFFFFF, $t36, $l29, 1);
F126::run(($l6 + 408) & 0xFFFFFFFF);
$t37 = __loadI328U($l6 + 384);
$t38 = ($t37 !== 1);
if ($t38) { break 1; }
$t39 = __loadF64($l6 + 400);
$l32 = $t39;
$t40 = __loadI32($l6 + 392);
F133::run(($l6 + 720) & 0xFFFFFFFF, $t40);
__storeI328($l4, 1);
$t41 = F157::run($l30, $l32);
__storeF64($l5, $t41);
} while (false);
do {
do {
do {
$t42 = __loadI64($l6 + 728);
$l28 = $t42;
$t43 = ($l28 === 0);
if ($t43) { break 1; }
$t44 = __loadI32($l6 + 720);
$l29 = $t44;
$l26 = ((($l29 + (((($l28 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t45 = __loadI32($l0 + 1968);
$l25 = $t45;
$l27 = $l28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t46 = ($l27 === 0);
if ($t46) { break 3; }
$t47 = __loadI6432U($l26);
$t48 = F1110::run($l9, $t47);
$l26 = ($l26 + 4294967292) & 0xFFFFFFFF;
$l27 = __add64($l27, -1);
continue 1;
}
} while (false);
do {
$t49 = __loadI64($l6 + 736);
$t50 = ($t49 === 0);
if ($t50) { break 1; }
$t51 = __loadI6432U($l6 + 720);
F85::run($t51);
} while (false);
F154::run($l22, $l20, $l19);
break 2;
} while (false);
do {
$t52 = __loadI64($l6 + 736);
$t53 = ($t52 === 0);
if ($t53) { break 1; }
F85::run($l29);
} while (false);
$t54 = __loadI64($l6 + 744);
__storeI64($l10, $t54);
$t55 = __loadI64($l6 + 752);
__storeI64($l10 + 8, $t55);
$t56 = __loadI64($l6 + 760);
__storeI64($l10 + 16, $t56);
$t57 = __loadI32($l6 + 768);
__storeI32($l10 + 24, $t57);
__storeF64($l6 + 32, $l14);
__storeI328($l6 + 126, $l18);
__storeI32($l6 + 112, $l16);
__storeI64($l6 + 72, $l19);
__storeI64($l6 + 64, $l20);
__storeI32($l6 + 60, $l21);
__storeI32($l6 + 56, $l22);
__storeF64($l6 + 24, $l23);
__storeI6416($l6 + 124, $l28);
__storeI32($l6 + 120, $l25);
__storeI32($l6 + 108, $l24);
__storeF64($l6 + 40, $l13);
__storeI328($l6 + 127, $l17);
__storeI32($l6 + 116, $l15);
__storeF64($l6 + 48, $l12);
__storeI64($l6 + 744, 0);
__storeI32($l6 + 768, 0);
__storeI64($l6 + 760, 0);
__storeI64($l6 + 752, 0);
F114::run(($l6 + 776) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
} while (false);
$t58 = $l31;
if ($t58) { continue 3; }
} while (false);
$l27 = 0;
$l26 = 0;
$l11 = 0;
do {
$t59 = __loadI64($l6 + 784);
$l28 = $t59;
$t60 = ($l28 === 0);
if ($t60) { break 1; }
F78::run($l6, 0, 0, 0, 104, $l28, 0, 1546488243);
$t61 = __loadI32($l6);
$l26 = $t61;
$t62 = __loadI64($l6 + 16);
$l11 = $t62;
$l27 = $l28;
} while (false);
__storeI64($l6 + 352, $l11);
__storeI64($l6 + 344, 0);
__storeI32($l6 + 340, 0);
__storeI32($l6 + 336, $l26);
$t63 = __loadI32($l6 + 776);
$l9 = $t63;
$l26 = ((((__mul32((($l28 & 0xFFFFFFFF)), 104)) + $l9) & 0xFFFFFFFF) + 4294967192) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t64 = ($l27 === 0);
if ($t64) { break 4; }
__copy($__bloodpdfEngineM, ($l6 + 24) & 0xFFFFFFFF, $l26, 104);
$l26 = ($l26 + 4294967192) & 0xFFFFFFFF;
$l27 = __add64($l27, -1);
F332::run(($l6 + 24) & 0xFFFFFFFF);
F114::run(($l6 + 336) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
continue 1;
}
} while (false);
do {
$t65 = ($l20 === 0);
if ($t65) { break 1; }
__storeI64($l6 + 376, $l19);
__storeI64($l6 + 368, $l20);
__storeI32($l6 + 364, $l21);
__storeI32($l6 + 360, $l22);
F1252::run($l0, $l1, ($l6 + 360) & 0xFFFFFFFF, $l3, $l4, $l5);
F154::run(0, 0, 0);
$t66 = __loadI64($l6 + 376);
$l27 = $t66;
$t67 = __loadI32($l6 + 360);
$l26 = $t67;
do {
$t68 = __loadI64($l6 + 368);
$l28 = $t68;
$t69 = ($l28 === 0);
if ($t69) { break 1; }
$t70 = __loadI32($l6 + 364);
$l31 = $t70;
$t71 = __loadI64($l6 + 744);
__storeI64($l10, $t71);
$t72 = __loadI64($l6 + 752);
__storeI64($l10 + 8, $t72);
$t73 = __loadI64($l6 + 760);
__storeI64($l10 + 16, $t73);
$t74 = __loadI32($l6 + 768);
__storeI32($l10 + 24, $t74);
__storeF64($l6 + 40, $l13);
__storeF64($l6 + 32, $l14);
__storeI328($l6 + 127, $l17);
__storeI328($l6 + 126, $l18);
__storeI32($l6 + 116, $l15);
__storeI32($l6 + 112, $l16);
__storeI64($l6 + 72, $l27);
__storeI64($l6 + 64, $l28);
__storeI32($l6 + 60, $l31);
__storeI32($l6 + 56, $l26);
__storeF64($l6 + 24, $l23);
__storeI3216($l6 + 124, 0);
__storeI32($l6 + 120, $l25);
__storeI32($l6 + 108, $l24);
__storeF64($l6 + 48, $l12);
__storeI64($l6 + 744, 0);
__storeI32($l6 + 768, 0);
__storeI64($l6 + 760, 0);
__storeI64($l6 + 752, 0);
F114::run(($l6 + 776) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
continue 3;
} while (false);
F154::run($l26, 0, $l27);
continue 2;
} while (false);
do {
$t75 = (((int)(($l23 >= $l7))) === 0);
if ($t75) { break 1; }
__storeI328($l4, 1);
$t76 = __loadF64($l5);
$t77 = F157::run($t76, $l23);
__storeF64($l5, $t77);
$t78 = __loadI64($l6 + 744);
__storeI64($l10, $t78);
$t79 = __loadI64($l6 + 752);
__storeI64($l10 + 8, $t79);
$t80 = __loadI64($l6 + 760);
__storeI64($l10 + 16, $t80);
$t81 = __loadI32($l6 + 768);
__storeI32($l10 + 24, $t81);
__storeF64($l6 + 48, $l12);
__storeF64($l6 + 40, $l13);
__storeF64($l6 + 32, $l14);
__storeI64($l6 + 72, $l19);
__storeI64($l6 + 64, 0);
__storeI32($l6 + 60, $l21);
__storeI32($l6 + 56, $l22);
__storeF64($l6 + 24, $l23);
__storeI328($l6 + 127, $l17);
__storeI328($l6 + 126, $l18);
__storeI32($l6 + 116, $l15);
__storeI32($l6 + 112, $l16);
__storeI3216($l6 + 124, 0);
__storeI32($l6 + 120, $l25);
__storeI32($l6 + 108, $l24);
__storeI64($l6 + 744, 0);
__storeI32($l6 + 768, 0);
__storeI64($l6 + 760, 0);
__storeI64($l6 + 752, 0);
F114::run(($l6 + 776) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
continue 2;
} while (false);
F154::run($l22, 0, $l19);
continue 1;
}
} while (false);
$t82 = __loadI64($l6 + 792);
F154::run($l9, $l28, $t82);
$t83 = __loadI32($l2);
$t84 = __loadI64($l2 + 8);
$t85 = __loadI64($l2 + 16);
F154::run($t83, $t84, $t85);
$t86 = __loadI64($l6 + 352);
__storeI64($l2 + 16, $t86);
$t87 = __loadI64($l6 + 344);
__storeI64($l2 + 8, $t87);
$t88 = __loadI64($l6 + 336);
__storeI64($l2, $t88);
$__bloodpdfEngineG0 = ($l6 + 800) & 0xFFFFFFFF;
return;
} while (false);
F48::run(773244121, 31);
throw new \RuntimeException('wasm trap: unreachable');
}
}
