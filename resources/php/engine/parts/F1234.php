<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1234 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0.0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0.0;
$l41 = 0.0;
$l13 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
$l14 = (__ltu64($l5, $l6)) ? $l6 : $l5;
$l15 = (__ltu64($l6, $l7)) ? $l7 : $l6;
$l16 = ($l4 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l17 = $l12 & 1;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 4294967295;
$l22 = 0;
$l23 = 0;
$l7 = -1;
$l24 = 0;
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l26 = $l7;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = ($l15 === $l6);
if ($t0) { break 1; }
$t1 = ($l14 === $l6);
if ($t1) { break 2; }
$t2 = __loadI64($l16);
$l27 = $t2;
$t3 = !__ltu64($l27, $l3);
if ($t3) { break 3; }
$l7 = $l26;
do {
do {
do {
$l12 = ($l2 + (__mul32((($l27 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF;
$t4 = __loadI328U($l12);
$l28 = $t4;
$t5 = ($l28 + 4294967291) & 0xFFFFFFFF;
if ($t5 === 0) { break 12; } elseif ($t5 === 1) { break 1; } elseif ($t5 === 2) { break 2; } else { break 3; }
} while (false);
$t6 = __loadI32($l12 + 8);
$t7 = F1227::run($t6);
$l12 = $t7;
$t8 = __loadI328U($l12 + 237);
$l28 = $t8;
$t9 = __loadF64((($l12 + (($l28) ? 120 : 104)) & 0xFFFFFFFF));
$t10 = __loadF64((($l12 + (($l28) ? 112 : 96)) & 0xFFFFFFFF));
$l29 = $t9 + $t10;
$l28 = 0;
do {
$t11 = __loadI32($l12 + 232);
$l30 = $t11;
$t12 = ($l30 < 14);
if ($t12) { break 1; }
$t13 = __loadI64($l1 + 32);
$l28 = (int)(__ltu64(((($l30 + 4294967282) & 0xFFFFFFFF)), $t13));
} while (false);
$l8 = $l8 + $l29;
$t14 = __loadF64($l12 + 160);
$t15 = __loadF64($l12 + 144);
$l29 = $t15;
$t16 = __loadF64($l12 + 152);
$l31 = $t16;
F140::run(($l13 + 16) & 0xFFFFFFFF, $l28, $t14, $l29, $l31);
$t17 = __loadF64($l13 + 16);
$l29 = $l29 + $t17;
$l12 = (int)(($l29 > ($l9 + (1.0E-6))));
$l9 = ($l12) ? $l29 : $l9;
$l23 = ($l12 ^ 1) & $l23;
$t18 = __loadF64($l13 + 24);
$t19 = F152::run($l10, $l31 + $t18);
$l10 = $t19;
$l7 = $l26;
break 11;
} while (false);
$t20 = __loadI328U($l12 + 49);
$l28 = $t20;
$t21 = __loadF64((($l12 + (($l28) ? 40 : 24)) & 0xFFFFFFFF));
$t22 = __loadF64((($l12 + (($l28) ? 32 : 16)) & 0xFFFFFFFF));
$l8 = $l8 + ($t21 + $t22);
$l7 = $l26;
break 10;
} while (false);
$l29 = 0.0;
do {
$t23 = __loadI328U($l12 + 344);
$t24 = ($t23 !== 1);
if ($t24) { break 1; }
$t25 = __loadF64($l12 + 264);
$t26 = __loadF64($l12 + 272);
$l29 = $t25 + $t26;
} while (false);
$t27 = __loadF64($l12 + 192);
$l32 = $l8 + $t27;
$l33 = (int)(($l28 === 8));
$t28 = $l33;
if ($t28) { break 4; }
$l34 = 0;
$l35 = 0;
do {
$t29 = __loadI328U($l12 + 132);
$l30 = $t29;
$t30 = $l30;
if ($t30) { break 1; }
$l35 = 0;
$t31 = __loadI328U((($l12 + 88) & 0xFFFFFFFF));
$t32 = $t31;
if ($t32) { break 1; }
$l35 = 1;
$t33 = __loadI32($l12 + 324);
$t34 = ($t33 !== $l21);
if ($t34) { break 1; }
$t35 = __loadF64($l12 + 216);
$t36 = ($t35 != $l20);
if ($t36) { break 1; }
$t37 = __loadF64($l12 + 200);
$t38 = ($t37 != $l19);
if ($t38) { break 1; }
$t39 = __loadF64($l12 + 208);
$t40 = ($t39 == $l18);
if ($t40) { break 9; }
} while (false);
do {
$t41 = __loadI32($l12 + 324);
$l36 = $t41;
$t42 = ($l36 < 14);
if ($t42) { break 1; }
$t43 = __loadI64($l1 + 32);
$l34 = (int)(__ltu64(((($l36 + 4294967282) & 0xFFFFFFFF)), $t43));
} while (false);
$t44 = __loadF64($l12 + 216);
$l31 = $t44;
$t45 = __loadF64($l12 + 200);
$l8 = $t45;
$t46 = __loadF64($l12 + 208);
$l37 = $t46;
F140::run($l13, $l34, $l31, $l8, $l37);
$l34 = (int)(($l30 < 6));
$l36 = ($l12 + 72) & 0xFFFFFFFF;
$t47 = __loadF64($l13 + 8);
$l38 = $t47;
$t48 = __loadF64($l13);
$l39 = $t48;
$t49 = $l33;
if ($t49) { break 5; }
$t50 = ($l30 < 6);
if ($t50) { break 5; }
$t51 = __loadI32($l12 + 324);
$l33 = $t51;
$t52 = ($l33 < 14);
if ($t52) { break 5; }
$t53 = __loadI64($l1 + 32);
$l7 = $t53;
$l27 = (($l33 + 4294967282) & 0xFFFFFFFF);
$l40 = (__ltu64($l27, $l7)) ? ((\floor((($l8 * (1.3333333333333333)) + (0.5)))) * (0.75)) : $l8;
$t54 = !__ltu64($l27, $l7);
if ($t54) { break 6; }
$l41 = (\floor((($l37 * (1.3333333333333333)) + (0.5)))) * (0.75);
break 7;
} while (false);
__storeI64($l0 + 48, $l22);
__storeI64($l0 + 40, $l24);
__storeI64($l0 + 32, $l25);
__storeF64($l0 + 24, $l11);
__storeF64($l0 + 16, $l10);
__storeF64($l0 + 8, $l9);
__storeF64($l0, $l8);
__storeI328($l0 + 56, $l23 & 1);
$__bloodpdfEngineG0 = ($l13 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1722380465, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1722380465, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l36 = ($l12 + 72) & 0xFFFFFFFF;
$t55 = __loadI328U($l12 + 132);
$l30 = $t55;
$l34 = (int)(($l30 < 6));
$l35 = 0;
$t56 = __loadF64($l12 + 216);
$l31 = $t56;
$t57 = __loadF64($l12 + 200);
$l8 = $t57;
$t58 = __loadF64($l12 + 208);
$l37 = $t58;
$l38 = ($l31 - ($l8 + $l37)) * (0.5);
$l39 = $l38;
} while (false);
$l40 = $l8;
} while (false);
$l41 = $l37;
} while (false);
do {
do {
do {
$t59 = ($l30 + 4294967295) & 0xFFFFFFFF;
if ($t59 === 0) { break 1; } elseif ($t59 === 1) { break 2; } elseif ($t59 === 2) { break 2; } elseif ($t59 === 3) { break 1; } else { break 2; }
} while (false);
$t60 = F152::run($l11, $l31);
$l11 = $t60;
break 2;
} while (false);
$l40 = $l39 + $l40;
do {
do {
$l41 = $l38 + $l41;
$t61 = __loadF64($l12 + 224);
$l38 = $t61;
$t62 = __loadF64($l12 + 232);
$t63 = __loadF64($l12 + 240);
$t64 = __loadF64($l12 + 248);
$t65 = __loadF64($l12 + 256);
$t66 = F112::run($l30, $l36, $l40, $l41, (($l38 > (0.0))) ? $l38 : $l31, $t62, $t63, $t64, $t65);
$l38 = $t66;
$l40 = $l40 - $l38;
$l30 = (int)(($l40 > ($l9 + (1.0E-6))));
$t67 = (($l30 & $l34) === 1);
if ($t67) { break 1; }
$l9 = ($l30) ? $l40 : $l9;
$l23 = $l30 | $l23;
break 2;
} while (false);
$t68 = __loadI328U((($l12 + 88) & 0xFFFFFFFF));
$l23 = (int)(($t68 !== 0));
$l9 = $l40;
} while (false);
$t69 = F152::run($l10, $l41 + $l38);
$l10 = $t69;
} while (false);
$t70 = ($l35 === 0);
if ($t70) { break 1; }
$t71 = __loadI32($l12 + 324);
$l21 = $t71;
$l18 = $l37;
$l19 = $l8;
$l20 = $l31;
} while (false);
$l8 = $l29 + $l32;
$l7 = -1;
do {
do {
do {
do {
do {
do {
$t72 = $l28;
if ($t72 === 0) { break 2; } elseif ($t72 === 1) { break 1; } elseif ($t72 === 2) { break 7; } elseif ($t72 === 3) { break 3; } else { break 7; }
} while (false);
$l25 = __add64($l25, 1);
$t73 = (((int)(($l25 === 0))) === 0);
if ($t73) { break 6; }
F45::run(1722380465, 393);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t74 = ($l17 === 0);
if ($t74) { break 1; }
$t75 = ($l26 === -1);
if ($t75) { break 1; }
$t76 = !__ltu64($l26, $l5);
if ($t76) { break 3; }
$t77 = __loadI64((($l4 + (((($l26 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t77;
$t78 = !__ltu64($l7, $l3);
if ($t78) { break 4; }
do {
$t79 = F159::run(($l2 + (__mul32((($l7 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF);
$t80 = $t79 & 1;
if ($t80) { break 1; }
$t81 = F163::run($l12);
$t82 = (($t81 & 1) === 0);
if ($t82) { break 2; }
} while (false);
$l24 = __add64($l24, 1);
$t83 = ($l24 === 0);
if ($t83) { break 5; }
} while (false);
$l7 = $l6;
break 5;
} while (false);
$l22 = __add64($l22, 1);
$t84 = (((int)(($l22 === 0))) === 0);
if ($t84) { break 4; }
F45::run(1722380465, 436);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1722380465, 415);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1722380465, 415);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1722380465, 422);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = __add64($l6, 1);
$l16 = ($l16 + 8) & 0xFFFFFFFF;
continue 1;
}
}
}
