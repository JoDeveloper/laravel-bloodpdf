<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1665 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0;
$l43 = 0.0;
$l44 = 0.0;
$l45 = 0.0;
$l46 = 0.0;
$l47 = 0.0;
$l15 = ($__bloodpdfEngineG0 - 21552) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l15;
__storeI64($l15 + 3880, 0);
__storeI64($l15 + 3872, 0);
__storeI64($l15 + 3864, 0);
__storeI64($l15 + 3856, 0);
do {
do {
$t0 = __loadI64($l2 + 8);
$l16 = $t0;
$t1 = ($l16 !== 0);
if ($t1) { break 1; }
$l13 = 0;
break 2;
} while (false);
$l17 = ((($l15 + 21152) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l18 = ((($l15 + 21128) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l19 = ($l15 + 7224) & 0xFFFFFFFF;
$l20 = ($l15 + 3832) & 0xFFFFFFFF;
$l21 = __divu64($l16, 3);
$l22 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t2 = __ltu64($l22, $l21);
if ($t2) { break 1; }
$t3 = __loadI64($l2 + 16);
$l23 = $t3;
$l24 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l22 === 0);
if ($t4) { break 4; }
$l25 = __sub64(0, $l22);
$l26 = ($l22 & 0xFFFFFFFF);
$l27 = __mul32($l26, 4294967216);
$l28 = __mul32($l26, 80);
$l29 = __sub64(0, ((__ltu64($l16, $l22)) ? $l22 : $l16));
$l30 = $l22;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l21 = __add64($l30, -1);
$l26 = ($l30 & 0xFFFFFFFF);
$l31 = ($l26 + 4294967295) & 0xFFFFFFFF;
$l32 = __sub64(0, ((__ltu64($l30, $l24)) ? $l24 : $l30));
$t5 = __loadI32($l2);
$l33 = $t5;
$l34 = __mul32($l26, 80);
$l35 = ($l33 + $l34) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l26 = $l34;
$l30 = $l21;
$t6 = ((__add64($l29, $l30)) === -1);
if ($t6) { break 2; }
$t7 = !__ltu64((__add64((__add64($l25, $l30)), 1)), $l24);
if ($t7) { break 3; }
$t8 = ((__add64($l32, $l30)) === -1);
if ($t8) { break 4; }
$l34 = ($l26 + 80) & 0xFFFFFFFF;
$l31 = ($l31 + 1) & 0xFFFFFFFF;
$l21 = __add64($l30, 1);
$t9 = F2386::run(($l35 + $l27) & 0xFFFFFFFF, $l35);
$l36 = $t9;
$l35 = ($l35 + 80) & 0xFFFFFFFF;
$t10 = (($l36 & 1) === 0);
if ($t10) { continue 1; }
break;
}
do {
$t11 = ($l23 !== 0);
if ($t11) { break 1; }
__storeI64($l15 + 640, 0);
__storeI64($l15 + 632, $l24);
__storeI32($l15 + 628, 0);
__storeI32($l15 + 624, $l33);
F2387::run(($l15 + 624) & 0xFFFFFFFF, $l24, $l24);
$t12 = __loadI32($l15 + 624);
$l33 = $t12;
$t13 = __loadI64($l15 + 632);
$l24 = $t13;
$t14 = __loadI64($l15 + 640);
$l23 = $t14;
__storeI64($l2 + 16, $l23);
__storeI64($l2 + 8, $l24);
__storeI32($l2 + 4, 0);
__storeI32($l2, $l33);
} while (false);
$l30 = __add64($l30, 2);
$l35 = ($l33 + (__mul32($l31, 80))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l15 + 21256) & 0xFFFFFFFF, $l35, 80);
__storeI64($l35 + 4, 0);
__storeI32($l35, 1097345);
__storeI64($l35 + 12, 0);
__storeI32($l35 + 20, 0);
__storeI32($l35 + 24, 1097345);
__fill($__bloodpdfEngineM, ($l35 + 28) & 0xFFFFFFFF, 0, 45);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t15 = !__ltu64($l21, $l22);
if ($t15) { break 1; }
$t16 = __loadI32($l2);
$l34 = $t16;
break 8;
} while (false);
$t17 = !__ltu64((__add64($l25, $l21)), $l24);
if ($t17) { break 5; }
$t18 = __loadI32($l2);
$l34 = $t18;
$t19 = F2386::run(((($l34 + $l27) & 0xFFFFFFFF) + $l26) & 0xFFFFFFFF, ($l15 + 21256) & 0xFFFFFFFF);
$t20 = (($t19 & 1) === 0);
if ($t20) { break 7; }
do {
$t21 = ($l23 !== 0);
if ($t21) { break 1; }
__storeI64($l15 + 640, 0);
__storeI64($l15 + 632, $l24);
__storeI32($l15 + 628, 0);
__storeI32($l15 + 624, $l34);
F2387::run(($l15 + 624) & 0xFFFFFFFF, $l24, $l24);
$t22 = __loadI32($l15 + 624);
$l34 = $t22;
$t23 = __loadI64($l15 + 632);
$l24 = $t23;
$t24 = __loadI64($l15 + 640);
$l23 = $t24;
__storeI64($l2 + 16, $l23);
__storeI64($l2 + 8, $l24);
__storeI32($l2 + 4, 0);
__storeI32($l2, $l34);
} while (false);
$l35 = ((($l34 + $l27) & 0xFFFFFFFF) + $l26) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l15 + 21176) & 0xFFFFFFFF, $l35, 80);
__storeI64((($l35 + 4) & 0xFFFFFFFF), 0);
__storeI32($l35, 1097345);
__storeI64((($l35 + 12) & 0xFFFFFFFF), 0);
__storeI32((($l35 + 20) & 0xFFFFFFFF), 0);
__storeI32((($l35 + 24) & 0xFFFFFFFF), 1097345);
__fill($__bloodpdfEngineM, ($l35 + 28) & 0xFFFFFFFF, 0, 45);
$t25 = !__ltu64($l21, $l24);
if ($t25) { break 6; }
do {
$t26 = ($l23 !== 0);
if ($t26) { break 1; }
__storeI64($l15 + 640, 0);
__storeI64($l15 + 632, $l24);
__storeI32($l15 + 628, 0);
__storeI32($l15 + 624, $l34);
F2387::run(($l15 + 624) & 0xFFFFFFFF, $l24, $l24);
$t27 = __loadI32($l15 + 624);
$l34 = $t27;
$t28 = __loadI64($l15 + 632);
$l24 = $t28;
$t29 = __loadI64($l15 + 640);
$l23 = $t29;
__storeI64($l2 + 16, $l23);
__storeI64($l2 + 8, $l24);
__storeI32($l2 + 4, 0);
__storeI32($l2, $l34);
} while (false);
$l21 = __sub64($l21, $l22);
$l35 = ($l34 + $l26) & 0xFFFFFFFF;
F2343::run($l35);
__copy($__bloodpdfEngineM, $l35, ($l15 + 21176) & 0xFFFFFFFF, 80);
$l26 = ($l26 - $l28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l22 = __divu64($l22, 3);
continue 7;
} while (false);
F48::run(438312298, 44);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(438312298, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(438312298, 79);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(438312298, 103);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t30 = !__ltu64($l21, $l24);
if ($t30) { break 1; }
do {
$t31 = ($l23 !== 0);
if ($t31) { break 1; }
__storeI64($l15 + 640, 0);
__storeI64($l15 + 632, $l24);
__storeI32($l15 + 628, 0);
__storeI32($l15 + 624, $l34);
F2387::run(($l15 + 624) & 0xFFFFFFFF, $l24, $l24);
$t32 = __loadI32($l15 + 624);
$l34 = $t32;
$t33 = __loadI64($l15 + 632);
$l24 = $t33;
$t34 = __loadI64($l15 + 640);
$l23 = $t34;
__storeI64($l2 + 16, $l23);
__storeI64($l2 + 8, $l24);
__storeI32($l2 + 4, 0);
__storeI32($l2, $l34);
} while (false);
$l26 = ($l34 + (__mul32((($l21 & 0xFFFFFFFF)), 80))) & 0xFFFFFFFF;
F2343::run($l26);
__copy($__bloodpdfEngineM, $l26, ($l15 + 21256) & 0xFFFFFFFF, 80);
continue 2;
} while (false);
break;
}
break;
}
F48::run(438312298, 117);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l22 = __add64((__mul64($l22, 3)), 1);
continue 1;
}
} while (false);
do {
do {
$t35 = __loadI64($l3 + 152);
$l24 = $t35;
$t36 = !__ltu64($l4, $l24);
if ($t36) { break 1; }
$t37 = __loadI32($l2);
$l34 = $t37;
$t38 = __loadI64($l2 + 8);
$l25 = $t38;
$t39 = __loadI32($l3 + 144);
$l31 = $t39;
$l28 = ($l31 + (__mul32($l4, 28))) & 0xFFFFFFFF;
$t40 = __loadI328U((($l28 + 27) & 0xFFFFFFFF));
$t41 = ($t40 !== 1);
if ($t41) { break 2; }
$l21 = $l25;
$l26 = $l34;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t42 = ($l21 === 0);
if ($t42) { break 3; }
__storeI64($l15 + 7208, 0);
__storeI64($l15 + 7200, 118);
__storeI32($l15 + 7196, 0);
__storeI32($l15 + 7192, 1085400);
do {
do {
do {
do {
do {
$t43 = F63::run(($l15 + 7192) & 0xFFFFFFFF, $l26);
$l35 = $t43;
$t44 = (__s32($l35) <= __s32(4294967295));
if ($t44) { break 1; }
$t45 = ($l35 >= 32);
if ($t45) { break 2; }
$l35 = (1 << ($l35 & 31)) & 0xFFFFFFFF;
break 4;
} while (false);
$t46 = __loadI64((($l26 + 16) & 0xFFFFFFFF));
$l30 = $t46;
$t47 = __loadI64((($l26 + 8) & 0xFFFFFFFF));
$l35 = (int)(($l30 < -6917529027641081856));
$l30 = ($l35) ? ((__shru64($l30, 56)) & 31) : $t47;
$t48 = ($l30 === 4);
if ($t48) { break 2; }
$t49 = ($l30 !== 12);
if ($t49) { break 4; }
$t50 = __loadI32($l26);
$t51 = F21::run(($l35) ? $l26 : $t50, 1051352, 12);
$t52 = $t51;
if ($t52) { break 4; }
$l35 = 192;
break 3;
} while (false);
F47::run(438312298, 154);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t53 = __loadI32($l26);
$t54 = __loadI32((($l35) ? $l26 : $t53));
$t55 = ($t54 !== 1953394534);
if ($t55) { break 2; }
$l35 = 249;
} while (false);
do {
do {
do {
$l36 = ($l26 + 24) & 0xFFFFFFFF;
$t56 = F302::run($l36, 1235512);
$t57 = $t56 & 1;
if ($t57) { break 1; }
$t58 = F302::run($l36, 1235584);
$t59 = (($t58 & 1) === 0);
if ($t59) { break 2; }
} while (false);
$t60 = __loadI328U($l0 + 3124);
$l35 = $t60 & ($l35 ^ 4294967295);
break 2;
} while (false);
$t61 = __loadI328U($l0 + 3124);
$l35 = $t61 | $l35;
} while (false);
__storeI328($l0 + 3124, $l35);
} while (false);
$l21 = __add64($l21, -1);
$l26 = ($l26 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(438312298, 132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l15 + 21168, 0);
__storeI64($l15 + 21160, 0);
__storeI64($l15 + 21152, 0);
$l21 = $l25;
$l26 = $l34;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t62 = ($l21 === 0);
if ($t62) { break 2; }
do {
$t63 = F66::run($l26, 1240624);
$t64 = (($t63 & 1) === 0);
if ($t64) { break 1; }
$t65 = __loadI64($l26 + 16);
$l30 = $t65;
__storeI64($l15 + 3952, $l30);
$t66 = __loadI64($l26 + 8);
__storeI64($l15 + 3944, $t66);
$t67 = __loadI64($l26);
__storeI64($l15 + 3936, $t67);
do {
do {
$t68 = ($l30 > 0);
if ($t68) { break 1; }
$t69 = ($l30 !== -5764607523034234880);
if ($t69) { break 2; }
} while (false);
F73::run(($l15 + 3936) & 0xFFFFFFFF);
$t70 = __loadI64($l15 + 3952);
$l30 = $t70;
} while (false);
F1791::run(($l15 + 528) & 0xFFFFFFFF, $l31, $l24, $l4, $l5, $l26, ($l26 + 24) & 0xFFFFFFFF);
$t71 = __loadI32($l15 + 3936);
$t72 = __loadI32($l15 + 3940);
$t73 = __loadI64($l15 + 3944);
$t74 = __loadI32($l15 + 528);
$t75 = __loadI32($l15 + 532);
$t76 = __loadI64($l15 + 536);
$t77 = __loadI64($l15 + 544);
F1617::run(($l15 + 21152) & 0xFFFFFFFF, $t71, $t72, $t73, $l30, $t74, $t75, $t76, $t77);
} while (false);
$l21 = __add64($l21, -1);
$l26 = ($l26 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t78 = __loadI32($l15 + 21152);
$l35 = $t78;
do {
do {
$t79 = __loadI64($l15 + 21160);
$l22 = $t79;
$l37 = (int)(($l22 === 0));
$t80 = ($l37 === 0);
if ($t80) { break 1; }
$l21 = 0;
$l18 = $l17;
break 2;
} while (false);
F2347::run($l5, $l4, $l35, $l22);
__storeI64($l15 + 21144, 0);
__storeI64($l15 + 21136, 0);
__storeI64($l15 + 21128, 0);
$l33 = ((($l15 + 20784) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l36 = ((($l15 + 21000) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l17 = ((($l15 + 20872) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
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
$l29 = $l30 | 1;
$t81 = !__ltu64($l29, $l22);
if ($t81) { break 1; }
$l26 = ($l35 + (__mul32((($l30 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t82 = __loadI64($l26 + 16);
$l21 = $t82;
__storeI64($l15 + 3928, $l21);
$t83 = __loadI64($l26 + 8);
__storeI64($l15 + 3920, $t83);
$t84 = __loadI64($l26);
__storeI64($l15 + 3912, $t84);
do {
do {
$t85 = ($l21 > 0);
if ($t85) { break 1; }
$t86 = ($l21 !== -5764607523034234880);
if ($t86) { break 2; }
} while (false);
F73::run(($l15 + 3912) & 0xFFFFFFFF);
} while (false);
$t87 = __loadI64($l15 + 3928);
$l21 = $t87;
__storeI64($l15 + 21120, $l21);
$t88 = __loadI64($l15 + 3920);
$l32 = $t88;
__storeI64($l15 + 21112, $l32);
$t89 = __loadI64($l15 + 3912);
$l23 = $t89;
__storeI64($l15 + 21104, $l23);
__storeI64($l15 + 3888, $l23);
__storeI64($l15 + 3896, $l32);
__storeI64($l15 + 3904, $l21);
do {
do {
$t90 = ($l21 > 0);
if ($t90) { break 1; }
$t91 = ($l21 !== -5764607523034234880);
if ($t91) { break 2; }
} while (false);
F73::run(($l15 + 3888) & 0xFFFFFFFF);
} while (false);
F75::run(($l15 + 224) & 0xFFFFFFFF, 0, 0, 0, 24, 876624597);
$t92 = __loadI64($l15 + 232);
$l21 = $t92;
$t93 = __loadI32($l15 + 224);
$l26 = $t93;
$t94 = __loadI64($l15 + 3896);
__storeI64($l26 + 8, $t94);
$t95 = __loadI64($l15 + 3888);
__storeI64($l26, $t95);
$t96 = __loadI64($l15 + 3904);
__storeI64($l26 + 16, $t96);
__storeI64($l15 + 21088, 1);
__storeI32($l15 + 21084, 0);
__storeI328($l15 + 21048, 0);
__storeI64($l15 + 21096, $l21);
__storeI32($l15 + 21080, $l26);
__storeI328($l15 + 21044, 0);
__storeI32($l15 + 21040, 0);
__storeI64($l15 + 21032, 0);
$l27 = ($l35 + (__mul32((($l29 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
F1788::run(($l15 + 21000) & 0xFFFFFFFF, $l27, 1298624, 0, $l31, $l24, $l4, $l5, ($l15 + 21080) & 0xFFFFFFFF, ($l15 + 21048) & 0xFFFFFFFF, ($l15 + 21032) & 0xFFFFFFFF, 0);
do {
$t97 = __loadI328U($l15 + 21048);
$t98 = ($t97 !== 1);
if ($t98) { break 1; }
F946::run(($l15 + 21048) & 0xFFFFFFFF);
} while (false);
F347::run($l26, 1, $l21);
$t99 = __loadI328U($l15 + 21000);
$t100 = ($t99 === 0);
if ($t100) { break 4; }
$t101 = __loadI64($l36 + 16);
__storeI64($l15 + 20992, $t101);
$t102 = __loadI64($l36 + 8);
__storeI64($l15 + 20984, $t102);
$t103 = __loadI64($l36);
__storeI64($l15 + 20976, $t103);
do {
$t104 = !__ltu64($l29, $l22);
if ($t104) { break 1; }
do {
do {
$t105 = F1361::run($l27);
$t106 = (($t105 & 1) === 0);
if ($t106) { break 1; }
F1791::run(($l15 + 200) & 0xFFFFFFFF, $l31, $l24, $l4, $l5, ($l15 + 3912) & 0xFFFFFFFF, ($l15 + 20976) & 0xFFFFFFFF);
$t107 = __loadI64($l15 + 216);
$l21 = $t107;
$t108 = __loadI64($l15 + 208);
$l29 = $t108;
$t109 = __loadI32($l15 + 204);
$l27 = $t109;
$t110 = __loadI32($l15 + 200);
$l26 = $t110;
$t111 = __loadI64($l15 + 20992);
$t112 = ($t111 < 1);
if ($t112) { break 2; }
F64::run(($l15 + 20976) & 0xFFFFFFFF);
break 2;
} while (false);
$t113 = __loadI64($l15 + 20992);
$l21 = $t113;
$t114 = __loadI64($l15 + 20984);
$l29 = $t114;
$t115 = __loadI32($l15 + 20980);
$l27 = $t115;
$t116 = __loadI32($l15 + 20976);
$l26 = $t116;
} while (false);
__storeI32($l15 + 20956, $l27);
__storeI32($l15 + 20952, $l26);
__storeI64($l15 + 20968, $l21);
__storeI64($l15 + 20960, $l29);
do {
$l27 = (int)(($l21 < -6917529027641081856));
$t117 = ((($l27) ? ((__shru64($l21, 56)) & 31) : $l29) !== 19);
if ($t117) { break 1; }
$t118 = F21::run(($l27) ? (($l15 + 20952) & 0xFFFFFFFF) : $l26, 1060322, 19);
$t119 = ($t118 === 0);
if ($t119) { break 7; }
} while (false);
F1785::run(($l15 + 20784) & 0xFFFFFFFF, $l5, ($l15 + 3912) & 0xFFFFFFFF);
$t120 = __loadI328U($l15 + 20784);
$t121 = ($t120 === 0);
if ($t121) { break 6; }
__copy($__bloodpdfEngineM, ($l15 + 20872) & 0xFFFFFFFF, $l33, 80);
F65::run(($l15 + 176) & 0xFFFFFFFF, $l17);
$t122 = __loadI64($l15 + 192);
__storeI64($l15 + 21424, $t122);
$t123 = __loadI64($l15 + 184);
__storeI64($l15 + 21416, $t123);
$t124 = __loadI64($l15 + 176);
__storeI64($l15 + 21408, $t124);
F1619::run(($l15 + 152) & 0xFFFFFFFF, ($l15 + 21408) & 0xFFFFFFFF);
$t125 = __loadI64($l15 + 168);
__storeI64($l15 + 21400, $t125);
$t126 = __loadI64($l15 + 160);
__storeI64($l15 + 21392, $t126);
$t127 = __loadI64($l15 + 152);
__storeI64($l15 + 21384, $t127);
do {
$t128 = __loadI64($l15 + 21424);
$t129 = ($t128 < 1);
if ($t129) { break 1; }
F64::run(($l15 + 21408) & 0xFFFFFFFF);
} while (false);
F65::run(($l15 + 128) & 0xFFFFFFFF, ($l15 + 21384) & 0xFFFFFFFF);
$t130 = __loadI64($l15 + 144);
$l21 = $t130;
$t131 = __loadI64($l15 + 136);
$l29 = $t131;
$t132 = __loadI32($l15 + 132);
$l27 = $t132;
$t133 = __loadI32($l15 + 128);
$l26 = $t133;
do {
$t134 = __loadI64($l15 + 21400);
$t135 = ($t134 < 1);
if ($t135) { break 1; }
F64::run(($l15 + 21384) & 0xFFFFFFFF);
} while (false);
__storeI32($l15 + 628, $l27);
__storeI32($l15 + 624, $l26);
__storeI64($l15 + 640, $l21);
__storeI64($l15 + 632, $l29);
do {
do {
do {
$l27 = (int)(($l21 < -6917529027641081856));
$l29 = ($l27) ? ((__shru64($l21, 56)) & 31) : $l29;
$t136 = __ltu64(1, $l29);
if ($t136) { break 1; }
do {
$t137 = ($l29 & 0xFFFFFFFF);
if ($t137 === 0) { break 3; } elseif ($t137 === 1) { break 1; } else { break 3; }
} while (false);
$t138 = __loadI328U((($l27) ? (($l15 + 624) & 0xFFFFFFFF) : $l26));
$t139 = ($t138 === 42);
if ($t139) { break 2; }
} while (false);
F944::run(($l15 + 10768) & 0xFFFFFFFF, ($l15 + 624) & 0xFFFFFFFF, 124);
do {
$t140 = __loadI64($l15 + 640);
$t141 = ($t140 < 1);
if ($t141) { break 1; }
F64::run(($l15 + 624) & 0xFFFFFFFF);
} while (false);
$l32 = 0;
$t142 = __loadI64($l15 + 10784);
$l38 = $t142;
$t143 = __loadI64($l15 + 10776);
$l23 = $t143;
$t144 = __loadI32($l15 + 10768);
$l27 = $t144;
break 2;
} while (false);
$l26 = 1;
$t145 = ($l21 < 1);
if ($t145) { break 5; }
F64::run(($l15 + 624) & 0xFFFFFFFF);
break 5;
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
$t146 = ($l32 === $l23);
if ($t146) { break 1; }
F65::run(($l15 + 104) & 0xFFFFFFFF, ($l27 + (__mul32((($l32 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t147 = __loadI64($l15 + 120);
$l21 = $t147;
__storeI64($l15 + 21544, $l21);
$t148 = __loadI64($l15 + 112);
$l29 = $t148;
__storeI64($l15 + 21536, $l29);
$t149 = __loadI64($l15 + 104);
__storeI64($l15 + 21528, $t149);
$l32 = __add64($l32, 1);
do {
do {
$t150 = F832::run(($l15 + 21528) & 0xFFFFFFFF, 1235752);
$t151 = (($t150 & 1) === 0);
if ($t151) { break 1; }
$l21 = (($l21 < -6917529027641081856)) ? ((__shru64($l21, 56)) & 31) : $l29;
$l29 = __add64($l21, -1);
$t152 = __ltu64($l21, $l29);
if ($t152) { break 4; }
F67::run(($l15 + 32) & 0xFFFFFFFF, ($l15 + 21528) & 0xFFFFFFFF, 0, $l29);
$t153 = __loadI64($l15 + 48);
$l21 = $t153;
$t154 = __loadI64($l15 + 40);
$l29 = $t154;
$t155 = __loadI32($l15 + 36);
$l26 = $t155;
$t156 = __loadI32($l15 + 32);
$l39 = $t156;
do {
$t157 = __loadI64($l15 + 21544);
$t158 = ($t157 < 1);
if ($t158) { break 1; }
F64::run(($l15 + 21528) & 0xFFFFFFFF);
} while (false);
__storeI64($l15 + 21376, $l21);
__storeI64($l15 + 21368, $l29);
__storeI32($l15 + 21364, $l26);
__storeI32($l15 + 21360, $l39);
F65::run(($l15 + 8) & 0xFFFFFFFF, ($l15 + 21360) & 0xFFFFFFFF);
$t159 = __loadI64($l15 + 24);
$l21 = $t159;
$t160 = __loadI64($l15 + 16);
$l29 = $t160;
$t161 = __loadI32($l15 + 12);
$l26 = $t161;
$t162 = __loadI32($l15 + 8);
$l39 = $t162;
do {
$t163 = __loadI64($l15 + 21376);
$t164 = ($t163 < 1);
if ($t164) { break 1; }
F64::run(($l15 + 21360) & 0xFFFFFFFF);
} while (false);
__storeI64($l15 + 21520, $l21);
__storeI64($l15 + 21512, $l29);
__storeI32($l15 + 21508, $l26);
__storeI32($l15 + 21504, $l39);
F880::run(($l15 + 21480) & 0xFFFFFFFF, ($l15 + 20952) & 0xFFFFFFFF);
$t165 = __loadI32($l15 + 21480);
$l39 = $t165;
$t166 = __loadI64($l15 + 21488);
$l29 = $t166;
$t167 = ($l29 === 0);
if ($t167) { break 2; }
$l26 = ($l39 + 4294967272) & 0xFFFFFFFF;
$l21 = -1;
$t168 = __loadI64($l15 + 21496);
$l16 = $t168;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l21 = __add64($l21, 1);
$t169 = ($l29 === $l21);
if ($t169) { break 2; }
$l26 = ($l26 + 24) & 0xFFFFFFFF;
$t170 = F2388::run(($l15 + 21504) & 0xFFFFFFFF, $l26, $l8, $l9);
$t171 = $t170 & 1;
if ($t171) { continue 1; }
break;
}
F347::run($l39, $l29, $l16);
$l26 = ($l15 + 21504) & 0xFFFFFFFF;
$t172 = __loadI64($l15 + 21520);
$t173 = ($t172 < 1);
if ($t173) { continue 11; }
break 7;
} while (false);
F347::run($l39, $l29, $l16);
$t174 = __loadI64($l15 + 21520);
$t175 = ($t174 < 1);
if ($t175) { break 13; }
F64::run(($l15 + 21504) & 0xFFFFFFFF);
break 13;
} while (false);
$t176 = F832::run(($l15 + 21528) & 0xFFFFFFFF, 1240360);
$t177 = $t176 & 1;
if ($t177) { break 4; }
$t178 = F2388::run(($l15 + 21528) & 0xFFFFFFFF, ($l15 + 20952) & 0xFFFFFFFF, $l8, $l9);
$l26 = $t178;
$t179 = __loadI64($l15 + 21544);
$t180 = ($t179 >= 1);
if ($t180) { break 7; }
break 8;
} while (false);
$t181 = __loadI64($l15 + 21496);
F347::run($l39, 0, $t181);
$l26 = ($l15 + 21504) & 0xFFFFFFFF;
$t182 = __loadI64($l15 + 21520);
$t183 = ($t182 < 1);
if ($t183) { continue 8; }
break 4;
} while (false);
F347::run($l27, $l23, $l38);
$l26 = 0;
break 11;
} while (false);
F45::run(846447083, 35);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l21 = (($l21 < -6917529027641081856)) ? ((__shru64($l21, 56)) & 31) : $l29;
$l29 = __add64($l21, -1);
$t184 = __ltu64($l21, $l29);
if ($t184) { break 2; }
F67::run(($l15 + 80) & 0xFFFFFFFF, ($l15 + 21528) & 0xFFFFFFFF, 0, $l29);
$t185 = __loadI64($l15 + 96);
$l21 = $t185;
$t186 = __loadI64($l15 + 88);
$l29 = $t186;
$t187 = __loadI32($l15 + 84);
$l26 = $t187;
$t188 = __loadI32($l15 + 80);
$l39 = $t188;
do {
$t189 = __loadI64($l15 + 21544);
$t190 = ($t189 < 1);
if ($t190) { break 1; }
F64::run(($l15 + 21528) & 0xFFFFFFFF);
} while (false);
__storeI64($l15 + 21352, $l21);
__storeI64($l15 + 21344, $l29);
__storeI32($l15 + 21340, $l26);
__storeI32($l15 + 21336, $l39);
F65::run(($l15 + 56) & 0xFFFFFFFF, ($l15 + 21336) & 0xFFFFFFFF);
$t191 = __loadI64($l15 + 72);
$l21 = $t191;
$t192 = __loadI64($l15 + 64);
$l29 = $t192;
$t193 = __loadI32($l15 + 60);
$l26 = $t193;
$t194 = __loadI32($l15 + 56);
$l39 = $t194;
do {
$t195 = __loadI64($l15 + 21352);
$t196 = ($t195 < 1);
if ($t196) { break 1; }
F64::run(($l15 + 21336) & 0xFFFFFFFF);
} while (false);
__storeI64($l15 + 21472, $l21);
__storeI64($l15 + 21464, $l29);
__storeI32($l15 + 21460, $l26);
__storeI32($l15 + 21456, $l39);
F944::run(($l15 + 21432) & 0xFFFFFFFF, ($l15 + 20952) & 0xFFFFFFFF, 44);
$t197 = __loadI32($l15 + 21432);
$l39 = $t197;
do {
$t198 = __loadI64($l15 + 21440);
$l29 = $t198;
$t199 = (((int)(($l29 === 0))) === 0);
if ($t199) { break 1; }
$t200 = __loadI64($l15 + 21448);
F347::run($l39, 0, $t200);
$l26 = ($l15 + 21456) & 0xFFFFFFFF;
$t201 = __loadI64($l15 + 21472);
$t202 = ($t201 >= 1);
if ($t202) { break 2; }
continue 6;
} while (false);
$l26 = ($l39 + 4294967272) & 0xFFFFFFFF;
$l21 = -1;
$t203 = __loadI64($l15 + 21448);
$l16 = $t203;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l21 = __add64($l21, 1);
$t204 = ($l29 === $l21);
if ($t204) { break 2; }
$l26 = ($l26 + 24) & 0xFFFFFFFF;
$t205 = F2388::run(($l15 + 21456) & 0xFFFFFFFF, $l26, $l8, $l9);
$t206 = $t205 & 1;
if ($t206) { continue 1; }
break;
}
F347::run($l39, $l29, $l16);
$l26 = ($l15 + 21456) & 0xFFFFFFFF;
$t207 = __loadI64($l15 + 21472);
$t208 = ($t207 < 1);
if ($t208) { continue 6; }
break 2;
} while (false);
F347::run($l39, $l29, $l16);
$t209 = __loadI64($l15 + 21472);
$t210 = ($t209 < 1);
if ($t210) { break 8; }
F64::run(($l15 + 21456) & 0xFFFFFFFF);
break 8;
} while (false);
F64::run($l26);
continue 4;
} while (false);
F45::run(846447083, 75);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F64::run(($l15 + 21528) & 0xFFFFFFFF);
} while (false);
$t211 = (($l26 & 1) === 0);
if ($t211) { continue 1; }
break 4;
}
} while (false);
F48::run(438312298, 294);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F347::run(0, 0, 0);
$t212 = __loadI64($l15 + 21168);
F347::run($l35, $l22, $t212);
$t213 = __loadI32($l15 + 21128);
$l35 = $t213;
$t214 = __loadI64($l15 + 21136);
$l21 = $t214;
F2347::run($l5, $l4, (($l21 === 0)) ? 1298624 : $l35, $l21);
break 8;
} while (false);
F347::run($l27, $l23, $l38);
$l26 = 1;
} while (false);
F918::run(($l15 + 20872) & 0xFFFFFFFF);
$t215 = $l26;
if ($t215) { break 2; }
$t216 = __loadI64($l15 + 20968);
$t217 = ($t216 < 1);
if ($t217) { break 1; }
F64::run(($l15 + 20952) & 0xFFFFFFFF);
} while (false);
F1785::run(($l15 + 20672) & 0xFFFFFFFF, $l5, ($l15 + 21104) & 0xFFFFFFFF);
$t218 = __loadI328U($l15 + 20672);
$t219 = ($t218 === 0);
if ($t219) { break 2; }
F2389::run(($l15 + 20672) & 0xFFFFFFFF);
$t220 = __loadI64($l15 + 21120);
$t221 = ($t220 < 1);
if ($t221) { break 3; }
F64::run(($l15 + 21104) & 0xFFFFFFFF);
break 3;
} while (false);
$t222 = __loadI64($l15 + 20968);
__storeI64($l15 + 20776, $t222);
$t223 = __loadI64($l15 + 20960);
__storeI64($l15 + 20768, $t223);
$t224 = __loadI64($l15 + 20952);
__storeI64($l15 + 20760, $t224);
$t225 = F74::run(($l15 + 21128) & 0xFFFFFFFF, 24, 876624597);
$l26 = $t225;
$t226 = __loadI64($l15 + 21120);
__storeI64($l26 + 16, $t226);
$t227 = __loadI64($l15 + 21112);
__storeI64($l26 + 8, $t227);
$t228 = __loadI64($l15 + 21104);
__storeI64($l26, $t228);
$t229 = F74::run(($l15 + 21128) & 0xFFFFFFFF, 24, 876624597);
$l26 = $t229;
$t230 = __loadI64($l15 + 20776);
__storeI64($l26 + 16, $t230);
$t231 = __loadI64($l15 + 20768);
__storeI64($l26 + 8, $t231);
$t232 = __loadI64($l15 + 20760);
__storeI64($l26, $t232);
break 2;
} while (false);
$t233 = F74::run(($l15 + 21128) & 0xFFFFFFFF, 24, 876624597);
$l26 = $t233;
$t234 = __loadI64($l15 + 21120);
__storeI64($l26 + 16, $t234);
$t235 = __loadI64($l15 + 21112);
__storeI64($l26 + 8, $t235);
$t236 = __loadI64($l15 + 21104);
__storeI64($l26, $t236);
$t237 = F283::run(($l15 + 21128) & 0xFFFFFFFF, 24, 876624597);
$l26 = $t237;
__storeI64($l26 + 16, 0);
__storeI64($l26 + 8, 19);
__storeI32($l26 + 4, 0);
__storeI32($l26, 1060322);
$t238 = __loadI64($l15 + 21136);
__storeI64($l15 + 21136, __add64($t238, 1));
} while (false);
$l30 = __add64($l30, 2);
continue 1;
}
} while (false);
$t239 = __loadI64($l18);
F347::run($l35, $l21, $t239);
do {
$t240 = (($l13 & 1) === 0);
if ($t240) { break 1; }
$t241 = __loadI328U((($l28 + 27) & 0xFFFFFFFF));
$t242 = ($t241 !== 1);
if ($t242) { break 1; }
$l35 = ((($l15 + 3760) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l21 = $l25;
$l26 = $l34;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t243 = ($l21 === 0);
if ($t243) { break 2; }
do {
do {
do {
do {
$t244 = __loadI64((($l26 + 16) & 0xFFFFFFFF));
$l30 = $t244;
$t245 = __loadI64((($l26 + 8) & 0xFFFFFFFF));
$l31 = (int)(($l30 < -6917529027641081856));
$l30 = ($l31) ? ((__shru64($l30, 56)) & 31) : $t245;
$t246 = ($l30 === 9);
if ($t246) { break 1; }
$t247 = ($l30 !== 3);
if ($t247) { break 2; }
$t248 = __loadI32($l26);
$t249 = F21::run(($l31) ? $l26 : $t248, 1055687, 3);
$t250 = $t249;
if ($t250) { break 2; }
break 3;
} while (false);
$t251 = __loadI32($l26);
$t252 = F21::run(($l31) ? $l26 : $t251, 1058937, 9);
$t253 = ($t252 === 0);
if ($t253) { break 2; }
} while (false);
__storeI64($l15 + 7184, 0);
__storeI64($l15 + 7176, 400);
__storeI32($l15 + 7172, 0);
__storeI32($l15 + 7168, 1074350);
$t254 = F386::run(($l15 + 7168) & 0xFFFFFFFF, $l26);
$t255 = (($t254 & 1) === 0);
if ($t255) { break 2; }
} while (false);
do {
do {
$l31 = ($l26 + 24) & 0xFFFFFFFF;
$t256 = F1361::run($l31);
$t257 = $t256 & 1;
if ($t257) { break 1; }
$t258 = __loadI64($l31 + 16);
$l30 = $t258;
__storeI64($l15 + 20640, $l30);
$t259 = __loadI64($l31 + 8);
__storeI64($l15 + 20632, $t259);
$t260 = __loadI64($l31);
__storeI64($l15 + 20624, $t260);
do {
$t261 = ($l30 > 0);
if ($t261) { break 1; }
$t262 = ($l30 !== -5764607523034234880);
if ($t262) { break 3; }
} while (false);
F73::run(($l15 + 20624) & 0xFFFFFFFF);
break 2;
} while (false);
F2390::run(($l15 + 3856) & 0xFFFFFFFF, $l31, $l3, $l4, $l5);
do {
do {
$t263 = __loadI328U($l15 + 3856);
$t264 = $t263;
if ($t264) { break 1; }
$l30 = 0;
$l24 = 5;
$l31 = 0;
$l36 = 1051849;
break 2;
} while (false);
$t265 = __loadI64($l15 + 3880);
$l30 = $t265;
$t266 = __loadI64($l15 + 3872);
$l24 = $t266;
$t267 = __loadI32($l15 + 3868);
$l31 = $t267;
$t268 = __loadI32($l15 + 3864);
$l36 = $t268;
} while (false);
__storeI64($l15 + 3880, 0);
__storeI64($l15 + 3872, 0);
__storeI64($l15 + 3864, 0);
__storeI64($l15 + 3856, 0);
__storeI64($l15 + 20664, $l30);
__storeI64($l15 + 20656, $l24);
__storeI32($l15 + 20652, $l31);
__storeI32($l15 + 20648, $l36);
do {
do {
$t269 = F344::run(($l15 + 20648) & 0xFFFFFFFF, 1235704);
$t270 = (($t269 & 1) === 0);
if ($t270) { break 1; }
$t271 = F386::run(1235320, $l26);
$t272 = (($t271 & 1) === 0);
if ($t272) { break 2; }
} while (false);
$t273 = __loadI64($l26 + 16);
__storeI64($l20 + 16, $t273);
$t274 = __loadI64($l26 + 8);
__storeI64($l20 + 8, $t274);
$t275 = __loadI64($l26);
__storeI64($l20, $t275);
do {
do {
$t276 = __loadI64($l15 + 3848);
$l30 = $t276;
$t277 = ($l30 > 0);
if ($t277) { break 1; }
$t278 = ($l30 !== -5764607523034234880);
if ($t278) { break 2; }
} while (false);
F73::run($l20);
} while (false);
__storeI64($l15 + 3824, 0);
__storeI64($l15 + 3816, 5);
__storeI32($l15 + 3812, 0);
__storeI32($l15 + 3808, 1089565);
$t279 = F74::run($l12, 48, 876624597);
__copy($__bloodpdfEngineM, $t279, ($l15 + 3808) & 0xFFFFFFFF, 48);
} while (false);
$t280 = __loadI64($l15 + 20664);
__storeI64($l15 + 20640, $t280);
$t281 = __loadI64($l15 + 20656);
__storeI64($l15 + 20632, $t281);
$t282 = __loadI64($l15 + 20648);
__storeI64($l15 + 20624, $t282);
} while (false);
$t283 = __loadI64($l26 + 16);
$l30 = $t283;
__storeI64($l15 + 3776, $l30);
$t284 = __loadI64($l26 + 8);
__storeI64($l15 + 3768, $t284);
$t285 = __loadI64($l26);
__storeI64($l15 + 3760, $t285);
do {
do {
$t286 = ($l30 > 0);
if ($t286) { break 1; }
$t287 = ($l30 !== -5764607523034234880);
if ($t287) { break 2; }
} while (false);
F73::run(($l15 + 3760) & 0xFFFFFFFF);
} while (false);
$t288 = __loadI64($l15 + 20640);
__storeI64($l35 + 16, $t288);
$t289 = __loadI64($l15 + 20632);
__storeI64($l35 + 8, $t289);
$t290 = __loadI64($l15 + 20624);
__storeI64($l35, $t290);
$t291 = F74::run($l12, 48, 876624597);
__copy($__bloodpdfEngineM, $t291, ($l15 + 3760) & 0xFFFFFFFF, 48);
} while (false);
$l21 = __add64($l21, -1);
$l26 = ($l26 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l13 = (int)(($l22 !== 0));
$l35 = 0;
__storeI328($l15 + 17488, 0);
__storeI64($l15 + 17432, 0);
__storeF64($l15 + 17408, $l9);
__storeF64($l15 + 17400, $l8);
__storeF64($l15 + 17392, $l6);
__storeI64($l15 + 17440, 0);
__storeI328($l15 + 17480, 0);
__storeF64($l15 + 17472, $l11);
__storeF64($l15 + 17464, $l10);
__storeF64($l15 + 17456, $l7);
$t292 = __loadF64($l1 + 2808);
$l40 = $t292;
__storeF64($l15 + 17416, $l40);
__storeF64($l15 + 17384, $l40);
__storeF64($l15 + 17424, $l40 * (0.5));
$t293 = __loadF64($l1 + 2816);
$l41 = $t293;
$t294 = __loadI328U($l1 + 3050);
$l42 = $t294;
$l43 = ($l42) ? ($l40 * $l41) : $l41;
__storeF64($l15 + 17448, $l43);
$l21 = $l25;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t295 = ($l21 === 0);
if ($t295) { break 2; }
do {
$l26 = ($l34 + $l35) & 0xFFFFFFFF;
$t296 = __loadI64((($l26 + 16) & 0xFFFFFFFF));
$l30 = $t296;
$t297 = __loadI64((($l26 + 8) & 0xFFFFFFFF));
$l31 = (int)(($l30 < -6917529027641081856));
$t298 = ((($l31) ? ((__shru64($l30, 56)) & 31) : $t297) !== 12);
if ($t298) { break 1; }
$t299 = __loadI32($l26);
$t300 = F21::run(($l31) ? $l26 : $t299, 1058182, 12);
$t301 = $t300;
if ($t301) { break 1; }
$t302 = __loadI328U((($l26 + 72) & 0xFFFFFFFF));
$t303 = __loadI32((($l26 + 48) & 0xFFFFFFFF));
F2391::run($l0, $l1, ($l15 + 17488) & 0xFFFFFFFF, $l34, $l25, $l26, ($l26 + 24) & 0xFFFFFFFF, $t302, $t303, $l3, $l4, $l5, ($l15 + 17384) & 0xFFFFFFFF);
} while (false);
$l21 = __add64($l21, -1);
$l35 = ($l35 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t304 = __loadI32($l0 + 1952);
$t305 = __loadI64($l0 + 1960);
$l21 = $t305;
$t306 = F2392::run((($l21 === 0)) ? 1298624 : $t304, $l21);
$l20 = $t306;
__storeI328($l15 + 17480, $l20 & 1);
$l28 = ($l0 + 1952) & 0xFFFFFFFF;
$l21 = $l25;
$l26 = $l34;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t307 = (((int)(($l21 === 0))) === 0);
if ($t307) { break 1; }
$l26 = 0;
break 3;
} while (false);
do {
do {
$t308 = __loadI64((($l26 + 16) & 0xFFFFFFFF));
$l30 = $t308;
$t309 = __loadI64((($l26 + 8) & 0xFFFFFFFF));
$l35 = (int)(($l30 < -6917529027641081856));
$t310 = ((($l35) ? ((__shru64($l30, 56)) & 31) : $t309) !== 9);
if ($t310) { break 1; }
$t311 = __loadI32($l26);
$t312 = F21::run(($l35) ? $l26 : $t311, 1057087, 9);
$t313 = ($t312 === 0);
if ($t313) { break 2; }
} while (false);
$l21 = __add64($l21, -1);
$l26 = ($l26 + 80) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
__copy($__bloodpdfEngineM, $l19, $l0, 3128);
F135::run($l19);
$l26 = 1;
} while (false);
__storeI328($l15 + 7216, $l26);
__copy($__bloodpdfEngineM, ($l15 + 14248) & 0xFFFFFFFF, ($l15 + 7216) & 0xFFFFFFFF, 3136);
$l18 = (($l25 === 0)) ? 1298624 : $l34;
$l27 = ((($l15 + 14216) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l17 = (($l15 + 4008) & 0xFFFFFFFF) | 1;
$l39 = ($l15 + 631) & 0xFFFFFFFF;
$t314 = __loadI328U($l15 + 14248);
$l33 = $t314;
$l12 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l35 = 0;
$l21 = $l25;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t315 = ($l21 === 0);
if ($t315) { break 1; }
do {
do {
$l26 = ($l34 + $l35) & 0xFFFFFFFF;
$t316 = __loadI64((($l26 + 16) & 0xFFFFFFFF));
$l30 = $t316;
$t317 = __loadI64((($l26 + 8) & 0xFFFFFFFF));
$l31 = (int)(($l30 < -6917529027641081856));
$l24 = ($l31) ? ((__shru64($l30, 56)) & 31) : $t317;
$l30 = __add64($l24, -3);
$t318 = __ltu64(1, $l30);
if ($t318) { break 1; }
do {
do {
$t319 = ($l30 & 0xFFFFFFFF);
if ($t319 === 0) { break 2; } elseif ($t319 === 1) { break 1; } else { break 2; }
} while (false);
$t320 = __loadI32($l26);
$t321 = __loadI32((($l31) ? $l26 : $t320));
$t322 = ($t321 !== 1953394534);
if ($t322) { break 2; }
break 3;
} while (false);
$t323 = __loadI32($l26);
$t324 = F21::run(($l31) ? $l26 : $t323, 1055687, 3);
$t325 = ($t324 === 0);
if ($t325) { break 4; }
} while (false);
$t326 = F2393::run($l26);
$t327 = (($t326 & 1) === 0);
if ($t327) { break 4; }
$t328 = ($l24 !== 12);
if ($t328) { break 1; }
$t329 = __loadI32($l26);
$t330 = F21::run(($l31) ? $l26 : $t329, 1058182, 12);
$t331 = ($t330 === 0);
if ($t331) { break 4; }
} while (false);
$t332 = __loadI328U((($l26 + 72) & 0xFFFFFFFF));
$t333 = __loadI32((($l26 + 48) & 0xFFFFFFFF));
F2391::run($l0, $l1, ($l15 + 17488) & 0xFFFFFFFF, $l34, $l25, $l26, ($l26 + 24) & 0xFFFFFFFF, $t332, $t333, $l3, $l4, $l5, ($l15 + 17384) & 0xFFFFFFFF);
break 3;
} while (false);
$t334 = __loadI32($l0 + 1952);
$t335 = __loadI64($l0 + 1960);
$l21 = $t335;
$t336 = F2392::run((($l21 === 0)) ? 1298624 : $t334, $l21);
$l26 = $t336;
$l35 = $l26 & 1;
do {
do {
do {
do {
$t337 = (($l12 & 1) === 0);
if ($t337) { break 1; }
$t338 = ((($l26 ^ $l20) & 1) === 0);
if ($t338) { break 2; }
$t339 = (($l33 & 255) === 0);
if ($t339) { break 3; }
F807::run($l0);
__copy($__bloodpdfEngineM, $l0, $l19, 3128);
__storeI328($l15 + 17480, $l35);
$l33 = 0;
$l20 = $l26;
$l12 = 0;
continue 8;
} while (false);
__storeI328($l15 + 14248, $l33);
$t340 = (($l33 & 255) !== 1);
if ($t340) { break 3; }
F2394::run(($l15 + 14248) & 0xFFFFFFFF);
break 3;
} while (false);
__storeI328($l15 + 14248, $l33);
$t341 = (($l33 & 255) !== 1);
if ($t341) { break 2; }
F2394::run(($l15 + 14248) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI328($l15 + 14248, 0);
} while (false);
__storeI328($l15 + 17480, $l35);
do {
do {
do {
do {
do {
do {
do {
do {
$t342 = $l37;
if ($t342) { break 1; }
$t343 = __loadI64($l5 + 240);
$t344 = ($t343 === 0);
if ($t344) { break 1; }
F548::run(($l15 + 464) & 0xFFFFFFFF, $l5, $l4);
$t345 = __loadI64($l15 + 464);
$l21 = $t345;
$t346 = (($l21 & 255) !== 1);
if ($t346) { break 1; }
$l21 = __shru64($l21, 32);
$t347 = __loadI64($l5 + 168);
$t348 = !__ltu64($l21, $t347);
if ($t348) { break 4; }
$t349 = __loadI64($l5 + 192);
$t350 = !__ltu64($l21, $t349);
if ($t350) { break 5; }
$t351 = __loadI32($l5 + 160);
$l35 = ((($l21 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t352 = __loadI32((($t351 + $l35) & 0xFFFFFFFF));
$l26 = $t352;
$l29 = $l26;
__storeI64($l15 + 11016, 0);
__storeI64($l15 + 11024, 0);
__storeI64($l15 + 11032, 0);
$l26 = __mul32($l26, 24);
$t353 = __loadI32($l5 + 184);
$t354 = __loadI6432U((($t353 + $l35) & 0xFFFFFFFF));
$l22 = $t354;
$l34 = ($l15 + 10832) & 0xFFFFFFFF;
$l36 = (($l15 + 10800) & 0xFFFFFFFF) | 4;
$l31 = ((($l15 + 10912) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l21 = 0;
$l27 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t355 = !__ltu64((__add64($l21, 1)), $l22);
if ($t355) { break 2; }
$l25 = __add64($l29, $l21);
$t356 = __loadI64($l5 + 216);
$l24 = $t356;
$t357 = !__ltu64($l25, $l24);
if ($t357) { break 5; }
$t358 = __loadI32($l5 + 208);
$l35 = ($t358 + $l26) & 0xFFFFFFFF;
$t359 = __loadI64($l35);
__storeI64($l15 + 600, $t359);
$t360 = __loadI64($l35 + 8);
__storeI64($l15 + 608, $t360);
$t361 = __loadI64($l35 + 16);
$l30 = $t361;
__storeI64($l15 + 616, $l30);
do {
do {
$t362 = ($l30 > 0);
if ($t362) { break 1; }
$t363 = ($l30 !== -5764607523034234880);
if ($t363) { break 2; }
} while (false);
F73::run(($l15 + 600) & 0xFFFFFFFF);
$t364 = __loadI64($l5 + 216);
$l24 = $t364;
} while (false);
$t365 = !__ltu64((__add64($l25, 1)), $l24);
if ($t365) { break 4; }
$t366 = __loadI32($l5 + 208);
$l35 = ($t366 + $l26) & 0xFFFFFFFF;
$t367 = __loadI64((($l35 + 24) & 0xFFFFFFFF));
__storeI64($l15 + 576, $t367);
$t368 = __loadI64((($l35 + 32) & 0xFFFFFFFF));
__storeI64($l15 + 584, $t368);
$t369 = __loadI64((($l35 + 40) & 0xFFFFFFFF));
$l30 = $t369;
__storeI64($l15 + 592, $l30);
do {
do {
$t370 = ($l30 > 0);
if ($t370) { break 1; }
$t371 = ($l30 !== -5764607523034234880);
if ($t371) { break 2; }
} while (false);
F73::run(($l15 + 576) & 0xFFFFFFFF);
} while (false);
$t372 = __loadI64($l15 + 592);
__storeI64($l15 + 11008, $t372);
$t373 = __loadI64($l15 + 584);
__storeI64($l15 + 11000, $t373);
$t374 = __loadI64($l15 + 576);
__storeI64($l15 + 10992, $t374);
F1785::run(($l15 + 10824) & 0xFFFFFFFF, $l5, ($l15 + 600) & 0xFFFFFFFF);
do {
$t375 = __loadI328U($l15 + 10824);
$t376 = ($t375 === 0);
if ($t376) { break 1; }
__copy($__bloodpdfEngineM, ($l15 + 10912) & 0xFFFFFFFF, $l34, 80);
do {
do {
$t377 = F344::run($l31, 1235680);
$t378 = (($t377 & 1) === 0);
if ($t378) { break 1; }
F918::run($l34);
break 2;
} while (false);
$t379 = F344::run($l31, 1235632);
$l35 = $t379;
F918::run($l34);
$t380 = (($l35 & 1) === 0);
if ($t380) { break 2; }
} while (false);
$t381 = __loadF64($l0 + 2808);
$l44 = $t381;
$t382 = __loadF64($l0 + 2816);
$l45 = $t382;
$t383 = __loadI328U($l0 + 3050);
F1206::run(($l15 + 624) & 0xFFFFFFFF, ($l15 + 10992) & 0xFFFFFFFF, $l44, $l6, $l8, $l9, $l44 * (0.5), ($t383) ? ($l44 * $l45) : $l45, $l7, $l10, $l11, 0.0, 0.0);
$t384 = __loadI328U($l15 + 624);
$t385 = ($t384 !== 1);
if ($t385) { break 1; }
$t386 = __loadI328U($l15 + 648);
$t387 = ($t386 !== 1);
if ($t387) { break 1; }
$t388 = __loadF64($l15 + 632);
$l44 = $t388;
__storeI64($l36, 0);
__storeI64($l36 + 8, 0);
__storeI32($l36 + 16, 0);
__storeI32($l15 + 10800, 1097345);
F2108::run(($l15 + 440) & 0xFFFFFFFF, $l44);
$t389 = __loadI64($l15 + 456);
__storeI64($l15 + 4000, $t389);
$t390 = __loadI64($l15 + 448);
__storeI64($l15 + 3992, $t390);
$t391 = __loadI64($l15 + 440);
__storeI64($l15 + 3984, $t391);
F193::run(($l15 + 3984) & 0xFFFFFFFF, ($l15 + 10800) & 0xFFFFFFFF);
do {
$t392 = __loadI64($l15 + 4000);
$t393 = ($t392 < 1);
if ($t393) { break 1; }
F64::run(($l15 + 3984) & 0xFFFFFFFF);
} while (false);
F188::run(($l15 + 10800) & 0xFFFFFFFF, 1050877, 2, 876624597);
do {
$t394 = __loadI64($l15 + 11008);
$t395 = ($t394 < 1);
if ($t395) { break 1; }
F64::run(($l15 + 10992) & 0xFFFFFFFF);
} while (false);
$t396 = __loadI64($l15 + 10816);
__storeI64($l15 + 11008, $t396);
$t397 = __loadI64($l15 + 10808);
__storeI64($l15 + 11000, $t397);
$t398 = __loadI64($l15 + 10800);
__storeI64($l15 + 10992, $t398);
$l27 = 1;
} while (false);
$t399 = F74::run(($l15 + 11016) & 0xFFFFFFFF, 24, 876624597);
$l35 = $t399;
$t400 = __loadI64($l15 + 616);
__storeI64($l35 + 16, $t400);
$t401 = __loadI64($l15 + 608);
__storeI64($l35 + 8, $t401);
$t402 = __loadI64($l15 + 600);
__storeI64($l35, $t402);
$t403 = __loadI64($l15 + 10992);
__storeI64($l15 + 552, $t403);
$t404 = __loadI64($l15 + 11000);
__storeI64($l15 + 560, $t404);
$t405 = __loadI64($l15 + 11008);
__storeI64($l15 + 568, $t405);
$t406 = F74::run(($l15 + 11016) & 0xFFFFFFFF, 24, 876624597);
$l35 = $t406;
$t407 = __loadI64($l15 + 568);
__storeI64($l35 + 16, $t407);
$t408 = __loadI64($l15 + 560);
__storeI64($l35 + 8, $t408);
$t409 = __loadI64($l15 + 552);
__storeI64($l35, $t409);
$l26 = ($l26 + 48) & 0xFFFFFFFF;
$l21 = __add64($l21, 2);
continue 1;
}
} while (false);
$t410 = __loadI64($l15 + 11024);
$l21 = $t410;
$t411 = __loadI32($l15 + 11016);
$l26 = $t411;
do {
$t412 = (($l27 & 1) === 0);
if ($t412) { break 1; }
F2347::run($l5, $l4, (($l21 === 0)) ? 1298624 : $l26, $l21);
} while (false);
$t413 = __loadI64($l15 + 11032);
F347::run($l26, $l21, $t413);
$t414 = __loadI32($l2);
$l34 = $t414;
$t415 = __loadI64($l2 + 8);
$l25 = $t415;
} while (false);
$l33 = (($l25 === 0)) ? 1298624 : $l34;
$l32 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l29 = $l32;
$t416 = ($l29 === $l25);
if ($t416) { break 6; }
$l32 = __add64($l29, 1);
$l26 = ($l33 + (__mul32((($l29 & 0xFFFFFFFF)), 80))) & 0xFFFFFFFF;
$t417 = F66::run($l26, 1240624);
$t418 = $t417 & 1;
if ($t418) { continue 1; }
$t419 = __loadI64($l26 + 40);
$l21 = $t419;
$t420 = __loadI64($l26 + 32);
$l2 = (int)(($l21 < -6917529027641081856));
$l22 = ($l2) ? ((__shru64($l21, 56)) & 31) : $t420;
$l24 = __add64(((__ltu64(2, $l22)) ? $l22 : 2), -2);
$l31 = ($l26 + 24) & 0xFFFFFFFF;
$l21 = 0;
$l35 = 3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l30 = $l21;
$l21 = __add64($l30, 1);
$t421 = ($l24 === $l30);
if ($t421) { continue 2; }
$t422 = __loadI32($l31);
$l26 = ((($l2) ? $l31 : $t422) + $l35) & 0xFFFFFFFF;
$t423 = __loadI328U((($l26 + 4294967295) & 0xFFFFFFFF));
$l36 = $t423;
do {
do {
do {
do {
do {
$t424 = __loadI328U((($l26 + 4294967294) & 0xFFFFFFFF));
$l27 = $t424;
$t425 = (($l27 & 223) + 4294967229) & 0xFFFFFFFF;
if ($t425 === 0) { break 2; } elseif ($t425 === 1) { break 4; } elseif ($t425 === 2) { break 1; } else { break 4; }
} while (false);
$t426 = (($l36 & 223) === 88);
if ($t426) { break 2; }
break 3;
} while (false);
$l36 = $l36 & 223;
do {
$t427 = !__ltu64((__add64($l30, 3)), $l22);
if ($t427) { break 1; }
$t428 = ($l36 !== 65);
if ($t428) { break 1; }
$t429 = __loadI328U($l26);
$t430 = (((($t429 + 4294967216) & 0xFFFFFFFF) & 223) === 0);
if ($t430) { break 2; }
break 3;
} while (false);
$t431 = ($l36 !== 72);
if ($t431) { break 2; }
} while (false);
$t432 = __loadI328U((($l26 + 4294967293) & 0xFFFFFFFF));
$l36 = $t432;
$t433 = (((($l36 + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t433) { break 2; }
$t434 = (($l36 & 255) === 46);
if ($t434) { break 2; }
} while (false);
do {
$t435 = __ltu64($l21, 3);
if ($t435) { break 1; }
$t436 = ($l27 !== 40);
if ($t436) { break 1; }
$t437 = __loadI328U((($l26 + 4294967291) & 0xFFFFFFFF));
$t438 = (($t437 | 32) !== 118);
if ($t438) { break 1; }
$t439 = __loadI328U((($l26 + 4294967292) & 0xFFFFFFFF));
$t440 = (($t439 | 32) !== 97);
if ($t440) { break 1; }
$t441 = __loadI328U((($l26 + 4294967293) & 0xFFFFFFFF));
$t442 = (($t441 | 32) === 114);
if ($t442) { break 2; }
} while (false);
$l35 = ($l35 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
break;
}
$t443 = __loadI32($l0 + 1952);
$l12 = $t443;
$t444 = __loadI64($l0 + 1960);
$l24 = $t444;
$t445 = !__ltu64($l29, $l25);
if ($t445) { break 6; }
$l27 = ((($l15 + 624) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l21 = $l25;
$l26 = $l33;
$t446 = __loadI3216U($l0 + 3012);
$l36 = $t446;
$l31 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t447 = ($l21 === 0);
if ($t447) { break 1; }
do {
$t448 = __loadI64((($l26 + 16) & 0xFFFFFFFF));
$l30 = $t448;
$t449 = __loadI64((($l26 + 8) & 0xFFFFFFFF));
$l35 = (int)(($l30 < -6917529027641081856));
$l30 = ($l35) ? ((__shru64($l30, 56)) & 31) : $t449;
$t450 = ($l30 === 11);
if ($t450) { break 1; }
$t451 = ($l30 !== 4);
if ($t451) { break 6; }
$t452 = __loadI32($l26);
$t453 = __loadI32((($l35) ? $l26 : $t452));
$l31 = (($t453 === 1953394534)) ? $l36 : $l31;
break 6;
} while (false);
$t454 = __loadI32($l26);
$t455 = F21::run(($l35) ? $l26 : $t454, 1051669, 11);
$t456 = $t455;
if ($t456) { break 5; }
F2390::run(($l15 + 624) & 0xFFFFFFFF, ($l26 + 24) & 0xFFFFFFFF, $l3, $l4, $l5);
$t457 = __loadI328U($l15 + 624);
$t458 = ($t457 === 0);
if ($t458) { break 5; }
$t459 = __loadI64($l27 + 16);
__storeI64($l15 + 10784, $t459);
$t460 = __loadI64($l27 + 8);
__storeI64($l15 + 10776, $t460);
$t461 = __loadI64($l27);
__storeI64($l15 + 10768, $t461);
F65::run(($l15 + 416) & 0xFFFFFFFF, ($l15 + 10768) & 0xFFFFFFFF);
$t462 = __loadI64($l15 + 432);
$l22 = $t462;
$t463 = __loadI64($l15 + 424);
$l30 = $t463;
$t464 = __loadI32($l15 + 420);
$l35 = $t464;
$t465 = __loadI32($l15 + 416);
$l2 = $t465;
do {
$t466 = __loadI64($l15 + 10784);
$t467 = ($t466 < 1);
if ($t467) { break 1; }
F64::run(($l15 + 10768) & 0xFFFFFFFF);
} while (false);
__storeI64($l15 + 21512, $l30);
__storeI32($l15 + 21508, $l35);
__storeI32($l15 + 21504, $l2);
__storeI64($l15 + 21520, $l22);
F831::run(($l15 + 392) & 0xFFFFFFFF, ($l15 + 21504) & 0xFFFFFFFF);
$t468 = __loadI64($l15 + 408);
$l30 = $t468;
$t469 = __loadI64($l15 + 400);
$l29 = $t469;
$t470 = __loadI32($l15 + 396);
$l2 = $t470;
$t471 = __loadI32($l15 + 392);
$l35 = $t471;
do {
$t472 = ($l22 < 1);
if ($t472) { break 1; }
F64::run(($l15 + 21504) & 0xFFFFFFFF);
} while (false);
__storeI32($l15 + 21532, $l2);
__storeI64($l15 + 21544, $l30);
__storeI64($l15 + 21536, $l29);
__storeI32($l15 + 21528, $l35);
do {
$l2 = (int)(($l30 < -6917529027641081856));
$l22 = __add64((($l2) ? ((__shru64($l30, 56)) & 31) : $l29), -4);
$t473 = __ltu64(3, $l22);
if ($t473) { break 1; }
$l35 = ($l2) ? (($l15 + 21528) & 0xFFFFFFFF) : $l35;
do {
do {
do {
$t474 = ($l22 & 0xFFFFFFFF);
if ($t474 === 0) { break 3; } elseif ($t474 === 1) { break 4; } elseif ($t474 === 2) { break 1; } elseif ($t474 === 3) { break 2; } else { break 3; }
} while (false);
do {
$t475 = __loadI6432U((($l35 + 2) & 0xFFFFFFFF));
$t476 = __loadI6432U($l35);
$l22 = ($t475 << (32 & 63)) | $t476;
$t477 = ($l22 === 7809643567067066222);
if ($t477) { break 1; }
$t478 = ($l22 !== 8243105109675634530);
if ($t478) { break 4; }
do {
$t479 = ($l30 < 1);
if ($t479) { break 1; }
F64::run(($l15 + 21528) & 0xFFFFFFFF);
} while (false);
$t480 = __loadI3216U($l1 + 3012);
$l35 = $t480;
$l31 = (($l35 < 400)) ? 400 : ((($l35 < 600)) ? 700 : 900);
break 9;
} while (false);
$l31 = 400;
$t481 = ($l30 < 1);
if ($t481) { break 8; }
F64::run(($l15 + 21528) & 0xFFFFFFFF);
break 8;
} while (false);
$t482 = __loadI6432U((($l35 + 3) & 0xFFFFFFFF));
$t483 = __loadI6432U($l35);
$t484 = ((($t482 << (32 & 63)) | $t483) !== 8243122684748589420);
if ($t484) { break 2; }
do {
$t485 = ($l30 < 1);
if ($t485) { break 1; }
F64::run(($l15 + 21528) & 0xFFFFFFFF);
} while (false);
$t486 = __loadI3216U($l1 + 3012);
$l35 = $t486;
$l31 = (($l35 < 600)) ? 100 : ((($l35 < 800)) ? 400 : 700);
break 7;
} while (false);
$t487 = __loadI32($l35);
$t488 = ($t487 === 1684828002);
if ($t488) { break 5; }
} while (false);
F834::run(($l15 + 376) & 0xFFFFFFFF, ($l15 + 21528) & 0xFFFFFFFF);
$t489 = __loadI64($l15 + 384);
$l22 = $t489;
$t490 = __loadI64($l15 + 376);
$l30 = $t490;
$t491 = __loadI64($l15 + 21544);
$t492 = ($t491 >= 1);
if ($t492) { break 2; }
break 3;
} while (false);
$l2 = ((($l15 + 624) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l21 = $l25;
$l26 = $l33;
$t493 = __loadI328U($l0 + 3049);
$l27 = $t493;
$l36 = $l27;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t494 = ($l21 === 0);
if ($t494) { break 2; }
do {
do {
$t495 = __loadI64((($l26 + 16) & 0xFFFFFFFF));
$l30 = $t495;
$t496 = __loadI64((($l26 + 8) & 0xFFFFFFFF));
$l35 = (int)(($l30 < -6917529027641081856));
$l30 = ($l35) ? ((__shru64($l30, 56)) & 31) : $t496;
$t497 = ($l30 === 10);
if ($t497) { break 1; }
$t498 = ($l30 !== 4);
if ($t498) { break 2; }
$t499 = __loadI32($l26);
$t500 = __loadI32((($l35) ? $l26 : $t499));
$l36 = (($t500 === 1953394534)) ? $l27 : $l36;
break 2;
} while (false);
$t501 = __loadI32($l26);
$t502 = F21::run(($l35) ? $l26 : $t501, 1058235, 10);
$t503 = $t502;
if ($t503) { break 1; }
F2390::run(($l15 + 624) & 0xFFFFFFFF, ($l26 + 24) & 0xFFFFFFFF, $l3, $l4, $l5);
$t504 = __loadI328U($l15 + 624);
$t505 = ($t504 === 0);
if ($t505) { break 1; }
$t506 = __loadI64($l2 + 16);
__storeI64($l15 + 10784, $t506);
$t507 = __loadI64($l2 + 8);
__storeI64($l15 + 10776, $t507);
$t508 = __loadI64($l2);
__storeI64($l15 + 10768, $t508);
F65::run(($l15 + 352) & 0xFFFFFFFF, ($l15 + 10768) & 0xFFFFFFFF);
$t509 = __loadI64($l15 + 368);
$l22 = $t509;
$t510 = __loadI64($l15 + 360);
$l30 = $t510;
$t511 = __loadI32($l15 + 356);
$l35 = $t511;
$t512 = __loadI32($l15 + 352);
$l20 = $t512;
do {
$t513 = __loadI64($l15 + 10784);
$t514 = ($t513 < 1);
if ($t514) { break 1; }
F64::run(($l15 + 10768) & 0xFFFFFFFF);
} while (false);
__storeI64($l15 + 21512, $l30);
__storeI32($l15 + 21508, $l35);
__storeI32($l15 + 21504, $l20);
__storeI64($l15 + 21520, $l22);
F831::run(($l15 + 328) & 0xFFFFFFFF, ($l15 + 21504) & 0xFFFFFFFF);
$t515 = __loadI64($l15 + 344);
$l30 = $t515;
$t516 = __loadI64($l15 + 336);
$l29 = $t516;
$t517 = __loadI32($l15 + 332);
$l20 = $t517;
$t518 = __loadI32($l15 + 328);
$l35 = $t518;
do {
$t519 = ($l22 < 1);
if ($t519) { break 1; }
F64::run(($l15 + 21504) & 0xFFFFFFFF);
} while (false);
__storeI32($l15 + 21532, $l20);
__storeI64($l15 + 21544, $l30);
__storeI64($l15 + 21536, $l29);
__storeI32($l15 + 21528, $l35);
do {
$l20 = (int)(($l30 < -6917529027641081856));
$t520 = ((($l20) ? ((__shru64($l30, 56)) & 31) : $l29) !== 6);
if ($t520) { break 1; }
do {
$l35 = ($l20) ? (($l15 + 21528) & 0xFFFFFFFF) : $l35;
$t521 = F21::run($l35, 1055763, 6);
$t522 = ($t521 === 0);
if ($t522) { break 1; }
$t523 = F21::run($l35, 1059957, 6);
$t524 = $t523;
if ($t524) { break 2; }
$l36 = 1;
$t525 = ($l30 < 1);
if ($t525) { break 3; }
F64::run(($l15 + 21528) & 0xFFFFFFFF);
break 3;
} while (false);
$l36 = 0;
$t526 = ($l30 < 1);
if ($t526) { break 2; }
F64::run(($l15 + 21528) & 0xFFFFFFFF);
break 2;
} while (false);
$t527 = F66::run(($l15 + 21528) & 0xFFFFFFFF, 1239216);
$l35 = $t527;
do {
$t528 = ($l30 < 1);
if ($t528) { break 1; }
F64::run(($l15 + 21528) & 0xFFFFFFFF);
} while (false);
$l36 = ($l35 & 1) ? 2 : $l36;
} while (false);
$l21 = __add64($l21, -1);
$l26 = ($l26 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t529 = __loadI64($l14 + 8);
$l22 = $t529;
$l35 = (int)(($l22 === 0));
$t530 = $l35;
if ($t530) { break 10; }
$l26 = (($l24 === 0)) ? 1298624 : $l12;
$t531 = __loadF64($l0 + 2960);
$l44 = $t531;
$t532 = __loadI32($l14);
$l35 = ($l35) ? 1298624 : $t532;
$t533 = __loadI328U($l14 + 24);
$l2 = $t533;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t534 = ($l24 === 0);
if ($t534) { break 1; }
F1227::run(($l15 + 312) & 0xFFFFFFFF, $l26);
$t535 = __loadI64($l15 + 320);
$l21 = $t535;
$t536 = __loadI64($l15 + 312);
$l30 = $t536;
$t537 = !__ltu64($l30, $l21);
if ($t537) { break 7; }
do {
$t538 = F1228::run($l26, $l30, $l21);
$l27 = $t538 & 255;
$t539 = ($l27 === 0);
if ($t539) { break 1; }
F1231::run(($l15 + 624) & 0xFFFFFFFF, $l35, $l22, $l26, $l30, $l21, 0, $l31, $l36, $l44);
do {
$t540 = __loadI328U($l15 + 624);
$t541 = ($t540 !== 1);
if ($t541) { break 1; }
$t542 = __loadI64($l15 + 648);
__storeI64($l15 + 10792, $t542);
$t543 = __loadI64($l15 + 640);
__storeI64($l15 + 10784, $t543);
$t544 = __loadI64($l15 + 632);
__storeI64($l15 + 10776, $t544);
__storeI328($l15 + 10768, 1);
break 6;
} while (false);
F1231::run(($l15 + 624) & 0xFFFFFFFF, $l35, $l22, 1244952, 0, 0, $l27, $l31, $l36, $l44);
do {
$t545 = __loadI328U($l15 + 624);
$t546 = ($t545 !== 1);
if ($t546) { break 1; }
$t547 = __loadI64($l15 + 648);
__storeI64($l15 + 10792, $t547);
$t548 = __loadI64($l15 + 640);
__storeI64($l15 + 10784, $t548);
$t549 = __loadI64($l15 + 632);
__storeI64($l15 + 10776, $t549);
__storeI328($l15 + 10768, 1);
break 6;
} while (false);
$t550 = ($l27 !== 2);
if ($t550) { break 3; }
F1231::run(($l15 + 624) & 0xFFFFFFFF, $l35, $l22, 1244952, 0, 0, 3, $l31, $l36, $l44);
$t551 = __loadI328U($l15 + 624);
$t552 = ($t551 !== 1);
if ($t552) { break 3; }
$t553 = __loadI64($l15 + 648);
__storeI64($l15 + 10792, $t553);
$t554 = __loadI64($l15 + 640);
__storeI64($l15 + 10784, $t554);
$t555 = __loadI64($l15 + 632);
__storeI64($l15 + 10776, $t555);
__storeI328($l15 + 10768, 1);
break 5;
} while (false);
F1231::run(($l15 + 624) & 0xFFFFFFFF, $l35, $l22, $l26, $l30, $l21, 0, $l31, $l36, $l44);
do {
$t556 = __loadI328U($l15 + 624);
$t557 = ($t556 !== 1);
if ($t557) { break 1; }
$t558 = __loadI64($l15 + 648);
__storeI64($l15 + 10792, $t558);
$t559 = __loadI64($l15 + 640);
__storeI64($l15 + 10784, $t559);
$t560 = __loadI64($l15 + 632);
__storeI64($l15 + 10776, $t560);
break 5;
} while (false);
F291::run(($l15 + 288) & 0xFFFFFFFF, $l26);
__storeI32($l15 + 21532, 0);
$t561 = __loadI64($l15 + 304);
$l21 = $t561;
__storeI64($l15 + 21544, $l21);
$t562 = __loadI64($l15 + 296);
$l30 = $t562;
__storeI64($l15 + 21536, $l30);
$t563 = __loadI32($l15 + 288);
$l27 = $t563;
__storeI32($l15 + 21528, $l27);
do {
do {
do {
$t564 = F386::run(1220160, ($l15 + 21528) & 0xFFFFFFFF);
$t565 = (($t564 & 1) === 0);
if ($t565) { break 1; }
$t566 = F292::run(($l15 + 21528) & 0xFFFFFFFF);
$t567 = (($t566 & 1) === 0);
if ($t567) { break 2; }
$l27 = 1;
$t568 = ($l21 < 1);
if ($t568) { break 3; }
F64::run(($l15 + 21528) & 0xFFFFFFFF);
break 3;
} while (false);
$t569 = ($l21 < 1);
if ($t569) { break 9; }
F64::run(($l15 + 21528) & 0xFFFFFFFF);
break 9;
} while (false);
do {
do {
do {
$t570 = F293::run(($l15 + 21528) & 0xFFFFFFFF);
$t571 = $t570 & 1;
if ($t571) { break 1; }
$l12 = (int)(($l21 < -6917529027641081856));
$l27 = ($l12) ? (($l15 + 21528) & 0xFFFFFFFF) : $l27;
$l30 = ($l12) ? ((__shru64($l21, 56)) & 31) : $l30;
$t572 = ($l30 === 12);
if ($t572) { break 2; }
$l12 = 1;
$t573 = ($l30 !== 6);
if ($t573) { break 3; }
$t574 = F21::run($l27, 1055564, 6);
$t575 = $t574;
if ($t575) { break 3; }
$t576 = ($l21 < 1);
if ($t576) { break 9; }
F64::run(($l15 + 21528) & 0xFFFFFFFF);
break 9;
} while (false);
$t577 = ($l21 < 1);
if ($t577) { break 8; }
F64::run(($l15 + 21528) & 0xFFFFFFFF);
break 8;
} while (false);
$t578 = F21::run($l27, 1052484, 12);
$l12 = (int)(($t578 !== 0));
} while (false);
do {
$t579 = ($l21 < 1);
if ($t579) { break 1; }
F64::run(($l15 + 21528) & 0xFFFFFFFF);
} while (false);
$l27 = 3;
$t580 = ($l12 === 0);
if ($t580) { break 6; }
} while (false);
F1231::run(($l15 + 624) & 0xFFFFFFFF, $l35, $l22, 1244952, 0, 0, $l27, $l31, $l36, $l44);
$t581 = __loadI328U($l15 + 624);
$t582 = ($t581 !== 1);
if ($t582) { break 5; }
$t583 = __loadI64($l15 + 648);
__storeI64($l15 + 10792, $t583);
$t584 = __loadI64($l15 + 640);
__storeI64($l15 + 10784, $t584);
$t585 = __loadI64($l15 + 632);
__storeI64($l15 + 10776, $t585);
break 4;
} while (false);
F1231::run(($l15 + 624) & 0xFFFFFFFF, $l35, $l22, 1244952, 0, 0, 3, $l31, $l36, $l44);
$t586 = __loadI328U($l15 + 624);
$t587 = ($t586 !== 1);
if ($t587) { break 2; }
$t588 = __loadI64($l15 + 648);
__storeI64($l15 + 10792, $t588);
$t589 = __loadI64($l15 + 640);
__storeI64($l15 + 10784, $t589);
$t590 = __loadI64($l15 + 632);
__storeI64($l15 + 10776, $t590);
break 3;
} while (false);
$t591 = $l2 & 1;
if ($t591) { break 5; }
break 4;
} while (false);
F1231::run(($l15 + 10768) & 0xFFFFFFFF, $l35, $l22, 1244952, 0, 0, 0, $l31, $l36, $l44);
$t592 = __loadI328U($l15 + 10768);
$t593 = ($t592 !== 1);
if ($t593) { break 15; }
} while (false);
$t594 = __loadF64($l15 + 10776);
$l46 = $t594;
$t595 = __loadF64($l15 + 10784);
$l45 = $t595;
$t596 = __loadF64($l15 + 10792);
$l47 = $t596;
break 16;
} while (false);
$t597 = $l2 & 1;
if ($t597) { break 2; }
} while (false);
__storeI328($l15 + 10768, 0);
break 12;
} while (false);
$l24 = __add64($l24, -1);
$l26 = ($l26 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F64::run(($l15 + 21528) & 0xFFFFFFFF);
} while (false);
$l44 = \unpack('e', \pack('q', $l22))[1];
$l31 = (($l30 !== 1)) ? $l31 : ((($l44 >= (1.0))) ? ((($l44 <= (1000.0))) ? ((($l44 != $l44)) ? 0 : (__sat_u32((__fmin((__fmax($l44, (0.0))), (65535.0)))))) : $l31) : $l31);
break 2;
} while (false);
$l31 = 700;
$t598 = ($l30 < 1);
if ($t598) { break 1; }
F64::run(($l15 + 21528) & 0xFFFFFFFF);
} while (false);
$l21 = __add64($l21, -1);
$l26 = ($l26 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(438312298, 754);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(438312298, 746);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(438312298, 719);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(438312298, 726);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t599 = __loadI32($l0 + 1952);
$l12 = $t599;
$t600 = __loadI64($l0 + 1960);
$l24 = $t600;
} while (false);
$l45 = 0.5;
$t601 = F2395::run((($l24 === 0)) ? 1298624 : $l12, $l24);
$l46 = ($t601 & 1) ? (0.6) : (0.5);
$l47 = 0.7;
} while (false);
$l35 = 0;
__storeI328($l15 + 10760, 0);
__storeF64($l15 + 10752, $l11);
__storeF64($l15 + 10744, $l10);
__storeF64($l15 + 10736, $l7);
__storeF64($l15 + 10728, $l43);
__storeF64($l15 + 10696, $l40);
__storeF64($l15 + 10688, $l9);
__storeF64($l15 + 10680, $l8);
__storeF64($l15 + 10672, $l6);
$t602 = __loadF64($l0 + 2808);
$l44 = $t602;
__storeF64($l15 + 10664, $l44);
__storeF64($l15 + 10720, $l47 * $l44);
__storeF64($l15 + 10712, $l45 * $l44);
__storeF64($l15 + 10704, $l46 * $l44);
$l36 = ((($l15 + 10608) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l21 = $l25;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t603 = ($l21 === 0);
if ($t603) { break 1; }
$l26 = ($l34 + $l35) & 0xFFFFFFFF;
$t604 = __loadI64((($l26 + 16) & 0xFFFFFFFF));
$l30 = $t604;
$t605 = __loadI64((($l26 + 8) & 0xFFFFFFFF));
$l31 = (int)(($l30 < -6917529027641081856));
$l30 = ($l31) ? ((__shru64($l30, 56)) & 31) : $t605;
$l24 = __add64($l30, -3);
$t606 = !__ltu64(1, $l24);
if ($t606) { break 2; }
$t607 = ($l30 !== 11);
if ($t607) { break 3; }
$t608 = __loadI32($l26);
$t609 = F21::run(($l31) ? $l26 : $t608, 1051716, 11);
$t610 = $t609;
if ($t610) { break 3; }
$t611 = __loadI328U((($l26 + 72) & 0xFFFFFFFF));
$t612 = __loadI32((($l26 + 48) & 0xFFFFFFFF));
F2391::run($l0, $l1, ($l15 + 17488) & 0xFFFFFFFF, $l34, $l25, $l26, ($l26 + 24) & 0xFFFFFFFF, $t611, $t612, $l3, $l4, $l5, ($l15 + 10664) & 0xFFFFFFFF);
break 3;
} while (false);
__storeI328($l15 + 10552, 0);
__storeF64($l15 + 10544, $l11);
__storeF64($l15 + 10536, $l10);
__storeF64($l15 + 10528, $l7);
__storeF64($l15 + 10488, $l40);
__storeF64($l15 + 10480, $l9);
__storeF64($l15 + 10472, $l8);
__storeF64($l15 + 10464, $l6);
__storeI64($l15 + 10432, 0);
__storeI64($l15 + 10440, 0);
__storeI64($l15 + 10448, 0);
$t613 = __loadF64($l0 + 2808);
$l9 = $t613;
__storeF64($l15 + 10456, $l9);
__storeF64($l15 + 10512, $l47 * $l9);
__storeF64($l15 + 10504, $l45 * $l9);
__storeF64($l15 + 10496, $l46 * $l9);
$t614 = __loadF64($l0 + 2816);
$l8 = $t614;
$t615 = __loadI328U($l0 + 3050);
__storeF64($l15 + 10520, ($t615) ? ($l9 * $l8) : $l8);
$l36 = ((($l15 + 10352) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l21 = $l25;
$l35 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t616 = ($l21 !== 0);
if ($t616) { break 1; }
do {
$t617 = __loadI328U($l15 + 17488);
$t618 = ($t617 !== 1);
if ($t618) { break 1; }
F2394::run(($l15 + 17488) & 0xFFFFFFFF);
} while (false);
$l21 = 1;
$t619 = __loadI64($l15 + 10440);
$l30 = $t619;
$t620 = __loadI32($l15 + 10432);
$l35 = $t620;
$l26 = $l35;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t621 = !__ltu64($l21, $l30);
if ($t621) { break 3; }
$t622 = F1614::run($l0, $l1, $l26, ($l26 + 24) & 0xFFFFFFFF, ($l15 + 10456) & 0xFFFFFFFF);
$l21 = __add64($l21, 2);
$l26 = ($l26 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l26 = ($l34 + $l35) & 0xFFFFFFFF;
$t623 = F66::run($l26, 1240624);
$t624 = $t623 & 1;
if ($t624) { break 4; }
$t625 = F2393::run($l26);
$t626 = $t625 & 1;
if ($t626) { break 4; }
$t627 = __loadI64((($l26 + 16) & 0xFFFFFFFF));
$l30 = $t627;
$t628 = __loadI64((($l26 + 8) & 0xFFFFFFFF));
$l31 = (int)(($l30 < -6917529027641081856));
$l30 = ($l31) ? ((__shru64($l30, 56)) & 31) : $t628;
$l24 = __add64($l30, -3);
$t629 = !__ltu64(1, $l24);
if ($t629) { break 2; }
$t630 = ($l30 !== 11);
if ($t630) { break 3; }
$t631 = __loadI32($l26);
$t632 = F21::run(($l31) ? $l26 : $t631, 1051716, 11);
$t633 = $t632;
if ($t633) { break 3; }
break 4;
} while (false);
$t634 = __loadI64($l15 + 10448);
F347::run($l35, $l30, $t634);
do {
$t635 = __loadI328U($l0 + 3052);
$t636 = ($t635 !== 6);
if ($t636) { break 1; }
$t637 = F486::run($l3, $l4, 1248024);
$t638 = (($t637 & 1) === 0);
if ($t638) { break 1; }
__storeI328($l0 + 3052, 4);
} while (false);
F1616::run($l0);
break 12;
} while (false);
do {
do {
do {
$t639 = ($l24 & 0xFFFFFFFF);
if ($t639 === 0) { break 1; } elseif ($t639 === 1) { break 2; } else { break 1; }
} while (false);
$t640 = __loadI32($l26);
$t641 = F21::run(($l31) ? $l26 : $t640, 1055687, 3);
$t642 = $t641;
if ($t642) { break 3; }
$t643 = __loadI32($l15 + 10432);
$t644 = __loadI64($l15 + 10440);
$t645 = __loadI64($l15 + 10448);
F347::run($t643, $t644, $t645);
__storeI64($l15 + 10448, 0);
__storeI64($l15 + 10440, 0);
__storeI64($l15 + 10432, 0);
break 2;
} while (false);
$t646 = __loadI32($l26);
$t647 = __loadI32((($l31) ? $l26 : $t646));
$t648 = ($t647 !== 1953394534);
if ($t648) { break 2; }
} while (false);
$t649 = __loadI64($l28);
__storeI64($l15 + 10408, $t649);
$t650 = __loadI64($l28 + 8);
__storeI64($l15 + 10416, $t650);
$t651 = __loadI64($l28 + 16);
__storeI64($l15 + 10424, $t651);
$t652 = __loadF64($l0 + 2808);
$l9 = $t652;
F1790::run(($l15 + 10408) & 0xFFFFFFFF);
$t653 = __loadF64($l0 + 2816);
$l8 = $t653;
$t654 = __loadI3216U($l0 + 3050);
$l31 = $t654;
$t655 = __loadI32($l0 + 3028);
$l27 = $t655;
$t656 = __loadI328U($l0 + 3119);
$l2 = $t656;
$t657 = __loadI328U((($l26 + 72) & 0xFFFFFFFF));
$t658 = __loadI32((($l26 + 48) & 0xFFFFFFFF));
F2391::run($l0, $l1, ($l15 + 17488) & 0xFFFFFFFF, $l34, $l25, $l26, ($l26 + 24) & 0xFFFFFFFF, $t657, $t658, $l3, $l4, $l5, ($l15 + 10456) & 0xFFFFFFFF);
__storeF64($l0 + 2808, $l9);
$t659 = __loadI32($l0 + 1952);
$t660 = __loadI64($l0 + 1960);
$t661 = __loadI64($l0 + 1968);
F347::run($t659, $t660, $t661);
__storeI328($l0 + 3119, $l2);
__storeI32($l0 + 3028, $l27);
__storeI3216($l0 + 3050, $l31);
__storeF64($l0 + 2816, $l8);
$t662 = __loadI64($l15 + 10424);
__storeI64($l28 + 16, $t662);
$t663 = __loadI64($l15 + 10416);
__storeI64($l28 + 8, $t663);
$t664 = __loadI64($l15 + 10408);
__storeI64($l28, $t664);
break 2;
} while (false);
do {
$l31 = ($l26 + 24) & 0xFFFFFFFF;
$t665 = F1361::run($l31);
$t666 = (($t665 & 1) === 0);
if ($t666) { break 1; }
F2390::run(($l15 + 10352) & 0xFFFFFFFF, $l31, $l3, $l4, $l5);
do {
$t667 = __loadI328U($l15 + 10352);
$t668 = ($t667 === 0);
if ($t668) { break 1; }
$t669 = __loadI64($l36 + 16);
__storeI64($l15 + 10400, $t669);
$t670 = __loadI64($l36 + 8);
__storeI64($l15 + 10392, $t670);
$t671 = __loadI64($l36);
__storeI64($l15 + 10384, $t671);
$t672 = __loadI328U((($l26 + 72) & 0xFFFFFFFF));
$t673 = __loadI32((($l26 + 48) & 0xFFFFFFFF));
F2396::run($l0, $l1, ($l15 + 17488) & 0xFFFFFFFF, $l34, $l25, ($l15 + 10432) & 0xFFFFFFFF, $l26, ($l15 + 10384) & 0xFFFFFFFF, $t672, $t673, 1, ($l15 + 10456) & 0xFFFFFFFF);
$t674 = __loadI64($l15 + 10400);
$t675 = ($t674 < 1);
if ($t675) { break 3; }
F64::run(($l15 + 10384) & 0xFFFFFFFF);
break 3;
} while (false);
$t676 = F1614::run($l0, $l1, $l26, 1235584, ($l15 + 10456) & 0xFFFFFFFF);
break 2;
} while (false);
$t677 = __loadI328U((($l26 + 72) & 0xFFFFFFFF));
$t678 = __loadI32((($l26 + 48) & 0xFFFFFFFF));
F2396::run($l0, $l1, ($l15 + 17488) & 0xFFFFFFFF, $l34, $l25, ($l15 + 10432) & 0xFFFFFFFF, $l26, $l31, $t677, $t678, 0, ($l15 + 10456) & 0xFFFFFFFF);
} while (false);
$l21 = __add64($l21, -1);
$l35 = ($l35 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
$t679 = ($l24 & 0xFFFFFFFF);
if ($t679 === 0) { break 1; } elseif ($t679 === 1) { break 2; } else { break 1; }
} while (false);
$t680 = __loadI32($l26);
$t681 = F21::run(($l31) ? $l26 : $t680, 1055687, 3);
$t682 = $t681;
if ($t682) { break 2; }
F2390::run(($l15 + 10608) & 0xFFFFFFFF, ($l26 + 24) & 0xFFFFFFFF, $l3, $l4, $l5);
$l31 = 0;
do {
do {
$t683 = __loadI328U($l15 + 10608);
$t684 = $t683;
if ($t684) { break 1; }
$l30 = 0;
$l24 = 5;
$l26 = 1051849;
$l27 = 0;
break 2;
} while (false);
$t685 = __loadI64($l36 + 16);
__storeI64($l15 + 10600, $t685);
$t686 = __loadI64($l36 + 8);
__storeI64($l15 + 10592, $t686);
$t687 = __loadI64($l36);
__storeI64($l15 + 10584, $t687);
F65::run(($l15 + 264) & 0xFFFFFFFF, ($l15 + 10584) & 0xFFFFFFFF);
$t688 = __loadI64($l15 + 280);
$l22 = $t688;
$t689 = __loadI64($l15 + 272);
$l30 = $t689;
$t690 = __loadI32($l15 + 268);
$l26 = $t690;
$t691 = __loadI32($l15 + 264);
$l27 = $t691;
do {
$t692 = __loadI64($l15 + 10600);
$t693 = ($t692 < 1);
if ($t693) { break 1; }
F64::run(($l15 + 10584) & 0xFFFFFFFF);
} while (false);
__storeI64($l15 + 3968, $l30);
__storeI32($l15 + 3964, $l26);
__storeI32($l15 + 3960, $l27);
__storeI64($l15 + 3976, $l22);
F831::run(($l15 + 240) & 0xFFFFFFFF, ($l15 + 3960) & 0xFFFFFFFF);
$t694 = __loadI64($l15 + 256);
$l30 = $t694;
$t695 = __loadI64($l15 + 248);
$l24 = $t695;
$t696 = __loadI32($l15 + 244);
$l27 = $t696;
$t697 = __loadI32($l15 + 240);
$l26 = $t697;
$t698 = ($l22 < 1);
if ($t698) { break 1; }
F64::run(($l15 + 3960) & 0xFFFFFFFF);
} while (false);
__storeI32($l15 + 10564, $l27);
__storeI32($l15 + 10560, $l26);
__storeI64($l15 + 10576, $l30);
__storeI64($l15 + 10568, $l24);
do {
$l27 = (int)(($l30 < -6917529027641081856));
$l24 = __add64((($l27) ? ((__shru64($l30, 56)) & 31) : $l24), -5);
$t699 = __ltu64(2, $l24);
if ($t699) { break 1; }
do {
do {
do {
do {
$t700 = ($l24 & 0xFFFFFFFF);
if ($t700 === 0) { break 3; } elseif ($t700 === 1) { break 2; } elseif ($t700 === 2) { break 1; } else { break 3; }
} while (false);
do {
$l26 = ($l27) ? (($l15 + 10560) & 0xFFFFFFFF) : $l26;
$t701 = F21::run($l26, 1055786, 7);
$t702 = ($t701 === 0);
if ($t702) { break 1; }
$t703 = F21::run($l26, 1051369, 7);
$t704 = $t703;
if ($t704) { break 5; }
break 4;
} while (false);
do {
$t705 = ($l30 < 1);
if ($t705) { break 1; }
F64::run(($l15 + 10560) & 0xFFFFFFFF);
} while (false);
__storeI3216($l0 + 3050, 257);
__storeI64($l0 + 2816, 4608533498688228557);
break 6;
} while (false);
$t706 = F21::run(($l27) ? (($l15 + 10560) & 0xFFFFFFFF) : $l26, 1050758, 6);
$l31 = (int)(($t706 === 0));
break 3;
} while (false);
$t707 = F21::run(($l27) ? (($l15 + 10560) & 0xFFFFFFFF) : $l26, 1051849, 5);
$t708 = $t707;
if ($t708) { break 2; }
} while (false);
do {
$t709 = ($l30 < 1);
if ($t709) { break 1; }
F64::run(($l15 + 10560) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 3050, $l42);
__storeF64($l0 + 2816, $l41);
$t710 = __loadI328U($l1 + 3051);
__storeI328($l0 + 3051, $t710);
break 3;
} while (false);
do {
$t711 = ($l30 < 1);
if ($t711) { break 1; }
F64::run(($l15 + 10560) & 0xFFFFFFFF);
} while (false);
$t712 = ($l31 === 0);
if ($t712) { break 2; }
do {
$t713 = __loadI328U($l15 + 17488);
$t714 = ($t713 === 0);
if ($t714) { break 1; }
$t715 = __loadF64($l15 + 20312);
__storeF64($l0 + 2816, $t715);
$t716 = __loadI3216U($l15 + 20546);
__storeI3216($l0 + 3050, $t716);
break 3;
} while (false);
__storeI328($l0 + 3050, $l42);
__storeF64($l0 + 2816, $l41);
$t717 = __loadI328U($l1 + 3051);
__storeI328($l0 + 3051, $t717);
break 2;
} while (false);
$t718 = __loadI32($l26);
$t719 = __loadI32((($l31) ? $l26 : $t718));
$t720 = ($t719 !== 1953394534);
if ($t720) { break 1; }
$t721 = __loadI64($l28);
__storeI64($l15 + 10640, $t721);
$t722 = __loadI64($l28 + 8);
__storeI64($l15 + 10648, $t722);
$t723 = __loadI64($l28 + 16);
__storeI64($l15 + 10656, $t723);
$t724 = __loadF64($l0 + 2808);
$l44 = $t724;
F1790::run(($l15 + 10640) & 0xFFFFFFFF);
$t725 = __loadI3216U($l0 + 3012);
$l31 = $t725;
$t726 = __loadI328U($l0 + 3049);
$l27 = $t726;
$t727 = __loadI328U($l0 + 3101);
$l2 = $t727;
$t728 = __loadI328U((($l26 + 72) & 0xFFFFFFFF));
$t729 = __loadI32((($l26 + 48) & 0xFFFFFFFF));
F2391::run($l0, $l1, ($l15 + 17488) & 0xFFFFFFFF, $l33, $l25, $l26, ($l26 + 24) & 0xFFFFFFFF, $t728, $t729, $l3, $l4, $l5, ($l15 + 10664) & 0xFFFFFFFF);
__storeF64($l0 + 2808, $l44);
$t730 = __loadI32($l0 + 1952);
$t731 = __loadI64($l0 + 1960);
$t732 = __loadI64($l0 + 1968);
F347::run($t730, $t731, $t732);
__storeI328($l0 + 3101, $l2);
__storeI328($l0 + 3049, $l27);
__storeI3216($l0 + 3012, $l31);
$t733 = __loadI64($l15 + 10656);
__storeI64($l28 + 16, $t733);
$t734 = __loadI64($l15 + 10648);
__storeI64($l28 + 8, $t734);
$t735 = __loadI64($l15 + 10640);
__storeI64($l28, $t735);
} while (false);
$l21 = __add64($l21, -1);
$l35 = ($l35 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F2390::run(($l15 + 14216) & 0xFFFFFFFF, ($l26 + 24) & 0xFFFFFFFF, $l3, $l4, $l5);
do {
do {
$t736 = __loadI328U($l15 + 14216);
$t737 = $t736;
if ($t737) { break 1; }
$l30 = 0;
$l24 = 5;
$l36 = 0;
$l31 = 1051849;
break 2;
} while (false);
$t738 = __loadI64($l27 + 16);
__storeI64($l15 + 14208, $t738);
$t739 = __loadI64($l27 + 8);
__storeI64($l15 + 14200, $t739);
$t740 = __loadI64($l27);
__storeI64($l15 + 14192, $t740);
F65::run(($l15 + 504) & 0xFFFFFFFF, ($l15 + 14192) & 0xFFFFFFFF);
$t741 = __loadI64($l15 + 520);
$l22 = $t741;
$t742 = __loadI64($l15 + 512);
$l30 = $t742;
$t743 = __loadI32($l15 + 508);
$l31 = $t743;
$t744 = __loadI32($l15 + 504);
$l36 = $t744;
do {
$t745 = __loadI64($l15 + 14208);
$t746 = ($t745 < 1);
if ($t746) { break 1; }
F64::run(($l15 + 14192) & 0xFFFFFFFF);
} while (false);
__storeI64($l15 + 7152, $l30);
__storeI32($l15 + 7148, $l31);
__storeI32($l15 + 7144, $l36);
__storeI64($l15 + 7160, $l22);
F831::run(($l15 + 480) & 0xFFFFFFFF, ($l15 + 7144) & 0xFFFFFFFF);
$t747 = __loadI64($l15 + 496);
$l30 = $t747;
$t748 = __loadI64($l15 + 488);
$l24 = $t748;
$t749 = __loadI32($l15 + 484);
$l36 = $t749;
$t750 = __loadI32($l15 + 480);
$l31 = $t750;
$t751 = ($l22 < 1);
if ($t751) { break 1; }
F64::run(($l15 + 7144) & 0xFFFFFFFF);
} while (false);
__storeI32($l15 + 14172, $l36);
__storeI64($l15 + 14184, $l30);
__storeI64($l15 + 14176, $l24);
__storeI32($l15 + 14168, $l31);
do {
do {
$l36 = (int)(($l30 < -6917529027641081856));
$l24 = __add64((($l36) ? ((__shru64($l30, 56)) & 31) : $l24), -5);
$t752 = __ltu64(7, $l24);
if ($t752) { break 1; }
$l31 = ($l36) ? (($l15 + 14168) & 0xFFFFFFFF) : $l31;
do {
do {
do {
do {
do {
$t753 = ($l24 & 0xFFFFFFFF);
if ($t753 === 0) { break 3; } elseif ($t753 === 1) { break 1; } elseif ($t753 === 2) { break 2; } elseif ($t753 === 3) { break 6; } elseif ($t753 === 4) { break 6; } elseif ($t753 === 5) { break 6; } elseif ($t753 === 6) { break 6; } elseif ($t753 === 7) { break 5; } else { break 3; }
} while (false);
do {
$t754 = F21::run($l31, 1050758, 6);
$t755 = $t754;
if ($t755) { break 1; }
F2397::run(($l15 + 17488) & 0xFFFFFFFF, $l1, $l18, $l25, ($l15 + 17384) & 0xFFFFFFFF);
} while (false);
$t756 = __loadI6432U((($l31 + 2) & 0xFFFFFFFF));
$t757 = __loadI6432U($l31);
$t758 = ((($t756 << (32 & 63)) | $t757) === 8390880614927459698);
if ($t758) { break 3; }
break 5;
} while (false);
$t759 = __loadI6432U((($l31 + 3) & 0xFFFFFFFF));
$t760 = __loadI6432U($l31);
$l24 = ($t759 << (32 & 63)) | $t760;
$t761 = ($l24 === 7809639177727340137);
if ($t761) { break 2; }
$t762 = ($l24 === 8388361560772865641);
if ($t762) { break 2; }
break 4;
} while (false);
$t763 = __loadI6432U((($l31 + 1) & 0xFFFFFFFF));
$t764 = __loadI6432U($l31);
$t765 = ((($t763 << (32 & 63)) | $t764) !== 8387236799033077365);
if ($t765) { break 3; }
} while (false);
F2398::run($l0, $l1, ($l15 + 17488) & 0xFFFFFFFF, ($l15 + 14168) & 0xFFFFFFFF);
$t766 = ($l30 < 1);
if ($t766) { break 4; }
F64::run(($l15 + 14168) & 0xFFFFFFFF);
break 4;
} while (false);
$t767 = F21::run($l31, 1053468, 12);
$t768 = ($t767 === 0);
if ($t768) { break 2; }
} while (false);
$t769 = ($l30 < 1);
if ($t769) { break 2; }
F64::run(($l15 + 14168) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t770 = ($l30 < 1);
if ($t770) { break 1; }
F64::run(($l15 + 14168) & 0xFFFFFFFF);
} while (false);
$t771 = __loadI328U((($l26 + 72) & 0xFFFFFFFF));
$t772 = __loadI32((($l26 + 48) & 0xFFFFFFFF));
F2399::run(($l15 + 11040) & 0xFFFFFFFF, $l1, $l34, $l25, $l6, $l7, $l8, $l9, 0, $t771, $t772);
__copy($__bloodpdfEngineM, $l39, ($l15 + 11040) & 0xFFFFFFFF, 3128);
__storeI328($l15 + 4008, 1);
__copy($__bloodpdfEngineM, $l17, ($l15 + 624) & 0xFFFFFFFF, 3135);
F2398::run($l0, $l1, ($l15 + 4008) & 0xFFFFFFFF, 1235608);
F2394::run(($l15 + 4008) & 0xFFFFFFFF);
} while (false);
$l21 = __add64($l21, -1);
$l35 = ($l35 + 80) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
$__bloodpdfEngineG0 = ($l15 + 21552) & 0xFFFFFFFF;
return $l13;
}
}
