<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F815 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l4 = ($__bloodpdfEngineG0 - 4016) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = __loadI64($l0 + 264);
$t1 = __loadI32($l1 + 84);
$l5 = $t1;
$l6 = $l5;
$t2 = !__ltu64($l6, $t0);
if ($t2) { break 1; }
do {
do {
$t3 = __loadI32($l0 + 256);
$l7 = ($t3 + (__mul32($l5, 3128))) & 0xFFFFFFFF;
$t4 = __loadI328U($l7 + 3036);
$t5 = $t4;
if ($t5) { break 1; }
$l8 = 2294967296;
break 2;
} while (false);
$t6 = __loadI32($l7 + 2984);
$l8 = $t6;
} while (false);
$l9 = ($l0 + 1472) & 0xFFFFFFFF;
$l10 = 0;
$l11 = 0;
do {
$t7 = __loadI64($l0 + 1624);
$t8 = !__ltu64($l2, $t7);
if ($t8) { break 1; }
$t9 = __loadI32($l0 + 1616);
$l12 = ($t9 + (__mul32($l2, 28))) & 0xFFFFFFFF;
$t10 = __loadI32((($l12 + 20) & 0xFFFFFFFF));
__storeI32($l1 + 80, $t10);
$l11 = 0;
$t11 = __loadI328U((($l12 + 26) & 0xFFFFFFFF));
$t12 = ($t11 !== 1);
if ($t12) { break 1; }
$t13 = __loadI32((($l12 + 16) & 0xFFFFFFFF));
$l11 = (int)(($t13 !== 0));
} while (false);
F816::run(($l4 + 328) & 0xFFFFFFFF, $l9, $l2);
$t14 = __loadI64($l4 + 344);
$l13 = $t14;
__storeI64($l4 + 3984, $l13);
$t15 = __loadI64($l4 + 336);
$l14 = $t15;
__storeI64($l4 + 3976, $l14);
$t16 = __loadI32($l4 + 332);
__storeI32($l4 + 3972, $t16);
$t17 = __loadI32($l4 + 328);
$l15 = $t17;
__storeI32($l4 + 3968, $l15);
do {
$t18 = __loadI328S($l7 + 3125);
$l12 = $t18;
$t19 = ($l12 === 0);
if ($t19) { break 1; }
$l10 = $l12;
$t20 = (__s32($l12) > __s32(0));
if ($t20) { break 1; }
do {
$l12 = (int)(($l13 < -6917529027641081856));
$t21 = ((($l12) ? ((__shru64($l13, 56)) & 31) : $l14) === 2);
if ($t21) { break 1; }
$l10 = 0;
break 2;
} while (false);
$l10 = 0;
$t22 = __loadI328U((($l12) ? (($l4 + 3968) & 0xFFFFFFFF) : $l15));
$t23 = ($t22 !== 104);
if ($t23) { break 1; }
$t24 = __loadI328U(((((($l13 < -6917529027641081856)) ? (($l4 + 3968) & 0xFFFFFFFF) : $l15) + 1) & 0xFFFFFFFF));
$l12 = $t24;
$l10 = ((((($l12 + 4294967247) & 0xFFFFFFFF) & 255) < 6)) ? (($l12 + 4294967248) & 0xFFFFFFFF) : 0;
} while (false);
do {
$t25 = __loadI64((($l7 + 2368) & 0xFFFFFFFF));
$l16 = $t25;
$l17 = (int)(($l16 === 0));
$t26 = ($l17 === 0);
if ($t26) { break 1; }
$l18 = 0;
$l19 = 0;
break 3;
} while (false);
$t27 = __loadI32($l7 + 2360);
$l20 = $t27;
$l19 = 0;
$l21 = 0;
$l18 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t28 = ($l21 === $l16);
if ($t28) { break 3; }
$l12 = ($l20 + (__mul32((($l21 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$t29 = __loadI64((($l12 + 32) & 0xFFFFFFFF));
$l22 = $t29;
$l23 = 0;
$l24 = ($l12 + 24) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = __mul32((($l23 & 0xFFFFFFFF)), 112);
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t30 = ($l22 === $l23);
if ($t30) { break 3; }
do {
do {
$t31 = __loadI32($l24);
$l25 = ($t31 + $l12) & 0xFFFFFFFF;
$t32 = __loadI328U($l25);
$t33 = $t32;
if ($t33) { break 1; }
$t34 = __loadI64((($l25 + 24) & 0xFFFFFFFF));
$l26 = $t34;
$t35 = __loadI64((($l25 + 16) & 0xFFFFFFFF));
$l27 = (int)(($l26 < -6917529027641081856));
$l26 = __add64((($l27) ? ((__shru64($l26, 56)) & 31) : $t35), -17);
$t36 = __ltu64(1, $l26);
if ($t36) { break 1; }
$l23 = __add64($l23, 1);
$t37 = ($l26 & 0xFFFFFFFF);
if ($t37 === 0) { break 2; } elseif ($t37 === 1) { break 4; } else { break 2; }
} while (false);
$l23 = __add64($l23, 1);
$l12 = ($l12 + 112) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t38 = __loadI32($l25 + 8);
$t39 = F21::run(($l27) ? (($l25 + 8) & 0xFFFFFFFF) : $t38, 1060304, 17);
$l19 = ((int)(($t39 === 0))) | $l19;
continue 3;
} while (false);
$t40 = __loadI32($l25 + 8);
$t41 = F21::run(($l27) ? (($l25 + 8) & 0xFFFFFFFF) : $t40, 1060342, 18);
$l18 = ((int)(($t41 === 0))) | $l18;
continue 2;
} while (false);
break;
}
$l21 = __add64($l21, 1);
continue 1;
}
} while (false);
F48::run(1183932733, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t42 = __loadI64($l0 + 264);
$t43 = !__ltu64($l6, $t42);
if ($t43) { break 1; }
do {
$t44 = __loadI32($l0 + 256);
$l12 = ($t44 + (__mul32($l5, 3128))) & 0xFFFFFFFF;
$t45 = __loadI64((($l12 + 1320) & 0xFFFFFFFF));
$l23 = $t45;
$t46 = __loadI64((($l12 + 1312) & 0xFFFFFFFF));
$t47 = (((($l23 < -6917529027641081856)) ? ((__shru64($l23, 56)) & 31) : $t46) === 0);
if ($t47) { break 1; }
$t48 = F147::run($l1, ($l0 + 3080) & 0xFFFFFFFF);
} while (false);
do {
$t49 = ((int)(($l8 !== 2294967296))) | $l11;
if ($t49) { break 1; }
$t50 = $l10 & 255;
if ($t50) { break 1; }
$t51 = __loadI64($l3 + 16);
$l23 = $t51;
$t52 = __loadI64($l3 + 8);
$t53 = (($l16 | ((($l23 < -6917529027641081856)) ? ((__shru64($l23, 56)) & 31) : $t52)) !== 0);
if ($t53) { break 1; }
$t54 = ($l13 < 1);
if ($t54) { break 10; }
F64::run(($l4 + 3968) & 0xFFFFFFFF);
break 10;
} while (false);
do {
$t55 = ($l11 === 0);
if ($t55) { break 1; }
F673::run(($l4 + 3912) & 0xFFFFFFFF, $l9, $l2, 1234600);
$t56 = __loadI328U($l4 + 3912);
$t57 = ($t56 === 0);
if ($t57) { break 3; }
$t58 = __loadI64($l4 + 3936);
__storeI64($l4 + 3960, $t58);
$t59 = __loadI64($l4 + 3928);
__storeI64($l4 + 3952, $t59);
$t60 = __loadI64($l4 + 3920);
__storeI64($l4 + 3944, $t60);
F65::run(($l4 + 304) & 0xFFFFFFFF, ($l4 + 3944) & 0xFFFFFFFF);
$t61 = __loadI64($l4 + 320);
$l23 = $t61;
__storeI64($l4 + 3904, $l23);
$t62 = __loadI64($l4 + 312);
$l26 = $t62;
__storeI64($l4 + 3896, $l26);
$t63 = __loadI64($l4 + 304);
__storeI64($l4 + 3888, $t63);
$t64 = __loadI64($l4 + 3960);
$t65 = ($t64 < 1);
if ($t65) { break 5; }
F64::run(($l4 + 3944) & 0xFFFFFFFF);
break 5;
} while (false);
$l26 = 0;
__storeI64($l4 + 3892, 0);
__storeI32($l4 + 3888, 1097345);
__storeI64($l4 + 3900, 0);
__storeI32($l4 + 3908, 0);
$t66 = ($l13 < 1);
if ($t66) { break 3; }
F64::run(($l4 + 3968) & 0xFFFFFFFF);
break 3;
} while (false);
F48::run(1183932733, 116);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l26 = 0;
__storeI64($l4 + 3892, 0);
__storeI32($l4 + 3888, 1097345);
__storeI64($l4 + 3900, 0);
__storeI32($l4 + 3908, 0);
$l23 = 0;
break 2;
} while (false);
$l23 = 0;
break 2;
} while (false);
$l12 = 0;
do {
$l25 = (int)(($l13 < -6917529027641081856));
$t67 = ((($l25) ? ((__shru64($l13, 56)) & 31) : $l14) !== 1);
if ($t67) { break 1; }
$t68 = __loadI328U((($l25) ? (($l4 + 3968) & 0xFFFFFFFF) : $l15));
$l12 = (int)(($t68 === 97));
} while (false);
do {
$t69 = ($l13 < 1);
if ($t69) { break 1; }
F64::run(($l4 + 3968) & 0xFFFFFFFF);
} while (false);
$t70 = ($l12 === 0);
if ($t70) { break 1; }
F673::run(($l4 + 3832) & 0xFFFFFFFF, $l9, $l2, 1232744);
$t71 = __loadI328U($l4 + 3832);
$t72 = ($t71 === 0);
if ($t72) { break 2; }
$t73 = __loadI64($l4 + 3856);
__storeI64($l4 + 3880, $t73);
$t74 = __loadI64($l4 + 3848);
__storeI64($l4 + 3872, $t74);
$t75 = __loadI64($l4 + 3840);
__storeI64($l4 + 3864, $t75);
F65::run(($l4 + 280) & 0xFFFFFFFF, ($l4 + 3864) & 0xFFFFFFFF);
$t76 = __loadI64($l4 + 296);
__storeI64($l4 + 3824, $t76);
$t77 = __loadI64($l4 + 288);
__storeI64($l4 + 3816, $t77);
$t78 = __loadI64($l4 + 280);
__storeI64($l4 + 3808, $t78);
$t79 = __loadI64($l4 + 3880);
$t80 = ($t79 < 1);
if ($t80) { break 4; }
F64::run(($l4 + 3864) & 0xFFFFFFFF);
break 4;
} while (false);
$t81 = __loadI64($l3 + 16);
$l22 = $t81;
$t82 = __loadI64($l3 + 8);
$t83 = (((($l22 < -6917529027641081856)) ? ((__shru64($l22, 56)) & 31) : $t82) === 0);
if ($t83) { break 2; }
$t84 = __loadI64($l3 + 16);
$l22 = $t84;
__storeI64($l4 + 3824, $l22);
$t85 = __loadI64($l3 + 8);
__storeI64($l4 + 3816, $t85);
$t86 = __loadI64($l3);
__storeI64($l4 + 3808, $t86);
do {
$t87 = ($l22 > 0);
if ($t87) { break 1; }
$t88 = ($l22 !== -5764607523034234880);
if ($t88) { break 4; }
} while (false);
F73::run(($l4 + 3808) & 0xFFFFFFFF);
break 3;
} while (false);
$t89 = __loadI64($l3 + 16);
$l22 = $t89;
__storeI64($l4 + 3824, $l22);
$t90 = __loadI64($l3 + 8);
__storeI64($l4 + 3816, $t90);
$t91 = __loadI64($l3);
__storeI64($l4 + 3808, $t91);
do {
$t92 = ($l22 > 0);
if ($t92) { break 1; }
$t93 = ($l22 !== -5764607523034234880);
if ($t93) { break 3; }
} while (false);
F73::run(($l4 + 3808) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l4 + 3812, 0);
__storeI32($l4 + 3808, 1097345);
__storeI64($l4 + 3820, 0);
__storeI32($l4 + 3828, 0);
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t94 = ($l8 !== 2294967296);
if ($t94) { break 1; }
$t95 = (((($l23 < -6917529027641081856)) ? ((__shru64($l23, 56)) & 31) : $l26) !== 0);
if ($t95) { break 1; }
$t96 = $l10 & 255;
if ($t96) { break 1; }
$t97 = __loadI64($l4 + 3824);
$l22 = $t97;
$t98 = __loadI64($l4 + 3816);
$t99 = (($l16 | ((($l22 < -6917529027641081856)) ? ((__shru64($l22, 56)) & 31) : $t98)) === 0);
if ($t99) { break 2; }
} while (false);
$l27 = ($l0 + 3080) & 0xFFFFFFFF;
$t100 = F147::run($l1, $l27);
$l22 = $t100;
$t101 = __loadI64($l0 + 3088);
$l21 = $t101;
$t102 = !__ltu64($l22, $l21);
if ($t102) { break 5; }
$t103 = __loadI32($l0 + 3080);
$l12 = $t103;
do {
$t104 = __loadI64($l0 + 3096);
$t105 = ($t104 !== 0);
if ($t105) { break 1; }
__storeI64($l4 + 4008, 0);
__storeI64($l4 + 4000, $l21);
__storeI32($l4 + 3996, 0);
__storeI32($l4 + 3992, $l12);
F148::run(($l4 + 3992) & 0xFFFFFFFF, $l21, $l21, 2367865467);
$t106 = __loadI32($l4 + 3992);
$l12 = $t106;
$t107 = __loadI64($l4 + 4000);
$l21 = $t107;
$t108 = __loadI64($l4 + 4008);
__storeI64($l0 + 3096, $t108);
__storeI64($l0 + 3088, $l21);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l12);
} while (false);
$l25 = ($l22 & 0xFFFFFFFF);
__storeI32((((($l12 + (__mul32($l25, 696))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF), $l8);
$t109 = (((int)((((($l23 < -6917529027641081856)) ? ((__shru64($l23, 56)) & 31) : $l26) === 0))) === 0);
if ($t109) { break 2; }
$t110 = ($l23 < 1);
if ($t110) { break 3; }
F64::run(($l4 + 3888) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t111 = ($l22 < 1);
if ($t111) { break 1; }
F64::run(($l4 + 3808) & 0xFFFFFFFF);
} while (false);
$t112 = ($l23 < 1);
if ($t112) { break 6; }
F64::run(($l4 + 3888) & 0xFFFFFFFF);
break 6;
} while (false);
$t113 = __loadI64($l0 + 3088);
$l23 = $t113;
$t114 = !__ltu64($l22, $l23);
if ($t114) { break 2; }
$t115 = __loadI32($l0 + 3080);
$l12 = $t115;
do {
$t116 = __loadI64($l0 + 3096);
$t117 = ($t116 !== 0);
if ($t117) { break 1; }
__storeI64($l4 + 4008, 0);
__storeI64($l4 + 4000, $l23);
__storeI32($l4 + 3996, 0);
__storeI32($l4 + 3992, $l12);
F148::run(($l4 + 3992) & 0xFFFFFFFF, $l23, $l23, 2367865467);
$t118 = __loadI32($l4 + 3992);
$l12 = $t118;
$t119 = __loadI64($l4 + 4000);
$l23 = $t119;
$t120 = __loadI64($l4 + 4008);
__storeI64($l0 + 3096, $t120);
__storeI64($l0 + 3088, $l23);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l12);
} while (false);
$l24 = ($l12 + (__mul32($l25, 696))) & 0xFFFFFFFF;
$l12 = ($l24 + 288) & 0xFFFFFFFF;
do {
$t121 = __loadI64((($l24 + 304) & 0xFFFFFFFF));
$t122 = ($t121 < 1);
if ($t122) { break 1; }
F64::run($l12);
} while (false);
$t123 = __loadI64($l4 + 3904);
__storeI64($l12 + 16, $t123);
$t124 = __loadI64($l4 + 3896);
__storeI64($l12 + 8, $t124);
$t125 = __loadI64($l4 + 3888);
__storeI64($l12, $t125);
} while (false);
do {
do {
do {
$t126 = __loadI64($l4 + 3824);
$l23 = $t126;
$t127 = __loadI64($l4 + 3816);
$t128 = (((($l23 < -6917529027641081856)) ? ((__shru64($l23, 56)) & 31) : $t127) === 0);
if ($t128) { break 1; }
$t129 = __loadI64($l0 + 3088);
$l23 = $t129;
$t130 = !__ltu64($l22, $l23);
if ($t130) { break 3; }
$t131 = __loadI32($l0 + 3080);
$l12 = $t131;
do {
$t132 = __loadI64($l0 + 3096);
$t133 = ($t132 !== 0);
if ($t133) { break 1; }
__storeI64($l4 + 4008, 0);
__storeI64($l4 + 4000, $l23);
__storeI32($l4 + 3996, 0);
__storeI32($l4 + 3992, $l12);
F148::run(($l4 + 3992) & 0xFFFFFFFF, $l23, $l23, 2367865467);
$t134 = __loadI32($l4 + 3992);
$l12 = $t134;
$t135 = __loadI64($l4 + 4000);
$l23 = $t135;
$t136 = __loadI64($l4 + 4008);
__storeI64($l0 + 3096, $t136);
__storeI64($l0 + 3088, $l23);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l12);
} while (false);
$l24 = ($l12 + (__mul32($l25, 696))) & 0xFFFFFFFF;
$l12 = ($l24 + 264) & 0xFFFFFFFF;
do {
$t137 = __loadI64((($l24 + 280) & 0xFFFFFFFF));
$t138 = ($t137 < 1);
if ($t138) { break 1; }
F64::run($l12);
} while (false);
$t139 = __loadI64($l4 + 3824);
__storeI64($l12 + 16, $t139);
$t140 = __loadI64($l4 + 3816);
__storeI64($l12 + 8, $t140);
$t141 = __loadI64($l4 + 3808);
__storeI64($l12, $t141);
break 2;
} while (false);
$t142 = ($l23 < 1);
if ($t142) { break 1; }
F64::run(($l4 + 3808) & 0xFFFFFFFF);
} while (false);
do {
do {
$t143 = $l17;
if ($t143) { break 1; }
F817::run(($l4 + 256) & 0xFFFFFFFF, $l9, $l2);
__storeI32($l4 + 612, 0);
$t144 = __loadI64($l4 + 272);
__storeI64($l4 + 624, $t144);
$t145 = __loadI64($l4 + 264);
__storeI64($l4 + 616, $t145);
$t146 = __loadI32($l4 + 256);
__storeI32($l4 + 608, $t146);
F65::run(($l4 + 232) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF);
$t147 = __loadI64($l4 + 248);
$l23 = $t147;
$t148 = __loadI64($l4 + 240);
$l26 = $t148;
$t149 = __loadI32($l4 + 236);
$l20 = $t149;
$t150 = __loadI32($l4 + 232);
$l3 = $t150;
do {
$t151 = __loadI64($l4 + 624);
$t152 = ($t151 < 1);
if ($t152) { break 1; }
F64::run(($l4 + 608) & 0xFFFFFFFF);
} while (false);
$t153 = __loadI64($l0 + 3088);
$l21 = $t153;
$t154 = !__ltu64($l22, $l21);
if ($t154) { break 2; }
$t155 = __loadI32($l0 + 3080);
$l12 = $t155;
do {
$t156 = __loadI64($l0 + 3096);
$t157 = ($t156 !== 0);
if ($t157) { break 1; }
__storeI64($l4 + 4008, 0);
__storeI64($l4 + 4000, $l21);
__storeI32($l4 + 3996, 0);
__storeI32($l4 + 3992, $l12);
F148::run(($l4 + 3992) & 0xFFFFFFFF, $l21, $l21, 2367865467);
$t158 = __loadI32($l4 + 3992);
$l12 = $t158;
$t159 = __loadI64($l4 + 4000);
$l21 = $t159;
$t160 = __loadI64($l4 + 4008);
__storeI64($l0 + 3096, $t160);
__storeI64($l0 + 3088, $l21);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l12);
} while (false);
$l12 = ($l12 + (__mul32($l25, 696))) & 0xFFFFFFFF;
$l24 = ($l12 + 384) & 0xFFFFFFFF;
do {
$l1 = ($l12 + 400) & 0xFFFFFFFF;
$t161 = __loadI64($l1);
$t162 = ($t161 < 1);
if ($t162) { break 1; }
F64::run($l24);
} while (false);
__storeI64($l1, $l23);
__storeI64((($l12 + 392) & 0xFFFFFFFF), $l26);
__storeI32((($l12 + 388) & 0xFFFFFFFF), $l20);
__storeI32($l24, $l3);
} while (false);
do {
do {
$t163 = (($l18 & 1) === 0);
if ($t163) { break 1; }
F818::run(($l4 + 208) & 0xFFFFFFFF, $l0, $l2, 1);
$t164 = __loadI64($l0 + 3088);
$l21 = $t164;
$t165 = !__ltu64($l22, $l21);
if ($t165) { break 2; }
$t166 = __loadI32($l0 + 3080);
$l12 = $t166;
$t167 = __loadI64($l4 + 224);
$l23 = $t167;
$t168 = __loadI64($l4 + 216);
$l26 = $t168;
$t169 = __loadI32($l4 + 212);
$l20 = $t169;
$t170 = __loadI32($l4 + 208);
$l18 = $t170;
do {
$t171 = __loadI64($l0 + 3096);
$t172 = ($t171 !== 0);
if ($t172) { break 1; }
__storeI64($l4 + 4008, 0);
__storeI64($l4 + 4000, $l21);
__storeI32($l4 + 3996, 0);
__storeI32($l4 + 3992, $l12);
F148::run(($l4 + 3992) & 0xFFFFFFFF, $l21, $l21, 2367865467);
$t173 = __loadI32($l4 + 3992);
$l12 = $t173;
$t174 = __loadI64($l4 + 4000);
$l21 = $t174;
$t175 = __loadI64($l4 + 4008);
__storeI64($l0 + 3096, $t175);
__storeI64($l0 + 3088, $l21);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l12);
} while (false);
$l12 = ($l12 + (__mul32($l25, 696))) & 0xFFFFFFFF;
$l24 = ($l12 + 408) & 0xFFFFFFFF;
do {
$l3 = ($l12 + 424) & 0xFFFFFFFF;
$t176 = __loadI64($l3);
$t177 = ($t176 < 1);
if ($t177) { break 1; }
F64::run($l24);
} while (false);
__storeI64($l3, $l23);
__storeI64((($l12 + 416) & 0xFFFFFFFF), $l26);
__storeI32((($l12 + 412) & 0xFFFFFFFF), $l20);
__storeI32($l24, $l18);
} while (false);
do {
do {
$t178 = (($l19 & 1) === 0);
if ($t178) { break 1; }
F818::run(($l4 + 184) & 0xFFFFFFFF, $l0, $l2, 0);
$t179 = __loadI64($l0 + 3088);
$l21 = $t179;
$t180 = !__ltu64($l22, $l21);
if ($t180) { break 2; }
$t181 = __loadI32($l0 + 3080);
$l12 = $t181;
$t182 = __loadI64($l4 + 200);
$l23 = $t182;
$t183 = __loadI64($l4 + 192);
$l26 = $t183;
$t184 = __loadI32($l4 + 188);
$l20 = $t184;
$t185 = __loadI32($l4 + 184);
$l18 = $t185;
do {
$t186 = __loadI64($l0 + 3096);
$t187 = ($t186 !== 0);
if ($t187) { break 1; }
__storeI64($l4 + 4008, 0);
__storeI64($l4 + 4000, $l21);
__storeI32($l4 + 3996, 0);
__storeI32($l4 + 3992, $l12);
F148::run(($l4 + 3992) & 0xFFFFFFFF, $l21, $l21, 2367865467);
$t188 = __loadI32($l4 + 3992);
$l12 = $t188;
$t189 = __loadI64($l4 + 4000);
$l21 = $t189;
$t190 = __loadI64($l4 + 4008);
__storeI64($l0 + 3096, $t190);
__storeI64($l0 + 3088, $l21);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l12);
} while (false);
$l12 = ($l12 + (__mul32($l25, 696))) & 0xFFFFFFFF;
$l24 = ($l12 + 432) & 0xFFFFFFFF;
do {
$l19 = ($l12 + 448) & 0xFFFFFFFF;
$t191 = __loadI64($l19);
$t192 = ($t191 < 1);
if ($t192) { break 1; }
F64::run($l24);
} while (false);
__storeI64($l19, $l23);
__storeI64((($l12 + 440) & 0xFFFFFFFF), $l26);
__storeI32((($l12 + 436) & 0xFFFFFFFF), $l20);
__storeI32($l24, $l18);
} while (false);
$t193 = (($l10 & 255) === 0);
if ($t193) { break 8; }
do {
$t194 = __loadI64($l0 + 3088);
$l23 = $t194;
$t195 = !__ltu64($l22, $l23);
if ($t195) { break 1; }
$t196 = __loadI32($l0 + 3080);
$l12 = $t196;
do {
$t197 = __loadI64($l0 + 3096);
$t198 = ($t197 !== 0);
if ($t198) { break 1; }
__storeI64($l4 + 4008, 0);
__storeI64($l4 + 4000, $l23);
__storeI32($l4 + 3996, 0);
__storeI32($l4 + 3992, $l12);
F148::run(($l4 + 3992) & 0xFFFFFFFF, $l23, $l23, 2367865467);
$t199 = __loadI32($l4 + 3992);
$l12 = $t199;
$t200 = __loadI64($l4 + 4000);
$l23 = $t200;
$t201 = __loadI64($l4 + 4008);
__storeI64($l0 + 3096, $t201);
__storeI64($l0 + 3088, $l23);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l12);
} while (false);
__storeI328((((($l12 + (__mul32($l25, 696))) & 0xFFFFFFFF) + 690) & 0xFFFFFFFF), $l10);
F817::run(($l4 + 160) & 0xFFFFFFFF, $l9, $l2);
__storeI32($l4 + 588, 0);
$t202 = __loadI64($l4 + 176);
__storeI64($l4 + 600, $t202);
$t203 = __loadI64($l4 + 168);
__storeI64($l4 + 592, $t203);
$t204 = __loadI32($l4 + 160);
__storeI32($l4 + 584, $t204);
F65::run(($l4 + 136) & 0xFFFFFFFF, ($l4 + 584) & 0xFFFFFFFF);
$t205 = __loadI64($l4 + 152);
$l23 = $t205;
$t206 = __loadI64($l4 + 144);
$l26 = $t206;
$t207 = __loadI32($l4 + 140);
$l24 = $t207;
$t208 = __loadI32($l4 + 136);
$l20 = $t208;
do {
$t209 = __loadI64($l4 + 600);
$t210 = ($t209 < 1);
if ($t210) { break 1; }
F64::run(($l4 + 584) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3800, $l23);
__storeI64($l4 + 3792, $l26);
__storeI32($l4 + 3788, $l24);
__storeI32($l4 + 3784, $l20);
$t211 = __loadI64((($l7 + 2608) & 0xFFFFFFFF));
$t212 = ($t211 === 0);
if ($t212) { break 8; }
$t213 = __loadI64($l7 + 2616);
__storeI64($l4 + 576, $t213);
$t214 = __loadI64($l7 + 2608);
__storeI64($l4 + 568, $t214);
$t215 = __loadI64($l7 + 2600);
__storeI64($l4 + 560, $t215);
F819::run(($l4 + 560) & 0xFFFFFFFF);
$t216 = __loadI64($l4 + 576);
$l6 = $t216;
$t217 = __loadI64($l4 + 568);
$l13 = $t217;
$t218 = __loadI32($l4 + 560);
$l18 = $t218;
__copy($__bloodpdfEngineM, ($l4 + 656) & 0xFFFFFFFF, $l7, 3128);
F135::run(($l4 + 656) & 0xFFFFFFFF);
__storeI64($l4 + 636, 0);
__storeI32($l4 + 632, 1097345);
__storeI64($l4 + 644, 0);
__storeI32($l4 + 652, 0);
$l23 = $l13;
$l12 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t219 = ($l23 === 0);
if ($t219) { break 1; }
$t220 = __loadI328U($l12);
$t221 = $t220;
if ($t221) { break 4; }
$t222 = __loadI64((($l12 + 24) & 0xFFFFFFFF));
$l26 = $t222;
$t223 = __loadI64((($l12 + 16) & 0xFFFFFFFF));
$l24 = (int)(($l26 < -6917529027641081856));
$l26 = ($l24) ? ((__shru64($l26, 56)) & 31) : $t223;
$l21 = __add64($l26, -17);
$t224 = !__ltu64(1, $l21);
if ($t224) { break 2; }
$t225 = ($l26 !== 11);
if ($t225) { break 3; }
$l20 = ($l12 + 8) & 0xFFFFFFFF;
$t226 = __loadI32($l20);
$t227 = F21::run(($l24) ? $l20 : $t226, 1060267, 11);
$t228 = $t227;
if ($t228) { break 4; }
$t229 = __loadI32($l4 + 3784);
$t230 = __loadI64($l4 + 3800);
$l26 = $t230;
$l24 = (int)(($l26 < -6917529027641081856));
$t231 = __loadI64($l4 + 3792);
F92::run(($l4 + 632) & 0xFFFFFFFF, ($l24) ? (($l4 + 3784) & 0xFFFFFFFF) : $t229, ($l24) ? ((__shru64($l26, 56)) & 31) : $t231, 2367865467);
break 5;
} while (false);
F807::run(($l4 + 656) & 0xFFFFFFFF);
F820::run($l18, $l13, $l6);
do {
$t232 = __loadI64($l4 + 3800);
$t233 = ($t232 < 1);
if ($t233) { break 1; }
F64::run(($l4 + 3784) & 0xFFFFFFFF);
} while (false);
F65::run($l4, ($l4 + 632) & 0xFFFFFFFF);
$t234 = __loadI64($l4 + 16);
$l23 = $t234;
$t235 = __loadI64($l4 + 8);
$l26 = $t235;
$t236 = __loadI32($l4 + 4);
$l24 = $t236;
$t237 = __loadI32($l4);
$l20 = $t237;
$t238 = __loadI64($l4 + 648);
$t239 = ($t238 < 1);
if ($t239) { break 13; }
F64::run(($l4 + 632) & 0xFFFFFFFF);
break 13;
} while (false);
do {
do {
$t240 = ($l21 & 0xFFFFFFFF);
if ($t240 === 0) { break 2; } elseif ($t240 === 1) { break 1; } else { break 2; }
} while (false);
$l20 = ($l12 + 8) & 0xFFFFFFFF;
$t241 = __loadI32($l20);
$t242 = F21::run(($l24) ? $l20 : $t241, 1060342, 18);
$t243 = $t242;
if ($t243) { break 3; }
F818::run(($l4 + 64) & 0xFFFFFFFF, $l0, $l2, 1);
$t244 = __loadI64($l4 + 80);
$l26 = $t244;
__storeI64($l4 + 552, $l26);
$t245 = __loadI64($l4 + 72);
$l21 = $t245;
__storeI64($l4 + 544, $l21);
$t246 = __loadI32($l4 + 68);
$l20 = $t246;
__storeI32($l4 + 540, $l20);
$t247 = __loadI32($l4 + 64);
$l24 = $t247;
__storeI32($l4 + 536, $l24);
do {
$t248 = __loadI64($l4 + 648);
$l16 = $t248;
$t249 = __loadI64($l4 + 640);
$t250 = ((int)(($l16 !== (PHP_INT_MIN)))) & ((int)((($l16 | $t249) !== 0)));
if ($t250) { break 1; }
$t251 = __ltu64(-6917529027641081857, $l26);
if ($t251) { break 1; }
__storeI64($l4 + 648, $l26);
__storeI64($l4 + 640, $l21);
__storeI32($l4 + 636, $l20);
__storeI32($l4 + 632, $l24);
break 5;
} while (false);
$l20 = (int)(($l26 < -6917529027641081856));
F92::run(($l4 + 632) & 0xFFFFFFFF, ($l20) ? (($l4 + 536) & 0xFFFFFFFF) : $l24, ($l20) ? ((__shru64($l26, 56)) & 31) : $l21, 2367865467);
$t252 = ($l26 < 1);
if ($t252) { break 4; }
$t253 = __loadI64($l4 + 552);
$t254 = ($t253 < 1);
if ($t254) { break 4; }
F64::run(($l4 + 536) & 0xFFFFFFFF);
break 4;
} while (false);
$l20 = ($l12 + 8) & 0xFFFFFFFF;
$t255 = __loadI32($l20);
$t256 = F21::run(($l24) ? $l20 : $t255, 1060304, 17);
$t257 = $t256;
if ($t257) { break 2; }
F818::run(($l4 + 88) & 0xFFFFFFFF, $l0, $l2, 0);
$t258 = __loadI64($l4 + 104);
$l26 = $t258;
__storeI64($l4 + 528, $l26);
$t259 = __loadI64($l4 + 96);
$l21 = $t259;
__storeI64($l4 + 520, $l21);
$t260 = __loadI32($l4 + 92);
$l20 = $t260;
__storeI32($l4 + 516, $l20);
$t261 = __loadI32($l4 + 88);
$l24 = $t261;
__storeI32($l4 + 512, $l24);
do {
$t262 = __loadI64($l4 + 648);
$l16 = $t262;
$t263 = __loadI64($l4 + 640);
$t264 = ((int)(($l16 !== (PHP_INT_MIN)))) & ((int)((($l16 | $t263) !== 0)));
if ($t264) { break 1; }
$t265 = __ltu64(-6917529027641081857, $l26);
if ($t265) { break 1; }
__storeI64($l4 + 648, $l26);
__storeI64($l4 + 640, $l21);
__storeI32($l4 + 636, $l20);
__storeI32($l4 + 632, $l24);
break 4;
} while (false);
$l20 = (int)(($l26 < -6917529027641081856));
F92::run(($l4 + 632) & 0xFFFFFFFF, ($l20) ? (($l4 + 512) & 0xFFFFFFFF) : $l24, ($l20) ? ((__shru64($l26, 56)) & 31) : $l21, 2367865467);
$t266 = ($l26 < 1);
if ($t266) { break 3; }
$t267 = __loadI64($l4 + 528);
$t268 = ($t267 < 1);
if ($t268) { break 3; }
F64::run(($l4 + 512) & 0xFFFFFFFF);
break 3;
} while (false);
$t269 = ($l26 !== 24);
if ($t269) { break 1; }
$l20 = ($l12 + 8) & 0xFFFFFFFF;
$t270 = __loadI32($l20);
$t271 = F21::run(($l24) ? $l20 : $t270, 1060279, 24);
$t272 = $t271;
if ($t272) { break 1; }
F821::run(($l4 + 112) & 0xFFFFFFFF, ($l4 + 3784) & 0xFFFFFFFF);
$t273 = __loadI64($l4 + 128);
$l26 = $t273;
__storeI64($l4 + 504, $l26);
$t274 = __loadI64($l4 + 120);
$l21 = $t274;
__storeI64($l4 + 496, $l21);
$t275 = __loadI32($l4 + 116);
$l20 = $t275;
__storeI32($l4 + 492, $l20);
$t276 = __loadI32($l4 + 112);
$l24 = $t276;
__storeI32($l4 + 488, $l24);
do {
$t277 = __loadI64($l4 + 648);
$l16 = $t277;
$t278 = __loadI64($l4 + 640);
$t279 = ((int)(($l16 !== (PHP_INT_MIN)))) & ((int)((($l16 | $t278) !== 0)));
if ($t279) { break 1; }
$t280 = __ltu64(-6917529027641081857, $l26);
if ($t280) { break 1; }
__storeI64($l4 + 648, $l26);
__storeI64($l4 + 640, $l21);
__storeI32($l4 + 636, $l20);
__storeI32($l4 + 632, $l24);
break 3;
} while (false);
$l20 = (int)(($l26 < -6917529027641081856));
F92::run(($l4 + 632) & 0xFFFFFFFF, ($l20) ? (($l4 + 488) & 0xFFFFFFFF) : $l24, ($l20) ? ((__shru64($l26, 56)) & 31) : $l21, 2367865467);
$t281 = ($l26 < 1);
if ($t281) { break 2; }
$t282 = __loadI64($l4 + 504);
$t283 = ($t282 < 1);
if ($t283) { break 2; }
F64::run(($l4 + 488) & 0xFFFFFFFF);
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 376) & 0xFFFFFFFF, $l12, 112);
F822::run(($l4 + 376) & 0xFFFFFFFF);
F75::run(($l4 + 48) & 0xFFFFFFFF, 0, 0, 0, 112, 2367865467);
$t284 = __loadI64($l4 + 56);
$l26 = $t284;
$t285 = __loadI32($l4 + 48);
$l24 = $t285;
__copy($__bloodpdfEngineM, $l24, ($l4 + 376) & 0xFFFFFFFF, 112);
F823::run(($l4 + 24) & 0xFFFFFFFF, $l0, ($l4 + 656) & 0xFFFFFFFF, $l24, 1, $l2);
$t286 = __loadI64($l4 + 40);
__storeI64($l4 + 368, $t286);
$t287 = __loadI64($l4 + 32);
__storeI64($l4 + 360, $t287);
$t288 = __loadI64($l4 + 24);
__storeI64($l4 + 352, $t288);
F820::run($l24, 1, $l26);
$t289 = __loadI64($l4 + 368);
$l26 = $t289;
do {
$t290 = __loadI64($l4 + 648);
$l21 = $t290;
$t291 = __loadI64($l4 + 640);
$t292 = ((int)(($l21 !== (PHP_INT_MIN)))) & ((int)((($l21 | $t291) !== 0)));
if ($t292) { break 1; }
$t293 = __ltu64(-6917529027641081857, $l26);
if ($t293) { break 1; }
__storeI64($l4 + 648, $l26);
$t294 = __loadI64($l4 + 360);
__storeI64($l4 + 640, $t294);
$t295 = __loadI64($l4 + 352);
__storeI64($l4 + 632, $t295);
break 2;
} while (false);
$t296 = __loadI32($l4 + 352);
$l24 = (int)(($l26 < -6917529027641081856));
$t297 = __loadI64($l4 + 360);
F92::run(($l4 + 632) & 0xFFFFFFFF, ($l24) ? (($l4 + 352) & 0xFFFFFFFF) : $t296, ($l24) ? ((__shru64($l26, 56)) & 31) : $t297, 2367865467);
$t298 = ($l26 < 1);
if ($t298) { break 1; }
$t299 = __loadI64($l4 + 368);
$t300 = ($t299 < 1);
if ($t300) { break 1; }
F64::run(($l4 + 352) & 0xFFFFFFFF);
} while (false);
$l23 = __add64($l23, -1);
$l12 = ($l12 + 112) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(1183932733, 292);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1183932733, 276);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1183932733, 263);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1183932733, 249);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1183932733, 239);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1183932733, 227);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1183932733, 216);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t301 = __loadI64($l0 + 3088);
$l21 = $t301;
$t302 = !__ltu64($l22, $l21);
if ($t302) { break 1; }
$t303 = __loadI32($l0 + 3080);
$l12 = $t303;
do {
$t304 = __loadI64($l0 + 3096);
$t305 = ($t304 !== 0);
if ($t305) { break 1; }
__storeI64($l4 + 4008, 0);
__storeI64($l4 + 4000, $l21);
__storeI32($l4 + 3996, 0);
__storeI32($l4 + 3992, $l12);
F148::run(($l4 + 3992) & 0xFFFFFFFF, $l21, $l21, 2367865467);
$t306 = __loadI32($l4 + 3992);
$l12 = $t306;
$t307 = __loadI64($l4 + 4000);
$l22 = $t307;
$t308 = __loadI64($l4 + 4008);
__storeI64($l0 + 3096, $t308);
__storeI64($l0 + 3088, $l22);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l12);
} while (false);
$l0 = __mul32($l25, 696);
$l12 = ($l12 + $l0) & 0xFFFFFFFF;
$l25 = ($l12 + 360) & 0xFFFFFFFF;
do {
$l18 = ($l12 + 376) & 0xFFFFFFFF;
$t309 = __loadI64($l18);
$t310 = ($t309 < 1);
if ($t310) { break 1; }
F64::run($l25);
} while (false);
__storeI64($l18, $l23);
__storeI64((($l12 + 368) & 0xFFFFFFFF), $l26);
__storeI32((($l12 + 364) & 0xFFFFFFFF), $l24);
__storeI32($l25, $l20);
$t311 = __loadI32($l27);
$t312 = __loadI328U($l7 + 3118);
__storeI328((((($t311 + $l0) & 0xFFFFFFFF) + 689) & 0xFFFFFFFF), $t312);
break 2;
} while (false);
F48::run(1183932733, 398);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 4016) & 0xFFFFFFFF;
}
}
