<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F257 {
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
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l55 = 0.0;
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
$l2 = ($__bloodpdfEngineG0 - 1968) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI32($l2 + 1528, 0);
__storeI64($l2 + 1520, 0);
__storeI64($l2 + 1512, 0);
__storeI64($l2 + 1488, 0);
__storeI64($l2 + 1496, 0);
__storeI32($l2 + 1504, 0);
__storeI64($l2 + 1320, 0);
__storeI64($l2 + 1328, 0);
__storeI64($l2 + 1336, 0);
__storeI64($l2 + 1272, 0);
__storeI64($l2 + 1280, 0);
__storeI64($l2 + 1288, 0);
__fill($__bloodpdfEngineM, ($l2 + 1176) & 0xFFFFFFFF, 0, 48);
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
$t3 = F258::run($l3, $l4, 0);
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
$l5 = 1050701;
$l9 = 19;
break 4;
} while (false);
do {
$t7 = F258::run($l3, $l4, 4);
$l10 = $t7;
$t8 = ($l10 === 65536);
if ($t8) { break 1; }
do {
$t9 = ($l10 !== 1330926671);
if ($t9) { break 1; }
$l5 = 1089247;
$l9 = 79;
break 5;
} while (false);
$t10 = ($l10 === 1953658213);
if ($t10) { break 1; }
$t11 = ($l10 !== 1953784678);
if ($t11) { break 3; }
$l5 = 1059619;
$l9 = 52;
break 4;
} while (false);
do {
$t12 = F258::run($l3, $l4, 8);
$t13 = ($l4 === $t12);
if ($t13) { break 1; }
$l5 = 1057253;
$l9 = 36;
break 4;
} while (false);
do {
$t14 = F259::run($l3, $l4, 12);
$l11 = $t14;
$t15 = (((($l11 + 4294967039) & 0xFFFFFFFF) & 65535) >= 65280);
if ($t15) { break 1; }
$l5 = 1050973;
$l9 = 24;
break 4;
} while (false);
do {
$t16 = F259::run($l3, $l4, 14);
$t17 = (($t16 & 65535) === 0);
if ($t17) { break 1; }
$l5 = 1059414;
$l9 = 27;
break 4;
} while (false);
do {
$l12 = $l11 & 65535;
$l13 = __mul64($l12, 20);
$l14 = __add64($l13, 44);
$t18 = !__ltu64($l4, $l14);
if ($t18) { break 1; }
$l5 = 1049911;
$l9 = 30;
break 4;
} while (false);
do {
$t19 = F258::run($l3, $l4, 16);
$l15 = $t19;
$t20 = ($l15 <= 67108864);
if ($t20) { break 1; }
$l5 = 1051475;
$l9 = 39;
break 4;
} while (false);
$t21 = F258::run($l3, $l4, 24);
$l16 = $t21;
$l9 = 28;
$t22 = F258::run($l3, $l4, 28);
$l6 = $t22;
$t23 = F258::run($l3, $l4, 32);
$l5 = $t23;
do {
do {
$t24 = $l16;
if ($t24) { break 1; }
$t25 = (($l5 | $l6) === 0);
if ($t25) { break 2; }
$l5 = 1053873;
break 5;
} while (false);
$l5 = 1053124;
$l9 = 33;
$l17 = $l16;
$t26 = __ltu64($l17, $l14);
if ($t26) { break 4; }
$t27 = ($l6 === 0);
if ($t27) { break 4; }
$t28 = __ltu64($l4, $l17);
if ($t28) { break 4; }
$t29 = __ltu64((__sub64($l4, $l17)), $l6);
if ($t29) { break 4; }
} while (false);
$t30 = F258::run($l3, $l4, 36);
$l16 = $t30;
$t31 = F258::run($l3, $l4, 40);
$l6 = $t31;
do {
do {
$t32 = $l16;
if ($t32) { break 1; }
$t33 = ($l6 === 0);
if ($t33) { break 2; }
$l5 = 1053809;
$l9 = 33;
break 5;
} while (false);
$l5 = 1053091;
$l9 = 32;
$l17 = $l16;
$t34 = __ltu64($l17, $l14);
if ($t34) { break 4; }
$t35 = ($l6 === 0);
if ($t35) { break 4; }
$t36 = __ltu64($l4, $l17);
if ($t36) { break 4; }
$t37 = __ltu64((__sub64($l4, $l17)), $l6);
if ($t37) { break 4; }
} while (false);
$l18 = $l15;
$l6 = 0;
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
$t39 = F258::run($l3, $l4, __add64($l17, 44));
$l16 = $t39;
do {
$t40 = ($l17 === 0);
if ($t40) { break 1; }
$t41 = ($l16 > $l6);
if ($t41) { break 1; }
$l5 = 1059567;
$l9 = 51;
break 6;
} while (false);
$t42 = F258::run($l3, $l4, __add64($l17, 48));
$l6 = $t42;
do {
$t43 = F258::run($l3, $l4, __add64($l17, 52));
$l15 = $t43;
$t44 = F258::run($l3, $l4, __add64($l17, 56));
$l21 = $t44;
$t45 = ($l15 <= $l21);
if ($t45) { break 1; }
$l5 = 1056294;
$l9 = 49;
break 6;
} while (false);
$l5 = 1059462;
$l9 = 32;
$l22 = $l6;
$t46 = __ltu64($l22, $l14);
if ($t46) { break 5; }
$l8 = 0;
$t47 = (($l22 & 3) !== 0);
if ($t47) { break 5; }
$t48 = __ltu64($l4, $l22);
if ($t48) { break 5; }
$t49 = __ltu64((__sub64($l4, $l22)), $l15);
if ($t49) { break 5; }
$l5 = 1051515;
$l9 = 43;
$l22 = (__add64($l21, 3)) & 8589934588;
$t50 = __ltu64(67108864, $l22);
if ($t50) { break 5; }
$l17 = __add64($l17, 20);
$l6 = $l16;
$l20 = __add64($l20, $l22);
$t51 = !__ltu64(67108864, $l20);
if ($t51) { continue 1; }
break 5;
}
} while (false);
do {
$t52 = ($l20 === $l18);
if ($t52) { break 1; }
$l5 = 1056659;
$l7 = 0;
$l8 = 0;
$l9 = 27;
break 4;
} while (false);
$l5 = 0;
$l6 = $l11 & 65535;
$l7 = 1;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = ($l7 << (1 & 31)) & 0xFFFFFFFF;
$t53 = (($l16 & 65534) > $l6);
if ($t53) { break 2; }
$l5 = (($l5 & 65535) + 1) & 0xFFFFFFFF;
$t54 = (($l5 & 65535) !== $l5);
if ($t54) { break 3; }
$l7 = $l16;
continue 1;
}
} while (false);
do {
$t55 = (($l7 & 65535) >= 4096);
if ($t55) { break 1; }
do {
$l16 = ($l7 << (4 & 31)) & 0xFFFFFFFF;
$l7 = (((($l11 << (4 & 31)) & 0xFFFFFFFF) & 65520) - ($l16 & 65520)) & 0xFFFFFFFF;
$t56 = (($l7 & 65520) !== $l7);
if ($t56) { break 1; }
F97::run(($l2 + 1936) & 0xFFFFFFFF, $l18);
F260::run(($l2 + 1936) & 0xFFFFFFFF, $l10);
F261::run(($l2 + 1936) & 0xFFFFFFFF, $l11);
F261::run(($l2 + 1936) & 0xFFFFFFFF, $l16);
F261::run(($l2 + 1936) & 0xFFFFFFFF, $l5);
F261::run(($l2 + 1936) & 0xFFFFFFFF, $l7);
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
$t58 = ($l9 === $l12);
if ($t58) { break 1; }
$l8 = __mul64($l9, 20);
$t59 = F258::run($l3, $l4, __add64($l8, 48));
$l5 = $t59;
$t60 = F258::run($l3, $l4, __add64($l8, 52));
$l7 = $t60;
$t61 = F258::run($l3, $l4, __add64($l8, 56));
$l10 = $t61;
$l8 = $l7;
$t62 = __ltu64($l4, (__add64($l8, $l5)));
if ($t62) { break 2; }
$l5 = ($l3 + $l5) & 0xFFFFFFFF;
$t63 = ($l7 >= $l10);
if ($t63) { break 3; }
$l17 = $l10;
F262::run(($l2 + 1688) & 0xFFFFFFFF, $l5, $l8, $l17);
$t64 = __loadI32($l2 + 1696);
$l5 = $t64;
do {
do {
$t65 = __loadI328U($l2 + 1688);
$t66 = $t65;
if ($t66) { break 1; }
$t67 = __loadI64($l2 + 1712);
$l8 = $t67;
$t68 = __loadI64($l2 + 1704);
$t69 = ($t68 === $l17);
if ($t69) { break 2; }
do {
$t70 = ($l8 === 0);
if ($t70) { break 1; }
F85::run($l5);
} while (false);
$l5 = 1056621;
$l7 = 0;
$l9 = 37;
$l8 = 0;
$t71 = __loadI64($l2 + 1952);
$t72 = ($t71 === 0);
if ($t72) { break 15; }
$t73 = __loadI6432U($l2 + 1936);
F85::run($t73);
break 15;
} while (false);
$t74 = __loadI64($l2 + 1712);
$l8 = $t74;
$t75 = __loadI64($l2 + 1704);
$l9 = $t75;
$t76 = __loadI32($l2 + 1700);
$l7 = $t76;
$t77 = __loadI64($l2 + 1952);
$t78 = ($t77 === 0);
if ($t78) { break 14; }
$t79 = __loadI6432U($l2 + 1936);
F85::run($t79);
break 14;
} while (false);
F214::run(($l2 + 1936) & 0xFFFFFFFF, $l5, $l17);
$t80 = ($l8 === 0);
if ($t80) { break 4; }
F85::run($l5);
break 4;
} while (false);
$t81 = __loadI64($l2 + 1952);
$l9 = $t81;
$t82 = __loadI64($l2 + 1944);
$l4 = $t82;
$t83 = __loadI32($l2 + 1940);
$l5 = $t83;
$t84 = __loadI32($l2 + 1936);
$l6 = $t84;
do {
$t85 = __loadI64($l1 + 16);
$t86 = ($t85 === 0);
if ($t86) { break 1; }
F85::run($l3);
} while (false);
__storeI64($l1 + 16, $l9);
__storeI64($l1 + 8, $l4);
__storeI32($l1 + 4, $l5);
__storeI32($l1, $l6);
break 13;
} while (false);
F48::run(100968852, 493);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F214::run(($l2 + 1936) & 0xFFFFFFFF, $l5, $l8);
} while (false);
$l9 = __add64($l9, 1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t87 = __loadI328U($l2 + 1944);
$t88 = (($t87 & 3) === 0);
if ($t88) { continue 2; }
F99::run(($l2 + 1936) & 0xFFFFFFFF, 0);
continue 1;
}
break;
}
} while (false);
$t89 = F258::run($l3, $l4, __add64($l9, 44));
$l7 = $t89;
$t90 = F258::run($l3, $l4, __add64($l9, 56));
$l5 = $t90;
$t91 = F258::run($l3, $l4, __add64($l9, 60));
$l10 = $t91;
F260::run(($l2 + 1936) & 0xFFFFFFFF, $l7);
F260::run(($l2 + 1936) & 0xFFFFFFFF, $l10);
F260::run(($l2 + 1936) & 0xFFFFFFFF, ($l19 & 0xFFFFFFFF));
F260::run(($l2 + 1936) & 0xFFFFFFFF, $l5);
do {
$l8 = __add64($l19, ((__add64($l5, 3)) & 8589934588));
$t92 = __ltu64($l8, $l19);
if ($t92) { break 1; }
$l9 = __add64($l9, 20);
$l19 = $l8;
continue 2;
} while (false);
break;
}
F45::run(100968852, 454);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(100968852, 382);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(100968852, 378);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(100968852, 371);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t93 = __loadI64($l1 + 16);
$t94 = ($t93 === 0);
if ($t94) { break 1; }
F85::run($l3);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 65);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1089000);
$l5 = 1;
break 6;
} while (false);
$l5 = 1089175;
$l9 = 43;
} while (false);
__storeI64($l0 + 24, $l8);
__storeI64($l0 + 16, $l9);
__storeI32($l0 + 12, $l7);
__storeI32($l0 + 8, $l5);
$l5 = 1;
$t95 = __loadI64($l1 + 16);
$t96 = ($t95 === 0);
if ($t96) { break 4; }
F85::run($l3);
break 4;
} while (false);
$t97 = __ltu64(11, $l4);
if ($t97) { break 2; }
$l3 = $l6;
} while (false);
do {
$t98 = __loadI64($l1 + 16);
$t99 = ($t98 === 0);
if ($t99) { break 1; }
F85::run($l3);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 18);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1050682);
$l5 = 1;
break 2;
} while (false);
do {
$t100 = F258::run($l6, $l4, 0);
$l3 = $t100;
$t101 = ($l3 === 65536);
if ($t101) { break 1; }
$t102 = ($l3 === 1953658213);
if ($t102) { break 1; }
do {
$t103 = __loadI64($l1 + 16);
$t104 = ($t103 === 0);
if ($t104) { break 1; }
F85::run($l6);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 49);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1089125);
$l5 = 1;
break 2;
} while (false);
do {
$t105 = F259::run($l6, $l4, 4);
$l3 = $t105;
$l8 = $l3 & 65535;
$l17 = $l8 << (4 & 63);
$t106 = !__ltu64($l4, ($l17 | 12));
if ($t106) { break 1; }
do {
$t107 = __loadI64($l1 + 16);
$t108 = ($t107 === 0);
if ($t108) { break 1; }
F85::run($l6);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 29);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1049881);
$l5 = 1;
break 2;
} while (false);
$l7 = (int)(($l4 === 0));
$l9 = 0;
$l5 = 0;
$l14 = 0;
do {
$t109 = (($l3 & 65535) === 0);
if ($t109) { break 1; }
F78::run(($l2 + 264) & 0xFFFFFFFF, 0, 0, 0, 16, $l8, 0, 2977779443);
$t110 = __loadI32($l2 + 264);
$l5 = $t110;
$t111 = __loadI64($l2 + 280);
$l14 = $t111;
} while (false);
$l15 = ($l0 + 8) & 0xFFFFFFFF;
$l23 = ($l2 + 496) & 0xFFFFFFFF;
$l24 = ($l2 + 472) & 0xFFFFFFFF;
$l25 = ($l2 + 448) & 0xFFFFFFFF;
$l26 = ($l2 + 616) & 0xFFFFFFFF;
$l27 = ($l2 + 1064) & 0xFFFFFFFF;
$l21 = ($l2 + 688) & 0xFFFFFFFF;
$l3 = ($l7) ? 1298624 : $l6;
__storeI64($l2 + 1656, $l14);
__storeI64($l2 + 1648, 0);
__storeI32($l2 + 1644, 0);
__storeI32($l2 + 1640, $l5);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t112 = ($l17 === $l9);
if ($t112) { break 2; }
$t113 = F258::run($l3, $l4, __add64($l9, 12));
$l10 = $t113;
$l8 = __add64($l9, 16);
$t114 = F258::run($l3, $l4, $l8);
$l11 = $t114;
$t115 = F258::run($l3, $l4, __add64($l9, 20));
$l7 = $t115;
do {
$t116 = F258::run($l3, $l4, __add64($l9, 24));
$l16 = $t116;
$t117 = !__ltu64($l4, (__add64($l16, $l7)));
if ($t117) { break 1; }
do {
$t118 = __loadI64($l2 + 1656);
$t119 = ($t118 === 0);
if ($t119) { break 1; }
$t120 = __loadI6432U($l2 + 1640);
F85::run($t120);
} while (false);
do {
$t121 = __loadI64($l1 + 16);
$t122 = ($t121 === 0);
if ($t122) { break 1; }
F85::run($l6);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 41);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1057211);
$l5 = 1;
break 4;
} while (false);
$t123 = F74::run(($l2 + 1640) & 0xFFFFFFFF, 16, 2977779443);
$l5 = $t123;
__storeI32($l5 + 12, $l16);
__storeI32($l5 + 8, $l7);
__storeI32($l5 + 4, $l11);
__storeI32($l5, $l10);
$l9 = $l8;
continue 1;
}
} while (false);
$t124 = __loadI32($l2 + 1640);
$l10 = $t124;
$t125 = __loadI64($l2 + 1648);
$l9 = $t125;
$l5 = (($l9 === 0)) ? 1298624 : $l10;
F263::run(($l2 + 1688) & 0xFFFFFFFF, $l5, $l9, 1751474532);
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t126 = __loadI328U($l2 + 1688);
$t127 = $t126;
if ($t127) { break 1; }
$t128 = __loadI32($l2 + 1708);
$l7 = $t128;
$t129 = __loadI6432U($l2 + 1704);
$l8 = $t129;
F263::run(($l2 + 1688) & 0xFFFFFFFF, $l5, $l9, 1751672161);
$t130 = __loadI328U($l2 + 1688);
$t131 = $t130;
if ($t131) { break 2; }
$t132 = __loadI32($l2 + 1708);
$l11 = $t132;
$t133 = __loadI6432U($l2 + 1704);
$l17 = $t133;
F263::run(($l2 + 1688) & 0xFFFFFFFF, $l5, $l9, 1835104368);
$t134 = __loadI328U($l2 + 1688);
$t135 = $t134;
if ($t135) { break 3; }
$t136 = __loadI32($l2 + 1708);
$l16 = $t136;
$t137 = __loadI6432U($l2 + 1704);
$l14 = $t137;
F263::run(($l2 + 1688) & 0xFFFFFFFF, $l5, $l9, 1752003704);
$t138 = __loadI328U($l2 + 1688);
$t139 = $t138;
if ($t139) { break 4; }
$t140 = __loadI32($l2 + 1708);
$l28 = $t140;
$t141 = __loadI32($l2 + 1704);
$l29 = $t141;
F263::run(($l2 + 1688) & 0xFFFFFFFF, $l5, $l9, 1668112752);
$t142 = __loadI328U($l2 + 1688);
$t143 = $t142;
if ($t143) { break 5; }
$t144 = __loadI32($l2 + 1708);
$l30 = $t144;
$t145 = __loadI6432U($l2 + 1704);
$l13 = $t145;
F263::run(($l2 + 1688) & 0xFFFFFFFF, $l5, $l9, 1819239265);
$t146 = __loadI328U($l2 + 1688);
$t147 = $t146;
if ($t147) { break 6; }
$t148 = __loadI32($l2 + 1708);
$l31 = $t148;
$t149 = __loadI32($l2 + 1704);
$l32 = $t149;
F263::run(($l2 + 1688) & 0xFFFFFFFF, $l5, $l9, 1735162214);
$t150 = __loadI328U($l2 + 1688);
$t151 = $t150;
if ($t151) { break 7; }
$t152 = ($l7 < 54);
if ($t152) { break 8; }
$t153 = __ltu64($l4, (__add64($l8, 54)));
if ($t153) { break 8; }
$t154 = __loadI32($l2 + 1708);
$l33 = $t154;
$t155 = __loadI32($l2 + 1704);
$l34 = $t155;
$t156 = F259::run($l6, $l4, __add64($l8, 18));
$l35 = $t156;
$t157 = $l35 & 65535;
if ($t157) { break 9; }
do {
$t158 = __loadI64($l2 + 1656);
$t159 = ($t158 === 0);
if ($t159) { break 1; }
F85::run($l10);
} while (false);
do {
$t160 = __loadI64($l1 + 16);
$t161 = ($t160 === 0);
if ($t161) { break 1; }
F85::run($l6);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 26);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1088516);
$l5 = 1;
break 10;
} while (false);
$t162 = __loadI64($l2 + 1712);
__storeI64($l15 + 16, $t162);
$t163 = __loadI64($l2 + 1704);
__storeI64($l15 + 8, $t163);
$t164 = __loadI64($l2 + 1696);
__storeI64($l15, $t164);
do {
$t165 = __loadI64($l2 + 1656);
$t166 = ($t165 === 0);
if ($t166) { break 1; }
F85::run($l10);
} while (false);
$l5 = 1;
$t167 = __loadI64($l1 + 16);
$t168 = ($t167 === 0);
if ($t168) { break 9; }
F85::run($l6);
break 9;
} while (false);
$t169 = __loadI64($l2 + 1712);
__storeI64($l15 + 16, $t169);
$t170 = __loadI64($l2 + 1704);
__storeI64($l15 + 8, $t170);
$t171 = __loadI64($l2 + 1696);
__storeI64($l15, $t171);
do {
$t172 = __loadI64($l2 + 1656);
$t173 = ($t172 === 0);
if ($t173) { break 1; }
F85::run($l10);
} while (false);
$l5 = 1;
$t174 = __loadI64($l1 + 16);
$t175 = ($t174 === 0);
if ($t175) { break 8; }
F85::run($l6);
break 8;
} while (false);
$t176 = __loadI64($l2 + 1712);
__storeI64($l15 + 16, $t176);
$t177 = __loadI64($l2 + 1704);
__storeI64($l15 + 8, $t177);
$t178 = __loadI64($l2 + 1696);
__storeI64($l15, $t178);
do {
$t179 = __loadI64($l2 + 1656);
$t180 = ($t179 === 0);
if ($t180) { break 1; }
F85::run($l10);
} while (false);
$l5 = 1;
$t181 = __loadI64($l1 + 16);
$t182 = ($t181 === 0);
if ($t182) { break 7; }
F85::run($l6);
break 7;
} while (false);
$t183 = __loadI64($l2 + 1712);
__storeI64($l15 + 16, $t183);
$t184 = __loadI64($l2 + 1704);
__storeI64($l15 + 8, $t184);
$t185 = __loadI64($l2 + 1696);
__storeI64($l15, $t185);
do {
$t186 = __loadI64($l2 + 1656);
$t187 = ($t186 === 0);
if ($t187) { break 1; }
F85::run($l10);
} while (false);
$l5 = 1;
$t188 = __loadI64($l1 + 16);
$t189 = ($t188 === 0);
if ($t189) { break 6; }
F85::run($l6);
break 6;
} while (false);
$t190 = __loadI64($l2 + 1712);
__storeI64($l15 + 16, $t190);
$t191 = __loadI64($l2 + 1704);
__storeI64($l15 + 8, $t191);
$t192 = __loadI64($l2 + 1696);
__storeI64($l15, $t192);
do {
$t193 = __loadI64($l2 + 1656);
$t194 = ($t193 === 0);
if ($t194) { break 1; }
F85::run($l10);
} while (false);
$l5 = 1;
$t195 = __loadI64($l1 + 16);
$t196 = ($t195 === 0);
if ($t196) { break 5; }
F85::run($l6);
break 5;
} while (false);
$t197 = __loadI64($l2 + 1712);
__storeI64($l15 + 16, $t197);
$t198 = __loadI64($l2 + 1704);
__storeI64($l15 + 8, $t198);
$t199 = __loadI64($l2 + 1696);
__storeI64($l15, $t199);
do {
$t200 = __loadI64($l2 + 1656);
$t201 = ($t200 === 0);
if ($t201) { break 1; }
F85::run($l10);
} while (false);
$l5 = 1;
$t202 = __loadI64($l1 + 16);
$t203 = ($t202 === 0);
if ($t203) { break 4; }
F85::run($l6);
break 4;
} while (false);
$t204 = __loadI64($l2 + 1712);
__storeI64($l15 + 16, $t204);
$t205 = __loadI64($l2 + 1704);
__storeI64($l15 + 8, $t205);
$t206 = __loadI64($l2 + 1696);
__storeI64($l15, $t206);
do {
$t207 = __loadI64($l2 + 1656);
$t208 = ($t207 === 0);
if ($t208) { break 1; }
F85::run($l10);
} while (false);
$l5 = 1;
$t209 = __loadI64($l1 + 16);
$t210 = ($t209 === 0);
if ($t210) { break 3; }
F85::run($l6);
break 3;
} while (false);
do {
$t211 = __loadI64($l2 + 1656);
$t212 = ($t211 === 0);
if ($t212) { break 1; }
F85::run($l10);
} while (false);
do {
$t213 = __loadI64($l1 + 16);
$t214 = ($t213 === 0);
if ($t214) { break 1; }
F85::run($l6);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 26);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1058651);
$l5 = 1;
break 2;
} while (false);
$t215 = F264::run($l6, $l4, __add64($l8, 36));
$l36 = $t215;
$t216 = F264::run($l6, $l4, __add64($l8, 38));
$l37 = $t216;
$t217 = F264::run($l6, $l4, __add64($l8, 40));
$l38 = $t217;
$t218 = F264::run($l6, $l4, __add64($l8, 42));
$l39 = $t218;
$t219 = F259::run($l6, $l4, __add64($l8, 44));
$l7 = $t219;
do {
$t220 = F264::run($l6, $l4, __add64($l8, 50));
$l40 = $t220;
$t221 = (($l40 & 65535) < 2);
if ($t221) { break 1; }
do {
$t222 = __loadI64($l2 + 1656);
$t223 = ($t222 === 0);
if ($t223) { break 1; }
F85::run($l10);
} while (false);
do {
$t224 = __loadI64($l1 + 16);
$t225 = ($t224 === 0);
if ($t225) { break 1; }
F85::run($l6);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 28);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1052143);
$l5 = 1;
break 2;
} while (false);
do {
do {
do {
$t226 = ($l11 < 36);
if ($t226) { break 1; }
$t227 = __ltu64($l4, (__add64($l17, 36)));
if ($t227) { break 1; }
$t228 = F264::run($l6, $l4, __add64($l17, 4));
$l41 = $t228;
$t229 = F264::run($l6, $l4, __add64($l17, 6));
$l42 = $t229;
$t230 = F264::run($l6, $l4, __add64($l17, 8));
$l43 = $t230;
$t231 = F259::run($l6, $l4, __add64($l17, 34));
$l44 = $t231;
$t232 = ($l16 < 6);
if ($t232) { break 2; }
$t233 = __ltu64($l4, (__add64($l14, 6)));
if ($t233) { break 2; }
$t234 = F259::run($l6, $l4, __add64($l14, 4));
$l45 = $t234;
$t235 = $l45 & 65535;
if ($t235) { break 3; }
do {
$t236 = __loadI64($l2 + 1656);
$t237 = ($t236 === 0);
if ($t237) { break 1; }
F85::run($l10);
} while (false);
do {
$t238 = __loadI64($l1 + 16);
$t239 = ($t238 === 0);
if ($t239) { break 1; }
F85::run($l6);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 16);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1052895);
$l5 = 1;
break 4;
} while (false);
do {
$t240 = __loadI64($l2 + 1656);
$t241 = ($t240 === 0);
if ($t241) { break 1; }
F85::run($l10);
} while (false);
do {
$t242 = __loadI64($l1 + 16);
$t243 = ($t242 === 0);
if ($t243) { break 1; }
F85::run($l6);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 26);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1058678);
$l5 = 1;
break 3;
} while (false);
do {
$t244 = __loadI64($l2 + 1656);
$t245 = ($t244 === 0);
if ($t245) { break 1; }
F85::run($l10);
} while (false);
do {
$t246 = __loadI64($l1 + 16);
$t247 = ($t246 === 0);
if ($t247) { break 1; }
F85::run($l6);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 26);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1058624);
$l5 = 1;
break 2;
} while (false);
F265::run(($l2 + 1620) & 0xFFFFFFFF, $l5, $l9, 1330851634);
$l11 = $l7 & 1;
$l46 = ($l11) ? 130 : 80;
$l47 = ($l11) ? 700 : 400;
$l48 = $l7 & 2;
$l7 = __s16_32($l41 & 65535);
$l49 = __divs32($l7, 2);
$l50 = __divs32((__mul32($l7, 7)), 10);
do {
$t248 = __loadI328U($l2 + 1620);
$t249 = ($t248 !== 1);
if ($t249) { break 1; }
$t250 = __loadI32($l2 + 1636);
$l7 = $t250;
$t251 = ($l7 < 78);
if ($t251) { break 1; }
$t252 = __loadI6432U($l2 + 1632);
$l8 = $t252;
$t253 = __ltu64($l4, (__add64($l8, $l7)));
if ($t253) { break 1; }
$t254 = F259::run($l6, $l4, $l8);
$l51 = $t254;
$t255 = F259::run($l6, $l4, __add64($l8, 4));
$l11 = $t255;
$l11 = ((((($l11 + 4294967196) & 0xFFFFFFFF) & 65535) < 901)) ? $l11 : $l47;
$l16 = $l11 & 65535;
$t256 = F259::run($l6, $l4, __add64($l8, 62));
$l52 = $t256;
$l47 = (($l52 & 32) >> (5 & 31)) ? ((($l16 < 600)) ? 700 : $l11) : $l11;
$l46 = (($l16 > 599)) ? 135 : $l46;
$l48 = ($l52 & 1) | $l48;
$t257 = ($l7 < 90);
if ($t257) { break 1; }
$t258 = (($l51 & 65535) < 2);
if ($t258) { break 1; }
$t259 = F264::run($l6, $l4, __add64($l8, 86));
$l7 = $t259;
$l49 = ((__s32((__s16_32($l7 & 65535))) > __s32(0))) ? $l7 : $l49;
$t260 = F264::run($l6, $l4, __add64($l8, 88));
$l7 = $t260;
$l50 = ((__s32((__s16_32($l7 & 65535))) > __s32(0))) ? $l7 : $l50;
} while (false);
F265::run(($l2 + 1600) & 0xFFFFFFFF, $l5, $l9, 1886352244);
$l7 = $l35 & 65535;
$l53 = __divu((__mul32($l7, 6)), 100);
$l54 = (0 - (__divu($l7, 10))) & 0xFFFFFFFF;
$l55 = 0.0;
$l56 = 32;
do {
$t261 = __loadI328U($l2 + 1600);
$t262 = ($t261 !== 1);
if ($t262) { break 1; }
$t263 = __loadI32($l2 + 1616);
$t264 = ($t263 < 16);
if ($t264) { break 1; }
$t265 = __loadI6432U($l2 + 1612);
$l8 = $t265;
$t266 = __ltu64($l4, (__add64($l8, 16)));
if ($t266) { break 1; }
$t267 = F258::run($l6, $l4, __add64($l8, 4));
$l7 = $t267;
$t268 = F264::run($l6, $l4, __add64($l8, 8));
$l11 = $t268;
$l54 = ($l11 & 65535) ? $l11 : $l54;
$t269 = F264::run($l6, $l4, __add64($l8, 10));
$l11 = $t269;
$l53 = ((__s32((__s16_32($l11 & 65535))) > __s32(0))) ? $l11 : $l53;
$t270 = F258::run($l6, $l4, __add64($l8, 12));
$l56 = ($t270) ? 33 : 32;
$l55 = ((float)__s32($l7)) * (1.52587890625E-5);
} while (false);
__storeI64($l2 + 1580, 0);
__storeI32($l2 + 1576, 1097345);
__storeI64($l2 + 1588, 0);
__storeI32($l2 + 1596, 0);
__storeI64($l2 + 1556, 0);
__storeI32($l2 + 1552, 1097345);
__storeI64($l2 + 1564, 0);
__storeI32($l2 + 1572, 0);
F265::run(($l2 + 1532) & 0xFFFFFFFF, $l5, $l9, 1851878757);
do {
$t271 = __loadI328U($l2 + 1532);
$t272 = ($t271 !== 1);
if ($t272) { break 1; }
$l57 = (($l2 + 1552) & 0xFFFFFFFF) | 4;
$l58 = (($l2 + 1576) & 0xFFFFFFFF) | 4;
do {
do {
$t273 = __loadI6432U($l2 + 1548);
$l17 = $t273;
$t274 = __ltu64($l17, 6);
if ($t274) { break 1; }
$t275 = __loadI32($l2 + 1544);
$l11 = $t275;
$l8 = $l11;
$l22 = __add64($l17, $l8);
$t276 = __ltu64($l4, $l22);
if ($t276) { break 1; }
$t277 = F259::run($l6, $l4, __add64($l8, 2));
$l16 = $t277;
$t278 = F259::run($l6, $l4, __add64($l8, 4));
$l7 = $t278;
__storeI64($l2 + 1692, 0);
__storeI32($l2 + 1688, 1097345);
__storeI64($l2 + 1700, 0);
__storeI32($l2 + 1708, 0);
__storeI64($l2 + 1940, 0);
__storeI32($l2 + 1936, 1097345);
__storeI64($l2 + 1948, 0);
__storeI32($l2 + 1956, 0);
$l19 = __add64($l8, 6);
$l12 = $l16 & 65535;
$l59 = ($l6 + (($l11 + ($l7 & 65535)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l20 = __add64(($l7 & 65535), $l8);
$l60 = (($l2 + 1888) & 0xFFFFFFFF) | 4;
$l61 = (($l2 + 1936) & 0xFFFFFFFF) | 4;
$l62 = (($l2 + 1688) & 0xFFFFFFFF) | 4;
$l17 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t279 = ($l17 === $l12);
if ($t279) { break 2; }
$l8 = __add64($l19, (__mul64($l17, 12)));
$t280 = __ltu64($l22, (__add64($l8, 12)));
if ($t280) { break 2; }
$l17 = __add64($l17, 1);
$t281 = F259::run($l6, $l4, $l8);
$l16 = $t281;
$t282 = F259::run($l6, $l4, __add64($l8, 2));
$l52 = $t282;
$t283 = F259::run($l6, $l4, __add64($l8, 6));
$l11 = $t283;
$t284 = F259::run($l6, $l4, __add64($l8, 8));
$l7 = $t284;
$t285 = F259::run($l6, $l4, __add64($l8, 10));
$l51 = $t285;
$l14 = __add64($l20, ($l51 & 65535));
$l8 = $l7 & 65535;
$t286 = __ltu64($l4, (__add64($l14, $l8)));
if ($t286) { continue 1; }
do {
$l63 = $l11 & 65535;
$l64 = (int)(($l63 === 6));
$t287 = $l64;
if ($t287) { break 1; }
$t288 = ($l63 !== 1);
if ($t288) { continue 2; }
} while (false);
do {
do {
do {
do {
do {
$l7 = $l16 & 65535;
$l16 = (int)(($l7 === 3));
$t289 = $l16;
if ($t289) { break 1; }
$t290 = $l7;
if ($t290) { break 2; }
F266::run(($l2 + 216) & 0xFFFFFFFF, $l6, $l4, $l14, $l8);
__storeI32($l2 + 1892, 0);
$t291 = __loadI64($l2 + 232);
$l8 = $t291;
__storeI64($l2 + 1904, $l8);
$t292 = __loadI64($l2 + 224);
$l14 = $t292;
__storeI64($l2 + 1896, $l14);
$t293 = __loadI32($l2 + 216);
__storeI32($l2 + 1888, $t293);
break 5;
} while (false);
do {
$l7 = $l52 & 65535;
$t294 = ($l7 === 10);
if ($t294) { break 1; }
$t295 = ($l7 !== 1);
if ($t295) { break 3; }
} while (false);
F266::run(($l2 + 192) & 0xFFFFFFFF, $l6, $l4, $l14, $l8);
__storeI32($l2 + 1892, 0);
$t296 = __loadI64($l2 + 208);
$l8 = $t296;
__storeI64($l2 + 1904, $l8);
$t297 = __loadI64($l2 + 200);
$l14 = $t297;
__storeI64($l2 + 1896, $l14);
$t298 = __loadI32($l2 + 192);
__storeI32($l2 + 1888, $t298);
break 4;
} while (false);
$t299 = ($l7 !== 1);
if ($t299) { break 1; }
$t300 = (($l52 & 65535) === 0);
if ($t300) { break 2; }
} while (false);
__storeI64($l60, 0);
__storeI64($l60 + 8, 0);
__storeI32($l60 + 16, 0);
__storeI32($l2 + 1888, 1097345);
continue 3;
} while (false);
F97::run(($l2 + 1664) & 0xFFFFFFFF, $l8);
$l7 = ($l59 + ($l51 & 65535)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t301 = ($l8 === 0);
if ($t301) { break 2; }
do {
$t302 = __loadI328U($l7);
$l11 = $t302;
$t303 = (((($l11 + 4294967264) & 0xFFFFFFFF) & 255) > 94);
if ($t303) { break 1; }
F99::run(($l2 + 1664) & 0xFFFFFFFF, $l11);
} while (false);
$l8 = __add64($l8, -1);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F267::run(($l2 + 240) & 0xFFFFFFFF, ($l2 + 1664) & 0xFFFFFFFF);
__storeI32($l2 + 1892, 0);
$t304 = __loadI64($l2 + 256);
$l8 = $t304;
__storeI64($l2 + 1904, $l8);
$t305 = __loadI64($l2 + 248);
$l14 = $t305;
__storeI64($l2 + 1896, $l14);
$t306 = __loadI32($l2 + 240);
__storeI32($l2 + 1888, $t306);
} while (false);
do {
do {
do {
do {
$t307 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l14) === 0);
if ($t307) { break 1; }
$t308 = ($l63 === 1);
if ($t308) { break 2; }
$t309 = ($l64 === 0);
if ($t309) { break 3; }
$t310 = __loadI64($l2 + 1952);
$l14 = $t310;
do {
$t311 = $l16;
if ($t311) { break 1; }
$t312 = __loadI64($l2 + 1944);
$t313 = (((int)((((($l14 < -6917529027641081856)) ? ((__shru64($l14, 56)) & 31) : $t312) === 0))) === 0);
if ($t313) { break 5; }
} while (false);
do {
$t314 = ($l14 < 1);
if ($t314) { break 1; }
F64::run(($l2 + 1936) & 0xFFFFFFFF);
} while (false);
$t315 = __loadI64($l2 + 1904);
__storeI64($l2 + 1952, $t315);
$t316 = __loadI64($l2 + 1896);
__storeI64($l2 + 1944, $t316);
$t317 = __loadI64($l2 + 1888);
__storeI64($l2 + 1936, $t317);
continue 5;
} while (false);
$t318 = ($l8 < 1);
if ($t318) { continue 4; }
F64::run(($l2 + 1888) & 0xFFFFFFFF);
continue 4;
} while (false);
$t319 = __loadI64($l2 + 1704);
$l14 = $t319;
do {
$t320 = $l16;
if ($t320) { break 1; }
$t321 = __loadI64($l2 + 1696);
$t322 = (((($l14 < -6917529027641081856)) ? ((__shru64($l14, 56)) & 31) : $t321) !== 0);
if ($t322) { break 2; }
} while (false);
do {
$t323 = ($l14 < 1);
if ($t323) { break 1; }
F64::run(($l2 + 1688) & 0xFFFFFFFF);
} while (false);
$t324 = __loadI64($l2 + 1904);
__storeI64($l2 + 1704, $t324);
$t325 = __loadI64($l2 + 1896);
__storeI64($l2 + 1696, $t325);
$t326 = __loadI64($l2 + 1888);
__storeI64($l2 + 1688, $t326);
continue 3;
} while (false);
$t327 = ($l8 < 1);
if ($t327) { continue 2; }
F64::run(($l2 + 1888) & 0xFFFFFFFF);
continue 2;
} while (false);
$t328 = ($l8 < 1);
if ($t328) { continue 1; }
F64::run(($l2 + 1888) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t329 = __loadI64($l62);
__storeI64($l2 + 1512, $t329);
$t330 = __loadI64($l62 + 8);
__storeI64($l2 + 1520, $t330);
$t331 = __loadI32($l62 + 16);
__storeI32($l2 + 1528, $t331);
$t332 = __loadI64($l61);
__storeI64($l2 + 1488, $t332);
$t333 = __loadI64($l61 + 8);
__storeI64($l2 + 1496, $t333);
$t334 = __loadI32($l61 + 16);
__storeI32($l2 + 1504, $t334);
$t335 = __loadI32($l2 + 1936);
$l7 = $t335;
$t336 = __loadI32($l2 + 1688);
$l11 = $t336;
break 2;
} while (false);
__storeI32($l2 + 1528, 0);
__storeI64($l2 + 1520, 0);
__storeI64($l2 + 1512, 0);
__storeI64($l2 + 1488, 0);
__storeI64($l2 + 1496, 0);
__storeI32($l2 + 1504, 0);
$l7 = 1097345;
$l11 = 1097345;
} while (false);
$t337 = __loadI64($l2 + 1512);
__storeI64($l58, $t337);
$t338 = __loadI64($l2 + 1520);
__storeI64($l58 + 8, $t338);
$t339 = __loadI32($l2 + 1528);
__storeI32($l58 + 16, $t339);
$t340 = __loadI64($l2 + 1488);
__storeI64($l57, $t340);
$t341 = __loadI64($l2 + 1496);
__storeI64($l57 + 8, $t341);
$t342 = __loadI32($l2 + 1504);
__storeI32($l57 + 16, $t342);
__storeI32($l2 + 1576, $l11);
__storeI64($l2 + 1512, 0);
__storeI64($l2 + 1520, 0);
__storeI32($l2 + 1528, 0);
__storeI32($l2 + 1552, $l7);
__storeI64($l2 + 1488, 0);
__storeI32($l2 + 1504, 0);
__storeI64($l2 + 1496, 0);
} while (false);
do {
$l65 = $l45 & 65535;
$l8 = (__add64($l65, 1)) << ((($l40 & 65535) ? 2 : 1) & 63);
$t343 = __ltu64($l31, $l8);
if ($t343) { break 1; }
$l22 = $l32;
$t344 = __ltu64($l4, (__add64($l8, $l22)));
if ($t344) { break 1; }
$l66 = $l44 & 65535;
$l67 = $l29;
$l12 = __add64(($l65 << (1 & 63)), 2);
$l7 = 0;
$l8 = 0;
$l52 = $l40 & 65535;
$l17 = $l22;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = $l7;
$t345 = ($l12 === $l8);
if ($t345) { break 2; }
do {
do {
$t346 = $l52;
if ($t346) { break 1; }
$t347 = F259::run($l3, $l4, __add64($l22, $l8));
$l7 = (($t347 & 65535) << (1 & 31)) & 0xFFFFFFFF;
break 2;
} while (false);
$t348 = F258::run($l3, $l4, $l17);
$l7 = $t348;
} while (false);
do {
$t349 = ($l7 > $l33);
if ($t349) { break 1; }
$l17 = __add64($l17, 4);
$l11 = (int)(($l8 === 0));
$l14 = __add64($l8, 2);
$l8 = $l14;
$t350 = $l11;
if ($t350) { continue 2; }
$l8 = $l14;
$t351 = ($l7 >= $l16);
if ($t351) { continue 2; }
} while (false);
break;
}
do {
$t352 = __loadI64($l2 + 1568);
$t353 = ($t352 < 1);
if ($t353) { break 1; }
F64::run(($l2 + 1552) & 0xFFFFFFFF);
} while (false);
do {
$t354 = __loadI64($l2 + 1592);
$t355 = ($t354 < 1);
if ($t355) { break 1; }
F64::run(($l2 + 1576) & 0xFFFFFFFF);
} while (false);
do {
$t356 = __loadI64($l2 + 1656);
$t357 = ($t356 === 0);
if ($t357) { break 1; }
F85::run($l10);
} while (false);
do {
$t358 = __loadI64($l1 + 16);
$t359 = ($t358 === 0);
if ($t359) { break 1; }
F85::run($l6);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 48);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1051901);
$l5 = 1;
break 3;
} while (false);
__storeI64($l2 + 1480, 0);
__storeI64($l2 + 1472, 0);
__storeI64($l2 + 1464, 0);
__storeI64($l2 + 1440, 0);
__storeI64($l2 + 1448, 0);
__storeI64($l2 + 1456, 0);
__storeI64($l2 + 1416, 0);
__storeI64($l2 + 1424, 0);
__storeI64($l2 + 1432, 0);
do {
do {
do {
do {
do {
do {
$t360 = ($l30 < 4);
if ($t360) { break 1; }
$t361 = __ltu64($l4, $l13);
if ($t361) { break 1; }
$l22 = $l30;
$t362 = __ltu64((__sub64($l4, $l13)), $l22);
if ($t362) { break 1; }
$l68 = __add64($l13, 6);
$l20 = __add64($l22, $l13);
$t363 = F259::run($l3, $l4, __add64($l13, 2));
$l18 = $t363 & 65535;
$l16 = 0;
$l69 = 0;
$l17 = 0;
$l6 = 0;
$l70 = 0;
$l71 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = __add64($l68, ($l17 << (3 & 63)));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t364 = ($l18 === $l17);
if ($t364) { break 2; }
$t365 = __ltu64($l20, (__add64($l8, 6)));
if ($t365) { break 2; }
$l17 = __add64($l17, 1);
$t366 = F259::run($l3, $l4, __add64($l8, -2));
$l10 = $t366;
$t367 = F259::run($l3, $l4, $l8);
$l11 = $t367;
$t368 = F258::run($l3, $l4, __add64($l8, 2));
$l7 = $t368;
$l19 = $l7;
$l14 = __sub64($l22, $l19);
$l12 = __add64($l8, 8);
$l8 = $l12;
$t369 = ($l7 > $l30);
if ($t369) { continue 1; }
$l8 = $l12;
$t370 = __ltu64($l14, 4);
if ($t370) { continue 1; }
break;
}
do {
do {
$l8 = __add64($l19, $l13);
$t371 = F259::run($l3, $l4, $l8);
$l7 = $t371 & 65535;
$t372 = ($l7 === 4);
if ($t372) { break 1; }
$t373 = ($l7 !== 12);
if ($t373) { break 2; }
$l7 = $l11 & 65535;
$l10 = $l10 & 65535;
$l11 = ($l10) ? 1 : ((($l7 === 4)) ? 2 : 1);
$l7 = (($l10 === 3)) ? ((($l7 === 10)) ? 3 : $l11) : $l11;
$t374 = $l7;
$l7 = (int)(($l7 > $l16));
$l16 = ($l7) ? $t374 : $l16;
$l69 = ($l7) ? $l8 : $l69;
continue 4;
} while (false);
$l7 = $l11 & 65535;
$l10 = $l10 & 65535;
$l11 = ($l10) ? 1 : ((($l7 === 3)) ? 2 : 1);
$l7 = (($l10 === 3)) ? ((($l7 === 1)) ? 3 : $l11) : $l11;
$t375 = $l7;
$l7 = (int)(($l7 > $l6));
$l6 = ($l7) ? $t375 : $l6;
$l71 = ($l7) ? $l8 : $l71;
continue 3;
} while (false);
$l70 = ($l7) ? $l70 : ((($l70 === 0)) ? $l8 : $l70);
continue 2;
} while (false);
break;
}
do {
$t376 = ($l69 === 0);
if ($t376) { break 1; }
$l8 = __add64($l69, 16);
$t377 = __ltu64($l20, $l8);
if ($t377) { break 1; }
$t378 = F258::run($l3, $l4, __add64($l69, 4));
$l7 = $t378;
$t379 = F258::run($l3, $l4, __add64($l69, 12));
$l10 = $t379;
$l17 = $l7;
$l13 = (($l7 < 16)) ? $l20 : ((__ltu64((__sub64($l20, $l69)), $l17)) ? $l20 : (__add64($l69, $l17)));
$l8 = __sub64($l13, $l8);
$t380 = __ltu64($l13, $l8);
if ($t380) { break 4; }
$l8 = __divu64($l8, 12);
$l17 = $l10;
$l12 = (__ltu64($l8, $l17)) ? $l8 : $l17;
$l22 = __add64($l69, 16);
$l16 = 0;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = __add64($l22, (__mul64($l17, 12)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t381 = ($l12 === $l17);
if ($t381) { break 3; }
$l14 = __add64($l8, 12);
$t382 = __ltu64($l13, $l14);
if ($t382) { break 3; }
$t383 = F258::run($l3, $l4, $l8);
$l10 = $t383;
$t384 = F258::run($l3, $l4, __add64($l8, 4));
$l7 = $t384;
$l17 = __add64($l17, 1);
$t385 = F258::run($l3, $l4, __add64($l8, 8));
$l11 = $t385;
$l8 = $l14;
$t386 = ($l10 > $l7);
if ($t386) { continue 1; }
break;
}
do {
$t387 = __loadI64($l2 + 1448);
$t388 = ($t387 === 0);
if ($t388) { break 1; }
$t389 = ($l10 <= $l16);
if ($t389) { break 3; }
} while (false);
$t390 = F74::run(($l2 + 1440) & 0xFFFFFFFF, 12, 2144288249);
$l16 = $t390;
__storeI32($l16 + 8, $l11);
__storeI32($l16 + 4, $l7);
__storeI32($l16, $l10);
$l16 = $l7;
continue 1;
}
} while (false);
$l59 = 0;
do {
$t391 = ($l71 === 0);
if ($t391) { break 1; }
$l13 = __add64($l71, 14);
$t392 = __ltu64($l20, $l13);
if ($t392) { break 1; }
$t393 = F259::run($l3, $l4, __add64($l71, 2));
$l7 = $t393;
$t394 = F259::run($l3, $l4, __add64($l71, 6));
$l10 = $t394;
$t395 = (($l10 & 65535) < 2);
if ($t395) { break 1; }
$l8 = $l10;
$t396 = (($l8 & 1) & 0xFFFFFFFF);
if ($t396) { break 1; }
$l17 = $l7 & 65535;
$l68 = ((($l7 & 65535) < 14)) ? $l20 : ((__ltu64((__sub64($l20, $l71)), $l17)) ? $l20 : (__add64($l71, $l17)));
$l17 = __sub64($l68, $l71);
$t397 = __ltu64($l68, $l17);
if ($t397) { break 5; }
$l8 = $l8 & 65535;
$t398 = __ltu64($l17, (__add64(($l8 << (2 & 63)), 16)));
if ($t398) { break 1; }
$l12 = __shru64($l8, 1);
$l22 = __add64((__add64($l71, $l8)), 16);
$l19 = __add64($l22, $l8);
$l18 = __add64($l19, $l8);
$l16 = 0;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = $l17 << (1 & 63);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = $l14;
$t399 = ($l12 === $l17);
if ($t399) { break 2; }
$t400 = F259::run($l3, $l4, __add64($l13, $l8));
$l7 = $t400;
$l14 = __add64($l8, 2);
$l17 = __add64($l17, 1);
$t401 = F259::run($l3, $l4, __add64($l22, $l8));
$l10 = $t401;
$l11 = $l7 & 65535;
$t402 = (($l10 & 65535) > $l11);
if ($t402) { continue 1; }
break;
}
do {
$t403 = __loadI64($l2 + 1472);
$t404 = ($t403 === 0);
if ($t404) { break 1; }
$t405 = ($l11 <= ($l16 & 65535));
if ($t405) { break 2; }
} while (false);
$t406 = F264::run($l3, $l4, __add64($l8, $l19));
$l16 = $t406;
$l8 = __add64($l18, $l8);
$t407 = F259::run($l3, $l4, $l8);
$l6 = $t407;
$t408 = F74::run(($l2 + 1464) & 0xFFFFFFFF, 12, 2144288249);
$l11 = $t408;
__storeI3216($l11 + 10, $l6);
__storeI3216($l11 + 8, $l16);
__storeI3216($l11 + 6, $l7);
__storeI3216($l11 + 4, $l10);
__storeI6432($l11, $l8);
$l16 = $l7;
continue 2;
} while (false);
break;
}
$l59 = ($l68 & 0xFFFFFFFF);
} while (false);
$t409 = ($l70 === 0);
if ($t409) { break 2; }
$t410 = __ltu64($l20, (__add64($l70, 262)));
if ($t410) { break 2; }
$l7 = ((($l3 + (($l70 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 6) & 0xFFFFFFFF;
$l8 = 256;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t411 = ($l8 === 0);
if ($t411) { break 3; }
$t412 = __loadI328U($l7);
$l10 = $t412;
$t413 = F74::run(($l2 + 1416) & 0xFFFFFFFF, 1, 2144288249);
__storeI328($t413, $l10);
$l8 = __add64($l8, -1);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 24);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1058572);
do {
$t414 = __loadI64($l2 + 1568);
$t415 = ($t414 < 1);
if ($t415) { break 1; }
F64::run(($l2 + 1552) & 0xFFFFFFFF);
} while (false);
do {
$t416 = __loadI64($l2 + 1592);
$t417 = ($t416 < 1);
if ($t417) { break 1; }
F64::run(($l2 + 1576) & 0xFFFFFFFF);
} while (false);
do {
$t418 = __loadI64($l2 + 1656);
$t419 = ($t418 === 0);
if ($t419) { break 1; }
F85::run($l10);
} while (false);
$l5 = 1;
$t420 = __loadI64($l1 + 16);
$t421 = ($t420 === 0);
if ($t421) { break 7; }
F85::run($l6);
break 7;
} while (false);
F265::run(($l2 + 1396) & 0xFFFFFFFF, $l5, $l9, 1801810542);
$t422 = __loadI328U($l2 + 1396);
$t423 = ($t422 === 1);
if ($t423) { break 3; }
__storeI64($l2 + 1384, 0);
__storeI64($l2 + 1376, 0);
__storeI64($l2 + 1368, 0);
break 4;
} while (false);
F45::run(1072144124, 239);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1072144124, 369);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t424 = __loadI6432U($l2 + 1412);
$l8 = $t424;
$t425 = __loadI6432U($l2 + 1408);
$l17 = $t425;
__storeI64($l2 + 1704, 0);
__storeI64($l2 + 1696, 0);
__storeI64($l2 + 1688, 0);
do {
$t426 = __ltu64($l8, 4);
if ($t426) { break 1; }
$l20 = __add64($l8, $l17);
$t427 = __ltu64($l4, $l20);
if ($t427) { break 1; }
do {
$t428 = F259::run($l3, $l4, $l17);
$t429 = (($t428 & 65535) === 0);
if ($t429) { break 1; }
__storeI64($l2 + 1384, 0);
__storeI64($l2 + 1376, 0);
__storeI64($l2 + 1368, 0);
break 3;
} while (false);
$l14 = __add64($l17, 4);
$t430 = F259::run($l3, $l4, __add64($l17, 2));
$l70 = $t430 & 65535;
$l22 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t431 = ($l22 === $l70);
if ($t431) { break 2; }
$l8 = __add64($l14, 6);
$t432 = __ltu64($l20, $l8);
if ($t432) { break 2; }
$t433 = F259::run($l3, $l4, __add64($l14, 2));
$l16 = $t433;
$l19 = $l16 & 65535;
do {
$t434 = F259::run($l3, $l4, __add64($l14, 4));
$t435 = (($t434 & 65285) !== 1);
if ($t435) { break 1; }
$l18 = __add64($l14, 14);
$t436 = __ltu64($l20, $l18);
if ($t436) { break 1; }
$l17 = __divu64((__sub64($l20, $l18)), 6);
$l13 = __divu64((__sub64($l4, $l18)), 6);
$l17 = (__ltu64($l17, $l13)) ? $l17 : $l13;
$t437 = F259::run($l3, $l4, $l8);
$l8 = $t437 & 65535;
$l12 = (__ltu64($l17, $l8)) ? $l17 : $l8;
$t438 = ($l12 === 0);
if ($t438) { break 1; }
$l17 = __add64($l14, 16);
$l7 = 0;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = $l7;
do {
$t439 = ($l12 !== $l8);
if ($t439) { break 1; }
$l8 = $l12;
break 3;
} while (false);
$t440 = F259::run($l3, $l4, __add64($l17, -2));
$t441 = F259::run($l3, $l4, $l17);
$l7 = (($t440 << (16 & 31)) & 0xFFFFFFFF) | ($t441 & 65535);
$l17 = __add64($l17, 6);
$l10 = (int)(($l8 === 0));
$l13 = __add64($l8, 1);
$l8 = $l13;
$t442 = $l10;
if ($t442) { continue 1; }
$l8 = $l13;
$t443 = ($l7 >= $l11);
if ($t443) { continue 1; }
break;
}
$l8 = __add64($l13, -1);
} while (false);
$t444 = F74::run(($l2 + 1688) & 0xFFFFFFFF, 8, 1551604579);
$l7 = $t444;
__storeI328($l7 + 6, (int)(!__ltu64($l8, $l12)));
__storeI6416($l7 + 4, $l12);
__storeI6432($l7, $l18);
} while (false);
$l22 = __add64($l22, 1);
$l14 = __add64($l14, $l19);
$t445 = (($l16 & 65535) > 5);
if ($t445) { continue 1; }
break;
}
} while (false);
$t446 = __loadI64($l2 + 1704);
__storeI64($l2 + 1384, $t446);
$t447 = __loadI64($l2 + 1696);
__storeI64($l2 + 1376, $t447);
$t448 = __loadI64($l2 + 1688);
__storeI64($l2 + 1368, $t448);
break 2;
} while (false);
__storeI64($l2 + 1384, 0);
__storeI64($l2 + 1376, 0);
__storeI64($l2 + 1368, 0);
} while (false);
F265::run(($l2 + 1348) & 0xFFFFFFFF, $l5, $l9, 1196445523);
do {
do {
do {
do {
$t449 = __loadI328U($l2 + 1348);
$t450 = ($t449 !== 1);
if ($t450) { break 1; }
$t451 = __loadI32($l2 + 1364);
$l72 = $t451;
$t452 = __loadI32($l2 + 1360);
$l73 = $t452;
$l74 = 0;
__storeI64($l2 + 1936, 0);
__storeI64($l2 + 1944, 0);
__storeI64($l2 + 1952, 0);
F268::run(($l2 + 1688) & 0xFFFFFFFF, $l3, $l4, $l73, $l72);
do {
do {
$t453 = __loadI328U($l2 + 1688);
$t454 = ($t453 !== 1);
if ($t454) { break 1; }
$t455 = __loadI64($l2 + 1720);
$l12 = $t455;
$t456 = __loadI64($l2 + 1712);
$l71 = $t456;
$t457 = __loadI64($l2 + 1704);
$l68 = $t457;
$t458 = __loadI64($l2 + 1696);
$l8 = $t458;
__storeI64($l2 + 1832, 7235441220202623598);
F269::run(($l2 + 1688) & 0xFFFFFFFF, $l3, $l4, $l8, $l12, ($l2 + 1832) & 0xFFFFFFFF, 2);
$t459 = __loadI64($l2 + 1696);
$l69 = $t459;
$t460 = (((int)(($l69 === 0))) === 0);
if ($t460) { break 2; }
do {
$t461 = __loadI64($l2 + 1704);
$t462 = ($t461 === 0);
if ($t462) { break 1; }
$t463 = __loadI6432U($l2 + 1688);
F85::run($t463);
} while (false);
$l74 = 0;
} while (false);
__storeI64($l2 + 1336, $l74);
__storeI64($l2 + 1328, $l74);
__storeI64($l2 + 1320, $l74);
$l62 = 0;
break 4;
} while (false);
$l61 = 0;
$l75 = 0;
do {
$t464 = (($l45 & 65535) > 4096);
if ($t464) { break 1; }
$t465 = F270::run($l65, 8, 1921416453);
$l61 = ($t465 & 0xFFFFFFFF);
$l75 = $l65;
} while (false);
$l76 = __add64($l68, 2);
$l52 = (int)(__ltu64($l76, $l68));
$l62 = ($l12 & 0xFFFFFFFF);
$t466 = __loadI32($l2 + 1688);
$l30 = $t466;
$l19 = 0;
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
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = $l19;
$t467 = ($l14 === $l69);
if ($t467) { break 19; }
$l19 = __add64($l14, 1);
$l6 = ($l14 & 0xFFFFFFFF);
$t468 = __loadI6416U((($l30 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $t468;
$t469 = !__ltu64($l8, $l71);
if ($t469) { continue 1; }
do {
$t470 = $l52;
if ($t470) { break 1; }
$l8 = __add64($l76, ($l8 << (1 & 63)));
$t471 = __ltu64($l8, $l76);
if ($t471) { break 3; }
$t472 = F259::run($l3, $l4, $l8);
$l13 = __add64($l68, ($t472 & 65535));
$t473 = __ltu64($l13, $l68);
if ($t473) { break 4; }
$l8 = __add64($l13, 6);
$t474 = __ltu64($l8, $l13);
if ($t474) { break 5; }
$t475 = __ltu64($l12, $l8);
if ($t475) { continue 2; }
$t476 = F259::run($l3, $l4, $l13);
$l7 = $t476;
$t477 = F259::run($l3, $l4, __add64($l13, 4));
$l17 = $t477 & 65535;
$l22 = __add64($l8, ($l17 << (1 & 63)));
$t478 = __ltu64($l22, $l8);
if ($t478) { break 6; }
$t479 = __ltu64($l12, $l22);
if ($t479) { continue 2; }
$l77 = 1 << ($l14 & 63);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t480 = ($l17 === 0);
if ($t480) { continue 3; }
$t481 = F259::run($l3, $l4, $l8);
$l14 = __add64($l13, ($t481 & 65535));
$t482 = __ltu64($l14, $l13);
if ($t482) { break 8; }
F271::run(($l2 + 1888) & 0xFFFFFFFF, $l3, $l4, $l12, 9, $l7, $l14);
do {
$t483 = __loadI3216U($l2 + 1888);
$t484 = ($t483 !== 2);
if ($t484) { break 1; }
$t485 = __loadI64($l2 + 1896);
$l14 = $t485;
$l22 = __add64($l14, 10);
$t486 = __ltu64($l22, $l14);
if ($t486) { break 10; }
$t487 = __ltu64($l12, $l22);
if ($t487) { break 1; }
$t488 = F259::run($l3, $l4, $l14);
$l16 = $t488;
$t489 = F259::run($l3, $l4, __add64($l14, 2));
$l18 = __add64($l14, ($t489 & 65535));
$t490 = __ltu64($l18, $l14);
if ($t490) { break 11; }
$t491 = F259::run($l3, $l4, __add64($l14, 4));
$l10 = $t491;
$t492 = F259::run($l3, $l4, __add64($l14, 6));
$l11 = $t492;
$t493 = F272::run($l10);
$l20 = $t493;
$t494 = F272::run($l11);
$l70 = $t494;
$t495 = (($l10 & 4) === 0);
if ($t495) { break 1; }
do {
do {
do {
$t496 = (($l16 & 65535) + 4294967295) & 0xFFFFFFFF;
if ($t496 === 0) { break 1; } elseif ($t496 === 1) { break 2; } else { break 4; }
} while (false);
$t497 = F259::run($l3, $l4, __add64($l14, 8));
$l51 = $t497;
$l78 = __add64($l22, (($l51 & 65535) << (1 & 63)));
$t498 = __ltu64($l78, $l22);
if ($t498) { break 14; }
$t499 = __ltu64($l12, $l78);
if ($t499) { break 3; }
F273::run(($l2 + 1800) & 0xFFFFFFFF, $l3, $l4, $l18, $l12, $l77, $l61, $l75);
$l78 = __add64($l20, 2);
$t500 = __ltu64($l78, $l20);
if ($t500) { break 15; }
$l22 = __add64($l78, $l70);
$t501 = __ltu64($l22, $l78);
if ($t501) { break 16; }
$t502 = __loadI3216U($l2 + 1802);
$l64 = $t502;
$t503 = __loadI3216U($l2 + 1800);
$l57 = $t503;
$l58 = 0;
$l60 = 0;
$l63 = 0;
break 2;
} while (false);
$l78 = __add64($l14, 16);
$t504 = __ltu64($l78, $l14);
if ($t504) { break 16; }
$t505 = __ltu64($l12, $l78);
if ($t505) { break 2; }
$t506 = F259::run($l3, $l4, __add64($l14, 8));
$l79 = __add64($l14, ($t506 & 65535));
$t507 = __ltu64($l79, $l14);
if ($t507) { break 17; }
$t508 = F259::run($l3, $l4, $l22);
$l80 = __add64($l14, ($t508 & 65535));
$t509 = __ltu64($l80, $l14);
if ($t509) { break 18; }
$t510 = F259::run($l3, $l4, __add64($l14, 12));
$l51 = $t510;
$t511 = F259::run($l3, $l4, __add64($l14, 14));
$l63 = $t511;
$l22 = __add64($l20, $l70);
$t512 = __ltu64($l22, $l20);
if ($t512) { break 19; }
$l20 = __mul64(($l63 & 65535), ($l51 & 65535));
$t513 = __ltu64((__add64($l20, -262145)), -262144);
if ($t513) { break 2; }
F20::run(($l2 + 176) & 0xFFFFFFFF, $l20, 0, $l22, 0);
$t514 = __loadI64($l2 + 184);
$t515 = (((int)(($t514 === 0))) === 0);
if ($t515) { break 20; }
$t516 = __loadI64($l2 + 176);
$l20 = __add64($l78, $t516);
$t517 = __ltu64($l20, $l78);
if ($t517) { break 21; }
$t518 = __ltu64($l12, $l20);
if ($t518) { break 2; }
F273::run(($l2 + 1776) & 0xFFFFFFFF, $l3, $l4, $l18, $l12, $l77, $l61, $l75);
$l60 = ($l80 & 0xFFFFFFFF);
$l58 = ($l79 & 0xFFFFFFFF);
$t519 = __loadI3216U($l2 + 1778);
$l64 = $t519;
$t520 = __loadI3216U($l2 + 1776);
$l57 = $t520;
} while (false);
$t521 = F74::run(($l2 + 1936) & 0xFFFFFFFF, 36, 1921416453);
$l11 = $t521;
__storeI3216($l11 + 34, $l64);
__storeI3216($l11 + 32, $l57);
__storeI3216($l11 + 30, (((($l10 << (1 & 31)) & 0xFFFFFFFF) & 2) + ($l10 & 2)) & 0xFFFFFFFF);
__storeI6416($l11 + 28, $l22);
__storeI3216($l11 + 26, $l63);
__storeI3216($l11 + 24, $l51);
__storeI3216($l11 + 22, $l16);
__storeI3216($l11 + 20, $l6);
__storeI32($l11 + 16, $l62);
__storeI32($l11 + 12, $l60);
__storeI32($l11 + 8, $l58);
__storeI6432($l11 + 4, $l18);
__storeI6432($l11, $l14);
} while (false);
$l17 = __add64($l17, -1);
$l8 = __add64($l8, 2);
continue 1;
}
} while (false);
break;
}
F45::run(960708226, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(960708226, 76);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(960708226, 71);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(960708226, 86);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(960708226, 106);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(960708226, 131);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(960708226, 150);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(960708226, 161);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(960708226, 205);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(960708226, 224);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(960708226, 223);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(960708226, 257);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(960708226, 262);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(960708226, 271);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(960708226, 298);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(960708226, 316);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(960708226, 312);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l80 = 0;
__storeI64($l2 + 1312, 0);
__storeI64($l2 + 1304, 0);
__storeI64($l2 + 1296, 0);
__storeI64($l2 + 1320, 0);
__storeI64($l2 + 1328, 0);
__storeI64($l2 + 1336, 0);
__storeI64($l2 + 1272, 0);
__storeI64($l2 + 1280, 0);
__storeI64($l2 + 1288, 0);
$l61 = 0;
$l62 = 0;
$l74 = 0;
break 3;
} while (false);
do {
$t522 = __loadI64($l2 + 1704);
$t523 = ($t522 === 0);
if ($t523) { break 1; }
F85::run($l30);
} while (false);
$l74 = 0;
do {
do {
$t524 = __loadI64($l2 + 1944);
$t525 = ($t524 === 0);
if ($t525) { break 1; }
$l62 = $l61;
$l74 = $l75;
break 2;
} while (false);
$l62 = 0;
$t526 = ($l75 === 0);
if ($t526) { break 1; }
F85::run($l61);
} while (false);
$t527 = __loadI64($l2 + 1952);
__storeI64($l2 + 1336, $t527);
$t528 = __loadI64($l2 + 1944);
__storeI64($l2 + 1328, $t528);
$t529 = __loadI64($l2 + 1936);
__storeI64($l2 + 1320, $t529);
} while (false);
$t530 = __loadI64($l2 + 1320);
$l8 = $t530;
$l80 = 0;
__storeI64($l2 + 1320, 0);
__storeI64($l2 + 1296, $l8);
$t531 = __loadI64($l2 + 1328);
$l8 = $t531;
__storeI64($l2 + 1328, 0);
__storeI64($l2 + 1304, $l8);
$t532 = __loadI64($l2 + 1336);
$l8 = $t532;
__storeI64($l2 + 1336, 0);
__storeI64($l2 + 1312, $l8);
__storeI64($l2 + 1936, 0);
__storeI64($l2 + 1944, 0);
__storeI64($l2 + 1952, 0);
F268::run(($l2 + 1688) & 0xFFFFFFFF, $l3, $l4, $l73, $l72);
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
do {
$t533 = __loadI328U($l2 + 1688);
$t534 = ($t533 !== 1);
if ($t534) { break 1; }
$t535 = __loadI64($l2 + 1720);
$l12 = $t535;
$t536 = __loadI64($l2 + 1712);
$l70 = $t536;
$t537 = __loadI64($l2 + 1704);
$l20 = $t537;
$t538 = __loadI64($l2 + 1696);
$l8 = $t538;
__storeI64($l2 + 1896, 7092174824870671981);
__storeI64($l2 + 1888, 7884515880806216299);
F269::run(($l2 + 1688) & 0xFFFFFFFF, $l3, $l4, $l8, $l12, ($l2 + 1888) & 0xFFFFFFFF, 4);
$t539 = __loadI64($l2 + 1696);
$l18 = $t539;
$l80 = 0;
$l58 = 0;
do {
$t540 = (($l45 & 65535) > 4096);
if ($t540) { break 1; }
$l80 = 0;
$l58 = 0;
$t541 = ($l18 === 0);
if ($t541) { break 1; }
$t542 = F270::run($l65, 8, 2567956003);
$l58 = ($t542 & 0xFFFFFFFF);
$l80 = $l65;
} while (false);
$l68 = __add64($l20, 2);
$l52 = (int)(__ltu64($l68, $l20));
$l60 = ($l12 & 0xFFFFFFFF);
$t543 = __loadI32($l2 + 1688);
$l6 = $t543;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t544 = ($l14 === $l18);
if ($t544) { break 17; }
$l7 = ($l14 & 0xFFFFFFFF);
$l19 = __add64($l14, 1);
$l14 = $l19;
$t545 = __loadI3216U((($l6 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l11 = $t545;
$l22 = $l11 & 65535;
$t546 = !__ltu64($l22, $l70);
if ($t546) { continue 1; }
$t547 = $l52;
if ($t547) { break 3; }
$l8 = __add64($l68, ($l22 << (1 & 63)));
$t548 = __ltu64($l8, $l68);
if ($t548) { break 4; }
$t549 = F259::run($l3, $l4, $l8);
$l13 = __add64($l20, ($t549 & 65535));
$t550 = __ltu64($l13, $l20);
if ($t550) { break 5; }
$l8 = __add64($l13, 6);
$t551 = __ltu64($l8, $l13);
if ($t551) { break 6; }
$l14 = $l19;
$t552 = __ltu64($l12, $l8);
if ($t552) { continue 1; }
$t553 = F259::run($l3, $l4, $l13);
$l7 = $t553;
$t554 = F259::run($l3, $l4, __add64($l13, 2));
$l51 = $t554;
$t555 = F259::run($l3, $l4, __add64($l13, 4));
$l17 = $t555 & 65535;
$l69 = __add64($l8, ($l17 << (1 & 63)));
$t556 = __ltu64($l69, $l8);
if ($t556) { break 7; }
$l14 = $l19;
$t557 = __ltu64($l12, $l69);
if ($t557) { continue 1; }
$l63 = 0;
do {
$t558 = (($l51 & 16) === 0);
if ($t558) { break 1; }
$l14 = __add64($l69, 2);
$t559 = __ltu64($l14, $l69);
if ($t559) { break 9; }
$t560 = __ltu64($l12, $l14);
if ($t560) { break 1; }
$t561 = F259::run($l3, $l4, $l69);
$l63 = $t561;
} while (false);
$l77 = 1 << ($l22 & 63);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t562 = (((int)(($l17 === 0))) === 0);
if ($t562) { break 1; }
$l14 = $l19;
continue 3;
} while (false);
$t563 = F259::run($l3, $l4, $l8);
$l14 = __add64($l13, ($t563 & 65535));
$t564 = __ltu64($l14, $l13);
if ($t564) { break 10; }
F271::run(($l2 + 1832) & 0xFFFFFFFF, $l3, $l4, $l12, 9, $l7, $l14);
do {
$t565 = __loadI3216U($l2 + 1832);
$l10 = $t565;
$t566 = (((($l10 + 4294967289) & 0xFFFFFFFF) & 65535) < 65533);
if ($t566) { break 1; }
$t567 = __loadI64($l2 + 1840);
$l14 = $t567;
$l22 = __add64($l14, 12);
$t568 = __ltu64($l22, $l14);
if ($t568) { break 12; }
$t569 = __ltu64($l12, $l22);
if ($t569) { break 1; }
$t570 = F259::run($l3, $l4, $l14);
$t571 = (($t570 & 65535) !== 1);
if ($t571) { break 1; }
$t572 = F259::run($l3, $l4, __add64($l14, 2));
$l22 = __add64($l14, ($t572 & 65535));
$t573 = __ltu64($l22, $l14);
if ($t573) { break 13; }
$t574 = F259::run($l3, $l4, __add64($l14, 4));
$l69 = __add64($l14, ($t574 & 65535));
$t575 = __ltu64($l69, $l14);
if ($t575) { break 14; }
$t576 = F259::run($l3, $l4, __add64($l14, 6));
$l16 = $t576;
$t577 = F259::run($l3, $l4, __add64($l14, 8));
$l76 = __add64($l14, ($t577 & 65535));
$t578 = __ltu64($l76, $l14);
if ($t578) { break 15; }
$t579 = F259::run($l3, $l4, __add64($l14, 10));
$l78 = __add64($l14, ($t579 & 65535));
$t580 = __ltu64($l78, $l14);
if ($t580) { break 16; }
$t581 = (($l16 & 65535) === 0);
if ($t581) { break 1; }
$l71 = __add64($l22, 4);
$t582 = __ltu64($l71, $l22);
if ($t582) { break 17; }
$t583 = __ltu64($l12, $l71);
if ($t583) { break 1; }
$l71 = __add64($l69, 4);
$t584 = __ltu64($l71, $l69);
if ($t584) { break 18; }
$t585 = __ltu64($l12, $l71);
if ($t585) { break 1; }
F273::run(($l2 + 1800) & 0xFFFFFFFF, $l3, $l4, $l22, $l12, $l77, $l58, $l80);
$t586 = __loadI32($l2 + 1800);
$l64 = $t586;
F273::run(($l2 + 1776) & 0xFFFFFFFF, $l3, $l4, $l69, $l12, 0, 0, 0);
$t587 = __loadI32($l2 + 1776);
$l57 = $t587;
$t588 = F74::run(($l2 + 1936) & 0xFFFFFFFF, 44, 2567956003);
$l30 = $t588;
__storeI328($l30 + 40, $l10);
__storeI32($l30 + 36, $l57);
__storeI32($l30 + 32, $l64);
__storeI3216($l30 + 30, $l16);
__storeI3216($l30 + 28, $l63);
__storeI3216($l30 + 26, $l51);
__storeI3216($l30 + 24, $l11);
__storeI32($l30 + 20, $l60);
__storeI6432($l30 + 16, $l78);
__storeI6432($l30 + 12, $l76);
__storeI6432($l30 + 8, $l69);
__storeI6432($l30 + 4, $l22);
__storeI6432($l30, $l14);
} while (false);
$l17 = __add64($l17, -1);
$l8 = __add64($l8, 2);
continue 1;
}
break;
}
} while (false);
__storeI64($l2 + 1288, 0);
__storeI64($l2 + 1280, 0);
__storeI64($l2 + 1272, 0);
$l61 = 0;
break 16;
} while (false);
F45::run(1283978001, 87);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1283978001, 86);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1283978001, 81);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1283978001, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1283978001, 122);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1283978001, 141);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1283978001, 176);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1283978001, 204);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1283978001, 216);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1283978001, 225);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1283978001, 240);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1283978001, 249);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1283978001, 264);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1283978001, 269);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t589 = __loadI64($l2 + 1704);
$t590 = ($t589 === 0);
if ($t590) { break 1; }
F85::run($l6);
} while (false);
do {
do {
$t591 = __loadI64($l2 + 1944);
$t592 = ($t591 === 0);
if ($t592) { break 1; }
$l61 = $l58;
break 2;
} while (false);
$l7 = (int)(($l80 === 0));
$l61 = 0;
$l80 = 0;
$t593 = $l7;
if ($t593) { break 1; }
F85::run($l58);
} while (false);
$t594 = __loadI64($l2 + 1952);
__storeI64($l2 + 1288, $t594);
$t595 = __loadI64($l2 + 1944);
__storeI64($l2 + 1280, $t595);
$t596 = __loadI64($l2 + 1936);
__storeI64($l2 + 1272, $t596);
} while (false);
$t597 = __loadI64($l2 + 1288);
__storeI64($l2 + 1264, $t597);
$t598 = __loadI64($l2 + 1280);
__storeI64($l2 + 1256, $t598);
$t599 = __loadI64($l2 + 1272);
__storeI64($l2 + 1248, $t599);
__storeI64($l2 + 1272, 0);
__storeI64($l2 + 1280, 0);
__storeI64($l2 + 1288, 0);
F265::run(($l2 + 1228) & 0xFFFFFFFF, $l5, $l9, 1196643650);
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
do {
do {
do {
$t600 = __loadI328U($l2 + 1228);
$t601 = ($t600 !== 1);
if ($t601) { break 1; }
$t602 = __loadI32($l2 + 1244);
$l58 = $t602;
$t603 = __loadI32($l2 + 1240);
$l60 = $t603;
__storeI64($l2 + 1936, 0);
__storeI64($l2 + 1944, 0);
__storeI64($l2 + 1952, 0);
F268::run(($l2 + 1688) & 0xFFFFFFFF, $l3, $l4, $l60, $l58);
do {
$t604 = __loadI328U($l2 + 1688);
$t605 = ($t604 !== 1);
if ($t605) { break 1; }
$t606 = __loadI64($l2 + 1720);
$l12 = $t606;
$t607 = __loadI64($l2 + 1712);
$l81 = $t607;
$t608 = __loadI64($l2 + 1704);
$l82 = $t608;
$t609 = __loadI64($l2 + 1696);
$l8 = $t609;
__storeI32($l2 + 1776, 1818847073);
F269::run(($l2 + 1688) & 0xFFFFFFFF, $l3, $l4, $l8, $l12, ($l2 + 1776) & 0xFFFFFFFF, 1);
do {
$t610 = __loadI64($l2 + 1696);
$l83 = $t610;
$t611 = (((int)(($l83 === 0))) === 0);
if ($t611) { break 1; }
do {
$t612 = __loadI64($l2 + 1704);
$t613 = ($t612 === 0);
if ($t613) { break 1; }
$t614 = __loadI6432U($l2 + 1688);
F85::run($t614);
} while (false);
__storeI64($l2 + 1192, 0);
__storeI64($l2 + 1184, 0);
__storeI64($l2 + 1176, 0);
break 19;
} while (false);
$l84 = __add64($l82, 2);
$l57 = (int)(__ltu64($l84, $l82));
$l8 = 0;
$t615 = __loadI32($l2 + 1688);
$l64 = $t615;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t616 = ($l8 === $l83);
if ($t616) { break 18; }
$l7 = ($l8 & 0xFFFFFFFF);
$l79 = __add64($l8, 1);
$l8 = $l79;
$t617 = __loadI6416U((($l64 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l17 = $t617;
$t618 = !__ltu64($l17, $l81);
if ($t618) { continue 1; }
$t619 = $l57;
if ($t619) { break 4; }
$l8 = __add64($l84, ($l17 << (1 & 63)));
$t620 = __ltu64($l8, $l84);
if ($t620) { break 5; }
$t621 = F259::run($l3, $l4, $l8);
$l71 = __add64($l82, ($t621 & 65535));
$t622 = __ltu64($l71, $l82);
if ($t622) { break 6; }
$l77 = __add64($l71, 6);
$t623 = __ltu64($l77, $l71);
if ($t623) { break 7; }
$l8 = $l79;
$t624 = __ltu64($l12, $l77);
if ($t624) { continue 1; }
$t625 = F259::run($l3, $l4, $l71);
$l52 = $t625;
$t626 = F259::run($l3, $l4, __add64($l71, 4));
$l75 = $t626 & 65535;
$l17 = __add64($l77, ($l75 << (1 & 63)));
$t627 = __ltu64($l17, $l77);
if ($t627) { break 8; }
$l8 = $l79;
$t628 = __ltu64($l12, $l17);
if ($t628) { continue 1; }
$l68 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t629 = ($l68 !== $l75);
if ($t629) { break 1; }
$l8 = $l79;
continue 3;
} while (false);
$t630 = F259::run($l3, $l4, __add64(($l68 << (1 & 63)), $l77));
$l8 = __add64($l71, ($t630 & 65535));
$t631 = __ltu64($l8, $l71);
if ($t631) { break 10; }
$l68 = __add64($l68, 1);
F271::run(($l2 + 1800) & 0xFFFFFFFF, $l3, $l4, $l12, 7, $l52, $l8);
$t632 = __loadI3216U($l2 + 1800);
$t633 = ($t632 !== 4);
if ($t633) { continue 1; }
$t634 = __loadI64($l2 + 1808);
$l70 = $t634;
$l69 = __add64($l70, 6);
$t635 = __ltu64($l69, $l70);
if ($t635) { break 11; }
$t636 = __ltu64($l12, $l69);
if ($t636) { continue 1; }
$t637 = F259::run($l3, $l4, $l70);
$t638 = (($t637 & 65535) !== 1);
if ($t638) { continue 1; }
$t639 = F259::run($l3, $l4, __add64($l70, 2));
$l14 = __add64($l70, ($t639 & 65535));
$t640 = __ltu64($l14, $l70);
if ($t640) { break 12; }
$t641 = F259::run($l3, $l4, __add64($l70, 4));
$l8 = $t641 & 65535;
$l17 = __add64($l69, ($l8 << (1 & 63)));
$t642 = __ltu64($l17, $l69);
if ($t642) { break 13; }
$t643 = __ltu64($l12, $l17);
if ($t643) { continue 1; }
F274::run(($l2 + 1888) & 0xFFFFFFFF, $l3, $l4, $l14, $l12);
$t644 = __loadI64($l2 + 1896);
$l17 = $t644;
$l78 = (__ltu64($l17, $l8)) ? $l17 : $l8;
$l20 = 0;
$t645 = __loadI32($l2 + 1888);
$l30 = $t645;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t646 = ($l20 === $l78);
if ($t646) { break 1; }
$t647 = __loadI3216U((($l30 + (((($l20 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t647;
$t648 = F259::run($l3, $l4, __add64(($l20 << (1 & 63)), $l69));
$l14 = __add64($l70, ($t648 & 65535));
$t649 = !__ltu64($l14, $l70);
if ($t649) { break 2; }
F45::run(1063070921, 187);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t650 = __loadI64($l2 + 1904);
$t651 = ($t650 === 0);
if ($t651) { continue 3; }
F85::run($l30);
continue 3;
} while (false);
$l22 = __add64($l14, 2);
$t652 = __ltu64($l22, $l14);
if ($t652) { break 15; }
$l20 = __add64($l20, 1);
$l76 = $l16;
$t653 = __ltu64($l12, $l22);
if ($t653) { continue 1; }
$t654 = F259::run($l3, $l4, $l14);
$l19 = $t654 & 65535;
$l8 = __add64($l22, ($l19 << (1 & 63)));
$t655 = __ltu64($l8, $l22);
if ($t655) { break 16; }
$t656 = __ltu64($l12, $l8);
if ($t656) { continue 1; }
$l51 = ($l16 << (16 & 31)) & 0xFFFFFFFF;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t657 = ($l17 === $l19);
if ($t657) { continue 2; }
$t658 = F259::run($l3, $l4, __add64(($l17 << (1 & 63)), $l22));
$l8 = __add64($l14, ($t658 & 65535));
$t659 = __ltu64($l8, $l14);
if ($t659) { break 18; }
$l13 = __add64($l8, 4);
$t660 = __ltu64($l13, $l8);
if ($t660) { break 19; }
$l17 = __add64($l17, 1);
$t661 = __ltu64($l12, $l13);
if ($t661) { continue 1; }
$t662 = F259::run($l3, $l4, $l8);
$l10 = $t662;
$t663 = F259::run($l3, $l4, __add64($l8, 2));
$t664 = (($t663 & 65535) !== 2);
if ($t664) { continue 1; }
$l18 = __add64($l8, 6);
$t665 = __ltu64($l18, $l8);
if ($t665) { break 20; }
$t666 = __ltu64($l12, $l18);
if ($t666) { continue 1; }
$t667 = F259::run($l3, $l4, $l13);
$l11 = $t667;
$l7 = $l45 & 65535;
$t668 = ($l7 <= $l16);
if ($t668) { continue 1; }
$l6 = $l11 & 65535;
$t669 = ($l7 <= $l6);
if ($t669) { continue 1; }
$t670 = ($l7 <= ($l10 & 65535));
if ($t670) { continue 1; }
$t671 = F275::run($l3, $l4, $l67, $l66, $l65, $l76);
$l7 = $t671;
$t672 = F275::run($l3, $l4, $l67, $l66, $l65, $l11 & 65535);
$l11 = $t672;
$t673 = F275::run($l3, $l4, $l67, $l66, $l65, $l10 & 65535);
$l63 = (($t673 & 65535) - ((($l11 & 65535) + ($l7 & 65535)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t674 = ((($l63 + 32768) & 0xFFFFFFFF) > 65535);
if ($t674) { continue 1; }
$t675 = __loadI64($l2 + 1944);
$l8 = __add64($t675, 1);
$l6 = $l51 | $l6;
$t676 = __loadI32($l2 + 1936);
$l7 = $t676;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = __add64($l8, -1);
$t677 = ($l8 === 0);
if ($t677) { break 2; }
$t678 = __loadI32($l7);
$l11 = $t678;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$t679 = ($l11 === $l6);
if ($t679) { continue 3; }
continue 1;
}
} while (false);
$t680 = F74::run(($l2 + 1936) & 0xFFFFFFFF, 8, 2126141843);
$l7 = $t680;
__storeI3216($l7 + 6, $l63);
__storeI3216($l7 + 4, $l10);
__storeI32($l7, $l6);
continue 1;
}
break;
}
break;
}
break;
}
} while (false);
__storeI64($l2 + 1192, 0);
__storeI64($l2 + 1184, 0);
__storeI64($l2 + 1176, 0);
break 17;
} while (false);
$l60 = 0;
__fill($__bloodpdfEngineM, ($l2 + 1176) & 0xFFFFFFFF, 0, 48);
$l58 = 0;
break 17;
} while (false);
F45::run(1063070921, 52);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1063070921, 51);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1063070921, 46);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1063070921, 61);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1063070921, 81);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1063070921, 100);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1063070921, 119);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1063070921, 137);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1063070921, 155);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1063070921, 202);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1063070921, 216);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1063070921, 230);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1063070921, 245);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1063070921, 267);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t681 = __loadI64($l2 + 1704);
$t682 = ($t681 === 0);
if ($t682) { break 1; }
F85::run($l64);
} while (false);
do {
$t683 = __loadI64($l2 + 1944);
$l17 = $t683;
$t684 = __ltu64($l17, 2);
if ($t684) { break 1; }
F78::run(($l2 + 152) & 0xFFFFFFFF, 0, 0, 0, 8, $l17, 0, 2126141843);
__storeI64($l2 + 1840, 0);
__storeI32($l2 + 1836, 0);
$t685 = __loadI64($l2 + 168);
__storeI64($l2 + 1848, $t685);
$t686 = __loadI64($l2 + 152);
__storeI6432($l2 + 1832, $t686);
$l8 = $l17;
$t687 = __loadI32($l2 + 1936);
$l16 = $t687;
$l7 = $l16;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t688 = ($l8 === 0);
if ($t688) { break 2; }
$t689 = __loadI6432U($l7);
$l14 = $t689;
$t690 = __loadI6416U((($l7 + 4) & 0xFFFFFFFF));
$l13 = $t690;
$t691 = __loadI6416U((($l7 + 6) & 0xFFFFFFFF));
$l12 = $t691;
$t692 = F74::run(($l2 + 1832) & 0xFFFFFFFF, 8, 2126141843);
__storeI64($t692, $l12 | (($l13 << (16 & 63)) | ($l14 << (32 & 63))));
$l8 = __add64($l8, -1);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t693 = __loadI32($l2 + 1832);
$l11 = $t693;
$t694 = __loadI64($l2 + 1840);
$l8 = $t694;
F276::run($l11, $l8);
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t695 = ($l8 === 0);
if ($t695) { break 1; }
$t696 = (((int)(($l17 === 0))) === 0);
if ($t696) { break 2; }
F48::run(1063070921, 432);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t697 = __loadI64($l2 + 1848);
$t698 = ($t697 === 0);
if ($t698) { break 3; }
F85::run($l11);
break 3;
} while (false);
$l10 = ($l16 + $l7) & 0xFFFFFFFF;
$t699 = __loadI64((($l11 + $l7) & 0xFFFFFFFF));
$l14 = $t699;
__storeI6416((($l10 + 6) & 0xFFFFFFFF), $l14);
__storeI6416((($l10 + 4) & 0xFFFFFFFF), __shru64($l14, 16));
__storeI6432($l10, __shru64($l14, 32));
$l8 = __add64($l8, -1);
$l17 = __add64($l17, -1);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t700 = __loadI64($l2 + 1952);
__storeI64($l2 + 1192, $t700);
$t701 = __loadI64($l2 + 1944);
__storeI64($l2 + 1184, $t701);
$t702 = __loadI64($l2 + 1936);
__storeI64($l2 + 1176, $t702);
} while (false);
__storeI64($l2 + 1936, 0);
__storeI64($l2 + 1944, 0);
__storeI64($l2 + 1952, 0);
F268::run(($l2 + 1688) & 0xFFFFFFFF, $l3, $l4, $l60, $l58);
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
$t703 = __loadI328U($l2 + 1688);
$t704 = ($t703 !== 1);
if ($t704) { break 1; }
$t705 = __loadI64($l2 + 1720);
$l22 = $t705;
$t706 = __loadI64($l2 + 1712);
$l77 = $t706;
$t707 = __loadI64($l2 + 1704);
$l76 = $t707;
$t708 = __loadI64($l2 + 1696);
$l8 = $t708;
__storeI32($l2 + 1776, 1818847073);
F269::run(($l2 + 1888) & 0xFFFFFFFF, $l3, $l4, $l8, $l22, ($l2 + 1776) & 0xFFFFFFFF, 1);
do {
$t709 = __loadI64($l2 + 1896);
$l78 = $t709;
$t710 = (((int)(($l78 === 0))) === 0);
if ($t710) { break 1; }
do {
$t711 = __loadI64($l2 + 1904);
$t712 = ($t711 === 0);
if ($t712) { break 1; }
$t713 = __loadI6432U($l2 + 1888);
F85::run($t713);
} while (false);
__storeI64($l2 + 1216, 0);
__storeI64($l2 + 1208, 0);
__storeI64($l2 + 1200, 0);
break 17;
} while (false);
$l75 = __add64($l76, 2);
$l57 = (int)(__ltu64($l75, $l76));
$l8 = 0;
$t714 = __loadI32($l2 + 1888);
$l64 = $t714;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t715 = ($l8 === $l78);
if ($t715) { break 16; }
$l7 = ($l8 & 0xFFFFFFFF);
$l71 = __add64($l8, 1);
$l8 = $l71;
$t716 = __loadI6416U((($l64 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l17 = $t716;
$t717 = !__ltu64($l17, $l77);
if ($t717) { continue 1; }
$t718 = $l57;
if ($t718) { break 3; }
$l8 = __add64($l75, ($l17 << (1 & 63)));
$t719 = __ltu64($l8, $l75);
if ($t719) { break 4; }
$t720 = F259::run($l3, $l4, $l8);
$l68 = __add64($l76, ($t720 & 65535));
$t721 = __ltu64($l68, $l76);
if ($t721) { break 5; }
$l67 = __add64($l68, 6);
$t722 = __ltu64($l67, $l68);
if ($t722) { break 6; }
$l8 = $l71;
$t723 = __ltu64($l22, $l67);
if ($t723) { continue 1; }
$t724 = F259::run($l3, $l4, $l68);
$l63 = $t724;
$t725 = F259::run($l3, $l4, __add64($l68, 4));
$l69 = $t725 & 65535;
$l17 = __add64($l67, ($l69 << (1 & 63)));
$t726 = __ltu64($l17, $l67);
if ($t726) { break 7; }
$l8 = $l71;
$t727 = __ltu64($l22, $l17);
if ($t727) { continue 1; }
$l65 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t728 = ($l65 !== $l69);
if ($t728) { break 1; }
$l8 = $l71;
continue 3;
} while (false);
$t729 = F259::run($l3, $l4, __add64(($l65 << (1 & 63)), $l67));
$l8 = __add64($l68, ($t729 & 65535));
$t730 = __ltu64($l8, $l68);
if ($t730) { break 9; }
$l65 = __add64($l65, 1);
F271::run(($l2 + 1800) & 0xFFFFFFFF, $l3, $l4, $l22, 7, $l63, $l8);
$t731 = __loadI3216U($l2 + 1800);
$t732 = ($t731 !== 4);
if ($t732) { continue 1; }
$t733 = __loadI64($l2 + 1808);
$l18 = $t733;
$l70 = __add64($l18, 6);
$t734 = __ltu64($l70, $l18);
if ($t734) { break 10; }
$t735 = __ltu64($l22, $l70);
if ($t735) { continue 1; }
$t736 = F259::run($l3, $l4, $l18);
$t737 = (($t736 & 65535) !== 1);
if ($t737) { continue 1; }
$t738 = F259::run($l3, $l4, __add64($l18, 2));
$l14 = __add64($l18, ($t738 & 65535));
$t739 = __ltu64($l14, $l18);
if ($t739) { break 11; }
$t740 = F259::run($l3, $l4, __add64($l18, 4));
$l8 = $t740 & 65535;
$l17 = __add64($l70, ($l8 << (1 & 63)));
$t741 = __ltu64($l17, $l70);
if ($t741) { break 12; }
$t742 = __ltu64($l22, $l17);
if ($t742) { continue 1; }
F274::run(($l2 + 1832) & 0xFFFFFFFF, $l3, $l4, $l14, $l22);
$t743 = __loadI64($l2 + 1840);
$l17 = $t743;
$l66 = (__ltu64($l17, $l8)) ? $l17 : $l8;
$l20 = 0;
$t744 = __loadI32($l2 + 1832);
$l51 = $t744;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t745 = ($l20 === $l66);
if ($t745) { break 1; }
$t746 = __loadI3216U((($l51 + (((($l20 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l30 = $t746;
$t747 = F259::run($l3, $l4, __add64(($l20 << (1 & 63)), $l70));
$l14 = __add64($l18, ($t747 & 65535));
$t748 = !__ltu64($l14, $l18);
if ($t748) { break 2; }
F45::run(1181763650, 182);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t749 = __loadI64($l2 + 1848);
$t750 = ($t749 === 0);
if ($t750) { continue 3; }
F85::run($l51);
continue 3;
} while (false);
$l12 = __add64($l14, 2);
$t751 = __ltu64($l12, $l14);
if ($t751) { break 14; }
$l20 = __add64($l20, 1);
$t752 = __ltu64($l22, $l12);
if ($t752) { continue 1; }
$t753 = F259::run($l3, $l4, $l14);
$l19 = $t753 & 65535;
$l8 = __add64($l12, ($l19 << (1 & 63)));
$t754 = __ltu64($l8, $l12);
if ($t754) { break 15; }
$t755 = __ltu64($l22, $l8);
if ($t755) { continue 1; }
$l52 = ($l30 << (16 & 31)) & 0xFFFFFFFF;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t756 = ($l17 === $l19);
if ($t756) { continue 2; }
$t757 = F259::run($l3, $l4, __add64(($l17 << (1 & 63)), $l12));
$l8 = __add64($l14, ($t757 & 65535));
$t758 = __ltu64($l8, $l14);
if ($t758) { break 17; }
$l13 = __add64($l8, 8);
$t759 = __ltu64($l13, $l8);
if ($t759) { break 18; }
$l17 = __add64($l17, 1);
$t760 = __ltu64($l22, $l13);
if ($t760) { continue 1; }
$t761 = F259::run($l3, $l4, $l8);
$l16 = $t761;
$t762 = F259::run($l3, $l4, __add64($l8, 2));
$t763 = (($t762 & 65535) !== 3);
if ($t763) { continue 1; }
$t764 = F259::run($l3, $l4, __add64($l8, 4));
$l10 = $t764;
$t765 = F259::run($l3, $l4, __add64($l8, 6));
$l6 = $t765;
$l7 = $l45 & 65535;
$t766 = ($l7 <= ($l16 & 65535));
if ($t766) { continue 1; }
$t767 = ($l7 <= $l30);
if ($t767) { continue 1; }
$l10 = $l10 & 65535;
$t768 = ($l7 <= $l10);
if ($t768) { continue 1; }
$l11 = $l6 & 65535;
$t769 = ($l7 <= $l11);
if ($t769) { continue 1; }
$l10 = $l52 | $l10;
$t770 = __loadI32($l2 + 1936);
$l7 = $t770;
$t771 = __loadI64($l2 + 1944);
$l8 = $t771;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t772 = ($l8 === 0);
if ($t772) { break 2; }
do {
$t773 = __loadI32($l7);
$t774 = ($t773 !== $l10);
if ($t774) { break 1; }
$t775 = __loadI3216U((($l7 + 4) & 0xFFFFFFFF));
$t776 = ($t775 === $l11);
if ($t776) { continue 4; }
} while (false);
$l8 = __add64($l8, -1);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t777 = F74::run(($l2 + 1936) & 0xFFFFFFFF, 8, 2363527301);
$l7 = $t777;
__storeI3216($l7 + 6, $l16);
__storeI3216($l7 + 4, $l6);
__storeI32($l7, $l10);
continue 1;
}
break;
}
break;
}
break;
}
} while (false);
__storeI64($l2 + 1216, 0);
__storeI64($l2 + 1208, 0);
__storeI64($l2 + 1200, 0);
break 15;
} while (false);
F45::run(1181763650, 52);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1181763650, 51);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1181763650, 46);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1181763650, 61);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1181763650, 81);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1181763650, 100);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1181763650, 120);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1181763650, 132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1181763650, 150);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1181763650, 197);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1181763650, 211);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1181763650, 225);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1181763650, 240);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t778 = __loadI64($l2 + 1904);
$t779 = ($t778 === 0);
if ($t779) { break 1; }
F85::run($l64);
} while (false);
$t780 = __loadI64($l2 + 1952);
__storeI64($l2 + 1216, $t780);
$t781 = __loadI64($l2 + 1944);
__storeI64($l2 + 1208, $t781);
$t782 = __loadI64($l2 + 1936);
__storeI64($l2 + 1200, $t782);
} while (false);
$t783 = __loadI64($l2 + 1192);
__storeI64($l2 + 1168, $t783);
$t784 = __loadI64($l2 + 1184);
__storeI64($l2 + 1160, $t784);
$t785 = __loadI64($l2 + 1176);
__storeI64($l2 + 1152, $t785);
__storeI64($l2 + 1176, 0);
__storeI64($l2 + 1184, 0);
__storeI64($l2 + 1192, 0);
$t786 = __loadI64($l2 + 1200);
$l4 = $t786;
__storeI64($l2 + 1200, 0);
__storeI64($l2 + 1128, $l4);
$t787 = __loadI64($l2 + 1208);
$l4 = $t787;
__storeI64($l2 + 1208, 0);
__storeI64($l2 + 1136, $l4);
$t788 = __loadI64($l2 + 1216);
$l4 = $t788;
__storeI64($l2 + 1216, 0);
__storeI64($l2 + 1144, $l4);
F265::run(($l2 + 1108) & 0xFFFFFFFF, $l5, $l9, 1195656518);
$t789 = __loadI32($l2 + 1120);
$l7 = $t789;
$t790 = __loadI32($l2 + 1124);
$l10 = $t790;
$t791 = __loadI328U($l2 + 1108);
$l11 = $t791;
F265::run(($l2 + 292) & 0xFFFFFFFF, $l5, $l9, 1719034226);
$t792 = __loadI328U($l2 + 292);
$l16 = $t792;
$t793 = F277::run($l54, $l35);
$l3 = $t793;
$t794 = F277::run($l53, $l35);
$l5 = $t794;
$t795 = F277::run($l41, $l35);
$l6 = $t795;
$t796 = F277::run($l42, $l35);
$l30 = $t796;
$t797 = F277::run($l43, $l35);
$l52 = $t797;
$t798 = F277::run($l50, $l35);
$l41 = $t798;
$t799 = F277::run($l49, $l35);
$l51 = $t799;
$t800 = F277::run($l36, $l35);
$l36 = $t800;
$t801 = F277::run($l37, $l35);
$l37 = $t801;
$t802 = F277::run($l38, $l35);
$l38 = $t802;
$t803 = F277::run($l39, $l35);
$l39 = $t803;
__fill($__bloodpdfEngineM, $l26, 0, 48);
__fill($__bloodpdfEngineM, $l21, 0, 264);
__storeI64($l27 + 8, 0);
__storeI64($l27, 0);
$t804 = __loadI64($l2 + 1464);
__storeI64($l25, $t804);
$t805 = __loadI64($l2 + 1472);
__storeI64($l25 + 8, $t805);
$t806 = __loadI64($l2 + 1480);
__storeI64($l25 + 16, $t806);
$t807 = __loadI64($l2 + 1440);
__storeI64($l24, $t807);
$t808 = __loadI64($l2 + 1448);
__storeI64($l24 + 8, $t808);
$t809 = __loadI64($l2 + 1456);
__storeI64($l24 + 16, $t809);
$t810 = __loadI64($l2 + 1416);
__storeI64($l23, $t810);
$t811 = __loadI64($l2 + 1424);
__storeI64($l23 + 8, $t811);
$t812 = __loadI64($l2 + 1432);
__storeI64($l23 + 16, $t812);
$t813 = __loadI64($l1 + 16);
__storeI64($l2 + 368, $t813);
$t814 = __loadI64($l1 + 8);
__storeI64($l2 + 360, $t814);
$t815 = __loadI64($l1);
__storeI64($l2 + 352, $t815);
$t816 = __loadI64($l2 + 1640);
__storeI64($l2 + 376, $t816);
$t817 = __loadI64($l2 + 1648);
__storeI64($l2 + 384, $t817);
$t818 = __loadI64($l2 + 1656);
__storeI64($l2 + 392, $t818);
$t819 = __loadI64($l2 + 1576);
__storeI64($l2 + 400, $t819);
$t820 = __loadI64($l2 + 1584);
__storeI64($l2 + 408, $t820);
$t821 = __loadI64($l2 + 1592);
__storeI64($l2 + 416, $t821);
__storeI3216($l2 + 1080, $l35);
__storeI3216($l2 + 1082, $l40);
__storeI3216($l2 + 1084, $l45);
__storeI3216($l2 + 1086, $l44);
__storeI3216($l2 + 1088, $l47);
__storeI3216($l2 + 324, 1000);
__storeI3216($l2 + 346, $l3);
__storeI3216($l2 + 348, $l5);
__storeI3216($l2 + 1090, $l3);
__storeI3216($l2 + 1092, $l5);
__storeI3216($l2 + 344, $l46);
__storeI3216($l2 + 342, $l39);
__storeI3216($l2 + 340, $l38);
__storeI3216($l2 + 338, $l37);
__storeI3216($l2 + 336, $l36);
__storeI3216($l2 + 334, $l51);
__storeI3216($l2 + 332, $l41);
__storeI3216($l2 + 330, $l52);
__storeI3216($l2 + 328, $l30);
__storeI3216($l2 + 326, $l6);
$t822 = __loadI64($l2 + 1568);
__storeI64($l2 + 440, $t822);
$t823 = __loadI64($l2 + 1560);
__storeI64($l2 + 432, $t823);
$t824 = __loadI64($l2 + 1552);
__storeI64($l2 + 424, $t824);
__storeF64($l2 + 312, $l55);
$l1 = ((int)(($l48 !== 0))) | ((int)(($l55 != (0.0))));
__storeI328($l2 + 1094, $l1);
__storeI32($l2 + 320, (($l1) ? 64 : 0) | $l56);
__storeI32($l2 + 1056, $l59);
$l1 = (int)(($l11 === 1));
__storeI32($l2 + 1052, ($l1) ? $l10 : 0);
__storeI32($l2 + 1048, ($l1) ? $l7 : 0);
__storeI32($l2 + 1044, $l58);
__storeI32($l2 + 1040, $l60);
__storeI32($l2 + 1036, $l33);
__storeI32($l2 + 1032, $l34);
__storeI32($l2 + 1028, $l31);
__storeI32($l2 + 1024, $l32);
__storeI32($l2 + 1020, $l28);
__storeI32($l2 + 1016, $l29);
$t825 = __loadI64($l2 + 1368);
__storeI64($l2 + 520, $t825);
$t826 = __loadI64($l2 + 1376);
__storeI64($l2 + 528, $t826);
$t827 = __loadI64($l2 + 1384);
__storeI64($l2 + 536, $t827);
$t828 = __loadI64($l2 + 1296);
__storeI64($l2 + 544, $t828);
$t829 = __loadI64($l2 + 1304);
__storeI64($l2 + 552, $t829);
$t830 = __loadI64($l2 + 1312);
__storeI64($l2 + 560, $t830);
$t831 = __loadI64($l2 + 1168);
__storeI64($l2 + 584, $t831);
$t832 = __loadI64($l2 + 1160);
__storeI64($l2 + 576, $t832);
$t833 = __loadI64($l2 + 1152);
__storeI64($l2 + 568, $t833);
$t834 = __loadI64($l2 + 1144);
__storeI64($l2 + 608, $t834);
$t835 = __loadI64($l2 + 1136);
__storeI64($l2 + 600, $t835);
$t836 = __loadI64($l2 + 1128);
__storeI64($l2 + 592, $t836);
$t837 = __loadI64($l2 + 1264);
__storeI64($l2 + 680, $t837);
$t838 = __loadI64($l2 + 1256);
__storeI64($l2 + 672, $t838);
$t839 = __loadI64($l2 + 1248);
__storeI64($l2 + 664, $t839);
__storeI32($l2 + 1060, 0);
__storeI328($l2 + 1097, 0);
__storeI3216($l2 + 1095, 0);
__storeI64($l2 + 992, $l80);
__storeI64($l2 + 984, $l80);
__storeI32($l2 + 980, 0);
__storeI32($l2 + 976, $l61);
__storeI64($l2 + 968, $l74);
__storeI64($l2 + 960, $l74);
__storeI32($l2 + 956, 0);
__storeI32($l2 + 952, $l62);
__storeI64($l2 + 1008, 0);
__storeI64($l2 + 1000, 0);
__storeI328($l2 + 1098, $l16);
do {
$t840 = __loadI3216U($l2 + 1084);
$l1 = $t840;
$t841 = ($l1 > 8192);
if ($t841) { break 1; }
$l9 = $l1;
$l3 = 0;
$l8 = 0;
do {
$t842 = ($l1 === 0);
if ($t842) { break 1; }
F78::run(($l2 + 128) & 0xFFFFFFFF, 0, 0, 0, 2, $l9, 0, 3665366707);
$t843 = __loadI32($l2 + 128);
$l3 = $t843;
$t844 = __loadI64($l2 + 144);
$l8 = $t844;
} while (false);
$l4 = 0;
$l1 = $l3;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t845 = ($l9 === $l4);
if ($t845) { break 2; }
$t846 = F278::run(($l2 + 312) & 0xFFFFFFFF, ($l4 & 0xFFFFFFFF));
__storeI3216($l1, $t846);
$l1 = ($l1 + 2) & 0xFFFFFFFF;
$l4 = __add64($l4, 1);
continue 1;
}
} while (false);
do {
$t847 = __loadI64($l2 + 800);
$t848 = ($t847 === 0);
if ($t848) { break 1; }
$t849 = __loadI6432U($l2 + 784);
F85::run($t849);
} while (false);
__storeI64($l2 + 800, $l8);
__storeI64($l2 + 792, $l9);
__storeI32($l2 + 788, 0);
__storeI32($l2 + 784, $l3);
} while (false);
F78::run(($l2 + 104) & 0xFFFFFFFF, 0, 0, 0, 2, 128, 0, 3665366707);
__storeI64($l2 + 1808, 0);
__storeI32($l2 + 1804, 0);
$t850 = __loadI64($l2 + 120);
__storeI64($l2 + 1816, $t850);
$t851 = __loadI64($l2 + 104);
__storeI6432($l2 + 1800, $t851);
F78::run(($l2 + 80) & 0xFFFFFFFF, 0, 0, 0, 2, 128, 0, 3665366707);
__storeI64($l2 + 1784, 0);
__storeI32($l2 + 1780, 0);
$t852 = __loadI64($l2 + 96);
__storeI64($l2 + 1792, $t852);
$t853 = __loadI64($l2 + 80);
__storeI6432($l2 + 1776, $t853);
$l1 = 0;
$l5 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t854 = ($l1 === 128);
if ($t854) { break 2; }
$t855 = F79::run(($l2 + 312) & 0xFFFFFFFF, $l1);
$l3 = $t855;
$t856 = F74::run(($l2 + 1800) & 0xFFFFFFFF, 2, 3665366707);
__storeI3216($t856, $l3);
$t857 = F279::run(($l2 + 312) & 0xFFFFFFFF, $l3);
$l7 = $t857;
$t858 = F74::run(($l2 + 1776) & 0xFFFFFFFF, 2, 3665366707);
__storeI3216($t858, $l7);
$l5 = ((((int)(($l1 < 32))) | ((int)(($l1 === 127)))) | ((int)((($l3 & 65535) !== 0)))) & $l5;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F78::run(($l2 + 56) & 0xFFFFFFFF, 0, 0, 0, 2, 256, 0, 3665366707);
__storeI64($l2 + 1760, 0);
__storeI32($l2 + 1756, 0);
$t859 = __loadI64($l2 + 72);
__storeI64($l2 + 1768, $t859);
$t860 = __loadI64($l2 + 56);
__storeI6432($l2 + 1752, $t860);
$l1 = 1536;
$l7 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t861 = ($l1 === 1792);
if ($t861) { break 2; }
$t862 = F79::run(($l2 + 312) & 0xFFFFFFFF, $l1);
$l3 = $t862;
$t863 = F74::run(($l2 + 1752) & 0xFFFFFFFF, 2, 3665366707);
__storeI3216($t863, $l3);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l7 = ((int)((($l3 & 65535) !== 0))) | $l7;
continue 1;
}
} while (false);
do {
do {
$t864 = (($l7 & 1) === 0);
if ($t864) { break 1; }
$l1 = ($l2 + 736) & 0xFFFFFFFF;
do {
$t865 = __loadI64($l2 + 752);
$t866 = ($t865 === 0);
if ($t866) { break 1; }
$t867 = __loadI6432U($l2 + 736);
F85::run($t867);
} while (false);
$t868 = __loadI64($l2 + 1768);
__storeI64($l1 + 16, $t868);
$t869 = __loadI64($l2 + 1760);
__storeI64($l1 + 8, $t869);
$t870 = __loadI64($l2 + 1752);
__storeI64($l1, $t870);
break 2;
} while (false);
$t871 = __loadI64($l2 + 1768);
$t872 = ($t871 === 0);
if ($t872) { break 1; }
$t873 = __loadI6432U($l2 + 1752);
F85::run($t873);
} while (false);
$t874 = __loadI64($l2 + 1808);
$l4 = $t874;
$l14 = (__ltu64(32, $l4)) ? $l4 : 32;
$l12 = 0;
$t875 = __loadI32($l2 + 1800);
$l10 = $t875;
$t876 = __loadI32($l2 + 568);
$l11 = $t876;
$t877 = __loadI64($l2 + 576);
$l17 = $t877;
$l13 = 0;
$l4 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l11 + (((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t878 = ($l17 === $l4);
if ($t878) { break 2; }
$l4 = __add64($l4, 1);
$t879 = __loadI32($l1);
$l3 = $t879;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$t880 = ($l3 < 65536);
if ($t880) { continue 1; }
break;
}
$l7 = $l3 >> (16 & 31);
$l8 = 32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l10 + (((($l8 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l8;
$t881 = ($l9 === 127);
if ($t881) { continue 4; }
$t882 = ($l14 === $l9);
if ($t882) { break 5; }
$l8 = __add64($l9, 1);
$t883 = __loadI3216U($l1);
$l3 = $t883;
$l1 = ($l1 + 2) & 0xFFFFFFFF;
$t884 = ($l3 !== $l7);
if ($t884) { continue 1; }
break;
}
do {
$t885 = __ltu64(63, $l9);
if ($t885) { break 1; }
$l12 = (1 << ($l9 & 63)) | $l12;
continue 2;
} while (false);
$l13 = (1 << ((__add64($l9, -64)) & 63)) | $l13;
continue 1;
}
} while (false);
break;
}
F78::run(($l2 + 32) & 0xFFFFFFFF, 0, 0, 0, 2, 128, 0, 3665366707);
__storeI64($l2 + 1736, 0);
__storeI32($l2 + 1732, 0);
$t886 = __loadI64($l2 + 48);
__storeI64($l2 + 1744, $t886);
$t887 = __loadI64($l2 + 32);
__storeI6432($l2 + 1728, $t887);
$l1 = 128;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t888 = ($l1 === 256);
if ($t888) { break 2; }
$t889 = F79::run(($l2 + 312) & 0xFFFFFFFF, $l1);
$l3 = $t889;
$t890 = F74::run(($l2 + 1728) & 0xFFFFFFFF, 2, 3665366707);
__storeI3216($t890, $l3);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l1 = ($l2 + 760) & 0xFFFFFFFF;
do {
$t891 = __loadI64($l2 + 776);
$t892 = ($t891 === 0);
if ($t892) { break 1; }
$t893 = __loadI6432U($l2 + 760);
F85::run($t893);
} while (false);
$t894 = __loadI64($l2 + 1744);
__storeI64($l1 + 16, $t894);
$t895 = __loadI64($l2 + 1736);
__storeI64($l1 + 8, $t895);
$t896 = __loadI64($l2 + 1728);
__storeI64($l1, $t896);
do {
$t897 = __loadI64($l2 + 704);
$t898 = ($t897 === 0);
if ($t898) { break 1; }
$t899 = __loadI6432U($l2 + 688);
F85::run($t899);
} while (false);
$t900 = __loadI64($l2 + 1816);
__storeI64($l21 + 16, $t900);
$t901 = __loadI64($l2 + 1808);
__storeI64($l21 + 8, $t901);
$t902 = __loadI64($l2 + 1800);
__storeI64($l21, $t902);
$l1 = ($l2 + 712) & 0xFFFFFFFF;
do {
$t903 = __loadI64($l2 + 728);
$t904 = ($t903 === 0);
if ($t904) { break 1; }
$t905 = __loadI6432U($l2 + 712);
F85::run($t905);
} while (false);
$t906 = __loadI64($l2 + 1792);
__storeI64($l1 + 16, $t906);
$t907 = __loadI64($l2 + 1784);
__storeI64($l1 + 8, $t907);
$t908 = __loadI64($l2 + 1776);
__storeI64($l1, $t908);
__storeI64($l2 + 1008, $l13);
__storeI64($l2 + 1000, $l12);
__storeI328($l2 + 1095, $l5 & 1);
$t909 = __loadI64($l2 + 552);
$t910 = __loadI64($l2 + 528);
__storeI328($l2 + 1096, (int)((($t909 | $t910) !== 0)));
$t911 = __loadI32($l2 + 352);
$t912 = __loadI64($l2 + 360);
$l9 = $t912;
$l5 = (($l9 === 0)) ? 1298624 : $t911;
$t913 = __loadI3216U($l2 + 1084);
$l10 = $t913;
$l17 = $l10 & 65535;
$t914 = __loadI6432U($l2 + 1048);
$l14 = $t914;
$t915 = ($l14 === 0);
if ($t915) { break 4; }
$t916 = __loadI32($l2 + 1052);
$l7 = $t916;
$t917 = ($l7 < 6);
if ($t917) { break 4; }
$l12 = __add64($l7, $l14);
$t918 = __ltu64($l9, $l12);
if ($t918) { break 4; }
$t919 = F259::run($l5, $l9, __add64($l14, 4));
$l1 = $t919;
$t920 = (($l1 & 65535) === 0);
if ($t920) { break 3; }
$t921 = (($l10 & 65535) > 8192);
if ($t921) { break 3; }
$l4 = __add64(($l1 & 65535), $l14);
$l19 = __add64($l4, 4);
$t922 = __ltu64($l12, $l19);
if ($t922) { break 3; }
do {
do {
$t923 = $l10 & 65535;
if ($t923) { break 1; }
$l11 = 0;
break 2;
} while (false);
$t924 = F270::run($l17, 1, 3952531833);
$l11 = ($t924 & 0xFFFFFFFF);
} while (false);
do {
do {
$t925 = F259::run($l5, $l9, $l4);
$t926 = (($t925 & 65535) + 4294967295) & 0xFFFFFFFF;
if ($t926 === 0) { break 1; } elseif ($t926 === 1) { break 2; } else { break 4; }
} while (false);
$l13 = __add64($l4, 6);
$t927 = __ltu64($l12, $l13);
if ($t927) { break 3; }
$t928 = F259::run($l5, $l9, __add64($l4, 2));
$l1 = $t928;
$t929 = F259::run($l5, $l9, $l19);
$l4 = $t929 & 65535;
$t930 = __ltu64($l12, (__add64(($l4 << (1 & 63)), $l13)));
if ($t930) { break 3; }
$l8 = $l1 & 65535;
$l1 = ($l11 + ($l1 & 65535)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t931 = ($l4 === 0);
if ($t931) { break 4; }
do {
$t932 = !__ltu64($l8, $l17);
if ($t932) { break 1; }
$t933 = F259::run($l5, $l9, $l13);
__storeI328($l1, $t933);
} while (false);
$l4 = __add64($l4, -1);
$l8 = __add64($l8, 1);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l13 = __add64($l13, 2);
continue 1;
}
} while (false);
$t934 = F259::run($l5, $l9, __add64($l4, 2));
$l20 = $t934 & 65535;
$t935 = __ltu64($l12, (__add64((__mul64($l20, 6)), $l19)));
if ($t935) { break 2; }
$l16 = $l10 & 65535;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t936 = ($l8 === $l20);
if ($t936) { break 3; }
$l13 = __add64((__mul64($l8, 6)), $l19);
$t937 = F259::run($l5, $l9, $l13);
$l1 = $t937;
$t938 = F259::run($l5, $l9, __add64($l13, 2));
$l3 = $t938;
$l4 = ((($l3 & 65535) < $l16)) ? (__add64(($l3 & 65535), 1)) : $l17;
$l22 = __sub64($l4, ($l1 & 65535));
$l4 = (__ltu64($l4, $l22)) ? 0 : $l22;
$l1 = ($l11 + ($l1 & 65535)) & 0xFFFFFFFF;
$t939 = F259::run($l5, $l9, __add64($l13, 4));
$l3 = $t939;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t940 = ($l4 === 0);
if ($t940) { break 2; }
__storeI328($l1, $l3);
$l4 = __add64($l4, -1);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
F48::run(1832683353, 130);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t941 = __loadI64($l2 + 824);
$t942 = ($t941 === 0);
if ($t942) { break 1; }
$t943 = __loadI6432U($l2 + 808);
F85::run($t943);
} while (false);
__storeI64($l2 + 824, $l17);
__storeI64($l2 + 816, $l17);
__storeI32($l2 + 812, 0);
__storeI32($l2 + 808, $l11);
} while (false);
$t944 = ($l7 < 14);
if ($t944) { break 1; }
$t945 = F259::run($l5, $l9, __add64($l14, 12));
$l1 = $t945;
$t946 = (($l1 & 65535) === 0);
if ($t946) { break 1; }
$l14 = __add64(($l1 & 65535), $l14);
$l8 = __add64($l14, 4);
$t947 = __ltu64($l12, $l8);
if ($t947) { break 1; }
__storeI6432($l2 + 1060, $l14);
$t948 = F259::run($l5, $l9, __add64($l14, 2));
$l3 = $t948;
$t949 = (($l3 & 65535) === 0);
if ($t949) { break 1; }
$t950 = (($l10 & 65535) > 4096);
if ($t950) { break 1; }
$t951 = __ltu64($l12, (__add64((($l3 & 65535) << (2 & 63)), $l8)));
if ($t951) { break 1; }
do {
do {
$t952 = $l10 & 65535;
if ($t952) { break 1; }
$l1 = 0;
break 2;
} while (false);
$t953 = F270::run($l17, 8, 3952531833);
$l1 = ($t953 & 0xFFFFFFFF);
} while (false);
$l3 = $l3 & 65535;
$l13 = ((($l3 < 64)) ? $l3 : 64);
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t954 = ($l13 === $l4);
if ($t954) { break 2; }
$t955 = F258::run($l5, $l9, $l8);
F273::run(($l2 + 1964) & 0xFFFFFFFF, $l5, $l9, __add64($l14, $t955), $l12, 1 << ($l4 & 63), $l1, $l17);
$l8 = __add64($l8, 4);
$l4 = __add64($l4, 1);
continue 1;
}
} while (false);
do {
$t956 = __loadI64($l2 + 848);
$t957 = ($t956 === 0);
if ($t957) { break 1; }
$t958 = __loadI6432U($l2 + 832);
F85::run($t958);
} while (false);
__storeI64($l2 + 848, $l17);
__storeI64($l2 + 840, $l17);
__storeI32($l2 + 836, 0);
__storeI32($l2 + 832, $l1);
} while (false);
do {
do {
$t959 = __loadI6432U($l2 + 1040);
$l8 = $t959;
$t960 = ($l8 === 0);
if ($t960) { break 1; }
$t961 = __loadI32($l2 + 1044);
$l1 = $t961;
$t962 = ($l1 < 10);
if ($t962) { break 1; }
$l14 = __add64($l1, $l8);
$t963 = __ltu64($l9, $l14);
if ($t963) { break 1; }
$t964 = F259::run($l5, $l9, __add64($l8, 8));
$l4 = __add64(($t964 & 65535), $l8);
$l13 = __add64($l4, 2);
$t965 = __ltu64($l14, $l13);
if ($t965) { break 1; }
$t966 = F259::run($l5, $l9, $l4);
$l11 = $t966;
$t967 = (($l11 & 65535) === 0);
if ($t967) { break 1; }
$l20 = $l11 & 65535;
$t968 = __ltu64($l14, (__add64(($l20 << (1 & 63)), $l13)));
if ($t968) { break 1; }
F78::run(($l2 + 8) & 0xFFFFFFFF, 0, 0, 0, 4, __mul64($l20, 5), 0, 3952531833);
__storeI64($l2 + 1944, 0);
__storeI32($l2 + 1940, 0);
$t969 = __loadI64($l2 + 24);
__storeI64($l2 + 1952, $t969);
$t970 = __loadI64($l2 + 8);
__storeI6432($l2 + 1936, $t970);
$t971 = F270::run($l20, 4, 3952531833);
$l13 = $t971;
$l24 = 0;
do {
$t972 = __loadI64($l2 + 696);
$t973 = __ltu64($t972, 33);
if ($t973) { break 1; }
$t974 = __loadI32($l2 + 688);
$t975 = __loadI3216U((($t974 + 64) & 0xFFFFFFFF));
$l24 = $t975;
} while (false);
$l16 = ($l13 & 0xFFFFFFFF);
$l69 = __add64($l4, 6);
$l67 = __add64($l4, 2);
$l12 = 0;
$l13 = 0;
$l23 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l22 = __add64($l67, ($l13 << (1 & 63)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t976 = ($l20 === $l13);
if ($t976) { break 3; }
do {
do {
$t977 = F259::run($l5, $l9, $l22);
$l65 = $t977 & 65535;
$l19 = __add64($l4, $l65);
$l18 = __add64($l19, 6);
$t978 = __ltu64($l14, $l18);
if ($t978) { break 1; }
$t979 = F259::run($l5, $l9, $l19);
$l3 = $t979;
$t980 = F259::run($l5, $l9, __add64($l19, 2));
$l1 = $t980;
$t981 = F259::run($l5, $l9, __add64($l19, 4));
$l68 = $t981 & 65535;
$l18 = __add64(($l68 << (1 & 63)), $l18);
$t982 = !__ltu64($l14, $l18);
if ($t982) { break 2; }
} while (false);
$l13 = __add64($l13, 1);
$l22 = __add64($l22, 2);
continue 2;
} while (false);
break;
}
$l25 = 0;
do {
$t983 = (($l1 & 16) === 0);
if ($t983) { break 1; }
$t984 = __ltu64($l14, (__add64($l18, 2)));
if ($t984) { break 1; }
$t985 = F259::run($l5, $l9, $l18);
$l25 = $t985 & 65535;
} while (false);
$l76 = __add64($l13, 1);
$l31 = $l1 & 65535;
$l78 = __divu64($l12, 5);
$l71 = __add64($l69, $l65);
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l18 = __add64($l71, ($l22 << (1 & 63)));
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t986 = ($l68 === $l22);
if ($t986) { break 2; }
$t987 = F259::run($l5, $l9, $l18);
F271::run(($l2 + 1920) & 0xFFFFFFFF, $l5, $l9, $l14, 7, $l3, __add64($l19, ($t987 & 65535)));
do {
do {
$t988 = __loadI3216U($l2 + 1920);
$l1 = $t988;
$t989 = ($l1 > 6);
if ($t989) { break 1; }
$t990 = ((((1 << ($l1 & 31)) & 0xFFFFFFFF) & 118) === 0);
if ($t990) { break 1; }
$t991 = __loadI64($l2 + 1928);
$l65 = $t991;
$l70 = __add64($l65, 6);
$t992 = __ltu64($l70, $l65);
if ($t992) { break 5; }
$t993 = __ltu64($l14, $l70);
if ($t993) { break 1; }
$t994 = F259::run($l5, $l9, $l65);
$l7 = $t994;
do {
do {
do {
do {
do {
$t995 = ($l1 !== 5);
if ($t995) { break 1; }
$t996 = (($l7 & 65535) !== 3);
if ($t996) { break 2; }
$l66 = 0;
$t997 = F259::run($l5, $l9, __add64($l65, 2));
$t998 = (($t997 & 65535) === 0);
if ($t998) { break 5; }
$t999 = !__ltu64($l14, (__add64($l65, 8)));
if ($t999) { break 4; }
break 5;
} while (false);
$t1000 = ($l1 !== 6);
if ($t1000) { break 1; }
$t1001 = (($l7 & 65535) === 3);
if ($t1001) { break 2; }
} while (false);
$l70 = __add64($l65, 2);
break 2;
} while (false);
$l66 = 0;
$t1002 = F259::run($l5, $l9, __add64($l65, 2));
$l70 = __add64($l65, (($t1002 & 65535) << (1 & 63)));
$t1003 = __ltu64($l14, (__add64($l70, 8)));
if ($t1003) { break 2; }
$l70 = __add64($l70, 4);
$t1004 = F259::run($l5, $l9, $l70);
$t1005 = (($t1004 & 65535) === 0);
if ($t1005) { break 2; }
$l70 = __add64($l70, 2);
} while (false);
$t1006 = F259::run($l5, $l9, $l70);
$l66 = __add64($l65, ($t1006 & 65535));
} while (false);
$t1007 = ($l66 === 0);
if ($t1007) { break 1; }
$t1008 = __ltu64($l14, (__add64($l66, 4)));
if ($t1008) { break 1; }
F273::run(($l2 + 1916) & 0xFFFFFFFF, $l5, $l9, $l66, $l14, 0, 0, 0);
$t1009 = __loadI3216U($l2 + 1916);
$l6 = $t1009;
$t1010 = __loadI3216U($l2 + 1918);
$l21 = $t1010;
$t1011 = ($l6 > $l21);
if ($t1011) { break 1; }
$t1012 = __ltu64($l12, 327675);
if ($t1012) { break 2; }
} while (false);
$l22 = __add64($l22, 1);
$l18 = __add64($l18, 2);
continue 2;
} while (false);
break;
}
$l30 = $l24 & 65535;
$t1013 = ($l23 | ((int)(($l30 === 0)))) & 1;
if ($t1013) { break 6; }
$t1014 = ($l30 < $l6);
if ($t1014) { break 4; }
$t1015 = ($l30 <= $l21);
if ($t1015) { break 3; }
break 4;
} while (false);
__storeI32((($l16 + (((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), ((((__divu64($l12, 5)) & 0xFFFFFFFF)) & 65535) | (((($l78 & 0xFFFFFFFF)) << (16 & 31)) & 0xFFFFFFFF));
$l13 = $l76;
continue 8;
} while (false);
F45::run(1976265916, 558);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1016 = F280::run($l5, $l9, $l66, $l14, $l24);
$t1017 = (((int)((($t1016 & 255) === 0))) === 0);
if ($t1017) { break 2; }
} while (false);
$l23 = 0;
$t1018 = ($l1 !== 6);
if ($t1018) { break 2; }
$t1019 = (($l7 & 65535) !== 3);
if ($t1019) { break 2; }
$l77 = __add64($l65, 2);
$l18 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1020 = ($l18 === 3);
if ($t1020) { break 3; }
$l12 = __add64($l77, 2);
$t1021 = __ltu64($l12, $l77);
if ($t1021) { break 4; }
$t1022 = __ltu64($l14, $l12);
if ($t1022) { break 3; }
$t1023 = F259::run($l5, $l9, $l77);
$l70 = $t1023 & 65535;
$l77 = __add64(($l70 << (1 & 63)), $l12);
$t1024 = __ltu64($l14, $l77);
if ($t1024) { break 3; }
$l30 = (int)(($l18 === 1));
$l75 = __add64($l18, 1);
$l18 = $l75;
$t1025 = $l30;
if ($t1025) { continue 1; }
$l18 = __add64($l70, 1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l70 = __add64($l12, 2);
do {
$l18 = __add64($l18, -1);
$t1026 = (((int)(($l18 === 0))) === 0);
if ($t1026) { break 1; }
$l18 = $l75;
continue 3;
} while (false);
$t1027 = F259::run($l5, $l9, $l12);
$l30 = $t1027;
$l12 = $l70;
$t1028 = F280::run($l5, $l9, __add64($l65, ($l30 & 65535)), $l14, $l24);
$t1029 = (($t1028 & 255) === 0);
if ($t1029) { continue 1; }
break;
}
break;
}
} while (false);
$l23 = 1;
} while (false);
$l22 = __add64($l22, 1);
$t1030 = F74::run(($l2 + 1936) & 0xFFFFFFFF, 4, 3952531833);
__storeI32($t1030, (($l7 << (16 & 31)) & 0xFFFFFFFF) | ((($l1 << (24 & 31)) & 0xFFFFFFFF) | $l31));
$t1031 = F74::run(($l2 + 1936) & 0xFFFFFFFF, 4, 3952531833);
__storeI32($t1031, (($l6 << (16 & 31)) & 0xFFFFFFFF) | $l21);
$t1032 = F74::run(($l2 + 1936) & 0xFFFFFFFF, 4, 3952531833);
__storeI6432($t1032, $l65);
$t1033 = F74::run(($l2 + 1936) & 0xFFFFFFFF, 4, 3952531833);
__storeI6432($t1033, $l66);
$t1034 = F74::run(($l2 + 1936) & 0xFFFFFFFF, 4, 3952531833);
__storeI32($t1034, $l25);
$t1035 = __loadI64($l2 + 1944);
$l12 = $t1035;
continue 2;
} while (false);
break;
}
break;
}
F45::run(1976265916, 730);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l2 + 1712, 1818847073);
__storeI64($l2 + 1704, 8245080910679927156);
__storeI64($l2 + 1696, 7882817126634450529);
__storeI64($l2 + 1688, 7598539507618770288);
$l22 = 0;
__storeI64($l2 + 1888, 0);
__storeI64($l2 + 1896, 0);
__storeI64($l2 + 1904, 0);
__storeI64($l2 + 1872, 0);
__storeI64($l2 + 1880, 0);
$l13 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1036 = ($l13 === 7);
if ($t1036) { break 2; }
$t1037 = __loadI32((((($l2 + 1688) & 0xFFFFFFFF) + (((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = $t1037;
do {
do {
$t1038 = ($l13 !== 5);
if ($t1038) { break 1; }
__storeI32($l2 + 1868, 1667329140);
__storeI32($l2 + 1864, $l1);
F281::run(($l2 + 1832) & 0xFFFFFFFF, $l5, $l9, $l8, $l14, 1634885986, ($l2 + 1864) & 0xFFFFFFFF, 2);
break 2;
} while (false);
__storeI32($l2 + 1860, $l1);
F281::run(($l2 + 1832) & 0xFFFFFFFF, $l5, $l9, $l8, $l14, 1634885986, ($l2 + 1860) & 0xFFFFFFFF, 1);
} while (false);
$l13 = __add64($l13, 1);
$t1039 = __loadI64($l2 + 1840);
$l4 = $t1039;
$t1040 = __loadI32($l2 + 1832);
$l7 = $t1040;
$l1 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1041 = ($l4 === 0);
if ($t1041) { break 2; }
$t1042 = __loadI3216U($l1);
$l3 = $t1042;
$t1043 = F74::run(($l2 + 1888) & 0xFFFFFFFF, 2, 3952531833);
__storeI3216($t1043, $l3);
$l4 = __add64($l4, -1);
$l1 = ($l1 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t1044 = __loadI64($l2 + 1848);
$t1045 = ($t1044 === 0);
if ($t1045) { break 1; }
F85::run($l7);
} while (false);
$t1046 = __loadI64($l2 + 1896);
$l22 = $t1046;
__storeI6416((((($l2 + 1872) & 0xFFFFFFFF) + (((($l13 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l22);
continue 1;
}
} while (false);
do {
$t1047 = __loadI3216U($l2 + 1882);
$t1048 = __loadI3216U($l2 + 1874);
$t1049 = ($t1047 <= $t1048);
if ($t1049) { break 1; }
$l1 = $l10 & 65535;
$t1050 = ($l1 > 4096);
if ($t1050) { break 1; }
do {
do {
$t1051 = $l1;
if ($t1051) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t1052 = F270::run($l17, 8, 3952531833);
$l3 = ($t1052 & 0xFFFFFFFF);
} while (false);
$t1053 = __loadI32($l2 + 1936);
$l6 = ($t1053 + 12) & 0xFFFFFFFF;
$l19 = 0;
$t1054 = __loadI32($l2 + 1888);
$l7 = $t1054;
$l10 = $l11 & 65535;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = $l19;
$t1055 = ($l8 === $l22);
if ($t1055) { break 2; }
$l19 = __add64($l8, 1);
$t1056 = __loadI3216U((($l7 + (((($l8 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = $t1056;
$t1057 = ($l10 <= $l1);
if ($t1057) { continue 1; }
$t1058 = __loadI32((($l16 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l11 = $t1058;
$l1 = $l11 >> (16 & 31);
$l11 = $l11 & 65535;
$l18 = $l1;
$l4 = __sub64((((($l1 > $l11)) ? $l1 : $l11)), $l18);
$l13 = 1 << ($l8 & 63);
$l1 = ($l6 + (__mul32($l1, 20))) & 0xFFFFFFFF;
$l8 = __add64((__mul64($l18, 5)), 3);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1059 = ($l4 === 0);
if ($t1059) { continue 2; }
$t1060 = !__ltu64($l8, $l12);
if ($t1060) { break 6; }
$t1061 = __loadI6432U($l1);
F273::run(($l2 + 1828) & 0xFFFFFFFF, $l5, $l9, $t1061, $l14, $l13, $l3, $l17);
$l4 = __add64($l4, -1);
$l8 = __add64($l8, 5);
$l1 = ($l1 + 20) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
do {
$t1062 = __loadI64($l2 + 944);
$t1063 = ($t1062 === 0);
if ($t1063) { break 1; }
$t1064 = __loadI6432U($l2 + 928);
F85::run($t1064);
} while (false);
__storeI64($l2 + 944, $l17);
__storeI64($l2 + 936, $l17);
__storeI32($l2 + 932, 0);
__storeI32($l2 + 928, $l3);
} while (false);
__storeI328($l2 + 1097, $l23 & 1);
$l1 = ($l2 + 856) & 0xFFFFFFFF;
do {
$t1065 = __loadI64($l2 + 872);
$t1066 = ($t1065 === 0);
if ($t1066) { break 1; }
$t1067 = __loadI6432U($l2 + 856);
F85::run($t1067);
} while (false);
$t1068 = __loadI64($l2 + 1952);
__storeI64($l1 + 16, $t1068);
$t1069 = __loadI64($l2 + 1944);
__storeI64($l1 + 8, $t1069);
$t1070 = __loadI64($l2 + 1936);
__storeI64($l1, $t1070);
do {
$t1071 = __loadI64($l2 + 896);
$t1072 = ($t1071 === 0);
if ($t1072) { break 1; }
$t1073 = __loadI6432U($l2 + 880);
F85::run($t1073);
} while (false);
__storeI64($l2 + 896, $l20);
__storeI64($l2 + 888, $l20);
__storeI32($l2 + 884, 0);
__storeI32($l2 + 880, $l16);
$l1 = ($l2 + 904) & 0xFFFFFFFF;
do {
$t1074 = __loadI64($l2 + 920);
$t1075 = ($t1074 === 0);
if ($t1075) { break 1; }
$t1076 = __loadI6432U($l2 + 904);
F85::run($t1076);
} while (false);
$t1077 = __loadI64($l2 + 1904);
__storeI64($l1 + 16, $t1077);
$t1078 = __loadI64($l2 + 1896);
__storeI64($l1 + 8, $t1078);
$t1079 = __loadI64($l2 + 1888);
__storeI64($l1, $t1079);
$t1080 = __loadI64($l2 + 1872);
__storeI64($l27, $t1080);
$t1081 = __loadI64($l2 + 1880);
__storeI64($l27 + 8, $t1081);
} while (false);
F282::run(($l2 + 1688) & 0xFFFFFFFF, ($l2 + 312) & 0xFFFFFFFF, 1953396077);
do {
$t1082 = __loadI64($l2 + 632);
$t1083 = ($t1082 === 0);
if ($t1083) { break 1; }
$t1084 = __loadI6432U($l2 + 616);
F85::run($t1084);
} while (false);
$t1085 = __loadI64($l2 + 1704);
__storeI64($l26 + 16, $t1085);
$t1086 = __loadI64($l2 + 1696);
__storeI64($l26 + 8, $t1086);
$t1087 = __loadI64($l2 + 1688);
__storeI64($l26, $t1087);
F282::run(($l2 + 1936) & 0xFFFFFFFF, ($l2 + 312) & 0xFFFFFFFF, 1718772067);
$l1 = ($l2 + 640) & 0xFFFFFFFF;
do {
$t1088 = __loadI64($l2 + 656);
$t1089 = ($t1088 === 0);
if ($t1089) { break 1; }
$t1090 = __loadI6432U($l2 + 640);
F85::run($t1090);
} while (false);
$t1091 = __loadI64($l2 + 1952);
__storeI64($l1 + 16, $t1091);
$t1092 = __loadI64($l2 + 1944);
__storeI64($l1 + 8, $t1092);
$t1093 = __loadI64($l2 + 1936);
__storeI64($l1, $t1093);
__copy($__bloodpdfEngineM, $l15, ($l2 + 312) & 0xFFFFFFFF, 792);
$l5 = 0;
break 3;
} while (false);
F48::run(1976265916, 1028);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t1094 = __loadI64($l2 + 1568);
$t1095 = ($t1094 < 1);
if ($t1095) { break 1; }
F64::run(($l2 + 1552) & 0xFFFFFFFF);
} while (false);
do {
$t1096 = __loadI64($l2 + 1592);
$t1097 = ($t1096 < 1);
if ($t1097) { break 1; }
F64::run(($l2 + 1576) & 0xFFFFFFFF);
} while (false);
do {
$t1098 = __loadI64($l2 + 1656);
$t1099 = ($t1098 === 0);
if ($t1099) { break 1; }
F85::run($l10);
} while (false);
do {
$t1100 = __loadI64($l1 + 16);
$t1101 = ($t1100 === 0);
if ($t1101) { break 1; }
F85::run($l6);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 26);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1058705);
$l5 = 1;
} while (false);
__storeI328($l0, $l5);
$__bloodpdfEngineG0 = ($l2 + 1968) & 0xFFFFFFFF;
}
}
