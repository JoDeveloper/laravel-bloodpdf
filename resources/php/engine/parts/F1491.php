<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1491 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0.0;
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
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l11 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$t0 = __loadF64($l4 + 24);
$l12 = $t0;
do {
do {
do {
do {
do {
$t1 = __loadI328U($l3 + 48);
$t2 = $t1;
if ($t2) { break 1; }
$t3 = __loadI328U($l3 + 49);
$t4 = (($t3 & 1) === 0);
if ($t4) { break 2; }
} while (false);
$l13 = \unpack('q', \pack('e', $l12))[1];
break 2;
} while (false);
$t5 = __loadI32($l3 + 40);
$l14 = $t5;
F814::run(($l11 + 8) & 0xFFFFFFFF, ($l1 + 1472) & 0xFFFFFFFF, $l14);
$t6 = __loadI64($l11 + 24);
$l13 = $t6;
__storeI64($l11 + 48, $l13);
$t7 = __loadI64($l11 + 16);
__storeI64($l11 + 40, $t7);
$t8 = __loadI64($l11 + 8);
__storeI64($l11 + 32, $t8);
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t9 = __loadI64($l1 + 1624);
$l15 = $t9;
$t10 = !__ltu64($l14, $l15);
if ($t10) { break 1; }
$t11 = __loadI32($l1 + 1616);
$l16 = $t11;
$l17 = ($l16 + (__mul32($l14, 28))) & 0xFFFFFFFF;
$t12 = __loadI328U((($l17 + 27) & 0xFFFFFFFF));
$t13 = F1119::run(($l11 + 32) & 0xFFFFFFFF, $t12);
$l18 = $t13;
do {
$t14 = ($l13 < 1);
if ($t14) { break 1; }
F64::run(($l11 + 32) & 0xFFFFFFFF);
} while (false);
$l19 = 0;
$l13 = 0;
$t15 = $l18 & 1;
if ($t15) { break 11; }
$t16 = __loadI64($l1 + 264);
$l20 = $t16;
$t17 = __loadI32($l3 + 44);
$l18 = $t17;
$l21 = $l18;
$t18 = !__ltu64($l21, $l20);
if ($t18) { break 2; }
$l19 = 0;
$l13 = 0;
$t19 = __loadI32($l1 + 256);
$l22 = $t19;
$l23 = ($l22 + (__mul32($l18, 3128))) & 0xFFFFFFFF;
$t20 = __loadI328U((($l23 + 1488) & 0xFFFFFFFF));
$t21 = $t20;
if ($t21) { break 11; }
$t22 = __loadI64($l1 + 2136);
$t23 = __loadI32($l4 + 88);
$l3 = $t23;
$t24 = !__ltu64($l3, $t22);
if ($t24) { break 3; }
$t25 = __loadI32($l1 + 2128);
$l3 = ($t25 + (__mul32($l3, 96))) & 0xFFFFFFFF;
$t26 = __loadF64($l3 + 32);
$l24 = $t26;
$t27 = __loadF64($l3 + 48);
$l25 = $t27;
$t28 = __loadF64($l3 + 64);
$l26 = $t28;
$t29 = __loadF64($l3 + 80);
$l27 = $t29;
$l28 = (($l24 + $l25) + $l26) + $l27;
$t30 = (((int)(($l12 > ($l6 + (0.01))))) === 0);
if ($t30) { break 9; }
$t31 = __loadI328U($l23 + 336);
$t32 = $t31;
if ($t32) { break 9; }
$t33 = __loadF64($l3 + 16);
$l29 = $t33;
$t34 = __loadF64($l3);
$l30 = $t34;
$t35 = __loadI328U($l4 + 102);
$l31 = $t35;
$t36 = ($l31 === 5);
if ($t36) { break 6; }
$l3 = ($l17 + 4) & 0xFFFFFFFF;
$l32 = ($l20 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t37 = __loadI32($l3);
$l3 = $t37;
$t38 = ($l3 === 4294967295);
if ($t38) { break 7; }
$l13 = $l3;
$t39 = !__ltu64($l13, $l15);
if ($t39) { break 5; }
do {
$l17 = ($l16 + (__mul32($l3, 28))) & 0xFFFFFFFF;
$t40 = __loadI328U((($l17 + 26) & 0xFFFFFFFF));
$t41 = ($t40 !== 1);
if ($t41) { break 1; }
$l33 = 0;
do {
$t42 = __loadI64($l1 + 1424);
$t43 = !__ltu64($l13, $t42);
if ($t43) { break 1; }
$t44 = __loadI32($l1 + 1416);
$t45 = __loadI32((($t44 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l33 = $t45;
} while (false);
$t46 = ($l33 >= $l32);
if ($t46) { break 7; }
$l3 = ($l22 + (__mul32($l33, 3128))) & 0xFFFFFFFF;
$t47 = __loadI328U($l3 + 3035);
$t48 = ($t47 === 20);
if ($t48) { break 1; }
$t49 = __loadI328U($l3 + 3036);
$t50 = (($t49 & 6) === 2);
if ($t50) { break 1; }
$t51 = F1474::run($l3);
$t52 = $t51 & 1;
if ($t52) { break 9; }
} while (false);
$l3 = ($l17 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(286511853, 22);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(286511853, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(286511853, 52);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1079181287, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1079181287, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = __add64($l9, 1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = __add64($l13, -1);
$t53 = ($l13 === 0);
if ($t53) { break 3; }
$t54 = __loadI64($l8);
$l19 = $t54;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$t55 = ($l19 === $l7);
if ($t55) { continue 1; }
break;
}
} while (false);
$l19 = 0;
$l13 = 0;
break 4;
} while (false);
$t56 = F152::run($l28, ($l6 - $l30) - $l29);
$l29 = $t56;
do {
do {
do {
do {
do {
do {
$t57 = ($l31 !== 4);
if ($t57) { break 1; }
$t58 = __loadI32($l4 + 84);
$l3 = $t58;
$t59 = !__ltu64($l3, $l20);
if ($t59) { break 2; }
do {
$l17 = ($l22 + (__mul32($l3, 3128))) & 0xFFFFFFFF;
$t60 = __loadI328U($l17 + 3070);
$l16 = $t60;
$t61 = ($l16 > 1);
if ($t61) { break 1; }
$t62 = __loadI328U($l17 + 3071);
$t63 = $t62;
if ($t63) { break 8; }
} while (false);
$l29 = $l29 - $l28;
$l33 = ($l1 + 2000) & 0xFFFFFFFF;
$l10 = ($l20 & 0xFFFFFFFF);
$t64 = __loadI64($l4 + 40);
$l19 = $t64;
$l13 = 0;
$l2 = (int)(($l16 < 2));
$l5 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = __mul32((($l13 & 0xFFFFFFFF)), 104);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t65 = ($l19 === $l13);
if ($t65) { break 2; }
$t66 = __loadI32($l4 + 32);
$l14 = ($t66 + $l8) & 0xFFFFFFFF;
$t67 = __loadI32((($l14 + 84) & 0xFFFFFFFF));
$l3 = $t67;
$t68 = ($l3 >= $l10);
if ($t68) { break 6; }
$l3 = ($l22 + (__mul32($l3, 3128))) & 0xFFFFFFFF;
do {
$t69 = $l2;
if ($t69) { break 1; }
$t70 = __loadI328U((($l3 + 2040) & 0xFFFFFFFF));
$l14 = $t70;
$t71 = ($l14 === 2);
if ($t71) { break 10; }
do {
$t72 = ($l14 !== 3);
if ($t72) { break 1; }
$t73 = __loadF64((($l3 + 2032) & 0xFFFFFFFF));
$t74 = ($t73 != (0.0));
if ($t74) { break 11; }
} while (false);
do {
$t75 = ($l14 !== 1);
if ($t75) { break 1; }
$t76 = __loadF64($l3 + 2024);
$t77 = ($t76 == (0.0));
if ($t77) { break 11; }
} while (false);
$l13 = __add64($l13, 1);
$l8 = ($l8 + 104) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t78 = __loadI32((($l14 + 88) & 0xFFFFFFFF));
F111::run(($l11 + 72) & 0xFFFFFFFF, $t78, $l33);
$t79 = __loadF64($l14 + 24);
$t80 = __loadF64($l11 + 72);
$t81 = __loadF64($l11 + 88);
$l30 = ($t79 + $t80) + $t81;
do {
do {
do {
$t82 = __loadI328U($l17 + 3073);
$t83 = __loadI328U($l3 + 3074);
$t84 = F604::run($t82, $t83);
$t85 = (($t84 & 255) + 4294967293) & 0xFFFFFFFF;
if ($t85 === 0) { break 1; } elseif ($t85 === 1) { break 3; } elseif ($t85 === 2) { break 1; } elseif ($t85 === 3) { break 2; } else { break 3; }
} while (false);
$l30 = $l29;
break 2;
} while (false);
$l30 = ($l29 + $l30) * (0.5);
} while (false);
$l13 = __add64($l13, 1);
$t86 = F152::run($l5, $l30);
$l5 = $t86;
continue 2;
} while (false);
break;
}
$t87 = ($l16 > 1);
if ($t87) { break 7; }
$t88 = F157::run($l12, $l28 + $l5);
$l12 = $t88;
break 7;
} while (false);
$t89 = ($l31 !== 5);
if ($t89) { break 6; }
$t90 = __loadI328U($l23 + 3077);
$t91 = $t90;
if ($t91) { break 6; }
$t92 = __loadI328U($l23 + 3078);
$t93 = $t92;
if ($t93) { break 6; }
$t94 = __loadI32($l1 + 3572);
$l3 = $t94;
$t95 = ($l3 > 2);
if ($t95) { break 6; }
$t96 = __loadF64($l4 + 16);
$l12 = $t96;
F1497::run(($l11 + 232) & 0xFFFFFFFF, $l1);
__storeI32($l1 + 3572, ($l3 + 1) & 0xFFFFFFFF);
__storeI64($l1 + 3512, 0);
$t97 = __loadI32($l1 + 3580);
$l4 = $t97;
__storeI32($l1 + 3580, $l14);
$t98 = __loadI64($l1 + 1904);
__storeI64($l11 + 224, $t98);
$t99 = __loadI64($l1 + 1880);
__storeI64($l11 + 216, $t99);
$t100 = __loadI64($l1 + 1856);
__storeI64($l11 + 208, $t100);
$t101 = __loadI64($l1 + 1832);
__storeI64($l11 + 200, $t101);
$t102 = __loadI64($l1 + 1984);
__storeI64($l11 + 192, $t102);
$t103 = __loadI64($l1 + 1976);
__storeI64($l11 + 184, $t103);
$t104 = __loadI64($l1 + 1968);
__storeI64($l11 + 176, $t104);
$t105 = __loadI64($l1 + 3088);
$l13 = $t105;
__storeF64($l11 + 64, $l29);
__storeI64($l11 + 56, 1);
F515::run(($l11 + 72) & 0xFFFFFFFF, $l1, $l2, $l14, $l5, $l6, $l10, 1, $l12, ($l11 + 56) & 0xFFFFFFFF);
$t106 = __loadI32($l1 + 3572);
$l3 = $t106;
$l8 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t107 = ($l8 > $l3);
if ($t107) { break 3; }
__storeI32($l1 + 3580, $l4);
__storeI32($l1 + 3572, $l8);
$t108 = __loadI32($l11 + 160);
$l3 = $t108;
$t109 = __loadI32($l11 + 104);
$t110 = __loadI64($l11 + 112);
$t111 = __loadI64($l11 + 120);
F476::run($t109, $t110, $t111);
$t112 = __loadI64($l1 + 2136);
$t113 = !__ltu64($l3, $t112);
if ($t113) { break 4; }
$t114 = __loadI32($l1 + 2128);
$l3 = ($t114 + (__mul32($l3, 96))) & 0xFFFFFFFF;
$t115 = __loadF64($l3 + 80);
$l12 = $t115;
$t116 = __loadF64($l3 + 48);
$l5 = $t116;
F956::run($l1, ($l11 + 232) & 0xFFFFFFFF);
$t117 = __loadI64($l11 + 256);
F172::run(($l1 + 3176) & 0xFFFFFFFF, $t117);
$t118 = __loadI64($l11 + 264);
F172::run(($l1 + 3200) & 0xFFFFFFFF, $t118);
$t119 = __loadI64($l11 + 272);
F475::run(($l1 + 3152) & 0xFFFFFFFF, $t119);
$t120 = __loadI64($l11 + 280);
F470::run(($l1 + 3440) & 0xFFFFFFFF, $t120);
$t121 = __loadI64($l11 + 288);
$l19 = $t121;
$t122 = __loadI32($l11 + 232);
$t123 = __loadI64($l11 + 240);
$t124 = __loadI64($l11 + 248);
F1498::run($t122, $t123, $t124);
F1090::run(($l1 + 3464) & 0xFFFFFFFF, $l19);
F461::run(($l1 + 3080) & 0xFFFFFFFF, $l13);
F460::run(($l1 + 1752) & 0xFFFFFFFF, ($l11 + 176) & 0xFFFFFFFF);
$t125 = __loadF64($l1 + 3512);
$l12 = $l12 + ($l5 + $t125);
$t126 = __loadI64($l1 + 264);
$l20 = $t126;
break 6;
} while (false);
F48::run(323352079, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(323352079, 64);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(280633038, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(280633038, 54);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = 0.0;
} while (false);
$t127 = !__ltu64($l21, $l20);
if ($t127) { break 3; }
$t128 = __loadI32($l1 + 256);
$t129 = F1066::run(($t128 + (__mul32($l18, 3128))) & 0xFFFFFFFF, $l12 - $l28, $l6, $l24, $l25, $l26, $l27);
$l13 = \unpack('q', \pack('e', ($l28 + $t129)))[1];
} while (false);
$l19 = 1;
} while (false);
__storeI64($l0, $l19);
__storeI64($l0 + 8, $l13);
$__bloodpdfEngineG0 = ($l11 + 320) & 0xFFFFFFFF;
return;
} while (false);
F48::run(286511853, 167);
throw new \RuntimeException('wasm trap: unreachable');
}
}
