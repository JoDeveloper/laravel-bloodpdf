<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F216 {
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
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0;
$l36 = 0;
$l4 = ($__bloodpdfEngineG0 - 4304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F184::run(($l4 + 3072) & 0xFFFFFFFF, $l1, 1231712);
F184::run(($l4 + 3016) & 0xFFFFFFFF, $l1, 1247184);
$t0 = __loadI328U($l4 + 3016);
$l5 = $t0;
do {
do {
do {
do {
do {
do {
do {
$t1 = __loadI328U($l4 + 3072);
$l6 = $t1;
$t2 = ($l6 !== 5);
if ($t2) { break 1; }
$t3 = (($l5 & 255) !== 4);
if ($t3) { break 1; }
$t4 = F186::run(($l4 + 3016) & 0xFFFFFFFF);
$t5 = ($t4 === 0);
if ($t5) { break 2; }
F195::run(($l4 + 2960) & 0xFFFFFFFF, ($l4 + 3016) & 0xFFFFFFFF, 0);
F184::run(($l4 + 4248) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1247448);
__storeI64($l4 + 4152, 0);
__storeI64($l4 + 4144, 0);
__storeI64($l4 + 4136, 0);
do {
do {
do {
$t6 = __loadI328U($l4 + 4248);
$l5 = $t6;
$t7 = ($l5 !== 4);
if ($t7) { break 1; }
$t8 = F186::run(($l4 + 4248) & 0xFFFFFFFF);
$l7 = $t8;
$t9 = ($l7 === 0);
if ($t9) { break 2; }
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t10 = ($l7 !== $l8);
if ($t10) { break 1; }
$l5 = ($l4 + 4248) & 0xFFFFFFFF;
break 9;
} while (false);
F195::run(($l4 + 4192) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, $l8);
F191::run(($l4 + 896) & 0xFFFFFFFF, ($l4 + 4192) & 0xFFFFFFFF, 1097345, 0, 0, 0);
$t11 = __loadI64($l4 + 912);
$l9 = $t11;
$t12 = __loadI64($l4 + 904);
$l10 = $t12;
$t13 = __loadI32($l4 + 900);
$l6 = $t13;
$t14 = __loadI32($l4 + 896);
$l11 = $t14;
do {
$t15 = __loadI328U($l4 + 4192);
$t16 = ($t15 < 2);
if ($t16) { break 1; }
F180::run(($l4 + 4192) & 0xFFFFFFFF);
} while (false);
$t17 = F74::run(($l4 + 4136) & 0xFFFFFFFF, 24, 3790437133);
$l5 = $t17;
__storeI64($l5 + 16, $l9);
__storeI64($l5 + 8, $l10);
__storeI32($l5 + 4, $l6);
__storeI32($l5, $l11);
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
$t18 = ($l5 < 2);
if ($t18) { break 2; }
} while (false);
F180::run(($l4 + 4248) & 0xFFFFFFFF);
} while (false);
F2201::run(($l4 + 4192) & 0xFFFFFFFF, ($l4 + 2960) & 0xFFFFFFFF);
$l5 = (($l4 + 3128) & 0xFFFFFFFF) | 4;
$t19 = F186::run(($l4 + 4192) & 0xFFFFFFFF);
$l9 = $t19;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t20 = ($l9 === $l8);
if ($t20) { break 2; }
__storeI64($l5, 0);
__storeI64($l5 + 8, 0);
__storeI32($l5 + 16, 0);
__storeI32($l4 + 3128, 1097345);
$l8 = __add64($l8, 1);
F187::run(($l4 + 3128) & 0xFFFFFFFF, $l8);
$t21 = F74::run(($l4 + 4136) & 0xFFFFFFFF, 24, 3790437133);
$l6 = $t21;
$t22 = __loadI64($l4 + 3144);
__storeI64($l6 + 16, $t22);
$t23 = __loadI64($l4 + 3136);
__storeI64($l6 + 8, $t23);
$t24 = __loadI64($l4 + 3128);
__storeI64($l6, $t24);
continue 1;
}
} while (false);
$t25 = __loadI328U($l4 + 4192);
$t26 = ($t25 <= 1);
if ($t26) { break 5; }
$l5 = ($l4 + 4192) & 0xFFFFFFFF;
break 4;
} while (false);
$t27 = (($l5 & 255) < 2);
if ($t27) { break 2; }
} while (false);
F180::run(($l4 + 3016) & 0xFFFFFFFF);
} while (false);
$t28 = ($l6 < 2);
if ($t28) { break 4; }
break 3;
} while (false);
F180::run($l5);
} while (false);
$t29 = __loadI64($l4 + 4152);
$l12 = $t29;
$t30 = __loadI32($l4 + 4136);
$l13 = $t30;
do {
$t31 = __loadI64($l4 + 4144);
$l10 = $t31;
$t32 = ($l10 !== 0);
if ($t32) { break 1; }
F347::run($l13, 0, $l12);
do {
$t33 = __loadI328U($l4 + 2960);
$t34 = ($t33 < 2);
if ($t34) { break 1; }
F180::run(($l4 + 2960) & 0xFFFFFFFF);
} while (false);
F180::run(($l4 + 3016) & 0xFFFFFFFF);
break 2;
} while (false);
F201::run(($l4 + 4248) & 0xFFFFFFFF, $l1, $l2, $l3);
$t35 = __loadF64($l4 + 4248);
$l14 = $t35;
$t36 = __loadF64($l4 + 4256);
$l15 = $t36;
$t37 = __loadF64($l4 + 4264);
$l16 = $t37;
$t38 = __loadF64($l4 + 4272);
$l17 = $t38;
$t39 = F199::run($l16, $l17);
$t40 = F198::run(1.0, $t39 * (0.38));
$l18 = $t40;
F184::run(($l4 + 2112) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1232144);
$t41 = F197::run(($l4 + 2112) & 0xFFFFFFFF, 0.0);
$l19 = $t41;
do {
$t42 = __loadI328U($l4 + 2112);
$t43 = ($t42 < 2);
if ($t43) { break 1; }
F180::run(($l4 + 2112) & 0xFFFFFFFF);
} while (false);
$l17 = $l17 * (0.5);
$l16 = $l16 * (0.5);
F184::run(($l4 + 4136) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1244760);
$t44 = __loadI328U($l4 + 4144);
$t45 = __loadI328U($l4 + 4136);
$l5 = $t45;
$l6 = (($l5 === 1)) ? $t44 : 2;
$l6 = ((int)((($l6 & 255) === 2))) | $l6;
$l19 = ($l19 + (-90.0)) * (3.141592653589793);
do {
$t46 = ($l5 < 2);
if ($t46) { break 1; }
F180::run(($l4 + 4136) & 0xFFFFFFFF);
} while (false);
$l20 = $l15 + $l17;
$l21 = $l14 + $l16;
$l19 = __fdiv($l19, (180.0));
$l6 = $l6 ^ 1;
$l22 = 0;
$t47 = F186::run(($l4 + 3016) & 0xFFFFFFFF);
$l23 = $t47;
$l15 = 0.0;
$l16 = 0.0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t48 = ($l22 === $l23);
if ($t48) { break 2; }
F195::run(($l4 + 4080) & 0xFFFFFFFF, ($l4 + 3016) & 0xFFFFFFFF, $l22);
F2201::run(($l4 + 3968) & 0xFFFFFFFF, ($l4 + 4080) & 0xFFFFFFFF);
do {
$t49 = __loadI328U($l4 + 4080);
$t50 = ($t49 < 2);
if ($t50) { break 1; }
F180::run(($l4 + 4080) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 4248) & 0xFFFFFFFF, ($l4 + 3968) & 0xFFFFFFFF, 56);
$l8 = 0;
$t51 = F186::run(($l4 + 4248) & 0xFFFFFFFF);
$l7 = $t51;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = (__ltu64($l8, $l7)) ? $l7 : $l8;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t52 = ($l9 === $l8);
if ($t52) { break 2; }
F195::run(($l4 + 4024) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, $l8);
F219::run(($l4 + 3968) & 0xFFFFFFFF, ($l4 + 4024) & 0xFFFFFFFF);
do {
$t53 = __loadI328U($l4 + 4024);
$t54 = ($t53 < 2);
if ($t54) { break 1; }
F180::run(($l4 + 4024) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 4192) & 0xFFFFFFFF, ($l4 + 3968) & 0xFFFFFFFF, 56);
$t55 = __loadI328U($l4 + 4192);
$l5 = $t55;
$t56 = $l5;
if ($t56) { break 3; }
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
do {
$t57 = __loadI328U($l4 + 4248);
$t58 = ($t57 < 2);
if ($t58) { break 1; }
F180::run(($l4 + 4248) & 0xFFFFFFFF);
} while (false);
$l22 = __add64($l22, 1);
continue 3;
} while (false);
$t59 = F197::run(($l4 + 4192) & 0xFFFFFFFF, 0.0);
$l14 = $t59;
do {
$t60 = ($l5 === 1);
if ($t60) { break 1; }
F180::run(($l4 + 4192) & 0xFFFFFFFF);
} while (false);
$l8 = __add64($l8, 1);
$l5 = $l6 & 1;
$l6 = 0;
$t61 = F199::run(($l5) ? $l14 : $l16, $l14);
$l16 = $t61;
$t62 = F198::run(($l5) ? $l14 : $l15, $l14);
$l15 = $t62;
continue 1;
}
break;
}
} while (false);
F200::run(($l4 + 872) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, $l16, $l15);
$t63 = __loadF64($l4 + 888);
$l24 = $t63;
$t64 = __loadF64($l4 + 880);
$l25 = $t64;
$t65 = __loadF64($l4 + 872);
$l26 = $t65;
F184::run(($l4 + 2056) & 0xFFFFFFFF, ($l4 + 2960) & 0xFFFFFFFF, 1246104);
do {
$t66 = __loadI328U($l4 + 2960);
$t67 = ($t66 < 2);
if ($t67) { break 1; }
F180::run(($l4 + 2960) & 0xFFFFFFFF);
} while (false);
$l6 = 0;
F191::run(($l4 + 848) & 0xFFFFFFFF, ($l4 + 2056) & 0xFFFFFFFF, 1054010, 0, 5, 0);
$t68 = __loadI64($l4 + 864);
$l8 = $t68;
$t69 = __loadI64($l4 + 856);
$l9 = $t69;
$t70 = __loadI32($l4 + 852);
$l11 = $t70;
$t71 = __loadI32($l4 + 848);
$l5 = $t71;
do {
$t72 = __loadI328U($l4 + 2056);
$t73 = ($t72 < 2);
if ($t73) { break 1; }
F180::run(($l4 + 2056) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 2940, $l11);
__storeI32($l4 + 2936, $l5);
__storeI64($l4 + 2952, $l8);
__storeI64($l4 + 2944, $l9);
do {
$l11 = (int)(($l8 < -6917529027641081856));
$t74 = ((($l11) ? ((__shru64($l8, 56)) & 31) : $l9) !== 5);
if ($t74) { break 1; }
$t75 = F21::run(($l11) ? (($l4 + 2936) & 0xFFFFFFFF) : $l5, 1054010, 5);
$l6 = (int)(($t75 === 0));
} while (false);
do {
$t76 = ($l8 < 1);
if ($t76) { break 1; }
F64::run(($l4 + 2936) & 0xFFFFFFFF);
} while (false);
do {
do {
$l27 = (int)(($l25 <= $l26));
$t77 = ($l27 === 0);
if ($t77) { break 1; }
$l16 = __u64tof($l10);
break 2;
} while (false);
F184::run(($l4 + 4248) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1247352);
F184::run(($l4 + 4024) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1246224);
$t78 = __loadI328U($l4 + 4032);
$t79 = __loadI328U($l4 + 4024);
$l5 = $t79;
$l11 = (($l5 === 1)) ? $t78 : 2;
$l28 = ((int)((($l11 & 255) === 2))) | $l11;
do {
$t80 = ($l5 < 2);
if ($t80) { break 1; }
F180::run(($l4 + 4024) & 0xFFFFFFFF);
} while (false);
$l11 = 0;
do {
$t81 = (($l28 & 1) === 0);
if ($t81) { break 1; }
F184::run(($l4 + 3968) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 1246224);
$t82 = __loadI328U($l4 + 3976);
$t83 = __loadI328U($l4 + 3968);
$l5 = $t83;
$l11 = (($l5 === 1)) ? $t82 : 2;
$l11 = ((int)((($l11 & 255) === 2))) | $l11;
$t84 = ($l5 < 2);
if ($t84) { break 1; }
F180::run(($l4 + 3968) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 3864) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 1232336);
$t85 = __loadI328U($l4 + 3872);
$l5 = $t85;
do {
$t86 = __loadI328U($l4 + 3864);
$l28 = $t86;
$t87 = ($l28 < 2);
if ($t87) { break 1; }
F180::run(($l4 + 3864) & 0xFFFFFFFF);
} while (false);
$l28 = (int)(($l28 === 1));
F184::run(($l4 + 3808) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 1246320);
F184::run(($l4 + 4192) & 0xFFFFFFFF, ($l4 + 3808) & 0xFFFFFFFF, 1245240);
do {
$t88 = __loadI328U($l4 + 3808);
$t89 = ($t88 < 2);
if ($t89) { break 1; }
F180::run(($l4 + 3808) & 0xFFFFFFFF);
} while (false);
$l5 = ($l28) ? $l5 : 2;
F191::run(($l4 + 824) & 0xFFFFFFFF, ($l4 + 4192) & 0xFFFFFFFF, 1059994, 0, 7, 0);
$t90 = __loadI64($l4 + 840);
__storeI64($l4 + 3960, $t90);
$t91 = __loadI64($l4 + 832);
__storeI64($l4 + 3952, $t91);
$t92 = __loadI64($l4 + 824);
__storeI64($l4 + 3944, $t92);
do {
$t93 = __loadI328U($l4 + 4192);
$t94 = ($t93 < 2);
if ($t94) { break 1; }
F180::run(($l4 + 4192) & 0xFFFFFFFF);
} while (false);
$l28 = $l5 & 255;
F184::run(($l4 + 3752) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 1246320);
do {
$t95 = __loadI328U($l4 + 4248);
$t96 = ($t95 < 2);
if ($t96) { break 1; }
F180::run(($l4 + 4248) & 0xFFFFFFFF);
} while (false);
$l29 = $l6 ^ 1;
$l28 = (int)(($l28 === 2));
F184::run(($l4 + 3696) & 0xFFFFFFFF, ($l4 + 3752) & 0xFFFFFFFF, 1246968);
do {
$t97 = __loadI328U($l4 + 3752);
$t98 = ($t97 < 2);
if ($t98) { break 1; }
F180::run(($l4 + 3752) & 0xFFFFFFFF);
} while (false);
$l5 = ($l28) ? $l29 : $l5;
$t99 = F197::run(($l4 + 3696) & 0xFFFFFFFF, 1.0);
$l30 = $t99;
do {
$t100 = __loadI328U($l4 + 3696);
$t101 = ($t100 < 2);
if ($t101) { break 1; }
F180::run(($l4 + 3696) & 0xFFFFFFFF);
} while (false);
$l17 = $l25 + ($l24 * (0.01));
$l31 = $l25 - $l26;
$t102 = F198::run(1.0, \ceil((__fdiv($l31, $l24))));
$l22 = __sat_u64($t102);
$l16 = __u64tof($l10);
$l28 = $l11 ^ 4294967295;
$l29 = $l5 & 1;
$l7 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t103 = __ltu64($l22, $l7);
if ($t103) { break 2; }
do {
$l14 = $l26 + ($l24 * (__u64tof($l7)));
$t104 = (((int)(($l14 > $l17))) === 0);
if ($t104) { break 1; }
$t105 = __loadI64($l4 + 3960);
$t106 = ($t105 >= 1);
if ($t106) { break 4; }
break 5;
} while (false);
F184::run(($l4 + 3640) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1245312);
$t107 = __loadI328U($l4 + 3640);
$l5 = $t107;
$t108 = __loadI328U($l4 + 3648);
$l11 = ((int)(($l5 === 1))) & $t108;
do {
$t109 = ($l5 < 2);
if ($t109) { break 1; }
F180::run(($l4 + 3640) & 0xFFFFFFFF);
} while (false);
do {
$l14 = __fdiv((($l11) ? ($l25 - $l14) : ($l14 - $l26)), $l31);
$l15 = $l18 * ((($l14 < (0.0))) ? (0.0) : ((($l14 > (1.0))) ? (1.0) : $l14));
$t110 = ($l28 | (((int)(($l15 > (0.0)))) ^ 4294967295)) & 1;
if ($t110) { break 1; }
do {
do {
$t111 = ($l29 === 0);
if ($t111) { break 1; }
F189::run($l0, 1232096);
F210::run(($l4 + 640) & 0xFFFFFFFF, $l21);
$t112 = __loadI64($l4 + 656);
$l8 = $t112;
__storeI64($l4 + 3632, $l8);
$t113 = __loadI64($l4 + 648);
__storeI64($l4 + 3624, $t113);
$t114 = __loadI64($l4 + 640);
__storeI64($l4 + 3616, $t114);
F189::run($l0, ($l4 + 3616) & 0xFFFFFFFF);
do {
$t115 = ($l8 < 1);
if ($t115) { break 1; }
F64::run(($l4 + 3616) & 0xFFFFFFFF);
} while (false);
F189::run($l0, 1231784);
F210::run(($l4 + 616) & 0xFFFFFFFF, $l20);
$t116 = __loadI64($l4 + 632);
$l8 = $t116;
__storeI64($l4 + 3608, $l8);
$t117 = __loadI64($l4 + 624);
__storeI64($l4 + 3600, $t117);
$t118 = __loadI64($l4 + 616);
__storeI64($l4 + 3592, $t118);
F189::run($l0, ($l4 + 3592) & 0xFFFFFFFF);
do {
$t119 = ($l8 < 1);
if ($t119) { break 1; }
F64::run(($l4 + 3592) & 0xFFFFFFFF);
} while (false);
F189::run($l0, 1231808);
F210::run(($l4 + 592) & 0xFFFFFFFF, $l15);
$t120 = __loadI64($l4 + 608);
$l8 = $t120;
__storeI64($l4 + 3584, $l8);
$t121 = __loadI64($l4 + 600);
__storeI64($l4 + 3576, $t121);
$t122 = __loadI64($l4 + 592);
__storeI64($l4 + 3568, $t122);
F189::run($l0, ($l4 + 3568) & 0xFFFFFFFF);
do {
$t123 = ($l8 < 1);
if ($t123) { break 1; }
F64::run(($l4 + 3568) & 0xFFFFFFFF);
} while (false);
F189::run($l0, 1231904);
F192::run(($l4 + 568) & 0xFFFFFFFF, ($l4 + 3944) & 0xFFFFFFFF);
$t124 = __loadI64($l4 + 584);
$l8 = $t124;
__storeI64($l4 + 3560, $l8);
$t125 = __loadI64($l4 + 576);
__storeI64($l4 + 3552, $t125);
$t126 = __loadI64($l4 + 568);
__storeI64($l4 + 3544, $t126);
F189::run($l0, ($l4 + 3544) & 0xFFFFFFFF);
do {
$t127 = ($l8 < 1);
if ($t127) { break 1; }
F64::run(($l4 + 3544) & 0xFFFFFFFF);
} while (false);
F189::run($l0, 1232120);
F210::run(($l4 + 544) & 0xFFFFFFFF, $l30);
$t128 = __loadI64($l4 + 560);
$l8 = $t128;
__storeI64($l4 + 3536, $l8);
$t129 = __loadI64($l4 + 552);
__storeI64($l4 + 3528, $t129);
$t130 = __loadI64($l4 + 544);
__storeI64($l4 + 3520, $t130);
F189::run($l0, ($l4 + 3520) & 0xFFFFFFFF);
$t131 = ($l8 < 1);
if ($t131) { break 2; }
F64::run(($l4 + 3520) & 0xFFFFFFFF);
break 2;
} while (false);
F189::run($l0, 1232024);
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t132 = ($l10 === $l8);
if ($t132) { break 2; }
F2202::run(($l4 + 808) & 0xFFFFFFFF, $l21, $l20, $l15, $l19 + (__fdiv(((__u64tof($l8)) * (6.283185307179586)), $l16)));
$t133 = __loadF64($l4 + 816);
$l14 = $t133;
$t134 = __loadF64($l4 + 808);
F210::run(($l4 + 784) & 0xFFFFFFFF, $t134);
$t135 = __loadI64($l4 + 800);
$l9 = $t135;
__storeI64($l4 + 4152, $l9);
$t136 = __loadI64($l4 + 792);
__storeI64($l4 + 4144, $t136);
$t137 = __loadI64($l4 + 784);
__storeI64($l4 + 4136, $t137);
F189::run($l0, ($l4 + 4136) & 0xFFFFFFFF);
do {
$t138 = ($l9 < 1);
if ($t138) { break 1; }
F64::run(($l4 + 4136) & 0xFFFFFFFF);
} while (false);
F228::run($l0, 44);
F210::run(($l4 + 760) & 0xFFFFFFFF, $l14);
$t139 = __loadI64($l4 + 776);
$l9 = $t139;
__storeI64($l4 + 4096, $l9);
$t140 = __loadI64($l4 + 768);
__storeI64($l4 + 4088, $t140);
$t141 = __loadI64($l4 + 760);
__storeI64($l4 + 4080, $t141);
F189::run($l0, ($l4 + 4080) & 0xFFFFFFFF);
do {
$t142 = ($l9 < 1);
if ($t142) { break 1; }
F64::run(($l4 + 4080) & 0xFFFFFFFF);
} while (false);
F228::run($l0, 32);
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
F189::run($l0, 1232192);
F192::run(($l4 + 736) & 0xFFFFFFFF, 1232000);
$t143 = __loadI64($l4 + 752);
$l8 = $t143;
__storeI64($l4 + 3480, $l8);
$t144 = __loadI64($l4 + 744);
__storeI64($l4 + 3472, $t144);
$t145 = __loadI64($l4 + 736);
__storeI64($l4 + 3464, $t145);
F189::run($l0, ($l4 + 3464) & 0xFFFFFFFF);
do {
$t146 = ($l8 < 1);
if ($t146) { break 1; }
F64::run(($l4 + 3464) & 0xFFFFFFFF);
} while (false);
F189::run($l0, 1232240);
F210::run(($l4 + 712) & 0xFFFFFFFF, 0.0);
$t147 = __loadI64($l4 + 728);
$l8 = $t147;
__storeI64($l4 + 3424, $l8);
$t148 = __loadI64($l4 + 720);
__storeI64($l4 + 3416, $t148);
$t149 = __loadI64($l4 + 712);
__storeI64($l4 + 3408, $t149);
F189::run($l0, ($l4 + 3408) & 0xFFFFFFFF);
do {
$t150 = ($l8 < 1);
if ($t150) { break 1; }
F64::run(($l4 + 3408) & 0xFFFFFFFF);
} while (false);
F189::run($l0, 1231856);
F192::run(($l4 + 688) & 0xFFFFFFFF, ($l4 + 3944) & 0xFFFFFFFF);
$t151 = __loadI64($l4 + 704);
$l8 = $t151;
__storeI64($l4 + 3368, $l8);
$t152 = __loadI64($l4 + 696);
__storeI64($l4 + 3360, $t152);
$t153 = __loadI64($l4 + 688);
__storeI64($l4 + 3352, $t153);
F189::run($l0, ($l4 + 3352) & 0xFFFFFFFF);
do {
$t154 = ($l8 < 1);
if ($t154) { break 1; }
F64::run(($l4 + 3352) & 0xFFFFFFFF);
} while (false);
F189::run($l0, 1232120);
F210::run(($l4 + 664) & 0xFFFFFFFF, $l30);
$t155 = __loadI64($l4 + 680);
$l8 = $t155;
__storeI64($l4 + 3312, $l8);
$t156 = __loadI64($l4 + 672);
__storeI64($l4 + 3304, $t156);
$t157 = __loadI64($l4 + 664);
__storeI64($l4 + 3296, $t157);
F189::run($l0, ($l4 + 3296) & 0xFFFFFFFF);
$t158 = ($l8 < 1);
if ($t158) { break 1; }
F64::run(($l4 + 3296) & 0xFFFFFFFF);
} while (false);
F189::run($l0, 1232072);
} while (false);
do {
$t159 = __loadI64($l0 + 8);
$t160 = __ltu64($t159, 16777217);
if ($t160) { break 1; }
$t161 = __loadI64($l4 + 3960);
$t162 = ($t161 < 1);
if ($t162) { break 6; }
F64::run(($l4 + 3944) & 0xFFFFFFFF);
break 6;
} while (false);
$l7 = __add64($l7, 1);
$t163 = ($l7 !== 0);
if ($t163) { continue 1; }
break;
}
F45::run(903746784, 184);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t164 = __loadI64($l4 + 3960);
$t165 = ($t164 < 1);
if ($t165) { break 2; }
} while (false);
F64::run(($l4 + 3944) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 4136) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1245960);
F184::run(($l4 + 3464) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1246224);
$t166 = __loadI328U($l4 + 3472);
$t167 = __loadI328U($l4 + 3464);
$l5 = $t167;
$l11 = (($l5 === 1)) ? $t166 : 2;
$l11 = ((int)((($l11 & 255) === 2))) | $l11;
do {
$t168 = ($l5 < 2);
if ($t168) { break 1; }
F180::run(($l4 + 3464) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t169 = (($l11 & 1) === 0);
if ($t169) { break 1; }
F184::run(($l4 + 3408) & 0xFFFFFFFF, ($l4 + 4136) & 0xFFFFFFFF, 1246224);
$t170 = __loadI328U($l4 + 3416);
$t171 = __loadI328U($l4 + 3408);
$l5 = $t171;
$l11 = (($l5 === 1)) ? $t170 : 2;
$l11 = ((($l11 & 255) === 2)) ? $l6 : $l11;
do {
$t172 = ($l5 < 2);
if ($t172) { break 1; }
F180::run(($l4 + 3408) & 0xFFFFFFFF);
} while (false);
$t173 = (($l11 & 1) === 0);
if ($t173) { break 2; }
F184::run(($l4 + 4080) & 0xFFFFFFFF, ($l4 + 4136) & 0xFFFFFFFF, 1246320);
do {
$t174 = __loadI328U($l4 + 4136);
$t175 = ($t174 < 2);
if ($t175) { break 1; }
F180::run(($l4 + 4136) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 3352) & 0xFFFFFFFF, ($l4 + 4080) & 0xFFFFFFFF, 1245240);
F191::run(($l4 + 520) & 0xFFFFFFFF, ($l4 + 3352) & 0xFFFFFFFF, 1087999, 0, 7, 0);
$t176 = __loadI64($l4 + 536);
__storeI64($l4 + 3936, $t176);
$t177 = __loadI64($l4 + 528);
__storeI64($l4 + 3928, $t177);
$t178 = __loadI64($l4 + 520);
__storeI64($l4 + 3920, $t178);
do {
$t179 = __loadI328U($l4 + 3352);
$t180 = ($t179 < 2);
if ($t180) { break 1; }
F180::run(($l4 + 3352) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 3296) & 0xFFFFFFFF, ($l4 + 4080) & 0xFFFFFFFF, 1246968);
do {
$t181 = __loadI328U($l4 + 4080);
$t182 = ($t181 < 2);
if ($t182) { break 1; }
F180::run(($l4 + 4080) & 0xFFFFFFFF);
} while (false);
$t183 = F197::run(($l4 + 3296) & 0xFFFFFFFF, 1.0);
$l17 = $t183;
do {
$t184 = __loadI328U($l4 + 3296);
$t185 = ($t184 < 2);
if ($t185) { break 1; }
F180::run(($l4 + 3296) & 0xFFFFFFFF);
} while (false);
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t186 = ($l10 === $l8);
if ($t186) { break 4; }
F2202::run(($l4 + 504) & 0xFFFFFFFF, $l21, $l20, $l18, $l19 + (__fdiv(((__u64tof($l8)) * (6.283185307179586)), $l16)));
$t187 = __loadF64($l4 + 512);
$l14 = $t187;
$t188 = __loadF64($l4 + 504);
$l15 = $t188;
F189::run($l0, 1232312);
F210::run(($l4 + 480) & 0xFFFFFFFF, $l21);
$t189 = __loadI64($l4 + 496);
$l9 = $t189;
__storeI64($l4 + 3288, $l9);
$t190 = __loadI64($l4 + 488);
__storeI64($l4 + 3280, $t190);
$t191 = __loadI64($l4 + 480);
__storeI64($l4 + 3272, $t191);
F189::run($l0, ($l4 + 3272) & 0xFFFFFFFF);
do {
$t192 = ($l9 < 1);
if ($t192) { break 1; }
F64::run(($l4 + 3272) & 0xFFFFFFFF);
} while (false);
F189::run($l0, 1231832);
F210::run(($l4 + 456) & 0xFFFFFFFF, $l20);
$t193 = __loadI64($l4 + 472);
$l9 = $t193;
__storeI64($l4 + 3264, $l9);
$t194 = __loadI64($l4 + 464);
__storeI64($l4 + 3256, $t194);
$t195 = __loadI64($l4 + 456);
__storeI64($l4 + 3248, $t195);
F189::run($l0, ($l4 + 3248) & 0xFFFFFFFF);
do {
$t196 = ($l9 < 1);
if ($t196) { break 1; }
F64::run(($l4 + 3248) & 0xFFFFFFFF);
} while (false);
F189::run($l0, 1232216);
F210::run(($l4 + 432) & 0xFFFFFFFF, $l15);
$t197 = __loadI64($l4 + 448);
$l9 = $t197;
__storeI64($l4 + 3240, $l9);
$t198 = __loadI64($l4 + 440);
__storeI64($l4 + 3232, $t198);
$t199 = __loadI64($l4 + 432);
__storeI64($l4 + 3224, $t199);
F189::run($l0, ($l4 + 3224) & 0xFFFFFFFF);
do {
$t200 = ($l9 < 1);
if ($t200) { break 1; }
F64::run(($l4 + 3224) & 0xFFFFFFFF);
} while (false);
F189::run($l0, 1231880);
F210::run(($l4 + 408) & 0xFFFFFFFF, $l14);
$t201 = __loadI64($l4 + 424);
$l9 = $t201;
__storeI64($l4 + 3216, $l9);
$t202 = __loadI64($l4 + 416);
__storeI64($l4 + 3208, $t202);
$t203 = __loadI64($l4 + 408);
__storeI64($l4 + 3200, $t203);
F189::run($l0, ($l4 + 3200) & 0xFFFFFFFF);
do {
$t204 = ($l9 < 1);
if ($t204) { break 1; }
F64::run(($l4 + 3200) & 0xFFFFFFFF);
} while (false);
F189::run($l0, 1231856);
F192::run(($l4 + 384) & 0xFFFFFFFF, ($l4 + 3920) & 0xFFFFFFFF);
$t205 = __loadI64($l4 + 400);
$l9 = $t205;
__storeI64($l4 + 3192, $l9);
$t206 = __loadI64($l4 + 392);
__storeI64($l4 + 3184, $t206);
$t207 = __loadI64($l4 + 384);
__storeI64($l4 + 3176, $t207);
F189::run($l0, ($l4 + 3176) & 0xFFFFFFFF);
do {
$t208 = ($l9 < 1);
if ($t208) { break 1; }
F64::run(($l4 + 3176) & 0xFFFFFFFF);
} while (false);
F189::run($l0, 1232120);
F210::run(($l4 + 360) & 0xFFFFFFFF, $l17);
$t209 = __loadI64($l4 + 376);
$l9 = $t209;
__storeI64($l4 + 3168, $l9);
$t210 = __loadI64($l4 + 368);
__storeI64($l4 + 3160, $t210);
$t211 = __loadI64($l4 + 360);
__storeI64($l4 + 3152, $t211);
F189::run($l0, ($l4 + 3152) & 0xFFFFFFFF);
do {
$t212 = ($l9 < 1);
if ($t212) { break 1; }
F64::run(($l4 + 3152) & 0xFFFFFFFF);
} while (false);
F189::run($l0, 1232072);
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
$t213 = __loadI328U($l4 + 4136);
$t214 = ($t213 < 2);
if ($t214) { break 3; }
F180::run(($l4 + 4136) & 0xFFFFFFFF);
break 3;
} while (false);
$t215 = __loadI328U($l4 + 4136);
$t216 = ($t215 < 2);
if ($t216) { break 2; }
F180::run(($l4 + 4136) & 0xFFFFFFFF);
break 2;
} while (false);
$t217 = __loadI64($l4 + 3936);
$t218 = ($t217 < 1);
if ($t218) { break 1; }
F64::run(($l4 + 3920) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 2880) & 0xFFFFFFFF, $l1, 1245456);
F184::run(($l4 + 2824) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1232168);
F184::run(($l4 + 2000) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1246224);
$t219 = __loadI328U($l4 + 2008);
$t220 = __loadI328U($l4 + 2000);
$l5 = $t220;
$l11 = (($l5 === 1)) ? $t219 : 2;
$l11 = ((int)((($l11 & 255) === 2))) | $l11;
do {
$t221 = ($l5 < 2);
if ($t221) { break 1; }
F180::run(($l4 + 2000) & 0xFFFFFFFF);
} while (false);
$l17 = __fdiv((6.283185307179586), $l16);
do {
do {
do {
do {
$t222 = (($l11 & 1) === 0);
if ($t222) { break 1; }
F184::run(($l4 + 1944) & 0xFFFFFFFF, ($l4 + 2824) & 0xFFFFFFFF, 1246224);
$t223 = __loadI328U($l4 + 1952);
$t224 = __loadI328U($l4 + 1944);
$l5 = $t224;
$l11 = (($l5 === 1)) ? $t223 : 2;
$l11 = ((($l11 & 255) === 2)) ? $l6 : $l11;
do {
$t225 = ($l5 < 2);
if ($t225) { break 1; }
F180::run(($l4 + 1944) & 0xFFFFFFFF);
} while (false);
$t226 = (($l11 & 1) === 0);
if ($t226) { break 2; }
F184::run(($l4 + 1888) & 0xFFFFFFFF, ($l4 + 2824) & 0xFFFFFFFF, 1245120);
$t227 = F197::run(($l4 + 1888) & 0xFFFFFFFF, 10.0);
$l14 = $t227;
do {
$t228 = __loadI328U($l4 + 1888);
$t229 = ($t228 < 2);
if ($t229) { break 1; }
F180::run(($l4 + 1888) & 0xFFFFFFFF);
} while (false);
$l32 = $l18 + $l14;
$l5 = $l13;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t230 = ($l10 === $l8);
if ($t230) { break 2; }
$l31 = $l19 + ($l17 * (__u64tof($l8)));
F2202::run(($l4 + 344) & 0xFFFFFFFF, $l21, $l20, $l32, $l31);
do {
$t231 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l9 = $t231;
$t232 = __loadI64((($l5 + 8) & 0xFFFFFFFF));
$t233 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t232) === 0);
if ($t233) { break 1; }
$t234 = __loadF64($l4 + 352);
$l15 = $t234;
$t235 = __loadF64($l4 + 344);
$l16 = $t235;
F184::run(($l4 + 4192) & 0xFFFFFFFF, ($l4 + 2824) & 0xFFFFFFFF, 1245816);
F184::run(($l4 + 4248) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF, 1245816);
$t236 = F197::run(($l4 + 4248) & 0xFFFFFFFF, 11.0);
$l14 = $t236;
do {
$t237 = __loadI328U($l4 + 4248);
$t238 = ($t237 < 2);
if ($t238) { break 1; }
F180::run(($l4 + 4248) & 0xFFFFFFFF);
} while (false);
$t239 = F197::run(($l4 + 4192) & 0xFFFFFFFF, $l14);
$l14 = $t239;
do {
$t240 = __loadI328U($l4 + 4192);
$t241 = ($t240 < 2);
if ($t241) { break 1; }
F180::run(($l4 + 4192) & 0xFFFFFFFF);
} while (false);
$l30 = $l3 + ($l14 * (-0.35));
$l15 = (($l15 < $l14)) ? $l14 : ((($l15 > $l30)) ? $l30 : $l15);
$l30 = $l14 * (0.5);
$l33 = $l30 + (2.0);
$l30 = ($l2 - $l30) + (-2.0);
$l16 = (($l16 < $l33)) ? $l33 : ((($l16 > $l30)) ? $l30 : $l16);
do {
do {
$t242 = F220::run($l31);
$t243 = (((int)(($t242 > (0.25)))) === 0);
if ($t243) { break 1; }
$l9 = 5;
$l11 = 1050812;
break 2;
} while (false);
$t244 = F220::run($l31);
$l11 = (int)(($t244 < (-0.25)));
$l9 = ($l11) ? 3 : 6;
$l11 = ($l11) ? 1059339 : 1058519;
} while (false);
__storeI64($l4 + 4152, 0);
__storeI64($l4 + 4144, $l9);
__storeI32($l4 + 4140, 0);
__storeI32($l4 + 4136, $l11);
F206::run($l0, $l5, $l16, $l15, ($l4 + 4136) & 0xFFFFFFFF, ($l4 + 2824) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF, $l14, 1247496);
} while (false);
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
$t245 = __loadI328U($l4 + 2824);
$t246 = ($t245 < 2);
if ($t246) { break 4; }
break 3;
} while (false);
$t247 = __loadI328U($l4 + 2824);
$t248 = ($t247 >= 2);
if ($t248) { break 2; }
break 3;
} while (false);
$t249 = __loadI328U($l4 + 2824);
$t250 = ($t249 < 2);
if ($t250) { break 2; }
} while (false);
F180::run(($l4 + 2824) & 0xFFFFFFFF);
} while (false);
F347::run($l13, $l10, $l12);
F184::run(($l4 + 1832) & 0xFFFFFFFF, $l1, 1244688);
F194::run($l0, ($l4 + 1832) & 0xFFFFFFFF);
do {
$t251 = __loadI328U($l4 + 1832);
$t252 = ($t251 < 2);
if ($t252) { break 1; }
F180::run(($l4 + 1832) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 1776) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1245312);
$t253 = __loadI328U($l4 + 1776);
$l5 = $t253;
$l11 = (int)(($l5 === 1));
$t254 = __loadI328U($l4 + 1784);
$l28 = $t254;
do {
$t255 = ($l5 < 2);
if ($t255) { break 1; }
F180::run(($l4 + 1776) & 0xFFFFFFFF);
} while (false);
$l11 = $l11 & $l28;
$l34 = $l17 * (0.5);
$l31 = $l25 - $l26;
$l23 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t256 = F186::run(($l4 + 3016) & 0xFFFFFFFF);
$t257 = !__ltu64($l23, $t256);
if ($t257) { break 2; }
F195::run(($l4 + 2768) & 0xFFFFFFFF, ($l4 + 3016) & 0xFFFFFFFF, $l23);
F2201::run(($l4 + 2712) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF);
F184::run(($l4 + 2656) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1245336);
F184::run(($l4 + 2600) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1246320);
F184::run(($l4 + 2544) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1244472);
F184::run(($l4 + 4248) & 0xFFFFFFFF, ($l4 + 2656) & 0xFFFFFFFF, 1245240);
F184::run(($l4 + 1720) & 0xFFFFFFFF, ($l4 + 2600) & 0xFFFFFFFF, 1245240);
F209::run(($l4 + 160) & 0xFFFFFFFF, $l1, $l23);
$t258 = __loadI32($l4 + 160);
$t259 = __loadI32($l4 + 164);
$t260 = __loadI64($l4 + 168);
$t261 = __loadI64($l4 + 176);
F191::run(($l4 + 136) & 0xFFFFFFFF, ($l4 + 1720) & 0xFFFFFFFF, $t258, $t259, $t260, $t261);
$t262 = __loadI64($l4 + 152);
$l8 = $t262;
$t263 = __loadI64($l4 + 144);
$l9 = $t263;
$t264 = __loadI32($l4 + 140);
$l5 = $t264;
$t265 = __loadI32($l4 + 136);
$l28 = $t265;
do {
$t266 = __loadI328U($l4 + 1720);
$t267 = ($t266 < 2);
if ($t267) { break 1; }
F180::run(($l4 + 1720) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 1664) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 56);
F191::run(($l4 + 112) & 0xFFFFFFFF, ($l4 + 1664) & 0xFFFFFFFF, $l28, $l5, $l9, $l8);
$t268 = __loadI64($l4 + 128);
$l12 = $t268;
$t269 = __loadI64($l4 + 120);
$l8 = $t269;
$t270 = __loadI32($l4 + 116);
$l5 = $t270;
$t271 = __loadI32($l4 + 112);
$l28 = $t271;
do {
$t272 = __loadI328U($l4 + 1664);
$t273 = ($t272 < 2);
if ($t273) { break 1; }
F180::run(($l4 + 1664) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2536, $l12);
__storeI64($l4 + 2528, $l8);
__storeI32($l4 + 2524, $l5);
__storeI32($l4 + 2520, $l28);
F184::run(($l4 + 1608) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1246056);
F191::run(($l4 + 88) & 0xFFFFFFFF, ($l4 + 1608) & 0xFFFFFFFF, 1058526, 0, 6, 0);
$t274 = __loadI64($l4 + 104);
$l35 = $t274;
$t275 = __loadI64($l4 + 96);
$l8 = $t275;
$t276 = __loadI32($l4 + 92);
$l5 = $t276;
$t277 = __loadI32($l4 + 88);
$l28 = $t277;
do {
$t278 = __loadI328U($l4 + 1608);
$t279 = ($t278 < 2);
if ($t279) { break 1; }
F180::run(($l4 + 1608) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2512, $l35);
__storeI64($l4 + 2504, $l8);
__storeI32($l4 + 2500, $l5);
__storeI32($l4 + 2496, $l28);
F184::run(($l4 + 1552) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1245792);
$t280 = F197::run(($l4 + 1552) & 0xFFFFFFFF, 6.0);
$l30 = $t280;
do {
$t281 = __loadI328U($l4 + 1552);
$t282 = ($t281 < 2);
if ($t282) { break 1; }
F180::run(($l4 + 1552) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 1496) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1244544);
$t283 = F197::run(($l4 + 1496) & 0xFFFFFFFF, 0.0);
$l33 = $t283;
do {
$t284 = __loadI328U($l4 + 1496);
$t285 = ($t284 < 2);
if ($t285) { break 1; }
F180::run(($l4 + 1496) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 1440) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1246944);
$t286 = __loadI328U($l4 + 1448);
$t287 = __loadI328U($l4 + 1440);
$l28 = $t287;
$l5 = (($l28 === 1)) ? $t286 : 2;
do {
$t288 = ($l28 < 2);
if ($t288) { break 1; }
F180::run(($l4 + 1440) & 0xFFFFFFFF);
} while (false);
$l28 = $l5 & 255;
F184::run(($l4 + 1384) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1244832);
$t289 = __loadI328U($l4 + 1384);
$l13 = $t289;
$l29 = (int)(($l13 === 1));
$t290 = __loadI328U($l4 + 1392);
$l36 = $t290;
do {
$t291 = ($l13 < 2);
if ($t291) { break 1; }
F180::run(($l4 + 1384) & 0xFFFFFFFF);
} while (false);
$l28 = (int)(($l28 === 2));
$l13 = $l29 & $l36;
F184::run(($l4 + 2440) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1246824);
$t292 = __loadI328U($l4 + 2448);
$t293 = __loadI328U($l4 + 2440);
$l29 = $t293;
$t294 = F197::run(($l4 + 2440) & 0xFFFFFFFF, (($l29 === 1)) ? (($t292 & 1) ? (0.5) : (0.0)) : (0.0));
$l32 = $t294;
do {
$t295 = ($l29 < 2);
if ($t295) { break 1; }
F180::run(($l4 + 2440) & 0xFFFFFFFF);
} while (false);
$l29 = $l28 | $l5;
$l8 = 0;
__storeI64($l4 + 2432, 0);
__storeI64($l4 + 2424, 0);
__storeI64($l4 + 2416, 0);
F184::run(($l4 + 2360) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, 1234312);
__storeI64($l4 + 2352, 0);
__storeI64($l4 + 2344, 0);
__storeI64($l4 + 2336, 0);
$l9 = 0;
do {
$l28 = $l13 ^ 1;
$t296 = (($l6 & $l28) !== 1);
if ($t296) { break 1; }
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t297 = ($l10 !== $l9);
if ($t297) { break 1; }
$l9 = 0;
break 3;
} while (false);
F195::run(($l4 + 1328) & 0xFFFFFFFF, ($l4 + 2712) & 0xFFFFFFFF, $l9);
F219::run(($l4 + 1272) & 0xFFFFFFFF, ($l4 + 1328) & 0xFFFFFFFF);
do {
$t298 = __loadI328U($l4 + 1328);
$t299 = ($t298 < 2);
if ($t299) { break 1; }
F180::run(($l4 + 1328) & 0xFFFFFFFF);
} while (false);
do {
$t300 = __loadI328U($l4 + 1272);
$l5 = $t300;
$t301 = ($l5 < 2);
if ($t301) { break 1; }
F180::run(($l4 + 1272) & 0xFFFFFFFF);
} while (false);
$l9 = __add64($l9, 1);
$t302 = $l5;
if ($t302) { continue 1; }
break;
}
} while (false);
$l28 = ($l6 & $l29) & $l28;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t303 = ($l10 === $l8);
if ($t303) { break 1; }
$l7 = __remu64((__add64($l9, $l8)), $l10);
F195::run(($l4 + 2280) & 0xFFFFFFFF, ($l4 + 2712) & 0xFFFFFFFF, $l7);
F219::run(($l4 + 2224) & 0xFFFFFFFF, ($l4 + 2280) & 0xFFFFFFFF);
$t304 = __loadI328U($l4 + 2224);
$l5 = $t304;
$t305 = $l5;
if ($t305) { break 2; }
do {
$t306 = __loadI328U($l4 + 2280);
$t307 = ($t306 < 2);
if ($t307) { break 1; }
F180::run(($l4 + 2280) & 0xFFFFFFFF);
} while (false);
$t308 = ($l28 === 0);
if ($t308) { break 3; }
$t309 = __loadI32($l4 + 2336);
$t310 = __loadI64($l4 + 2344);
$l7 = $t310;
F2203::run($l0, $t309, $l7, 0, ($l4 + 2600) & 0xFFFFFFFF, ($l4 + 2520) & 0xFFFFFFFF, ($l4 + 2544) & 0xFFFFFFFF, $l32);
$t311 = ($l7 === 0);
if ($t311) { break 3; }
__storeI64($l4 + 2344, 0);
break 3;
} while (false);
do {
$t312 = __loadI328U($l4 + 2360);
$t313 = ($t312 < 2);
if ($t313) { break 1; }
F180::run(($l4 + 2360) & 0xFFFFFFFF);
} while (false);
do {
$t314 = ($l35 < 1);
if ($t314) { break 1; }
F64::run(($l4 + 2496) & 0xFFFFFFFF);
} while (false);
do {
$t315 = __loadI328U($l4 + 2656);
$t316 = ($t315 < 2);
if ($t316) { break 1; }
F180::run(($l4 + 2656) & 0xFFFFFFFF);
} while (false);
do {
$t317 = __loadI328U($l4 + 2712);
$t318 = ($t317 < 2);
if ($t318) { break 1; }
F180::run(($l4 + 2712) & 0xFFFFFFFF);
} while (false);
$t319 = __loadI328U($l4 + 2768);
$t320 = ($t319 >= 2);
if ($t320) { break 5; }
break 6;
} while (false);
$t321 = F197::run(($l4 + 2224) & 0xFFFFFFFF, 0.0);
$l14 = $t321;
do {
$t322 = ($l5 === 1);
if ($t322) { break 1; }
F180::run(($l4 + 2224) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 1216) & 0xFFFFFFFF, ($l4 + 2280) & 0xFFFFFFFF, 1245336);
$l14 = __fdiv((($l11) ? ($l25 - $l14) : ($l14 - $l26)), $l31);
$l15 = (($l14 > (1.0))) ? (1.0) : $l14;
$l5 = (int)(($l14 < (0.0)));
$l16 = $l17 * (__u64tof($l7));
F212::run(($l4 + 4248) & 0xFFFFFFFF, ($l4 + 2656) & 0xFFFFFFFF, ($l4 + 1216) & 0xFFFFFFFF);
do {
$t323 = __loadI328U($l4 + 1216);
$t324 = ($t323 < 2);
if ($t324) { break 1; }
F180::run(($l4 + 1216) & 0xFFFFFFFF);
} while (false);
$l14 = ($l5) ? (0.0) : $l15;
$l15 = $l19 + $l16;
__copy($__bloodpdfEngineM, ($l4 + 2168) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 56);
do {
do {
do {
do {
do {
do {
$t325 = ($l6 === 0);
if ($t325) { break 1; }
$l2 = $l18 * $l14;
F2202::run(($l4 + 24) & 0xFFFFFFFF, $l21, $l20, $l2, $l15);
$t326 = __loadF64($l4 + 32);
$l14 = $t326;
$t327 = __loadF64($l4 + 24);
$l16 = $t327;
F184::run(($l4 + 1160) & 0xFFFFFFFF, ($l4 + 2280) & 0xFFFFFFFF, 1245792);
$t328 = F197::run(($l4 + 1160) & 0xFFFFFFFF, $l30);
$l3 = $t328;
do {
$t329 = __loadI328U($l4 + 1160);
$t330 = ($t329 < 2);
if ($t330) { break 1; }
F180::run(($l4 + 1160) & 0xFFFFFFFF);
} while (false);
F213::run(($l4 + 2416) & 0xFFFFFFFF, $l16, $l14, $l3, ($l4 + 2496) & 0xFFFFFFFF, $l33, ($l4 + 2168) & 0xFFFFFFFF, ($l4 + 2520) & 0xFFFFFFFF);
do {
$t331 = __loadI328U($l4 + 2168);
$t332 = ($t331 < 2);
if ($t332) { break 1; }
F180::run(($l4 + 2168) & 0xFFFFFFFF);
} while (false);
$t333 = __loadI328U($l4 + 2360);
$t334 = ($t333 !== 4);
if ($t334) { break 2; }
$t335 = F186::run(($l4 + 2360) & 0xFFFFFFFF);
$t336 = !__ltu64($l7, $t335);
if ($t336) { break 3; }
F184::run(($l4 + 4248) & 0xFFFFFFFF, ($l4 + 2280) & 0xFFFFFFFF, 1245792);
do {
$t337 = __loadI328U($l4 + 2280);
$t338 = ($t337 < 2);
if ($t338) { break 1; }
F180::run(($l4 + 2280) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 1104) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 56);
$t339 = F197::run(($l4 + 1104) & 0xFFFFFFFF, $l30);
$l3 = $t339;
do {
$t340 = __loadI328U($l4 + 1104);
$t341 = ($t340 < 2);
if ($t341) { break 1; }
F180::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
F195::run(($l4 + 1048) & 0xFFFFFFFF, ($l4 + 2360) & 0xFFFFFFFF, $l7);
F191::run($l4, ($l4 + 1048) & 0xFFFFFFFF, 1097345, 0, 0, 0);
$l3 = $l3 * (0.5);
$t342 = __loadI64($l4 + 16);
$l7 = $t342;
$t343 = __loadI64($l4 + 8);
$l22 = $t343;
$t344 = __loadI32($l4 + 4);
$l5 = $t344;
$t345 = __loadI32($l4);
$l13 = $t345;
do {
$t346 = __loadI328U($l4 + 1048);
$t347 = ($t346 < 2);
if ($t347) { break 1; }
F180::run(($l4 + 1048) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1040, $l7);
__storeI64($l4 + 1032, $l22);
__storeI32($l4 + 1028, $l5);
__storeI32($l4 + 1024, $l13);
F229::run(($l4 + 2416) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, ($l4 + 1024) & 0xFFFFFFFF, $l21, $l20, $l15, $l2 - $l3, $l2 + $l3, ($l4 + 2880) & 0xFFFFFFFF, ($l4 + 2520) & 0xFFFFFFFF);
$t348 = __loadI64($l4 + 1040);
$t349 = ($t348 < 1);
if ($t349) { break 4; }
F64::run(($l4 + 1024) & 0xFFFFFFFF);
break 4;
} while (false);
do {
$t350 = __loadI328U($l4 + 2280);
$t351 = ($t350 < 2);
if ($t351) { break 1; }
F180::run(($l4 + 2280) & 0xFFFFFFFF);
} while (false);
$t352 = (((int)(($l14 > (0.0)))) === 0);
if ($t352) { break 4; }
F189::run($l0, 1234504);
$l14 = $l18 * $l14;
F222::run($l0, $l21, $l20, 0.0, $l14, $l15, $l17 + $l15, 1);
F189::run($l0, 1235224);
F209::run(($l4 + 64) & 0xFFFFFFFF, $l1, $l7);
$t353 = __loadI64($l4 + 80);
$l22 = $t353;
__storeI64($l4 + 1016, $l22);
$t354 = __loadI64($l4 + 72);
__storeI64($l4 + 1008, $t354);
$t355 = __loadI64($l4 + 64);
__storeI64($l4 + 1000, $t355);
F2199::run($l0, ($l4 + 2168) & 0xFFFFFFFF, ($l4 + 1000) & 0xFFFFFFFF);
do {
$t356 = ($l22 < 1);
if ($t356) { break 1; }
F64::run(($l4 + 1000) & 0xFFFFFFFF);
} while (false);
do {
$t357 = __loadI328U($l4 + 2168);
$t358 = ($t357 < 2);
if ($t358) { break 1; }
F180::run(($l4 + 2168) & 0xFFFFFFFF);
} while (false);
$t359 = __loadI328U($l4 + 2360);
$t360 = ($t359 !== 4);
if ($t360) { break 5; }
$t361 = F186::run(($l4 + 2360) & 0xFFFFFFFF);
$t362 = !__ltu64($l7, $t361);
if ($t362) { break 5; }
F195::run(($l4 + 944) & 0xFFFFFFFF, ($l4 + 2360) & 0xFFFFFFFF, $l7);
F191::run(($l4 + 40) & 0xFFFFFFFF, ($l4 + 944) & 0xFFFFFFFF, 1097345, 0, 0, 0);
$l15 = $l34 + $l15;
$t363 = __loadI64($l4 + 56);
$l7 = $t363;
$t364 = __loadI64($l4 + 48);
$l22 = $t364;
$t365 = __loadI32($l4 + 44);
$l5 = $t365;
$t366 = __loadI32($l4 + 40);
$l13 = $t366;
do {
$t367 = __loadI328U($l4 + 944);
$t368 = ($t367 < 2);
if ($t368) { break 1; }
F180::run(($l4 + 944) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 936, $l7);
__storeI64($l4 + 928, $l22);
__storeI32($l4 + 924, $l5);
__storeI32($l4 + 920, $l13);
F229::run(($l4 + 2416) & 0xFFFFFFFF, ($l4 + 2768) & 0xFFFFFFFF, ($l4 + 920) & 0xFFFFFFFF, $l21, $l20, $l15, 0.0, $l14, ($l4 + 2880) & 0xFFFFFFFF, ($l4 + 2520) & 0xFFFFFFFF);
$t369 = __loadI64($l4 + 936);
$t370 = ($t369 < 1);
if ($t370) { break 5; }
F64::run(($l4 + 920) & 0xFFFFFFFF);
break 5;
} while (false);
$t371 = __loadI328U($l4 + 2280);
$t372 = ($t371 < 2);
if ($t372) { break 2; }
F180::run(($l4 + 2280) & 0xFFFFFFFF);
break 2;
} while (false);
$t373 = __loadI328U($l4 + 2280);
$t374 = ($t373 < 2);
if ($t374) { break 1; }
F180::run(($l4 + 2280) & 0xFFFFFFFF);
} while (false);
$t375 = F74::run(($l4 + 2336) & 0xFFFFFFFF, 16, 1394500163);
$l5 = $t375;
__storeF64($l5 + 8, $l14);
__storeF64($l5, $l16);
break 2;
} while (false);
$t376 = __loadI328U($l4 + 2168);
$t377 = ($t376 < 2);
if ($t377) { break 1; }
F180::run(($l4 + 2168) & 0xFFFFFFFF);
} while (false);
$t378 = __loadI64($l0 + 8);
$t379 = __loadI64($l4 + 2424);
$t380 = __ltu64(16777216, (__add64($t378, $t379)));
if ($t380) { break 3; }
} while (false);
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
do {
$t381 = __loadI328U($l4 + 2360);
$t382 = ($t381 < 2);
if ($t382) { break 1; }
F180::run(($l4 + 2360) & 0xFFFFFFFF);
} while (false);
do {
$t383 = ($l35 < 1);
if ($t383) { break 1; }
F64::run(($l4 + 2496) & 0xFFFFFFFF);
} while (false);
do {
$t384 = __loadI328U($l4 + 2656);
$t385 = ($t384 < 2);
if ($t385) { break 1; }
F180::run(($l4 + 2656) & 0xFFFFFFFF);
} while (false);
do {
$t386 = __loadI328U($l4 + 2712);
$t387 = ($t386 < 2);
if ($t387) { break 1; }
F180::run(($l4 + 2712) & 0xFFFFFFFF);
} while (false);
$t388 = __loadI328U($l4 + 2768);
$t389 = ($t388 < 2);
if ($t389) { break 2; }
} while (false);
F180::run(($l4 + 2768) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
do {
$t390 = ($l6 === 0);
if ($t390) { break 1; }
$t391 = (($l29 & 1) === 0);
if ($t391) { break 2; }
$t392 = (((int)(($l9 === 0))) === 0);
if ($t392) { break 3; }
$t393 = __loadI32($l4 + 2336);
$l5 = $t393;
$t394 = __loadI64($l4 + 2344);
F2203::run($l0, $l5, $t394, 1, ($l4 + 2600) & 0xFFFFFFFF, ($l4 + 2520) & 0xFFFFFFFF, ($l4 + 2544) & 0xFFFFFFFF, $l32);
do {
$t395 = __loadI64($l4 + 2352);
$t396 = ($t395 === 0);
if ($t396) { break 1; }
F85::run($l5);
} while (false);
do {
$t397 = ($l12 < 1);
if ($t397) { break 1; }
F64::run(($l4 + 2520) & 0xFFFFFFFF);
} while (false);
do {
$t398 = __loadI328U($l4 + 2544);
$t399 = ($t398 < 2);
if ($t399) { break 1; }
F180::run(($l4 + 2544) & 0xFFFFFFFF);
} while (false);
$t400 = __loadI328U($l4 + 2600);
$t401 = ($t400 >= 2);
if ($t401) { break 4; }
break 5;
} while (false);
do {
$t402 = __loadI64($l4 + 2352);
$t403 = ($t402 === 0);
if ($t403) { break 1; }
$t404 = __loadI6432U($l4 + 2336);
F85::run($t404);
} while (false);
do {
$t405 = ($l12 < 1);
if ($t405) { break 1; }
F64::run(($l4 + 2520) & 0xFFFFFFFF);
} while (false);
do {
$t406 = __loadI328U($l4 + 2544);
$t407 = ($t406 < 2);
if ($t407) { break 1; }
F180::run(($l4 + 2544) & 0xFFFFFFFF);
} while (false);
$t408 = __loadI328U($l4 + 2600);
$t409 = ($t408 >= 2);
if ($t409) { break 3; }
break 4;
} while (false);
do {
$t410 = __loadI64($l4 + 2352);
$t411 = ($t410 === 0);
if ($t411) { break 1; }
$t412 = __loadI6432U($l4 + 2336);
F85::run($t412);
} while (false);
do {
$t413 = ($l12 < 1);
if ($t413) { break 1; }
F64::run(($l4 + 2520) & 0xFFFFFFFF);
} while (false);
do {
$t414 = __loadI328U($l4 + 2544);
$t415 = ($t414 < 2);
if ($t415) { break 1; }
F180::run(($l4 + 2544) & 0xFFFFFFFF);
} while (false);
$t416 = __loadI328U($l4 + 2600);
$t417 = ($t416 >= 2);
if ($t417) { break 2; }
break 3;
} while (false);
do {
$t418 = __loadI64($l4 + 2352);
$t419 = ($t418 === 0);
if ($t419) { break 1; }
$t420 = __loadI6432U($l4 + 2336);
F85::run($t420);
} while (false);
do {
$t421 = ($l12 < 1);
if ($t421) { break 1; }
F64::run(($l4 + 2520) & 0xFFFFFFFF);
} while (false);
do {
$t422 = __loadI328U($l4 + 2544);
$t423 = ($t422 < 2);
if ($t423) { break 1; }
F180::run(($l4 + 2544) & 0xFFFFFFFF);
} while (false);
$t424 = __loadI328U($l4 + 2600);
$t425 = ($t424 < 2);
if ($t425) { break 2; }
} while (false);
F180::run(($l4 + 2600) & 0xFFFFFFFF);
} while (false);
$t426 = __loadI32($l4 + 2416);
$l5 = $t426;
$t427 = __loadI64($l4 + 2424);
$l8 = $t427;
F214::run($l0, (($l8 === 0)) ? 1298624 : $l5, $l8);
do {
$t428 = __loadI64($l4 + 2432);
$t429 = ($t428 === 0);
if ($t429) { break 1; }
F85::run($l5);
} while (false);
$l23 = __add64($l23, 1);
$t430 = __loadI64($l0 + 8);
$t431 = __ltu64($t430, 16777217);
if ($t431) { continue 1; }
break;
}
do {
$t432 = __loadI328U($l4 + 2880);
$t433 = ($t432 < 2);
if ($t433) { break 1; }
F180::run(($l4 + 2880) & 0xFFFFFFFF);
} while (false);
do {
$t434 = __loadI328U($l4 + 3016);
$t435 = ($t434 < 2);
if ($t435) { break 1; }
F180::run(($l4 + 3016) & 0xFFFFFFFF);
} while (false);
$t436 = __loadI328U($l4 + 3072);
$t437 = ($t436 >= 2);
if ($t437) { break 2; }
break 3;
} while (false);
do {
$t438 = __loadI328U($l4 + 3016);
$t439 = ($t438 < 2);
if ($t439) { break 1; }
F180::run(($l4 + 3016) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 4192) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1246224);
$t440 = __loadI328U($l4 + 4200);
$t441 = __loadI328U($l4 + 4192);
$l5 = $t441;
$l6 = (($l5 === 1)) ? $t440 : 2;
$l6 = ((int)((($l6 & 255) === 2))) | $l6;
do {
$t442 = ($l5 < 2);
if ($t442) { break 1; }
F180::run(($l4 + 4192) & 0xFFFFFFFF);
} while (false);
do {
$t443 = (($l6 & 1) === 0);
if ($t443) { break 1; }
F184::run(($l4 + 4248) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1247280);
F184::run(($l4 + 4136) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 1246224);
$t444 = __loadI328U($l4 + 4144);
$t445 = __loadI328U($l4 + 4136);
$l5 = $t445;
$l6 = (($l5 === 1)) ? $t444 : 2;
$l6 = ((int)((($l6 & 255) === 2))) | $l6;
do {
$t446 = ($l5 < 2);
if ($t446) { break 1; }
F180::run(($l4 + 4136) & 0xFFFFFFFF);
} while (false);
do {
do {
$t447 = $l6 & 1;
if ($t447) { break 1; }
$t448 = __loadI328U($l4 + 4248);
$t449 = ($t448 < 2);
if ($t449) { break 3; }
break 2;
} while (false);
do {
do {
do {
$t450 = $l27;
if ($t450) { break 1; }
$t451 = ($l24 <= (0.0));
if ($t451) { break 1; }
$l3 = $l25 + ($l24 * (0.01));
$t452 = F198::run(1.0, \ceil((__fdiv($l31, $l24))));
$l22 = __sat_u64($t452);
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t453 = __ltu64($l22, $l8);
if ($t453) { break 3; }
do {
$l14 = $l26 + ($l24 * (__u64tof($l8)));
$t454 = (((int)(($l14 > $l3))) === 0);
if ($t454) { break 1; }
$t455 = __loadI328U($l4 + 4248);
$t456 = ($t455 >= 2);
if ($t456) { break 6; }
break 7;
} while (false);
F184::run(($l4 + 4080) & 0xFFFFFFFF, ($l4 + 3072) & 0xFFFFFFFF, 1245312);
$t457 = __loadI328U($l4 + 4080);
$l5 = $t457;
$t458 = __loadI328U($l4 + 4088);
$l6 = ((int)(($l5 === 1))) & $t458;
do {
$t459 = ($l5 < 2);
if ($t459) { break 1; }
F180::run(($l4 + 4080) & 0xFFFFFFFF);
} while (false);
$l15 = __fdiv((($l6) ? ($l25 - $l14) : ($l14 - $l26)), $l31);
F2202::run(($l4 + 328) & 0xFFFFFFFF, $l21, $l20, $l18 * ((($l15 < (0.0))) ? (0.0) : ((($l15 > (1.0))) ? (1.0) : $l15)), $l19);
$t460 = __loadF64($l4 + 336);
$l15 = $t460;
$t461 = __loadF64($l4 + 328);
$l16 = $t461;
F184::run(($l4 + 4024) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 1246296);
F210::run(($l4 + 304) & 0xFFFFFFFF, $l14);
$t462 = __loadI64($l4 + 320);
$l9 = $t462;
__storeI64($l4 + 3768, $l9);
$t463 = __loadI64($l4 + 312);
__storeI64($l4 + 3760, $t463);
$t464 = __loadI64($l4 + 304);
__storeI64($l4 + 3752, $t464);
F225::run(($l4 + 280) & 0xFFFFFFFF, ($l4 + 4024) & 0xFFFFFFFF, 1244952, 1244952, ($l4 + 3752) & 0xFFFFFFFF, 1244952);
$t465 = __loadI64($l4 + 296);
$l10 = $t465;
$t466 = __loadI64($l4 + 288);
$l7 = $t466;
$t467 = __loadI32($l4 + 284);
$l5 = $t467;
$t468 = __loadI32($l4 + 280);
$l6 = $t468;
do {
$t469 = __loadI328U($l4 + 4024);
$t470 = ($t469 < 2);
if ($t470) { break 1; }
F180::run(($l4 + 4024) & 0xFFFFFFFF);
} while (false);
do {
$t471 = ($l9 < 1);
if ($t471) { break 1; }
F64::run(($l4 + 3752) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3880, $l10);
__storeI64($l4 + 3872, $l7);
__storeI32($l4 + 3868, $l5);
__storeI32($l4 + 3864, $l6);
F184::run(($l4 + 3968) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF, 1245816);
$t472 = F197::run(($l4 + 3968) & 0xFFFFFFFF, 10.0);
$l14 = $t472;
do {
$t473 = __loadI328U($l4 + 3968);
$t474 = ($t473 < 2);
if ($t474) { break 1; }
F180::run(($l4 + 3968) & 0xFFFFFFFF);
} while (false);
$t475 = F227::run(($l4 + 3864) & 0xFFFFFFFF);
$l9 = $t475;
__storeI64($l4 + 3824, 0);
__storeI64($l4 + 3816, 9);
__storeI32($l4 + 3812, 0);
__storeI32($l4 + 3808, 1090347);
$l17 = (($l14 * (__u64tof($l9))) * (0.6)) + (4.0);
F210::run(($l4 + 256) & 0xFFFFFFFF, $l16 + ($l17 * (-0.5)));
$t476 = __loadI64($l4 + 272);
__storeI64($l4 + 3712, $t476);
$t477 = __loadI64($l4 + 264);
__storeI64($l4 + 3704, $t477);
$t478 = __loadI64($l4 + 256);
__storeI64($l4 + 3696, $t478);
F193::run(($l4 + 3696) & 0xFFFFFFFF, ($l4 + 3808) & 0xFFFFFFFF);
do {
$t479 = __loadI64($l4 + 3712);
$t480 = ($t479 < 1);
if ($t480) { break 1; }
F64::run(($l4 + 3696) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 3808) & 0xFFFFFFFF, 1090263, 5, 421802997);
F210::run(($l4 + 232) & 0xFFFFFFFF, $l15 + ($l14 * (-0.6)));
$t481 = __loadI64($l4 + 248);
__storeI64($l4 + 3656, $t481);
$t482 = __loadI64($l4 + 240);
__storeI64($l4 + 3648, $t482);
$t483 = __loadI64($l4 + 232);
__storeI64($l4 + 3640, $t483);
F193::run(($l4 + 3640) & 0xFFFFFFFF, ($l4 + 3808) & 0xFFFFFFFF);
do {
$t484 = __loadI64($l4 + 3656);
$t485 = ($t484 < 1);
if ($t485) { break 1; }
F64::run(($l4 + 3640) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 3808) & 0xFFFFFFFF, 1090686, 9, 421802997);
F210::run(($l4 + 208) & 0xFFFFFFFF, $l17);
$t486 = __loadI64($l4 + 224);
__storeI64($l4 + 3480, $t486);
$t487 = __loadI64($l4 + 216);
__storeI64($l4 + 3472, $t487);
$t488 = __loadI64($l4 + 208);
__storeI64($l4 + 3464, $t488);
F193::run(($l4 + 3464) & 0xFFFFFFFF, ($l4 + 3808) & 0xFFFFFFFF);
do {
$t489 = __loadI64($l4 + 3480);
$t490 = ($t489 < 1);
if ($t490) { break 1; }
F64::run(($l4 + 3464) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 3808) & 0xFFFFFFFF, 1090373, 10, 421802997);
F210::run(($l4 + 184) & 0xFFFFFFFF, $l14 * (1.2));
$t491 = __loadI64($l4 + 200);
__storeI64($l4 + 3424, $t491);
$t492 = __loadI64($l4 + 192);
__storeI64($l4 + 3416, $t492);
$t493 = __loadI64($l4 + 184);
__storeI64($l4 + 3408, $t493);
F193::run(($l4 + 3408) & 0xFFFFFFFF, ($l4 + 3808) & 0xFFFFFFFF);
do {
$t494 = __loadI64($l4 + 3424);
$t495 = ($t494 < 1);
if ($t495) { break 1; }
F64::run(($l4 + 3408) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 3808) & 0xFFFFFFFF, 1068116, 37, 421802997);
F189::run($l0, ($l4 + 3808) & 0xFFFFFFFF);
do {
$t496 = __loadI64($l4 + 3824);
$t497 = ($t496 < 1);
if ($t497) { break 1; }
F64::run(($l4 + 3808) & 0xFFFFFFFF);
} while (false);
F206::run($l0, ($l4 + 3864) & 0xFFFFFFFF, $l16, $l15, 1247136, ($l4 + 4248) & 0xFFFFFFFF, ($l4 + 2880) & 0xFFFFFFFF, $l14, 1247496);
do {
$t498 = __loadI64($l4 + 3880);
$t499 = ($t498 < 1);
if ($t499) { break 1; }
F64::run(($l4 + 3864) & 0xFFFFFFFF);
} while (false);
$t500 = ($l8 === -1);
if ($t500) { break 4; }
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
$t501 = __loadI328U($l4 + 4248);
$t502 = ($t501 >= 2);
if ($t502) { break 3; }
break 4;
} while (false);
$t503 = __loadI328U($l4 + 4248);
$t504 = ($t503 >= 2);
if ($t504) { break 2; }
break 3;
} while (false);
F45::run(210901498, 186);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F180::run(($l4 + 4248) & 0xFFFFFFFF);
} while (false);
do {
$t505 = __loadI328U($l4 + 2880);
$t506 = ($t505 < 2);
if ($t506) { break 1; }
F180::run(($l4 + 2880) & 0xFFFFFFFF);
} while (false);
$t507 = __loadI328U($l4 + 3072);
$t508 = ($t507 < 2);
if ($t508) { break 2; }
} while (false);
F180::run(($l4 + 3072) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 4304) & 0xFFFFFFFF;
}
}
