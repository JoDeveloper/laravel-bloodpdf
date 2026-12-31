<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1370 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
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
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0;
$l41 = 0;
$l42 = 0.0;
$l43 = 0.0;
$l44 = 0.0;
$l45 = 0;
$l6 = ($__bloodpdfEngineG0 - 1152) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
$l8 = 0;
do {
$t0 = __loadI64($l2 + 8);
$l9 = $t0;
$t1 = ($l9 === 0);
if ($t1) { break 1; }
F138::run(($l6 + 128) & 0xFFFFFFFF, 0, 0, 0, 104, $l9, 0, 2594031639);
$t2 = __loadI32($l6 + 128);
$l7 = $t2;
$t3 = __loadI64($l6 + 144);
$l8 = $t3;
} while (false);
__storeI64($l2 + 8, 0);
$t4 = __loadI32($l2);
$l10 = $t4;
__storeI64($l2, 0);
$t5 = __loadI64($l2 + 16);
$l11 = $t5;
__storeI64($l2 + 16, 0);
$l12 = $l3 + (0.01);
$l13 = $l3 + (-0.01);
$l14 = ($l0 + 1632) & 0xFFFFFFFF;
$l15 = ((($l6 + 1008) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l16 = ($l6 + 989) & 0xFFFFFFFF;
$l17 = ($l6 + 816) & 0xFFFFFFFF;
$l18 = 0;
$l19 = 0;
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
do {
do {
do {
$t6 = ($l18 === $l9);
if ($t6) { break 1; }
__copy($__bloodpdfEngineM, ($l6 + 1008) & 0xFFFFFFFF, ($l10 + (__mul32((($l18 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, 104);
do {
$t7 = ($l11 !== 0);
if ($t7) { break 1; }
F140::run(($l6 + 1008) & 0xFFFFFFFF);
} while (false);
$l18 = __add64($l18, 1);
$t8 = __loadI64($l6 + 1056);
$l20 = $t8;
$t9 = __loadI64($l6 + 1048);
$l21 = $t9;
$t10 = __loadI32($l6 + 1044);
$l22 = $t10;
$t11 = __loadI32($l6 + 1040);
$l23 = $t11;
$t12 = __loadF64($l6 + 1032);
$l24 = $t12;
$t13 = __loadF64($l6 + 1024);
$l25 = $t13;
$t14 = __loadF64($l6 + 1016);
$l26 = $t14;
$t15 = __loadF64($l6 + 1008);
$l27 = $t15;
__copy($__bloodpdfEngineM, ($l6 + 1112) & 0xFFFFFFFF, $l15, 40);
$t16 = __loadI32($l6 + 1104);
$l28 = $t16;
$t17 = __loadI6416U($l6 + 1108);
$l29 = $t17;
$t18 = ($l29 === 0);
if ($t18) { break 2; }
$t19 = __loadI328U($l6 + 1111);
$l30 = $t19;
$t20 = __loadI328U($l6 + 1110);
$l31 = $t20;
$t21 = __loadI328U($l4);
$l32 = $t21;
$l33 = $l28;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t22 = ($l29 !== $l34);
if ($t22) { break 1; }
$l34 = $l29;
break 6;
} while (false);
F1193::run(($l6 + 768) & 0xFFFFFFFF, $l14, __add64($l33, $l34));
$t23 = __loadF64($l6 + 912);
$l38 = $t23;
$t24 = ((int)(($l38 >= $l13))) & $l32;
if ($t24) { break 4; }
do {
$t25 = __loadF64($l6 + 952);
$t26 = (((int)((($l38 + $t25) <= $l12))) === 0);
if ($t26) { break 1; }
do {
$t27 = __ltu64($l34, $l37);
if ($t27) { break 1; }
F68::run(($l6 + 112) & 0xFFFFFFFF, $l35, $l34, $l37, 4, 2594031639);
$t28 = __loadI32($l6 + 112);
$l35 = $t28;
$t29 = __loadI64($l6 + 120);
$l37 = $t29;
} while (false);
__storeI32((($l35 + $l36) & 0xFFFFFFFF), $l28);
$l32 = 1;
__storeI328($l4, 1);
$t30 = __loadF64($l6 + 952);
$l38 = $t30;
$t31 = __loadF64($l6 + 912);
$l39 = $t31;
F98::run(($l6 + 768) & 0xFFFFFFFF);
__storeF64($l5, $l39 + $l38);
$l34 = __add64($l34, 1);
$l28 = ($l28 + 1) & 0xFFFFFFFF;
$l36 = ($l36 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l40 = __add64($l34, 1);
F1362::run(($l6 + 744) & 0xFFFFFFFF, $l17);
$t32 = __loadI32($l6 + 744);
$l32 = $t32;
$t33 = __loadI64($l6 + 752);
$l41 = $t33;
$l28 = (($l41 === 0)) ? 437376 : $l32;
$l39 = $l3 - $l38;
$l42 = (($l39 < (0.0))) ? (0.01) : ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l39))[1]) & 9223372036854775807))) ? (0.01) : (((($l39 > (0.0))) ? $l39 : (0.0)) + (0.01)));
$l33 = 0;
$t34 = __loadF64($l6 + 936);
$l43 = $t34;
$t35 = __loadF64($l6 + 928);
$l44 = $t35;
$t36 = __loadI32($l6 + 976);
$l36 = $t36;
$l45 = $l41;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$l29 = $l33;
$t37 = !__ltu64($l29, $l45);
if ($t37) { break 1; }
$l33 = __add64((__sub64($l45, $l29)), 1);
$t38 = ($l33 === 0);
if ($t38) { break 2; }
$l33 = __add64((__shru64($l33, 1)), $l29);
F1366::run(($l6 + 48) & 0xFFFFFFFF, $l28, $l41, $l33);
__storeI32($l6 + 724, 0);
$t39 = __loadI64($l6 + 64);
__storeI64($l6 + 736, $t39);
$t40 = __loadI64($l6 + 56);
__storeI64($l6 + 728, $t40);
$t41 = __loadI32($l6 + 48);
__storeI32($l6 + 720, $t41);
$t42 = F1371::run($l1, $l36, ($l6 + 720) & 0xFFFFFFFF, $l44, $l43, 0);
$l39 = $t42;
do {
$t43 = __loadI64($l6 + 736);
$t44 = ($t43 < 1);
if ($t44) { break 1; }
F61::run(($l6 + 720) & 0xFFFFFFFF);
} while (false);
$t45 = ($l39 <= $l42);
if ($t45) { continue 4; }
$l45 = __add64($l33, -1);
$t46 = !__ltu64($l33, $l45);
if ($t46) { break 3; }
F38::run(1297015819, 134);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t47 = ($l29 === 0);
if ($t47) { break 1; }
F1366::run(($l6 + 88) & 0xFFFFFFFF, $l28, $l41, $l29);
$t48 = __loadI64($l6 + 104);
$l29 = $t48;
$t49 = __loadI64($l6 + 96);
$l33 = $t49;
$t50 = __loadI32($l6 + 88);
$l28 = $t50;
do {
$t51 = __loadI64($l6 + 760);
$t52 = ($t51 === 0);
if ($t52) { break 1; }
F70::run($l32);
} while (false);
__storeI64($l6 + 712, $l29);
__storeI64($l6 + 704, $l33);
__storeI32($l6 + 700, 0);
__storeI32($l6 + 696, $l28);
$t53 = __loadF64($l6 + 920);
$t54 = __loadF64($l6 + 944);
F1205::run(($l6 + 192) & 0xFFFFFFFF, $l1, $l36, ($l6 + 696) & 0xFFFFFFFF, $l44, $l16, $l38, $t53, $l43, $t54, 0);
do {
$t55 = __loadI64($l6 + 712);
$t56 = ($t55 < 1);
if ($t56) { break 1; }
F61::run(($l6 + 696) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l6 + 456) & 0xFFFFFFFF, ($l6 + 192) & 0xFFFFFFFF, 240);
$t57 = __loadI328U($l6 + 993);
__storeI328($l6 + 681, $t57);
$t58 = __loadF64($l6 + 640);
$l38 = $t58;
$t59 = F242::run($l14, ($l6 + 456) & 0xFFFFFFFF);
$l28 = $t59;
F98::run(($l6 + 456) & 0xFFFFFFFF);
$t60 = __loadI32($l6 + 980);
F225::run($l14, $l28, $t60);
do {
$t61 = __ltu64($l34, $l37);
if ($t61) { break 1; }
F68::run(($l6 + 72) & 0xFFFFFFFF, $l35, $l34, $l37, 4, 2594031639);
$t62 = __loadI32($l6 + 72);
$l35 = $t62;
$t63 = __loadI64($l6 + 80);
$l37 = $t63;
} while (false);
__storeI32((($l35 + (((($l34 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l28);
__storeI328($l4, 1);
$t64 = __loadF64($l6 + 912);
$l39 = $t64;
F98::run(($l6 + 768) & 0xFFFFFFFF);
__storeF64($l5, $l38 + $l39);
break 9;
} while (false);
$t65 = __loadI64($l6 + 760);
$t66 = ($t65 === 0);
if ($t66) { break 6; }
F70::run($l32);
break 6;
} while (false);
F38::run(1297015819, 100);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l33 = $l29;
continue 1;
}
} while (false);
$t67 = __loadI64(0 + 437080);
$l34 = $t67;
$l29 = $l34 & 4294967295;
__storeI64(0 + 437080, ((($l29 === 4294967295)) ? 4294967295 : (__add64($l29, 1))) | ($l34 & -4294967296));
F142::run($l10, ($l10) ? ((($l11 === 0)) ? $l9 : 0) : $l9, $l11);
__storeI6432(0 + 437080, $l34);
$t68 = __loadI32($l2);
$t69 = __loadI64($l2 + 8);
$t70 = __loadI64($l2 + 16);
F142::run($t68, $t69, $t70);
__storeI64($l2 + 16, $l8);
__storeI64($l2 + 8, $l19);
__storeI32($l2 + 4, 0);
__storeI32($l2, $l7);
$__bloodpdfEngineG0 = ($l6 + 1152) & 0xFFFFFFFF;
return;
} while (false);
do {
do {
do {
$t71 = ($l21 === 0);
if ($t71) { break 1; }
__storeI64($l6 + 448, $l20);
__storeI64($l6 + 440, $l21);
__storeI32($l6 + 436, $l22);
__storeI32($l6 + 432, $l23);
F1370::run($l0, $l1, ($l6 + 432) & 0xFFFFFFFF, $l3, $l4, $l5);
$t72 = __loadI64($l6 + 448);
$l20 = $t72;
$t73 = __loadI32($l6 + 436);
$l36 = $t73;
$t74 = __loadI32($l6 + 432);
$l23 = $t74;
$t75 = __loadI64($l6 + 440);
$l34 = $t75;
$l21 = 0;
F142::run(0, 0, 0);
$t76 = ($l34 === 0);
if ($t76) { break 11; }
do {
$t77 = __loadF64($l5);
$l38 = $t77;
$t78 = (((int)((($l27 + $l25) > $l38))) === 0);
if ($t78) { break 1; }
$l38 = $l38 - $l27;
$l25 = (($l38 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l38))[1]) & 9223372036854775807))) ? (0.0) : $l38) : (0.0);
} while (false);
__fill($__bloodpdfEngineM, ($l6 + 1112) & 0xFFFFFFFF, 0, 40);
do {
$t79 = __ltu64($l19, $l8);
if ($t79) { break 1; }
$t80 = ($l19 === -1);
if ($t80) { break 3; }
F68::run(($l6 + 16) & 0xFFFFFFFF, $l7, $l19, $l8, 104, 2594031639);
$t81 = __loadI32($l6 + 16);
$l7 = $t81;
$t82 = __loadI64($l6 + 24);
$l8 = $t82;
} while (false);
$l32 = ($l7 + (__mul32((($l19 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
__storeI64($l32 + 48, $l20);
__storeI64($l32 + 40, $l34);
__storeI32($l32 + 36, $l36);
__storeI32($l32 + 32, $l23);
__storeF64($l32 + 24, $l24);
__storeF64($l32 + 16, $l25);
__storeF64($l32 + 8, $l26);
__storeF64($l32, $l27);
__copy($__bloodpdfEngineM, ($l32 + 56) & 0xFFFFFFFF, $l15, 40);
__storeI3216($l32 + 100, 0);
__storeI32($l32 + 96, $l28);
$t83 = __loadI3216U($l6 + 1110);
__storeI3216($l32 + 102, $t83);
break 10;
} while (false);
$l21 = 0;
$l38 = $l27 + $l25;
$t84 = (((int)(($l38 <= $l12))) === 0);
if ($t84) { break 10; }
__storeI328($l4, 1);
$t85 = __loadF64($l5);
$t86 = F55::run($t85, $l38);
__storeF64($l5, $t86);
__fill($__bloodpdfEngineM, ($l6 + 1112) & 0xFFFFFFFF, 0, 40);
do {
$t87 = __ltu64($l19, $l8);
if ($t87) { break 1; }
$t88 = ($l19 === -1);
if ($t88) { break 3; }
F68::run($l6, $l7, $l19, $l8, 104, 2594031639);
$t89 = __loadI32($l6);
$l7 = $t89;
$t90 = __loadI64($l6 + 8);
$l8 = $t90;
} while (false);
$l36 = ($l7 + (__mul32((($l19 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
__storeI64($l36 + 48, $l20);
__storeI64($l36 + 40, 0);
__storeI32($l36 + 36, $l22);
__storeI32($l36 + 32, $l23);
__storeF64($l36 + 24, $l24);
__storeF64($l36 + 16, $l25);
__storeF64($l36 + 8, $l26);
__storeF64($l36, $l27);
__copy($__bloodpdfEngineM, ($l36 + 56) & 0xFFFFFFFF, $l15, 40);
__storeI3216($l36 + 100, 0);
__storeI32($l36 + 96, $l28);
$t91 = __loadI3216U($l6 + 1110);
__storeI3216($l36 + 102, $t91);
break 9;
} while (false);
F44::run(1297015819, 330);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1297015819, 361);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F98::run(($l6 + 768) & 0xFFFFFFFF);
} while (false);
$t92 = ($l34 === 0);
if ($t92) { break 2; }
$l40 = $l34;
} while (false);
$t93 = ($l40 !== 1);
if ($t93) { break 2; }
$t94 = __loadI32($l35);
$l36 = $t94;
$l32 = 1;
$t95 = ($l37 === 0);
if ($t95) { break 3; }
F70::run($l35);
break 3;
} while (false);
$t96 = ($l37 === 0);
if ($t96) { break 4; }
F70::run($l35);
break 4;
} while (false);
$t97 = __loadI64($l0 + 1848);
$l29 = $t97;
$l34 = $l40;
$l28 = $l35;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t98 = ($l34 === 0);
if ($t98) { break 2; }
$t99 = __loadI6432U($l28);
$t100 = F1361::run($l14, $t99);
$l34 = __add64($l34, -1);
$l28 = ($l28 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t101 = ($l37 === 0);
if ($t101) { break 1; }
F70::run($l35);
} while (false);
$l36 = ($l29 & 0xFFFFFFFF);
$l32 = ($l40 & 0xFFFFFFFF);
} while (false);
do {
$t102 = __loadF64($l5);
$l38 = $t102;
$t103 = (((int)((($l27 + $l25) > $l38))) === 0);
if ($t103) { break 1; }
$l38 = $l38 - $l27;
$l25 = (($l38 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l38))[1]) & 9223372036854775807))) ? (0.0) : $l38) : (0.0);
} while (false);
__copy($__bloodpdfEngineM, ($l6 + 152) & 0xFFFFFFFF, ($l6 + 1112) & 0xFFFFFFFF, 40);
__fill($__bloodpdfEngineM, ($l6 + 1112) & 0xFFFFFFFF, 0, 40);
do {
$t104 = __ltu64($l19, $l8);
if ($t104) { break 1; }
$t105 = ($l19 === -1);
if ($t105) { break 5; }
F68::run(($l6 + 32) & 0xFFFFFFFF, $l7, $l19, $l8, 104, 2594031639);
$t106 = __loadI32($l6 + 32);
$l7 = $t106;
$t107 = __loadI64($l6 + 40);
$l8 = $t107;
} while (false);
$l28 = ($l7 + (__mul32((($l19 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
__storeI64($l28 + 48, $l20);
__storeI64($l28 + 40, $l21);
__storeI32($l28 + 36, $l22);
__storeI32($l28 + 32, $l23);
__storeF64($l28 + 24, $l24);
__storeF64($l28 + 16, $l25);
__storeF64($l28 + 8, $l26);
__storeF64($l28, $l27);
__copy($__bloodpdfEngineM, ($l28 + 56) & 0xFFFFFFFF, ($l6 + 152) & 0xFFFFFFFF, 40);
__storeI328($l28 + 103, $l30);
__storeI328($l28 + 102, $l31);
__storeI3216($l28 + 100, $l32);
__storeI32($l28 + 96, $l36);
} while (false);
$l19 = __add64($l19, 1);
continue 2;
} while (false);
F142::run($l23, $l21, $l20);
continue 1;
}
} while (false);
F44::run(1297015819, 276);
throw new \RuntimeException('wasm trap: unreachable');
}
}
