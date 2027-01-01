<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1669 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l9 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
do {
do {
$t0 = ($l8 >= 256);
if ($t0) { break 1; }
$l10 = 0;
do {
do {
$t1 = ($l1 !== 0);
if ($t1) { break 1; }
$l11 = 0;
break 2;
} while (false);
$t2 = __loadI64($l7 + 8);
$t3 = __loadI328U($l0 + 102);
$l11 = (int)(($t3 === 11));
$l10 = ($l11) ? $t2 : 0;
} while (false);
$l12 = ($l8 + 1) & 0xFFFFFFFF;
$l13 = ((($l9 + 96) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$t4 = __loadF64($l7 + 24);
$l14 = $t4;
$l15 = ($l5 + 216) & 0xFFFFFFFF;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l17 = $l16;
$t5 = ($l17 === $l1);
if ($t5) { break 2; }
do {
do {
do {
do {
$t6 = __loadI64($l2 + 264);
$l18 = ($l0 + (__mul32((($l17 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t7 = __loadI32($l18 + 84);
$l8 = $t7;
$t8 = !__ltu64($l8, $t6);
if ($t8) { break 1; }
$l16 = __add64($l17, 1);
$t9 = __loadI32($l2 + 256);
$l8 = ($t9 + (__mul32($l8, 3128))) & 0xFFFFFFFF;
$t10 = F1122::run($l18, $l8);
$t11 = $t10 & 1;
if ($t11) { continue 5; }
$t12 = F1628::run($l18, $l8);
$l19 = $t12;
do {
$t13 = __loadI328U($l8 + 3041);
$t14 = $t13;
if ($t14) { break 1; }
$t15 = __loadI328U($l18 + 103);
$t16 = $t15 & 4;
if ($t16) { break 1; }
$t17 = __loadF64($l18 + 16);
$l20 = $t17;
$t18 = ($l20 <= (0.0));
if ($t18) { break 1; }
$t19 = __loadF64($l18 + 24);
$l21 = $t19;
$t20 = ($l21 <= (0.0));
if ($t20) { break 1; }
$t21 = __loadF64($l8 + 2696);
$t22 = __loadF64($l8 + 2728);
$t23 = F152::run($t21, $t22);
$t24 = __loadF64($l8 + 2744);
$t25 = __loadF64($l8 + 2712);
$t26 = F152::run($t24, $t25);
$t27 = F152::run($t23, $t26);
$l22 = $t27;
do {
$t28 = __loadI328U((($l8 + 3027) & 0xFFFFFFFF));
$t29 = $t28;
if ($t29) { break 1; }
do {
$t30 = ($l22 <= (0.0));
if ($t30) { break 1; }
$t31 = __loadI328U($l18 + 102);
$t32 = (((($t31 + 4294967289) & 0xFFFFFFFF) & 255) > 3);
if ($t32) { break 2; }
} while (false);
$t33 = __loadI64((($l8 + 1792) & 0xFFFFFFFF));
$t34 = ($t33 !== 0);
if ($t34) { break 1; }
$t35 = __loadI64((($l8 + 2520) & 0xFFFFFFFF));
$l23 = $t35;
$t36 = __loadI64((($l8 + 2512) & 0xFFFFFFFF));
$t37 = (((($l23 < -6917529027641081856)) ? ((__shru64($l23, 56)) & 31) : $t36) !== 0);
if ($t37) { break 1; }
$t38 = __loadI328U($l8 + 600);
$t39 = $t38;
if ($t39) { break 1; }
$t40 = __loadI328U($l8 + 176);
$t41 = $t40;
if ($t41) { break 1; }
$t42 = __loadI328U($l8 + 1016);
$t43 = $t42;
if ($t43) { break 1; }
$t44 = __loadI64((($l8 + 2536) & 0xFFFFFFFF));
$t45 = ($t44 !== 0);
if ($t45) { break 1; }
$t46 = __loadI32($l18 + 92);
$l24 = $t46;
$t47 = ($l24 === 4294967295);
if ($t47) { break 2; }
$t48 = !__ltu64($l24, $l4);
if ($t48) { break 2; }
$t49 = __loadI64((((($l3 + (__mul32($l24, 696))) & 0xFFFFFFFF) + 512) & 0xFFFFFFFF));
$t50 = ($t49 === 0);
if ($t50) { break 2; }
} while (false);
$l25 = 0.0;
do {
$t51 = __loadI328U($l18 + 102);
$t52 = ($t51 !== 11);
if ($t52) { break 1; }
$t53 = __loadI328U($l8 + 3079);
$l25 = ($t53) ? ($l22 * (0.5)) : (0.0);
} while (false);
$t54 = __loadI64($l8 + 1792);
$l26 = $t54;
$l23 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l24 = ((__mul32((($l23 & 0xFFFFFFFF)), 40)) + 36) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t55 = ($l26 === $l23);
if ($t55) { break 2; }
$l23 = __add64($l23, 1);
$t56 = __loadI32($l8 + 1784);
$l27 = $t56;
$l28 = ($l27 + $l24) & 0xFFFFFFFF;
$l29 = ($l24 + 40) & 0xFFFFFFFF;
$l24 = $l29;
$t57 = __loadI328U($l28);
$t58 = $t57 & 1;
if ($t58) { continue 1; }
break;
}
$l24 = ((($l27 + $l29) & 0xFFFFFFFF) + 4294967220) & 0xFFFFFFFF;
$t59 = __loadF64($l24 + 16);
$t60 = __loadF64($l24 + 24);
$t61 = __loadF64($l24);
$t62 = __loadF64($l24 + 8);
$t63 = F152::run(\abs($t61), \abs($t62));
$t64 = F152::run($l25, $t59 + ($t60 + $t63));
$l25 = $t64;
continue 2;
} while (false);
break;
}
$l22 = $l25 + $l25;
__storeF64($l9 + 232, $l21 + $l22);
__storeF64($l9 + 224, $l20 + $l22);
$t65 = __loadF64($l18 + 8);
__storeF64($l9 + 216, $t65 - $l25);
$t66 = __loadF64($l18);
__storeF64($l9 + 208, $t66 - $l25);
do {
$t67 = (($l19 & 1) === 0);
if ($t67) { break 1; }
F2376::run($l7, ($l9 + 208) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
$t68 = ($l10 !== 0);
if ($t68) { break 1; }
$t69 = __loadI32($l7);
$t70 = __loadI64($l7 + 8);
$l23 = $t70;
$t71 = __loadF64($l7 + 24);
$t72 = F2377::run($t69, $l23, ($l9 + 208) & 0xFFFFFFFF, 0, $l23, $t71);
$t73 = $t72 & 1;
if ($t73) { break 2; }
break 3;
} while (false);
$l28 = 1;
$t74 = __loadI32($l7);
$l8 = $t74;
$t75 = __loadI64($l7 + 8);
$t76 = F2377::run($l8, $t75, ($l9 + 208) & 0xFFFFFFFF, 0, $l10, $l14);
$t77 = $t76 & 1;
if ($t77) { break 9; }
$t78 = __loadI64($l7 + 8);
$l23 = $t78;
$t79 = __loadF64($l7 + 24);
$t80 = F2377::run($l8, $l23, ($l9 + 208) & 0xFFFFFFFF, $l10, $l23, $t79);
$t81 = (($t80 & 1) === 0);
if ($t81) { break 2; }
} while (false);
$t82 = ($l11 === 0);
if ($t82) { break 5; }
$l23 = 0;
$l8 = $l0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t83 = ($l1 === $l23);
if ($t83) { break 4; }
$t84 = F1834::run($l8, $l2, $l3, $l4);
$l24 = $t84;
do {
$t85 = ($l17 === $l23);
if ($t85) { break 1; }
$l8 = ($l8 + 104) & 0xFFFFFFFF;
$l23 = __add64($l23, 1);
$t86 = $l24 & 1;
if ($t86) { continue 2; }
} while (false);
break;
}
$l28 = 1;
$t87 = (($l24 & 1) === 0);
if ($t87) { break 8; }
} while (false);
$l8 = $l18;
do {
do {
do {
$t88 = __loadI328U($l18 + 102);
$t89 = ($t88 + 4294967284) & 0xFFFFFFFF;
if ($t89 === 0) { break 1; } elseif ($t89 === 1) { break 2; } else { break 3; }
} while (false);
$t90 = __loadF64($l18 + 16);
__storeF64($l9 + 48, $t90);
$t91 = __loadF64($l18 + 8);
__storeF64($l9 + 40, $t91);
$t92 = __loadF64($l18);
__storeF64($l9 + 32, $t92);
$t93 = __loadF64($l18 + 24);
__storeF64($l9 + 56, $t93 + (0.5));
$l8 = ($l9 + 32) & 0xFFFFFFFF;
} while (false);
F2376::run($l7, $l8);
} while (false);
$t94 = __loadI6416U($l18 + 100);
$l23 = $t94;
$t95 = __loadI6432U($l18 + 96);
$l17 = $t95;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t96 = ($l23 === 0);
if ($t96) { break 2; }
$t97 = __loadI64($l15);
$t98 = !__ltu64($l17, $t97);
if ($t98) { break 2; }
F1087::run(($l9 + 176) & 0xFFFFFFFF, $l5, $l17);
$t99 = __loadI3216U($l9 + 206);
$l8 = $t99;
do {
do {
$t100 = __loadI328U($l7 + 48);
$t101 = ($t100 !== 1);
if ($t101) { break 1; }
$t102 = __loadI3216U($l7 + 50);
$t103 = (($t102 & 65535) !== ($l8 & 65535));
if ($t103) { break 1; }
$t104 = __loadF64($l7 + 40);
$l20 = $t104;
$t105 = __loadF64($l7 + 32);
$l25 = $t105;
break 2;
} while (false);
F141::run(($l9 + 156) & 0xFFFFFFFF, $l5, $l8);
__storeI3216($l7 + 50, $l8);
__storeI3216($l7 + 48, 1);
$t106 = __loadI3216U($l9 + 164);
$l8 = $t106;
$t107 = __loadF32($l9 + 156);
$l20 = $t107;
$t108 = F117::run($l6, $l8, $l20);
$l25 = $t108;
__storeF64($l7 + 32, $l25);
$t109 = F118::run($l6, $l8, $l20);
$l20 = $t109;
__storeF64($l7 + 40, $l20);
} while (false);
__storeF64($l9 + 24, $l25 - $l20);
$t110 = __loadF32($l9 + 188);
__storeF64($l9 + 16, $t110);
$t111 = __loadF64($l9 + 176);
__storeF64($l9 + 8, $t111 - $l25);
$t112 = __loadF32($l9 + 184);
__storeF64($l9, $t112);
F2376::run($l7, $l9);
$l17 = __add64($l17, 1);
$l23 = __add64($l23, -1);
continue 1;
}
} while (false);
$t113 = __loadI64((($l18 + 40) & 0xFFFFFFFF));
$l17 = $t113;
$t114 = ($l17 === 0);
if ($t114) { continue 5; }
$t115 = __loadI32($l18 + 32);
$l8 = $t115;
$t116 = (($l19 & 1) === 0);
if ($t116) { break 3; }
__storeI64($l13, 0);
__storeI64($l13 + 8, 0);
__storeI32($l13 + 16, 0);
__storeI64($l9 + 112, 0);
__storeI64($l9 + 104, 0);
__storeI64($l9 + 96, 0);
__storeI64($l9 + 120, -4436860832214679552);
do {
$t117 = F1669::run($l8, $l17, $l2, $l3, $l4, $l5, $l6, ($l9 + 96) & 0xFFFFFFFF, $l12);
$t118 = (($t117 & 1) === 0);
if ($t118) { break 1; }
$t119 = __loadI32($l9 + 96);
$t120 = __loadI64($l9 + 112);
F1670::run($t119, $t120);
break 5;
} while (false);
$t121 = __loadI64($l9 + 104);
$l17 = $t121;
$t122 = __loadI32($l9 + 96);
$l18 = $t122;
$l8 = $l18;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t123 = ($l17 === 0);
if ($t123) { break 2; }
$t124 = __loadI64($l8 + 24);
__storeI64($l9 + 88, $t124);
$t125 = __loadI64($l8 + 16);
__storeI64($l9 + 80, $t125);
$t126 = __loadI64($l8 + 8);
__storeI64($l9 + 72, $t126);
$t127 = __loadI64($l8);
__storeI64($l9 + 64, $t127);
F2376::run($l7, ($l9 + 64) & 0xFFFFFFFF);
$l17 = __add64($l17, -1);
$l8 = ($l8 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t128 = __loadI64($l9 + 112);
F1670::run($l18, $t128);
continue 5;
} while (false);
F48::run(1161508915, 39);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(498211994, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l28 = 1;
$t129 = F1669::run($l8, $l17, $l2, $l3, $l4, $l5, $l6, $l7, $l12);
$t130 = $t129 & 1;
if ($t130) { break 4; }
continue 2;
} while (false);
break;
}
$l28 = 1;
break 2;
} while (false);
$l28 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l9 + 240) & 0xFFFFFFFF;
return $l28;
}
}
