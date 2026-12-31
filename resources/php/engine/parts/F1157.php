<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1157 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22, $l23) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l24 = ($__bloodpdfEngineG0 - 864) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l24;
__fill($__bloodpdfEngineM, ($l24 + 384) & 0xFFFFFFFF, 0, 151);
$t0 = __loadI32($l1 + 144);
$l25 = $t0;
__storeI32($l24 + 528, $l25);
$t1 = __loadI328U($l1 + 148);
$t2 = __loadI328U($l1 + 149);
__storeI328($l24 + 532, $t1 & ($t2 ^ 1));
do {
$l26 = __sub64($l6, $l5);
$t3 = __ltu64($l6, $l26);
if ($t3) { break 1; }
do {
$l26 = __add64($l26, 1);
$t4 = ($l26 === 0);
if ($t4) { break 1; }
F19::run(($l24 + 64) & 0xFFFFFFFF, $l26, 0, 48, 0);
do {
$t5 = __loadI64($l24 + 72);
$t6 = (((int)(($t5 === 0))) === 0);
if ($t6) { break 1; }
do {
$t7 = __loadI64($l24 + 64);
$l26 = $t7;
$l27 = __add64($l26, 64);
$t8 = __ltu64($l27, $l26);
if ($t8) { break 1; }
F520::run(($l24 + 352) & 0xFFFFFFFF, $l27);
$l28 = 0;
__fill($__bloodpdfEngineM, ($l24 + 280) & 0xFFFFFFFF, 0, 67);
F521::run($l0, ($l24 + 384) & 0xFFFFFFFF, ($l24 + 352) & 0xFFFFFFFF, ($l24 + 280) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, ($l22 + 1) & 0xFFFFFFFF, $l23);
F99::run(($l24 + 280) & 0xFFFFFFFF, ($l24 + 352) & 0xFFFFFFFF);
F118::run(($l24 + 280) & 0xFFFFFFFF);
__storeI328($l24 + 863, 0);
__storeI64($l24 + 848, 0);
__storeI64($l24 + 840, 0);
__storeF64($l24 + 832, $l9);
__storeF64($l24 + 824, $l10);
__storeI64($l24 + 784, 0);
__storeI64($l24 + 776, 4607182418800017408);
__storeI64($l24 + 792, 0);
__storeI64($l24 + 808, 0);
__storeI64($l24 + 800, 4607182418800017408);
__storeI64($l24 + 816, 0);
$l26 = (__ltu64($l4, $l5)) ? $l5 : $l4;
$l4 = (__ltu64($l5, $l6)) ? $l6 : $l5;
$l29 = ((($l24 + 680) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l30 = ((($l24 + 584) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l31 = ((($l24 + 616) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l32 = ((($l24 + 648) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l12 = 0;
$l27 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t9 = ($l5 === $l4);
if ($t9) { break 1; }
$t10 = ($l5 !== $l26);
if ($t10) { break 2; }
F41::run(1726564150, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t11 = ($l27 === 0);
if ($t11) { break 1; }
F70::run($l28);
} while (false);
$l33 = 0.0;
$t12 = __loadI328U($l24 + 863);
$t13 = ($t12 === 1);
if ($t13) { break 2; }
$l34 = 0.0;
break 3;
} while (false);
$l23 = ($l5 & 0xFFFFFFFF);
$l11 = 8;
$l6 = __add64($l5, 1);
$l5 = $l6;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$l22 = ($l3 + (__mul32($l23, 584))) & 0xFFFFFFFF;
$t14 = __loadI328U($l22);
$t15 = ($t14 + 4294967294) & 0xFFFFFFFF;
if ($t15 === 0) { break 1; } elseif ($t15 === 1) { break 4; } elseif ($t15 === 2) { continue 15; } elseif ($t15 === 3) { continue 15; } elseif ($t15 === 4) { continue 15; } elseif ($t15 === 5) { continue 15; } elseif ($t15 === 6) { continue 15; } elseif ($t15 === 7) { continue 15; } elseif ($t15 === 8) { continue 15; } elseif ($t15 === 9) { break 5; } elseif ($t15 === 10) { continue 15; } elseif ($t15 === 11) { continue 15; } elseif ($t15 === 12) { continue 15; } elseif ($t15 === 13) { break 7; } elseif ($t15 === 14) { break 8; } elseif ($t15 === 15) { break 7; } elseif ($t15 === 16) { break 7; } elseif ($t15 === 17) { break 7; } elseif ($t15 === 18) { break 2; } elseif ($t15 === 19) { break 2; } elseif ($t15 === 20) { break 3; } elseif ($t15 === 21) { break 9; } elseif ($t15 === 22) { break 6; } else { continue 15; }
} while (false);
$t16 = __loadF64($l24 + 816);
$l33 = $t16;
$t17 = __loadF64($l24 + 808);
$l34 = $t17;
$t18 = __loadF64($l24 + 800);
$l35 = $t18;
$t19 = __loadF64($l24 + 792);
$l36 = $t19;
$t20 = __loadF64($l24 + 784);
$l37 = $t20;
$t21 = __loadF64($l24 + 776);
$l38 = $t21;
do {
$t22 = __ltu64($l12, $l27);
if ($t22) { break 1; }
F68::run(($l24 + 48) & 0xFFFFFFFF, $l28, $l12, $l27, 48, 3453128301);
$t23 = __loadI32($l24 + 48);
$l28 = $t23;
$t24 = __loadI64($l24 + 56);
$l27 = $t24;
} while (false);
$l23 = ($l28 + (__mul32((($l12 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
__storeF64($l23 + 24, $l35);
__storeF64($l23 + 16, $l36);
__storeF64($l23 + 8, $l37);
__storeF64($l23, $l38);
__storeF64($l23 + 32, $l34);
__storeF64($l23 + 40, $l33);
$l12 = __add64($l12, 1);
break 13;
} while (false);
$t25 = __loadF64($l22 + 48);
$l33 = $t25;
$t26 = __loadF64($l22 + 8);
$l34 = $t26;
$t27 = __loadF64($l22 + 24);
$l35 = $t27;
$t28 = F54::run($l34, $l35);
$l36 = $t28;
$t29 = __loadF64($l22 + 32);
$l37 = $t29;
$t30 = __loadF64($l22 + 16);
$l38 = $t30;
__storeF64($l24 + 768, \abs(($l37 - $l38)));
__storeF64($l24 + 760, \abs(($l35 - $l34)));
$t31 = F54::run($l38, $l37);
__storeF64($l24 + 752, $t31);
__storeF64($l24 + 744, $l36);
F1462::run(($l24 + 776) & 0xFFFFFFFF, $l10, ($l24 + 863) & 0xFFFFFFFF, ($l24 + 848) & 0xFFFFFFFF, ($l24 + 840) & 0xFFFFFFFF, ($l24 + 832) & 0xFFFFFFFF, ($l24 + 824) & 0xFFFFFFFF, ($l24 + 744) & 0xFFFFFFFF, $l33 + (4.0));
break 12;
} while (false);
$t32 = __loadF64($l22 + 536);
$l35 = $t32 + (4.0);
$t33 = __loadI32($l22 + 488);
$l23 = $t33;
$t34 = __loadI64($l22 + 496);
$l5 = $t34;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t35 = ($l5 === 0);
if ($t35) { break 12; }
$t36 = __loadF64((($l23 + 16) & 0xFFFFFFFF));
$l33 = $t36;
$t37 = __loadF64((($l23 + 8) & 0xFFFFFFFF));
$l34 = $t37;
do {
do {
do {
do {
$t38 = __loadI328U($l23);
$t39 = $t38;
if ($t39 === 0) { break 1; } elseif ($t39 === 1) { break 1; } elseif ($t39 === 2) { break 2; } elseif ($t39 === 3) { break 4; } else { break 1; }
} while (false);
__storeF64($l24 + 688, $l33);
__storeF64($l24 + 680, $l34);
$l11 = ($l24 + 680) & 0xFFFFFFFF;
$l22 = $l29;
break 2;
} while (false);
__storeI64($l32, 0);
__storeI64($l32 + 8, 0);
__storeF64($l24 + 656, $l33);
__storeF64($l24 + 648, $l34);
$t40 = __loadF64((($l23 + 40) & 0xFFFFFFFF));
$l33 = $t40;
$t41 = __loadF64((($l23 + 48) & 0xFFFFFFFF));
$l34 = $t41;
$t42 = __loadF64((($l23 + 24) & 0xFFFFFFFF));
$l36 = $t42;
$t43 = __loadF64((($l23 + 32) & 0xFFFFFFFF));
$l37 = $t43;
F1462::run(($l24 + 776) & 0xFFFFFFFF, $l10, ($l24 + 863) & 0xFFFFFFFF, ($l24 + 848) & 0xFFFFFFFF, ($l24 + 840) & 0xFFFFFFFF, ($l24 + 832) & 0xFFFFFFFF, ($l24 + 824) & 0xFFFFFFFF, ($l24 + 648) & 0xFFFFFFFF, $l35);
__storeI64($l31, 0);
__storeI64($l31 + 8, 0);
__storeF64($l24 + 624, $l37);
__storeF64($l24 + 616, $l36);
F1462::run(($l24 + 776) & 0xFFFFFFFF, $l10, ($l24 + 863) & 0xFFFFFFFF, ($l24 + 848) & 0xFFFFFFFF, ($l24 + 840) & 0xFFFFFFFF, ($l24 + 832) & 0xFFFFFFFF, ($l24 + 824) & 0xFFFFFFFF, ($l24 + 616) & 0xFFFFFFFF, $l35);
__storeF64($l24 + 592, $l34);
__storeF64($l24 + 584, $l33);
$l11 = ($l24 + 584) & 0xFFFFFFFF;
$l22 = $l30;
} while (false);
__storeI64($l22 + 8, 0);
__storeI64($l22, 0);
F1462::run(($l24 + 776) & 0xFFFFFFFF, $l10, ($l24 + 863) & 0xFFFFFFFF, ($l24 + 848) & 0xFFFFFFFF, ($l24 + 840) & 0xFFFFFFFF, ($l24 + 832) & 0xFFFFFFFF, ($l24 + 824) & 0xFFFFFFFF, $l11, $l35);
} while (false);
$l5 = __add64($l5, -1);
$l23 = ($l23 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t44 = (((int)(($l12 === 0))) === 0);
if ($t44) { break 8; }
$l33 = 0.0;
$l12 = 0;
$l38 = 1.0;
$l36 = 0.0;
$l35 = 0.0;
$l34 = 0.0;
$l37 = 1.0;
break 9;
} while (false);
F1020::run(($l24 + 536) & 0xFFFFFFFF, ($l24 + 776) & 0xFFFFFFFF, ($l22 + 8) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l24 + 776) & 0xFFFFFFFF, ($l24 + 536) & 0xFFFFFFFF, 48);
break 9;
} while (false);
$l11 = 16;
} while (false);
F1462::run(($l24 + 776) & 0xFFFFFFFF, $l10, ($l24 + 863) & 0xFFFFFFFF, ($l24 + 848) & 0xFFFFFFFF, ($l24 + 840) & 0xFFFFFFFF, ($l24 + 832) & 0xFFFFFFFF, ($l24 + 824) & 0xFFFFFFFF, ($l22 + $l11) & 0xFFFFFFFF, 4.0);
break 7;
} while (false);
$t45 = __loadF64($l22 + 112);
F1462::run(($l24 + 776) & 0xFFFFFFFF, $l10, ($l24 + 863) & 0xFFFFFFFF, ($l24 + 848) & 0xFFFFFFFF, ($l24 + 840) & 0xFFFFFFFF, ($l24 + 832) & 0xFFFFFFFF, ($l24 + 824) & 0xFFFFFFFF, ($l22 + 8) & 0xFFFFFFFF, $t45 + (4.0));
break 6;
} while (false);
$l33 = 12.0;
do {
$t46 = __loadF64($l22 + 168);
$l34 = $t46;
$t47 = ($l34 < (12.0));
if ($t47) { break 1; }
$l5 = \unpack('q', \pack('e', $l34))[1];
$t48 = __ltu64(9218868437227405312, ($l5 & 9223372036854775807));
if ($t48) { break 1; }
$l33 = (($l34 > (12.0))) ? $l34 : (\unpack('e', \pack('q', ($l5 & 4622945017495814144)))[1]);
} while (false);
__storeF64($l24 + 736, $l33 * (2.5));
$t49 = __loadF64($l22 + 192);
__storeF64($l24 + 728, ($l33 + $l33) + $t49);
$t50 = __loadF64($l22 + 160);
__storeF64($l24 + 720, $t50 + ($l33 * (-1.5)));
$t51 = __loadF64($l22 + 152);
__storeF64($l24 + 712, $t51 - $l33);
F1462::run(($l24 + 776) & 0xFFFFFFFF, $l10, ($l24 + 863) & 0xFFFFFFFF, ($l24 + 848) & 0xFFFFFFFF, ($l24 + 840) & 0xFFFFFFFF, ($l24 + 832) & 0xFFFFFFFF, ($l24 + 824) & 0xFFFFFFFF, ($l24 + 712) & 0xFFFFFFFF, 4.0);
break 5;
} while (false);
$t52 = __loadF64($l24 + 840);
$l33 = $t52 + (-8.0);
$l34 = (($l33 > (0.0))) ? (0.0) : ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l33))[1]) & 9223372036854775807))) ? (0.0) : $l33);
$t53 = __loadF64($l24 + 848);
$l33 = $t53 + (-8.0);
$l33 = (($l33 > (0.0))) ? (0.0) : ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l33))[1]) & 9223372036854775807))) ? (0.0) : $l33);
$t54 = __loadF64($l24 + 832);
$t55 = F55::run($l9, $t54 + (8.0));
$l9 = $t55;
$t56 = __loadF64($l24 + 824);
$t57 = F55::run($l10, $t56 + (8.0));
$l10 = $t57;
} while (false);
F520::run(($l24 + 248) & 0xFFFFFFFF, 256);
__storeI64($l24 + 240, 0);
__storeI64($l24 + 232, 37);
__storeI32($l24 + 228, 0);
__storeI32($l24 + 224, 272802);
F89::run(($l24 + 248) & 0xFFFFFFFF, ($l24 + 224) & 0xFFFFFFFF);
F94::run(($l24 + 248) & 0xFFFFFFFF, $l33);
F88::run(($l24 + 248) & 0xFFFFFFFF, 32);
F94::run(($l24 + 248) & 0xFFFFFFFF, $l34);
F88::run(($l24 + 248) & 0xFFFFFFFF, 32);
F94::run(($l24 + 248) & 0xFFFFFFFF, $l9);
F88::run(($l24 + 248) & 0xFFFFFFFF, 32);
F94::run(($l24 + 248) & 0xFFFFFFFF, $l10);
__storeI64($l24 + 216, 0);
__storeI64($l24 + 208, 64);
__storeI32($l24 + 204, 0);
__storeI32($l24 + 200, 304639);
F89::run(($l24 + 248) & 0xFFFFFFFF, ($l24 + 200) & 0xFFFFFFFF);
F525::run(($l24 + 248) & 0xFFFFFFFF, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, ($l24 + 384) & 0xFFFFFFFF);
do {
do {
$t58 = __loadI328U($l24 + 532);
$t59 = ($t58 !== 1);
if ($t59) { break 1; }
__storeI64($l24 + 192, 0);
__storeI64($l24 + 184, 16);
__storeI32($l24 + 180, 0);
__storeI32($l24 + 176, 304498);
F89::run(($l24 + 248) & 0xFFFFFFFF, ($l24 + 176) & 0xFFFFFFFF);
$t60 = __loadI64($l0 + 64);
F93::run(($l24 + 248) & 0xFFFFFFFF, $t60);
$t61 = __loadI64($l24 + 400);
__storeI64($l24 + 96, $t61);
$t62 = __loadI64($l24 + 392);
__storeI64($l24 + 88, $t62);
$t63 = __loadI64($l24 + 384);
__storeI64($l24 + 80, $t63);
__storeI64($l24 + 384, 0);
__storeI64($l24 + 392, 0);
__storeI64($l24 + 400, 0);
F527::run(($l24 + 384) & 0xFFFFFFFF);
$t64 = __loadI32($l0 + 56);
$l23 = $t64;
$t65 = __loadI32($l0 + 104);
$l22 = $t65;
do {
$t66 = __loadI64($l0 + 64);
$l5 = $t66;
$t67 = __loadI64($l0 + 72);
$l6 = $t67;
$t68 = __ltu64($l5, $l6);
if ($t68) { break 1; }
F68::run(($l24 + 32) & 0xFFFFFFFF, $l23, $l5, $l6, 40, 4019415059);
$t69 = __loadI32($l24 + 32);
$l23 = $t69;
$t70 = __loadI64($l24 + 40);
$l6 = $t70;
__storeI64($l0 + 56, 0);
__storeI64($l0 + 72, $l6);
__storeI32($l0 + 56, $l23);
} while (false);
$l23 = ($l23 + (__mul32((($l5 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t71 = __loadI64($l24 + 96);
__storeI64($l23 + 16, $t71);
$t72 = __loadI64($l24 + 88);
__storeI64($l23 + 8, $t72);
$t73 = __loadI64($l24 + 80);
__storeI64($l23, $t73);
__storeI328($l23 + 32, 0);
__storeI32($l23 + 28, $l22);
__storeI32($l23 + 24, $l25);
__storeI64($l0 + 64, __add64($l5, 1));
break 2;
} while (false);
F527::run(($l24 + 384) & 0xFFFFFFFF);
} while (false);
$t74 = __loadI64($l24 + 360);
$l5 = $t74;
$t75 = __loadI64($l24 + 376);
$l6 = $t75;
$t76 = __loadI32($l24 + 352);
$l23 = $t76;
$t77 = __loadI64($l24 + 368);
$l4 = $t77;
F120::run(($l24 + 16) & 0xFFFFFFFF, ($l24 + 248) & 0xFFFFFFFF);
$t78 = __loadI32($l24 + 16);
$t79 = __loadI64($l24 + 24);
$l5 = ($l23) ? ((__ltu64($l6, $l5)) ? $l6 : $l5) : $l5;
$t80 = F523::run($l0, $t78, $t79, (($l5 === 0)) ? 437376 : $l23, $l5, $l21);
$l22 = $t80;
do {
$t81 = ($l4 === 0);
if ($t81) { break 1; }
F70::run($l23);
} while (false);
F118::run(($l24 + 248) & 0xFFFFFFFF);
$t82 = __loadI32($l1 + 120);
$l23 = $t82;
do {
$t83 = __loadI64($l1 + 128);
$l5 = $t83;
$t84 = __loadI64($l1 + 136);
$l6 = $t84;
$t85 = __ltu64($l5, $l6);
if ($t85) { break 1; }
F68::run($l24, $l23, $l5, $l6, 4, 4019415059);
$t86 = __loadI32($l24);
$l23 = $t86;
$t87 = __loadI64($l24 + 8);
$l6 = $t87;
__storeI64($l1 + 120, 0);
__storeI64($l1 + 136, $l6);
__storeI32($l1 + 120, $l23);
} while (false);
__storeI64($l1 + 128, __add64($l5, 1));
__storeI32((($l23 + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l22);
$t88 = F1158::run($l0, $l1, $l7, $l7, $l8);
$l23 = $t88;
__storeI64($l24 + 168, 0);
__storeI64($l24 + 160, 5);
__storeI32($l24 + 156, 0);
__storeI32($l24 + 152, 273405);
F89::run($l2, ($l24 + 152) & 0xFFFFFFFF);
F93::run($l2, $l23);
__storeI64($l24 + 144, 0);
__storeI64($l24 + 136, 7);
__storeI32($l24 + 132, 0);
__storeI32($l24 + 128, 268008);
F89::run($l2, ($l24 + 128) & 0xFFFFFFFF);
F93::run($l2, $l5);
__storeI64($l24 + 120, 0);
__storeI64($l24 + 112, 6);
__storeI32($l24 + 108, 0);
__storeI32($l24 + 104, 307306);
F89::run($l2, ($l24 + 104) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l24 + 864) & 0xFFFFFFFF;
return;
} while (false);
$l12 = __add64($l12, -1);
$l23 = ($l28 + (__mul32((($l12 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$t89 = __loadF64($l23 + 40);
$l33 = $t89;
$t90 = __loadF64($l23 + 32);
$l34 = $t90;
$t91 = __loadF64($l23 + 16);
$l35 = $t91;
$t92 = __loadF64($l23 + 8);
$l36 = $t92;
$t93 = __loadF64($l23 + 24);
$l37 = $t93;
$t94 = __loadF64($l23);
$l38 = $t94;
} while (false);
__storeF64($l24 + 808, $l34);
__storeF64($l24 + 784, $l36);
__storeF64($l24 + 800, $l37);
__storeF64($l24 + 776, $l38);
__storeF64($l24 + 816, $l33);
__storeF64($l24 + 792, $l35);
} while (false);
$l5 = $l6;
continue 1;
}
} while (false);
F38::run(2009707529, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(2009707529, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(2009707529, 21);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(2009707529, 22);
throw new \RuntimeException('wasm trap: unreachable');
}
}
