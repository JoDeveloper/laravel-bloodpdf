<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F716 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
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
$l52 = 0.0;
$l53 = 0;
$l54 = 0;
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0;
$l64 = 0;
$l65 = 0;
$l66 = 0;
$l67 = 0;
$l68 = 0;
$l69 = 0;
$l70 = 0;
$l71 = 0;
$l72 = 0;
$l73 = 0;
$l74 = 0;
$l75 = 0;
$l76 = 0;
$l77 = 0;
$l78 = 0;
$l79 = 0;
$l80 = 0;
$l81 = 0;
$l82 = 0;
$l83 = 0;
$l84 = 0;
$l85 = 0;
$l86 = 0;
$l87 = 0;
$l88 = 0;
$l89 = 0;
$l90 = 0;
$l91 = 0;
$l92 = 0;
$l93 = 0;
$l94 = 0;
$l95 = 0;
$l96 = 0;
$l97 = 0;
$l98 = 0;
$l99 = 0;
$l100 = 0;
$l101 = 0;
$l102 = 0;
$l103 = 0;
$l104 = 0;
$l105 = 0;
$l106 = 0;
$l107 = 0;
$l2 = ($__bloodpdfEngineG0 - 1632) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI32($l2 + 1432, 0);
__storeI64($l2 + 1424, 0);
__storeI64($l2 + 1416, 0);
__storeI64($l2 + 1392, 0);
__storeI64($l2 + 1400, 0);
__storeI32($l2 + 1408, 0);
$t0 = __loadI32($l1);
$l3 = $t0;
do {
do {
do {
$t1 = __loadI64($l1 + 8);
$l4 = $t1;
$t2 = __ltu64($l4, 4);
if ($t2) { break 1; }
do {
do {
do {
do {
$t3 = F723::run($l3, $l4, 0);
$l5 = $t3;
$t4 = ($l5 === 2001684018);
if ($t4) { break 1; }
do {
$t5 = ($l5 === 2001684038);
if ($t5) { break 1; }
$l6 = $l3;
break 5;
} while (false);
$l7 = 0;
$l8 = 0;
do {
$t6 = !__ltu64($l4, 44);
if ($t6) { break 1; }
$l5 = 263622;
$l9 = 19;
break 4;
} while (false);
do {
$t7 = F723::run($l3, $l4, 4);
$l10 = $t7;
$t8 = ($l10 === 65536);
if ($t8) { break 1; }
do {
$t9 = ($l10 !== 1330926671);
if ($t9) { break 1; }
$l5 = 302040;
$l9 = 79;
break 5;
} while (false);
$t10 = ($l10 === 1953658213);
if ($t10) { break 1; }
$t11 = ($l10 !== 1953784678);
if ($t11) { break 3; }
$l5 = 271957;
$l9 = 52;
break 4;
} while (false);
do {
$t12 = F723::run($l3, $l4, 8);
$t13 = ($l4 === $t12);
if ($t13) { break 1; }
$l5 = 269801;
$l9 = 36;
break 4;
} while (false);
do {
$t14 = F724::run($l3, $l4, 12);
$l11 = $t14;
$t15 = (((($l11 + 4294967039) & 0xFFFFFFFF) & 65535) >= 65280);
if ($t15) { break 1; }
$l5 = 263921;
$l9 = 24;
break 4;
} while (false);
do {
$t16 = F724::run($l3, $l4, 14);
$t17 = (($t16 & 65535) === 0);
if ($t17) { break 1; }
$l5 = 271752;
$l9 = 27;
break 4;
} while (false);
do {
$l12 = $l11 & 65535;
$l13 = __mul64($l12, 20);
$l14 = __add64($l13, 44);
$t18 = !__ltu64($l4, $l14);
if ($t18) { break 1; }
$l5 = 262955;
$l9 = 30;
break 4;
} while (false);
do {
$t19 = F723::run($l3, $l4, 16);
$l6 = $t19;
$t20 = ($l6 <= 67108864);
if ($t20) { break 1; }
$l5 = 264413;
$l9 = 39;
break 4;
} while (false);
$t21 = F723::run($l3, $l4, 24);
$l15 = $t21;
$l9 = 28;
$t22 = F723::run($l3, $l4, 28);
$l16 = $t22;
$t23 = F723::run($l3, $l4, 32);
$l5 = $t23;
do {
do {
$t24 = $l15;
if ($t24) { break 1; }
$t25 = (($l5 | $l16) === 0);
if ($t25) { break 2; }
$l5 = 266631;
break 5;
} while (false);
$l5 = 265909;
$l9 = 33;
$l17 = $l15;
$t26 = __ltu64($l17, $l14);
if ($t26) { break 4; }
$t27 = ($l16 === 0);
if ($t27) { break 4; }
$t28 = __ltu64($l4, $l17);
if ($t28) { break 4; }
$t29 = __ltu64((__sub64($l4, $l17)), $l16);
if ($t29) { break 4; }
} while (false);
$t30 = F723::run($l3, $l4, 36);
$l15 = $t30;
$t31 = F723::run($l3, $l4, 40);
$l16 = $t31;
do {
do {
$t32 = $l15;
if ($t32) { break 1; }
$t33 = ($l16 === 0);
if ($t33) { break 2; }
$l5 = 266567;
$l9 = 33;
break 5;
} while (false);
$l5 = 265876;
$l9 = 32;
$l17 = $l15;
$t34 = __ltu64($l17, $l14);
if ($t34) { break 4; }
$t35 = ($l16 === 0);
if ($t35) { break 4; }
$t36 = __ltu64($l4, $l17);
if ($t36) { break 4; }
$t37 = __ltu64((__sub64($l4, $l17)), $l16);
if ($t37) { break 4; }
} while (false);
$l18 = $l6;
$l16 = 0;
$l17 = 0;
$l19 = ($l12 << (4 & 63)) | 12;
$l20 = $l19;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t38 = ($l13 === $l17);
if ($t38) { break 2; }
$l7 = 0;
$l8 = 0;
$t39 = F723::run($l3, $l4, __add64($l17, 44));
$l15 = $t39;
do {
$t40 = ($l17 === 0);
if ($t40) { break 1; }
$t41 = ($l15 > $l16);
if ($t41) { break 1; }
$l5 = 271905;
$l9 = 51;
break 6;
} while (false);
$t42 = F723::run($l3, $l4, __add64($l17, 48));
$l16 = $t42;
do {
$t43 = F723::run($l3, $l4, __add64($l17, 52));
$l6 = $t43;
$t44 = F723::run($l3, $l4, __add64($l17, 56));
$l21 = $t44;
$t45 = ($l6 <= $l21);
if ($t45) { break 1; }
$l5 = 268919;
$l9 = 49;
break 6;
} while (false);
$l5 = 271800;
$l9 = 32;
$l22 = $l16;
$t46 = __ltu64($l22, $l14);
if ($t46) { break 5; }
$l8 = 0;
$t47 = (($l22 & 3) !== 0);
if ($t47) { break 5; }
$t48 = __ltu64($l4, $l22);
if ($t48) { break 5; }
$t49 = __ltu64((__sub64($l4, $l22)), $l6);
if ($t49) { break 5; }
$l5 = 264453;
$l9 = 43;
$l22 = (__add64($l21, 3)) & 8589934588;
$t50 = __ltu64(67108864, $l22);
if ($t50) { break 5; }
$l17 = __add64($l17, 20);
$l16 = $l15;
$l20 = __add64($l20, $l22);
$t51 = !__ltu64(67108864, $l20);
if ($t51) { continue 1; }
break 5;
}
} while (false);
do {
$t52 = ($l20 === $l18);
if ($t52) { break 1; }
$l5 = 269264;
$l7 = 0;
$l8 = 0;
$l9 = 27;
break 4;
} while (false);
$l5 = 0;
$l16 = $l11 & 65535;
$l7 = 1;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = ($l7 << (1 & 31)) & 0xFFFFFFFF;
$t53 = (($l15 & 65534) > $l16);
if ($t53) { break 2; }
$l5 = (($l5 & 65535) + 1) & 0xFFFFFFFF;
$t54 = (($l5 & 65535) !== $l5);
if ($t54) { break 3; }
$l7 = $l15;
continue 1;
}
} while (false);
do {
$t55 = (($l7 & 65535) >= 4096);
if ($t55) { break 1; }
do {
$l15 = ($l7 << (4 & 31)) & 0xFFFFFFFF;
$l7 = (((($l11 << (4 & 31)) & 0xFFFFFFFF) & 65520) - ($l15 & 65520)) & 0xFFFFFFFF;
$t56 = (($l7 & 65520) !== $l7);
if ($t56) { break 1; }
F520::run(($l2 + 1576) & 0xFFFFFFFF, $l18);
F657::run(($l2 + 1576) & 0xFFFFFFFF, $l10);
F725::run(($l2 + 1576) & 0xFFFFFFFF, $l11);
F725::run(($l2 + 1576) & 0xFFFFFFFF, $l15);
F725::run(($l2 + 1576) & 0xFFFFFFFF, $l5);
F725::run(($l2 + 1576) & 0xFFFFFFFF, $l7);
$l17 = __mul64($l12, 20);
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t57 = ($l17 !== $l9);
if ($t57) { break 1; }
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t58 = ($l9 === $l12);
if ($t58) { break 1; }
$l8 = __mul64($l9, 20);
$t59 = F723::run($l3, $l4, __add64($l8, 48));
$l5 = $t59;
$t60 = F723::run($l3, $l4, __add64($l8, 52));
$l7 = $t60;
$t61 = F723::run($l3, $l4, __add64($l8, 56));
$l10 = $t61;
$l8 = $l7;
$t62 = __ltu64($l4, (__add64($l8, $l5)));
if ($t62) { break 2; }
$l5 = ($l3 + $l5) & 0xFFFFFFFF;
$t63 = ($l7 >= $l10);
if ($t63) { break 3; }
$l17 = $l10;
F726::run(($l2 + 1488) & 0xFFFFFFFF, $l5, $l8, $l17);
$t64 = __loadI32($l2 + 1496);
$l5 = $t64;
$t65 = __loadI328U($l2 + 1488);
$t66 = $t65;
if ($t66) { break 4; }
$t67 = __loadI64($l2 + 1512);
$l8 = $t67;
do {
$t68 = __loadI64($l2 + 1504);
$t69 = ($t68 === $l17);
if ($t69) { break 1; }
do {
$t70 = ($l8 === 0);
if ($t70) { break 1; }
F70::run($l5);
} while (false);
F118::run(($l2 + 1576) & 0xFFFFFFFF);
$l5 = 269226;
$l7 = 0;
$l9 = 37;
$l8 = 0;
break 15;
} while (false);
F90::run(($l2 + 1576) & 0xFFFFFFFF, $l5, $l17);
$t71 = ($l8 === 0);
if ($t71) { break 5; }
F70::run($l5);
break 5;
} while (false);
$t72 = __loadI64($l2 + 1600);
$l9 = $t72;
$t73 = __loadI64($l2 + 1584);
$l4 = $t73;
$t74 = __loadI32($l2 + 1576);
$l6 = $t74;
$l4 = ($l6) ? ((__ltu64($l9, $l4)) ? $l9 : $l4) : $l4;
$t75 = __loadI64($l2 + 1592);
$l9 = $t75;
do {
$t76 = __loadI64($l1 + 16);
$t77 = ($t76 === 0);
if ($t77) { break 1; }
F70::run($l3);
} while (false);
__storeI64($l1 + 16, $l9);
__storeI64($l1 + 8, $l4);
__storeI32($l1, $l6);
break 14;
} while (false);
F41::run(100968852, 493);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F90::run(($l2 + 1576) & 0xFFFFFFFF, $l5, $l8);
break 2;
} while (false);
$t78 = __loadI64($l2 + 1512);
$l8 = $t78;
$t79 = __loadI64($l2 + 1504);
$l9 = $t79;
$t80 = __loadI32($l2 + 1500);
$l7 = $t80;
F118::run(($l2 + 1576) & 0xFFFFFFFF);
break 10;
} while (false);
$l9 = __add64($l9, 1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t81 = __loadI328U($l2 + 1600);
$t82 = (($t81 & 3) === 0);
if ($t82) { continue 2; }
F88::run(($l2 + 1576) & 0xFFFFFFFF, 0);
continue 1;
}
break;
}
} while (false);
$t83 = F723::run($l3, $l4, __add64($l9, 44));
$l7 = $t83;
$t84 = F723::run($l3, $l4, __add64($l9, 56));
$l5 = $t84;
$t85 = F723::run($l3, $l4, __add64($l9, 60));
$l10 = $t85;
F657::run(($l2 + 1576) & 0xFFFFFFFF, $l7);
F657::run(($l2 + 1576) & 0xFFFFFFFF, $l10);
F657::run(($l2 + 1576) & 0xFFFFFFFF, ($l19 & 0xFFFFFFFF));
F657::run(($l2 + 1576) & 0xFFFFFFFF, $l5);
do {
$l8 = __add64($l19, ((__add64($l5, 3)) & 8589934588));
$t86 = __ltu64($l8, $l19);
if ($t86) { break 1; }
$l9 = __add64($l9, 20);
$l19 = $l8;
continue 2;
} while (false);
break;
}
F38::run(100968852, 454);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(100968852, 382);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(100968852, 378);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(100968852, 371);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t87 = __loadI64($l1 + 16);
$t88 = ($t87 === 0);
if ($t88) { break 1; }
F70::run($l3);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 65);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 301793);
$l5 = 1;
break 6;
} while (false);
$l5 = 301968;
$l9 = 43;
} while (false);
__storeI64($l0 + 24, $l8);
__storeI64($l0 + 16, $l9);
__storeI32($l0 + 12, $l7);
__storeI32($l0 + 8, $l5);
$l5 = 1;
$t89 = __loadI64($l1 + 16);
$t90 = ($t89 === 0);
if ($t90) { break 4; }
F70::run($l3);
break 4;
} while (false);
$t91 = __ltu64(11, $l4);
if ($t91) { break 2; }
$l3 = $l6;
} while (false);
do {
$t92 = __loadI64($l1 + 16);
$t93 = ($t92 === 0);
if ($t93) { break 1; }
F70::run($l3);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 18);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 263603);
$l5 = 1;
break 2;
} while (false);
do {
$t94 = F723::run($l6, $l4, 0);
$l3 = $t94;
$t95 = ($l3 === 65536);
if ($t95) { break 1; }
$t96 = ($l3 === 1953658213);
if ($t96) { break 1; }
do {
$t97 = __loadI64($l1 + 16);
$t98 = ($t97 === 0);
if ($t98) { break 1; }
F70::run($l6);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 49);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 301918);
$l5 = 1;
break 2;
} while (false);
do {
$t99 = F724::run($l6, $l4, 4);
$l23 = $t99;
$l17 = $l23 & 65535;
$t100 = !__ltu64($l4, (($l17 << (4 & 63)) | 12));
if ($t100) { break 1; }
do {
$t101 = __loadI64($l1 + 16);
$t102 = ($t101 === 0);
if ($t102) { break 1; }
F70::run($l6);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 29);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 262925);
$l5 = 1;
break 2;
} while (false);
$l3 = (int)(($l4 === 0));
$l21 = 0;
$l8 = 0;
$l14 = 0;
do {
$t103 = (($l23 & 65535) === 0);
if ($t103) { break 1; }
F138::run(($l2 + 616) & 0xFFFFFFFF, 0, 0, 0, 16, $l17, 0, 2977779443);
$t104 = __loadI32($l2 + 616);
$l21 = $t104;
$t105 = __loadI64($l2 + 632);
$l14 = $t105;
} while (false);
$l24 = ($l0 + 8) & 0xFFFFFFFF;
$l25 = ($l2 + 1316) & 0xFFFFFFFF;
$l26 = ($l2 + 944) & 0xFFFFFFFF;
$l3 = ($l3) ? 437376 : $l6;
$l7 = 12;
$l9 = 24;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t106 = ($l17 === $l8);
if ($t106) { break 2; }
$t107 = F723::run($l3, $l4, __add64($l9, -12));
$l11 = $t107;
$t108 = F723::run($l3, $l4, __add64($l9, -8));
$l15 = $t108;
$t109 = F723::run($l3, $l4, __add64($l9, -4));
$l10 = $t109;
do {
$t110 = F723::run($l3, $l4, $l9);
$l16 = $t110;
$t111 = !__ltu64($l4, (__add64($l16, $l10)));
if ($t111) { break 1; }
do {
$t112 = ($l14 === 0);
if ($t112) { break 1; }
F70::run($l21);
} while (false);
do {
$t113 = __loadI64($l1 + 16);
$t114 = ($t113 === 0);
if ($t114) { break 1; }
F70::run($l6);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 41);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 269759);
$l5 = 1;
break 4;
} while (false);
do {
$t115 = __ltu64($l8, $l14);
if ($t115) { break 1; }
F68::run(($l2 + 600) & 0xFFFFFFFF, $l21, $l8, $l14, 16, 2977779443);
$t116 = __loadI32($l2 + 600);
$l21 = $t116;
$t117 = __loadI64($l2 + 608);
$l14 = $t117;
} while (false);
$l5 = ($l21 + $l7) & 0xFFFFFFFF;
__storeI32($l5, $l16);
__storeI32((($l5 + 4294967292) & 0xFFFFFFFF), $l10);
__storeI32((($l5 + 4294967288) & 0xFFFFFFFF), $l15);
__storeI32((($l5 + 4294967284) & 0xFFFFFFFF), $l11);
$l8 = __add64($l8, 1);
$l9 = __add64($l9, 16);
$l7 = ($l7 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l5 = ($l23 & 65535) ? $l21 : 437376;
F727::run(($l2 + 1576) & 0xFFFFFFFF, $l5, $l17, 1751474532);
do {
do {
do {
do {
do {
do {
do {
do {
$t118 = __loadI328U($l2 + 1576);
$t119 = $t118;
if ($t119) { break 1; }
$t120 = __loadI32($l2 + 1596);
$l7 = $t120;
$t121 = __loadI6432U($l2 + 1592);
$l9 = $t121;
F727::run(($l2 + 1576) & 0xFFFFFFFF, $l5, $l17, 1751672161);
$t122 = __loadI328U($l2 + 1576);
$t123 = $t122;
if ($t123) { break 2; }
$t124 = __loadI32($l2 + 1596);
$l10 = $t124;
$t125 = __loadI6432U($l2 + 1592);
$l8 = $t125;
F727::run(($l2 + 1576) & 0xFFFFFFFF, $l5, $l17, 1835104368);
$t126 = __loadI328U($l2 + 1576);
$t127 = $t126;
if ($t127) { break 3; }
$t128 = __loadI32($l2 + 1596);
$l11 = $t128;
$t129 = __loadI6432U($l2 + 1592);
$l13 = $t129;
F727::run(($l2 + 1576) & 0xFFFFFFFF, $l5, $l17, 1752003704);
$t130 = __loadI328U($l2 + 1576);
$t131 = $t130;
if ($t131) { break 4; }
$t132 = __loadI32($l2 + 1596);
$l27 = $t132;
$t133 = __loadI32($l2 + 1592);
$l23 = $t133;
F727::run(($l2 + 1576) & 0xFFFFFFFF, $l5, $l17, 1668112752);
$t134 = __loadI328U($l2 + 1576);
$t135 = $t134;
if ($t135) { break 5; }
$t136 = __loadI32($l2 + 1596);
$l28 = $t136;
$t137 = __loadI6432U($l2 + 1592);
$l12 = $t137;
F727::run(($l2 + 1576) & 0xFFFFFFFF, $l5, $l17, 1819239265);
$t138 = __loadI328U($l2 + 1576);
$t139 = $t138;
if ($t139) { break 6; }
$t140 = __loadI32($l2 + 1596);
$l15 = $t140;
$t141 = __loadI32($l2 + 1592);
$l16 = $t141;
F727::run(($l2 + 1576) & 0xFFFFFFFF, $l5, $l17, 1735162214);
$t142 = __loadI328U($l2 + 1576);
$t143 = $t142;
if ($t143) { break 7; }
do {
$t144 = ($l7 < 54);
if ($t144) { break 1; }
$t145 = !__ltu64($l4, (__add64($l9, 54)));
if ($t145) { break 9; }
} while (false);
do {
$t146 = ($l14 === 0);
if ($t146) { break 1; }
F70::run($l21);
} while (false);
do {
$t147 = __loadI64($l1 + 16);
$t148 = ($t147 === 0);
if ($t148) { break 1; }
F70::run($l6);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 26);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 271068);
$l5 = 1;
break 9;
} while (false);
$t149 = __loadI64($l2 + 1600);
__storeI64($l24 + 16, $t149);
$t150 = __loadI64($l2 + 1592);
__storeI64($l24 + 8, $t150);
$t151 = __loadI64($l2 + 1584);
__storeI64($l24, $t151);
do {
$t152 = ($l14 === 0);
if ($t152) { break 1; }
F70::run($l21);
} while (false);
$l5 = 1;
$t153 = __loadI64($l1 + 16);
$t154 = ($t153 === 0);
if ($t154) { break 8; }
F70::run($l6);
break 8;
} while (false);
$t155 = __loadI64($l2 + 1600);
__storeI64($l24 + 16, $t155);
$t156 = __loadI64($l2 + 1592);
__storeI64($l24 + 8, $t156);
$t157 = __loadI64($l2 + 1584);
__storeI64($l24, $t157);
do {
$t158 = ($l14 === 0);
if ($t158) { break 1; }
F70::run($l21);
} while (false);
$l5 = 1;
$t159 = __loadI64($l1 + 16);
$t160 = ($t159 === 0);
if ($t160) { break 7; }
F70::run($l6);
break 7;
} while (false);
$t161 = __loadI64($l2 + 1600);
__storeI64($l24 + 16, $t161);
$t162 = __loadI64($l2 + 1592);
__storeI64($l24 + 8, $t162);
$t163 = __loadI64($l2 + 1584);
__storeI64($l24, $t163);
do {
$t164 = ($l14 === 0);
if ($t164) { break 1; }
F70::run($l21);
} while (false);
$l5 = 1;
$t165 = __loadI64($l1 + 16);
$t166 = ($t165 === 0);
if ($t166) { break 6; }
F70::run($l6);
break 6;
} while (false);
$t167 = __loadI64($l2 + 1600);
__storeI64($l24 + 16, $t167);
$t168 = __loadI64($l2 + 1592);
__storeI64($l24 + 8, $t168);
$t169 = __loadI64($l2 + 1584);
__storeI64($l24, $t169);
do {
$t170 = ($l14 === 0);
if ($t170) { break 1; }
F70::run($l21);
} while (false);
$l5 = 1;
$t171 = __loadI64($l1 + 16);
$t172 = ($t171 === 0);
if ($t172) { break 5; }
F70::run($l6);
break 5;
} while (false);
$t173 = __loadI64($l2 + 1600);
__storeI64($l24 + 16, $t173);
$t174 = __loadI64($l2 + 1592);
__storeI64($l24 + 8, $t174);
$t175 = __loadI64($l2 + 1584);
__storeI64($l24, $t175);
do {
$t176 = ($l14 === 0);
if ($t176) { break 1; }
F70::run($l21);
} while (false);
$l5 = 1;
$t177 = __loadI64($l1 + 16);
$t178 = ($t177 === 0);
if ($t178) { break 4; }
F70::run($l6);
break 4;
} while (false);
$t179 = __loadI64($l2 + 1600);
__storeI64($l24 + 16, $t179);
$t180 = __loadI64($l2 + 1592);
__storeI64($l24 + 8, $t180);
$t181 = __loadI64($l2 + 1584);
__storeI64($l24, $t181);
do {
$t182 = ($l14 === 0);
if ($t182) { break 1; }
F70::run($l21);
} while (false);
$l5 = 1;
$t183 = __loadI64($l1 + 16);
$t184 = ($t183 === 0);
if ($t184) { break 3; }
F70::run($l6);
break 3;
} while (false);
$t185 = __loadI64($l2 + 1600);
__storeI64($l24 + 16, $t185);
$t186 = __loadI64($l2 + 1592);
__storeI64($l24 + 8, $t186);
$t187 = __loadI64($l2 + 1584);
__storeI64($l24, $t187);
do {
$t188 = ($l14 === 0);
if ($t188) { break 1; }
F70::run($l21);
} while (false);
$l5 = 1;
$t189 = __loadI64($l1 + 16);
$t190 = ($t189 === 0);
if ($t190) { break 2; }
F70::run($l6);
break 2;
} while (false);
$t191 = __loadI32($l2 + 1596);
$l29 = $t191;
$t192 = __loadI32($l2 + 1592);
$l30 = $t192;
do {
$t193 = F724::run($l6, $l4, __add64($l9, 18));
$l31 = $t193;
$t194 = $l31 & 65535;
if ($t194) { break 1; }
do {
$t195 = ($l14 === 0);
if ($t195) { break 1; }
F70::run($l21);
} while (false);
do {
$t196 = __loadI64($l1 + 16);
$t197 = ($t196 === 0);
if ($t197) { break 1; }
F70::run($l6);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 26);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 301423);
$l5 = 1;
break 2;
} while (false);
$t198 = F724::run($l6, $l4, __add64($l9, 36));
$l32 = $t198;
$t199 = F724::run($l6, $l4, __add64($l9, 38));
$l33 = $t199;
$t200 = F724::run($l6, $l4, __add64($l9, 40));
$l34 = $t200;
$t201 = F724::run($l6, $l4, __add64($l9, 42));
$l35 = $t201;
$t202 = F724::run($l6, $l4, __add64($l9, 44));
$l7 = $t202;
do {
$t203 = F724::run($l6, $l4, __add64($l9, 50));
$l36 = $t203;
$t204 = (($l36 & 65535) < 2);
if ($t204) { break 1; }
do {
$t205 = ($l14 === 0);
if ($t205) { break 1; }
F70::run($l21);
} while (false);
do {
$t206 = __loadI64($l1 + 16);
$t207 = ($t206 === 0);
if ($t207) { break 1; }
F70::run($l6);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 28);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 265047);
$l5 = 1;
break 2;
} while (false);
do {
do {
$t208 = ($l10 < 36);
if ($t208) { break 1; }
$t209 = !__ltu64($l4, (__add64($l8, 36)));
if ($t209) { break 2; }
} while (false);
do {
$t210 = ($l14 === 0);
if ($t210) { break 1; }
F70::run($l21);
} while (false);
do {
$t211 = __loadI64($l1 + 16);
$t212 = ($t211 === 0);
if ($t212) { break 1; }
F70::run($l6);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 26);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 271095);
$l5 = 1;
break 2;
} while (false);
$t213 = F724::run($l6, $l4, __add64($l8, 4));
$l37 = $t213;
$t214 = F724::run($l6, $l4, __add64($l8, 6));
$l38 = $t214;
$t215 = F724::run($l6, $l4, __add64($l8, 8));
$l39 = $t215;
$t216 = F724::run($l6, $l4, __add64($l8, 34));
$l40 = $t216;
do {
do {
$t217 = ($l11 < 6);
if ($t217) { break 1; }
$t218 = !__ltu64($l4, (__add64($l13, 6)));
if ($t218) { break 2; }
} while (false);
do {
$t219 = ($l14 === 0);
if ($t219) { break 1; }
F70::run($l21);
} while (false);
do {
$t220 = __loadI64($l1 + 16);
$t221 = ($t220 === 0);
if ($t221) { break 1; }
F70::run($l6);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 26);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 271041);
$l5 = 1;
break 2;
} while (false);
do {
$t222 = F724::run($l6, $l4, __add64($l13, 4));
$l41 = $t222;
$t223 = $l41 & 65535;
if ($t223) { break 1; }
do {
$t224 = ($l14 === 0);
if ($t224) { break 1; }
F70::run($l21);
} while (false);
do {
$t225 = __loadI64($l1 + 16);
$t226 = ($t225 === 0);
if ($t226) { break 1; }
F70::run($l6);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 16);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 265689);
$l5 = 1;
break 2;
} while (false);
F728::run(($l2 + 1576) & 0xFFFFFFFF, $l5, $l17, 1330851634);
$l10 = $l7 & 1;
$l42 = ($l10) ? 130 : 80;
$l43 = ($l10) ? 700 : 400;
$l10 = $l7 & 2;
$l44 = $l10 >> (1 & 31);
$l7 = __s16_32($l37 & 65535);
$l45 = __divs32($l7, 2);
$l46 = __divs32((__mul32($l7, 7)), 10);
do {
$t227 = __loadI328U($l2 + 1576);
$t228 = ($t227 !== 1);
if ($t228) { break 1; }
$t229 = __loadI32($l2 + 1592);
$l7 = $t229;
$t230 = ($l7 < 78);
if ($t230) { break 1; }
$t231 = __loadI6432U($l2 + 1588);
$l9 = $t231;
$t232 = __ltu64($l4, (__add64($l7, $l9)));
if ($t232) { break 1; }
$t233 = F724::run($l6, $l4, $l9);
$l47 = $t233;
$t234 = F724::run($l6, $l4, __add64($l9, 4));
$l11 = $t234;
$l11 = ((((($l11 + 4294967196) & 0xFFFFFFFF) & 65535) < 901)) ? $l11 : $l43;
$l48 = $l11 & 65535;
$t235 = F724::run($l6, $l4, __add64($l9, 62));
$l49 = $t235;
$l43 = (($l49 & 32) >> (5 & 31)) ? ((($l48 < 600)) ? 700 : $l11) : $l11;
$l42 = (($l48 > 599)) ? 135 : $l42;
$l44 = ((int)(($l10 !== 0))) | $l49;
$t236 = (($l47 & 65535) < 2);
if ($t236) { break 1; }
$t237 = ($l7 < 90);
if ($t237) { break 1; }
$t238 = F724::run($l6, $l4, __add64($l9, 86));
$l7 = $t238;
$l45 = ((__s32((__s16_32($l7 & 65535))) > __s32(0))) ? $l7 : $l45;
$t239 = F724::run($l6, $l4, __add64($l9, 88));
$l7 = $t239;
$l46 = ((__s32((__s16_32($l7 & 65535))) > __s32(0))) ? $l7 : $l46;
} while (false);
F728::run(($l2 + 1576) & 0xFFFFFFFF, $l5, $l17, 1886352244);
$l7 = $l31 & 65535;
$l50 = __divu((__mul32($l7, 6)), 100);
$l51 = (0 - (__divu($l7, 10))) & 0xFFFFFFFF;
$l52 = 0.0;
$l53 = 32;
do {
$t240 = __loadI328U($l2 + 1576);
$t241 = ($t240 !== 1);
if ($t241) { break 1; }
$t242 = __loadI32($l2 + 1592);
$t243 = ($t242 < 16);
if ($t243) { break 1; }
$t244 = __loadI6432U($l2 + 1588);
$l9 = $t244;
$t245 = __ltu64($l4, (__add64($l9, 16)));
if ($t245) { break 1; }
$t246 = F723::run($l6, $l4, __add64($l9, 4));
$l7 = $t246;
$t247 = F724::run($l6, $l4, __add64($l9, 8));
$l10 = $t247;
$l51 = ($l10 & 65535) ? $l10 : $l51;
$t248 = F724::run($l6, $l4, __add64($l9, 10));
$l10 = $t248;
$l50 = ((__s32((__s16_32($l10 & 65535))) > __s32(0))) ? $l10 : $l50;
$t249 = F723::run($l6, $l4, __add64($l9, 12));
$l53 = ($t249) ? 33 : 32;
$l52 = ((float)__s32($l7)) * (1.52587890625E-5);
} while (false);
__storeI64($l2 + 1468, 0);
__storeI32($l2 + 1464, 309776);
__storeI64($l2 + 1476, 0);
__storeI32($l2 + 1484, 0);
__storeI64($l2 + 1444, 0);
__storeI32($l2 + 1440, 309776);
__storeI64($l2 + 1452, 0);
__storeI32($l2 + 1460, 0);
F728::run(($l2 + 1576) & 0xFFFFFFFF, $l5, $l17, 1851878757);
do {
$t250 = __loadI328U($l2 + 1576);
$t251 = ($t250 !== 1);
if ($t251) { break 1; }
$l54 = (($l2 + 1440) & 0xFFFFFFFF) | 4;
$l55 = (($l2 + 1464) & 0xFFFFFFFF) | 4;
do {
do {
do {
$t252 = __loadI32($l2 + 1592);
$l7 = $t252;
$t253 = ($l7 < 6);
if ($t253) { break 1; }
$t254 = __loadI32($l2 + 1588);
$l10 = $t254;
$l9 = $l10;
$l19 = __add64($l7, $l9);
$t255 = !__ltu64($l4, $l19);
if ($t255) { break 2; }
} while (false);
__storeI32($l2 + 1432, 0);
__storeI64($l2 + 1424, 0);
__storeI64($l2 + 1416, 0);
__storeI64($l2 + 1392, 0);
__storeI64($l2 + 1400, 0);
__storeI32($l2 + 1408, 0);
$l7 = 309776;
$l10 = 309776;
break 2;
} while (false);
$t256 = F724::run($l6, $l4, __add64($l9, 2));
$l11 = $t256;
$t257 = F724::run($l6, $l4, __add64($l9, 4));
$l7 = $t257;
__storeI64($l2 + 1580, 0);
__storeI32($l2 + 1576, 309776);
__storeI64($l2 + 1588, 0);
__storeI32($l2 + 1596, 0);
__storeI64($l2 + 1492, 0);
__storeI32($l2 + 1488, 309776);
__storeI64($l2 + 1500, 0);
__storeI32($l2 + 1508, 0);
$l20 = __add64($l9, 6);
$l22 = $l11 & 65535;
$l56 = ($l6 + (($l10 + ($l7 & 65535)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l18 = __add64(($l7 & 65535), $l9);
$l57 = (($l2 + 1520) & 0xFFFFFFFF) | 4;
$l58 = (($l2 + 1488) & 0xFFFFFFFF) | 4;
$l59 = (($l2 + 1576) & 0xFFFFFFFF) | 4;
$l13 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t258 = ($l13 === $l22);
if ($t258) { break 2; }
$l9 = __add64($l20, (__mul64($l13, 12)));
$t259 = __ltu64($l19, (__add64($l9, 12)));
if ($t259) { break 2; }
$l13 = __add64($l13, 1);
$t260 = F724::run($l6, $l4, $l9);
$l11 = $t260;
$t261 = F724::run($l6, $l4, __add64($l9, 2));
$l47 = $t261;
$t262 = F724::run($l6, $l4, __add64($l9, 6));
$l10 = $t262;
$t263 = F724::run($l6, $l4, __add64($l9, 8));
$l7 = $t263;
$t264 = F724::run($l6, $l4, __add64($l9, 10));
$l48 = $t264;
$l8 = __add64($l18, ($l48 & 65535));
$l9 = $l7 & 65535;
$t265 = __ltu64($l4, (__add64($l8, $l9)));
if ($t265) { continue 1; }
do {
$l49 = $l10 & 65535;
$l60 = (int)(($l49 === 6));
$t266 = $l60;
if ($t266) { break 1; }
$t267 = ($l49 !== 1);
if ($t267) { continue 2; }
} while (false);
do {
do {
do {
do {
do {
$l7 = $l11 & 65535;
$l11 = (int)(($l7 === 3));
$t268 = $l11;
if ($t268) { break 1; }
$t269 = $l7;
if ($t269) { break 2; }
F729::run(($l2 + 552) & 0xFFFFFFFF, $l6, $l4, $l8, $l9);
__storeI32($l2 + 1524, 0);
$t270 = __loadI64($l2 + 568);
$l9 = $t270;
__storeI64($l2 + 1536, $l9);
$t271 = __loadI64($l2 + 560);
$l8 = $t271;
__storeI64($l2 + 1528, $l8);
$t272 = __loadI32($l2 + 552);
__storeI32($l2 + 1520, $t272);
break 5;
} while (false);
do {
$l7 = $l47 & 65535;
$t273 = ($l7 === 10);
if ($t273) { break 1; }
$t274 = ($l7 !== 1);
if ($t274) { break 3; }
} while (false);
F729::run(($l2 + 528) & 0xFFFFFFFF, $l6, $l4, $l8, $l9);
__storeI32($l2 + 1524, 0);
$t275 = __loadI64($l2 + 544);
$l9 = $t275;
__storeI64($l2 + 1536, $l9);
$t276 = __loadI64($l2 + 536);
$l8 = $t276;
__storeI64($l2 + 1528, $l8);
$t277 = __loadI32($l2 + 528);
__storeI32($l2 + 1520, $t277);
break 4;
} while (false);
$t278 = ($l7 !== 1);
if ($t278) { break 1; }
$t279 = (($l47 & 65535) === 0);
if ($t279) { break 2; }
} while (false);
__storeI64($l57, 0);
__storeI64($l57 + 8, 0);
__storeI32($l57 + 16, 0);
__storeI32($l2 + 1520, 309776);
continue 3;
} while (false);
F520::run(($l2 + 1544) & 0xFFFFFFFF, $l9);
$l7 = ($l56 + ($l48 & 65535)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t280 = ($l9 === 0);
if ($t280) { break 2; }
do {
$t281 = !__ltu64($l8, $l4);
if ($t281) { break 1; }
$t282 = __loadI328U($l7);
$l10 = $t282;
$t283 = (((($l10 + 4294967264) & 0xFFFFFFFF) & 255) > 94);
if ($t283) { break 1; }
F88::run(($l2 + 1544) & 0xFFFFFFFF, $l10);
} while (false);
$l9 = __add64($l9, -1);
$l8 = __add64($l8, 1);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F567::run(($l2 + 576) & 0xFFFFFFFF, ($l2 + 1544) & 0xFFFFFFFF);
__storeI32($l2 + 1524, 0);
$t284 = __loadI64($l2 + 592);
$l9 = $t284;
__storeI64($l2 + 1536, $l9);
$t285 = __loadI64($l2 + 584);
$l8 = $t285;
__storeI64($l2 + 1528, $l8);
$t286 = __loadI32($l2 + 576);
__storeI32($l2 + 1520, $t286);
} while (false);
do {
do {
do {
do {
$t287 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $l8) === 0);
if ($t287) { break 1; }
$t288 = ($l49 === 1);
if ($t288) { break 2; }
$t289 = ($l60 === 0);
if ($t289) { break 3; }
$t290 = __loadI64($l2 + 1504);
$l8 = $t290;
do {
$t291 = $l11;
if ($t291) { break 1; }
$t292 = __loadI64($l2 + 1496);
$t293 = (((int)((((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t292) === 0))) === 0);
if ($t293) { break 5; }
} while (false);
do {
$t294 = ($l8 < 1);
if ($t294) { break 1; }
F61::run(($l2 + 1488) & 0xFFFFFFFF);
} while (false);
$t295 = __loadI64($l2 + 1536);
__storeI64($l2 + 1504, $t295);
$t296 = __loadI64($l2 + 1528);
__storeI64($l2 + 1496, $t296);
$t297 = __loadI64($l2 + 1520);
__storeI64($l2 + 1488, $t297);
continue 5;
} while (false);
$t298 = ($l9 < 1);
if ($t298) { continue 4; }
F61::run(($l2 + 1520) & 0xFFFFFFFF);
continue 4;
} while (false);
$t299 = __loadI64($l2 + 1592);
$l8 = $t299;
do {
$t300 = $l11;
if ($t300) { break 1; }
$t301 = __loadI64($l2 + 1584);
$t302 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t301) !== 0);
if ($t302) { break 2; }
} while (false);
do {
$t303 = ($l8 < 1);
if ($t303) { break 1; }
F61::run(($l2 + 1576) & 0xFFFFFFFF);
} while (false);
$t304 = __loadI64($l2 + 1536);
__storeI64($l2 + 1592, $t304);
$t305 = __loadI64($l2 + 1528);
__storeI64($l2 + 1584, $t305);
$t306 = __loadI64($l2 + 1520);
__storeI64($l2 + 1576, $t306);
continue 3;
} while (false);
$t307 = ($l9 < 1);
if ($t307) { continue 2; }
F61::run(($l2 + 1520) & 0xFFFFFFFF);
continue 2;
} while (false);
$t308 = ($l9 < 1);
if ($t308) { continue 1; }
F61::run(($l2 + 1520) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t309 = __loadI64($l59);
__storeI64($l2 + 1416, $t309);
$t310 = __loadI64($l59 + 8);
__storeI64($l2 + 1424, $t310);
$t311 = __loadI32($l59 + 16);
__storeI32($l2 + 1432, $t311);
$t312 = __loadI64($l58);
__storeI64($l2 + 1392, $t312);
$t313 = __loadI64($l58 + 8);
__storeI64($l2 + 1400, $t313);
$t314 = __loadI32($l58 + 16);
__storeI32($l2 + 1408, $t314);
$t315 = __loadI32($l2 + 1488);
$l7 = $t315;
$t316 = __loadI32($l2 + 1576);
$l10 = $t316;
} while (false);
$t317 = __loadI64($l2 + 1416);
__storeI64($l55, $t317);
$t318 = __loadI64($l2 + 1424);
__storeI64($l55 + 8, $t318);
$t319 = __loadI32($l2 + 1432);
__storeI32($l55 + 16, $t319);
$t320 = __loadI64($l2 + 1392);
__storeI64($l54, $t320);
$t321 = __loadI64($l2 + 1400);
__storeI64($l54 + 8, $t321);
$t322 = __loadI32($l2 + 1408);
__storeI32($l54 + 16, $t322);
__storeI32($l2 + 1464, $l10);
__storeI64($l2 + 1416, 0);
__storeI64($l2 + 1424, 0);
__storeI32($l2 + 1432, 0);
__storeI32($l2 + 1440, $l7);
__storeI64($l2 + 1392, 0);
__storeI32($l2 + 1408, 0);
__storeI64($l2 + 1400, 0);
} while (false);
do {
$l61 = $l41 & 65535;
$l9 = (__add64($l61, 1)) << ((($l36 & 65535) ? 2 : 1) & 63);
$t323 = __ltu64($l15, $l9);
if ($t323) { break 1; }
$l19 = $l16;
$t324 = __ltu64($l4, (__add64($l9, $l19)));
if ($t324) { break 1; }
$l62 = $l40 & 65535;
$l63 = $l23;
$l22 = __add64(($l61 << (1 & 63)), 2);
$l7 = 0;
$l9 = 0;
$l47 = $l36 & 65535;
$l8 = $l19;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = $l7;
$t325 = ($l22 === $l9);
if ($t325) { break 2; }
do {
do {
$t326 = $l47;
if ($t326) { break 1; }
$t327 = F724::run($l3, $l4, __add64($l19, $l9));
$l7 = (($t327 & 65535) << (1 & 31)) & 0xFFFFFFFF;
break 2;
} while (false);
$t328 = F723::run($l3, $l4, $l8);
$l7 = $t328;
} while (false);
do {
$t329 = ($l7 > $l29);
if ($t329) { break 1; }
$l8 = __add64($l8, 4);
$l10 = (int)(($l9 === 0));
$l13 = __add64($l9, 2);
$l9 = $l13;
$t330 = $l10;
if ($t330) { continue 2; }
$l9 = $l13;
$t331 = ($l7 >= $l11);
if ($t331) { continue 2; }
} while (false);
break;
}
do {
$t332 = __loadI64($l2 + 1456);
$t333 = ($t332 < 1);
if ($t333) { break 1; }
F61::run(($l2 + 1440) & 0xFFFFFFFF);
} while (false);
do {
$t334 = __loadI64($l2 + 1480);
$t335 = ($t334 < 1);
if ($t335) { break 1; }
F61::run(($l2 + 1464) & 0xFFFFFFFF);
} while (false);
do {
$t336 = ($l14 === 0);
if ($t336) { break 1; }
F70::run($l21);
} while (false);
do {
$t337 = __loadI64($l1 + 16);
$t338 = ($t337 === 0);
if ($t338) { break 1; }
F70::run($l6);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 48);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 264819);
$l5 = 1;
break 3;
} while (false);
do {
do {
do {
$t339 = ($l28 < 4);
if ($t339) { break 1; }
$l19 = __add64($l28, $l12);
$t340 = __ltu64($l4, $l19);
if ($t340) { break 1; }
$l64 = __add64($l12, 6);
$t341 = F724::run($l3, $l4, __add64($l12, 2));
$l22 = $t341 & 65535;
$l6 = 0;
$l8 = 0;
$l28 = 0;
$l18 = 0;
$l65 = 0;
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = __add64($l64, ($l8 << (3 & 63)));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t342 = ($l22 === $l8);
if ($t342) { break 2; }
$t343 = __ltu64($l19, (__add64($l9, 6)));
if ($t343) { break 2; }
$l8 = __add64($l8, 1);
$l13 = __add64($l9, 2);
$t344 = F724::run($l3, $l4, __add64($l9, -2));
$l7 = $t344;
$t345 = F724::run($l3, $l4, $l9);
$l10 = $t345;
$l9 = __add64($l9, 8);
$t346 = F723::run($l3, $l4, $l13);
$l13 = __add64($t346, $l12);
$t347 = __ltu64($l4, (__add64($l13, 4)));
if ($t347) { continue 1; }
break;
}
do {
do {
$t348 = F724::run($l3, $l4, $l13);
$l11 = $t348 & 65535;
$t349 = ($l11 === 4);
if ($t349) { break 1; }
$t350 = ($l11 !== 12);
if ($t350) { break 2; }
$l10 = $l10 & 65535;
$l7 = $l7 & 65535;
$l11 = ($l7) ? 1 : ((($l10 === 4)) ? 2 : 1);
$l7 = (($l7 === 3)) ? ((($l10 === 10)) ? 3 : $l11) : $l11;
$t351 = $l7;
$l7 = (int)(($l7 > $l6));
$l6 = ($l7) ? $t351 : $l6;
$l20 = ($l7) ? $l13 : $l20;
continue 4;
} while (false);
$l10 = $l10 & 65535;
$l7 = $l7 & 65535;
$l11 = ($l7) ? 1 : ((($l10 === 3)) ? 2 : 1);
$l7 = (($l7 === 3)) ? ((($l10 === 1)) ? 3 : $l11) : $l11;
$t352 = $l7;
$l7 = (int)(($l7 > $l28));
$l28 = ($l7) ? $t352 : $l28;
$l65 = ($l7) ? $l13 : $l65;
continue 3;
} while (false);
$l18 = ($l11) ? $l18 : ((($l18 === 0)) ? $l13 : $l18);
continue 2;
} while (false);
break;
}
$l60 = 0;
$l66 = 0;
$l67 = 0;
$l68 = 0;
$l49 = 0;
do {
$t353 = ($l20 === 0);
if ($t353) { break 1; }
$l67 = 0;
$l68 = 0;
$l49 = 0;
$t354 = __ltu64($l4, (__add64($l20, 16)));
if ($t354) { break 1; }
$t355 = F723::run($l3, $l4, __add64($l20, 12));
$l13 = __mul64($t355, 12);
$l49 = 0;
$l7 = 8;
$l67 = 0;
$l9 = 0;
$l68 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t356 = ($l13 === $l9);
if ($t356) { break 2; }
$l8 = __add64($l20, $l9);
$t357 = __ltu64($l4, (__add64($l8, 28)));
if ($t357) { break 2; }
$t358 = F723::run($l3, $l4, __add64($l8, 16));
$l11 = $t358;
$t359 = F723::run($l3, $l4, __add64($l8, 20));
$l6 = $t359;
$t360 = F723::run($l3, $l4, __add64($l8, 24));
$l28 = $t360;
do {
$t361 = __ltu64($l68, $l67);
if ($t361) { break 1; }
F68::run(($l2 + 512) & 0xFFFFFFFF, $l49, $l68, $l67, 12, 2144288249);
$t362 = __loadI32($l2 + 512);
$l49 = $t362;
$t363 = __loadI64($l2 + 520);
$l67 = $t363;
} while (false);
$l10 = ($l49 + $l7) & 0xFFFFFFFF;
__storeI32($l10, $l28);
__storeI32((($l10 + 4294967292) & 0xFFFFFFFF), $l6);
__storeI32((($l10 + 4294967288) & 0xFFFFFFFF), $l11);
$l68 = __add64($l68, 1);
$l9 = __add64($l9, 12);
$l7 = ($l7 + 12) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t364 = ($l65 === 0);
if ($t364) { break 2; }
$t365 = __ltu64($l4, (__add64($l65, 14)));
if ($t365) { break 2; }
$l69 = 0;
$l9 = __add64($l65, 16);
$t366 = F724::run($l3, $l4, __add64($l65, 6));
$l7 = $t366;
$l13 = $l7 & 65535;
$t367 = __ltu64($l4, (__add64((__add64((__add64((__add64($l9, $l13)), $l13)), $l13)), $l13)));
if ($t367) { break 3; }
$l69 = __shru64($l13, 1);
$l12 = $l13 << (1 & 63);
$l22 = __mul64($l13, 3);
$l10 = ((((__mul32(($l7 & 65535), 3)) + (($l65 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l66 = 0;
$l60 = 0;
$l11 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t368 = ($l69 === $l8);
if ($t368) { break 4; }
$t369 = F724::run($l3, $l4, __add64($l9, -2));
$l6 = $t369;
$t370 = F724::run($l3, $l4, __add64($l13, $l9));
$l28 = $t370;
$t371 = F724::run($l3, $l4, __add64($l12, $l9));
$l47 = $t371;
$t372 = F724::run($l3, $l4, __add64($l22, $l9));
$l48 = $t372;
do {
$t373 = __ltu64($l8, $l66);
if ($t373) { break 1; }
F68::run(($l2 + 496) & 0xFFFFFFFF, $l60, $l8, $l66, 12, 2144288249);
$t374 = __loadI32($l2 + 496);
$l60 = $t374;
$t375 = __loadI64($l2 + 504);
$l66 = $t375;
} while (false);
$l7 = ($l60 + $l11) & 0xFFFFFFFF;
__storeI32($l7, $l10);
__storeI3216((($l7 + 10) & 0xFFFFFFFF), $l48);
__storeI3216((($l7 + 8) & 0xFFFFFFFF), $l47);
__storeI3216((($l7 + 6) & 0xFFFFFFFF), $l6);
__storeI3216((($l7 + 4) & 0xFFFFFFFF), $l28);
$l8 = __add64($l8, 1);
$l9 = __add64($l9, 2);
$l10 = ($l10 + 2) & 0xFFFFFFFF;
$l11 = ($l11 + 12) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 24);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 270989);
do {
$t376 = __loadI64($l2 + 1456);
$t377 = ($t376 < 1);
if ($t377) { break 1; }
F61::run(($l2 + 1440) & 0xFFFFFFFF);
} while (false);
do {
$t378 = __loadI64($l2 + 1480);
$t379 = ($t378 < 1);
if ($t379) { break 1; }
F61::run(($l2 + 1464) & 0xFFFFFFFF);
} while (false);
do {
$t380 = ($l14 === 0);
if ($t380) { break 1; }
F70::run($l21);
} while (false);
$l5 = 1;
$t381 = __loadI64($l1 + 16);
$t382 = ($t381 === 0);
if ($t382) { break 4; }
F70::run($l6);
break 4;
} while (false);
$l69 = 0;
} while (false);
$l70 = 0;
$l71 = 0;
$l72 = 0;
$l73 = 0;
$l28 = 0;
do {
$t383 = ($l18 === 0);
if ($t383) { break 1; }
$l72 = 0;
$l73 = 0;
$l28 = 0;
$t384 = __ltu64($l4, (__add64($l18, 262)));
if ($t384) { break 1; }
$l11 = ((($l3 + (($l18 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 6) & 0xFFFFFFFF;
$l72 = 0;
$l28 = 0;
$l7 = 0;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l73 = 256;
$t385 = ($l9 === 256);
if ($t385) { break 2; }
$t386 = __loadI328U((($l11 + $l7) & 0xFFFFFFFF));
$l10 = $t386;
do {
$t387 = __ltu64($l9, $l72);
if ($t387) { break 1; }
F68::run(($l2 + 480) & 0xFFFFFFFF, $l28, $l9, $l72, 1, 2144288249);
$t388 = __loadI32($l2 + 480);
$l28 = $t388;
$t389 = __loadI64($l2 + 488);
$l72 = $t389;
} while (false);
__storeI328((($l28 + $l7) & 0xFFFFFFFF), $l10);
$l9 = __add64($l9, 1);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F728::run(($l2 + 1576) & 0xFFFFFFFF, $l5, $l17, 1801810542);
do {
do {
$t390 = __loadI328U($l2 + 1576);
$t391 = ($t390 !== 1);
if ($t391) { break 1; }
$t392 = __loadI32($l2 + 1592);
$l7 = $t392;
$t393 = ($l7 < 4);
if ($t393) { break 1; }
$t394 = __loadI6432U($l2 + 1588);
$l9 = $t394;
$l20 = __add64($l7, $l9);
$t395 = __ltu64($l4, $l20);
if ($t395) { break 1; }
$l74 = 0;
$t396 = F724::run($l3, $l4, $l9);
$t397 = $t396 & 65535;
if ($t397) { break 2; }
$l13 = __add64($l9, 4);
$t398 = F724::run($l3, $l4, __add64($l9, 2));
$l18 = $t398 & 65535;
$l70 = 0;
$l74 = 0;
$l19 = 0;
$l71 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t399 = ($l19 === $l18);
if ($t399) { break 4; }
do {
$l9 = __add64($l13, 6);
$t400 = __ltu64($l9, $l13);
if ($t400) { break 1; }
$t401 = __ltu64($l20, $l9);
if ($t401) { break 5; }
$t402 = F724::run($l3, $l4, __add64($l13, 2));
$l6 = $t402;
do {
$t403 = F724::run($l3, $l4, __add64($l13, 4));
$t404 = (($t403 & 65285) !== 1);
if ($t404) { break 1; }
$l65 = __add64($l13, 14);
$t405 = __ltu64($l20, $l65);
if ($t405) { break 1; }
$l8 = __divu64((__sub64($l20, $l65)), 6);
$l12 = __divu64((__sub64($l4, $l65)), 6);
$l8 = (__ltu64($l8, $l12)) ? $l8 : $l12;
$t406 = F724::run($l3, $l4, $l9);
$l9 = $t406 & 65535;
$l22 = (__ltu64($l8, $l9)) ? $l8 : $l9;
$t407 = ($l22 === 0);
if ($t407) { break 1; }
$l8 = __add64($l13, 16);
$l7 = 0;
$l9 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = $l7;
do {
$t408 = ($l22 !== $l9);
if ($t408) { break 1; }
$l9 = $l22;
break 3;
} while (false);
$t409 = F724::run($l3, $l4, __add64($l8, -2));
$t410 = F724::run($l3, $l4, $l8);
$l7 = (($t409 << (16 & 31)) & 0xFFFFFFFF) | ($t410 & 65535);
$l8 = __add64($l8, 6);
$l10 = (int)(($l9 === 0));
$l12 = __add64($l9, 1);
$l9 = $l12;
$t411 = $l10;
if ($t411) { continue 1; }
$l9 = $l12;
$t412 = ($l7 >= $l11);
if ($t412) { continue 1; }
break;
}
$l9 = __add64($l12, -1);
} while (false);
do {
$t413 = __ltu64($l74, $l71);
if ($t413) { break 1; }
$t414 = ($l74 === -1);
if ($t414) { break 5; }
F68::run(($l2 + 464) & 0xFFFFFFFF, $l70, $l74, $l71, 8, 1551604579);
$t415 = __loadI32($l2 + 464);
$l70 = $t415;
$t416 = __loadI64($l2 + 472);
$l71 = $t416;
} while (false);
$l7 = ($l70 + (((($l74 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI328($l7 + 6, (int)(!__ltu64($l9, $l22)));
__storeI3216($l7 + 4, ($l22 & 0xFFFFFFFF));
__storeI32($l7, ($l65 & 0xFFFFFFFF));
$l74 = __add64($l74, 1);
} while (false);
$l19 = __add64($l19, 1);
$l13 = __add64($l13, ($l6 & 65535));
$t417 = (($l6 & 65535) > 5);
if ($t417) { continue 2; }
break 5;
} while (false);
break;
}
F38::run(775802289, 55);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(775802289, 216);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l74 = 0;
} while (false);
F728::run(($l2 + 1372) & 0xFFFFFFFF, $l5, $l17, 1196445523);
$l10 = 0;
$l64 = 0;
$l75 = 0;
$l76 = 0;
$l59 = 0;
$l77 = 0;
$l54 = 0;
$l56 = 0;
$l78 = 0;
$l79 = 0;
$l80 = 0;
$l81 = 0;
do {
$t418 = __loadI328U($l2 + 1372);
$t419 = ($t418 !== 1);
if ($t419) { break 1; }
$t420 = __loadI32($l2 + 1384);
$l47 = $t420;
$t421 = __loadI32($l2 + 1388);
$l48 = $t421;
F730::run(($l2 + 1576) & 0xFFFFFFFF, $l3, $l4, $l47, $l48);
$l56 = 0;
$l78 = 0;
$l59 = 0;
$l76 = 0;
$l75 = 0;
$l54 = 0;
$l77 = 0;
do {
$t422 = __loadI328U($l2 + 1576);
$t423 = ($t422 !== 1);
if ($t423) { break 1; }
$t424 = __loadI64($l2 + 1608);
$l12 = $t424;
$t425 = __loadI64($l2 + 1600);
$l20 = $t425;
$t426 = __loadI64($l2 + 1592);
$l22 = $t426;
$t427 = __loadI64($l2 + 1584);
$l9 = $t427;
__storeI64($l2 + 1520, 7235441220202623598);
F731::run(($l2 + 1576) & 0xFFFFFFFF, $l3, $l4, $l9, $l12, ($l2 + 1520) & 0xFFFFFFFF, 2);
do {
do {
do {
do {
do {
$t428 = __loadI64($l2 + 1584);
$l19 = $t428;
$t429 = (((int)(($l19 === 0))) === 0);
if ($t429) { break 1; }
$t430 = __loadI64($l2 + 1592);
$t431 = (((int)(($t430 === 0))) === 0);
if ($t431) { break 2; }
$l59 = 0;
$l76 = 0;
$l75 = 0;
break 5;
} while (false);
$l59 = 0;
$l54 = 0;
$l77 = 0;
do {
$t432 = (($l41 & 65535) > 4096);
if ($t432) { break 1; }
$t433 = F721::run($l61, 8, 1921416453);
$l54 = ($t433 & 0xFFFFFFFF);
$l77 = $l61;
} while (false);
$l18 = __add64($l22, 2);
$l11 = (int)(__ltu64($l18, $l22));
$l80 = ($l12 & 0xFFFFFFFF);
$t434 = __loadI32($l2 + 1576);
$l58 = $t434;
$l75 = 0;
$l82 = 0;
$l9 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = ($l58 + (((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t435 = ($l19 === $l9);
if ($t435) { break 2; }
do {
$t436 = __loadI6416U($l7);
$l8 = $t436;
$t437 = !__ltu64($l8, $l20);
if ($t437) { break 1; }
$t438 = $l11;
if ($t438) { break 10; }
$l8 = __add64($l18, ($l8 << (1 & 63)));
$t439 = __ltu64($l8, $l18);
if ($t439) { break 9; }
$t440 = F724::run($l3, $l4, $l8);
$l8 = __add64($l22, ($t440 & 65535));
$t441 = __ltu64($l8, $l22);
if ($t441) { break 8; }
$l13 = __add64($l8, 6);
$t442 = __ltu64($l13, $l8);
if ($t442) { break 7; }
$t443 = __ltu64($l12, $l13);
if ($t443) { break 1; }
$t444 = F724::run($l3, $l4, $l8);
$l6 = $t444;
$t445 = F724::run($l3, $l4, __add64($l8, 4));
$l65 = $t445 & 65535;
$l83 = __add64($l13, ($l65 << (1 & 63)));
$t446 = __ltu64($l83, $l13);
if ($t446) { break 5; }
$t447 = !__ltu64($l12, $l83);
if ($t447) { break 4; }
} while (false);
$l9 = __add64($l9, 1);
$l7 = ($l7 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t448 = __loadI64($l2 + 1592);
$t449 = ($t448 === 0);
if ($t449) { break 1; }
F70::run($l58);
} while (false);
$l76 = 0;
$t450 = ($l82 === 0);
if ($t450) { break 9; }
$l76 = $l82;
break 12;
} while (false);
$l84 = __add64($l9, 1);
$l85 = 1 << ($l9 & 63);
$l86 = ($l9 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t451 = (((int)(($l65 === 0))) === 0);
if ($t451) { break 1; }
$l9 = $l84;
continue 4;
} while (false);
do {
do {
do {
do {
$t452 = F724::run($l3, $l4, $l13);
$l9 = __add64($l8, ($t452 & 65535));
$t453 = __ltu64($l9, $l8);
if ($t453) { break 1; }
F732::run(($l2 + 1488) & 0xFFFFFFFF, $l3, $l4, $l12, 9, $l6, $l9);
$t454 = __loadI3216U($l2 + 1488);
$t455 = ($t454 !== 2);
if ($t455) { break 4; }
do {
do {
do {
do {
$t456 = __loadI64($l2 + 1496);
$l9 = $t456;
$l83 = __add64($l9, 10);
$t457 = __ltu64($l83, $l9);
if ($t457) { break 1; }
$t458 = __ltu64($l12, $l83);
if ($t458) { break 8; }
$t459 = F724::run($l3, $l4, $l9);
$l57 = $t459;
$t460 = F724::run($l3, $l4, __add64($l9, 2));
$l87 = __add64($l9, ($t460 & 65535));
$t461 = __ltu64($l87, $l9);
if ($t461) { break 2; }
$t462 = F724::run($l3, $l4, __add64($l9, 4));
$l7 = $t462;
$t463 = F724::run($l3, $l4, __add64($l9, 6));
$l55 = $t463;
$t464 = F280::run($l7);
$l88 = $t464;
$t465 = F280::run($l55);
$l89 = $t465;
$t466 = (($l7 & 4) === 0);
if ($t466) { break 8; }
$t467 = (($l57 & 65535) + 4294967295) & 0xFFFFFFFF;
if ($t467 === 0) { break 4; } elseif ($t467 === 1) { break 3; } else { break 8; }
} while (false);
F38::run(960708226, 150);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(960708226, 161);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
do {
$l90 = __add64($l9, 16);
$t468 = __ltu64($l90, $l9);
if ($t468) { break 1; }
$t469 = __ltu64($l12, $l90);
if ($t469) { break 11; }
$t470 = F724::run($l3, $l4, __add64($l9, 8));
$l91 = __add64($l9, ($t470 & 65535));
$t471 = __ltu64($l91, $l9);
if ($t471) { break 2; }
$t472 = F724::run($l3, $l4, $l83);
$l92 = __add64($l9, ($t472 & 65535));
$t473 = __ltu64($l92, $l9);
if ($t473) { break 3; }
$t474 = F724::run($l3, $l4, __add64($l9, 12));
$l93 = $t474;
$t475 = F724::run($l3, $l4, __add64($l9, 14));
$l94 = $t475;
$l83 = __add64($l88, $l89);
$t476 = __ltu64($l83, $l88);
if ($t476) { break 4; }
$l88 = __mul64(($l94 & 65535), ($l93 & 65535));
$t477 = __ltu64((__add64($l88, -262145)), -262144);
if ($t477) { break 11; }
F19::run(($l2 + 448) & 0xFFFFFFFF, $l88, 0, $l83, 0);
$t478 = __loadI64($l2 + 456);
$t479 = (((int)(($t478 === 0))) === 0);
if ($t479) { break 5; }
$t480 = __loadI64($l2 + 448);
$l88 = __add64($l90, $t480);
$t481 = __ltu64($l88, $l90);
if ($t481) { break 6; }
$t482 = __ltu64($l12, $l88);
if ($t482) { break 11; }
F733::run(($l2 + 1488) & 0xFFFFFFFF, $l3, $l4, $l87, $l12, $l85, $l54, $l77);
$t483 = __loadI3216U($l2 + 1490);
$l95 = $t483;
$t484 = __loadI3216U($l2 + 1488);
$l96 = $t484;
$l97 = ($l83 & 0xFFFFFFFF);
$l98 = ($l92 & 0xFFFFFFFF);
$l99 = ($l91 & 0xFFFFFFFF);
$l100 = ($l87 & 0xFFFFFFFF);
$l101 = ($l9 & 0xFFFFFFFF);
$t485 = !__ltu64($l82, $l75);
if ($t485) { break 9; }
$l57 = 2;
break 10;
} while (false);
F38::run(960708226, 257);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(960708226, 262);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(960708226, 271);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(960708226, 298);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(960708226, 316);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(960708226, 312);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t486 = F724::run($l3, $l4, __add64($l9, 8));
$l93 = $t486;
$l90 = __add64($l83, (($l93 & 65535) << (1 & 63)));
$t487 = __ltu64($l90, $l83);
if ($t487) { break 1; }
$t488 = __ltu64($l12, $l90);
if ($t488) { break 7; }
F733::run(($l2 + 1488) & 0xFFFFFFFF, $l3, $l4, $l87, $l12, $l85, $l54, $l77);
$l83 = __add64($l88, 2);
$t489 = __ltu64($l83, $l88);
if ($t489) { break 2; }
$l88 = __add64($l83, $l89);
$t490 = __ltu64($l88, $l83);
if ($t490) { break 3; }
$t491 = __loadI3216U($l2 + 1490);
$l95 = $t491;
$t492 = __loadI3216U($l2 + 1488);
$l96 = $t492;
$l97 = ($l88 & 0xFFFFFFFF);
$l100 = ($l87 & 0xFFFFFFFF);
$l101 = ($l9 & 0xFFFFFFFF);
$l99 = 0;
do {
$t493 = __ltu64($l82, $l75);
if ($t493) { break 1; }
$l98 = 0;
$l94 = 0;
break 6;
} while (false);
$l57 = 1;
$l98 = 0;
$l94 = 0;
break 6;
} while (false);
F38::run(960708226, 205);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(960708226, 224);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(960708226, 223);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(960708226, 131);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F68::run(($l2 + 432) & 0xFFFFFFFF, $l59, $l82, $l75, 36, 1921416453);
$t494 = __loadI32($l2 + 432);
$l59 = $t494;
$t495 = __loadI64($l2 + 440);
$l75 = $t495;
} while (false);
$l55 = ($l59 + (__mul32((($l82 & 0xFFFFFFFF)), 36))) & 0xFFFFFFFF;
__storeI3216($l55 + 34, $l95);
__storeI3216($l55 + 32, $l96);
__storeI3216($l55 + 30, (((($l7 << (1 & 31)) & 0xFFFFFFFF) & 2) + ($l7 & 2)) & 0xFFFFFFFF);
__storeI3216($l55 + 28, $l97);
__storeI3216($l55 + 26, $l94);
__storeI3216($l55 + 24, $l93);
__storeI3216($l55 + 22, $l57);
__storeI3216($l55 + 20, $l86);
__storeI32($l55 + 16, $l80);
__storeI32($l55 + 12, $l98);
__storeI32($l55 + 8, $l99);
__storeI32($l55 + 4, $l100);
__storeI32($l55, $l101);
$l82 = __add64($l82, 1);
} while (false);
$l65 = __add64($l65, -1);
$l13 = __add64($l13, 2);
continue 1;
}
} while (false);
break;
}
F38::run(960708226, 106);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(960708226, 86);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(960708226, 71);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(960708226, 76);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(960708226, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l75 = 0;
$l59 = 0;
$t496 = __loadI32($l2 + 1576);
$l54 = $t496;
break 2;
} while (false);
$t497 = ($l77 === 0);
if ($t497) { break 2; }
} while (false);
F70::run($l54);
$l76 = 0;
} while (false);
$l54 = 0;
$l77 = 0;
} while (false);
F730::run(($l2 + 1576) & 0xFFFFFFFF, $l3, $l4, $l47, $l48);
$l79 = 0;
$l80 = 0;
$l81 = 0;
$t498 = __loadI328U($l2 + 1576);
$t499 = ($t498 !== 1);
if ($t499) { break 1; }
$t500 = __loadI64($l2 + 1608);
$l22 = $t500;
$t501 = __loadI64($l2 + 1600);
$l18 = $t501;
$t502 = __loadI64($l2 + 1592);
$l19 = $t502;
$t503 = __loadI64($l2 + 1584);
$l9 = $t503;
__storeI64($l2 + 1496, 7092174824870671981);
__storeI64($l2 + 1488, 7884515880806216299);
F731::run(($l2 + 1576) & 0xFFFFFFFF, $l3, $l4, $l9, $l22, ($l2 + 1488) & 0xFFFFFFFF, 4);
$t504 = __loadI64($l2 + 1584);
$l20 = $t504;
$l81 = 0;
$l55 = 0;
do {
$t505 = (($l41 & 65535) > 4096);
if ($t505) { break 1; }
$l81 = 0;
$l55 = 0;
$t506 = ($l20 === 0);
if ($t506) { break 1; }
$t507 = F721::run($l61, 8, 2567956003);
$l55 = ($t507 & 0xFFFFFFFF);
$l81 = $l61;
} while (false);
$l89 = __add64($l19, 6);
$l65 = __add64($l19, 2);
$l6 = (int)(__ltu64($l65, $l19));
$l80 = ($l22 & 0xFFFFFFFF);
$t508 = __loadI32($l2 + 1576);
$l57 = $t508;
$l56 = 0;
$l79 = 0;
$l78 = 0;
$l9 = 0;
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
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = ($l57 + (((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t509 = ($l20 === $l9);
if ($t509) { break 2; }
do {
$t510 = __loadI3216U($l7);
$l11 = $t510;
$l13 = $l11 & 65535;
$t511 = !__ltu64($l13, $l18);
if ($t511) { break 1; }
$t512 = $l6;
if ($t512) { break 7; }
$l8 = __add64($l65, ($l13 << (1 & 63)));
$t513 = __ltu64($l8, $l65);
if ($t513) { break 8; }
$t514 = F724::run($l3, $l4, $l8);
$l82 = $t514 & 65535;
$l8 = __add64($l19, $l82);
$t515 = __ltu64($l8, $l19);
if ($t515) { break 9; }
$l12 = __add64($l8, 6);
$t516 = __ltu64($l12, $l8);
if ($t516) { break 10; }
$t517 = __ltu64($l22, $l12);
if ($t517) { break 1; }
$t518 = F724::run($l3, $l4, $l8);
$l47 = $t518;
$t519 = F724::run($l3, $l4, __add64($l8, 2));
$l48 = $t519;
$t520 = F724::run($l3, $l4, __add64($l8, 4));
$l88 = $t520 & 65535;
$l83 = __add64($l12, ($l88 << (1 & 63)));
$t521 = __ltu64($l83, $l12);
if ($t521) { break 11; }
$t522 = !__ltu64($l22, $l83);
if ($t522) { break 4; }
} while (false);
$l9 = __add64($l9, 1);
$l7 = ($l7 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t523 = __loadI64($l2 + 1592);
$t524 = ($t523 === 0);
if ($t524) { break 1; }
F70::run($l57);
} while (false);
$t525 = ($l78 === 0);
if ($t525) { break 2; }
$l80 = $l55;
break 19;
} while (false);
$l93 = 0;
do {
$t526 = (($l48 & 16) === 0);
if ($t526) { break 1; }
$l12 = __add64($l83, 2);
$t527 = __ltu64($l12, $l83);
if ($t527) { break 9; }
$t528 = __ltu64($l22, $l12);
if ($t528) { break 1; }
$t529 = F724::run($l3, $l4, $l83);
$l93 = $t529;
} while (false);
$l9 = __add64($l9, 1);
$l92 = 1 << ($l13 & 63);
$l91 = __add64($l89, $l82);
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = __add64($l91, ($l13 << (1 & 63)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t530 = ($l88 === $l13);
if ($t530) { continue 4; }
$t531 = F724::run($l3, $l4, $l12);
$l83 = __add64($l8, ($t531 & 65535));
$t532 = __ltu64($l83, $l8);
if ($t532) { break 11; }
F732::run(($l2 + 1520) & 0xFFFFFFFF, $l3, $l4, $l22, 9, $l47, $l83);
do {
do {
$t533 = __loadI3216U($l2 + 1520);
$l7 = $t533;
$t534 = (((($l7 + 4294967289) & 0xFFFFFFFF) & 65535) < 65533);
if ($t534) { break 1; }
$t535 = __loadI64($l2 + 1528);
$l83 = $t535;
$l82 = __add64($l83, 12);
$t536 = __ltu64($l82, $l83);
if ($t536) { break 14; }
$t537 = __ltu64($l22, $l82);
if ($t537) { break 1; }
$t538 = F724::run($l3, $l4, $l83);
$t539 = (($t538 & 65535) !== 1);
if ($t539) { break 1; }
$t540 = F724::run($l3, $l4, __add64($l83, 2));
$l82 = __add64($l83, ($t540 & 65535));
$t541 = __ltu64($l82, $l83);
if ($t541) { break 15; }
$t542 = F724::run($l3, $l4, __add64($l83, 4));
$l87 = __add64($l83, ($t542 & 65535));
$t543 = __ltu64($l87, $l83);
if ($t543) { break 16; }
$t544 = F724::run($l3, $l4, __add64($l83, 6));
$l58 = $t544;
$t545 = F724::run($l3, $l4, __add64($l83, 8));
$l84 = __add64($l83, ($t545 & 65535));
$t546 = __ltu64($l84, $l83);
if ($t546) { break 17; }
$t547 = F724::run($l3, $l4, __add64($l83, 10));
$l85 = __add64($l83, ($t547 & 65535));
$t548 = __ltu64($l85, $l83);
if ($t548) { break 18; }
$t549 = (($l58 & 65535) === 0);
if ($t549) { break 1; }
$l90 = __add64($l82, 4);
$t550 = __ltu64($l90, $l82);
if ($t550) { break 19; }
$t551 = __ltu64($l22, $l90);
if ($t551) { break 1; }
$l90 = __add64($l87, 4);
$t552 = __ltu64($l90, $l87);
if ($t552) { break 20; }
$t553 = !__ltu64($l22, $l90);
if ($t553) { break 2; }
} while (false);
$l13 = __add64($l13, 1);
$l12 = __add64($l12, 2);
continue 2;
} while (false);
break;
}
F733::run(($l2 + 1520) & 0xFFFFFFFF, $l3, $l4, $l82, $l22, $l92, $l55, $l81);
$t554 = __loadI3216U($l2 + 1522);
$l86 = $t554;
$t555 = __loadI3216U($l2 + 1520);
$l101 = $t555;
F733::run(($l2 + 1520) & 0xFFFFFFFF, $l3, $l4, $l87, $l22, 0, 0, 0);
$t556 = __loadI3216U($l2 + 1522);
$l100 = $t556;
$t557 = __loadI3216U($l2 + 1520);
$l99 = $t557;
do {
$t558 = __ltu64($l78, $l79);
if ($t558) { break 1; }
F68::run(($l2 + 416) & 0xFFFFFFFF, $l56, $l78, $l79, 44, 2567956003);
$t559 = __loadI32($l2 + 416);
$l56 = $t559;
$t560 = __loadI64($l2 + 424);
$l79 = $t560;
} while (false);
$l13 = __add64($l13, 1);
$l94 = ($l56 + (__mul32((($l78 & 0xFFFFFFFF)), 44))) & 0xFFFFFFFF;
__storeI328($l94 + 40, $l7);
__storeI3216($l94 + 38, $l100);
__storeI3216($l94 + 36, $l99);
__storeI3216($l94 + 34, $l86);
__storeI3216($l94 + 32, $l101);
__storeI3216($l94 + 30, $l58);
__storeI3216($l94 + 28, $l93);
__storeI3216($l94 + 26, $l48);
__storeI3216($l94 + 24, $l11);
__storeI32($l94 + 20, $l80);
__storeI32($l94 + 16, ($l85 & 0xFFFFFFFF));
__storeI32($l94 + 12, ($l84 & 0xFFFFFFFF));
__storeI32($l94 + 8, ($l87 & 0xFFFFFFFF));
__storeI32($l94 + 4, ($l82 & 0xFFFFFFFF));
__storeI32($l94, ($l83 & 0xFFFFFFFF));
$l78 = __add64($l78, 1);
continue 1;
}
} while (false);
break;
}
$l80 = 0;
$l78 = 0;
$t561 = ($l81 === 0);
if ($t561) { break 15; }
F70::run($l55);
break 15;
} while (false);
F38::run(1283978001, 87);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1283978001, 86);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1283978001, 81);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1283978001, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1283978001, 122);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1283978001, 141);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1283978001, 176);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1283978001, 204);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1283978001, 216);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1283978001, 225);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1283978001, 240);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1283978001, 249);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1283978001, 264);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1283978001, 269);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l81 = 0;
} while (false);
F728::run(($l2 + 1352) & 0xFFFFFFFF, $l5, $l17, 1196643650);
$l102 = 0;
$l57 = 0;
$l58 = 0;
do {
$t562 = __loadI328U($l2 + 1352);
$t563 = ($t562 !== 1);
if ($t563) { break 1; }
$t564 = __loadI32($l2 + 1364);
$l57 = $t564;
$t565 = __loadI32($l2 + 1368);
$l58 = $t565;
F730::run(($l2 + 1576) & 0xFFFFFFFF, $l3, $l4, $l57, $l58);
$l64 = 0;
$l10 = 0;
do {
$t566 = __loadI328U($l2 + 1576);
$t567 = ($t566 === 1);
if ($t567) { break 1; }
$l102 = 0;
break 2;
} while (false);
$t568 = __loadI64($l2 + 1608);
$l12 = $t568;
$t569 = __loadI64($l2 + 1600);
$l20 = $t569;
$t570 = __loadI64($l2 + 1592);
$l22 = $t570;
$t571 = __loadI64($l2 + 1584);
$l9 = $t571;
__storeI32($l2 + 1520, 1818847073);
F731::run(($l2 + 1576) & 0xFFFFFFFF, $l3, $l4, $l9, $l12, ($l2 + 1520) & 0xFFFFFFFF, 1);
do {
do {
$t572 = __loadI64($l2 + 1584);
$l19 = $t572;
$t573 = ($l19 === 0);
if ($t573) { break 1; }
$l103 = (__ltu64($l12, $l4)) ? $l12 : $l4;
$l104 = __add64($l22, 6);
$l18 = __add64($l22, 2);
$l11 = (int)(__ltu64($l18, $l22));
$l10 = 0;
$l64 = 0;
$t574 = __loadI32($l2 + 1576);
$l48 = $t574;
$l9 = 0;
$l102 = 0;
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
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = ($l48 + (((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t575 = ($l19 === $l9);
if ($t575) { break 2; }
do {
$t576 = __loadI6416U($l7);
$l8 = $t576;
$t577 = !__ltu64($l8, $l20);
if ($t577) { break 1; }
$t578 = $l11;
if ($t578) { break 15; }
$l8 = __add64($l18, ($l8 << (1 & 63)));
$t579 = __ltu64($l8, $l18);
if ($t579) { break 14; }
$t580 = F724::run($l3, $l4, $l8);
$l65 = $t580 & 65535;
$l8 = __add64($l22, $l65);
$t581 = __ltu64($l8, $l22);
if ($t581) { break 13; }
$l13 = __add64($l8, 6);
$t582 = __ltu64($l13, $l8);
if ($t582) { break 12; }
$t583 = __ltu64($l12, $l13);
if ($t583) { break 1; }
$t584 = F724::run($l3, $l4, $l8);
$l6 = $t584;
$t585 = F724::run($l3, $l4, __add64($l8, 4));
$l82 = $t585 & 65535;
$l83 = __add64($l13, ($l82 << (1 & 63)));
$t586 = __ltu64($l83, $l13);
if ($t586) { break 11; }
$t587 = !__ltu64($l12, $l83);
if ($t587) { break 4; }
} while (false);
$l9 = __add64($l9, 1);
$l7 = ($l7 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t588 = __loadI64($l2 + 1592);
$t589 = ($t588 === 0);
if ($t589) { break 1; }
F70::run($l48);
} while (false);
$t590 = __ltu64($l64, 2);
if ($t590) { break 16; }
$l3 = 0;
$l4 = 0;
F138::run(($l2 + 344) & 0xFFFFFFFF, 0, 0, 0, 8, $l64, 0, 2126141843);
$t591 = __loadI32($l2 + 344);
$l11 = $t591;
$t592 = __loadI64($l2 + 360);
$l8 = $t592;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t593 = ($l64 === $l4);
if ($t593) { break 14; }
$l7 = ($l10 + $l3) & 0xFFFFFFFF;
$t594 = __loadI6416U((($l7 + 4) & 0xFFFFFFFF));
$t595 = __loadI6432U($l7);
$t596 = __loadI6416U((($l7 + 6) & 0xFFFFFFFF));
$l9 = (($t594 << (16 & 63)) | ($t595 << (32 & 63))) | $t596;
do {
$t597 = __ltu64($l4, $l8);
if ($t597) { break 1; }
F68::run(($l2 + 328) & 0xFFFFFFFF, $l11, $l4, $l8, 8, 2126141843);
$t598 = __loadI32($l2 + 328);
$l11 = $t598;
$t599 = __loadI64($l2 + 336);
$l8 = $t599;
} while (false);
__storeI64((($l11 + $l3) & 0xFFFFFFFF), $l9);
$l4 = __add64($l4, 1);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l9 = __add64($l9, 1);
$l105 = __add64($l104, $l65);
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l65 = __add64($l105, ($l13 << (1 & 63)));
do {
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t600 = ($l82 === $l13);
if ($t600) { continue 11; }
$t601 = F724::run($l3, $l4, $l65);
$l83 = __add64($l8, ($t601 & 65535));
$t602 = __ltu64($l83, $l8);
if ($t602) { break 2; }
F732::run(($l2 + 1488) & 0xFFFFFFFF, $l3, $l4, $l12, 7, $l6, $l83);
do {
do {
$t603 = __loadI3216U($l2 + 1488);
$t604 = ($t603 !== 4);
if ($t604) { break 1; }
$t605 = __loadI64($l2 + 1496);
$l83 = $t605;
$l88 = __add64($l83, 6);
$t606 = __ltu64($l88, $l83);
if ($t606) { break 5; }
$t607 = __ltu64($l12, $l88);
if ($t607) { break 1; }
$t608 = F724::run($l3, $l4, $l83);
$t609 = (($t608 & 65535) !== 1);
if ($t609) { break 1; }
$t610 = F724::run($l3, $l4, __add64($l83, 2));
$l90 = __add64($l83, ($t610 & 65535));
$t611 = __ltu64($l90, $l83);
if ($t611) { break 6; }
$t612 = F724::run($l3, $l4, __add64($l83, 4));
$l84 = $t612 & 65535;
$l87 = __add64($l88, ($l84 << (1 & 63)));
$t613 = __ltu64($l87, $l88);
if ($t613) { break 7; }
$t614 = !__ltu64($l12, $l87);
if ($t614) { break 2; }
} while (false);
$l13 = __add64($l13, 1);
$l65 = __add64($l65, 2);
continue 2;
} while (false);
break;
}
$l87 = __add64($l90, 4);
$t615 = __ltu64($l87, $l90);
if ($t615) { break 5; }
$l89 = 0;
do {
$t616 = !__ltu64($l103, $l87);
if ($t616) { break 1; }
$l93 = 0;
$l101 = 1;
$l85 = 0;
break 9;
} while (false);
$t617 = F724::run($l3, $l4, $l90);
$l7 = $t617;
$t618 = F724::run($l3, $l4, __add64($l90, 2));
$l91 = $t618 & 65535;
$l93 = 0;
$l85 = 0;
$l92 = 0;
do {
do {
$t619 = (($l7 & 65535) + 4294967295) & 0xFFFFFFFF;
if ($t619 === 0) { break 1; } elseif ($t619 === 1) { break 2; } else { break 9; }
} while (false);
$l92 = 0;
$t620 = __ltu64($l103, (__add64(($l91 << (1 & 63)), $l87)));
if ($t620) { break 8; }
$l92 = 0;
$l93 = 0;
$l7 = 0;
$l65 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t621 = ($l91 !== $l65);
if ($t621) { break 1; }
$l85 = $l91;
break 10;
} while (false);
$t622 = F724::run($l3, $l4, $l87);
$l47 = $t622;
do {
$t623 = __ltu64($l65, $l92);
if ($t623) { break 1; }
F68::run(($l2 + 384) & 0xFFFFFFFF, $l93, $l65, $l92, 2, 2025561743);
$t624 = __loadI32($l2 + 384);
$l93 = $t624;
$t625 = __loadI64($l2 + 392);
$l92 = $t625;
} while (false);
__storeI3216((($l93 + $l7) & 0xFFFFFFFF), $l47);
$l65 = __add64($l65, 1);
$l87 = __add64($l87, 2);
$l7 = ($l7 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l92 = 0;
$t626 = __ltu64($l103, (__add64((__mul64($l91, 6)), $l87)));
if ($t626) { break 7; }
$l90 = __add64($l90, 6);
$l93 = 0;
$l85 = 0;
$l87 = 0;
$l92 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l65 = __add64($l90, (__mul64($l87, 6)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t627 = ($l91 === $l87);
if ($t627) { break 9; }
$t628 = F724::run($l3, $l4, __add64($l65, -2));
$l7 = $t628;
do {
do {
$t629 = F724::run($l3, $l4, $l65);
$l47 = $t629 & 65535;
$l7 = $l7 & 65535;
$t630 = ($l47 < $l7);
if ($t630) { break 1; }
$t631 = __ltu64((__add64($l85, ((((($l47 - $l7) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF)))), 65537);
if ($t631) { break 2; }
} while (false);
$l87 = __add64($l87, 1);
$l65 = __add64($l65, 6);
continue 2;
} while (false);
break;
}
$l87 = __add64($l87, 1);
$l55 = ($l47 + 1) & 0xFFFFFFFF;
$l47 = ((($l85 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t632 = ($l55 === $l7);
if ($t632) { continue 2; }
do {
$t633 = __ltu64($l85, $l92);
if ($t633) { break 1; }
$t634 = ($l85 === -1);
if ($t634) { break 9; }
F68::run(($l2 + 400) & 0xFFFFFFFF, $l93, $l85, $l92, 2, 2025561743);
$t635 = __loadI32($l2 + 400);
$l93 = $t635;
$t636 = __loadI64($l2 + 408);
$l92 = $t636;
} while (false);
__storeI3216((($l93 + $l47) & 0xFFFFFFFF), $l7);
$l47 = ($l47 + 2) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l85 = __add64($l85, 1);
continue 1;
}
break;
}
} while (false);
F38::run(1063070921, 100);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1063070921, 119);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1063070921, 137);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1063070921, 155);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1012780871, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1012780871, 148);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l85 = (__ltu64($l85, $l84)) ? $l85 : $l84;
$l101 = (int)(($l92 === 0));
} while (false);
$l13 = __add64($l13, 1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l90 = __add64($l88, ($l89 << (1 & 63)));
$l7 = ($l93 + (((($l89 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t637 = ($l85 === $l89);
if ($t637) { break 1; }
$t638 = __loadI3216U($l7);
$l47 = $t638;
$t639 = F724::run($l3, $l4, $l90);
$l65 = __add64($l83, ($t639 & 65535));
$t640 = !__ltu64($l65, $l83);
if ($t640) { break 2; }
F38::run(1063070921, 187);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t641 = $l101;
if ($t641) { continue 5; }
F70::run($l93);
continue 5;
} while (false);
$l87 = __add64($l65, 2);
$t642 = __ltu64($l87, $l65);
if ($t642) { break 2; }
do {
do {
$t643 = __ltu64($l12, $l87);
if ($t643) { break 1; }
$t644 = F724::run($l3, $l4, $l65);
$l92 = $t644 & 65535;
$l84 = __add64($l87, ($l92 << (1 & 63)));
$t645 = __ltu64($l84, $l87);
if ($t645) { break 8; }
$t646 = !__ltu64($l12, $l84);
if ($t646) { break 2; }
} while (false);
$l89 = __add64($l89, 1);
$l7 = ($l7 + 2) & 0xFFFFFFFF;
$l90 = __add64($l90, 2);
continue 2;
} while (false);
break;
}
$l89 = __add64($l89, 1);
$l106 = $l47;
$l100 = ($l47 << (16 & 31)) & 0xFFFFFFFF;
$l84 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t647 = ($l84 === $l92);
if ($t647) { continue 3; }
$t648 = F724::run($l3, $l4, __add64(($l84 << (1 & 63)), $l87));
$l90 = __add64($l65, ($t648 & 65535));
$t649 = __ltu64($l90, $l65);
if ($t649) { break 7; }
$l91 = __add64($l90, 4);
$t650 = __ltu64($l91, $l90);
if ($t650) { break 8; }
$l84 = __add64($l84, 1);
$t651 = __ltu64($l12, $l91);
if ($t651) { continue 1; }
$t652 = F724::run($l3, $l4, $l90);
$l55 = $t652;
$t653 = F724::run($l3, $l4, __add64($l90, 2));
$t654 = (($t653 & 65535) !== 2);
if ($t654) { continue 1; }
$l107 = __add64($l90, 6);
$t655 = __ltu64($l107, $l90);
if ($t655) { break 9; }
$t656 = __ltu64($l12, $l107);
if ($t656) { continue 1; }
$t657 = F724::run($l3, $l4, $l91);
$l94 = $t657;
$l7 = $l41 & 65535;
$t658 = ($l7 <= $l47);
if ($t658) { continue 1; }
$l86 = $l94 & 65535;
$t659 = ($l7 <= $l86);
if ($t659) { continue 1; }
$t660 = ($l7 <= ($l55 & 65535));
if ($t660) { continue 1; }
$t661 = F734::run($l3, $l4, $l63, $l62, $l61, $l106);
$l7 = $t661;
$t662 = F734::run($l3, $l4, $l63, $l62, $l61, $l94 & 65535);
$l94 = $t662;
$t663 = F734::run($l3, $l4, $l63, $l62, $l61, $l55 & 65535);
$l99 = (($t663 & 65535) - ((($l94 & 65535) + ($l7 & 65535)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t664 = ((($l99 + 32768) & 0xFFFFFFFF) > 65535);
if ($t664) { continue 1; }
$l86 = $l100 | $l86;
$l90 = -1;
$l7 = $l10;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l90 = __add64($l90, 1);
$t665 = ($l64 === $l90);
if ($t665) { break 2; }
$t666 = __loadI32($l7);
$l94 = $t666;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$t667 = ($l94 === $l86);
if ($t667) { continue 3; }
continue 1;
}
} while (false);
do {
$t668 = __ltu64($l64, $l102);
if ($t668) { break 1; }
$t669 = ($l64 === -1);
if ($t669) { break 11; }
F68::run(($l2 + 368) & 0xFFFFFFFF, $l10, $l64, $l102, 8, 2126141843);
$t670 = __loadI32($l2 + 368);
$l10 = $t670;
$t671 = __loadI64($l2 + 376);
$l102 = $t671;
} while (false);
$l7 = ($l10 + (((($l64 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI3216($l7 + 6, $l99);
__storeI3216($l7 + 4, $l55);
__storeI32($l7, $l86);
$l64 = __add64($l64, 1);
continue 1;
}
} while (false);
break;
}
break;
}
break;
}
F38::run(1063070921, 202);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1063070921, 216);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1063070921, 230);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1063070921, 245);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1063070921, 267);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1063070921, 356);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1063070921, 81);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1063070921, 61);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1063070921, 46);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1063070921, 51);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1063070921, 52);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F735::run($l11, $l64);
$l4 = $l64;
$l7 = $l11;
$l3 = $l10;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t672 = ($l4 === 0);
if ($t672) { break 2; }
$t673 = __loadI64($l7);
$l9 = $t673;
__storeI6416((($l3 + 6) & 0xFFFFFFFF), $l9);
__storeI6416((($l3 + 4) & 0xFFFFFFFF), __shru64($l9, 16));
__storeI6432($l3, __shru64($l9, 32));
$l4 = __add64($l4, -1);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t674 = ($l8 === 0);
if ($t674) { break 3; }
break 2;
} while (false);
$l102 = 0;
$t675 = __loadI64($l2 + 1592);
$t676 = ($t675 === 0);
if ($t676) { break 2; }
$l64 = 0;
$l10 = 0;
$t677 = __loadI32($l2 + 1576);
$l11 = $t677;
$l102 = 0;
} while (false);
F70::run($l11);
} while (false);
F728::run(($l2 + 1576) & 0xFFFFFFFF, $l5, $l17, 1195656518);
$t678 = __loadI32($l2 + 1588);
$l7 = $t678;
$t679 = __loadI32($l2 + 1592);
$l11 = $t679;
$t680 = __loadI328U($l2 + 1576);
$l6 = $t680;
$t681 = F736::run($l51, $l31);
$l3 = $t681;
$t682 = F736::run($l50, $l31);
$l5 = $t682;
$t683 = F736::run($l37, $l31);
$l47 = $t683;
$t684 = F736::run($l38, $l31);
$l37 = $t684;
$t685 = F736::run($l39, $l31);
$l48 = $t685;
$t686 = F736::run($l46, $l31);
$l38 = $t686;
$t687 = F736::run($l45, $l31);
$l39 = $t687;
$t688 = F736::run($l32, $l31);
$l32 = $t688;
$t689 = F736::run($l33, $l31);
$l33 = $t689;
$t690 = F736::run($l34, $l31);
$l34 = $t690;
$t691 = F736::run($l35, $l31);
$l35 = $t691;
__fill($__bloodpdfEngineM, $l26, 0, 264);
$l4 = 0;
__storeI64($l25 + 8, 0);
__storeI64($l25, 0);
__storeI64($l2 + 840, $l72);
__storeI64($l2 + 832, $l73);
__storeI32($l2 + 828, 0);
__storeI32($l2 + 824, $l28);
__storeI64($l2 + 816, $l67);
__storeI64($l2 + 808, $l68);
__storeI32($l2 + 804, 0);
__storeI32($l2 + 800, $l49);
__storeI64($l2 + 792, $l66);
__storeI64($l2 + 784, $l69);
__storeI32($l2 + 780, 0);
__storeI32($l2 + 776, $l60);
$t692 = __loadI64($l1);
__storeI64($l2 + 680, $t692);
$t693 = __loadI64($l1 + 8);
__storeI64($l2 + 688, $t693);
$t694 = __loadI64($l1 + 16);
__storeI64($l2 + 696, $t694);
__storeI64($l2 + 720, $l14);
__storeI64($l2 + 712, $l17);
__storeI32($l2 + 708, 0);
__storeI32($l2 + 704, $l21);
__storeI3216($l2 + 1340, $l43);
__storeI3216($l2 + 1338, $l40);
__storeI3216($l2 + 1336, $l41);
__storeI3216($l2 + 1334, $l36);
__storeI3216($l2 + 1332, $l31);
$t695 = __loadI64($l2 + 1464);
__storeI64($l2 + 728, $t695);
$t696 = __loadI64($l2 + 1472);
__storeI64($l2 + 736, $t696);
$t697 = __loadI64($l2 + 1480);
__storeI64($l2 + 744, $t697);
$t698 = __loadI64($l2 + 1440);
__storeI64($l2 + 752, $t698);
$t699 = __loadI64($l2 + 1448);
__storeI64($l2 + 760, $t699);
$t700 = __loadI64($l2 + 1456);
__storeI64($l2 + 768, $t700);
$l1 = ($l44 | ((int)(($l52 != (0.0))))) & 1;
__storeI328($l2 + 1346, $l1);
__storeI3216($l2 + 1344, $l5);
__storeI3216($l2 + 1342, $l3);
__storeI3216($l2 + 676, $l5);
__storeI3216($l2 + 674, $l3);
__storeI3216($l2 + 672, $l42);
__storeI3216($l2 + 670, $l35);
__storeI3216($l2 + 668, $l34);
__storeI3216($l2 + 666, $l33);
__storeI3216($l2 + 664, $l32);
__storeI3216($l2 + 662, $l39);
__storeI3216($l2 + 660, $l38);
__storeI3216($l2 + 658, $l48);
__storeI3216($l2 + 656, $l37);
__storeI3216($l2 + 654, $l47);
__storeI3216($l2 + 652, 1000);
__storeI32($l2 + 648, ($l1) ? ($l53 | 64) : $l53);
__storeF64($l2 + 640, $l52);
$l1 = (int)(($l6 === 1));
__storeI32($l2 + 1308, ($l1) ? $l11 : 0);
__storeI32($l2 + 1304, ($l1) ? $l7 : 0);
__storeI32($l2 + 1300, $l58);
__storeI32($l2 + 1296, $l57);
__storeI32($l2 + 1292, $l29);
__storeI32($l2 + 1288, $l30);
__storeI32($l2 + 1284, $l15);
__storeI32($l2 + 1280, $l16);
__storeI32($l2 + 1276, $l27);
__storeI32($l2 + 1272, $l23);
__storeI32($l2 + 848, $l70);
__storeI32($l2 + 852, 0);
__storeI64($l2 + 856, $l74);
__storeI64($l2 + 864, $l71);
__storeI32($l2 + 872, $l59);
__storeI32($l2 + 876, 0);
__storeI64($l2 + 880, $l76);
__storeI64($l2 + 888, $l75);
__storeI32($l2 + 896, $l10);
__storeI32($l2 + 900, 0);
__storeI64($l2 + 904, $l64);
__storeI64($l2 + 912, $l102);
__storeI32($l2 + 920, $l56);
__storeI32($l2 + 924, 0);
__storeI64($l2 + 928, $l78);
__storeI64($l2 + 936, $l79);
__storeI32($l2 + 1312, 0);
__storeI328($l2 + 1349, 0);
__storeI3216($l2 + 1347, 0);
__storeI64($l2 + 1248, $l81);
__storeI64($l2 + 1240, $l81);
__storeI32($l2 + 1236, 0);
__storeI32($l2 + 1232, $l80);
__storeI64($l2 + 1224, $l77);
__storeI64($l2 + 1216, $l77);
__storeI32($l2 + 1212, 0);
__storeI32($l2 + 1208, $l54);
__storeI64($l2 + 1256, 0);
__storeI64($l2 + 1264, 0);
do {
$t701 = __loadI3216U($l2 + 1336);
$l3 = $t701;
$t702 = ($l3 > 8192);
if ($t702) { break 1; }
$l8 = $l3;
$l1 = 0;
$l9 = 0;
$l17 = 0;
$l5 = 0;
do {
$t703 = ($l3 === 0);
if ($t703) { break 1; }
F138::run(($l2 + 304) & 0xFFFFFFFF, 0, 0, 0, 2, $l8, 0, 3665366707);
$t704 = __loadI32($l2 + 304);
$l5 = $t704;
$t705 = __loadI64($l2 + 320);
$l17 = $t705;
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t706 = ($l8 === $l9);
if ($t706) { break 2; }
$t707 = F222::run(($l2 + 640) & 0xFFFFFFFF, ($l9 & 0xFFFFFFFF));
$t708 = __loadI3216U($l2 + 1332);
$t709 = F737::run($t707, $t708);
$l3 = $t709;
do {
$t710 = __ltu64($l9, $l17);
if ($t710) { break 1; }
F68::run(($l2 + 288) & 0xFFFFFFFF, $l5, $l9, $l17, 2, 3665366707);
$t711 = __loadI32($l2 + 288);
$l5 = $t711;
$t712 = __loadI64($l2 + 296);
$l17 = $t712;
} while (false);
__storeI3216((($l5 + $l1) & 0xFFFFFFFF), $l3);
$l9 = __add64($l9, 1);
$l1 = ($l1 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t713 = __loadI64($l2 + 1056);
$t714 = ($t713 === 0);
if ($t714) { break 1; }
$t715 = __loadI6432U($l2 + 1040);
F70::run($t715);
} while (false);
__storeI64($l2 + 1056, $l17);
__storeI64($l2 + 1048, $l8);
__storeI32($l2 + 1044, 0);
__storeI32($l2 + 1040, $l5);
} while (false);
F138::run(($l2 + 264) & 0xFFFFFFFF, 0, 0, 0, 2, 128, 0, 3665366707);
$t716 = __loadI64($l2 + 280);
$l17 = $t716;
$t717 = __loadI32($l2 + 264);
$l15 = $t717;
F138::run(($l2 + 240) & 0xFFFFFFFF, 0, 0, 0, 2, 128, 0, 3665366707);
$t718 = __loadI32($l2 + 240);
$l16 = $t718;
$t719 = __loadI64($l2 + 256);
$l14 = $t719;
$l1 = 0;
$l3 = 0;
$l7 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t720 = ($l4 === 128);
if ($t720) { break 2; }
$t721 = F183::run(($l2 + 640) & 0xFFFFFFFF, $l3);
$l5 = $t721;
do {
$t722 = __ltu64($l4, $l17);
if ($t722) { break 1; }
F68::run(($l2 + 224) & 0xFFFFFFFF, $l15, $l4, $l17, 2, 3665366707);
$t723 = __loadI32($l2 + 224);
$l15 = $t723;
$t724 = __loadI64($l2 + 232);
$l17 = $t724;
} while (false);
__storeI3216((($l15 + $l1) & 0xFFFFFFFF), $l5);
$t725 = F738::run(($l2 + 640) & 0xFFFFFFFF, $l5);
$l10 = $t725;
do {
$t726 = __ltu64($l4, $l14);
if ($t726) { break 1; }
F68::run(($l2 + 208) & 0xFFFFFFFF, $l16, $l4, $l14, 2, 3665366707);
$t727 = __loadI32($l2 + 208);
$l16 = $t727;
$t728 = __loadI64($l2 + 216);
$l14 = $t728;
} while (false);
__storeI3216((($l16 + $l1) & 0xFFFFFFFF), $l10);
$l7 = ((((int)(($l3 < 32))) | ((int)(($l1 === 254)))) | ((int)((($l5 & 65535) !== 0)))) & $l7;
$l4 = __add64($l4, 1);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l1 = ($l1 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l4 = 0;
F138::run(($l2 + 184) & 0xFFFFFFFF, 0, 0, 0, 2, 256, 0, 3665366707);
$l1 = 1536;
$t729 = __loadI32($l2 + 184);
$l6 = $t729;
$t730 = __loadI64($l2 + 200);
$l9 = $t730;
$l3 = 0;
$l5 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t731 = ($l4 === 256);
if ($t731) { break 2; }
$t732 = F183::run(($l2 + 640) & 0xFFFFFFFF, $l1);
$l10 = $t732;
$l11 = (int)((($l10 & 65535) !== 0));
do {
$t733 = __ltu64($l4, $l9);
if ($t733) { break 1; }
F68::run(($l2 + 168) & 0xFFFFFFFF, $l6, $l4, $l9, 2, 3665366707);
$t734 = __loadI32($l2 + 168);
$l6 = $t734;
$t735 = __loadI64($l2 + 176);
$l9 = $t735;
} while (false);
$l5 = $l11 | $l5;
__storeI3216((($l6 + $l3) & 0xFFFFFFFF), $l10);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l3 = ($l3 + 2) & 0xFFFFFFFF;
$l4 = __add64($l4, 1);
continue 1;
}
} while (false);
do {
do {
$t736 = (($l5 & 1) === 0);
if ($t736) { break 1; }
do {
$t737 = __loadI64($l2 + 1008);
$t738 = ($t737 === 0);
if ($t738) { break 1; }
$t739 = __loadI6432U($l2 + 992);
F70::run($t739);
} while (false);
__storeI64($l2 + 1008, $l9);
__storeI64($l2 + 1000, 256);
__storeI32($l2 + 996, 0);
__storeI32($l2 + 992, $l6);
break 2;
} while (false);
$t740 = ($l9 === 0);
if ($t740) { break 1; }
F70::run($l6);
} while (false);
$l22 = 0;
$t741 = __loadI32($l2 + 896);
$l10 = $t741;
$t742 = __loadI64($l2 + 904);
$l13 = $t742;
$l12 = 0;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l10 + (((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t743 = ($l13 === $l4);
if ($t743) { break 2; }
$l4 = __add64($l4, 1);
$t744 = __loadI32($l1);
$l3 = $t744;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l3 = $l3 >> (16 & 31);
$t745 = ($l3 === 0);
if ($t745) { continue 1; }
break;
}
$l9 = 32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l15 + (((($l9 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = $l9;
$t746 = ($l8 === 127);
if ($t746) { continue 4; }
$l9 = __add64($l8, 1);
$t747 = __loadI3216U($l1);
$l5 = $t747;
$l1 = ($l1 + 2) & 0xFFFFFFFF;
$t748 = ($l5 !== $l3);
if ($t748) { continue 1; }
break;
}
do {
$t749 = __ltu64(63, $l8);
if ($t749) { break 1; }
$l22 = (1 << ($l8 & 63)) | $l22;
continue 2;
} while (false);
$l12 = (1 << ((__add64($l8, -64)) & 63)) | $l12;
continue 1;
}
} while (false);
break;
}
$l1 = 0;
$l4 = 0;
F138::run(($l2 + 144) & 0xFFFFFFFF, 0, 0, 0, 2, 128, 0, 3665366707);
$l3 = 128;
$t750 = __loadI32($l2 + 144);
$l10 = $t750;
$t751 = __loadI64($l2 + 160);
$l9 = $t751;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t752 = ($l4 === 128);
if ($t752) { break 2; }
$t753 = F183::run(($l2 + 640) & 0xFFFFFFFF, $l3);
$l5 = $t753;
do {
$t754 = __ltu64($l4, $l9);
if ($t754) { break 1; }
F68::run(($l2 + 128) & 0xFFFFFFFF, $l10, $l4, $l9, 2, 3665366707);
$t755 = __loadI32($l2 + 128);
$l10 = $t755;
$t756 = __loadI64($l2 + 136);
$l9 = $t756;
} while (false);
__storeI3216((($l10 + $l1) & 0xFFFFFFFF), $l5);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l1 = ($l1 + 2) & 0xFFFFFFFF;
$l4 = __add64($l4, 1);
continue 1;
}
} while (false);
do {
$t757 = __loadI64($l2 + 1032);
$t758 = ($t757 === 0);
if ($t758) { break 1; }
$t759 = __loadI6432U($l2 + 1016);
F70::run($t759);
} while (false);
__storeI64($l2 + 1032, $l9);
__storeI64($l2 + 1024, 128);
__storeI32($l2 + 1020, 0);
__storeI32($l2 + 1016, $l10);
do {
$t760 = __loadI64($l2 + 960);
$t761 = ($t760 === 0);
if ($t761) { break 1; }
$t762 = __loadI6432U($l2 + 944);
F70::run($t762);
} while (false);
__storeI64($l2 + 960, $l17);
__storeI64($l2 + 952, 128);
__storeI32($l2 + 948, 0);
__storeI32($l2 + 944, $l15);
do {
$t763 = __loadI64($l2 + 984);
$t764 = ($t763 === 0);
if ($t764) { break 1; }
$t765 = __loadI6432U($l2 + 968);
F70::run($t765);
} while (false);
__storeI64($l2 + 1264, $l12);
__storeI64($l2 + 1256, $l22);
__storeI64($l2 + 984, $l14);
__storeI64($l2 + 976, 128);
__storeI32($l2 + 972, 0);
__storeI32($l2 + 968, $l16);
__storeI328($l2 + 1347, $l7 & 1);
$t766 = __loadI64($l2 + 880);
$t767 = __loadI64($l2 + 856);
__storeI328($l2 + 1348, (int)((($t766 | $t767) !== 0)));
$t768 = __loadI32($l2 + 680);
$t769 = __loadI64($l2 + 688);
$l8 = $t769;
$l5 = (($l8 === 0)) ? 437376 : $t768;
$t770 = __loadI3216U($l2 + 1336);
$l16 = $t770;
$l13 = $l16 & 65535;
do {
$t771 = __loadI6432U($l2 + 1304);
$l17 = $t771;
$t772 = ($l17 === 0);
if ($t772) { break 1; }
$t773 = __loadI32($l2 + 1308);
$l7 = $t773;
$t774 = ($l7 < 6);
if ($t774) { break 1; }
$l12 = __add64($l7, $l17);
$t775 = __ltu64($l8, $l12);
if ($t775) { break 1; }
do {
$t776 = F724::run($l5, $l8, __add64($l17, 4));
$l1 = $t776;
$t777 = (($l1 & 65535) === 0);
if ($t777) { break 1; }
$t778 = (($l16 & 65535) > 8192);
if ($t778) { break 1; }
$l4 = __add64(($l1 & 65535), $l17);
$l19 = __add64($l4, 4);
$t779 = __ltu64($l12, $l19);
if ($t779) { break 1; }
do {
do {
$t780 = $l16 & 65535;
if ($t780) { break 1; }
$l10 = 0;
break 2;
} while (false);
$t781 = F721::run($l13, 1, 3952531833);
$l10 = ($t781 & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t782 = F724::run($l5, $l8, $l4);
$t783 = (($t782 & 65535) + 4294967295) & 0xFFFFFFFF;
if ($t783 === 0) { break 1; } elseif ($t783 === 1) { break 2; } else { break 3; }
} while (false);
$l14 = __add64($l4, 6);
$t784 = __ltu64($l12, $l14);
if ($t784) { break 2; }
$t785 = F724::run($l5, $l8, __add64($l4, 2));
$l1 = $t785;
$t786 = F724::run($l5, $l8, $l19);
$l4 = $t786 & 65535;
$t787 = __ltu64($l12, (__add64(($l4 << (1 & 63)), $l14)));
if ($t787) { break 2; }
$l9 = $l1 & 65535;
$l1 = ($l10 + ($l1 & 65535)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t788 = ($l4 === 0);
if ($t788) { break 3; }
do {
$t789 = !__ltu64($l9, $l13);
if ($t789) { break 1; }
$t790 = F724::run($l5, $l8, $l14);
__storeI328($l1, $t790);
} while (false);
$l4 = __add64($l4, -1);
$l9 = __add64($l9, 1);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l14 = __add64($l14, 2);
continue 1;
}
} while (false);
$t791 = F724::run($l5, $l8, __add64($l4, 2));
$l20 = $t791 & 65535;
$t792 = __ltu64($l12, (__add64((__mul64($l20, 6)), $l19)));
if ($t792) { break 1; }
$l11 = $l16 & 65535;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t793 = ($l9 === $l20);
if ($t793) { break 2; }
$l14 = __add64((__mul64($l9, 6)), $l19);
$t794 = F724::run($l5, $l8, $l14);
$l1 = $t794;
$t795 = F724::run($l5, $l8, __add64($l14, 2));
$l3 = $t795;
$l4 = ((($l3 & 65535) < $l11)) ? (__add64(($l3 & 65535), 1)) : $l13;
$l22 = __sub64($l4, ($l1 & 65535));
$l4 = (__ltu64($l4, $l22)) ? 0 : $l22;
$l1 = ($l10 + ($l1 & 65535)) & 0xFFFFFFFF;
$t796 = F724::run($l5, $l8, __add64($l14, 4));
$l3 = $t796;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t797 = ($l4 === 0);
if ($t797) { break 2; }
__storeI328($l1, $l3);
$l4 = __add64($l4, -1);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l9 = __add64($l9, 1);
continue 1;
}
} while (false);
do {
$t798 = __loadI64($l2 + 1080);
$t799 = ($t798 === 0);
if ($t799) { break 1; }
$t800 = __loadI6432U($l2 + 1064);
F70::run($t800);
} while (false);
__storeI64($l2 + 1080, $l13);
__storeI64($l2 + 1072, $l13);
__storeI32($l2 + 1068, 0);
__storeI32($l2 + 1064, $l10);
} while (false);
$t801 = ($l7 < 14);
if ($t801) { break 1; }
$t802 = F724::run($l5, $l8, __add64($l17, 12));
$l1 = $t802;
$t803 = (($l1 & 65535) === 0);
if ($t803) { break 1; }
$l17 = __add64(($l1 & 65535), $l17);
$l9 = __add64($l17, 4);
$t804 = __ltu64($l12, $l9);
if ($t804) { break 1; }
__storeI6432($l2 + 1312, $l17);
$t805 = F724::run($l5, $l8, __add64($l17, 2));
$l3 = $t805;
$t806 = (($l3 & 65535) === 0);
if ($t806) { break 1; }
$t807 = (($l16 & 65535) > 4096);
if ($t807) { break 1; }
$t808 = __ltu64($l12, (__add64((($l3 & 65535) << (2 & 63)), $l9)));
if ($t808) { break 1; }
do {
do {
$t809 = $l16 & 65535;
if ($t809) { break 1; }
$l1 = 0;
break 2;
} while (false);
$t810 = F721::run($l13, 8, 3952531833);
$l1 = ($t810 & 0xFFFFFFFF);
} while (false);
$l3 = $l3 & 65535;
$l14 = ((($l3 < 64)) ? $l3 : 64);
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t811 = ($l14 === $l4);
if ($t811) { break 2; }
$t812 = F723::run($l5, $l8, $l9);
F733::run(($l2 + 1576) & 0xFFFFFFFF, $l5, $l8, __add64($l17, $t812), $l12, 1 << ($l4 & 63), $l1, $l13);
$l9 = __add64($l9, 4);
$l4 = __add64($l4, 1);
continue 1;
}
} while (false);
do {
$t813 = __loadI64($l2 + 1104);
$t814 = ($t813 === 0);
if ($t814) { break 1; }
$t815 = __loadI6432U($l2 + 1088);
F70::run($t815);
} while (false);
__storeI64($l2 + 1104, $l13);
__storeI64($l2 + 1096, $l13);
__storeI32($l2 + 1092, 0);
__storeI32($l2 + 1088, $l1);
} while (false);
do {
do {
do {
$t816 = __loadI6432U($l2 + 1296);
$l14 = $t816;
$t817 = ($l14 === 0);
if ($t817) { break 1; }
$t818 = __loadI32($l2 + 1300);
$l1 = $t818;
$t819 = ($l1 < 10);
if ($t819) { break 1; }
$l12 = __add64($l1, $l14);
$t820 = __ltu64($l8, $l12);
if ($t820) { break 1; }
$t821 = F724::run($l5, $l8, __add64($l14, 8));
$l4 = __add64(($t821 & 65535), $l14);
$l9 = __add64($l4, 2);
$t822 = __ltu64($l12, $l9);
if ($t822) { break 1; }
$t823 = F724::run($l5, $l8, $l4);
$l6 = $t823;
$t824 = (($l6 & 65535) === 0);
if ($t824) { break 1; }
$l20 = $l6 & 65535;
$t825 = __ltu64($l12, (__add64(($l20 << (1 & 63)), $l9)));
if ($t825) { break 1; }
F138::run(($l2 + 104) & 0xFFFFFFFF, 0, 0, 0, 4, __mul64($l20, 5), 0, 3952531833);
$t826 = __loadI64($l2 + 120);
$l87 = $t826;
$t827 = __loadI32($l2 + 104);
$l23 = $t827;
$t828 = F721::run($l20, 4, 3952531833);
$l21 = ($t828 & 0xFFFFFFFF);
$l89 = __add64($l4, 6);
$l88 = __add64($l4, 2);
$t829 = __loadI3216U((($l15 + 64) & 0xFFFFFFFF));
$l15 = $t829;
$l9 = 0;
$l26 = 0;
$l19 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l17 = __add64($l88, ($l9 << (1 & 63)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t830 = ($l20 === $l9);
if ($t830) { break 3; }
do {
do {
$t831 = F724::run($l5, $l8, $l17);
$l65 = $t831 & 65535;
$l22 = __add64($l4, $l65);
$l18 = __add64($l22, 6);
$t832 = __ltu64($l12, $l18);
if ($t832) { break 1; }
$t833 = F724::run($l5, $l8, $l22);
$l3 = $t833;
$t834 = F724::run($l5, $l8, __add64($l22, 2));
$l1 = $t834;
$t835 = F724::run($l5, $l8, __add64($l22, 4));
$l64 = $t835 & 65535;
$l18 = __add64(($l64 << (1 & 63)), $l18);
$t836 = !__ltu64($l12, $l18);
if ($t836) { break 2; }
} while (false);
$l9 = __add64($l9, 1);
$l17 = __add64($l17, 2);
continue 2;
} while (false);
break;
}
$l28 = 0;
do {
$t837 = (($l1 & 16) === 0);
if ($t837) { break 1; }
$t838 = __ltu64($l12, (__add64($l18, 2)));
if ($t838) { break 1; }
$t839 = F724::run($l5, $l8, $l18);
$l28 = $t839 & 65535;
} while (false);
$l68 = __add64($l9, 1);
$l29 = $l1 & 65535;
$l84 = __divu64($l19, 5);
$l90 = __add64($l89, $l65);
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l65 = __add64($l90, ($l17 << (1 & 63)));
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t840 = ($l64 === $l17);
if ($t840) { break 2; }
$t841 = F724::run($l5, $l8, $l65);
F732::run(($l2 + 1576) & 0xFFFFFFFF, $l5, $l8, $l12, 7, $l3, __add64($l22, ($t841 & 65535)));
do {
do {
$t842 = __loadI3216U($l2 + 1576);
$l1 = $t842;
$t843 = ($l1 > 6);
if ($t843) { break 1; }
$t844 = ((((1 << ($l1 & 31)) & 0xFFFFFFFF) & 118) === 0);
if ($t844) { break 1; }
$t845 = __loadI64($l2 + 1584);
$l18 = $t845;
$l83 = __add64($l18, 6);
$t846 = __ltu64($l83, $l18);
if ($t846) { break 5; }
$t847 = __ltu64($l12, $l83);
if ($t847) { break 1; }
$t848 = F724::run($l5, $l8, $l18);
$l7 = $t848;
do {
do {
do {
do {
$t849 = ($l1 !== 5);
if ($t849) { break 1; }
$t850 = (($l7 & 65535) === 3);
if ($t850) { break 2; }
} while (false);
$t851 = F724::run($l5, $l8, __add64($l18, 2));
$l83 = $t851 & 65535;
do {
$t852 = ($l1 !== 6);
if ($t852) { break 1; }
$t853 = (($l7 & 65535) === 3);
if ($t853) { break 3; }
} while (false);
$l82 = __add64($l18, $l83);
break 3;
} while (false);
$l82 = 0;
$t854 = F724::run($l5, $l8, __add64($l18, 2));
$t855 = (($t854 & 65535) === 0);
if ($t855) { break 2; }
$t856 = __ltu64($l12, (__add64($l18, 8)));
if ($t856) { break 2; }
$t857 = F724::run($l5, $l8, $l83);
$l82 = __add64($l18, ($t857 & 65535));
break 2;
} while (false);
$l82 = 0;
$l83 = __add64($l18, ($l83 << (1 & 63)));
$t858 = __ltu64($l12, (__add64($l83, 8)));
if ($t858) { break 1; }
$l83 = __add64($l83, 4);
$t859 = F724::run($l5, $l8, $l83);
$t860 = (($t859 & 65535) === 0);
if ($t860) { break 1; }
$t861 = F724::run($l5, $l8, __add64($l83, 2));
$l82 = __add64($l18, ($t861 & 65535));
} while (false);
$t862 = ($l82 === 0);
if ($t862) { break 1; }
$t863 = __ltu64($l12, (__add64($l82, 4)));
if ($t863) { break 1; }
F733::run(($l2 + 1576) & 0xFFFFFFFF, $l5, $l8, $l82, $l12, 0, 0, 0);
$t864 = __loadI3216U($l2 + 1576);
$l10 = $t864;
$t865 = __loadI3216U($l2 + 1578);
$l11 = $t865;
$t866 = ($l10 > $l11);
if ($t866) { break 1; }
$t867 = __ltu64($l19, 327675);
if ($t867) { break 2; }
} while (false);
$l17 = __add64($l17, 1);
$l65 = __add64($l65, 2);
continue 2;
} while (false);
break;
}
$l27 = $l15 & 65535;
$t868 = ($l26 | ((int)(($l27 === 0)))) & 1;
if ($t868) { break 6; }
$t869 = ($l27 < $l10);
if ($t869) { break 4; }
$t870 = ($l27 <= $l11);
if ($t870) { break 3; }
break 4;
} while (false);
__storeI32((($l21 + (((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), ((((__divu64($l19, 5)) & 0xFFFFFFFF)) & 65535) | (((($l84 & 0xFFFFFFFF)) << (16 & 31)) & 0xFFFFFFFF));
$l9 = $l68;
continue 8;
} while (false);
F38::run(1976265916, 558);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t871 = F739::run($l5, $l8, $l82, $l12, $l15);
$t872 = (((int)((($t871 & 255) === 0))) === 0);
if ($t872) { break 2; }
} while (false);
$l26 = 0;
$t873 = ($l1 !== 6);
if ($t873) { break 2; }
$t874 = (($l7 & 65535) !== 3);
if ($t874) { break 2; }
$l73 = __add64($l18, 2);
$l83 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t875 = ($l83 === 3);
if ($t875) { break 3; }
$l65 = __add64($l73, 2);
$t876 = __ltu64($l65, $l73);
if ($t876) { break 4; }
$t877 = __ltu64($l12, $l65);
if ($t877) { break 3; }
$t878 = F724::run($l5, $l8, $l73);
$l72 = $t878 & 65535;
$l73 = __add64(($l72 << (1 & 63)), $l65);
$t879 = __ltu64($l12, $l73);
if ($t879) { break 3; }
$l27 = (int)(($l83 === 1));
$l61 = __add64($l83, 1);
$l83 = $l61;
$t880 = $l27;
if ($t880) { continue 1; }
$l83 = __add64($l72, 1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l72 = __add64($l65, 2);
do {
$l83 = __add64($l83, -1);
$t881 = (((int)(($l83 === 0))) === 0);
if ($t881) { break 1; }
$l83 = $l61;
continue 3;
} while (false);
$t882 = F724::run($l5, $l8, $l65);
$l27 = $t882;
$l65 = $l72;
$t883 = F739::run($l5, $l8, __add64($l18, ($l27 & 65535)), $l12, $l15);
$t884 = (($t883 & 255) === 0);
if ($t884) { continue 1; }
break;
}
break;
}
} while (false);
$l26 = 1;
} while (false);
$l1 = ((($l1 << (24 & 31)) & 0xFFFFFFFF) | $l29) | (($l7 << (16 & 31)) & 0xFFFFFFFF);
do {
$t885 = __ltu64($l19, $l87);
if ($t885) { break 1; }
F68::run(($l2 + 88) & 0xFFFFFFFF, $l23, $l19, $l87, 4, 3952531833);
$t886 = __loadI32($l2 + 88);
$l23 = $t886;
$t887 = __loadI64($l2 + 96);
$l87 = $t887;
} while (false);
__storeI32((($l23 + (((($l19 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l1);
$l1 = (($l10 << (16 & 31)) & 0xFFFFFFFF) | $l11;
do {
$l65 = __add64($l19, 1);
$t888 = __ltu64($l65, $l87);
if ($t888) { break 1; }
F68::run(($l2 + 72) & 0xFFFFFFFF, $l23, $l65, $l87, 4, 3952531833);
$t889 = __loadI32($l2 + 72);
$l23 = $t889;
$t890 = __loadI64($l2 + 80);
$l87 = $t890;
} while (false);
__storeI32((($l23 + (((($l65 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l1);
do {
$l65 = __add64($l19, 2);
$t891 = __ltu64($l65, $l87);
if ($t891) { break 1; }
F68::run(($l2 + 56) & 0xFFFFFFFF, $l23, $l65, $l87, 4, 3952531833);
$t892 = __loadI32($l2 + 56);
$l23 = $t892;
$t893 = __loadI64($l2 + 64);
$l87 = $t893;
} while (false);
__storeI32((($l23 + (((($l65 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), ($l18 & 0xFFFFFFFF));
do {
$l18 = __add64($l19, 3);
$t894 = __ltu64($l18, $l87);
if ($t894) { break 1; }
F68::run(($l2 + 40) & 0xFFFFFFFF, $l23, $l18, $l87, 4, 3952531833);
$t895 = __loadI32($l2 + 40);
$l23 = $t895;
$t896 = __loadI64($l2 + 48);
$l87 = $t896;
} while (false);
__storeI32((($l23 + (((($l18 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), ($l82 & 0xFFFFFFFF));
do {
$l18 = __add64($l19, 4);
$t897 = __ltu64($l18, $l87);
if ($t897) { break 1; }
F68::run(($l2 + 24) & 0xFFFFFFFF, $l23, $l18, $l87, 4, 3952531833);
$t898 = __loadI32($l2 + 24);
$l23 = $t898;
$t899 = __loadI64($l2 + 32);
$l87 = $t899;
} while (false);
$l17 = __add64($l17, 1);
__storeI32((($l23 + (((($l18 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l28);
$l19 = __add64($l19, 5);
continue 2;
} while (false);
break;
}
break;
}
F38::run(1976265916, 730);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l2 + 1600, 1818847073);
__storeI64($l2 + 1592, 8245080910679927156);
__storeI64($l2 + 1584, 7882817126634450529);
__storeI64($l2 + 1576, 7598539507618770288);
$l22 = 0;
__storeI64($l2 + 1520, 0);
__storeI64($l2 + 1528, 0);
$l11 = 0;
$l4 = 0;
$l17 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t900 = ($l22 === 7);
if ($t900) { break 2; }
$t901 = __loadI32((((($l2 + 1576) & 0xFFFFFFFF) + (((($l22 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = $t901;
do {
do {
$t902 = ($l22 !== 5);
if ($t902) { break 1; }
__storeI32($l2 + 1628, 1667329140);
__storeI32($l2 + 1624, $l1);
F740::run(($l2 + 1488) & 0xFFFFFFFF, $l5, $l8, $l14, $l12, 1634885986, ($l2 + 1624) & 0xFFFFFFFF, 2);
break 2;
} while (false);
__storeI32($l2 + 1620, $l1);
F740::run(($l2 + 1488) & 0xFFFFFFFF, $l5, $l8, $l14, $l12, 1634885986, ($l2 + 1620) & 0xFFFFFFFF, 1);
} while (false);
$l22 = __add64($l22, 1);
$l10 = ((($l4 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF;
$l1 = 0;
$t903 = __loadI32($l2 + 1488);
$l7 = $t903;
$t904 = __loadI64($l2 + 1496);
$l9 = $t904;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t905 = ($l9 === 0);
if ($t905) { break 2; }
$t906 = __loadI3216U((($l7 + $l1) & 0xFFFFFFFF));
$l3 = $t906;
do {
$t907 = __ltu64($l4, $l17);
if ($t907) { break 1; }
$t908 = ($l4 === -1);
if ($t908) { break 7; }
F68::run(($l2 + 8) & 0xFFFFFFFF, $l11, $l4, $l17, 2, 3952531833);
$t909 = __loadI32($l2 + 8);
$l11 = $t909;
$t910 = __loadI64($l2 + 16);
$l17 = $t910;
} while (false);
__storeI3216((((($l11 + $l10) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF), $l3);
$l9 = __add64($l9, -1);
$l1 = ($l1 + 2) & 0xFFFFFFFF;
$l4 = __add64($l4, 1);
continue 1;
}
} while (false);
do {
$t911 = __loadI64($l2 + 1504);
$t912 = ($t911 === 0);
if ($t912) { break 1; }
F70::run($l7);
} while (false);
__storeI6416((((($l2 + 1520) & 0xFFFFFFFF) + (((($l22 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l4);
continue 1;
}
} while (false);
do {
$t913 = __loadI3216U($l2 + 1530);
$t914 = __loadI3216U($l2 + 1522);
$t915 = ($t913 <= $t914);
if ($t915) { break 1; }
$l1 = $l16 & 65535;
$t916 = ($l1 > 4096);
if ($t916) { break 1; }
do {
do {
$t917 = $l1;
if ($t917) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t918 = F721::run($l13, 8, 3952531833);
$l3 = ($t918 & 0xFFFFFFFF);
} while (false);
$l15 = ($l23 + 12) & 0xFFFFFFFF;
$l18 = 0;
$l7 = $l6 & 65535;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = $l18;
$t919 = ($l14 === $l4);
if ($t919) { break 2; }
$l18 = __add64($l14, 1);
$t920 = __loadI3216U((($l11 + (((($l14 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = $t920;
$t921 = ($l7 <= $l1);
if ($t921) { continue 1; }
$t922 = __loadI32((($l21 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t922;
$l1 = $l10 >> (16 & 31);
$l10 = $l10 & 65535;
$l65 = $l1;
$l9 = __sub64((((($l1 > $l10)) ? $l1 : $l10)), $l65);
$l22 = 1 << ($l14 & 63);
$l1 = ($l15 + (__mul32($l1, 20))) & 0xFFFFFFFF;
$l14 = __add64((__mul64($l65, 5)), 3);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t923 = ($l9 === 0);
if ($t923) { continue 2; }
$t924 = !__ltu64($l14, $l19);
if ($t924) { break 7; }
$t925 = __loadI6432U($l1);
F733::run(($l2 + 1616) & 0xFFFFFFFF, $l5, $l8, $t925, $l12, $l22, $l3, $l13);
$l9 = __add64($l9, -1);
$l14 = __add64($l14, 5);
$l1 = ($l1 + 20) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
do {
$t926 = __loadI64($l2 + 1200);
$t927 = ($t926 === 0);
if ($t927) { break 1; }
$t928 = __loadI6432U($l2 + 1184);
F70::run($t928);
} while (false);
__storeI64($l2 + 1200, $l13);
__storeI64($l2 + 1192, $l13);
__storeI32($l2 + 1188, 0);
__storeI32($l2 + 1184, $l3);
} while (false);
__storeI328($l2 + 1349, $l26 & 1);
do {
$t929 = __loadI64($l2 + 1128);
$t930 = ($t929 === 0);
if ($t930) { break 1; }
$t931 = __loadI6432U($l2 + 1112);
F70::run($t931);
} while (false);
__storeI64($l2 + 1128, $l87);
__storeI64($l2 + 1120, $l19);
__storeI32($l2 + 1116, 0);
__storeI32($l2 + 1112, $l23);
do {
$t932 = __loadI64($l2 + 1152);
$t933 = ($t932 === 0);
if ($t933) { break 1; }
$t934 = __loadI6432U($l2 + 1136);
F70::run($t934);
} while (false);
__storeI64($l2 + 1152, $l20);
__storeI64($l2 + 1144, $l20);
__storeI32($l2 + 1140, 0);
__storeI32($l2 + 1136, $l21);
do {
$t935 = __loadI64($l2 + 1176);
$t936 = ($t935 === 0);
if ($t936) { break 1; }
$t937 = __loadI6432U($l2 + 1160);
F70::run($t937);
} while (false);
$t938 = __loadI64($l2 + 1520);
__storeI64($l25, $t938);
$t939 = __loadI64($l2 + 1528);
__storeI64($l25 + 8, $t939);
__storeI64($l2 + 1176, $l17);
__storeI64($l2 + 1168, $l4);
__storeI32($l2 + 1164, 0);
__storeI32($l2 + 1160, $l11);
} while (false);
__copy($__bloodpdfEngineM, $l24, ($l2 + 640) & 0xFFFFFFFF, 712);
$l5 = 0;
break 4;
} while (false);
F44::run(1976265916, 950);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1976265916, 1028);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t940 = __loadI64($l2 + 1456);
$t941 = ($t940 < 1);
if ($t941) { break 1; }
F61::run(($l2 + 1440) & 0xFFFFFFFF);
} while (false);
do {
$t942 = __loadI64($l2 + 1480);
$t943 = ($t942 < 1);
if ($t943) { break 1; }
F61::run(($l2 + 1464) & 0xFFFFFFFF);
} while (false);
do {
$t944 = ($l14 === 0);
if ($t944) { break 1; }
F70::run($l21);
} while (false);
do {
$t945 = __loadI64($l1 + 16);
$t946 = ($t945 === 0);
if ($t946) { break 1; }
F70::run($l6);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 26);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 271122);
$l5 = 1;
} while (false);
__storeI328($l0, $l5);
$__bloodpdfEngineG0 = ($l2 + 1632) & 0xFFFFFFFF;
}
}
