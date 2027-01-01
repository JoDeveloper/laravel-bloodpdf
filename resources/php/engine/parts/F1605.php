<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1605 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l11 = ($__bloodpdfEngineG0 - 384) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$t0 = __loadI32($l1 + 216);
$l12 = $t0;
$t1 = __loadI64($l1 + 152);
$l13 = $t1;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
do {
$t2 = __loadI64($l1 + 224);
$l20 = $t2;
$t3 = ($l20 === 0);
if ($t3) { break 1; }
F78::run(($l11 + 120) & 0xFFFFFFFF, 0, 0, 0, 1, $l20, 0, 208398733);
$t4 = __loadI64($l11 + 136);
$l16 = $t4;
$t5 = __loadI32($l11 + 120);
$l17 = $t5;
F78::run(($l11 + 96) & 0xFFFFFFFF, 0, 0, 0, 4, $l20, 0, 208398733);
$t6 = __loadI64($l11 + 112);
$l15 = $t6;
$t7 = __loadI32($l11 + 96);
$l14 = $t7;
F78::run(($l11 + 72) & 0xFFFFFFFF, 0, 0, 0, 8, $l20, 0, 208398733);
$t8 = __loadI32($l11 + 72);
$l18 = $t8;
$t9 = __loadI64($l11 + 88);
$l19 = $t9;
} while (false);
__storeI64($l11 + 376, $l15);
__storeI64($l11 + 368, 0);
__storeI32($l11 + 364, 0);
__storeI32($l11 + 360, $l14);
__storeI64($l11 + 352, $l19);
__storeI64($l11 + 344, 0);
__storeI32($l11 + 340, 0);
__storeI32($l11 + 336, $l18);
$l21 = 65535;
$l14 = 0;
$l15 = 0;
$l22 = 0;
$l23 = 65535;
$l24 = 65535;
$l25 = 65535;
$l26 = 65535;
$l27 = 4294967295;
$l28 = 4294967295;
$l29 = 4294967295;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t10 = ($l20 === $l15);
if ($t10) { break 2; }
$t11 = __loadI32($l12);
$l18 = ($l12 + 16) & 0xFFFFFFFF;
$t12 = __loadI64($l18);
$l19 = $t12;
$l30 = (int)(($l19 < -6917529027641081856));
$l31 = ($l12 + 8) & 0xFFFFFFFF;
$t13 = __loadI64($l31);
$t14 = F1712::run(($l30) ? $l12 : $t11, ($l30) ? ((__shru64($l19, 56)) & 31) : $t13, 0);
$l19 = $t14;
$t15 = F74::run(($l11 + 336) & 0xFFFFFFFF, 8, 208398733);
__storeI64($t15, $l19);
do {
$t16 = __loadI64($l18);
$l19 = $t16;
$t17 = __loadI64($l31);
$l18 = (int)(($l19 < -6917529027641081856));
$l19 = __add64((($l18) ? ((__shru64($l19, 56)) & 31) : $t17), -2);
$t18 = __ltu64(9, $l19);
if ($t18) { break 1; }
$t19 = __loadI32($l12);
$l18 = ($l18) ? $l12 : $t19;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t20 = ($l19 & 0xFFFFFFFF);
if ($t20 === 0) { break 1; } elseif ($t20 === 1) { break 4; } elseif ($t20 === 2) { break 3; } elseif ($t20 === 3) { break 2; } elseif ($t20 === 4) { break 7; } elseif ($t20 === 5) { break 10; } elseif ($t20 === 6) { break 10; } elseif ($t20 === 7) { break 10; } elseif ($t20 === 8) { break 10; } elseif ($t20 === 9) { break 8; } else { break 1; }
} while (false);
do {
$t21 = __loadI3216U($l18);
$l18 = $t21;
$t22 = ($l18 !== 25705);
if ($t22) { break 1; }
$l29 = $l14;
break 10;
} while (false);
$t23 = ($l18 === 25716);
if ($t23) { break 4; }
$t24 = ($l18 === 26740);
if ($t24) { break 5; }
$t25 = ($l18 !== 29300);
if ($t25) { break 9; }
$l21 = ($l15 & 0xFFFFFFFF);
break 9;
} while (false);
do {
$t26 = __loadI6432U((($l18 + 1) & 0xFFFFFFFF));
$t27 = __loadI6432U($l18);
$l19 = ($t26 << (32 & 63)) | $t27;
$t28 = ($l19 !== 7308349836258538611);
if ($t28) { break 1; }
$l27 = $l14;
break 9;
} while (false);
$t29 = ($l19 === 8315171538478069106);
if ($t29) { break 7; }
$t30 = ($l19 !== 8319100055103564899);
if ($t30) { break 8; }
$l28 = $l14;
break 8;
} while (false);
$t31 = __loadI32($l18);
$l26 = (($t31 === 1819112552)) ? (($l15 & 0xFFFFFFFF)) : $l26;
break 7;
} while (false);
$t32 = __loadI6416U($l18);
$t33 = __loadI648U((($l18 + 2) & 0xFFFFFFFF));
$l25 = ((($t32 | ($t33 << (16 & 63))) === 6906978)) ? (($l15 & 0xFFFFFFFF)) : $l25;
break 6;
} while (false);
$l24 = ($l15 & 0xFFFFFFFF);
break 5;
} while (false);
$l23 = ($l15 & 0xFFFFFFFF);
break 4;
} while (false);
$t34 = __loadI6432U((($l18 + 2) & 0xFFFFFFFF));
$t35 = __loadI6432U($l18);
$l19 = ($t34 << (32 & 63)) | $t35;
$l22 = (((int)(($l19 === 7955443181119365494))) | ((int)(($l19 === 8243105135445831522)))) | $l22;
break 3;
} while (false);
$t36 = F21::run($l18, 1056875, 11);
$t37 = $t36;
if ($t37) { break 2; }
} while (false);
$l22 = 1;
} while (false);
__storeI64($l11 + 160, 0);
__storeI64($l11 + 152, 165);
__storeI32($l11 + 148, 0);
__storeI32($l11 + 144, 1084470);
$t38 = F386::run(($l11 + 144) & 0xFFFFFFFF, $l12);
__storeI328((($l17 + $l14) & 0xFFFFFFFF), $t38 & 1);
$t39 = F381::run($l2, $l12);
$l19 = $t39;
$t40 = F74::run(($l11 + 360) & 0xFFFFFFFF, 4, 208398733);
__storeI32($t40, ((($l19 & 255) === 1)) ? (((__shru64($l19, 32)) & 0xFFFFFFFF)) : 4294967295);
$l15 = __add64($l15, 1);
$l12 = ($l12 + 24) & 0xFFFFFFFF;
$l14 = ($l14 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
do {
$l2 = (int)(($l13 === 0));
$t41 = $l2;
if ($t41) { break 1; }
$l34 = 0;
$l35 = 0;
$t42 = (($l7 & 1) === 0);
if ($t42) { break 1; }
$t43 = F270::run($l13, 4, 208398733);
$l35 = ($t43 & 0xFFFFFFFF);
$l34 = $l13;
} while (false);
do {
$t44 = $l2;
if ($t44) { break 1; }
$t45 = (($l8 & 1) === 0);
if ($t45) { break 1; }
$t46 = F270::run($l13, 4, 208398733);
$l32 = ($t46 & 0xFFFFFFFF);
$l33 = $l13;
} while (false);
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
do {
$t47 = $l2;
if ($t47) { break 1; }
$l38 = 0;
$l39 = 0;
$t48 = (($l9 & 1) === 0);
if ($t48) { break 1; }
$t49 = F295::run($l13, 4, 208398733);
$l39 = ($t49 & 0xFFFFFFFF);
do {
$l12 = ((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t50 = ($l12 === 0);
if ($t50) { break 1; }
__fill($__bloodpdfEngineM, $l39, 255, $l12);
} while (false);
$l38 = $l13;
} while (false);
do {
do {
$t51 = ($l2 === 0);
if ($t51) { break 1; }
$l40 = 0;
break 2;
} while (false);
$l40 = 0;
$t52 = (($l10 & 1) === 0);
if ($t52) { break 1; }
$t53 = F270::run($l13, 4, 208398733);
$l36 = ($t53 & 0xFFFFFFFF);
$t54 = F270::run($l13, 4, 208398733);
$l40 = ($t54 & 0xFFFFFFFF);
$l37 = $l13;
} while (false);
do {
do {
$l41 = (($l7 | $l8) | $l9) & 1;
$t55 = $l41;
if ($t55) { break 1; }
$t56 = (($l10 & 1) === 0);
if ($t56) { break 2; }
} while (false);
__storeI64($l11 + 328, 0);
__storeI64($l11 + 320, 0);
__storeI64($l11 + 312, 0);
__storeI64($l11 + 288, 0);
__storeI64($l11 + 296, 0);
__storeI64($l11 + 304, 0);
__storeI64($l11 + 264, 0);
__storeI64($l11 + 272, 0);
__storeI64($l11 + 280, 0);
$l42 = $l21 & 65535;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l15 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = ($l15 & 0xFFFFFFFF);
$l18 = ($l12 + 4294967295) & 0xFFFFFFFF;
$l14 = ((__mul32($l12, 28)) + 4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t57 = ($l13 !== $l15);
if ($t57) { break 1; }
do {
$t58 = __loadI64($l11 + 280);
$t59 = ($t58 === 0);
if ($t59) { break 1; }
F85::run($l44);
} while (false);
do {
$t60 = __loadI64($l11 + 304);
$t61 = ($t60 === 0);
if ($t61) { break 1; }
F85::run($l43);
} while (false);
$t62 = __loadI64($l11 + 328);
$t63 = ($t62 === 0);
if ($t63) { break 8; }
$t64 = __loadI6432U($l11 + 312);
F85::run($t64);
break 8;
} while (false);
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l15 = __add64($l15, 1);
$t65 = __loadI32($l1 + 144);
$l30 = $t65;
$l12 = ($l30 + $l14) & 0xFFFFFFFF;
$l14 = ($l14 + 28) & 0xFFFFFFFF;
$t66 = __loadI32($l12);
$l12 = $t66;
$t67 = ($l12 === 4294967295);
if ($t67) { continue 1; }
break;
}
do {
$t68 = ($l47 === 0);
if ($t68) { break 1; }
__storeI64($l11 + 320, 0);
} while (false);
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t69 = ($l12 === 4294967295);
if ($t69) { break 2; }
$t70 = !__ltu64($l12, $l13);
if ($t70) { break 3; }
do {
$l14 = ($l30 + (__mul32($l12, 28))) & 0xFFFFFFFF;
$t71 = __loadI328U((($l14 + 26) & 0xFFFFFFFF));
$t72 = ($t71 !== 1);
if ($t72) { break 1; }
$t73 = F74::run(($l11 + 312) & 0xFFFFFFFF, 4, 208398733);
__storeI32($t73, $l12);
} while (false);
$t74 = __loadI32((($l14 + 8) & 0xFFFFFFFF));
$l12 = $t74;
continue 1;
}
} while (false);
$t75 = __loadI64($l11 + 320);
$l47 = $t75;
$l48 = ($l47 & 0xFFFFFFFF);
$t76 = ($l48 === 0);
if ($t76) { continue 4; }
$l49 = (($l5 === $l18)) ? $l6 : 0;
$l21 = (($l3 === $l18)) ? $l4 : 0;
do {
do {
do {
do {
do {
do {
do {
do {
$t77 = ($l41 === 0);
if ($t77) { break 1; }
$l12 = ($l21 + $l48) & 0xFFFFFFFF;
$l50 = ($l12 + $l49) & 0xFFFFFFFF;
$l51 = (int)(($l50 < $l12));
$l52 = (int)(($l12 < $l21));
$l31 = 4294967295;
$l18 = 0;
$t78 = __loadI32($l11 + 312);
$l14 = $t78;
$l19 = $l47;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t79 = ($l19 === 0);
if ($t79) { break 2; }
$t80 = __loadI32($l14);
$l12 = $t80;
$l53 = $l12;
do {
$t81 = (($l7 & 1) === 0);
if ($t81) { break 1; }
$l54 = ($l21 + $l18) & 0xFFFFFFFF;
$t82 = ($l54 < $l21);
if ($t82) { break 10; }
$l54 = ($l54 + 1) & 0xFFFFFFFF;
$t83 = ($l54 === 0);
if ($t83) { break 9; }
$t84 = !__ltu64($l53, $l34);
if ($t84) { break 8; }
__storeI32((($l35 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l54);
} while (false);
do {
$t85 = (($l8 & 1) === 0);
if ($t85) { break 1; }
$t86 = $l52;
if ($t86) { break 7; }
$t87 = $l51;
if ($t87) { break 6; }
$t88 = !__ltu64($l53, $l33);
if ($t88) { break 5; }
__storeI32((($l32 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l50);
} while (false);
do {
$t89 = (($l9 & 1) === 0);
if ($t89) { break 1; }
$t90 = !__ltu64($l53, $l38);
if ($t90) { break 4; }
__storeI32((($l39 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l31);
} while (false);
$l19 = __add64($l19, -1);
$l14 = ($l14 + 4) & 0xFFFFFFFF;
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l31 = $l12;
continue 1;
}
} while (false);
$t91 = (($l10 & 1) === 0);
if ($t91) { continue 11; }
do {
do {
do {
$t92 = ($l48 !== 1);
if ($t92) { break 1; }
$t93 = ($l47 === 0);
if ($t93) { break 3; }
$t94 = __loadI32($l11 + 312);
$l31 = $t94;
$t95 = __loadI32($l31);
$l12 = $t95;
$t96 = !__ltu64($l12, $l37);
if ($t96) { break 2; }
$l12 = ($l12 << (2 & 31)) & 0xFFFFFFFF;
__storeI32((($l36 + $l12) & 0xFFFFFFFF), 1);
__storeI32((($l40 + $l12) & 0xFFFFFFFF), 1);
break 13;
} while (false);
do {
$t97 = ($l46 === 0);
if ($t97) { break 1; }
__storeI64($l11 + 296, 0);
} while (false);
do {
$t98 = ($l45 === 0);
if ($t98) { break 1; }
__storeI64($l11 + 272, 0);
} while (false);
$l46 = 0;
$t99 = __loadI32($l11 + 312);
$l31 = $t99;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t100 = ($l46 === $l47);
if ($t100) { break 1; }
$t101 = __loadI32((($l31 + (((($l46 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l54 = $t101;
$l45 = $l54;
$t102 = !__ltu64($l45, $l13);
if ($t102) { break 2; }
$l46 = __add64($l46, 1);
$t103 = __loadI3216U((((($l30 + (__mul32($l54, 28))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$l18 = $t103;
$l19 = 0;
$l14 = 0;
$t104 = __loadI32($l11 + 288);
$l12 = $t104;
$t105 = __loadI64($l11 + 296);
$l53 = $t105;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t106 = ($l53 === $l19);
if ($t106) { break 2; }
do {
$t107 = __loadI3216U($l12);
$t108 = ($t107 === ($l18 & 65535));
if ($t108) { break 1; }
$l12 = ($l12 + 2) & 0xFFFFFFFF;
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l19 = __add64($l19, 1);
continue 2;
} while (false);
break;
}
$t109 = __loadI64($l11 + 272);
$t110 = __ltu64($l19, $t109);
if ($t110) { break 7; }
F48::run(104199366, 412);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t111 = F74::run(($l11 + 288) & 0xFFFFFFFF, 2, 208398733);
__storeI3216($t111, $l18);
$l12 = 1;
$t112 = F74::run(($l11 + 264) & 0xFFFFFFFF, 4, 208398733);
__storeI32($t112, 1);
$t113 = !__ltu64($l45, $l37);
if ($t113) { break 20; }
break 7;
} while (false);
$l53 = 0;
$t114 = __loadI32($l11 + 264);
$l44 = $t114;
$t115 = __loadI64($l11 + 272);
$l45 = $t115;
$t116 = __loadI32($l11 + 288);
$l43 = $t116;
$t117 = __loadI64($l11 + 296);
$l46 = $t117;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t118 = ($l53 === $l47);
if ($t118) { break 21; }
$t119 = __loadI32((($l31 + (((($l53 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l54 = $t119;
$l55 = $l54;
$t120 = !__ltu64($l55, $l13);
if ($t120) { break 3; }
$l53 = __add64($l53, 1);
$l19 = 0;
$l14 = 0;
$t121 = __loadI3216U((((($l30 + (__mul32($l54, 28))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$l18 = $t121 & 65535;
$l12 = $l43;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t122 = ($l46 === $l19);
if ($t122) { continue 2; }
do {
$t123 = __loadI3216U($l12);
$t124 = ($t123 !== $l18);
if ($t124) { break 1; }
$t125 = !__ltu64($l19, $l45);
if ($t125) { break 6; }
$t126 = !__ltu64($l55, $l37);
if ($t126) { break 7; }
$t127 = __loadI32((($l44 + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
__storeI32((($l40 + (($l54 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $t127);
continue 3;
} while (false);
$l12 = ($l12 + 2) & 0xFFFFFFFF;
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l19 = __add64($l19, 1);
continue 1;
}
break;
}
} while (false);
F48::run(104199366, 381);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(104199366, 449);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(104199366, 469);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(104199366, 465);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t128 = __loadI32($l11 + 264);
$l14 = ($t128 + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t129 = __loadI32($l14);
$l12 = ($t129 + 1) & 0xFFFFFFFF;
$t130 = ($l12 === 0);
if ($t130) { break 3; }
__storeI32($l14, $l12);
$t131 = __ltu64($l45, $l37);
if ($t131) { break 1; }
F48::run(104199366, 422);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32((($l36 + (($l54 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l12);
continue 1;
}
} while (false);
F45::run(104199366, 411);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(104199366, 354);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(104199366, 350);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(104199366, 331);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(104199366, 319);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(104199366, 323);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(104199366, 324);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(104199366, 306);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(104199366, 310);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(104199366, 311);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(104199366, 240);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(104199366, 434);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t132 = (($l21 | $l49) === 0);
if ($t132) { continue 1; }
$l19 = $l47;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t133 = ($l19 === 0);
if ($t133) { continue 2; }
do {
$t134 = __loadI32($l31);
$l12 = $t134;
$l53 = $l12;
$t135 = !__ltu64($l53, $l13);
if ($t135) { break 1; }
do {
$t136 = __loadI3216U((((($l30 + (__mul32($l12, 28))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$t137 = ($t136 !== $l42);
if ($t137) { break 1; }
$t138 = !__ltu64($l53, $l37);
if ($t138) { break 5; }
$l14 = ($l12 << (2 & 31)) & 0xFFFFFFFF;
$l18 = ($l36 + $l14) & 0xFFFFFFFF;
$t139 = __loadI32($l18);
$l12 = $t139;
$l54 = ($l12 + $l21) & 0xFFFFFFFF;
$t140 = ($l54 < $l12);
if ($t140) { break 6; }
__storeI32($l18, $l54);
$l18 = ($l40 + $l14) & 0xFFFFFFFF;
$t141 = __loadI32($l18);
$l14 = $t141;
$l12 = ($l14 + $l21) & 0xFFFFFFFF;
$t142 = ($l12 < $l14);
if ($t142) { break 7; }
$l14 = ($l12 + $l49) & 0xFFFFFFFF;
$t143 = ($l14 < $l12);
if ($t143) { break 8; }
__storeI32($l18, $l14);
} while (false);
$l19 = __add64($l19, -1);
$l31 = ($l31 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
break;
}
F48::run(104199366, 494);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(104199366, 506);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(104199366, 505);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(104199366, 515);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(104199366, 514);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = 0;
$l12 = 0;
$l14 = 0;
$l19 = 0;
do {
$t144 = $l2;
if ($t144) { break 1; }
F78::run(($l11 + 48) & 0xFFFFFFFF, 0, 0, 0, 8, $l13, 0, 208398733);
$t145 = __loadI32($l11 + 48);
$l14 = $t145;
$t146 = __loadI64($l11 + 64);
$l19 = $t146;
} while (false);
__storeI64($l11 + 256, $l19);
__storeI64($l11 + 248, 0);
__storeI32($l11 + 244, 0);
__storeI32($l11 + 240, $l14);
do {
$t147 = $l2;
if ($t147) { break 1; }
F78::run(($l11 + 24) & 0xFFFFFFFF, 0, 0, 0, 8, $l13, 0, 208398733);
$t148 = __loadI32($l11 + 24);
$l12 = $t148;
$t149 = __loadI64($l11 + 40);
$l15 = $t149;
} while (false);
__storeI64($l11 + 232, $l15);
$l45 = 0;
__storeI64($l11 + 224, 0);
__storeI32($l11 + 220, 0);
__storeI32($l11 + 216, $l12);
$l2 = ($l1 + 192) & 0xFFFFFFFF;
$t150 = __loadI32($l11 + 336);
$l31 = $t150;
$t151 = __loadI64($l11 + 344);
$l56 = $t151;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t152 = ($l45 !== $l13);
if ($t152) { break 1; }
do {
$t153 = __loadI64($l11 + 352);
$t154 = ($t153 === 0);
if ($t154) { break 1; }
F85::run($l31);
} while (false);
__storeI3216($l0 + 234, $l23);
__storeI3216($l0 + 232, $l24);
__storeI3216($l0 + 230, $l25);
__storeI3216($l0 + 228, $l26);
__storeI32($l0 + 224, $l27);
__storeI32($l0 + 220, $l28);
__storeI32($l0 + 216, $l29);
__storeI64($l0 + 112, $l37);
__storeI64($l0 + 104, $l37);
__storeI32($l0 + 100, 0);
__storeI32($l0 + 96, $l40);
__storeI64($l0 + 88, $l37);
__storeI64($l0 + 80, $l37);
__storeI32($l0 + 76, 0);
__storeI32($l0 + 72, $l36);
__storeI64($l0 + 64, $l38);
__storeI64($l0 + 56, $l38);
__storeI32($l0 + 52, 0);
__storeI32($l0 + 48, $l39);
__storeI64($l0 + 40, $l33);
__storeI64($l0 + 32, $l33);
__storeI32($l0 + 28, 0);
__storeI32($l0 + 24, $l32);
__storeI64($l0 + 16, $l34);
__storeI64($l0 + 8, $l34);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l35);
__storeI328($l0 + 236, $l22 & 1);
__storeI64($l0 + 136, $l16);
__storeI64($l0 + 128, $l20);
__storeI32($l0 + 124, 0);
__storeI32($l0 + 120, $l17);
$t155 = __loadI64($l11 + 360);
__storeI64($l0 + 144, $t155);
$t156 = __loadI64($l11 + 368);
__storeI64($l0 + 152, $t156);
$t157 = __loadI64($l11 + 376);
__storeI64($l0 + 160, $t157);
$t158 = __loadI64($l11 + 240);
__storeI64($l0 + 168, $t158);
$t159 = __loadI64($l11 + 248);
__storeI64($l0 + 176, $t159);
$t160 = __loadI64($l11 + 256);
__storeI64($l0 + 184, $t160);
$t161 = __loadI64($l11 + 216);
__storeI64($l0 + 192, $t161);
$t162 = __loadI64($l11 + 224);
__storeI64($l0 + 200, $t162);
$t163 = __loadI64($l11 + 232);
__storeI64($l0 + 208, $t163);
$__bloodpdfEngineG0 = ($l11 + 384) & 0xFFFFFFFF;
return;
} while (false);
$t164 = __loadI32($l1 + 144);
$l30 = ($l45 & 0xFFFFFFFF);
$l12 = ($t164 + (__mul32($l30, 28))) & 0xFFFFFFFF;
$t165 = __loadI328U($l12 + 26);
$l14 = $t165;
$t166 = __loadI3216U($l12 + 24);
$l18 = $t166;
$l55 = 0;
$l15 = 0;
do {
do {
do {
do {
$t167 = __loadI32($l12);
$l12 = $t167;
$t168 = ($l12 === 4294967295);
if ($t168) { break 1; }
$l15 = -1;
$l19 = $l12;
$t169 = !__ltu64($l19, $l45);
if ($t169) { break 1; }
$t170 = __loadI64($l11 + 224);
$t171 = !__ltu64($l19, $t170);
if ($t171) { break 3; }
$t172 = __loadI64($l11 + 248);
$t173 = !__ltu64($l19, $t172);
if ($t173) { break 2; }
$t174 = __loadI32($l11 + 240);
$l12 = ($l12 << (3 & 31)) & 0xFFFFFFFF;
$t175 = __loadI64((($t174 + $l12) & 0xFFFFFFFF));
$t176 = __loadI32($l11 + 216);
$t177 = __loadI64((($t176 + $l12) & 0xFFFFFFFF));
$l15 = $t175 | $t177;
} while (false);
$t178 = F74::run(($l11 + 216) & 0xFFFFFFFF, 8, 208398733);
__storeI64($t178, $l15);
$t179 = (($l14 & 255) !== 1);
if ($t179) { break 3; }
$l55 = 0;
do {
do {
$l15 = $l18;
$t180 = !__ltu64($l15, $l20);
if ($t180) { break 1; }
$t181 = !__ltu64($l15, $l56);
if ($t181) { break 2; }
$t182 = __loadI64((($l31 + (($l18 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l55 = $t182;
} while (false);
F1568::run(($l11 + 192) & 0xFFFFFFFF, $l1, $l30, $l28);
$t183 = __loadI328U($l11 + 192);
$t184 = ($t183 !== 1);
if ($t184) { break 4; }
do {
$t185 = __loadI64($l11 + 200);
$l19 = $t185;
$t186 = __loadI64($l11 + 208);
$l15 = $t186;
$t187 = __ltu64($l15, $l19);
if ($t187) { break 1; }
$t188 = __loadI64($l1 + 208);
$l53 = $t188;
$t189 = __loadI64($l1 + 200);
$t190 = __ltu64(((($l53 < -6917529027641081856)) ? ((__shru64($l53, 56)) & 31) : $t189), $l15);
if ($t190) { break 1; }
F524::run($l11, $l2, $l19, $l15, 0, 208398733);
$t191 = __loadI64($l11 + 16);
$l57 = $t191;
__storeI64($l11 + 184, $l57);
$t192 = __loadI64($l11 + 8);
$l15 = $t192;
__storeI64($l11 + 176, $l15);
$t193 = __loadI32($l11 + 4);
__storeI32($l11 + 172, $t193);
$t194 = __loadI32($l11);
$l12 = $t194;
__storeI32($l11 + 168, $l12);
$l14 = (int)(($l57 < -6917529027641081856));
$l46 = ($l14) ? ((__shru64($l57, 56)) & 31) : $l15;
$l14 = ($l14) ? (($l11 + 168) & 0xFFFFFFFF) : $l12;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t195 = !__ltu64($l15, $l46);
if ($t195) { break 1; }
$l12 = ($l14 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t196 = ($l46 !== $l15);
if ($t196) { break 1; }
$l47 = $l46;
break 4;
} while (false);
do {
$t197 = __loadI648U($l12);
$l19 = $t197;
$t198 = __ltu64(32, $l19);
if ($t198) { break 1; }
$t199 = (((((__shru64(4294981120, $l19)) & 0xFFFFFFFF)) & 1) === 0);
if ($t199) { break 1; }
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l15 = __add64($l15, 1);
continue 2;
} while (false);
break;
}
$l47 = $l15;
break 2;
} while (false);
$t200 = ($l57 < 1);
if ($t200) { break 7; }
F64::run(($l11 + 168) & 0xFFFFFFFF);
break 7;
} while (false);
$l15 = (__ltu64($l47, $l46)) ? $l46 : $l47;
$l18 = ($l47 & 0xFFFFFFFF);
$l12 = ($l14 + $l18) & 0xFFFFFFFF;
$l19 = $l47;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t201 = ($l15 === $l19);
if ($t201) { break 1; }
$t202 = __loadI648U($l12);
$l53 = $t202;
$t203 = __ltu64(32, $l53);
if ($t203) { break 2; }
$t204 = (((((__shru64(4294981120, $l53)) & 0xFFFFFFFF)) & 1) === 0);
if ($t204) { break 2; }
$l15 = $l19;
} while (false);
$t205 = !__ltu64($l47, $l15);
if ($t205) { continue 3; }
$t206 = F1712::run(($l14 + $l18) & 0xFFFFFFFF, __sub64($l15, $l47), 1);
$l55 = $t206 | $l55;
continue 3;
} while (false);
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l19 = __add64($l19, 1);
continue 1;
}
break;
}
} while (false);
F48::run(104199366, 601);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(104199366, 588);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(104199366, 563);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(104199366, 559);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l45 = __add64($l45, 1);
$t207 = F74::run(($l11 + 240) & 0xFFFFFFFF, 8, 208398733);
__storeI64($t207, $l55);
continue 1;
}
}
}
