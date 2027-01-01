<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1056 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l4 = ($__bloodpdfEngineG0 - 416) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F970::run(($l4 + 120) & 0xFFFFFFFF, $l2, 44);
$t0 = __loadI64($l4 + 136);
$l5 = $t0;
$t1 = __loadI32($l4 + 120);
$l6 = $t1;
do {
$t2 = __loadI64($l4 + 128);
$l7 = $t2;
$t3 = ($l7 === 0);
if ($t3) { break 1; }
$l8 = ($l0 + 1080) & 0xFFFFFFFF;
$l9 = ($l0 + 1232) & 0xFFFFFFFF;
$t4 = __loadI64($l0 + 2536);
$l10 = $t4;
$l11 = __add64($l10, 1);
$l12 = ((($l4 + 264) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l13 = ((($l4 + 312) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$t5 = __loadI32($l0 + 2528);
$l14 = $t5;
$l2 = 4294967160;
$l15 = ($l1 + 4294967260) & 0xFFFFFFFF;
$l16 = (int)(($l1 === 4294967294));
$l17 = (int)(($l1 === 158));
$l18 = ($l0 + 3034) & 0xFFFFFFFF;
$l19 = 0;
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l11 === $l20);
if ($t6) { break 2; }
$l1 = ($l6 + (__mul32((($l19 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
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
do {
do {
$t7 = $l15;
if ($t7 === 0) { break 2; } elseif ($t7 === 1) { break 3; } elseif ($t7 === 2) { break 4; } else { break 1; }
} while (false);
$t8 = $l16;
if ($t8) { break 5; }
$t9 = ($l17 === 0);
if ($t9) { break 12; }
F65::run(($l4 + 48) & 0xFFFFFFFF, $l1);
$t10 = __loadI64($l4 + 64);
$l21 = $t10;
__storeI64($l4 + 232, $l21);
$t11 = __loadI64($l4 + 56);
__storeI64($l4 + 224, $t11);
$t12 = __loadI64($l4 + 48);
__storeI64($l4 + 216, $t12);
F829::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 216) & 0xFFFFFFFF);
$t13 = __loadI64($l4 + 40);
$l22 = $t13;
$t14 = __loadI64($l4 + 32);
$l23 = $t14;
$t15 = __loadI32($l4 + 28);
$l1 = $t15;
$t16 = __loadI32($l4 + 24);
$l24 = $t16;
do {
$t17 = ($l21 < 1);
if ($t17) { break 1; }
F64::run(($l4 + 216) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 200, $l23);
__storeI32($l4 + 196, $l1);
__storeI32($l4 + 192, $l24);
__storeI64($l4 + 208, $l22);
$t18 = F1011::run(($l4 + 192) & 0xFFFFFFFF);
$l1 = $t18 & 255;
do {
$t19 = ($l22 < 1);
if ($t19) { break 1; }
F64::run(($l4 + 192) & 0xFFFFFFFF);
} while (false);
$t20 = ($l1 === 3);
if ($t20) { break 12; }
$t21 = (((int)(($l20 === 0))) === 0);
if ($t21) { break 4; }
__storeI328($l0 + 3110, $l1);
break 12;
} while (false);
F1014::run(($l4 + 360) & 0xFFFFFFFF, $l1, $l3);
$t22 = ($l20 === 0);
if ($t22) { break 9; }
$t23 = __ltu64((__add64($l20, -1)), $l10);
if ($t23) { break 10; }
F48::run(936793786, 41);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1013::run(($l4 + 312) & 0xFFFFFFFF, $l1, $l3, 0.0);
$t24 = __loadI64($l13);
__storeI64($l12, $t24);
$t25 = __loadI64($l13 + 8);
__storeI64($l12 + 8, $t25);
$t26 = __loadI64($l13 + 16);
__storeI64($l12 + 16, $t26);
$t27 = __loadI64($l4 + 328);
__storeI64($l4 + 280, $t27);
$t28 = __loadI64($l4 + 320);
__storeI64($l4 + 272, $t28);
$t29 = __loadI64($l4 + 312);
__storeI64($l4 + 264, $t29);
$t30 = ($l20 === 0);
if ($t30) { break 6; }
$t31 = __ltu64((__add64($l20, -1)), $l10);
if ($t31) { break 7; }
F48::run(936793786, 71);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F829::run($l4, $l1);
$t32 = __loadI64($l4 + 16);
__storeI64($l4 + 256, $t32);
$t33 = __loadI64($l4 + 8);
__storeI64($l4 + 248, $t33);
$t34 = __loadI64($l4);
__storeI64($l4 + 240, $t34);
$t35 = F1007::run(($l4 + 240) & 0xFFFFFFFF);
$l22 = $t35;
do {
$t36 = __loadI64($l4 + 256);
$t37 = ($t36 < 1);
if ($t37) { break 1; }
F64::run(($l4 + 240) & 0xFFFFFFFF);
} while (false);
$t38 = (($l22 & 255) !== 1);
if ($t38) { break 9; }
$l1 = (($l22 & 0xFFFFFFFF)) >> (8 & 31);
do {
$t39 = (((int)(($l20 === 0))) === 0);
if ($t39) { break 1; }
__storeI3216($l0 + 3032, $l1);
__storeI328($l18, $l1 >> (16 & 31));
break 10;
} while (false);
$t40 = __ltu64((__add64($l20, -1)), $l10);
if ($t40) { break 4; }
F48::run(936793786, 97);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t41 = __ltu64((__add64($l20, -1)), $l10);
if ($t41) { break 2; }
F48::run(936793786, 125);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F65::run(($l4 + 96) & 0xFFFFFFFF, $l1);
$t42 = __loadI64($l4 + 112);
$l21 = $t42;
__storeI64($l4 + 184, $l21);
$t43 = __loadI64($l4 + 104);
__storeI64($l4 + 176, $t43);
$t44 = __loadI64($l4 + 96);
__storeI64($l4 + 168, $t44);
F829::run(($l4 + 72) & 0xFFFFFFFF, ($l4 + 168) & 0xFFFFFFFF);
$t45 = __loadI64($l4 + 88);
$l22 = $t45;
$t46 = __loadI64($l4 + 80);
$l23 = $t46;
$t47 = __loadI32($l4 + 76);
$l1 = $t47;
$t48 = __loadI32($l4 + 72);
$l24 = $t48;
do {
$t49 = ($l21 < 1);
if ($t49) { break 1; }
F64::run(($l4 + 168) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 152, $l23);
__storeI32($l4 + 148, $l1);
__storeI32($l4 + 144, $l24);
__storeI64($l4 + 160, $l22);
$t50 = F1866::run(($l4 + 144) & 0xFFFFFFFF);
$l1 = $t50 & 255;
do {
$t51 = ($l22 < 1);
if ($t51) { break 1; }
F64::run(($l4 + 144) & 0xFFFFFFFF);
} while (false);
$t52 = ($l1 === 4);
if ($t52) { break 7; }
do {
$t53 = (((int)(($l20 === 0))) === 0);
if ($t53) { break 1; }
__storeI328($l0 + 3109, $l1);
break 8;
} while (false);
do {
$t54 = __ltu64((__add64($l20, -1)), $l10);
if ($t54) { break 1; }
F48::run(936793786, 153);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t55 = __loadI64($l0 + 2544);
$t56 = ($t55 !== 0);
if ($t56) { break 1; }
__storeI64($l4 + 328, 0);
__storeI64($l4 + 320, $l10);
__storeI32($l4 + 316, 0);
__storeI32($l4 + 312, $l14);
F2341::run(($l4 + 312) & 0xFFFFFFFF, $l10, $l10);
$t57 = __loadI32($l4 + 312);
$l14 = $t57;
$t58 = __loadI64($l4 + 320);
$l10 = $t58;
$t59 = __loadI64($l4 + 328);
__storeI64($l0 + 2544, $t59);
__storeI64($l0 + 2536, $l10);
__storeI32($l0 + 2532, 0);
__storeI32($l0 + 2528, $l14);
} while (false);
__storeI328((((($l14 + $l2) & 0xFFFFFFFF) + 132) & 0xFFFFFFFF), $l1);
break 7;
} while (false);
do {
$t60 = __loadI64($l0 + 2544);
$t61 = ($t60 !== 0);
if ($t61) { break 1; }
__storeI64($l4 + 328, 0);
__storeI64($l4 + 320, $l10);
__storeI32($l4 + 316, 0);
__storeI32($l4 + 312, $l14);
F2341::run(($l4 + 312) & 0xFFFFFFFF, $l10, $l10);
$t62 = __loadI32($l4 + 312);
$l14 = $t62;
$t63 = __loadI64($l4 + 320);
$l10 = $t63;
$t64 = __loadI64($l4 + 328);
__storeI64($l0 + 2544, $t64);
__storeI64($l0 + 2536, $l10);
__storeI32($l0 + 2532, 0);
__storeI32($l0 + 2528, $l14);
} while (false);
__storeI328((((($l14 + $l2) & 0xFFFFFFFF) + 131) & 0xFFFFFFFF), $l1);
break 6;
} while (false);
do {
$t65 = __loadI64($l0 + 2544);
$t66 = ($t65 !== 0);
if ($t66) { break 1; }
__storeI64($l4 + 328, 0);
__storeI64($l4 + 320, $l10);
__storeI32($l4 + 316, 0);
__storeI32($l4 + 312, $l14);
F2341::run(($l4 + 312) & 0xFFFFFFFF, $l10, $l10);
$t67 = __loadI32($l4 + 312);
$l14 = $t67;
$t68 = __loadI64($l4 + 320);
$l10 = $t68;
$t69 = __loadI64($l4 + 328);
__storeI64($l0 + 2544, $t69);
__storeI64($l0 + 2536, $l10);
__storeI32($l0 + 2532, 0);
__storeI32($l0 + 2528, $l14);
} while (false);
$l24 = ($l14 + $l2) & 0xFFFFFFFF;
__storeI328((($l24 + 130) & 0xFFFFFFFF), $l1 >> (16 & 31));
__storeI3216((($l24 + 128) & 0xFFFFFFFF), $l1);
break 5;
} while (false);
__copy($__bloodpdfEngineM, $l9, ($l4 + 264) & 0xFFFFFFFF, 48);
break 4;
} while (false);
do {
$t70 = __loadI64($l0 + 2544);
$t71 = ($t70 !== 0);
if ($t71) { break 1; }
__storeI64($l4 + 328, 0);
__storeI64($l4 + 320, $l10);
__storeI32($l4 + 316, 0);
__storeI32($l4 + 312, $l14);
F2341::run(($l4 + 312) & 0xFFFFFFFF, $l10, $l10);
$t72 = __loadI32($l4 + 312);
$l14 = $t72;
$t73 = __loadI64($l4 + 320);
$l10 = $t73;
$t74 = __loadI64($l4 + 328);
__storeI64($l0 + 2544, $t74);
__storeI64($l0 + 2536, $l10);
__storeI32($l0 + 2532, 0);
__storeI32($l0 + 2528, $l14);
} while (false);
__copy($__bloodpdfEngineM, ((($l14 + $l2) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF, ($l4 + 264) & 0xFFFFFFFF, 48);
break 3;
} while (false);
__copy($__bloodpdfEngineM, $l8, ($l4 + 360) & 0xFFFFFFFF, 56);
break 2;
} while (false);
do {
$t75 = __loadI64($l0 + 2544);
$t76 = ($t75 !== 0);
if ($t76) { break 1; }
__storeI64($l4 + 328, 0);
__storeI64($l4 + 320, $l10);
__storeI32($l4 + 316, 0);
__storeI32($l4 + 312, $l14);
F2341::run(($l4 + 312) & 0xFFFFFFFF, $l10, $l10);
$t77 = __loadI32($l4 + 312);
$l14 = $t77;
$t78 = __loadI64($l4 + 320);
$l10 = $t78;
$t79 = __loadI64($l4 + 328);
__storeI64($l0 + 2544, $t79);
__storeI64($l0 + 2536, $l10);
__storeI32($l0 + 2532, 0);
__storeI32($l0 + 2528, $l14);
} while (false);
__copy($__bloodpdfEngineM, ($l14 + $l2) & 0xFFFFFFFF, ($l4 + 360) & 0xFFFFFFFF, 56);
} while (false);
$l19 = __add64($l19, 1);
$l19 = (($l19 === $l7)) ? 0 : $l19;
$l20 = __add64($l20, 1);
$l2 = ($l2 + 440) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F347::run($l6, $l7, $l5);
$__bloodpdfEngineG0 = ($l4 + 416) & 0xFFFFFFFF;
}
}
