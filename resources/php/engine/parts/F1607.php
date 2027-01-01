<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1607 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0.0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0;
$l39 = 0.0;
$l40 = 0;
$l8 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
__fill($__bloodpdfEngineM, ($l8 + 288) & 0xFFFFFFFF, 0, 48);
$t0 = __loadI32($l1);
$l9 = $t0;
$t1 = __loadI64($l1 + 8);
$l10 = $t1;
$l11 = (int)(($l10 === 0));
F633::run(($l8 + 288) & 0xFFFFFFFF, ($l11) ? 1298368 : $l9, $l10, $l0);
$t2 = __loadI64($l8 + 328);
$l12 = $t2;
$t3 = __loadI64($l8 + 320);
$l13 = $t3;
$t4 = __loadI32($l8 + 312);
$l14 = $t4;
$t5 = __loadI64($l8 + 304);
$l15 = $t5;
$t6 = __loadI64($l8 + 296);
$l16 = $t6;
$t7 = __loadI32($l8 + 288);
$l17 = $t7;
$l18 = 0;
$l19 = 0;
do {
$t8 = $l11;
if ($t8) { break 1; }
F78::run($l8, 0, 0, 0, 1, $l10, 0, 3952520397);
$t9 = __loadI32($l8);
$l18 = $t9;
$t10 = __loadI64($l8 + 16);
$l19 = $t10;
} while (false);
__storeI64($l8 + 280, $l19);
__storeI64($l8 + 272, 0);
__storeI32($l8 + 268, 0);
__storeI32($l8 + 264, $l18);
$l18 = ($l9 + 84) & 0xFFFFFFFF;
$l19 = $l10;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t11 = ($l19 === 0);
if ($t11) { break 2; }
$t12 = __loadI64($l0 + 5256);
$t13 = __loadI32($l18);
$l11 = $t13;
$t14 = !__ltu64($l11, $t12);
if ($t14) { break 3; }
$t15 = __loadI32($l0 + 5248);
$t16 = __loadI328U((((($t15 + (__mul32($l11, 3128))) & 0xFFFFFFFF) + 3082) & 0xFFFFFFFF));
$l11 = $t16;
$t17 = F74::run(($l8 + 264) & 0xFFFFFFFF, 1, 3952520397);
__storeI328($t17, $l11);
$l19 = __add64($l19, -1);
$l18 = ($l18 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t18 = __loadI32($l8 + 264);
$l20 = $t18;
$l21 = ($l20 + 1) & 0xFFFFFFFF;
$l22 = ($l17 + 8) & 0xFFFFFFFF;
$l23 = ($l14 + 8) & 0xFFFFFFFF;
$l24 = ($l0 + 5832) & 0xFFFFFFFF;
$l25 = ((($l8 + 24) & 0xFFFFFFFF) + 92) & 0xFFFFFFFF;
$l26 = ((($l8 + 24) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l27 = ((($l8 + 160) & 0xFFFFFFFF) + 92) & 0xFFFFFFFF;
$l28 = ((($l8 + 160) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$t19 = __loadF64($l3);
$l29 = $t19;
$t20 = __loadI328U($l4);
$l30 = $t20;
$t21 = __loadI64($l1 + 16);
$l31 = $t21;
$t22 = __loadI64($l8 + 272);
$l32 = $t22;
$l18 = $l9;
$l19 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t23 = ($l10 === $l19);
if ($t23) { break 1; }
__copy($__bloodpdfEngineM, ($l8 + 160) & 0xFFFFFFFF, $l18, 104);
do {
$t24 = ($l31 !== 0);
if ($t24) { break 1; }
F332::run(($l8 + 160) & 0xFFFFFFFF);
} while (false);
$t25 = __loadI64($l0 + 5256);
$t26 = __loadI32($l8 + 244);
$l11 = $t26;
$t27 = __ltu64($l11, $t25);
if ($t27) { break 2; }
F48::run(1976260198, 41);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t28 = __loadI64($l8 + 280);
$t29 = ($t28 === 0);
if ($t29) { break 1; }
F85::run($l20);
} while (false);
do {
$t30 = ($l12 === 0);
if ($t30) { break 1; }
F85::run($l14);
} while (false);
do {
$t31 = ($l15 === 0);
if ($t31) { break 1; }
F85::run($l17);
} while (false);
$t32 = __loadI64(0 + 1298136);
$l19 = $t32;
$l7 = $l19 & 4294967295;
__storeI64(0 + 1298136, ((($l7 === 4294967295)) ? 4294967295 : (__add64($l7, 1))) | ($l19 & -4294967296));
F154::run($l9, ($l9) ? ((($l31 === 0)) ? $l10 : 0) : $l10, $l31);
__storeI6432(0 + 1298136, $l19);
$__bloodpdfEngineG0 = ($l8 + 336) & 0xFFFFFFFF;
return;
} while (false);
$l19 = __add64($l19, 1);
$t33 = __loadI328U($l8 + 263);
$l1 = $t33;
$t34 = __loadI32($l8 + 248);
$l33 = $t34;
$t35 = __loadF64($l8 + 184);
$l34 = $t35;
$t36 = __loadF64($l8 + 176);
$l35 = $t36;
$t37 = __loadF64($l8 + 168);
$l36 = $t37;
$t38 = __loadF64($l8 + 160);
$l37 = $t38;
do {
do {
$t39 = __loadI32($l0 + 5248);
$l38 = ($t39 + (__mul32($l11, 3128))) & 0xFFFFFFFF;
$t40 = __loadI328U($l38 + 3036);
$t41 = (($t40 & 6) === 2);
if ($t41) { break 1; }
$t42 = __loadI328U($l38 + 3083);
$l38 = $t42;
do {
$t43 = F419::run($l30);
$t44 = (($t43 & 1) === 0);
if ($t44) { break 1; }
F570::run($l0, $l30);
$l30 = 0;
__storeI328($l4, 0);
} while (false);
F111::run(($l8 + 128) & 0xFFFFFFFF, $l33, $l24);
$t45 = __loadF64($l8 + 128);
$l39 = $t45;
do {
do {
do {
$t46 = (((int)(($l29 >= (0.0)))) === 0);
if ($t46) { break 1; }
$t47 = ($l39 >= (0.0));
if ($t47) { break 2; }
} while (false);
do {
do {
$t48 = (((int)(($l29 <= (0.0)))) === 0);
if ($t48) { break 1; }
$t49 = ($l39 <= (0.0));
if ($t49) { break 2; }
} while (false);
$l29 = $l29 + $l39;
break 3;
} while (false);
$t50 = F157::run($l29, $l39);
$l29 = $t50;
break 2;
} while (false);
$t51 = F152::run($l29, $l39);
$l29 = $t51;
} while (false);
do {
$t52 = __loadI328U($l0 + 6894);
$t53 = $t52;
if ($t53) { break 1; }
do {
$t54 = (((int)(($l29 > (0.0)))) === 0);
if ($t54) { break 1; }
do {
$t55 = F417::run($l0);
$t56 = (((int)(($l29 <= $t55))) === 0);
if ($t56) { break 1; }
$t57 = __loadF64($l0 + 6784);
__storeF64($l0 + 6784, $l29 + $t57);
break 3;
} while (false);
F420::run($l0);
break 2;
} while (false);
$t58 = (((int)(($l29 < (0.0)))) === 0);
if ($t58) { break 1; }
$t59 = __loadF64($l0 + 6784);
$t60 = F152::run(0.0, $l29 + $t59);
__storeF64($l0 + 6784, $t60);
} while (false);
do {
$t61 = !__ltu64($l19, $l10);
if ($t61) { break 1; }
$t62 = __loadI328U($l0 + 6894);
$t63 = $t62 & 1;
if ($t63) { break 1; }
do {
$t64 = (($l38 & 255) === 2);
if ($t64) { break 1; }
$t65 = !__ltu64($l19, $l32);
if ($t65) { break 4; }
$t66 = __loadI328U($l21);
$t67 = ($t66 !== 2);
if ($t67) { break 2; }
} while (false);
$t68 = !__ltu64($l19, $l16);
if ($t68) { break 5; }
$t69 = !__ltu64($l19, $l13);
if ($t69) { break 6; }
$t70 = __loadF64($l22);
$t71 = F152::run(0.0, $t70 - ($l36 + $l34));
$t72 = __loadF64($l23);
$l29 = ($t71 + $l34) + $t72;
$t73 = F417::run($l0);
$t74 = (((int)(($l29 > ($t73 + (0.02))))) === 0);
if ($t74) { break 1; }
$t75 = F406::run($l0);
$t76 = (((int)(($l29 <= ($t75 + (0.02))))) === 0);
if ($t76) { break 1; }
F420::run($l0);
} while (false);
$t77 = __loadF64($l8 + 144);
$l29 = $t77;
__storeF64($l3, $l29);
$t78 = F419::run($l38);
$t79 = (($t78 & 1) === 0);
if ($t79) { break 1; }
__storeI328($l4, $l38);
$l30 = $l38;
} while (false);
__storeF64($l8 + 48, $l34);
__storeF64($l8 + 40, $l35);
__storeF64($l8 + 32, $l36);
__storeF64($l8 + 24, $l37);
__copy($__bloodpdfEngineM, $l26, $l28, 52);
$t80 = __loadI64($l27);
__storeI64($l25, $t80);
$t81 = __loadI32($l27 + 7);
__storeI32($l25 + 7, $t81);
__storeI32($l8 + 112, $l33);
__storeI32($l8 + 108, $l11);
__storeI328($l8 + 127, $l1);
$t82 = __loadI32($l0 + 7984);
$t83 = __loadI64($l0 + 7992);
$l40 = $t83;
F410::run($l0, ($l8 + 24) & 0xFFFFFFFF, ($l1 & 16) ? (0.0) : $l2, (($l40 === 0)) ? 1298368 : $t82, $l40, $l5, $l6, $l7);
$t84 = __loadI32($l0 + 7984);
$t85 = __loadI64($l0 + 7992);
$l40 = $t85;
$t86 = __loadI6432U($l0 + 6848);
F423::run($l0, (($l40 === 0)) ? 1298368 : $t84, $l40, $l5, $l6, $l7, $t86);
$l21 = ($l21 + 1) & 0xFFFFFFFF;
$l22 = ($l22 + 8) & 0xFFFFFFFF;
$l23 = ($l23 + 8) & 0xFFFFFFFF;
$l18 = ($l18 + 104) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(1976260198, 180);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1976260198, 190);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1976260198, 209);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1976260198, 18);
throw new \RuntimeException('wasm trap: unreachable');
}
}
