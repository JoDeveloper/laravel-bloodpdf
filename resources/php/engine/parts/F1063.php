<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1063 {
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
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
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
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0.0;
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
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0.0;
$l62 = 0;
$l63 = 0;
$l64 = 0;
$l65 = 0;
$l66 = 0;
$l67 = 0;
$l68 = 0;
$l69 = 0.0;
$l70 = 0.0;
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
$l84 = 0.0;
$l85 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 13936) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$t0 = __loadI328U($l1);
$l11 = $t0;
__storeI328($l1, 0);
do {
do {
$t1 = $l11;
if ($t1) { break 1; }
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l10 + 2880) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 2800);
do {
do {
do {
do {
$t2 = __loadI64($l10 + 5440);
$t3 = !__ltu64($l2, $t2);
if ($t3) { break 1; }
do {
$t4 = __loadI32($l10 + 5432);
$l12 = __mul32((($l2 & 0xFFFFFFFF)), 584);
$t5 = __loadI64((((($t4 + $l12) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF));
$l13 = $t5;
$t6 = __ltu64($l3, $l13);
if ($t6) { break 1; }
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
__copy($__bloodpdfEngineM, ($l10 + 80) & 0xFFFFFFFF, ($l10 + 2880) & 0xFFFFFFFF, 2800);
break 5;
} while (false);
$l14 = ($l1 + 4112) & 0xFFFFFFFF;
$l15 = ($l1 + 4952) & 0xFFFFFFFF;
$l16 = ($l1 + 4704) & 0xFFFFFFFF;
$l17 = ($l1 + 5424) & 0xFFFFFFFF;
F691::run(($l10 + 9640) & 0xFFFFFFFF, ($l10 + 2880) & 0xFFFFFFFF, $l14, $l15, $l16, $l17, $l9, 1);
F78::run(($l10 + 48) & 0xFFFFFFFF, 0, 0, 0, 104, 48, 0, 3925885365);
__storeI64($l10 + 9624, 0);
__storeI32($l10 + 9620, 0);
$t7 = __loadI64($l10 + 64);
__storeI64($l10 + 9632, $t7);
$t8 = __loadI64($l10 + 48);
__storeI6432($l10 + 9616, $t8);
$l18 = (($l6 > (0.0))) ? $l5 : (0.0);
$l19 = $l4 + (0.02);
$l20 = ((($l10 + 13856) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l21 = ($l10 + 5456) & 0xFFFFFFFF;
$l22 = ($l10 + 12984) & 0xFFFFFFFF;
$l23 = ((($l10 + 5680) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l24 = ($l10 + 12720) & 0xFFFFFFFF;
$l25 = ($l10 + 11392) & 0xFFFFFFFF;
$l26 = $l3;
$l27 = 0.0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l28 = $l26;
$t9 = !__ltu64($l28, $l13);
if ($t9) { break 2; }
do {
do {
$t10 = __loadI64($l10 + 5440);
$t11 = !__ltu64($l2, $t10);
if ($t11) { break 1; }
do {
$t12 = __loadI32($l10 + 5432);
$l29 = ($t12 + $l12) & 0xFFFFFFFF;
$t13 = __loadI64((($l29 + 88) & 0xFFFFFFFF));
$l30 = $t13;
$t14 = !__ltu64($l28, $l30);
if ($t14) { break 1; }
$l11 = 0;
do {
$t15 = __loadI64($l10 + 11064);
$t16 = __loadI32((($l29 + 80) & 0xFFFFFFFF));
$l29 = $t16;
$l31 = ((($l28 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF;
$t17 = __loadI32((((($l29 + $l31) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$l32 = $t17;
$t18 = !__ltu64($l32, $t15);
if ($t18) { break 1; }
$t19 = __loadI32($l10 + 11056);
$t20 = __loadI32((($t19 + (($l32 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l11 = $t20;
} while (false);
do {
$t21 = __loadI64($l10 + 9904);
$t22 = !__ltu64($l11, $t21);
if ($t22) { break 1; }
$t23 = __loadI32($l10 + 9896);
$t24 = __loadI328U((((($t23 + (__mul32($l11, 3128))) & 0xFFFFFFFF) + 3082) & 0xFFFFFFFF));
$l33 = 122 >> ($t24 & 31);
do {
$l34 = (int)(!__ltu64($l3, $l28));
$t25 = $l34;
if ($t25) { break 1; }
$t26 = $l33 & 1;
if ($t26) { break 7; }
} while (false);
$t27 = F1070::run($l29, $l30, $l28);
$l26 = $t27;
$t28 = __loadI64($l10 + 11544);
__storeI64($l10 + 9608, $t28);
$t29 = __loadI64($l10 + 11520);
__storeI64($l10 + 9600, $t29);
$t30 = __loadI64($l10 + 11496);
__storeI64($l10 + 9592, $t30);
$t31 = __loadI64($l10 + 11472);
__storeI64($l10 + 9584, $t31);
$t32 = __loadI64($l10 + 11624);
__storeI64($l10 + 9576, $t32);
$t33 = __loadI64($l10 + 11616);
__storeI64($l10 + 9568, $t33);
$t34 = __loadI64($l10 + 11608);
__storeI64($l10 + 9560, $t34);
$t35 = __loadI64($l10 + 12824);
$l35 = $t35;
$t36 = __loadI64($l10 + 12848);
$l36 = $t36;
$t37 = __loadI64($l10 + 12800);
$l37 = $t37;
$t38 = __loadI64($l10 + 12728);
$l38 = $t38;
do {
do {
$l30 = __add64($l28, 1);
$t39 = __ltu64($l30, $l26);
if ($t39) { break 1; }
F1071::run(($l10 + 9352) & 0xFFFFFFFF, ($l10 + 9640) & 0xFFFFFFFF, ($l10 + 2880) & 0xFFFFFFFF, $l2, $l28, $l8);
$t40 = __loadI64($l10 + 5440);
$l39 = $t40;
$t41 = !__ltu64($l2, $l39);
if ($t41) { break 12; }
$t42 = __loadI32($l10 + 5432);
$l32 = $t42;
$l11 = ($l32 + $l12) & 0xFFFFFFFF;
$t43 = __loadI64((($l11 + 88) & 0xFFFFFFFF));
$l40 = $t43;
$t44 = !__ltu64($l28, $l40);
if ($t44) { break 2; }
$t45 = __loadF64($l10 + 9376);
$t46 = __loadI32((($l11 + 80) & 0xFFFFFFFF));
$l41 = $t46;
$t47 = __loadI328U((((($l41 + $l31) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF));
$l29 = $t47;
$l42 = $l27 + (($l29) ? (0.0) : $t45);
$l4 = $l6 + ($l18 + $l42);
$t48 = $l34;
if ($t48) { break 6; }
$t49 = ($l4 <= $l19);
if ($t49) { break 6; }
$t50 = __loadI32($l10 + 9384);
$t51 = __loadI64($l10 + 9392);
$t52 = __loadI64($l10 + 9400);
F476::run($t50, $t51, $t52);
F460::run($l25, ($l10 + 9560) & 0xFFFFFFFF);
F461::run($l24, $l38);
F475::run(($l10 + 12792) & 0xFFFFFFFF, $l37);
F172::run(($l10 + 12840) & 0xFFFFFFFF, $l36);
F172::run(($l10 + 12816) & 0xFFFFFFFF, $l35);
break 8;
} while (false);
__storeI64($l10 + 13736, 0);
__storeI64($l10 + 13744, 0);
__storeI64($l10 + 13752, 0);
__storeI64($l10 + 13760, 0);
F1072::run(($l10 + 9640) & 0xFFFFFFFF, ($l10 + 2880) & 0xFFFFFFFF, $l2);
do {
$l43 = __sub64($l26, $l28);
$t53 = __ltu64($l26, $l43);
if ($t53) { break 1; }
do {
$t54 = __loadI64($l10 + 5440);
$l30 = $t54;
$t55 = !__ltu64($l2, $l30);
if ($t55) { break 1; }
$l29 = 1;
$t56 = __loadI32($l10 + 5432);
$l11 = $t56;
do {
$t57 = __loadI64($l10 + 5448);
$t58 = ($t57 !== 0);
if ($t58) { break 1; }
__storeI64($l10 + 13352, 0);
__storeI64($l10 + 13344, $l30);
__storeI32($l10 + 13340, 0);
__storeI32($l10 + 13336, $l11);
F906::run(($l10 + 13336) & 0xFFFFFFFF, $l30, $l30, 2696491695);
__storeI32($l10 + 5436, 0);
$t59 = __loadI64($l10 + 13352);
__storeI64($l10 + 5448, $t59);
$t60 = __loadI64($l10 + 13344);
$l30 = $t60;
__storeI64($l10 + 5440, $l30);
$t61 = __loadI32($l10 + 13336);
$l11 = $t61;
__storeI32($l10 + 5432, $l11);
$l29 = (int)(__ltu64($l2, $l30));
} while (false);
$l11 = ($l11 + $l12) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l10 + 13856) & 0xFFFFFFFF, $l11, 80);
__storeI328($l11, 0);
do {
$t62 = ($l29 === 0);
if ($t62) { break 1; }
$l29 = ($l11 + 104) & 0xFFFFFFFF;
$t63 = __loadI64((($l11 + 112) & 0xFFFFFFFF));
$l44 = $t63;
$l32 = ($l11 + 80) & 0xFFFFFFFF;
$l31 = ($l11 + 88) & 0xFFFFFFFF;
$t64 = __loadI64((($l11 + 136) & 0xFFFFFFFF));
$l45 = $t64;
$l46 = $l45;
$t65 = __loadI32((($l11 + 128) & 0xFFFFFFFF));
$l47 = (($l45 === 0)) ? 1298624 : $t65;
$l48 = $l47;
do {
$t66 = __loadI64((($l11 + 160) & 0xFFFFFFFF));
$l30 = $t66;
$t67 = ($l30 === 0);
if ($t67) { break 1; }
$t68 = __loadI32((($l11 + 152) & 0xFFFFFFFF));
$l48 = $t68;
$l46 = $l30;
} while (false);
$t69 = __loadI32($l29);
$l41 = $t69;
$l49 = (int)(($l44 === 0));
$t70 = __loadI32($l32);
$l29 = $t70;
$t71 = __loadI64($l31);
$l39 = $t71;
$t72 = __loadI64((($l11 + 416) & 0xFFFFFFFF));
__storeI64($l10 + 13840, $t72);
$t73 = __loadI64((($l11 + 424) & 0xFFFFFFFF));
__storeI64($l10 + 13848, $t73);
$t74 = __loadI64((($l11 + 208) & 0xFFFFFFFF));
$l50 = $t74;
$t75 = __loadI64((($l11 + 352) & 0xFFFFFFFF));
$l51 = $t75;
$t76 = __loadI32((($l11 + 176) & 0xFFFFFFFF));
$l31 = $t76;
$t77 = __loadI64((($l11 + 184) & 0xFFFFFFFF));
$l52 = $t77;
$t78 = __loadI32((($l11 + 224) & 0xFFFFFFFF));
$l53 = $t78;
$t79 = __loadI64((($l11 + 232) & 0xFFFFFFFF));
$l54 = $t79;
$t80 = __loadI32((($l11 + 368) & 0xFFFFFFFF));
$l55 = $t80;
$t81 = __loadI64((($l11 + 376) & 0xFFFFFFFF));
$l56 = $t81;
$t82 = __loadI328U($l11 + 579);
$l57 = $t82;
$t83 = __loadI328U($l11 + 578);
$l58 = $t83;
$t84 = __loadI328U($l11 + 577);
$l59 = $t84;
$t85 = __loadI328U($l11 + 576);
$l60 = $t85;
$t86 = __loadF64($l11 + 528);
$l61 = $t86;
$t87 = __loadF64($l11 + 520);
$l4 = $t87;
$t88 = __loadI32($l11 + 560);
$l62 = $t88;
$t89 = __loadI32($l11 + 344);
$l63 = $t89;
$t90 = __loadI64((($l11 + 440) & 0xFFFFFFFF));
__storeI64($l10 + 13832, $t90);
$t91 = __loadI64((($l11 + 432) & 0xFFFFFFFF));
__storeI64($l10 + 13824, $t91);
$t92 = __loadI64((($l11 + 448) & 0xFFFFFFFF));
__storeI64($l10 + 13808, $t92);
$t93 = __loadI64((($l11 + 456) & 0xFFFFFFFF));
__storeI64($l10 + 13816, $t93);
$t94 = __loadI64((($l11 + 464) & 0xFFFFFFFF));
__storeI64($l10 + 13792, $t94);
$t95 = __loadI64((($l11 + 472) & 0xFFFFFFFF));
__storeI64($l10 + 13800, $t95);
$l64 = (int)(($l56 === 0));
$l65 = (int)(($l54 === 0));
$l66 = (int)(($l52 === 0));
$l67 = (int)(($l51 === 0));
$t96 = __loadI328U($l11 + 572);
$l68 = $t96;
$t97 = __loadF64($l11 + 552);
$l69 = $t97;
$t98 = __loadF64($l11 + 544);
$l42 = $t98;
$t99 = __loadF64($l11 + 536);
$l70 = $t99;
$l30 = 0;
$l71 = 0;
$l72 = 0;
$l73 = 0;
$l32 = 0;
$l40 = 0;
do {
$l74 = (int)(($l43 === 0));
$t100 = $l74;
if ($t100) { break 1; }
$t101 = F270::run($l43, 8, 2696491695);
$l40 = $t101;
$t102 = F270::run($l43, 1, 2696491695);
$l75 = $t102;
$t103 = F270::run($l43, 1, 2696491695);
$l76 = $t103;
F78::run(($l10 + 24) & 0xFFFFFFFF, 0, 0, 0, 24, $l43, 0, 2696491695);
$l72 = ($l40 & 0xFFFFFFFF);
$l73 = ($l75 & 0xFFFFFFFF);
$l71 = ($l76 & 0xFFFFFFFF);
$t104 = __loadI32($l10 + 24);
$l32 = $t104;
$t105 = __loadI64($l10 + 40);
$l40 = $t105;
} while (false);
$l77 = ($l49) ? 1298624 : $l41;
$l64 = ($l64) ? 1298624 : $l55;
$l65 = ($l65) ? 1298624 : $l53;
$l66 = ($l66) ? 1298624 : $l31;
$l63 = ($l67) ? 1298624 : $l63;
$l55 = ($l11 + 392) & 0xFFFFFFFF;
__storeI64($l10 + 13784, $l40);
__storeI64($l10 + 13776, 0);
__storeI32($l10 + 13772, 0);
__storeI32($l10 + 13768, $l32);
$l40 = __sub64($l39, $l28);
$l78 = (__ltu64($l39, $l40)) ? 0 : $l40;
$t106 = __loadI64($l10 + 12992);
$l79 = $t106;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t107 = ($l30 === $l43);
if ($t107) { break 2; }
$t108 = ($l30 === $l78);
if ($t108) { break 5; }
$l76 = __add64($l30, 1);
do {
$l40 = __add64($l30, $l28);
$l31 = ($l29 + (((($l40 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t109 = __loadI328U($l31 + 28);
$t110 = ($t109 !== 1);
if ($t110) { break 1; }
__storeI64((($l72 + (((($l30 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
$t111 = F74::run(($l10 + 13768) & 0xFFFFFFFF, 24, 2696491695);
$l11 = $t111;
__storeI64($l11 + 16, 0);
__storeI64($l11 + 8, 0);
__storeI64($l11, 0);
$l30 = $l76;
continue 2;
} while (false);
F1073::run(($l10 + 13736) & 0xFFFFFFFF, ($l10 + 9640) & 0xFFFFFFFF, $l8, $l29, $l39, $l40, $l77, $l44, $l47, $l45, $l48, $l46, $l66, $l52, $l50, $l65, $l54, $l62, $l4, $l60, $l59, 1, $l58, $l57, $l63, $l51, $l64, $l56, ($l10 + 13840) & 0xFFFFFFFF, ($l10 + 13824) & 0xFFFFFFFF, ($l10 + 13808) & 0xFFFFFFFF, ($l10 + 13792) & 0xFFFFFFFF, $l42, $l55, $l21, ($l10 + 13856) & 0xFFFFFFFF, $l40, $l68);
$l11 = ($l30 & 0xFFFFFFFF);
$t112 = __loadF64($l10 + 13760);
__storeF64((($l72 + (($l11 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $t112);
$t113 = __loadI64($l10 + 13752);
__storeI64($l10 + 13728, $t113);
$t114 = __loadI64($l10 + 13744);
__storeI64($l10 + 13720, $t114);
$t115 = __loadI64($l10 + 13736);
__storeI64($l10 + 13712, $t115);
__storeI64($l10 + 13736, 0);
__storeI64($l10 + 13744, 0);
__storeI64($l10 + 13752, 0);
do {
$t116 = __loadI32($l31 + 24);
$l41 = $t116;
$t117 = ($l41 === 4294967295);
if ($t117) { break 1; }
$l32 = 0;
do {
$t118 = __loadI64($l10 + 11064);
$t119 = !__ltu64($l41, $t118);
if ($t119) { break 1; }
$t120 = __loadI32($l10 + 11056);
$t121 = __loadI32((($t120 + (($l41 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l32 = $t121;
} while (false);
$t122 = __loadI64($l10 + 9904);
$t123 = !__ltu64($l32, $t122);
if ($t123) { break 5; }
$t124 = __loadI32($l10 + 9896);
$t125 = __loadI328U((((($t124 + (__mul32($l32, 3128))) & 0xFFFFFFFF) + 1488) & 0xFFFFFFFF));
$t126 = ($t125 !== 1);
if ($t126) { break 1; }
__storeI328((($l73 + $l11) & 0xFFFFFFFF), 1);
} while (false);
$l49 = ($l71 + $l11) & 0xFFFFFFFF;
$l53 = ($l73 + $l11) & 0xFFFFFFFF;
$l40 = __sub64($l26, $l40);
$t127 = __loadI64($l31 + 8);
$l30 = $t127;
$l11 = 25;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t128 = ($l30 === 0);
if ($t128) { break 2; }
do {
do {
$t129 = __loadI32($l31);
$l32 = ($t129 + $l11) & 0xFFFFFFFF;
$t130 = __loadI6416U((($l32 + 4294967293) & 0xFFFFFFFF));
$l75 = $t130;
$t131 = __ltu64(((__ltu64($l40, $l75)) ? $l40 : $l75), 2);
if ($t131) { break 1; }
__storeI328($l49, 1);
break 2;
} while (false);
$t132 = __loadI328U($l32);
$t133 = $t132 & 1;
if ($t133) { break 1; }
$l41 = 0;
do {
$t134 = __loadI64($l10 + 11064);
$t135 = __loadI32((($l32 + 4294967271) & 0xFFFFFFFF));
$l32 = $t135;
$t136 = !__ltu64($l32, $t134);
if ($t136) { break 1; }
$t137 = __loadI32($l10 + 11056);
$t138 = __loadI32((($t137 + (($l32 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l41 = $t138;
} while (false);
$t139 = __loadI64($l10 + 9904);
$t140 = !__ltu64($l41, $t139);
if ($t140) { break 6; }
$t141 = __loadI32($l10 + 9896);
$t142 = __loadI328U((((($t141 + (__mul32($l41, 3128))) & 0xFFFFFFFF) + 1488) & 0xFFFFFFFF));
$t143 = ($t142 !== 1);
if ($t143) { break 1; }
__storeI328($l53, 1);
} while (false);
$l30 = __add64($l30, -1);
$l11 = ($l11 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t144 = F74::run(($l10 + 13768) & 0xFFFFFFFF, 24, 2696491695);
$l11 = $t144;
$t145 = __loadI64($l10 + 13728);
__storeI64($l11 + 16, $t145);
$t146 = __loadI64($l10 + 13720);
__storeI64($l11 + 8, $t146);
$t147 = __loadI64($l10 + 13712);
__storeI64($l11, $t147);
$l30 = $l76;
continue 1;
}
} while (false);
$l52 = 0;
__storeI64($l10 + 13704, 0);
__storeI64($l10 + 13696, 0);
__storeI64($l10 + 13688, 0);
$t148 = __loadI32($l10 + 13768);
$l48 = $t148;
$t149 = __loadI64($l10 + 13776);
$l56 = $t149;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l76 = $l52;
$t150 = ($l43 === $l76);
if ($t150) { break 2; }
$t151 = ($l76 === $l78);
if ($t151) { break 4; }
$l52 = __add64($l76, 1);
$l31 = ($l29 + (((((__add64($l76, $l28)) & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t152 = __loadI328U($l31 + 28);
$t153 = $t152;
if ($t153) { continue 1; }
$l40 = __sub64($l43, $l76);
$l32 = 24;
$l49 = ($l48 + (__mul32((($l76 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t154 = __loadI64($l31 + 8);
$l51 = $t154;
$l30 = 0;
$l11 = 22;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t155 = ($l51 === $l30);
if ($t155) { continue 2; }
do {
$t156 = __loadI32($l31);
$t157 = __loadI6416U((($t156 + $l11) & 0xFFFFFFFF));
$l75 = $t157;
$l75 = (__ltu64($l40, $l75)) ? $l40 : $l75;
$t158 = __ltu64($l75, 2);
if ($t158) { break 1; }
$t159 = !__ltu64($l76, $l56);
if ($t159) { break 5; }
$t160 = __loadI64($l49 + 8);
$t161 = !__ltu64($l30, $t160);
if ($t161) { break 1; }
$t162 = __loadI32($l49);
$t163 = __loadF64((($t162 + $l32) & 0xFFFFFFFF));
$l4 = $t163;
$t164 = F68::run(($l10 + 13688) & 0xFFFFFFFF, 32, 2696491695);
$l41 = $t164;
__storeF64($l41 + 24, $l4);
__storeI64($l41 + 16, $l75);
__storeI64($l41 + 8, __add64($l75, $l76));
__storeI64($l41, $l76);
} while (false);
$l30 = __add64($l30, 1);
$l11 = ($l11 + 28) & 0xFFFFFFFF;
$l32 = ($l32 + 104) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
$l30 = 1;
$t165 = __loadI64($l10 + 13696);
$l80 = $t165;
$l54 = (__ltu64(1, $l80)) ? $l80 : 1;
$l41 = 0;
$t166 = __loadI32($l10 + 13688);
$l31 = $t166;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t167 = ($l30 !== $l54);
if ($t167) { break 1; }
$l41 = ($l71 + 1) & 0xFFFFFFFF;
$l49 = ($l72 + 8) & 0xFFFFFFFF;
$l46 = 0;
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
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t168 = ($l46 === $l80);
if ($t168) { break 1; }
$l11 = ($l31 + (((($l46 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t169 = __loadI64($l11);
$l54 = $t169;
$t170 = __loadI64($l11 + 8);
$l52 = $t170;
$l76 = (__ltu64($l52, $l54)) ? $l54 : $l52;
$l46 = __add64($l46, 1);
$t171 = __loadF64($l11 + 24);
$l42 = $t171;
$l4 = 0.0;
$l51 = 0;
$l75 = $l54;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l30 = $l75;
$t172 = ($l76 === $l30);
if ($t172) { break 7; }
$l40 = __add64($l28, $l30);
$t173 = __ltu64($l40, $l28);
if ($t173) { break 5; }
$t174 = !__ltu64($l40, $l39);
if ($t174) { break 4; }
$l75 = __add64($l30, 1);
$t175 = __loadI328U((((($l29 + (((($l40 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF));
$t176 = $t175;
if ($t176) { continue 1; }
$t177 = !__ltu64($l30, $l43);
if ($t177) { break 3; }
$l51 = __add64($l51, 1);
$t178 = __loadF64((($l72 + (((($l30 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $l4 + $t178;
continue 1;
}
} while (false);
do {
$t179 = __loadI64($l10 + 13704);
$t180 = ($t179 === 0);
if ($t180) { break 1; }
F85::run($l31);
} while (false);
$l52 = 0;
$l11 = 0;
$l30 = 0;
do {
$t181 = $l74;
if ($t181) { break 1; }
F85::run($l71);
F85::run($l73);
F78::run($l10, 0, 0, 0, 104, $l43, 0, 2696491695);
$t182 = __loadI32($l10);
$l11 = $t182;
$t183 = __loadI64($l10 + 16);
$l30 = $t183;
} while (false);
__storeI64($l10 + 13680, $l30);
__storeI64($l10 + 13672, 0);
__storeI32($l10 + 13668, 0);
__storeI32($l10 + 13664, $l11);
$l73 = ($l29 + 28) & 0xFFFFFFFF;
$t184 = __loadI64($l10 + 13784);
$l81 = $t184;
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
$t185 = ($l52 === $l56);
if ($t185) { break 1; }
$t186 = ($l52 !== $l78);
if ($t186) { break 2; }
F48::run(1348245847, 808);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t187 = $l74;
if ($t187) { break 1; }
F85::run($l72);
} while (false);
$t188 = __loadI64(0 + 1298392);
$l30 = $t188;
$l40 = $l30 & 4294967295;
__storeI64(0 + 1298392, ((($l40 === 4294967295)) ? 4294967295 : (__add64($l40, 1))) | ($l30 & -4294967296));
F1074::run($l48, ($l48) ? ((($l81 === 0)) ? $l56 : 0) : $l56, $l81);
__storeI6432(0 + 1298392, $l30);
$t189 = __loadI64($l10 + 5440);
$l39 = $t189;
$t190 = !__ltu64($l2, $l39);
if ($t190) { break 7; }
$t191 = __loadI32($l10 + 5432);
$l11 = $t191;
$l32 = 0;
do {
$t192 = __loadI64($l10 + 5448);
$t193 = ($t192 !== 0);
if ($t193) { break 1; }
__storeI64($l10 + 13352, 0);
__storeI64($l10 + 13344, $l39);
__storeI32($l10 + 13340, 0);
__storeI32($l10 + 13336, $l11);
F906::run(($l10 + 13336) & 0xFFFFFFFF, $l39, $l39, 2696491695);
__storeI32($l10 + 5436, 0);
$t194 = __loadI64($l10 + 13352);
$l30 = $t194;
__storeI64($l10 + 5448, $l30);
$t195 = __loadI64($l10 + 13344);
$l39 = $t195;
__storeI64($l10 + 5440, $l39);
$t196 = __loadI32($l10 + 13336);
$l11 = $t196;
__storeI32($l10 + 5432, $l11);
$l32 = (int)(($l30 === 0));
} while (false);
do {
$l29 = ($l11 + $l12) & 0xFFFFFFFF;
$t197 = __loadI328U($l29);
$t198 = ($t197 !== 1);
if ($t198) { break 1; }
F900::run($l29);
} while (false);
__copy($__bloodpdfEngineM, $l29, ($l10 + 13856) & 0xFFFFFFFF, 80);
$t199 = __loadI64((($l29 + 480) & 0xFFFFFFFF));
$t200 = __ltu64($t199, $l26);
if ($t200) { break 2; }
F1075::run($l22, $l79);
break 14;
} while (false);
$t201 = ($l52 === $l43);
if ($t201) { break 2; }
$l31 = ($l52 & 0xFFFFFFFF);
$l11 = ($l48 + (__mul32($l31, 24))) & 0xFFFFFFFF;
$l53 = 0;
do {
$l82 = __add64($l52, $l28);
$l41 = ($l29 + (((($l82 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t202 = __loadI32($l41 + 24);
$l32 = $t202;
$t203 = ($l32 === 4294967295);
if ($t203) { break 1; }
$t204 = __loadI64($l10 + 11064);
$t205 = !__ltu64($l32, $t204);
if ($t205) { break 1; }
$t206 = __loadI32($l10 + 11056);
$t207 = __loadI32((($t206 + (($l32 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l53 = $t207;
} while (false);
$l83 = __add64($l52, 1);
$t208 = __loadI64($l11 + 16);
$l46 = $t208;
$t209 = __loadI64($l11 + 8);
$l76 = $t209;
$t210 = __loadI32($l11);
$l49 = $t210;
do {
$t211 = __loadI328U($l41 + 28);
$t212 = ($t211 !== 1);
if ($t212) { break 1; }
F154::run($l49, $l76, $l46);
__storeI64($l10 + 13456, 0);
__storeI64($l10 + 13448, 0);
__storeI64($l10 + 13440, 0);
__storeI64($l10 + 13520, 0);
__storeF64($l10 + 13512, $l70);
__storeI64($l10 + 13504, 0);
__storeF64($l10 + 13496, $l69);
F145::run(($l10 + 13336) & 0xFFFFFFFF, 10, ($l10 + 13496) & 0xFFFFFFFF, $l53, 0, 0, 0, ($l10 + 13440) & 0xFFFFFFFF);
F114::run(($l10 + 13664) & 0xFFFFFFFF, ($l10 + 13336) & 0xFFFFFFFF);
$l52 = $l83;
continue 10;
} while (false);
$t213 = __loadI32($l11 + 4);
$l71 = $t213;
$t214 = __loadF64((($l72 + (($l31 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l42 = $t214;
$l40 = 0;
$l54 = $l76;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l75 = (__ltu64($l40, $l54)) ? $l54 : $l40;
$l11 = ($l40 & 0xFFFFFFFF);
$l32 = ($l11 + 4294967295) & 0xFFFFFFFF;
$l11 = ((($l49 + (__mul32($l11, 104))) & 0xFFFFFFFF) + 103) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l30 = $l40;
$t215 = ($l76 === $l30);
if ($t215) { break 2; }
$t216 = ($l75 === $l30);
if ($t216) { break 6; }
$l32 = ($l32 + 1) & 0xFFFFFFFF;
$l40 = __add64($l30, 1);
$t217 = __loadI328U($l11);
$l31 = $t217;
$l11 = ($l11 + 104) & 0xFFFFFFFF;
$t218 = $l31 & 4;
if ($t218) { continue 1; }
break;
}
$t219 = __loadI64($l41 + 8);
$t220 = !__ltu64($l30, $t219);
if ($t220) { break 6; }
$t221 = __loadI32($l41);
$l11 = ($t221 + (__mul32($l32, 28))) & 0xFFFFFFFF;
$t222 = __loadI64($l11 + 16);
__storeI64($l10 + 13648, $t222);
$t223 = __loadI64($l11);
__storeI64($l10 + 13632, $t223);
$t224 = __loadI64($l11 + 8);
__storeI64($l10 + 13640, $t224);
$t225 = __loadI32($l11 + 24);
__storeI32($l10 + 13656, $t225);
$t226 = __loadI6416U($l10 + 13654);
$l30 = __add64($l52, $t226);
$l50 = (__ltu64($l43, $l30)) ? $l43 : $l30;
$l80 = 0;
$l4 = 0.0;
$l75 = $l52;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l51 = (__ltu64($l50, $l75)) ? $l75 : $l50;
$l11 = ($l73 + (((((__add64($l28, $l75)) & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l30 = $l75;
$t227 = ($l51 === $l30);
if ($t227) { break 2; }
$t228 = !__ltu64((__add64($l28, $l30)), $l39);
if ($t228) { break 10; }
$l75 = __add64($l30, 1);
$t229 = __loadI328U($l11);
$l31 = $t229;
$l11 = ($l11 + 32) & 0xFFFFFFFF;
$t230 = $l31;
if ($t230) { continue 1; }
break;
}
$l80 = __add64($l80, 1);
$t231 = __loadF64((($l72 + (((($l30 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $l4 + $t231;
continue 2;
} while (false);
break;
}
$l4 = (__ltu64(1, $l80)) ? ($l4 + ($l61 * (__u64tof((__add64($l80, -1)))))) : $l4;
do {
$t232 = ($l46 !== 0);
if ($t232) { break 1; }
__storeI64($l10 + 13352, 0);
__storeI64($l10 + 13344, $l54);
$l71 = 0;
__storeI32($l10 + 13340, 0);
__storeI32($l10 + 13336, $l49);
F477::run(($l10 + 13336) & 0xFFFFFFFF, $l54, $l54, 2696491695);
$t233 = __loadI64($l10 + 13352);
$l46 = $t233;
$t234 = __loadI64($l10 + 13344);
$l54 = $t234;
$t235 = __loadI32($l10 + 13336);
$l49 = $t235;
} while (false);
F1076::run(($l10 + 9640) & 0xFFFFFFFF, $l8, ($l49 + (__mul32($l32, 104))) & 0xFFFFFFFF, ($l10 + 13632) & 0xFFFFFFFF, $l45, $l77, $l44, $l59, $l4, 0.0);
continue 2;
} while (false);
break;
}
__storeI64($l10 + 13328, $l46);
__storeI64($l10 + 13320, $l54);
__storeI32($l10 + 13316, $l71);
__storeI32($l10 + 13312, $l49);
__storeF64($l10 + 13488, $l42);
__storeF64($l10 + 13480, $l70);
__storeI64($l10 + 13472, 0);
__storeF64($l10 + 13464, $l69);
F145::run(($l10 + 13528) & 0xFFFFFFFF, 10, ($l10 + 13464) & 0xFFFFFFFF, $l53, 0, 0, 0, ($l10 + 13312) & 0xFFFFFFFF);
$t236 = F147::run(($l10 + 13528) & 0xFFFFFFFF, $l24);
$l30 = $t236;
$t237 = __loadI328U($l10 + 13856);
$t238 = $t237;
if ($t238) { break 7; }
break 8;
} while (false);
do {
$t239 = ($l32 === 0);
if ($t239) { break 1; }
__storeI64($l10 + 13352, 0);
__storeI64($l10 + 13344, $l39);
__storeI32($l10 + 13340, 0);
__storeI32($l10 + 13336, $l11);
F906::run(($l10 + 13336) & 0xFFFFFFFF, $l39, $l39, 2696491695);
__storeI32($l10 + 5436, 0);
$t240 = __loadI64($l10 + 13352);
__storeI64($l10 + 5448, $t240);
$t241 = __loadI64($l10 + 13344);
__storeI64($l10 + 5440, $t241);
$t242 = __loadI32($l10 + 13336);
$l11 = $t242;
__storeI32($l10 + 5432, $l11);
} while (false);
__storeI64((((($l11 + $l12) & 0xFFFFFFFF) + 480) & 0xFFFFFFFF), $l26);
$t243 = __loadI32($l10 + 5432);
$l11 = $t243;
$t244 = __loadI64($l10 + 5440);
$l39 = $t244;
break 12;
} while (false);
F48::run(1348245847, 812);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 861);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 870);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 892);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 1009);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1077::run($l23, $l20, $l82, $l77, $l44, $l47, $l45, $l59);
__storeI328($l10 + 5680, 1);
do {
$t245 = __loadI64($l10 + 12728);
$l40 = $t245;
$t246 = __ltu64($l30, $l40);
if ($t246) { break 1; }
F48::run(1348245847, 961);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t247 = __loadI32($l10 + 12720);
$l11 = $t247;
do {
$t248 = __loadI64($l10 + 12736);
$t249 = ($t248 !== 0);
if ($t249) { break 1; }
__storeI64($l10 + 13352, 0);
__storeI64($l10 + 13344, $l40);
__storeI32($l10 + 13340, 0);
__storeI32($l10 + 13336, $l11);
F148::run(($l10 + 13336) & 0xFFFFFFFF, $l40, $l40, 2696491695);
__storeI32($l10 + 12724, 0);
$t250 = __loadI64($l10 + 13352);
__storeI64($l10 + 12736, $t250);
$t251 = __loadI64($l10 + 13344);
__storeI64($l10 + 12728, $t251);
$t252 = __loadI32($l10 + 13336);
$l11 = $t252;
__storeI32($l10 + 12720, $l11);
} while (false);
do {
$l11 = ($l11 + (__mul32((($l30 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$t253 = __loadI328U($l11);
$t254 = ($t253 !== 1);
if ($t254) { break 1; }
F707::run($l11);
} while (false);
__copy($__bloodpdfEngineM, $l11, ($l10 + 5680) & 0xFFFFFFFF, 112);
} while (false);
do {
$t255 = __loadI32($l41 + 24);
$l11 = $t255;
$t256 = ($l11 === 4294967295);
if ($t256) { break 1; }
F815::run(($l10 + 9640) & 0xFFFFFFFF, ($l10 + 13528) & 0xFFFFFFFF, $l11, $l55);
F908::run(($l10 + 9640) & 0xFFFFFFFF, $l8, ($l10 + 13528) & 0xFFFFFFFF);
} while (false);
do {
$t257 = __loadI64($l10 + 5440);
$t258 = !__ltu64($l2, $t257);
if ($t258) { break 1; }
$t259 = __loadI32($l10 + 5432);
$l11 = ($t259 + $l12) & 0xFFFFFFFF;
$t260 = __loadI32((($l11 + 320) & 0xFFFFFFFF));
$t261 = __loadI64((($l11 + 328) & 0xFFFFFFFF));
$l30 = $t261;
F1078::run(($l10 + 9640) & 0xFFFFFFFF, ($l10 + 13528) & 0xFFFFFFFF, (($l30 === 0)) ? 1298624 : $t260, $l30);
F114::run(($l10 + 13664) & 0xFFFFFFFF, ($l10 + 13528) & 0xFFFFFFFF);
$l52 = $l83;
continue 2;
} while (false);
break;
}
F48::run(1348245847, 995);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 521);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 510);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1348245847, 513);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t262 = __loadI32($l10 + 13664);
$l31 = $t262;
$l41 = ($l31 + 24) & 0xFFFFFFFF;
$l32 = ($l11 + $l12) & 0xFFFFFFFF;
$t263 = __loadI64($l10 + 13672);
$l40 = $t263;
$l72 = ((($l31 + (__mul32((($l40 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 4294967276) & 0xFFFFFFFF;
$t264 = __loadI64($l10 + 13680);
$l75 = $t264;
$l4 = 0.0;
$l49 = 0;
$l30 = 0;
$t265 = __loadI32($l10 + 9904);
$l53 = $t265;
$t266 = __loadI32($l10 + 9896);
$l48 = $t266;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = ($l41 + (__mul32((($l30 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$l29 = (((((__add64($l28, $l30)) & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF) | 28;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t267 = ($l40 === $l30);
if ($t267) { break 2; }
$t268 = !__ltu64($l2, $l39);
if ($t268) { break 4; }
$t269 = __loadI64((($l32 + 88) & 0xFFFFFFFF));
$t270 = !__ltu64((__add64($l28, $l30)), $t269);
if ($t270) { break 5; }
$l30 = __add64($l30, 1);
$t271 = __loadF64($l11);
$t272 = __loadI32((($l32 + 80) & 0xFFFFFFFF));
$t273 = __loadI328U((($t272 + $l29) & 0xFFFFFFFF));
$l4 = ($t273 & 1) ? $l4 : (((__ltu64($l30, $l40)) ? $l5 : (0.0)) + ($l4 + $t271));
$l11 = ($l11 + 104) & 0xFFFFFFFF;
$l29 = ($l29 + 32) & 0xFFFFFFFF;
$t274 = ($l40 !== $l30);
if ($t274) { continue 1; }
break;
}
$t275 = __loadI32($l72);
$l11 = $t275;
$t276 = ($l11 >= $l53);
if ($t276) { break 5; }
$t277 = __loadI328U((((($l48 + (__mul32($l11, 3128))) & 0xFFFFFFFF) + 3083) & 0xFFFFFFFF));
$l49 = $t277;
$l30 = $l40;
continue 2;
} while (false);
break;
}
$l42 = $l27 + $l4;
$l4 = $l6 + ($l18 + $l42);
$l28 = $l40;
$l11 = $l31;
do {
$t278 = $l34;
if ($t278) { break 1; }
$l28 = $l40;
$l11 = $l31;
$t279 = ($l4 <= $l19);
if ($t279) { break 1; }
F154::run($l31, $l40, $l75);
F460::run($l25, ($l10 + 9560) & 0xFFFFFFFF);
F461::run($l24, $l38);
F475::run(($l10 + 12792) & 0xFFFFFFFF, $l37);
F172::run(($l10 + 12840) & 0xFFFFFFFF, $l36);
F172::run(($l10 + 12816) & 0xFFFFFFFF, $l35);
break 43;
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t280 = ($l28 === 0);
if ($t280) { break 2; }
__copy($__bloodpdfEngineM, ($l10 + 9456) & 0xFFFFFFFF, $l11, 104);
$l28 = __add64($l28, -1);
$l11 = ($l11 + 104) & 0xFFFFFFFF;
F114::run(($l10 + 9616) & 0xFFFFFFFF, ($l10 + 9456) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t281 = __loadI64(0 + 1298392);
$l28 = $t281;
$l30 = $l28 & 4294967295;
__storeI64(0 + 1298392, ((($l30 === 4294967295)) ? 4294967295 : (__add64($l30, 1))) | ($l28 & -4294967296));
F154::run($l31, ($l31) ? ((($l75 === 0)) ? $l40 : 0) : $l40, $l75);
__storeI6432(0 + 1298392, $l28);
do {
$l11 = $l49 & 255;
$t282 = ($l11 > 6);
if ($t282) { break 1; }
$t283 = ((1 << ($l11 & 31)) & 0xFFFFFFFF) & 122;
if ($t283) { break 43; }
} while (false);
$l28 = __sub64($l26, $l3);
$t284 = __ltu64($l26, $l28);
if ($t284) { break 4; }
$l27 = $l5 + $l42;
$t285 = (($l7 & 1) === 0);
if ($t285) { continue 41; }
$t286 = ($l3 !== (__sub64($l26, $l28)));
if ($t286) { continue 41; }
$t287 = ((($l33 | (((int)(($l4 <= $l19))) ^ 1)) & 1) === 0);
if ($t287) { continue 41; }
break 42;
} while (false);
F48::run(1962942682, 149);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1962942682, 149);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1962942682, 187);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1962942682, 297);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t288 = !__ltu64($l54, $l52);
if ($t288) { continue 1; }
$l4 = (__ltu64(1, $l51)) ? ($l4 + ($l61 * (__u64tof((__add64($l51, -1)))))) : $l4;
$t289 = ($l42 <= ($l4 + (0.001)));
if ($t289) { continue 1; }
$l42 = $l42 - $l4;
$l50 = 0;
$l75 = __add64($l54, 1);
$l51 = $l75;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l30 = $l51;
$t290 = ($l52 === $l30);
if ($t290) { break 2; }
$l40 = __add64($l28, $l30);
$t291 = __ltu64($l40, $l28);
if ($t291) { break 3; }
$t292 = !__ltu64($l40, $l39);
if ($t292) { break 5; }
$l51 = __add64($l30, 1);
$t293 = __loadI328U((((($l29 + (((($l40 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF));
$t294 = $t293;
if ($t294) { continue 1; }
$t295 = !__ltu64($l30, $l43);
if ($t295) { break 6; }
$t296 = __loadI648U((($l71 + (($l30 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l50 = __add64($l50, $t296);
continue 1;
}
} while (false);
do {
do {
$t297 = ($l50 !== 0);
if ($t297) { break 1; }
$l84 = 0.0;
$l30 = $l54;
$l85 = 0.0;
break 2;
} while (false);
$l32 = ($l54 & 0xFFFFFFFF);
$l11 = ($l41 + $l32) & 0xFFFFFFFF;
$l4 = __fdiv($l42, (__u64tof($l50)));
$l32 = ($l49 + (($l32 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t298 = ($l52 === $l75);
if ($t298) { continue 4; }
$l30 = __add64($l28, $l75);
$t299 = __ltu64($l30, $l28);
if ($t299) { break 7; }
$t300 = !__ltu64($l30, $l39);
if ($t300) { break 8; }
do {
$t301 = __loadI328U((((($l29 + (((($l30 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF));
$t302 = $t301;
if ($t302) { break 1; }
$t303 = !__ltu64($l75, $l43);
if ($t303) { break 10; }
$t304 = __loadI328U($l11);
$t305 = ($t304 !== 1);
if ($t305) { break 1; }
$t306 = __loadF64($l32);
__storeF64($l32, $l4 + $t306);
} while (false);
$l75 = __add64($l75, 1);
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$l32 = ($l32 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l32 = ($l30 & 0xFFFFFFFF);
$l11 = ($l72 + (($l32 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t307 = ($l76 === $l30);
if ($t307) { break 2; }
$l40 = __add64($l28, $l30);
$t308 = __ltu64($l40, $l28);
if ($t308) { break 11; }
$t309 = !__ltu64($l40, $l39);
if ($t309) { break 12; }
$l75 = __add64($l30, 1);
do {
do {
$t310 = __loadI328U((((($l29 + (((($l40 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF));
$t311 = $t310;
if ($t311) { break 1; }
$t312 = !__ltu64($l30, $l43);
if ($t312) { break 15; }
$t313 = __loadF64($l11);
$l4 = $t313;
$t314 = ($l4 > (0.001));
if ($t314) { break 2; }
} while (false);
$l11 = ($l11 + 8) & 0xFFFFFFFF;
$l32 = ($l32 + 1) & 0xFFFFFFFF;
$l30 = $l75;
continue 2;
} while (false);
break;
}
$t315 = __loadI328U((($l73 + $l32) & 0xFFFFFFFF));
$l85 = ($t315) ? $l85 : ($l85 + $l4);
$l84 = $l84 + $l4;
$l30 = $l75;
continue 2;
} while (false);
break;
}
do {
$t316 = (((int)(($l85 > (0.001)))) === 0);
if ($t316) { break 1; }
$l32 = ($l54 & 0xFFFFFFFF);
$l11 = ($l73 + $l32) & 0xFFFFFFFF;
$l32 = ($l72 + (($l32 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t317 = ($l76 === $l54);
if ($t317) { continue 4; }
$l30 = __add64($l28, $l54);
$t318 = __ltu64($l30, $l28);
if ($t318) { break 13; }
$t319 = !__ltu64($l30, $l39);
if ($t319) { break 14; }
do {
$t320 = __loadI328U((((($l29 + (((($l30 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF));
$t321 = $t320;
if ($t321) { break 1; }
$t322 = !__ltu64($l54, $l43);
if ($t322) { break 16; }
$t323 = __loadI328U($l11);
$t324 = $t323;
if ($t324) { break 1; }
$t325 = __loadF64($l32);
$l4 = $t325;
$t326 = (((int)(($l4 > (0.001)))) === 0);
if ($t326) { break 1; }
__storeF64($l32, $l4 + ($l42 * (__fdiv($l4, $l85))));
} while (false);
$l54 = __add64($l54, 1);
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$l32 = ($l32 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t327 = ($l84 <= (0.001));
if ($t327) { break 1; }
$l11 = ($l72 + (((($l54 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t328 = ($l76 === $l54);
if ($t328) { continue 4; }
$l30 = __add64($l28, $l54);
$t329 = __ltu64($l30, $l28);
if ($t329) { break 21; }
$t330 = !__ltu64($l30, $l39);
if ($t330) { break 22; }
do {
$t331 = __loadI328U((((($l29 + (((($l30 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF));
$t332 = $t331;
if ($t332) { break 1; }
$t333 = !__ltu64($l54, $l43);
if ($t333) { break 24; }
$t334 = __loadF64($l11);
$l4 = $t334;
$t335 = (((int)(($l4 > (0.001)))) === 0);
if ($t335) { break 1; }
__storeF64($l11, $l4 + ($l42 * (__fdiv($l4, $l84))));
} while (false);
$l54 = __add64($l54, 1);
$l11 = ($l11 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l52 = __add64($l52, -1);
$t336 = __ltu64($l54, $l52);
if ($t336) { break 1; }
$l30 = __add64($l28, $l54);
$l11 = (int)(__ltu64($l30, $l28));
break 3;
} while (false);
$l30 = __add64($l28, $l52);
$t337 = __ltu64($l30, $l28);
if ($t337) { break 16; }
$t338 = !__ltu64($l30, $l39);
if ($t338) { break 17; }
$t339 = __loadI328U((((($l29 + (((($l30 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF));
$t340 = $t339;
if ($t340) { continue 1; }
break;
}
$l11 = (int)(__ltu64($l30, $l28));
$l54 = $l52;
} while (false);
$t341 = $l11 & 1;
if ($t341) { break 16; }
$t342 = !__ltu64($l30, $l39);
if ($t342) { break 17; }
$t343 = __loadI328U((((($l29 + (((($l30 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF));
$t344 = $t343;
if ($t344) { continue 2; }
$t345 = !__ltu64($l54, $l43);
if ($t345) { break 18; }
$l11 = ($l72 + (((($l54 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t346 = __loadF64($l11);
__storeF64($l11, $l42 + $t346);
continue 2;
} while (false);
break;
}
F45::run(1348245847, 575);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 572);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 578);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1348245847, 608);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 605);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 611);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1348245847, 639);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 636);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 646);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1348245847, 686);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 683);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 690);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1348245847, 732);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 729);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1348245847, 749);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 746);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 757);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1348245847, 771);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 768);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 775);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l51 = __add64($l30, 1);
$l11 = ($l31 + (((($l30 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t347 = __loadF64($l11 + 24);
$l4 = $t347;
$t348 = __loadI64($l11 + 16);
$l76 = $t348;
$t349 = __loadI64($l11 + 8);
$l40 = $t349;
$t350 = __loadI64($l11);
$l52 = $t350;
$l32 = $l41;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t351 = (((int)(($l30 === 0))) === 0);
if ($t351) { break 1; }
$l30 = 0;
break 3;
} while (false);
do {
$l11 = ($l31 + $l32) & 0xFFFFFFFF;
$t352 = __loadI64((($l11 + 8) & 0xFFFFFFFF));
$l75 = $t352;
$t353 = __ltu64($l40, $l75);
if ($t353) { break 1; }
$t354 = ($l75 !== $l40);
if ($t354) { break 3; }
$t355 = __loadI64((($l11 + 16) & 0xFFFFFFFF));
$t356 = !__ltu64($l76, $t355);
if ($t356) { break 3; }
} while (false);
$t357 = __loadI64($l11);
__storeI64((($l11 + 32) & 0xFFFFFFFF), $t357);
$t358 = __loadI64($l11 + 8);
__storeI64((($l11 + 40) & 0xFFFFFFFF), $t358);
$t359 = __loadI64($l11 + 16);
__storeI64((($l11 + 48) & 0xFFFFFFFF), $t359);
$t360 = __loadI64($l11 + 24);
__storeI64((($l11 + 56) & 0xFFFFFFFF), $t360);
$l30 = __add64($l30, -1);
$l32 = ($l32 + 4294967264) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l11 = ($l31 + (((($l30 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeF64($l11 + 24, $l4);
__storeI64($l11 + 16, $l76);
__storeI64($l11 + 8, $l40);
__storeI64($l11, $l52);
$l41 = ($l41 + 32) & 0xFFFFFFFF;
$l30 = $l51;
continue 1;
}
} while (false);
F48::run(1348245847, 403);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 367);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 333);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 277);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 215);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1348245847, 15);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1348245847, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1962942682, 316);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1962942682, 51);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1962942682, 42);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1962942682, 42);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t361 = __ltu64($l28, 2);
if ($t361) { break 1; }
$t362 = __loadI328U((($l11 + 573) & 0xFFFFFFFF));
$t363 = $t362;
if ($t363) { break 1; }
do {
$t364 = __loadI64($l10 + 5448);
$t365 = ($t364 !== 0);
if ($t365) { break 1; }
__storeI64($l10 + 5696, 0);
__storeI64($l10 + 5688, $l39);
__storeI32($l10 + 5684, 0);
__storeI32($l10 + 5680, $l32);
F906::run(($l10 + 5680) & 0xFFFFFFFF, $l39, $l39, 3925885365);
__storeI32($l10 + 5436, 0);
$t366 = __loadI64($l10 + 5696);
__storeI64($l10 + 5448, $t366);
$t367 = __loadI64($l10 + 5688);
__storeI64($l10 + 5440, $t367);
$t368 = __loadI32($l10 + 5680);
$l32 = $t368;
__storeI32($l10 + 5432, $l32);
$l11 = ($l32 + $l12) & 0xFFFFFFFF;
$t369 = __loadI64((($l11 + 88) & 0xFFFFFFFF));
$l40 = $t369;
$t370 = __loadI32((($l11 + 80) & 0xFFFFFFFF));
$l41 = $t370;
} while (false);
$l39 = __add64($l28, -2);
$t371 = !__ltu64($l39, $l40);
if ($t371) { break 4; }
do {
$l11 = ($l32 + $l12) & 0xFFFFFFFF;
$l32 = ($l11 + 96) & 0xFFFFFFFF;
$t372 = __loadI64($l32);
$t373 = ($t372 !== 0);
if ($t373) { break 1; }
__storeI64($l10 + 5696, 0);
__storeI64($l10 + 5688, $l40);
__storeI32($l10 + 5684, 0);
__storeI32($l10 + 5680, $l41);
F1079::run(($l10 + 5680) & 0xFFFFFFFF, $l40, $l40, 3925885365);
$t374 = __loadI32($l10 + 5680);
$l41 = $t374;
$t375 = __loadI64($l10 + 5688);
$l40 = $t375;
$t376 = __loadI64($l10 + 5696);
__storeI64($l32, $t376);
__storeI64((($l11 + 88) & 0xFFFFFFFF), $l40);
__storeI32((($l11 + 84) & 0xFFFFFFFF), 0);
__storeI32((($l11 + 80) & 0xFFFFFFFF), $l41);
} while (false);
do {
$l11 = ($l41 + (((($l39 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t377 = __loadI64($l11 + 16);
$t378 = ($t377 === 0);
if ($t378) { break 1; }
$t379 = __loadI6432U($l11);
F85::run($t379);
} while (false);
__storeI64($l11 + 16, 0);
__storeI64($l11 + 8, 0);
__storeI64($l11, 0);
$t380 = __loadI32($l10 + 5432);
__storeI64((((($t380 + $l12) & 0xFFFFFFFF) + 488) & 0xFFFFFFFF), __add64($l28, -1));
} while (false);
$t381 = __loadI64($l10 + 9904);
$t382 = __loadI32($l10 + 9436);
$l11 = $t382;
$t383 = !__ltu64($l11, $t381);
if ($t383) { break 4; }
do {
do {
$t384 = __loadI32($l10 + 9896);
$t385 = __loadI328U((((($t384 + (__mul32($l11, 3128))) & 0xFFFFFFFF) + 3083) & 0xFFFFFFFF));
$l11 = $t385;
$t386 = ($l11 > 5);
if ($t386) { break 1; }
$t387 = ((1 << ($l11 & 31)) & 0xFFFFFFFF) & 58;
if ($t387) { break 2; }
} while (false);
F114::run(($l10 + 9616) & 0xFFFFFFFF, ($l10 + 9352) & 0xFFFFFFFF);
$t388 = ($l11 === 6);
if ($t388) { break 3; }
$l27 = ($l29) ? $l27 : ($l5 + $l42);
$l26 = $l30;
$t389 = (($l7 & 1) === 0);
if ($t389) { continue 2; }
$l26 = $l30;
$t390 = ($l28 !== $l3);
if ($t390) { continue 2; }
$l26 = $l30;
$t391 = ((($l33 | (((int)(($l4 <= $l19))) ^ 1)) & 1) === 0);
if ($t391) { continue 2; }
break 3;
} while (false);
break;
}
F114::run(($l10 + 9616) & 0xFFFFFFFF, ($l10 + 9352) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l10 + 5680) & 0xFFFFFFFF, ($l10 + 9640) & 0xFFFFFFFF, 3672);
F695::run(($l10 + 5680) & 0xFFFFFFFF, ($l10 + 2880) & 0xFFFFFFFF, $l14, $l15, $l16, $l17, $l9, $l8);
$t392 = __loadI64($l10 + 9632);
__storeI64($l0 + 16, $t392);
$t393 = __loadI64($l10 + 9624);
__storeI64($l0 + 8, $t393);
$t394 = __loadI64($l10 + 9616);
__storeI64($l0, $t394);
$t395 = __loadI328U($l1);
$l11 = $t395;
__copy($__bloodpdfEngineM, ($l10 + 80) & 0xFFFFFFFF, ($l10 + 2880) & 0xFFFFFFFF, 2800);
$t396 = ($l11 === 1);
if ($t396) { break 5; }
break 6;
} while (false);
F48::run(1962942682, 392);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1962942682, 415);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1962942682, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1962942682, 316);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F430::run($l1);
} while (false);
__storeI328($l1, 1);
__copy($__bloodpdfEngineM, ($l1 + 1) & 0xFFFFFFFF, ($l10 + 73) & 0xFFFFFFFF, 2807);
} while (false);
$__bloodpdfEngineG0 = ($l10 + 13936) & 0xFFFFFFFF;
}
}
