<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F556 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l9 = ($__bloodpdfEngineG0 - 352) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$t0 = __loadI32($l1 + 216);
$l10 = $t0;
$t1 = __loadI64($l1 + 152);
$l11 = $t1;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
do {
$t2 = __loadI64($l1 + 224);
$l18 = $t2;
$t3 = ($l18 === 0);
if ($t3) { break 1; }
F138::run(($l9 + 256) & 0xFFFFFFFF, 0, 0, 0, 1, $l18, 0, 208398733);
$t4 = __loadI64($l9 + 272);
$l15 = $t4;
$t5 = __loadI32($l9 + 256);
$l14 = $t5;
F138::run(($l9 + 232) & 0xFFFFFFFF, 0, 0, 0, 4, $l18, 0, 208398733);
$t6 = __loadI64($l9 + 248);
$l12 = $t6;
$t7 = __loadI32($l9 + 232);
$l13 = $t7;
F138::run(($l9 + 208) & 0xFFFFFFFF, 0, 0, 0, 8, $l18, 0, 208398733);
$t8 = __loadI32($l9 + 208);
$l16 = $t8;
$t9 = __loadI64($l9 + 224);
$l17 = $t9;
} while (false);
$l19 = 65535;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 65535;
$l26 = 65535;
$l27 = 65535;
$l28 = 4294967295;
$l29 = 4294967295;
$l30 = 4294967295;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t10 = ($l18 === $l23);
if ($t10) { break 2; }
$t11 = __loadI32($l10);
$l31 = ($l10 + 16) & 0xFFFFFFFF;
$t12 = __loadI64($l31);
$l32 = $t12;
$l33 = (int)(($l32 < -6917529027641081856));
$l34 = ($l10 + 8) & 0xFFFFFFFF;
$t13 = __loadI64($l34);
$t14 = F1270::run(($l33) ? $l10 : $t11, ($l33) ? ((__shru64($l32, 56)) & 31) : $t13, 0);
$l32 = $t14;
do {
$t15 = __ltu64($l23, $l17);
if ($t15) { break 1; }
F68::run(($l9 + 192) & 0xFFFFFFFF, $l16, $l23, $l17, 8, 208398733);
$t16 = __loadI32($l9 + 192);
$l16 = $t16;
$t17 = __loadI64($l9 + 200);
$l17 = $t17;
} while (false);
__storeI64((($l16 + $l20) & 0xFFFFFFFF), $l32);
do {
$t18 = __loadI64($l31);
$l32 = $t18;
$t19 = __loadI64($l34);
$l31 = (int)(($l32 < -6917529027641081856));
$l32 = __add64((($l31) ? ((__shru64($l32, 56)) & 31) : $t19), -2);
$t20 = __ltu64(9, $l32);
if ($t20) { break 1; }
$t21 = __loadI32($l10);
$l31 = ($l31) ? $l10 : $t21;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t22 = ($l32 & 0xFFFFFFFF);
if ($t22 === 0) { break 1; } elseif ($t22 === 1) { break 3; } elseif ($t22 === 2) { break 9; } elseif ($t22 === 3) { break 2; } elseif ($t22 === 4) { break 6; } elseif ($t22 === 5) { break 10; } elseif ($t22 === 6) { break 10; } elseif ($t22 === 7) { break 10; } elseif ($t22 === 8) { break 10; } elseif ($t22 === 9) { break 7; } else { break 1; }
} while (false);
$t23 = __loadI3216U($l31);
$l31 = $t23;
$t24 = ($l31 === 26740);
if ($t24) { break 4; }
$t25 = ($l31 === 25716);
if ($t25) { break 3; }
$t26 = ($l31 !== 25705);
if ($t26) { break 9; }
$l30 = $l21;
break 9;
} while (false);
do {
$t27 = __loadI6432U((($l31 + 1) & 0xFFFFFFFF));
$t28 = __loadI6432U($l31);
$l32 = ($t27 << (32 & 63)) | $t28;
$t29 = ($l32 !== 7308349836258538611);
if ($t29) { break 1; }
$l28 = $l21;
break 9;
} while (false);
$t30 = ($l32 === 8315171538478069106);
if ($t30) { break 6; }
$t31 = ($l32 !== 8319100055103564899);
if ($t31) { break 8; }
$l29 = $l21;
break 8;
} while (false);
$t32 = __loadI6416U($l31);
$t33 = __loadI648U((($l31 + 2) & 0xFFFFFFFF));
$l26 = ((($t32 | ($t33 << (16 & 63))) === 6906978)) ? (($l23 & 0xFFFFFFFF)) : $l26;
break 7;
} while (false);
$l25 = ($l23 & 0xFFFFFFFF);
break 6;
} while (false);
$l19 = ($l23 & 0xFFFFFFFF);
break 5;
} while (false);
$t34 = __loadI6432U((($l31 + 2) & 0xFFFFFFFF));
$t35 = __loadI6432U($l31);
$l32 = ($t34 << (32 & 63)) | $t35;
$l24 = (((int)(($l32 === 7955443181119365494))) | ((int)(($l32 === 8243105135445831522)))) | $l24;
break 4;
} while (false);
$t36 = F20::run($l31, 269464, 11);
$t37 = $t36;
if ($t37) { break 3; }
} while (false);
$l24 = 1;
break 2;
} while (false);
$t38 = __loadI32($l31);
$l27 = (($t38 === 1819112552)) ? (($l23 & 0xFFFFFFFF)) : $l27;
} while (false);
__storeI64($l9 + 296, 0);
__storeI64($l9 + 288, 93);
__storeI32($l9 + 284, 0);
__storeI32($l9 + 280, 283848);
$t39 = F1018::run(($l9 + 280) & 0xFFFFFFFF, $l10);
$l31 = $t39;
do {
$t40 = __ltu64($l23, $l15);
if ($t40) { break 1; }
F68::run(($l9 + 176) & 0xFFFFFFFF, $l14, $l23, $l15, 1, 208398733);
$t41 = __loadI32($l9 + 176);
$l14 = $t41;
$t42 = __loadI64($l9 + 184);
$l15 = $t42;
} while (false);
__storeI328((($l14 + $l21) & 0xFFFFFFFF), $l31 & 1);
$t43 = F492::run($l2, $l10);
$l32 = $t43;
$l31 = ((($l32 & 255) === 1)) ? (((__shru64($l32, 32)) & 0xFFFFFFFF)) : 4294967295;
do {
$t44 = __ltu64($l23, $l12);
if ($t44) { break 1; }
F68::run(($l9 + 160) & 0xFFFFFFFF, $l13, $l23, $l12, 4, 208398733);
$t45 = __loadI32($l9 + 160);
$l13 = $t45;
$t46 = __loadI64($l9 + 168);
$l12 = $t46;
} while (false);
__storeI32((($l13 + $l22) & 0xFFFFFFFF), $l31);
$l23 = __add64($l23, 1);
$l10 = ($l10 + 24) & 0xFFFFFFFF;
$l20 = ($l20 + 8) & 0xFFFFFFFF;
$l21 = ($l21 + 1) & 0xFFFFFFFF;
$l22 = ($l22 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l2 = 0;
do {
$t47 = (($l5 & 1) === 0);
if ($t47) { break 1; }
$l37 = 0;
$l2 = 0;
$t48 = ($l11 === 0);
if ($t48) { break 1; }
$t49 = F721::run($l11, 4, 208398733);
$l2 = ($t49 & 0xFFFFFFFF);
$l37 = $l11;
} while (false);
do {
$t50 = (($l6 & 1) === 0);
if ($t50) { break 1; }
$t51 = ($l11 === 0);
if ($t51) { break 1; }
$t52 = F721::run($l11, 4, 208398733);
$l35 = ($t52 & 0xFFFFFFFF);
$l36 = $l11;
} while (false);
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
do {
$t53 = (($l7 & 1) === 0);
if ($t53) { break 1; }
$l40 = 0;
$l41 = 0;
$t54 = ($l11 === 0);
if ($t54) { break 1; }
$t55 = F720::run($l11, 4, 208398733);
$l41 = ($t55 & 0xFFFFFFFF);
do {
$l10 = ((($l11 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t56 = ($l10 === 0);
if ($t56) { break 1; }
__fill($__bloodpdfEngineM, $l41, 255, $l10);
} while (false);
$l40 = $l11;
} while (false);
do {
do {
$t57 = $l8 & 1;
if ($t57) { break 1; }
$l42 = 0;
break 2;
} while (false);
$l42 = 0;
$t58 = ($l11 === 0);
if ($t58) { break 1; }
$t59 = F721::run($l11, 4, 208398733);
$l38 = ($t59 & 0xFFFFFFFF);
$t60 = F721::run($l11, 4, 208398733);
$l42 = ($t60 & 0xFFFFFFFF);
$l39 = $l11;
} while (false);
do {
do {
$l43 = (($l5 | $l6) | $l7) & 1;
$t61 = $l43;
if ($t61) { break 1; }
$t62 = (($l8 & 1) === 0);
if ($t62) { break 2; }
} while (false);
$l31 = 0;
$l32 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l23 = 0;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = ($l23 & 0xFFFFFFFF);
$l20 = ($l10 + 4294967295) & 0xFFFFFFFF;
$l21 = ((__mul32($l10, 28)) + 4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t63 = ($l11 !== $l23);
if ($t63) { break 1; }
do {
$t64 = ($l50 === 0);
if ($t64) { break 1; }
F70::run($l48);
} while (false);
do {
$t65 = ($l47 === 0);
if ($t65) { break 1; }
F70::run($l45);
} while (false);
$t66 = ($l44 === 0);
if ($t66) { break 11; }
F70::run($l31);
break 11;
} while (false);
$l20 = ($l20 + 1) & 0xFFFFFFFF;
$l23 = __add64($l23, 1);
$t67 = __loadI32($l1 + 144);
$l22 = $t67;
$l10 = ($l22 + $l21) & 0xFFFFFFFF;
$l21 = ($l21 + 28) & 0xFFFFFFFF;
$t68 = __loadI32($l10);
$l10 = $t68;
$t69 = ($l10 === 4294967295);
if ($t69) { continue 1; }
break;
}
$l32 = ($l31) ? 0 : $l32;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t70 = ($l10 === 4294967295);
if ($t70) { break 2; }
$t71 = !__ltu64($l10, $l11);
if ($t71) { break 10; }
do {
$l21 = ($l22 + (__mul32($l10, 28))) & 0xFFFFFFFF;
$t72 = __loadI328U($l21 + 26);
$t73 = ($t72 !== 1);
if ($t73) { break 1; }
do {
$t74 = __ltu64($l32, $l44);
if ($t74) { break 1; }
F68::run(($l9 + 144) & 0xFFFFFFFF, $l31, $l32, $l44, 4, 208398733);
$t75 = __loadI32($l9 + 144);
$l31 = $t75;
$t76 = __loadI64($l9 + 152);
$l44 = $t76;
} while (false);
__storeI32((($l31 + (((($l32 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l10);
$l32 = __add64($l32, 1);
} while (false);
$t77 = __loadI32($l21 + 8);
$l10 = $t77;
continue 1;
}
} while (false);
$l51 = ($l32 & 0xFFFFFFFF);
$t78 = ($l51 === 0);
if ($t78) { continue 1; }
do {
$t79 = ($l43 === 0);
if ($t79) { break 1; }
$l34 = (($l3 === $l20)) ? $l4 : 0;
$l52 = ($l34 + $l51) & 0xFFFFFFFF;
$l53 = (int)(($l52 < $l34));
$l33 = 4294967295;
$l20 = 0;
$l54 = $l32;
$l21 = $l31;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t80 = ($l54 === 0);
if ($t80) { break 2; }
$t81 = __loadI32($l21);
$l10 = $t81;
$l55 = $l10;
do {
$t82 = (($l5 & 1) === 0);
if ($t82) { break 1; }
$l56 = ($l34 + $l20) & 0xFFFFFFFF;
$t83 = ($l56 < $l34);
if ($t83) { break 10; }
$l56 = ($l56 + 1) & 0xFFFFFFFF;
$t84 = ($l56 === 0);
if ($t84) { break 9; }
$t85 = !__ltu64($l55, $l37);
if ($t85) { break 8; }
__storeI32((($l2 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l56);
} while (false);
do {
$t86 = (($l6 & 1) === 0);
if ($t86) { break 1; }
$t87 = $l53;
if ($t87) { break 7; }
$t88 = !__ltu64($l55, $l36);
if ($t88) { break 6; }
__storeI32((($l35 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l52);
} while (false);
do {
$t89 = (($l7 & 1) === 0);
if ($t89) { break 1; }
$t90 = !__ltu64($l55, $l40);
if ($t90) { break 5; }
__storeI32((($l41 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l33);
} while (false);
$l54 = __add64($l54, -1);
$l21 = ($l21 + 4) & 0xFFFFFFFF;
$l20 = ($l20 + 1) & 0xFFFFFFFF;
$l33 = $l10;
continue 1;
}
} while (false);
$t91 = (($l8 & 1) === 0);
if ($t91) { continue 1; }
do {
do {
$t92 = ($l51 !== 1);
if ($t92) { break 1; }
$t93 = __loadI32($l31);
$l10 = $t93;
$t94 = !__ltu64($l10, $l39);
if ($t94) { break 2; }
$l10 = ($l10 << (2 & 31)) & 0xFFFFFFFF;
__storeI32((($l38 + $l10) & 0xFFFFFFFF), 1);
__storeI32((($l42 + $l10) & 0xFFFFFFFF), 1);
continue 3;
} while (false);
$l55 = 0;
$l49 = ($l48) ? 0 : $l49;
$l46 = ($l45) ? 0 : $l46;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t95 = ($l55 !== $l32);
if ($t95) { break 1; }
$l55 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t96 = ($l55 === $l32);
if ($t96) { continue 7; }
do {
$t97 = __loadI32((($l31 + (((($l55 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l33 = $t97;
$l57 = $l33;
$t98 = !__ltu64($l57, $l11);
if ($t98) { break 1; }
$l55 = __add64($l55, 1);
$l54 = 0;
$l21 = 0;
$t99 = __loadI3216U((($l22 + (__mul32($l33, 28))) & 0xFFFFFFFF) + 24);
$l20 = $t99 & 65535;
$l10 = $l45;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t100 = ($l46 === $l54);
if ($t100) { continue 3; }
do {
$t101 = __loadI3216U($l10);
$t102 = ($t101 !== $l20);
if ($t102) { break 1; }
$t103 = !__ltu64($l54, $l49);
if ($t103) { break 5; }
$t104 = !__ltu64($l57, $l39);
if ($t104) { break 6; }
$t105 = __loadI32((($l48 + (($l21 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
__storeI32((($l42 + (($l33 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $t105);
continue 4;
} while (false);
$l10 = ($l10 + 2) & 0xFFFFFFFF;
$l21 = ($l21 + 1) & 0xFFFFFFFF;
$l54 = __add64($l54, 1);
continue 1;
}
} while (false);
break;
}
F41::run(104199366, 428);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(104199366, 448);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(104199366, 444);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t106 = __loadI32((($l31 + (((($l55 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l33 = $t106;
$l57 = $l33;
$t107 = !__ltu64($l57, $l11);
if ($t107) { break 1; }
$l55 = __add64($l55, 1);
$t108 = __loadI3216U((($l22 + (__mul32($l33, 28))) & 0xFFFFFFFF) + 24);
$l20 = $t108;
$l54 = 0;
$l21 = 0;
$l10 = $l45;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t109 = ($l46 === $l54);
if ($t109) { break 2; }
$t110 = __loadI3216U($l10);
$t111 = ($t110 === ($l20 & 65535));
if ($t111) { break 3; }
$l10 = ($l10 + 2) & 0xFFFFFFFF;
$l21 = ($l21 + 1) & 0xFFFFFFFF;
$l54 = __add64($l54, 1);
continue 1;
}
} while (false);
do {
$t112 = __ltu64($l46, $l47);
if ($t112) { break 1; }
F68::run(($l9 + 128) & 0xFFFFFFFF, $l45, $l46, $l47, 2, 208398733);
$t113 = __loadI32($l9 + 128);
$l45 = $t113;
$t114 = __loadI64($l9 + 136);
$l47 = $t114;
} while (false);
__storeI3216((($l45 + (((($l46 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l20);
do {
$t115 = __ltu64($l49, $l50);
if ($t115) { break 1; }
F68::run(($l9 + 112) & 0xFFFFFFFF, $l48, $l49, $l50, 4, 208398733);
$t116 = __loadI32($l9 + 112);
$l48 = $t116;
$t117 = __loadI64($l9 + 120);
$l50 = $t117;
} while (false);
$l10 = 1;
__storeI32((($l48 + (((($l49 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 1);
do {
$t118 = !__ltu64($l57, $l39);
if ($t118) { break 1; }
$l46 = __add64($l46, 1);
$l49 = __add64($l49, 1);
break 5;
} while (false);
F41::run(104199366, 413);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t119 = __ltu64($l54, $l49);
if ($t119) { break 2; }
F41::run(104199366, 391);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(104199366, 360);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l21 = ($l48 + (($l21 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t120 = __loadI32($l21);
$l10 = ($t120 + 1) & 0xFFFFFFFF;
$t121 = ($l10 === 0);
if ($t121) { break 1; }
__storeI32($l21, $l10);
$t122 = __ltu64($l57, $l39);
if ($t122) { break 2; }
F41::run(104199366, 401);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(104199366, 390);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32((($l38 + (($l33 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l10);
continue 1;
}
} while (false);
break;
}
F41::run(104199366, 333);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(104199366, 311);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(104199366, 301);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(104199366, 305);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(104199366, 288);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(104199366, 292);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(104199366, 293);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(104199366, 230);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l46 = 0;
$l49 = 0;
$l33 = 0;
$l31 = 0;
$l50 = 0;
do {
$t123 = ($l11 === 0);
if ($t123) { break 1; }
F138::run(($l9 + 88) & 0xFFFFFFFF, 0, 0, 0, 8, $l11, 0, 208398733);
$t124 = __loadI64($l9 + 104);
$l49 = $t124;
$t125 = __loadI32($l9 + 88);
$l33 = $t125;
F138::run(($l9 + 64) & 0xFFFFFFFF, 0, 0, 0, 8, $l11, 0, 208398733);
$t126 = __loadI32($l9 + 64);
$l31 = $t126;
$t127 = __loadI64($l9 + 80);
$l50 = $t127;
} while (false);
$l34 = ($l1 + 192) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t128 = ($l46 !== $l11);
if ($t128) { break 1; }
do {
$t129 = ($l17 === 0);
if ($t129) { break 1; }
F70::run($l16);
} while (false);
__storeI3216($l0 + 234, $l19);
__storeI3216($l0 + 232, $l25);
__storeI3216($l0 + 230, $l26);
__storeI3216($l0 + 228, $l27);
__storeI32($l0 + 224, $l28);
__storeI32($l0 + 220, $l29);
__storeI32($l0 + 216, $l30);
__storeI64($l0 + 112, $l39);
__storeI64($l0 + 104, $l39);
__storeI32($l0 + 100, 0);
__storeI32($l0 + 96, $l42);
__storeI64($l0 + 88, $l39);
__storeI64($l0 + 80, $l39);
__storeI32($l0 + 76, 0);
__storeI32($l0 + 72, $l38);
__storeI64($l0 + 64, $l40);
__storeI64($l0 + 56, $l40);
__storeI32($l0 + 52, 0);
__storeI32($l0 + 48, $l41);
__storeI64($l0 + 40, $l36);
__storeI64($l0 + 32, $l36);
__storeI32($l0 + 28, 0);
__storeI32($l0 + 24, $l35);
__storeI64($l0 + 16, $l37);
__storeI64($l0 + 8, $l37);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l2);
__storeI328($l0 + 236, $l24 & 1);
__storeI64($l0 + 208, $l50);
__storeI64($l0 + 200, $l11);
__storeI32($l0 + 196, 0);
__storeI32($l0 + 192, $l31);
__storeI64($l0 + 184, $l49);
__storeI64($l0 + 176, $l11);
__storeI32($l0 + 172, 0);
__storeI32($l0 + 168, $l33);
__storeI64($l0 + 160, $l12);
__storeI64($l0 + 152, $l18);
__storeI32($l0 + 148, 0);
__storeI32($l0 + 144, $l13);
__storeI64($l0 + 136, $l15);
__storeI64($l0 + 128, $l18);
__storeI32($l0 + 124, 0);
__storeI32($l0 + 120, $l14);
$__bloodpdfEngineG0 = ($l9 + 352) & 0xFFFFFFFF;
return;
} while (false);
do {
do {
$t130 = __loadI32($l1 + 144);
$l21 = ($l46 & 0xFFFFFFFF);
$l10 = ($t130 + (__mul32($l21, 28))) & 0xFFFFFFFF;
$t131 = __loadI32($l10);
$l20 = $t131;
$t132 = ($l20 !== 4294967295);
if ($t132) { break 1; }
$l23 = 0;
break 2;
} while (false);
do {
$t133 = __ltu64($l20, $l46);
if ($t133) { break 1; }
$l23 = -1;
break 2;
} while (false);
$l20 = ($l20 << (3 & 31)) & 0xFFFFFFFF;
$t134 = __loadI64((($l33 + $l20) & 0xFFFFFFFF));
$t135 = __loadI64((($l31 + $l20) & 0xFFFFFFFF));
$l23 = $t134 | $t135;
} while (false);
$t136 = __loadI3216U($l10 + 24);
$l20 = $t136;
$t137 = __loadI328U($l10 + 26);
$l10 = $t137;
do {
$t138 = __ltu64($l46, $l50);
if ($t138) { break 1; }
F68::run(($l9 + 48) & 0xFFFFFFFF, $l31, $l46, $l50, 8, 208398733);
$t139 = __loadI32($l9 + 48);
$l31 = $t139;
$t140 = __loadI64($l9 + 56);
$l50 = $t140;
} while (false);
$l22 = ($l21 << (3 & 31)) & 0xFFFFFFFF;
__storeI64((($l31 + $l22) & 0xFFFFFFFF), $l23);
do {
do {
do {
$t141 = (($l10 & 255) === 1);
if ($t141) { break 1; }
$l47 = 0;
$t142 = !__ltu64($l46, $l49);
if ($t142) { break 2; }
break 3;
} while (false);
$l47 = 0;
do {
$t143 = !__ltu64($l20, $l18);
if ($t143) { break 1; }
$t144 = __loadI64((($l16 + (($l20 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l47 = $t144;
} while (false);
F1271::run(($l9 + 328) & 0xFFFFFFFF, $l1, $l21, $l29);
do {
$t145 = __loadI328U($l9 + 328);
$t146 = ($t145 !== 1);
if ($t146) { break 1; }
do {
$t147 = __loadI64($l9 + 336);
$l54 = $t147;
$t148 = __loadI64($l9 + 344);
$l23 = $t148;
$t149 = __ltu64($l23, $l54);
if ($t149) { break 1; }
$t150 = __loadI64($l1 + 208);
$l32 = $t150;
$t151 = __loadI64($l1 + 200);
$t152 = __ltu64(((($l32 < -6917529027641081856)) ? ((__shru64($l32, 56)) & 31) : $t151), $l23);
if ($t152) { break 1; }
F308::run(($l9 + 24) & 0xFFFFFFFF, $l34, $l54, $l23, 0, 208398733);
$t153 = __loadI64($l9 + 40);
$l57 = $t153;
__storeI64($l9 + 320, $l57);
$t154 = __loadI64($l9 + 32);
$l23 = $t154;
__storeI64($l9 + 312, $l23);
$t155 = __loadI32($l9 + 28);
__storeI32($l9 + 308, $t155);
$t156 = __loadI32($l9 + 24);
$l10 = $t156;
__storeI32($l9 + 304, $l10);
$l21 = (int)(($l57 < -6917529027641081856));
$l55 = ($l21) ? ((__shru64($l57, 56)) & 31) : $l23;
$l21 = ($l21) ? (($l9 + 304) & 0xFFFFFFFF) : $l10;
$l23 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t157 = !__ltu64($l23, $l55);
if ($t157) { break 1; }
$l10 = ($l21 + (($l23 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t158 = ($l55 !== $l23);
if ($t158) { break 1; }
$l44 = $l55;
break 4;
} while (false);
do {
$t159 = __loadI648U($l10);
$l32 = $t159;
$t160 = __ltu64(32, $l32);
if ($t160) { break 1; }
$t161 = (((((__shru64(4294981120, $l32)) & 0xFFFFFFFF)) & 1) === 0);
if ($t161) { break 1; }
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l23 = __add64($l23, 1);
continue 2;
} while (false);
break;
}
$l44 = $l23;
break 2;
} while (false);
$t162 = ($l57 < 1);
if ($t162) { break 4; }
F61::run(($l9 + 304) & 0xFFFFFFFF);
break 4;
} while (false);
$l23 = (__ltu64($l44, $l55)) ? $l55 : $l44;
$l20 = ($l44 & 0xFFFFFFFF);
$l10 = ($l21 + $l20) & 0xFFFFFFFF;
$l32 = $l44;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t163 = ($l23 === $l32);
if ($t163) { break 1; }
$t164 = __loadI648U($l10);
$l54 = $t164;
$t165 = __ltu64(32, $l54);
if ($t165) { break 2; }
$t166 = (((((__shru64(4294981120, $l54)) & 0xFFFFFFFF)) & 1) === 0);
if ($t166) { break 2; }
$l23 = $l32;
} while (false);
$t167 = !__ltu64($l44, $l23);
if ($t167) { continue 3; }
$t168 = F1270::run(($l21 + $l20) & 0xFFFFFFFF, __sub64($l23, $l44), 1);
$l47 = $t168 | $l47;
continue 3;
} while (false);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l32 = __add64($l32, 1);
continue 1;
}
break;
}
} while (false);
F41::run(104199366, 532);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t169 = __ltu64($l46, $l49);
if ($t169) { break 2; }
} while (false);
F68::run(($l9 + 8) & 0xFFFFFFFF, $l33, $l46, $l49, 8, 208398733);
$t170 = __loadI32($l9 + 8);
$l33 = $t170;
$t171 = __loadI64($l9 + 16);
$l49 = $t171;
} while (false);
$l46 = __add64($l46, 1);
__storeI64((($l33 + $l22) & 0xFFFFFFFF), $l47);
continue 1;
}
}
}
