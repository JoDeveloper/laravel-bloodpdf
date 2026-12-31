<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F542 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l10 = ($__bloodpdfEngineG0 - 4224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$t0 = __loadI328U($l1);
$l11 = $t0;
__storeI328($l1, 0);
do {
do {
do {
do {
do {
do {
$t1 = ($l11 === 0);
if ($t1) { break 1; }
__copy($__bloodpdfEngineM, ($l10 + 1952) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 1880);
$t2 = __loadI32($l3);
$l11 = $t2;
$t3 = __loadI64($l3 + 8);
$l12 = $t3;
$l13 = (int)(($l12 === 0));
$l14 = 4294967295;
do {
$t4 = __loadI64($l2 + 152);
$l15 = $t4;
$t5 = !__ltu64($l6, $l15);
if ($t5) { break 1; }
$t6 = __loadI32($l2 + 144);
$t7 = __loadI32((($t6 + (__mul32($l6, 28))) & 0xFFFFFFFF) + 4);
$l14 = $t7;
} while (false);
$t8 = __loadI64($l1 + 5600);
$l16 = $t8;
$l17 = ($l13) ? 437376 : $l11;
$l18 = ($l1 + 1) & 0xFFFFFFFF;
$t9 = __loadI32($l1 + 3720);
$l13 = $t9;
$t10 = __loadI64($l1 + 3728);
$l19 = $t10;
$l20 = 0;
$l21 = 0;
$l22 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = $l14;
$t11 = ($l11 === 4294967295);
if ($t11) { break 2; }
do {
$l23 = $l11;
$t12 = !__ltu64($l23, $l15);
if ($t12) { break 1; }
$t13 = __loadI32($l2 + 144);
$t14 = __loadI328U((($t13 + (__mul32($l11, 28))) & 0xFFFFFFFF) + 26);
$t15 = ($t14 !== 1);
if ($t15) { break 1; }
$l24 = 0;
do {
$t16 = !__ltu64($l23, $l12);
if ($t16) { break 1; }
$t17 = __loadI6432U((($l17 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l24 = $t17;
} while (false);
$l14 = 0;
do {
$t18 = !__ltu64($l24, $l19);
if ($t18) { break 1; }
$t19 = __loadI328U((($l13 + (__mul32((($l24 & 0xFFFFFFFF)), 2936))) & 0xFFFFFFFF) + 2851);
$l14 = (int)(($t19 === 13));
} while (false);
__storeI64($l10 + 3848, 0);
__storeI64($l10 + 3840, 2);
__storeI32($l10 + 3836, 0);
__storeI32($l10 + 3832, 266018);
$t20 = F545::run($l2, $l11, ($l10 + 3832) & 0xFFFFFFFF);
$l6 = $t20;
do {
$t21 = $l14;
if ($t21) { break 1; }
$t22 = (($l6 & 1) === 0);
if ($t22) { break 2; }
} while (false);
do {
$t23 = __ltu64($l21, $l22);
if ($t23) { break 1; }
$t24 = ($l21 === -1);
if ($t24) { break 5; }
F68::run(($l10 + 48) & 0xFFFFFFFF, $l20, $l21, $l22, 4, 1051462785);
$t25 = __loadI64($l2 + 152);
$l15 = $t25;
$t26 = __loadI32($l10 + 48);
$l20 = $t26;
$t27 = __loadI64($l10 + 56);
$l22 = $t27;
} while (false);
__storeI32((($l20 + (((($l21 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l11);
$l21 = __add64($l21, 1);
} while (false);
$l14 = 4294967295;
$t28 = !__ltu64($l23, $l15);
if ($t28) { continue 1; }
$t29 = __loadI32($l2 + 144);
$t30 = __loadI32((($t29 + (__mul32($l11, 28))) & 0xFFFFFFFF) + 8);
$l14 = $t30;
continue 1;
}
} while (false);
$l25 = 0;
$l26 = 0;
do {
$l27 = (int)(($l21 === 0));
$t31 = $l27;
if ($t31) { break 1; }
F414::run(($l10 + 32) & 0xFFFFFFFF, 32, $l21, 1051462785);
$t32 = __loadI32($l10 + 32);
$l25 = $t32;
$t33 = __loadI64($l10 + 40);
$l26 = $t33;
} while (false);
$t34 = __loadI32($l1 + 3720);
$l28 = $t34;
$t35 = __loadI64($l1 + 3728);
$l29 = $t35;
$l30 = 0;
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
$t36 = ($l30 === $l21);
if ($t36) { break 1; }
$l31 = __add64($l30, 1);
$l14 = 4294967295;
$l13 = 0;
$l32 = 0;
$t37 = __loadI64($l2 + 152);
$l15 = $t37;
$l33 = ($l30 & 0xFFFFFFFF);
$t38 = __loadI32((($l20 + (($l33 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l34 = $t38;
$t39 = __ltu64($l34, $l15);
if ($t39) { break 2; }
$l19 = 0;
$l35 = 0;
break 8;
} while (false);
do {
$t40 = ($l22 === 0);
if ($t40) { break 1; }
F70::run($l20);
} while (false);
$t41 = __loadI64($l10 + 3736);
$l15 = $t41;
$t42 = !__ltu64($l16, $l15);
if ($t42) { break 4; }
$t43 = __loadI32($l10 + 3728);
$l11 = $t43;
$l14 = ($l16 & 0xFFFFFFFF);
$l36 = ($l11 + (__mul32($l14, 288))) & 0xFFFFFFFF;
$t44 = __loadI328U($l36 + 284);
$l6 = $t44;
$t45 = __loadI64($l36 + 56);
$l24 = $t45;
$t46 = $l27;
if ($t46) { break 2; }
$t47 = (($l6 & 1) === 0);
if ($t47) { break 2; }
F546::run(($l10 + 4128) & 0xFFFFFFFF, $l25, $l21, __add64($l21, -1), $l24, $l17, $l12, $l28, $l29, 1);
break 3;
} while (false);
$l37 = 4;
$l36 = $l34;
$l19 = 0;
$l35 = 0;
$l11 = 0;
break 7;
} while (false);
__storeI64($l10 + 4144, 0);
__storeI64($l10 + 4136, 0);
__storeI64($l10 + 4128, 0);
} while (false);
$t48 = __loadI64($l7 + 8);
$l19 = $t48;
do {
$t49 = __loadI64($l10 + 3744);
$l23 = $t49;
$t50 = ($l23 !== 0);
if ($t50) { break 1; }
__storeI64($l10 + 4200, 0);
__storeI64($l10 + 4216, 0);
__storeI64($l10 + 4208, $l15);
__storeI32($l10 + 4200, $l11);
F340::run(($l10 + 4200) & 0xFFFFFFFF, $l15, $l15, 832343781);
$t51 = __loadI64($l10 + 4216);
$l23 = $t51;
__storeI64($l10 + 3744, $l23);
$t52 = __loadI64($l10 + 4208);
$l15 = $t52;
__storeI64($l10 + 3736, $l15);
$t53 = __loadI32($l10 + 4200);
$l11 = $t53;
__storeI32($l10 + 3728, $l11);
} while (false);
$l37 = ($l11 + (__mul32($l14, 288))) & 0xFFFFFFFF;
__storeI328($l37 + 286, (int)(($l19 !== 0)));
$l36 = ($l37 + 96) & 0xFFFFFFFF;
do {
$t54 = __loadI64($l37 + 112);
$t55 = ($t54 === 0);
if ($t55) { break 1; }
$t56 = __loadI6432U($l36);
F70::run($t56);
} while (false);
$t57 = __loadI64($l7 + 16);
__storeI64($l36 + 16, $t57);
$t58 = __loadI64($l7 + 8);
__storeI64($l36 + 8, $t58);
$t59 = __loadI64($l7);
__storeI64($l36, $t59);
do {
$t60 = $l9 & 1;
if ($t60) { break 1; }
$t61 = __ltu64($l21, 2);
if ($t61) { break 1; }
$t62 = $l6 & 1;
if ($t62) { break 3; }
} while (false);
$t63 = __loadI64($l8 + 8);
$t64 = ($t63 === 0);
if ($t64) { break 3; }
do {
$t65 = ($l23 !== 0);
if ($t65) { break 1; }
__storeI64($l10 + 4176, 0);
__storeI64($l10 + 4192, 0);
__storeI64($l10 + 4184, $l15);
__storeI32($l10 + 4176, $l11);
F340::run(($l10 + 4176) & 0xFFFFFFFF, $l15, $l15, 832343781);
$t66 = __loadI64($l10 + 4192);
$l23 = $t66;
__storeI64($l10 + 3744, $l23);
$t67 = __loadI64($l10 + 4184);
$l15 = $t67;
__storeI64($l10 + 3736, $l15);
$t68 = __loadI32($l10 + 4176);
$l11 = $t68;
__storeI32($l10 + 3728, $l11);
} while (false);
$l37 = ($l11 + (__mul32($l14, 288))) & 0xFFFFFFFF;
__storeI328($l37 + 287, 1);
$l36 = ($l37 + 120) & 0xFFFFFFFF;
do {
$t69 = __loadI64($l37 + 136);
$t70 = ($t69 === 0);
if ($t70) { break 1; }
$t71 = __loadI6432U($l36);
F70::run($t71);
} while (false);
$t72 = __loadI64($l8 + 16);
__storeI64($l36 + 16, $t72);
$t73 = __loadI64($l8 + 8);
__storeI64($l36 + 8, $t73);
$t74 = __loadI64($l8);
__storeI64($l36, $t74);
break 11;
} while (false);
__storeI64($l10 + 4144, 0);
__storeI64($l10 + 4136, 0);
__storeI64($l10 + 4128, 0);
F1571::run($l25, $l21, $l26);
do {
$t75 = __loadI64($l8 + 16);
$t76 = ($t75 === 0);
if ($t76) { break 1; }
$t77 = __loadI6432U($l8);
F70::run($t77);
} while (false);
$t78 = __loadI64($l7 + 16);
$t79 = ($t78 === 0);
if ($t79) { break 11; }
$t80 = __loadI6432U($l7);
F70::run($t80);
break 11;
} while (false);
do {
$t81 = __loadI64($l8 + 16);
$t82 = ($t81 === 0);
if ($t82) { break 1; }
$t83 = __loadI6432U($l8);
F70::run($t83);
} while (false);
F546::run(($l10 + 4104) & 0xFFFFFFFF, $l25, $l21, __add64($l21, -2), $l24, $l17, $l12, $l28, $l29, 0);
do {
$t84 = ($l23 !== 0);
if ($t84) { break 1; }
__storeI64($l10 + 4176, 0);
__storeI64($l10 + 4192, 0);
__storeI64($l10 + 4184, $l15);
__storeI32($l10 + 4176, $l11);
F340::run(($l10 + 4176) & 0xFFFFFFFF, $l15, $l15, 832343781);
$t85 = __loadI64($l10 + 4192);
$l23 = $t85;
__storeI64($l10 + 3744, $l23);
$t86 = __loadI64($l10 + 4184);
$l15 = $t86;
__storeI64($l10 + 3736, $l15);
$t87 = __loadI32($l10 + 4176);
$l11 = $t87;
__storeI32($l10 + 3728, $l11);
} while (false);
$l37 = ($l11 + (__mul32($l14, 288))) & 0xFFFFFFFF;
__storeI328($l37 + 287, 1);
$l36 = ($l37 + 120) & 0xFFFFFFFF;
do {
$t88 = __loadI64($l37 + 136);
$t89 = ($t88 === 0);
if ($t89) { break 1; }
$t90 = __loadI6432U($l36);
F70::run($t90);
} while (false);
$t91 = __loadI64($l10 + 4120);
__storeI64($l36 + 16, $t91);
$t92 = __loadI64($l10 + 4112);
__storeI64($l36 + 8, $t92);
$t93 = __loadI64($l10 + 4104);
__storeI64($l36, $t93);
break 9;
} while (false);
do {
$t94 = __loadI64($l8 + 16);
$t95 = ($t94 === 0);
if ($t95) { break 1; }
$t96 = __loadI6432U($l8);
F70::run($t96);
} while (false);
$t97 = ($l23 === 0);
if ($t97) { break 6; }
break 7;
} while (false);
$l11 = 1;
} while (false);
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
$t98 = $l11;
if ($t98 === 0) { break 1; } elseif ($t98 === 1) { break 2; } else { break 2; }
} while (false);
$t99 = __loadI32($l2 + 144);
$t100 = __loadI32((((($t99 + (__mul32($l36, 28))) & 0xFFFFFFFF) + $l37) & 0xFFFFFFFF));
$l14 = $t100;
break 2;
} while (false);
$l36 = $l14;
$t101 = ($l36 === 4294967295);
if ($t101) { break 3; }
do {
$l23 = $l36;
$t102 = !__ltu64($l23, $l15);
if ($t102) { break 1; }
$t103 = __loadI32($l2 + 144);
$t104 = __loadI328U((($t103 + (__mul32($l36, 28))) & 0xFFFFFFFF) + 26);
$t105 = ($t104 !== 1);
if ($t105) { break 1; }
$l24 = 0;
do {
$t106 = !__ltu64($l23, $l12);
if ($t106) { break 1; }
$t107 = __loadI6432U((($l17 + (($l36 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l24 = $t107;
} while (false);
do {
do {
$t108 = __ltu64($l24, $l29);
if ($t108) { break 1; }
$l11 = 0;
$l6 = 3;
break 2;
} while (false);
$l14 = ($l28 + (__mul32((($l24 & 0xFFFFFFFF)), 2936))) & 0xFFFFFFFF;
$t109 = __loadI328U($l14 + 2851);
$l11 = $t109;
$t110 = ($l11 === 20);
if ($t110) { break 2; }
$t111 = __loadI328U($l14 + 2874);
$l6 = $t111;
} while (false);
__storeI64($l10 + 4216, 0);
__storeI64($l10 + 4208, 2);
__storeI32($l10 + 4204, 0);
__storeI32($l10 + 4200, 271557);
do {
$t112 = F545::run($l2, $l36, ($l10 + 4200) & 0xFFFFFFFF);
$t113 = $t112 & 1;
if ($t113) { break 1; }
__storeI64($l10 + 4192, 0);
__storeI64($l10 + 4184, 2);
__storeI32($l10 + 4180, 0);
__storeI32($l10 + 4176, 269155);
$t114 = F545::run($l2, $l36, ($l10 + 4176) & 0xFFFFFFFF);
$l14 = $t114;
$t115 = ($l11 === 14);
if ($t115) { break 1; }
$t116 = (($l14 & 1) === 0);
if ($t116) { break 2; }
} while (false);
__storeI64($l10 + 4168, 0);
__storeI64($l10 + 4160, 7);
__storeI32($l10 + 4156, 0);
__storeI32($l10 + 4152, 267602);
$t117 = F1386::run($l2, $l36, ($l10 + 4152) & 0xFFFFFFFF, 1);
$l14 = $t117;
do {
$t118 = __ltu64($l19, $l35);
if ($t118) { break 1; }
$t119 = ($l19 === -1);
if ($t119) { break 6; }
F68::run(($l10 + 16) & 0xFFFFFFFF, $l13, $l19, $l35, 28, 1051462785);
$t120 = __loadI32($l10 + 16);
$l13 = $t120;
$t121 = __loadI64($l10 + 24);
$l35 = $t121;
} while (false);
$l11 = ($l13 + (__mul32((($l19 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
__storeI328($l11 + 25, 0);
__storeI328($l11 + 24, $l6);
__storeI3216($l11 + 22, 1);
$l14 = (($l14 > 1)) ? $l14 : 1;
__storeI3216($l11 + 20, $l14);
__storeI64($l11 + 12, 0);
__storeI32($l11 + 8, $l33);
__storeI32($l11 + 4, ($l32 & 0xFFFFFFFF));
__storeI32($l11, $l36);
$l24 = __add64($l32, $l14);
$t122 = __ltu64($l24, $l32);
if ($t122) { break 6; }
$l19 = __add64($l19, 1);
$t123 = __loadI64($l2 + 152);
$l15 = $t123;
$l32 = $l24;
} while (false);
$l14 = 4294967295;
$t124 = __ltu64($l23, $l15);
if ($t124) { break 2; }
} while (false);
$l11 = 1;
continue 6;
} while (false);
$l37 = 8;
break 4;
} while (false);
do {
$t125 = __ltu64($l30, $l26);
if ($t125) { break 1; }
F180::run($l10, $l25, $l30, $l26, 32, 1051462785);
$t126 = __loadI32($l10);
$l25 = $t126;
$t127 = __loadI64($l10 + 8);
$l26 = $t127;
} while (false);
$l11 = ($l25 + (($l33 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI328($l11 + 28, 0);
__storeI32($l11 + 24, $l34);
__storeI64($l11 + 16, $l35);
__storeI64($l11 + 8, $l19);
__storeI32($l11 + 4, 0);
__storeI32($l11, $l13);
$l30 = $l31;
continue 5;
} while (false);
F44::run(525731392, 185);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(525731392, 200);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = 0;
continue 1;
}
break;
}
} while (false);
F44::run(525731392, 63);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t128 = __loadI64($l8 + 16);
$t129 = ($t128 === 0);
if ($t129) { break 1; }
$t130 = __loadI6432U($l8);
F70::run($t130);
} while (false);
do {
$t131 = __loadI64($l7 + 16);
$t132 = ($t131 === 0);
if ($t132) { break 1; }
$t133 = __loadI6432U($l7);
F70::run($t133);
} while (false);
F451::run($l5);
F451::run($l4);
do {
$t134 = __loadI64($l3 + 16);
$t135 = ($t134 === 0);
if ($t135) { break 1; }
$t136 = __loadI6432U($l3);
F70::run($t136);
} while (false);
F450::run($l2);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 5;
} while (false);
__storeI64($l10 + 4176, 0);
__storeI64($l10 + 4192, 0);
__storeI64($l10 + 4184, $l15);
__storeI32($l10 + 4176, $l11);
F340::run(($l10 + 4176) & 0xFFFFFFFF, $l15, $l15, 832343781);
$t137 = __loadI64($l10 + 4192);
$l23 = $t137;
__storeI64($l10 + 3744, $l23);
$t138 = __loadI64($l10 + 4184);
$l15 = $t138;
__storeI64($l10 + 3736, $l15);
$t139 = __loadI32($l10 + 4176);
$l11 = $t139;
__storeI32($l10 + 3728, $l11);
} while (false);
$l37 = ($l11 + (__mul32($l14, 288))) & 0xFFFFFFFF;
__storeI328($l37 + 287, 0);
$l36 = ($l37 + 120) & 0xFFFFFFFF;
do {
$t140 = __loadI64($l37 + 136);
$t141 = ($t140 === 0);
if ($t141) { break 1; }
$t142 = __loadI6432U($l36);
F70::run($t142);
} while (false);
__storeI64($l36 + 16, 0);
__storeI64($l36 + 8, 0);
__storeI64($l36, 0);
} while (false);
do {
$t143 = ($l23 !== 0);
if ($t143) { break 1; }
__storeI64($l10 + 4152, 0);
__storeI64($l10 + 4168, 0);
__storeI64($l10 + 4160, $l15);
__storeI32($l10 + 4152, $l11);
F340::run(($l10 + 4152) & 0xFFFFFFFF, $l15, $l15, 832343781);
$t144 = __loadI64($l10 + 4168);
__storeI64($l10 + 3744, $t144);
$t145 = __loadI64($l10 + 4160);
__storeI64($l10 + 3736, $t145);
$t146 = __loadI32($l10 + 4152);
$l11 = $t146;
__storeI32($l10 + 3728, $l11);
} while (false);
$l36 = ($l11 + (__mul32($l14, 288))) & 0xFFFFFFFF;
$t147 = __loadI32($l36);
$t148 = __loadI64($l36 + 8);
$t149 = __loadI64($l36 + 16);
F1571::run($t147, $t148, $t149);
__storeI64($l36 + 232, 0);
__storeI64($l36 + 16, $l26);
__storeI64($l36 + 8, $l21);
__storeI32($l36 + 4, 0);
__storeI32($l36, $l25);
} while (false);
__copy($__bloodpdfEngineM, ($l10 + 3832) & 0xFFFFFFFF, $l2, 272);
$l36 = ($l10 + 2928) & 0xFFFFFFFF;
F450::run($l36);
__copy($__bloodpdfEngineM, $l36, ($l10 + 3832) & 0xFFFFFFFF, 272);
$l36 = ($l10 + 3704) & 0xFFFFFFFF;
do {
$t150 = __loadI64($l10 + 3720);
$t151 = ($t150 === 0);
if ($t151) { break 1; }
$t152 = __loadI6432U($l10 + 3704);
F70::run($t152);
} while (false);
$t153 = __loadI64($l3 + 16);
__storeI64($l36 + 16, $t153);
$t154 = __loadI64($l3 + 8);
__storeI64($l36 + 8, $t154);
$t155 = __loadI64($l3);
__storeI64($l36, $t155);
$l36 = ($l10 + 3200) & 0xFFFFFFFF;
F451::run($l36);
__copy($__bloodpdfEngineM, $l36, $l4, 128);
$l36 = ($l10 + 3328) & 0xFFFFFFFF;
F451::run($l36);
__copy($__bloodpdfEngineM, $l36, $l5, 128);
$t156 = __loadI64($l10 + 4144);
__storeI64($l0 + 16, $t156);
$t157 = __loadI64($l10 + 4136);
__storeI64($l0 + 8, $t157);
$t158 = __loadI64($l10 + 4128);
__storeI64($l0, $t158);
__copy($__bloodpdfEngineM, ($l10 + 72) & 0xFFFFFFFF, ($l10 + 1952) & 0xFFFFFFFF, 1880);
__storeI328($l1, 1);
__copy($__bloodpdfEngineM, $l18, ($l10 + 65) & 0xFFFFFFFF, 1887);
} while (false);
$__bloodpdfEngineG0 = ($l10 + 4224) & 0xFFFFFFFF;
}
}
