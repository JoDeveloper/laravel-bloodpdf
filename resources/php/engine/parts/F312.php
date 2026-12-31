<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F312 {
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
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0;
$l35 = 0.0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l4 = ($__bloodpdfEngineG0 - 5824) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__storeI64($l4 + 3000, 0);
__storeI64($l4 + 2992, 5);
__storeI32($l4 + 2988, 0);
__storeI32($l4 + 2984, 265672);
F297::run(($l4 + 3896) & 0xFFFFFFFF, $l1, ($l4 + 2984) & 0xFFFFFFFF);
__storeI64($l4 + 2976, 0);
__storeI64($l4 + 2968, 6);
__storeI32($l4 + 2964, 0);
__storeI32($l4 + 2960, 265825);
F297::run(($l4 + 3840) & 0xFFFFFFFF, $l1, ($l4 + 2960) & 0xFFFFFFFF);
$t0 = __loadI328U($l4 + 3840);
$l5 = $t0;
do {
do {
do {
do {
do {
do {
do {
$t1 = __loadI328U($l4 + 3896);
$l6 = $t1;
$t2 = ($l6 !== 5);
if ($t2) { break 1; }
$t3 = (($l5 & 255) !== 4);
if ($t3) { break 1; }
$t4 = F313::run(($l4 + 3840) & 0xFFFFFFFF);
$t5 = ($t4 === 0);
if ($t5) { break 2; }
F305::run(($l4 + 3784) & 0xFFFFFFFF, ($l4 + 3840) & 0xFFFFFFFF, 0);
__storeI64($l4 + 5672, 0);
__storeI64($l4 + 5664, 4);
__storeI32($l4 + 5660, 0);
__storeI32($l4 + 5656, 272415);
F297::run(($l4 + 5768) & 0xFFFFFFFF, ($l4 + 3896) & 0xFFFFFFFF, ($l4 + 5656) & 0xFFFFFFFF);
do {
do {
do {
$t6 = __loadI328U($l4 + 5768);
$l5 = $t6;
$t7 = ($l5 !== 4);
if ($t7) { break 1; }
$t8 = F313::run(($l4 + 5768) & 0xFFFFFFFF);
$l7 = $t8;
$t9 = ($l7 === 0);
if ($t9) { break 2; }
$l6 = 16;
$l8 = 0;
$l9 = 0;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t10 = ($l7 !== $l8);
if ($t10) { break 1; }
$l5 = ($l4 + 5768) & 0xFFFFFFFF;
break 9;
} while (false);
F305::run(($l4 + 5712) & 0xFFFFFFFF, ($l4 + 5768) & 0xFFFFFFFF, $l8);
F314::run(($l4 + 1064) & 0xFFFFFFFF, ($l4 + 5712) & 0xFFFFFFFF, 309776, 0, 0, 0);
$t11 = __loadI64($l4 + 1080);
$l11 = $t11;
$t12 = __loadI64($l4 + 1072);
$l12 = $t12;
$t13 = __loadI32($l4 + 1068);
$l13 = $t13;
$t14 = __loadI32($l4 + 1064);
$l14 = $t14;
do {
$t15 = __loadI328U($l4 + 5712);
$t16 = ($t15 < 2);
if ($t16) { break 1; }
F292::run(($l4 + 5712) & 0xFFFFFFFF);
} while (false);
do {
$t17 = __ltu64($l8, $l9);
if ($t17) { break 1; }
F68::run(($l4 + 1048) & 0xFFFFFFFF, $l10, $l8, $l9, 24, 3790437133);
$t18 = __loadI32($l4 + 1048);
$l10 = $t18;
$t19 = __loadI64($l4 + 1056);
$l9 = $t19;
} while (false);
$l5 = ($l10 + $l6) & 0xFFFFFFFF;
__storeI64($l5, $l11);
__storeI64((($l5 + 4294967288) & 0xFFFFFFFF), $l12);
__storeI32((($l5 + 4294967284) & 0xFFFFFFFF), $l13);
__storeI32((($l5 + 4294967280) & 0xFFFFFFFF), $l14);
$l6 = ($l6 + 24) & 0xFFFFFFFF;
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
$t20 = ($l5 < 2);
if ($t20) { break 2; }
} while (false);
F292::run(($l4 + 5768) & 0xFFFFFFFF);
} while (false);
F315::run(($l4 + 5712) & 0xFFFFFFFF, ($l4 + 3784) & 0xFFFFFFFF);
$l5 = (($l4 + 3952) & 0xFFFFFFFF) | 4;
$t21 = F313::run(($l4 + 5712) & 0xFFFFFFFF);
$l7 = $t21;
$l6 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t22 = ($l7 === $l8);
if ($t22) { break 2; }
__storeI64($l5, 0);
__storeI64($l5 + 8, 0);
__storeI32($l5 + 16, 0);
__storeI32($l4 + 3952, 309776);
$l11 = __add64($l8, 1);
F316::run(($l4 + 3952) & 0xFFFFFFFF, $l11);
do {
$t23 = __ltu64($l8, $l9);
if ($t23) { break 1; }
F68::run(($l4 + 1032) & 0xFFFFFFFF, $l10, $l8, $l9, 24, 3790437133);
$t24 = __loadI32($l4 + 1032);
$l10 = $t24;
$t25 = __loadI64($l4 + 1040);
$l9 = $t25;
} while (false);
$l13 = ($l10 + $l6) & 0xFFFFFFFF;
$t26 = __loadI64($l4 + 3968);
__storeI64($l13 + 16, $t26);
$t27 = __loadI64($l4 + 3960);
__storeI64($l13 + 8, $t27);
$t28 = __loadI64($l4 + 3952);
__storeI64($l13, $t28);
$l6 = ($l6 + 24) & 0xFFFFFFFF;
$l8 = $l11;
continue 1;
}
} while (false);
$t29 = __loadI328U($l4 + 5712);
$t30 = ($t29 <= 1);
if ($t30) { break 5; }
$l5 = ($l4 + 5712) & 0xFFFFFFFF;
break 4;
} while (false);
$t31 = (($l5 & 255) < 2);
if ($t31) { break 2; }
} while (false);
F292::run(($l4 + 3840) & 0xFFFFFFFF);
} while (false);
$t32 = ($l6 < 2);
if ($t32) { break 4; }
break 3;
} while (false);
F292::run($l5);
} while (false);
do {
$t33 = ($l7 !== 0);
if ($t33) { break 1; }
F69::run($l10, 0, $l9);
do {
$t34 = __loadI328U($l4 + 3784);
$t35 = ($t34 < 2);
if ($t35) { break 1; }
F292::run(($l4 + 3784) & 0xFFFFFFFF);
} while (false);
F292::run(($l4 + 3840) & 0xFFFFFFFF);
break 2;
} while (false);
F317::run(($l4 + 5768) & 0xFFFFFFFF, $l1, $l2, $l3);
$t36 = __loadF64($l4 + 5768);
$l15 = $t36;
$t37 = __loadF64($l4 + 5776);
$l16 = $t37;
$t38 = __loadF64($l4 + 5784);
$l17 = $t38;
$t39 = __loadF64($l4 + 5792);
$l18 = $t39;
$t40 = F318::run($l17, $l18);
$t41 = F319::run(1.0, $t40 * (0.38));
$l19 = $t41;
__storeI64($l4 + 2952, 0);
__storeI64($l4 + 2944, 10);
__storeI32($l4 + 2940, 0);
__storeI32($l4 + 2936, 270907);
F297::run(($l4 + 2880) & 0xFFFFFFFF, ($l4 + 3896) & 0xFFFFFFFF, ($l4 + 2936) & 0xFFFFFFFF);
$t42 = F302::run(($l4 + 2880) & 0xFFFFFFFF, 0.0);
$l20 = $t42;
do {
$t43 = __loadI328U($l4 + 2880);
$t44 = ($t43 < 2);
if ($t44) { break 1; }
F292::run(($l4 + 2880) & 0xFFFFFFFF);
} while (false);
$l18 = $l18 * (0.5);
$l17 = $l17 * (0.5);
$l21 = 0;
__storeI64($l4 + 5136, 0);
__storeI64($l4 + 5128, 11);
__storeI32($l4 + 5124, 0);
__storeI32($l4 + 5120, 267043);
$l20 = ($l20 + (-90.0)) * (3.141592653589793);
F297::run(($l4 + 5656) & 0xFFFFFFFF, ($l4 + 3896) & 0xFFFFFFFF, ($l4 + 5120) & 0xFFFFFFFF);
$t45 = __loadI328U($l4 + 5656);
$l5 = $t45;
$t46 = __loadI328U($l4 + 5664);
$l6 = ((int)(($l5 !== 1))) | $t46;
do {
$t47 = ($l5 < 2);
if ($t47) { break 1; }
F292::run(($l4 + 5656) & 0xFFFFFFFF);
} while (false);
$l16 = $l16 + $l18;
$l17 = $l15 + $l17;
$l18 = __fdiv($l20, (180.0));
$l6 = $l6 ^ 1;
$t48 = F313::run(($l4 + 3840) & 0xFFFFFFFF);
$l22 = $t48;
$l20 = 0.0;
$l23 = 0.0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t49 = ($l21 === $l22);
if ($t49) { break 2; }
F305::run(($l4 + 5576) & 0xFFFFFFFF, ($l4 + 3840) & 0xFFFFFFFF, $l21);
F315::run(($l4 + 5320) & 0xFFFFFFFF, ($l4 + 5576) & 0xFFFFFFFF);
do {
$t50 = __loadI328U($l4 + 5576);
$t51 = ($t50 < 2);
if ($t51) { break 1; }
F292::run(($l4 + 5576) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 5768) & 0xFFFFFFFF, ($l4 + 5320) & 0xFFFFFFFF, 56);
$l8 = 0;
$t52 = F313::run(($l4 + 5768) & 0xFFFFFFFF);
$l12 = $t52;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = (__ltu64($l8, $l12)) ? $l12 : $l8;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t53 = ($l11 === $l8);
if ($t53) { break 2; }
F305::run(($l4 + 5496) & 0xFFFFFFFF, ($l4 + 5768) & 0xFFFFFFFF, $l8);
F320::run(($l4 + 5320) & 0xFFFFFFFF, ($l4 + 5496) & 0xFFFFFFFF);
do {
$t54 = __loadI328U($l4 + 5496);
$t55 = ($t54 < 2);
if ($t55) { break 1; }
F292::run(($l4 + 5496) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 5712) & 0xFFFFFFFF, ($l4 + 5320) & 0xFFFFFFFF, 56);
$t56 = __loadI328U($l4 + 5712);
$l5 = $t56;
$t57 = $l5;
if ($t57) { break 3; }
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
do {
$t58 = __loadI328U($l4 + 5768);
$t59 = ($t58 < 2);
if ($t59) { break 1; }
F292::run(($l4 + 5768) & 0xFFFFFFFF);
} while (false);
$l21 = __add64($l21, 1);
continue 3;
} while (false);
$t60 = F302::run(($l4 + 5712) & 0xFFFFFFFF, 0.0);
$l15 = $t60;
do {
$t61 = ($l5 === 1);
if ($t61) { break 1; }
F292::run(($l4 + 5712) & 0xFFFFFFFF);
} while (false);
$l8 = __add64($l8, 1);
$l5 = $l6 & 1;
$l6 = 0;
$t62 = F318::run(($l5) ? $l15 : $l23, $l15);
$l23 = $t62;
$t63 = F319::run(($l5) ? $l15 : $l20, $l15);
$l20 = $t63;
continue 1;
}
break;
}
} while (false);
F321::run(($l4 + 1008) & 0xFFFFFFFF, ($l4 + 3896) & 0xFFFFFFFF, $l23, $l20);
__storeI64($l4 + 2872, 0);
__storeI64($l4 + 2864, 4);
__storeI32($l4 + 2860, 0);
__storeI32($l4 + 2856, 270504);
$t64 = __loadF64($l4 + 1024);
$l24 = $t64;
$t65 = __loadF64($l4 + 1016);
$l25 = $t65;
$t66 = __loadF64($l4 + 1008);
$l26 = $t66;
F297::run(($l4 + 2800) & 0xFFFFFFFF, ($l4 + 3784) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF);
do {
$t67 = __loadI328U($l4 + 3784);
$t68 = ($t67 < 2);
if ($t68) { break 1; }
F292::run(($l4 + 3784) & 0xFFFFFFFF);
} while (false);
F314::run(($l4 + 984) & 0xFFFFFFFF, ($l4 + 2800) & 0xFFFFFFFF, 266770, 0, 5, 0);
$t69 = __loadI64($l4 + 1000);
$l8 = $t69;
$t70 = __loadI64($l4 + 992);
$l11 = $t70;
$t71 = __loadI32($l4 + 988);
$l6 = $t71;
$t72 = __loadI32($l4 + 984);
$l5 = $t72;
do {
$t73 = __loadI328U($l4 + 2800);
$t74 = ($t73 < 2);
if ($t74) { break 1; }
F292::run(($l4 + 2800) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 3764, $l6);
__storeI32($l4 + 3760, $l5);
__storeI64($l4 + 3776, $l8);
__storeI64($l4 + 3768, $l11);
$l14 = 0;
do {
$l6 = (int)(($l8 < -6917529027641081856));
$t75 = ((($l6) ? ((__shru64($l8, 56)) & 31) : $l11) !== 5);
if ($t75) { break 1; }
$t76 = F20::run(($l6) ? (($l4 + 3760) & 0xFFFFFFFF) : $l5, 266770, 5);
$l14 = (int)(($t76 === 0));
} while (false);
do {
$t77 = ($l8 < 1);
if ($t77) { break 1; }
F61::run(($l4 + 3760) & 0xFFFFFFFF);
} while (false);
do {
do {
$l27 = (int)(($l25 <= $l26));
$t78 = ($l27 === 0);
if ($t78) { break 1; }
$l23 = __u64tof($l7);
break 2;
} while (false);
__storeI64($l4 + 5312, 0);
__storeI64($l4 + 5304, 9);
$l5 = 0;
__storeI32($l4 + 5300, 0);
__storeI32($l4 + 5296, 270599);
F297::run(($l4 + 5768) & 0xFFFFFFFF, ($l4 + 3896) & 0xFFFFFFFF, ($l4 + 5296) & 0xFFFFFFFF);
__storeI64($l4 + 5288, 0);
__storeI64($l4 + 5280, 4);
__storeI32($l4 + 5276, 0);
__storeI32($l4 + 5272, 263330);
F297::run(($l4 + 5496) & 0xFFFFFFFF, ($l4 + 3896) & 0xFFFFFFFF, ($l4 + 5272) & 0xFFFFFFFF);
$t79 = __loadI328U($l4 + 5496);
$l6 = $t79;
$t80 = __loadI328U($l4 + 5504);
$l13 = ((int)(($l6 !== 1))) | $t80;
do {
$t81 = ($l6 < 2);
if ($t81) { break 1; }
F292::run(($l4 + 5496) & 0xFFFFFFFF);
} while (false);
do {
$t82 = (($l13 & 1) === 0);
if ($t82) { break 1; }
__storeI64($l4 + 5264, 0);
__storeI64($l4 + 5256, 4);
__storeI32($l4 + 5252, 0);
__storeI32($l4 + 5248, 263330);
F297::run(($l4 + 5320) & 0xFFFFFFFF, ($l4 + 5768) & 0xFFFFFFFF, ($l4 + 5248) & 0xFFFFFFFF);
$t83 = __loadI328U($l4 + 5320);
$l6 = $t83;
$t84 = __loadI328U($l4 + 5328);
$l5 = ((int)(($l6 !== 1))) | $t84;
$t85 = ($l6 < 2);
if ($t85) { break 1; }
F292::run(($l4 + 5320) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 5240, 0);
__storeI64($l4 + 5232, 8);
__storeI32($l4 + 5228, 0);
__storeI32($l4 + 5224, 266749);
F297::run(($l4 + 5120) & 0xFFFFFFFF, ($l4 + 5768) & 0xFFFFFFFF, ($l4 + 5224) & 0xFFFFFFFF);
$t86 = __loadI328U($l4 + 5128);
$l6 = $t86;
do {
$t87 = __loadI328U($l4 + 5120);
$l13 = $t87;
$t88 = ($l13 < 2);
if ($t88) { break 1; }
F292::run(($l4 + 5120) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 5216, 0);
__storeI64($l4 + 5208, 9);
__storeI32($l4 + 5204, 0);
__storeI32($l4 + 5200, 270826);
F297::run(($l4 + 5064) & 0xFFFFFFFF, ($l4 + 5768) & 0xFFFFFFFF, ($l4 + 5200) & 0xFFFFFFFF);
__storeI64($l4 + 5192, 0);
__storeI64($l4 + 5184, 5);
__storeI32($l4 + 5180, 0);
__storeI32($l4 + 5176, 266142);
F297::run(($l4 + 5712) & 0xFFFFFFFF, ($l4 + 5064) & 0xFFFFFFFF, ($l4 + 5176) & 0xFFFFFFFF);
do {
$t89 = __loadI328U($l4 + 5064);
$t90 = ($t89 < 2);
if ($t90) { break 1; }
F292::run(($l4 + 5064) & 0xFFFFFFFF);
} while (false);
F314::run(($l4 + 960) & 0xFFFFFFFF, ($l4 + 5712) & 0xFFFFFFFF, 272289, 0, 7, 0);
$t91 = __loadI64($l4 + 976);
__storeI64($l4 + 5392, $t91);
$t92 = __loadI64($l4 + 968);
__storeI64($l4 + 5384, $t92);
$t93 = __loadI64($l4 + 960);
__storeI64($l4 + 5376, $t93);
do {
$t94 = __loadI328U($l4 + 5712);
$t95 = ($t94 < 2);
if ($t95) { break 1; }
F292::run(($l4 + 5712) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 5056, 0);
__storeI64($l4 + 5048, 9);
__storeI32($l4 + 5044, 0);
__storeI32($l4 + 5040, 270826);
F297::run(($l4 + 4984) & 0xFFFFFFFF, ($l4 + 5768) & 0xFFFFFFFF, ($l4 + 5040) & 0xFFFFFFFF);
do {
$t96 = __loadI328U($l4 + 5768);
$t97 = ($t96 < 2);
if ($t97) { break 1; }
F292::run(($l4 + 5768) & 0xFFFFFFFF);
} while (false);
$l28 = $l14 ^ 1;
$l13 = (int)(($l13 === 1));
__storeI64($l4 + 4976, 0);
__storeI64($l4 + 4968, 5);
__storeI32($l4 + 4964, 0);
__storeI32($l4 + 4960, 269094);
F297::run(($l4 + 4904) & 0xFFFFFFFF, ($l4 + 4984) & 0xFFFFFFFF, ($l4 + 4960) & 0xFFFFFFFF);
do {
$t98 = __loadI328U($l4 + 4984);
$t99 = ($t98 < 2);
if ($t99) { break 1; }
F292::run(($l4 + 4984) & 0xFFFFFFFF);
} while (false);
$l6 = ($l13) ? $l6 : $l28;
$t100 = F302::run(($l4 + 4904) & 0xFFFFFFFF, 1.0);
$l29 = $t100;
do {
$t101 = __loadI328U($l4 + 4904);
$t102 = ($t101 < 2);
if ($t102) { break 1; }
F292::run(($l4 + 4904) & 0xFFFFFFFF);
} while (false);
$l30 = $l25 + ($l24 * (0.01));
$l31 = $l25 - $l26;
$t103 = F319::run(1.0, \ceil((__fdiv($l31, $l24))));
$l21 = __sat_u64($t103);
$l23 = __u64tof($l7);
$l13 = $l5 ^ 4294967295;
$l28 = $l6 & 1;
$l12 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t104 = __ltu64($l21, $l12);
if ($t104) { break 2; }
do {
$l15 = $l26 + ($l24 * (__u64tof($l12)));
$t105 = (((int)(($l15 > $l30))) === 0);
if ($t105) { break 1; }
$t106 = __loadI64($l4 + 5392);
$t107 = ($t106 >= 1);
if ($t107) { break 4; }
break 5;
} while (false);
__storeI64($l4 + 4896, 0);
__storeI64($l4 + 4888, 7);
__storeI32($l4 + 4884, 0);
__storeI32($l4 + 4880, 270247);
F297::run(($l4 + 4824) & 0xFFFFFFFF, ($l4 + 3896) & 0xFFFFFFFF, ($l4 + 4880) & 0xFFFFFFFF);
$t108 = __loadI328U($l4 + 4824);
$l5 = $t108;
$t109 = __loadI328U($l4 + 4832);
$l6 = ((int)(($l5 === 1))) & $t109;
do {
$t110 = ($l5 < 2);
if ($t110) { break 1; }
F292::run(($l4 + 4824) & 0xFFFFFFFF);
} while (false);
do {
$l15 = __fdiv((($l6) ? ($l25 - $l15) : ($l15 - $l26)), $l31);
$l20 = $l19 * ((($l15 < (0.0))) ? (0.0) : ((($l15 > (1.0))) ? (1.0) : $l15));
$t111 = ($l13 | (((int)(($l20 > (0.0)))) ^ 4294967295)) & 1;
if ($t111) { break 1; }
do {
$t112 = ($l28 === 0);
if ($t112) { break 1; }
__storeI64($l4 + 4816, 0);
__storeI64($l4 + 4808, 12);
__storeI32($l4 + 4804, 0);
__storeI32($l4 + 4800, 303047);
F89::run($l0, ($l4 + 4800) & 0xFFFFFFFF);
F303::run(($l4 + 776) & 0xFFFFFFFF, $l17);
$t113 = __loadI64($l4 + 792);
$l8 = $t113;
__storeI64($l4 + 4792, $l8);
$t114 = __loadI64($l4 + 784);
__storeI64($l4 + 4784, $t114);
$t115 = __loadI64($l4 + 776);
__storeI64($l4 + 4776, $t115);
F89::run($l0, ($l4 + 4776) & 0xFFFFFFFF);
do {
$t116 = ($l8 < 1);
if ($t116) { break 1; }
F61::run(($l4 + 4776) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 4768, 0);
__storeI64($l4 + 4760, 6);
__storeI32($l4 + 4756, 0);
__storeI32($l4 + 4752, 303000);
F89::run($l0, ($l4 + 4752) & 0xFFFFFFFF);
F303::run(($l4 + 752) & 0xFFFFFFFF, $l16);
$t117 = __loadI64($l4 + 768);
$l8 = $t117;
__storeI64($l4 + 4744, $l8);
$t118 = __loadI64($l4 + 760);
__storeI64($l4 + 4736, $t118);
$t119 = __loadI64($l4 + 752);
__storeI64($l4 + 4728, $t119);
F89::run($l0, ($l4 + 4728) & 0xFFFFFFFF);
do {
$t120 = ($l8 < 1);
if ($t120) { break 1; }
F61::run(($l4 + 4728) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 4720, 0);
__storeI64($l4 + 4712, 5);
__storeI32($l4 + 4708, 0);
__storeI32($l4 + 4704, 303272);
F89::run($l0, ($l4 + 4704) & 0xFFFFFFFF);
F303::run(($l4 + 728) & 0xFFFFFFFF, $l20);
$t121 = __loadI64($l4 + 744);
$l8 = $t121;
__storeI64($l4 + 4696, $l8);
$t122 = __loadI64($l4 + 736);
__storeI64($l4 + 4688, $t122);
$t123 = __loadI64($l4 + 728);
__storeI64($l4 + 4680, $t123);
F89::run($l0, ($l4 + 4680) & 0xFFFFFFFF);
do {
$t124 = ($l8 < 1);
if ($t124) { break 1; }
F61::run(($l4 + 4680) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 4672, 0);
__storeI64($l4 + 4664, 22);
__storeI32($l4 + 4660, 0);
__storeI32($l4 + 4656, 303525);
F89::run($l0, ($l4 + 4656) & 0xFFFFFFFF);
F299::run(($l4 + 704) & 0xFFFFFFFF, ($l4 + 5376) & 0xFFFFFFFF);
$t125 = __loadI64($l4 + 720);
$l8 = $t125;
__storeI64($l4 + 4648, $l8);
$t126 = __loadI64($l4 + 712);
__storeI64($l4 + 4640, $t126);
$t127 = __loadI64($l4 + 704);
__storeI64($l4 + 4632, $t127);
F89::run($l0, ($l4 + 4632) & 0xFFFFFFFF);
do {
$t128 = ($l8 < 1);
if ($t128) { break 1; }
F61::run(($l4 + 4632) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 4624, 0);
__storeI64($l4 + 4616, 16);
__storeI32($l4 + 4612, 0);
__storeI32($l4 + 4608, 303361);
F89::run($l0, ($l4 + 4608) & 0xFFFFFFFF);
F303::run(($l4 + 680) & 0xFFFFFFFF, $l29);
$t129 = __loadI64($l4 + 696);
$l8 = $t129;
__storeI64($l4 + 4600, $l8);
$t130 = __loadI64($l4 + 688);
__storeI64($l4 + 4592, $t130);
$t131 = __loadI64($l4 + 680);
__storeI64($l4 + 4584, $t131);
F89::run($l0, ($l4 + 4584) & 0xFFFFFFFF);
do {
$t132 = ($l8 < 1);
if ($t132) { break 1; }
F61::run(($l4 + 4584) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 4576, 0);
__storeI64($l4 + 4568, 3);
__storeI32($l4 + 4564, 0);
__storeI32($l4 + 4560, 278598);
F89::run($l0, ($l4 + 4560) & 0xFFFFFFFF);
break 2;
} while (false);
$l8 = 0;
__storeI64($l4 + 4552, 0);
__storeI64($l4 + 4544, 4);
__storeI32($l4 + 4540, 0);
__storeI32($l4 + 4536, 270540);
__storeI64($l4 + 5672, 0);
__storeI64($l4 + 5664, 17);
__storeI32($l4 + 5660, 0);
__storeI32($l4 + 5656, 303184);
F89::run($l0, ($l4 + 5656) & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t133 = ($l7 === $l8);
if ($t133) { break 2; }
F322::run(($l4 + 944) & 0xFFFFFFFF, $l17, $l16, $l20, $l18 + (__fdiv(((__u64tof($l8)) * (6.283185307179586)), $l23)));
$t134 = __loadF64($l4 + 952);
$l15 = $t134;
$t135 = __loadF64($l4 + 944);
F303::run(($l4 + 920) & 0xFFFFFFFF, $t135);
$t136 = __loadI64($l4 + 936);
$l11 = $t136;
__storeI64($l4 + 5592, $l11);
$t137 = __loadI64($l4 + 928);
__storeI64($l4 + 5584, $t137);
$t138 = __loadI64($l4 + 920);
__storeI64($l4 + 5576, $t138);
F89::run($l0, ($l4 + 5576) & 0xFFFFFFFF);
do {
$t139 = ($l11 < 1);
if ($t139) { break 1; }
F61::run(($l4 + 5576) & 0xFFFFFFFF);
} while (false);
F88::run($l0, 44);
F303::run(($l4 + 896) & 0xFFFFFFFF, $l15);
$t140 = __loadI64($l4 + 912);
$l11 = $t140;
__storeI64($l4 + 4496, $l11);
$t141 = __loadI64($l4 + 904);
__storeI64($l4 + 4488, $t141);
$t142 = __loadI64($l4 + 896);
__storeI64($l4 + 4480, $t142);
F89::run($l0, ($l4 + 4480) & 0xFFFFFFFF);
do {
$t143 = ($l11 < 1);
if ($t143) { break 1; }
F61::run(($l4 + 4480) & 0xFFFFFFFF);
} while (false);
F88::run($l0, 32);
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
__storeI64($l4 + 4440, 0);
__storeI64($l4 + 4432, 8);
__storeI32($l4 + 4428, 0);
__storeI32($l4 + 4424, 303352);
F89::run($l0, ($l4 + 4424) & 0xFFFFFFFF);
F299::run(($l4 + 872) & 0xFFFFFFFF, ($l4 + 4536) & 0xFFFFFFFF);
$t144 = __loadI64($l4 + 888);
$l8 = $t144;
__storeI64($l4 + 4384, $l8);
$t145 = __loadI64($l4 + 880);
__storeI64($l4 + 4376, $t145);
$t146 = __loadI64($l4 + 872);
__storeI64($l4 + 4368, $t146);
F89::run($l0, ($l4 + 4368) & 0xFFFFFFFF);
do {
$t147 = ($l8 < 1);
if ($t147) { break 1; }
F61::run(($l4 + 4368) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 4304, 0);
__storeI64($l4 + 4296, 16);
__storeI32($l4 + 4292, 0);
__storeI32($l4 + 4288, 302923);
F89::run($l0, ($l4 + 4288) & 0xFFFFFFFF);
F303::run(($l4 + 848) & 0xFFFFFFFF, 0.0);
$t148 = __loadI64($l4 + 864);
$l8 = $t148;
__storeI64($l4 + 5648, $l8);
$t149 = __loadI64($l4 + 856);
__storeI64($l4 + 5640, $t149);
$t150 = __loadI64($l4 + 848);
__storeI64($l4 + 5632, $t150);
F89::run($l0, ($l4 + 5632) & 0xFFFFFFFF);
do {
$t151 = ($l8 < 1);
if ($t151) { break 1; }
F61::run(($l4 + 5632) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 5568, 0);
__storeI64($l4 + 5560, 10);
__storeI32($l4 + 5556, 0);
__storeI32($l4 + 5552, 303537);
F89::run($l0, ($l4 + 5552) & 0xFFFFFFFF);
F299::run(($l4 + 824) & 0xFFFFFFFF, ($l4 + 5376) & 0xFFFFFFFF);
$t152 = __loadI64($l4 + 840);
$l8 = $t152;
__storeI64($l4 + 5488, $l8);
$t153 = __loadI64($l4 + 832);
__storeI64($l4 + 5480, $t153);
$t154 = __loadI64($l4 + 824);
__storeI64($l4 + 5472, $t154);
F89::run($l0, ($l4 + 5472) & 0xFFFFFFFF);
do {
$t155 = ($l8 < 1);
if ($t155) { break 1; }
F61::run(($l4 + 5472) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 5464, 0);
__storeI64($l4 + 5456, 16);
__storeI32($l4 + 5452, 0);
__storeI32($l4 + 5448, 303361);
F89::run($l0, ($l4 + 5448) & 0xFFFFFFFF);
F303::run(($l4 + 800) & 0xFFFFFFFF, $l29);
$t156 = __loadI64($l4 + 816);
$l8 = $t156;
__storeI64($l4 + 5440, $l8);
$t157 = __loadI64($l4 + 808);
__storeI64($l4 + 5432, $t157);
$t158 = __loadI64($l4 + 800);
__storeI64($l4 + 5424, $t158);
F89::run($l0, ($l4 + 5424) & 0xFFFFFFFF);
do {
$t159 = ($l8 < 1);
if ($t159) { break 1; }
F61::run(($l4 + 5424) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 5416, 0);
__storeI64($l4 + 5408, 3);
__storeI32($l4 + 5404, 0);
__storeI32($l4 + 5400, 278598);
F89::run($l0, ($l4 + 5400) & 0xFFFFFFFF);
$t160 = __loadI64($l4 + 4552);
$t161 = ($t160 < 1);
if ($t161) { break 1; }
F61::run(($l4 + 4536) & 0xFFFFFFFF);
} while (false);
do {
$t162 = __loadI64($l0 + 24);
$t163 = __ltu64($t162, 16777217);
if ($t163) { break 1; }
$t164 = __loadI64($l4 + 5392);
$t165 = ($t164 < 1);
if ($t165) { break 6; }
F61::run(($l4 + 5376) & 0xFFFFFFFF);
break 6;
} while (false);
$l12 = __add64($l12, 1);
$t166 = ($l12 !== 0);
if ($t166) { continue 1; }
break;
}
F38::run(903746784, 184);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t167 = __loadI64($l4 + 5392);
$t168 = ($t167 < 1);
if ($t168) { break 2; }
} while (false);
F61::run(($l4 + 5376) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 5568, 0);
__storeI64($l4 + 5560, 8);
__storeI32($l4 + 5556, 0);
__storeI32($l4 + 5552, 270609);
F297::run(($l4 + 5656) & 0xFFFFFFFF, ($l4 + 3896) & 0xFFFFFFFF, ($l4 + 5552) & 0xFFFFFFFF);
__storeI64($l4 + 5488, 0);
__storeI64($l4 + 5480, 4);
__storeI32($l4 + 5476, 0);
__storeI32($l4 + 5472, 263330);
F297::run(($l4 + 4480) & 0xFFFFFFFF, ($l4 + 3896) & 0xFFFFFFFF, ($l4 + 5472) & 0xFFFFFFFF);
$t169 = __loadI328U($l4 + 4480);
$l5 = $t169;
$t170 = __loadI328U($l4 + 4488);
$l6 = ((int)(($l5 !== 1))) | $t170;
do {
$t171 = ($l5 < 2);
if ($t171) { break 1; }
F292::run(($l4 + 4480) & 0xFFFFFFFF);
} while (false);
do {
$t172 = (($l6 & 1) === 0);
if ($t172) { break 1; }
__storeI64($l4 + 5464, 0);
__storeI64($l4 + 5456, 4);
__storeI32($l4 + 5452, 0);
__storeI32($l4 + 5448, 263330);
F297::run(($l4 + 4424) & 0xFFFFFFFF, ($l4 + 5656) & 0xFFFFFFFF, ($l4 + 5448) & 0xFFFFFFFF);
$t173 = __loadI328U($l4 + 4432);
$t174 = __loadI328U($l4 + 4424);
$l5 = $t174;
$l6 = (($l5 === 1)) ? $t173 : $l14;
do {
$t175 = ($l5 < 2);
if ($t175) { break 1; }
F292::run(($l4 + 4424) & 0xFFFFFFFF);
} while (false);
do {
$t176 = (($l6 & 1) === 0);
if ($t176) { break 1; }
__storeI64($l4 + 5440, 0);
__storeI64($l4 + 5432, 9);
__storeI32($l4 + 5428, 0);
__storeI32($l4 + 5424, 270826);
F297::run(($l4 + 5576) & 0xFFFFFFFF, ($l4 + 5656) & 0xFFFFFFFF, ($l4 + 5424) & 0xFFFFFFFF);
do {
$t177 = __loadI328U($l4 + 5656);
$t178 = ($t177 < 2);
if ($t178) { break 1; }
F292::run(($l4 + 5656) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 5416, 0);
__storeI64($l4 + 5408, 5);
__storeI32($l4 + 5404, 0);
__storeI32($l4 + 5400, 266142);
F297::run(($l4 + 4368) & 0xFFFFFFFF, ($l4 + 5576) & 0xFFFFFFFF, ($l4 + 5400) & 0xFFFFFFFF);
F314::run(($l4 + 656) & 0xFFFFFFFF, ($l4 + 4368) & 0xFFFFFFFF, 300992, 0, 7, 0);
$t179 = __loadI64($l4 + 672);
__storeI64($l4 + 5648, $t179);
$t180 = __loadI64($l4 + 664);
__storeI64($l4 + 5640, $t180);
$t181 = __loadI64($l4 + 656);
__storeI64($l4 + 5632, $t181);
do {
$t182 = __loadI328U($l4 + 4368);
$t183 = ($t182 < 2);
if ($t183) { break 1; }
F292::run(($l4 + 4368) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 4360, 0);
__storeI64($l4 + 4352, 5);
__storeI32($l4 + 4348, 0);
__storeI32($l4 + 4344, 269094);
F297::run(($l4 + 4288) & 0xFFFFFFFF, ($l4 + 5576) & 0xFFFFFFFF, ($l4 + 4344) & 0xFFFFFFFF);
do {
$t184 = __loadI328U($l4 + 5576);
$t185 = ($t184 < 2);
if ($t185) { break 1; }
F292::run(($l4 + 5576) & 0xFFFFFFFF);
} while (false);
$t186 = F302::run(($l4 + 4288) & 0xFFFFFFFF, 1.0);
$l30 = $t186;
do {
$t187 = __loadI328U($l4 + 4288);
$t188 = ($t187 < 2);
if ($t188) { break 1; }
F292::run(($l4 + 4288) & 0xFFFFFFFF);
} while (false);
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t189 = ($l7 !== $l8);
if ($t189) { break 1; }
$t190 = __loadI64($l4 + 5648);
$t191 = ($t190 < 1);
if ($t191) { break 5; }
F61::run(($l4 + 5632) & 0xFFFFFFFF);
break 5;
} while (false);
F322::run(($l4 + 640) & 0xFFFFFFFF, $l17, $l16, $l19, $l18 + (__fdiv(((__u64tof($l8)) * (6.283185307179586)), $l23)));
__storeI64($l4 + 4280, 0);
__storeI64($l4 + 4272, 10);
__storeI32($l4 + 4268, 0);
__storeI32($l4 + 4264, 303689);
$t192 = __loadF64($l4 + 648);
$l15 = $t192;
$t193 = __loadF64($l4 + 640);
$l20 = $t193;
F89::run($l0, ($l4 + 4264) & 0xFFFFFFFF);
F303::run(($l4 + 616) & 0xFFFFFFFF, $l17);
$t194 = __loadI64($l4 + 632);
$l11 = $t194;
__storeI64($l4 + 4256, $l11);
$t195 = __loadI64($l4 + 624);
__storeI64($l4 + 4248, $t195);
$t196 = __loadI64($l4 + 616);
__storeI64($l4 + 4240, $t196);
F89::run($l0, ($l4 + 4240) & 0xFFFFFFFF);
do {
$t197 = ($l11 < 1);
if ($t197) { break 1; }
F61::run(($l4 + 4240) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 4232, 0);
__storeI64($l4 + 4224, 6);
__storeI32($l4 + 4220, 0);
__storeI32($l4 + 4216, 303682);
F89::run($l0, ($l4 + 4216) & 0xFFFFFFFF);
F303::run(($l4 + 592) & 0xFFFFFFFF, $l16);
$t198 = __loadI64($l4 + 608);
$l11 = $t198;
__storeI64($l4 + 4208, $l11);
$t199 = __loadI64($l4 + 600);
__storeI64($l4 + 4200, $t199);
$t200 = __loadI64($l4 + 592);
__storeI64($l4 + 4192, $t200);
F89::run($l0, ($l4 + 4192) & 0xFFFFFFFF);
do {
$t201 = ($l11 < 1);
if ($t201) { break 1; }
F61::run(($l4 + 4192) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 4184, 0);
__storeI64($l4 + 4176, 6);
__storeI32($l4 + 4172, 0);
__storeI32($l4 + 4168, 303675);
F89::run($l0, ($l4 + 4168) & 0xFFFFFFFF);
F303::run(($l4 + 568) & 0xFFFFFFFF, $l20);
$t202 = __loadI64($l4 + 584);
$l11 = $t202;
__storeI64($l4 + 4160, $l11);
$t203 = __loadI64($l4 + 576);
__storeI64($l4 + 4152, $t203);
$t204 = __loadI64($l4 + 568);
__storeI64($l4 + 4144, $t204);
F89::run($l0, ($l4 + 4144) & 0xFFFFFFFF);
do {
$t205 = ($l11 < 1);
if ($t205) { break 1; }
F61::run(($l4 + 4144) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 4136, 0);
__storeI64($l4 + 4128, 6);
__storeI32($l4 + 4124, 0);
__storeI32($l4 + 4120, 303668);
F89::run($l0, ($l4 + 4120) & 0xFFFFFFFF);
F303::run(($l4 + 544) & 0xFFFFFFFF, $l15);
$t206 = __loadI64($l4 + 560);
$l11 = $t206;
__storeI64($l4 + 4112, $l11);
$t207 = __loadI64($l4 + 552);
__storeI64($l4 + 4104, $t207);
$t208 = __loadI64($l4 + 544);
__storeI64($l4 + 4096, $t208);
F89::run($l0, ($l4 + 4096) & 0xFFFFFFFF);
do {
$t209 = ($l11 < 1);
if ($t209) { break 1; }
F61::run(($l4 + 4096) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 4088, 0);
__storeI64($l4 + 4080, 10);
__storeI32($l4 + 4076, 0);
__storeI32($l4 + 4072, 303537);
F89::run($l0, ($l4 + 4072) & 0xFFFFFFFF);
F299::run(($l4 + 520) & 0xFFFFFFFF, ($l4 + 5632) & 0xFFFFFFFF);
$t210 = __loadI64($l4 + 536);
$l11 = $t210;
__storeI64($l4 + 4064, $l11);
$t211 = __loadI64($l4 + 528);
__storeI64($l4 + 4056, $t211);
$t212 = __loadI64($l4 + 520);
__storeI64($l4 + 4048, $t212);
F89::run($l0, ($l4 + 4048) & 0xFFFFFFFF);
do {
$t213 = ($l11 < 1);
if ($t213) { break 1; }
F61::run(($l4 + 4048) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 4040, 0);
__storeI64($l4 + 4032, 16);
__storeI32($l4 + 4028, 0);
__storeI32($l4 + 4024, 303361);
F89::run($l0, ($l4 + 4024) & 0xFFFFFFFF);
F303::run(($l4 + 496) & 0xFFFFFFFF, $l30);
$t214 = __loadI64($l4 + 512);
$l11 = $t214;
__storeI64($l4 + 4016, $l11);
$t215 = __loadI64($l4 + 504);
__storeI64($l4 + 4008, $t215);
$t216 = __loadI64($l4 + 496);
__storeI64($l4 + 4000, $t216);
F89::run($l0, ($l4 + 4000) & 0xFFFFFFFF);
do {
$t217 = ($l11 < 1);
if ($t217) { break 1; }
F61::run(($l4 + 4000) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3992, 0);
__storeI64($l4 + 3984, 3);
__storeI32($l4 + 3980, 0);
__storeI32($l4 + 3976, 278598);
F89::run($l0, ($l4 + 3976) & 0xFFFFFFFF);
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
$t218 = __loadI328U($l4 + 5656);
$t219 = ($t218 < 2);
if ($t219) { break 2; }
F292::run(($l4 + 5656) & 0xFFFFFFFF);
break 2;
} while (false);
$t220 = __loadI328U($l4 + 5656);
$t221 = ($t220 < 2);
if ($t221) { break 1; }
F292::run(($l4 + 5656) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2792, 0);
__storeI64($l4 + 2784, 9);
__storeI32($l4 + 2780, 0);
__storeI32($l4 + 2776, 270796);
F297::run(($l4 + 3704) & 0xFFFFFFFF, $l1, ($l4 + 2776) & 0xFFFFFFFF);
__storeI64($l4 + 2768, 0);
__storeI64($l4 + 2760, 11);
__storeI32($l4 + 2756, 0);
__storeI32($l4 + 2752, 265631);
F297::run(($l4 + 3648) & 0xFFFFFFFF, ($l4 + 3896) & 0xFFFFFFFF, ($l4 + 2752) & 0xFFFFFFFF);
__storeI64($l4 + 2744, 0);
__storeI64($l4 + 2736, 4);
__storeI32($l4 + 2732, 0);
__storeI32($l4 + 2728, 263330);
F297::run(($l4 + 2672) & 0xFFFFFFFF, ($l4 + 3896) & 0xFFFFFFFF, ($l4 + 2728) & 0xFFFFFFFF);
$t222 = __loadI328U($l4 + 2672);
$l5 = $t222;
$t223 = __loadI328U($l4 + 2680);
$l6 = ((int)(($l5 !== 1))) | $t223;
do {
$t224 = ($l5 < 2);
if ($t224) { break 1; }
F292::run(($l4 + 2672) & 0xFFFFFFFF);
} while (false);
$l31 = __fdiv((6.283185307179586), $l23);
do {
do {
do {
do {
$t225 = (($l6 & 1) === 0);
if ($t225) { break 1; }
__storeI64($l4 + 2664, 0);
__storeI64($l4 + 2656, 4);
__storeI32($l4 + 2652, 0);
__storeI32($l4 + 2648, 263330);
F297::run(($l4 + 2592) & 0xFFFFFFFF, ($l4 + 3648) & 0xFFFFFFFF, ($l4 + 2648) & 0xFFFFFFFF);
$t226 = __loadI328U($l4 + 2600);
$t227 = __loadI328U($l4 + 2592);
$l5 = $t227;
$l6 = (($l5 === 1)) ? $t226 : $l14;
do {
$t228 = ($l5 < 2);
if ($t228) { break 1; }
F292::run(($l4 + 2592) & 0xFFFFFFFF);
} while (false);
$t229 = (($l6 & 1) === 0);
if ($t229) { break 2; }
__storeI64($l4 + 2584, 0);
__storeI64($l4 + 2576, 7);
__storeI32($l4 + 2572, 0);
__storeI32($l4 + 2568, 269503);
F297::run(($l4 + 2512) & 0xFFFFFFFF, ($l4 + 3648) & 0xFFFFFFFF, ($l4 + 2568) & 0xFFFFFFFF);
$t230 = F302::run(($l4 + 2512) & 0xFFFFFFFF, 10.0);
$l15 = $t230;
do {
$t231 = __loadI328U($l4 + 2512);
$t232 = ($t231 < 2);
if ($t232) { break 1; }
F292::run(($l4 + 2512) & 0xFFFFFFFF);
} while (false);
$l32 = $l19 + $l15;
$l5 = $l10;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t233 = ($l7 === $l8);
if ($t233) { break 2; }
$l30 = $l18 + ($l31 * (__u64tof($l8)));
F322::run(($l4 + 480) & 0xFFFFFFFF, $l17, $l16, $l32, $l30);
do {
$t234 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l11 = $t234;
$t235 = __loadI64((($l5 + 8) & 0xFFFFFFFF));
$t236 = (((($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $t235) === 0);
if ($t236) { break 1; }
$t237 = __loadF64($l4 + 488);
$l20 = $t237;
$t238 = __loadF64($l4 + 480);
$l23 = $t238;
__storeI64($l4 + 5592, 0);
__storeI64($l4 + 5584, 8);
__storeI32($l4 + 5580, 0);
__storeI32($l4 + 5576, 269864);
F297::run(($l4 + 5712) & 0xFFFFFFFF, ($l4 + 3648) & 0xFFFFFFFF, ($l4 + 5576) & 0xFFFFFFFF);
__storeI64($l4 + 5512, 0);
__storeI64($l4 + 5504, 8);
__storeI32($l4 + 5500, 0);
__storeI32($l4 + 5496, 269864);
F297::run(($l4 + 5768) & 0xFFFFFFFF, ($l4 + 3704) & 0xFFFFFFFF, ($l4 + 5496) & 0xFFFFFFFF);
$t239 = F302::run(($l4 + 5768) & 0xFFFFFFFF, 11.0);
$l15 = $t239;
do {
$t240 = __loadI328U($l4 + 5768);
$t241 = ($t240 < 2);
if ($t241) { break 1; }
F292::run(($l4 + 5768) & 0xFFFFFFFF);
} while (false);
$t242 = F302::run(($l4 + 5712) & 0xFFFFFFFF, $l15);
$l15 = $t242;
do {
$t243 = __loadI328U($l4 + 5712);
$t244 = ($t243 < 2);
if ($t244) { break 1; }
F292::run(($l4 + 5712) & 0xFFFFFFFF);
} while (false);
$l29 = $l3 + ($l15 * (-0.35));
$l20 = (($l20 < $l15)) ? $l15 : ((($l20 > $l29)) ? $l29 : $l20);
$l29 = $l15 * (0.5);
$l33 = $l29 + (2.0);
$l29 = ($l2 - $l29) + (-2.0);
$l23 = (($l23 < $l33)) ? $l33 : ((($l23 > $l29)) ? $l29 : $l23);
do {
do {
$t245 = F323::run($l30);
$t246 = (((int)(($t245 > (0.25)))) === 0);
if ($t246) { break 1; }
$l6 = 263733;
$l11 = 5;
break 2;
} while (false);
$t247 = F323::run($l30);
$l13 = (int)(($t247 < (-0.25)));
$l6 = ($l13) ? 271677 : 270936;
$l11 = ($l13) ? 3 : 6;
} while (false);
__storeI64($l4 + 5672, 0);
__storeI64($l4 + 5664, $l11);
__storeI32($l4 + 5660, 0);
__storeI32($l4 + 5656, $l6);
__storeI64($l4 + 5336, 0);
__storeI64($l4 + 5328, 7);
__storeI32($l4 + 5324, 0);
__storeI32($l4 + 5320, 301302);
F324::run($l0, $l5, $l23, $l20, ($l4 + 5656) & 0xFFFFFFFF, ($l4 + 3648) & 0xFFFFFFFF, ($l4 + 3704) & 0xFFFFFFFF, $l15, ($l4 + 5320) & 0xFFFFFFFF);
} while (false);
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
$t248 = __loadI328U($l4 + 3648);
$t249 = ($t248 < 2);
if ($t249) { break 4; }
break 3;
} while (false);
$t250 = __loadI328U($l4 + 3648);
$t251 = ($t250 >= 2);
if ($t251) { break 2; }
break 3;
} while (false);
$t252 = __loadI328U($l4 + 3648);
$t253 = ($t252 < 2);
if ($t253) { break 2; }
} while (false);
F292::run(($l4 + 3648) & 0xFFFFFFFF);
} while (false);
F69::run($l10, $l7, $l9);
__storeI64($l4 + 2504, 0);
__storeI64($l4 + 2496, 18);
__storeI32($l4 + 2492, 0);
__storeI32($l4 + 2488, 263381);
F297::run(($l4 + 2432) & 0xFFFFFFFF, $l1, ($l4 + 2488) & 0xFFFFFFFF);
F325::run($l0, ($l4 + 2432) & 0xFFFFFFFF);
do {
$t254 = __loadI328U($l4 + 2432);
$t255 = ($t254 < 2);
if ($t255) { break 1; }
F292::run(($l4 + 2432) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2424, 0);
__storeI64($l4 + 2416, 7);
__storeI32($l4 + 2412, 0);
__storeI32($l4 + 2408, 270247);
F297::run(($l4 + 2352) & 0xFFFFFFFF, ($l4 + 3896) & 0xFFFFFFFF, ($l4 + 2408) & 0xFFFFFFFF);
$t256 = __loadI328U($l4 + 2352);
$l5 = $t256;
$l6 = (int)(($l5 === 1));
$t257 = __loadI328U($l4 + 2360);
$l13 = $t257;
do {
$t258 = ($l5 < 2);
if ($t258) { break 1; }
F292::run(($l4 + 2352) & 0xFFFFFFFF);
} while (false);
$l34 = $l6 & $l13;
$l35 = $l31 * (0.5);
$l29 = $l25 - $l26;
$l36 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t259 = F313::run(($l4 + 3840) & 0xFFFFFFFF);
$t260 = !__ltu64($l36, $t259);
if ($t260) { break 2; }
F305::run(($l4 + 3592) & 0xFFFFFFFF, ($l4 + 3840) & 0xFFFFFFFF, $l36);
F315::run(($l4 + 3536) & 0xFFFFFFFF, ($l4 + 3592) & 0xFFFFFFFF);
__storeI64($l4 + 2344, 0);
__storeI64($l4 + 2336, 9);
__storeI32($l4 + 2332, 0);
__storeI32($l4 + 2328, 270816);
F297::run(($l4 + 3480) & 0xFFFFFFFF, ($l4 + 3592) & 0xFFFFFFFF, ($l4 + 2328) & 0xFFFFFFFF);
__storeI64($l4 + 2320, 0);
__storeI64($l4 + 2312, 9);
__storeI32($l4 + 2308, 0);
__storeI32($l4 + 2304, 270826);
F297::run(($l4 + 3424) & 0xFFFFFFFF, ($l4 + 3592) & 0xFFFFFFFF, ($l4 + 2304) & 0xFFFFFFFF);
__storeI64($l4 + 2296, 0);
__storeI64($l4 + 2288, 9);
__storeI32($l4 + 2284, 0);
__storeI32($l4 + 2280, 270846);
F297::run(($l4 + 3368) & 0xFFFFFFFF, ($l4 + 3592) & 0xFFFFFFFF, ($l4 + 2280) & 0xFFFFFFFF);
__storeI64($l4 + 2272, 0);
__storeI64($l4 + 2264, 5);
__storeI32($l4 + 2260, 0);
__storeI32($l4 + 2256, 266142);
F297::run(($l4 + 5768) & 0xFFFFFFFF, ($l4 + 3480) & 0xFFFFFFFF, ($l4 + 2256) & 0xFFFFFFFF);
__storeI64($l4 + 2248, 0);
__storeI64($l4 + 2240, 5);
__storeI32($l4 + 2236, 0);
__storeI32($l4 + 2232, 266142);
F297::run(($l4 + 2176) & 0xFFFFFFFF, ($l4 + 3424) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF);
F326::run(($l4 + 200) & 0xFFFFFFFF, $l1, $l36);
$t261 = __loadI32($l4 + 200);
$t262 = __loadI32($l4 + 204);
$t263 = __loadI64($l4 + 208);
$t264 = __loadI64($l4 + 216);
F314::run(($l4 + 176) & 0xFFFFFFFF, ($l4 + 2176) & 0xFFFFFFFF, $t261, $t262, $t263, $t264);
$t265 = __loadI64($l4 + 192);
$l8 = $t265;
$t266 = __loadI64($l4 + 184);
$l11 = $t266;
$t267 = __loadI32($l4 + 180);
$l5 = $t267;
$t268 = __loadI32($l4 + 176);
$l6 = $t268;
do {
$t269 = __loadI328U($l4 + 2176);
$t270 = ($t269 < 2);
if ($t270) { break 1; }
F292::run(($l4 + 2176) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 2120) & 0xFFFFFFFF, ($l4 + 5768) & 0xFFFFFFFF, 56);
F314::run(($l4 + 152) & 0xFFFFFFFF, ($l4 + 2120) & 0xFFFFFFFF, $l6, $l5, $l11, $l8);
$t271 = __loadI64($l4 + 168);
$l37 = $t271;
$t272 = __loadI64($l4 + 160);
$l8 = $t272;
$t273 = __loadI32($l4 + 156);
$l5 = $t273;
$t274 = __loadI32($l4 + 152);
$l6 = $t274;
do {
$t275 = __loadI328U($l4 + 2120);
$t276 = ($t275 < 2);
if ($t276) { break 1; }
F292::run(($l4 + 2120) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3360, $l37);
__storeI64($l4 + 3352, $l8);
__storeI32($l4 + 3348, $l5);
__storeI32($l4 + 3344, $l6);
__storeI64($l4 + 2112, 0);
__storeI64($l4 + 2104, 6);
__storeI32($l4 + 2100, 0);
__storeI32($l4 + 2096, 268204);
F297::run(($l4 + 2040) & 0xFFFFFFFF, ($l4 + 3592) & 0xFFFFFFFF, ($l4 + 2096) & 0xFFFFFFFF);
F314::run(($l4 + 128) & 0xFFFFFFFF, ($l4 + 2040) & 0xFFFFFFFF, 270943, 0, 6, 0);
$t277 = __loadI64($l4 + 144);
$l38 = $t277;
$t278 = __loadI64($l4 + 136);
$l8 = $t278;
$t279 = __loadI32($l4 + 132);
$l5 = $t279;
$t280 = __loadI32($l4 + 128);
$l6 = $t280;
do {
$t281 = __loadI328U($l4 + 2040);
$t282 = ($t281 < 2);
if ($t282) { break 1; }
F292::run(($l4 + 2040) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3336, $l38);
__storeI64($l4 + 3328, $l8);
__storeI32($l4 + 3324, $l5);
__storeI32($l4 + 3320, $l6);
__storeI64($l4 + 2032, 0);
__storeI64($l4 + 2024, 10);
__storeI32($l4 + 2020, 0);
__storeI32($l4 + 2016, 269873);
F297::run(($l4 + 1960) & 0xFFFFFFFF, ($l4 + 3592) & 0xFFFFFFFF, ($l4 + 2016) & 0xFFFFFFFF);
$t283 = F302::run(($l4 + 1960) & 0xFFFFFFFF, 6.0);
$l3 = $t283;
do {
$t284 = __loadI328U($l4 + 1960);
$t285 = ($t284 < 2);
if ($t285) { break 1; }
F292::run(($l4 + 1960) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1952, 0);
__storeI64($l4 + 1944, 12);
__storeI32($l4 + 1940, 0);
__storeI32($l4 + 1936, 270188);
F297::run(($l4 + 1880) & 0xFFFFFFFF, ($l4 + 3592) & 0xFFFFFFFF, ($l4 + 1936) & 0xFFFFFFFF);
$t286 = F302::run(($l4 + 1880) & 0xFFFFFFFF, 0.0);
$l2 = $t286;
do {
$t287 = __loadI328U($l4 + 1880);
$t288 = ($t287 < 2);
if ($t288) { break 1; }
F292::run(($l4 + 1880) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1872, 0);
__storeI64($l4 + 1864, 8);
__storeI32($l4 + 1860, 0);
__storeI32($l4 + 1856, 270590);
F297::run(($l4 + 1800) & 0xFFFFFFFF, ($l4 + 3592) & 0xFFFFFFFF, ($l4 + 1856) & 0xFFFFFFFF);
$t289 = __loadI328U($l4 + 1808);
$l5 = $t289;
do {
$t290 = __loadI328U($l4 + 1800);
$l6 = $t290;
$t291 = ($l6 < 2);
if ($t291) { break 1; }
F292::run(($l4 + 1800) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1792, 0);
__storeI64($l4 + 1784, 12);
__storeI32($l4 + 1780, 0);
__storeI32($l4 + 1776, 265610);
F297::run(($l4 + 1720) & 0xFFFFFFFF, ($l4 + 3592) & 0xFFFFFFFF, ($l4 + 1776) & 0xFFFFFFFF);
$t292 = __loadI328U($l4 + 1720);
$l13 = $t292;
$l10 = (int)(($l13 === 1));
$t293 = __loadI328U($l4 + 1728);
$l28 = $t293;
do {
$t294 = ($l13 < 2);
if ($t294) { break 1; }
F292::run(($l4 + 1720) & 0xFFFFFFFF);
} while (false);
$l6 = (int)(($l6 !== 1));
$l13 = $l10 & $l28;
__storeI64($l4 + 1712, 0);
__storeI64($l4 + 1704, 6);
__storeI32($l4 + 1700, 0);
__storeI32($l4 + 1696, 268793);
F297::run(($l4 + 3264) & 0xFFFFFFFF, ($l4 + 3592) & 0xFFFFFFFF, ($l4 + 1696) & 0xFFFFFFFF);
$t295 = __loadI328U($l4 + 3272);
$t296 = __loadI328U($l4 + 3264);
$l10 = $t296;
$t297 = F302::run(($l4 + 3264) & 0xFFFFFFFF, (($l10 === 1)) ? (($t295 & 1) ? (0.5) : (0.0)) : (0.0));
$l15 = $t297;
do {
$t298 = ($l10 < 2);
if ($t298) { break 1; }
F292::run(($l4 + 3264) & 0xFFFFFFFF);
} while (false);
$l28 = $l6 | $l5;
$l22 = 0;
__storeI64($l4 + 3256, 0);
__storeI64($l4 + 3248, 0);
__storeI64($l4 + 3240, 0);
__storeI64($l4 + 3232, 0);
__storeI64($l4 + 1688, 0);
__storeI64($l4 + 1680, 13);
__storeI32($l4 + 1676, 0);
__storeI32($l4 + 1672, 263474);
F297::run(($l4 + 3176) & 0xFFFFFFFF, ($l4 + 3592) & 0xFFFFFFFF, ($l4 + 1672) & 0xFFFFFFFF);
$l21 = 0;
do {
$l6 = $l13 ^ 1;
$t299 = (($l14 & $l6) !== 1);
if ($t299) { break 1; }
$l21 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t300 = ($l7 === $l8);
if ($t300) { break 2; }
F305::run(($l4 + 1616) & 0xFFFFFFFF, ($l4 + 3536) & 0xFFFFFFFF, $l8);
F320::run(($l4 + 1560) & 0xFFFFFFFF, ($l4 + 1616) & 0xFFFFFFFF);
do {
$t301 = __loadI328U($l4 + 1616);
$t302 = ($t301 < 2);
if ($t302) { break 1; }
F292::run(($l4 + 1616) & 0xFFFFFFFF);
} while (false);
do {
do {
$t303 = __loadI328U($l4 + 1560);
$l5 = $t303;
$t304 = ($l5 < 2);
if ($t304) { break 1; }
F292::run(($l4 + 1560) & 0xFFFFFFFF);
break 2;
} while (false);
$t305 = $l5;
if ($t305) { break 1; }
$l21 = __add64($l8, 1);
break 3;
} while (false);
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
$l6 = ($l14 & $l28) & $l6;
$l13 = 0;
$l39 = 0;
$l40 = 0;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = (__ltu64($l7, $l11)) ? $l11 : $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = ((int)(($l13 === 0))) | ((int)(($l40 === 0)));
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = $l11;
$t306 = ($l12 === $l8);
if ($t306) { break 2; }
$l9 = __remu64((__add64($l21, $l8)), $l7);
F305::run(($l4 + 3120) & 0xFFFFFFFF, ($l4 + 3536) & 0xFFFFFFFF, $l9);
$l11 = __add64($l8, 1);
F320::run(($l4 + 3064) & 0xFFFFFFFF, ($l4 + 3120) & 0xFFFFFFFF);
$t307 = __loadI328U($l4 + 3064);
$l5 = $t307;
$t308 = $l5;
if ($t308) { break 3; }
do {
$t309 = __loadI328U($l4 + 3120);
$t310 = ($t309 < 2);
if ($t310) { break 1; }
F292::run(($l4 + 3120) & 0xFFFFFFFF);
} while (false);
$t311 = ($l6 === 0);
if ($t311) { continue 1; }
F327::run($l0, $l13, $l22, 0, ($l4 + 3424) & 0xFFFFFFFF, ($l4 + 3344) & 0xFFFFFFFF, ($l4 + 3368) & 0xFFFFFFFF, $l15);
$t312 = ($l10 === 0);
if ($t312) { break 7; }
continue 1;
}
} while (false);
do {
$t313 = __loadI328U($l4 + 3176);
$t314 = ($t313 < 2);
if ($t314) { break 1; }
F292::run(($l4 + 3176) & 0xFFFFFFFF);
} while (false);
do {
$t315 = ($l38 < 1);
if ($t315) { break 1; }
F61::run(($l4 + 3320) & 0xFFFFFFFF);
} while (false);
do {
$t316 = __loadI328U($l4 + 3480);
$t317 = ($t316 < 2);
if ($t317) { break 1; }
F292::run(($l4 + 3480) & 0xFFFFFFFF);
} while (false);
do {
$t318 = __loadI328U($l4 + 3536);
$t319 = ($t318 < 2);
if ($t319) { break 1; }
F292::run(($l4 + 3536) & 0xFFFFFFFF);
} while (false);
$t320 = __loadI328U($l4 + 3592);
$t321 = ($t320 >= 2);
if ($t321) { break 2; }
break 3;
} while (false);
$t322 = F302::run(($l4 + 3064) & 0xFFFFFFFF, 0.0);
$l20 = $t322;
do {
$t323 = ($l5 === 1);
if ($t323) { break 1; }
F292::run(($l4 + 3064) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1552, 0);
__storeI64($l4 + 1544, 9);
__storeI32($l4 + 1540, 0);
__storeI32($l4 + 1536, 270816);
$l20 = __fdiv((($l34) ? ($l25 - $l20) : ($l20 - $l26)), $l29);
$l23 = (($l20 > (1.0))) ? (1.0) : $l20;
$l5 = (int)(($l20 < (0.0)));
$l30 = $l31 * (__u64tof($l9));
F297::run(($l4 + 1480) & 0xFFFFFFFF, ($l4 + 3120) & 0xFFFFFFFF, ($l4 + 1536) & 0xFFFFFFFF);
F328::run(($l4 + 5768) & 0xFFFFFFFF, ($l4 + 3480) & 0xFFFFFFFF, ($l4 + 1480) & 0xFFFFFFFF);
do {
$t324 = __loadI328U($l4 + 1480);
$t325 = ($t324 < 2);
if ($t325) { break 1; }
F292::run(($l4 + 1480) & 0xFFFFFFFF);
} while (false);
$l20 = ($l5) ? (0.0) : $l23;
$l23 = $l18 + $l30;
__copy($__bloodpdfEngineM, ($l4 + 3008) & 0xFFFFFFFF, ($l4 + 5768) & 0xFFFFFFFF, 56);
do {
do {
do {
do {
do {
do {
$t326 = ($l14 === 0);
if ($t326) { break 1; }
$l32 = $l19 * $l20;
F322::run(($l4 + 64) & 0xFFFFFFFF, $l17, $l16, $l32, $l23);
__storeI64($l4 + 1472, 0);
__storeI64($l4 + 1464, 10);
__storeI32($l4 + 1460, 0);
__storeI32($l4 + 1456, 269873);
$t327 = __loadF64($l4 + 72);
$l20 = $t327;
$t328 = __loadF64($l4 + 64);
$l30 = $t328;
F297::run(($l4 + 1400) & 0xFFFFFFFF, ($l4 + 3120) & 0xFFFFFFFF, ($l4 + 1456) & 0xFFFFFFFF);
$t329 = F302::run(($l4 + 1400) & 0xFFFFFFFF, $l3);
$l33 = $t329;
do {
$t330 = __loadI328U($l4 + 1400);
$t331 = ($t330 < 2);
if ($t331) { break 1; }
F292::run(($l4 + 1400) & 0xFFFFFFFF);
} while (false);
F310::run(($l4 + 3232) & 0xFFFFFFFF, $l30, $l20, $l33, ($l4 + 3320) & 0xFFFFFFFF, $l2, ($l4 + 3008) & 0xFFFFFFFF, ($l4 + 3344) & 0xFFFFFFFF);
do {
$t332 = __loadI328U($l4 + 3008);
$t333 = ($t332 < 2);
if ($t333) { break 1; }
F292::run(($l4 + 3008) & 0xFFFFFFFF);
} while (false);
$t334 = __loadI328U($l4 + 3176);
$t335 = ($t334 !== 4);
if ($t335) { break 2; }
$t336 = F313::run(($l4 + 3176) & 0xFFFFFFFF);
$t337 = !__ltu64($l9, $t336);
if ($t337) { break 3; }
__storeI64($l4 + 1392, 0);
__storeI64($l4 + 1384, 10);
__storeI32($l4 + 1380, 0);
__storeI32($l4 + 1376, 269873);
F297::run(($l4 + 5768) & 0xFFFFFFFF, ($l4 + 3120) & 0xFFFFFFFF, ($l4 + 1376) & 0xFFFFFFFF);
do {
$t338 = __loadI328U($l4 + 3120);
$t339 = ($t338 < 2);
if ($t339) { break 1; }
F292::run(($l4 + 3120) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 1320) & 0xFFFFFFFF, ($l4 + 5768) & 0xFFFFFFFF, 56);
$t340 = F302::run(($l4 + 1320) & 0xFFFFFFFF, $l3);
$l33 = $t340;
do {
$t341 = __loadI328U($l4 + 1320);
$t342 = ($t341 < 2);
if ($t342) { break 1; }
F292::run(($l4 + 1320) & 0xFFFFFFFF);
} while (false);
F305::run(($l4 + 1264) & 0xFFFFFFFF, ($l4 + 3176) & 0xFFFFFFFF, $l9);
F314::run(($l4 + 40) & 0xFFFFFFFF, ($l4 + 1264) & 0xFFFFFFFF, 309776, 0, 0, 0);
$l33 = $l33 * (0.5);
$t343 = __loadI64($l4 + 56);
$l8 = $t343;
$t344 = __loadI64($l4 + 48);
$l12 = $t344;
$t345 = __loadI32($l4 + 44);
$l5 = $t345;
$t346 = __loadI32($l4 + 40);
$l10 = $t346;
do {
$t347 = __loadI328U($l4 + 1264);
$t348 = ($t347 < 2);
if ($t348) { break 1; }
F292::run(($l4 + 1264) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1256, $l8);
__storeI64($l4 + 1248, $l12);
__storeI32($l4 + 1244, $l5);
__storeI32($l4 + 1240, $l10);
F329::run(($l4 + 3232) & 0xFFFFFFFF, ($l4 + 3592) & 0xFFFFFFFF, ($l4 + 1240) & 0xFFFFFFFF, $l17, $l16, $l23, $l32 - $l33, $l32 + $l33, ($l4 + 3704) & 0xFFFFFFFF, ($l4 + 3344) & 0xFFFFFFFF);
$t349 = __loadI64($l4 + 1256);
$t350 = ($t349 < 1);
if ($t350) { break 4; }
F61::run(($l4 + 1240) & 0xFFFFFFFF);
break 4;
} while (false);
do {
$t351 = __loadI328U($l4 + 3120);
$t352 = ($t351 < 2);
if ($t352) { break 1; }
F292::run(($l4 + 3120) & 0xFFFFFFFF);
} while (false);
$t353 = (((int)(($l20 > (0.0)))) === 0);
if ($t353) { break 4; }
__storeI64($l4 + 1232, 0);
__storeI64($l4 + 1224, 9);
__storeI32($l4 + 1220, 0);
__storeI32($l4 + 1216, 303658);
F89::run($l0, ($l4 + 1216) & 0xFFFFFFFF);
$l20 = $l19 * $l20;
F330::run($l0, $l17, $l16, 0.0, $l20, $l23, $l31 + $l23, 1);
__storeI64($l4 + 1208, 0);
__storeI32($l4 + 1196, 0);
__storeI32($l4 + 1192, 303938);
__storeI64($l4 + 1200, 1);
F89::run($l0, ($l4 + 1192) & 0xFFFFFFFF);
F326::run(($l4 + 104) & 0xFFFFFFFF, $l1, $l9);
$t354 = __loadI64($l4 + 120);
$l8 = $t354;
__storeI64($l4 + 1184, $l8);
$t355 = __loadI64($l4 + 112);
__storeI64($l4 + 1176, $t355);
$t356 = __loadI64($l4 + 104);
__storeI64($l4 + 1168, $t356);
F296::run($l0, ($l4 + 3008) & 0xFFFFFFFF, ($l4 + 1168) & 0xFFFFFFFF);
do {
$t357 = ($l8 < 1);
if ($t357) { break 1; }
F61::run(($l4 + 1168) & 0xFFFFFFFF);
} while (false);
do {
$t358 = __loadI328U($l4 + 3008);
$t359 = ($t358 < 2);
if ($t359) { break 1; }
F292::run(($l4 + 3008) & 0xFFFFFFFF);
} while (false);
$t360 = __loadI328U($l4 + 3176);
$t361 = ($t360 !== 4);
if ($t361) { break 5; }
$t362 = F313::run(($l4 + 3176) & 0xFFFFFFFF);
$t363 = !__ltu64($l9, $t362);
if ($t363) { break 5; }
F305::run(($l4 + 1112) & 0xFFFFFFFF, ($l4 + 3176) & 0xFFFFFFFF, $l9);
F314::run(($l4 + 80) & 0xFFFFFFFF, ($l4 + 1112) & 0xFFFFFFFF, 309776, 0, 0, 0);
$l23 = $l35 + $l23;
$t364 = __loadI64($l4 + 96);
$l8 = $t364;
$t365 = __loadI64($l4 + 88);
$l12 = $t365;
$t366 = __loadI32($l4 + 84);
$l5 = $t366;
$t367 = __loadI32($l4 + 80);
$l10 = $t367;
do {
$t368 = __loadI328U($l4 + 1112);
$t369 = ($t368 < 2);
if ($t369) { break 1; }
F292::run(($l4 + 1112) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1104, $l8);
__storeI64($l4 + 1096, $l12);
__storeI32($l4 + 1092, $l5);
__storeI32($l4 + 1088, $l10);
F329::run(($l4 + 3232) & 0xFFFFFFFF, ($l4 + 3592) & 0xFFFFFFFF, ($l4 + 1088) & 0xFFFFFFFF, $l17, $l16, $l23, 0.0, $l20, ($l4 + 3704) & 0xFFFFFFFF, ($l4 + 3344) & 0xFFFFFFFF);
$t370 = __loadI64($l4 + 1104);
$t371 = ($t370 < 1);
if ($t371) { break 5; }
F61::run(($l4 + 1088) & 0xFFFFFFFF);
break 5;
} while (false);
$t372 = __loadI328U($l4 + 3120);
$t373 = ($t372 < 2);
if ($t373) { break 2; }
F292::run(($l4 + 3120) & 0xFFFFFFFF);
break 2;
} while (false);
$t374 = __loadI328U($l4 + 3120);
$t375 = ($t374 < 2);
if ($t375) { break 1; }
F292::run(($l4 + 3120) & 0xFFFFFFFF);
} while (false);
do {
$t376 = __ltu64($l40, $l39);
if ($t376) { break 1; }
F68::run(($l4 + 24) & 0xFFFFFFFF, $l13, $l40, $l39, 16, 1394500163);
$t377 = __loadI32($l4 + 24);
$l13 = $t377;
$t378 = __loadI64($l4 + 32);
$l39 = $t378;
} while (false);
$l5 = ($l13 + (((($l40 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeF64($l5 + 8, $l20);
__storeF64($l5, $l30);
$l22 = __add64($l40, 1);
$l40 = $l22;
break 2;
} while (false);
$t379 = __loadI328U($l4 + 3008);
$t380 = ($t379 < 2);
if ($t380) { break 1; }
F292::run(($l4 + 3008) & 0xFFFFFFFF);
} while (false);
$t381 = __loadI64($l0 + 24);
$l8 = $t381;
$t382 = __loadI64($l4 + 3256);
$l12 = __add64($l8, $t382);
$t383 = __ltu64($l12, $l8);
if ($t383) { break 3; }
$t384 = __ltu64($l12, 16777217);
if ($t384) { continue 6; }
do {
$t385 = __loadI328U($l4 + 3176);
$t386 = ($t385 < 2);
if ($t386) { break 1; }
F292::run(($l4 + 3176) & 0xFFFFFFFF);
} while (false);
do {
$t387 = ($l38 < 1);
if ($t387) { break 1; }
F61::run(($l4 + 3320) & 0xFFFFFFFF);
} while (false);
do {
$t388 = __loadI328U($l4 + 3480);
$t389 = ($t388 < 2);
if ($t389) { break 1; }
F292::run(($l4 + 3480) & 0xFFFFFFFF);
} while (false);
do {
$t390 = __loadI328U($l4 + 3536);
$t391 = ($t390 < 2);
if ($t391) { break 1; }
F292::run(($l4 + 3536) & 0xFFFFFFFF);
} while (false);
$t392 = __loadI328U($l4 + 3592);
$t393 = ($t392 < 2);
if ($t393) { break 2; }
} while (false);
F292::run(($l4 + 3592) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
do {
$t394 = ($l14 === 0);
if ($t394) { break 1; }
$t395 = (($l28 & 1) === 0);
if ($t395) { break 2; }
$t396 = (((int)(($l21 === 0))) === 0);
if ($t396) { break 3; }
F327::run($l0, $l13, $l22, 1, ($l4 + 3424) & 0xFFFFFFFF, ($l4 + 3344) & 0xFFFFFFFF, ($l4 + 3368) & 0xFFFFFFFF, $l15);
do {
$t397 = ($l39 === 0);
if ($t397) { break 1; }
F70::run($l13);
} while (false);
do {
$t398 = ($l37 < 1);
if ($t398) { break 1; }
F61::run(($l4 + 3344) & 0xFFFFFFFF);
} while (false);
do {
$t399 = __loadI328U($l4 + 3368);
$t400 = ($t399 < 2);
if ($t400) { break 1; }
F292::run(($l4 + 3368) & 0xFFFFFFFF);
} while (false);
$t401 = __loadI328U($l4 + 3424);
$t402 = ($t401 >= 2);
if ($t402) { break 4; }
break 5;
} while (false);
do {
$t403 = ($l39 === 0);
if ($t403) { break 1; }
F70::run($l13);
} while (false);
do {
$t404 = ($l37 < 1);
if ($t404) { break 1; }
F61::run(($l4 + 3344) & 0xFFFFFFFF);
} while (false);
do {
$t405 = __loadI328U($l4 + 3368);
$t406 = ($t405 < 2);
if ($t406) { break 1; }
F292::run(($l4 + 3368) & 0xFFFFFFFF);
} while (false);
$t407 = __loadI328U($l4 + 3424);
$t408 = ($t407 >= 2);
if ($t408) { break 3; }
break 4;
} while (false);
do {
$t409 = ($l39 === 0);
if ($t409) { break 1; }
F70::run($l13);
} while (false);
do {
$t410 = ($l37 < 1);
if ($t410) { break 1; }
F61::run(($l4 + 3344) & 0xFFFFFFFF);
} while (false);
do {
$t411 = __loadI328U($l4 + 3368);
$t412 = ($t411 < 2);
if ($t412) { break 1; }
F292::run(($l4 + 3368) & 0xFFFFFFFF);
} while (false);
$t413 = __loadI328U($l4 + 3424);
$t414 = ($t413 >= 2);
if ($t414) { break 2; }
break 3;
} while (false);
do {
$t415 = ($l39 === 0);
if ($t415) { break 1; }
F70::run($l13);
} while (false);
do {
$t416 = ($l37 < 1);
if ($t416) { break 1; }
F61::run(($l4 + 3344) & 0xFFFFFFFF);
} while (false);
do {
$t417 = __loadI328U($l4 + 3368);
$t418 = ($t417 < 2);
if ($t418) { break 1; }
F292::run(($l4 + 3368) & 0xFFFFFFFF);
} while (false);
$t419 = __loadI328U($l4 + 3424);
$t420 = ($t419 < 2);
if ($t420) { break 2; }
} while (false);
F292::run(($l4 + 3424) & 0xFFFFFFFF);
} while (false);
F120::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 3232) & 0xFFFFFFFF);
$t421 = __loadI32($l4 + 8);
$t422 = __loadI64($l4 + 16);
F90::run($l0, $t421, $t422);
$l36 = __add64($l36, 1);
F118::run(($l4 + 3232) & 0xFFFFFFFF);
$t423 = __loadI64($l0 + 24);
$t424 = __ltu64($t423, 16777217);
if ($t424) { continue 5; }
do {
$t425 = __loadI328U($l4 + 3704);
$t426 = ($t425 < 2);
if ($t426) { break 1; }
F292::run(($l4 + 3704) & 0xFFFFFFFF);
} while (false);
do {
$t427 = __loadI328U($l4 + 3840);
$t428 = ($t427 < 2);
if ($t428) { break 1; }
F292::run(($l4 + 3840) & 0xFFFFFFFF);
} while (false);
$t429 = __loadI328U($l4 + 3896);
$t430 = ($t429 >= 2);
if ($t430) { break 7; }
break 8;
} while (false);
F38::run(697250081, 549);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = __add64($l8, 1);
$l22 = 0;
$l40 = 0;
continue 1;
}
break;
}
break;
}
} while (false);
do {
$t431 = __loadI328U($l4 + 3840);
$t432 = ($t431 < 2);
if ($t432) { break 1; }
F292::run(($l4 + 3840) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 4440, 0);
__storeI64($l4 + 4432, 4);
__storeI32($l4 + 4428, 0);
__storeI32($l4 + 4424, 263330);
F297::run(($l4 + 5712) & 0xFFFFFFFF, ($l4 + 3896) & 0xFFFFFFFF, ($l4 + 4424) & 0xFFFFFFFF);
$t433 = __loadI328U($l4 + 5712);
$l5 = $t433;
$t434 = __loadI328U($l4 + 5720);
$l6 = ((int)(($l5 !== 1))) | $t434;
do {
$t435 = ($l5 < 2);
if ($t435) { break 1; }
F292::run(($l4 + 5712) & 0xFFFFFFFF);
} while (false);
do {
$t436 = (($l6 & 1) === 0);
if ($t436) { break 1; }
__storeI64($l4 + 4384, 0);
__storeI64($l4 + 4376, 9);
__storeI32($l4 + 4372, 0);
__storeI32($l4 + 4368, 268375);
F297::run(($l4 + 5768) & 0xFFFFFFFF, ($l4 + 3896) & 0xFFFFFFFF, ($l4 + 4368) & 0xFFFFFFFF);
__storeI64($l4 + 4304, 0);
__storeI64($l4 + 4296, 4);
__storeI32($l4 + 4292, 0);
__storeI32($l4 + 4288, 263330);
F297::run(($l4 + 5656) & 0xFFFFFFFF, ($l4 + 5768) & 0xFFFFFFFF, ($l4 + 4288) & 0xFFFFFFFF);
$t437 = __loadI328U($l4 + 5656);
$l5 = $t437;
$t438 = __loadI328U($l4 + 5664);
$l6 = ((int)(($l5 !== 1))) | $t438;
do {
$t439 = ($l5 < 2);
if ($t439) { break 1; }
F292::run(($l4 + 5656) & 0xFFFFFFFF);
} while (false);
do {
do {
$t440 = $l6 & 1;
if ($t440) { break 1; }
$t441 = __loadI328U($l4 + 5768);
$t442 = ($t441 < 2);
if ($t442) { break 3; }
break 2;
} while (false);
do {
do {
$t443 = $l27;
if ($t443) { break 1; }
$t444 = (((int)(($l24 <= (0.0)))) === 0);
if ($t444) { break 2; }
} while (false);
$t445 = __loadI328U($l4 + 5768);
$t446 = ($t445 >= 2);
if ($t446) { break 2; }
break 3;
} while (false);
$l31 = $l25 + ($l24 * (0.01));
$t447 = F319::run(1.0, \ceil((__fdiv($l29, $l24))));
$l21 = __sat_u64($t447);
$l5 = (($l4 + 5400) & 0xFFFFFFFF) | 4;
$l6 = (($l4 + 5448) & 0xFFFFFFFF) | 4;
$l13 = (($l4 + 5472) & 0xFFFFFFFF) | 4;
$l9 = (($l4 + 4904) & 0xFFFFFFFF);
$l22 = (($l4 + 4984) & 0xFFFFFFFF);
$l40 = (($l4 + 5064) & 0xFFFFFFFF);
$l36 = (($l4 + 5120) & 0xFFFFFFFF);
$l8 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t448 = __ltu64($l21, $l8);
if ($t448) { break 2; }
do {
$l15 = $l26 + ($l24 * (__u64tof($l8)));
$t449 = (((int)(($l15 > $l31))) === 0);
if ($t449) { break 1; }
$t450 = __loadI328U($l4 + 5768);
$t451 = ($t450 >= 2);
if ($t451) { break 5; }
break 6;
} while (false);
__storeI64($l4 + 5648, 0);
__storeI64($l4 + 5640, 7);
__storeI32($l4 + 5636, 0);
__storeI32($l4 + 5632, 270247);
F297::run(($l4 + 5576) & 0xFFFFFFFF, ($l4 + 3896) & 0xFFFFFFFF, ($l4 + 5632) & 0xFFFFFFFF);
$t452 = __loadI328U($l4 + 5576);
$l10 = $t452;
$t453 = __loadI328U($l4 + 5584);
$l14 = ((int)(($l10 === 1))) & $t453;
do {
$t454 = ($l10 < 2);
if ($t454) { break 1; }
F292::run(($l4 + 5576) & 0xFFFFFFFF);
} while (false);
$l20 = __fdiv((($l14) ? ($l25 - $l15) : ($l15 - $l26)), $l29);
F322::run(($l4 + 464) & 0xFFFFFFFF, $l17, $l16, $l19 * ((($l20 < (0.0))) ? (0.0) : ((($l20 > (1.0))) ? (1.0) : $l20)), $l18);
__storeI64($l4 + 5568, 0);
__storeI64($l4 + 5560, 9);
__storeI32($l4 + 5556, 0);
__storeI32($l4 + 5552, 266274);
$t455 = __loadF64($l4 + 472);
$l20 = $t455;
$t456 = __loadF64($l4 + 464);
$l23 = $t456;
F297::run(($l4 + 5496) & 0xFFFFFFFF, ($l4 + 5768) & 0xFFFFFFFF, ($l4 + 5552) & 0xFFFFFFFF);
F303::run(($l4 + 440) & 0xFFFFFFFF, $l15);
$t457 = __loadI64($l4 + 440);
$l7 = $t457;
$t458 = __loadI64($l4 + 448);
$l12 = $t458;
$t459 = __loadI64($l4 + 456);
$l11 = $t459;
__storeI64($l13, 0);
__storeI64($l13 + 8, 0);
__storeI32($l13 + 16, 0);
__storeI64($l6, 0);
__storeI64($l6 + 8, 0);
__storeI32($l6 + 16, 0);
__storeI64($l5, 0);
__storeI64($l5 + 8, 0);
__storeI32($l5 + 16, 0);
__storeI32($l4 + 5472, 309776);
__storeI32($l4 + 5448, 309776);
__storeI32($l4 + 5400, 309776);
__storeI64($l4 + 5440, $l11);
__storeI64($l4 + 5432, $l12);
__storeI64($l4 + 5424, $l7);
F306::run(($l4 + 416) & 0xFFFFFFFF, ($l4 + 5496) & 0xFFFFFFFF, ($l4 + 5472) & 0xFFFFFFFF, ($l4 + 5448) & 0xFFFFFFFF, ($l4 + 5424) & 0xFFFFFFFF, ($l4 + 5400) & 0xFFFFFFFF);
$t460 = __loadI64($l4 + 432);
$l7 = $t460;
$t461 = __loadI64($l4 + 424);
$l12 = $t461;
$t462 = __loadI32($l4 + 420);
$l10 = $t462;
$t463 = __loadI32($l4 + 416);
$l14 = $t463;
do {
$t464 = __loadI328U($l4 + 5496);
$t465 = ($t464 < 2);
if ($t465) { break 1; }
F292::run(($l4 + 5496) & 0xFFFFFFFF);
} while (false);
do {
$t466 = ($l11 < 1);
if ($t466) { break 1; }
F61::run(($l4 + 5424) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 4840, $l7);
__storeI64($l4 + 4832, $l12);
__storeI32($l4 + 4828, $l10);
__storeI32($l4 + 4824, $l14);
__storeI64($l4 + 5392, 0);
__storeI64($l4 + 5384, 8);
__storeI32($l4 + 5380, 0);
__storeI32($l4 + 5376, 269864);
F297::run(($l4 + 5320) & 0xFFFFFFFF, ($l4 + 5768) & 0xFFFFFFFF, ($l4 + 5376) & 0xFFFFFFFF);
$t467 = F302::run(($l4 + 5320) & 0xFFFFFFFF, 10.0);
$l15 = $t467;
do {
$t468 = __loadI328U($l4 + 5320);
$t469 = ($t468 < 2);
if ($t469) { break 1; }
F292::run(($l4 + 5320) & 0xFFFFFFFF);
} while (false);
$t470 = F331::run(($l4 + 4824) & 0xFFFFFFFF);
$l11 = $t470;
__storeI64($l4 + 4496, 0);
__storeI64($l4 + 4488, 9);
__storeI32($l4 + 4484, 0);
__storeI32($l4 + 4480, 303111);
$l30 = (($l15 * (__u64tof($l11))) * (0.6)) + (4.0);
F303::run(($l4 + 392) & 0xFFFFFFFF, $l23 + ($l30 * (-0.5)));
$t471 = __loadI64($l4 + 408);
__storeI64($l4 + 5312, $t471);
$t472 = __loadI64($l4 + 400);
__storeI64($l4 + 5304, $t472);
$t473 = __loadI64($l4 + 392);
__storeI64($l4 + 5296, $t473);
F300::run(($l4 + 5296) & 0xFFFFFFFF, ($l4 + 4480) & 0xFFFFFFFF);
do {
$t474 = __loadI64($l4 + 5312);
$t475 = ($t474 < 1);
if ($t475) { break 1; }
F61::run(($l4 + 5296) & 0xFFFFFFFF);
} while (false);
$t476 = __loadI64($l4 + 4488);
$l11 = $t476;
do {
do {
$t477 = __loadI64($l4 + 4496);
$l7 = $t477;
$t478 = ($l7 < 1);
if ($t478) { break 1; }
$l12 = __add64($l11, 5);
$t479 = __ltu64($l7, $l12);
if ($t479) { break 1; }
$t480 = __loadI32($l4 + 4480);
$l10 = ($t480 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t481 = __loadI32(0 + 303027);
__storeI32($l10, $t481);
$t482 = __loadI328U(0 + 303031);
__storeI328($l10 + 4, $t482);
__storeI64($l4 + 4488, $l12);
break 2;
} while (false);
__storeI64($l4 + 5136, $l7);
__storeI64($l4 + 5128, $l11);
$t483 = __loadI64($l4 + 4480);
__storeI64($l4 + 5120, $t483);
F301::run(($l4 + 368) & 0xFFFFFFFF, $l36, 303027, 5, 421802997);
$t484 = __loadI64($l4 + 384);
__storeI64($l4 + 4496, $t484);
$t485 = __loadI64($l4 + 376);
__storeI64($l4 + 4488, $t485);
$t486 = __loadI64($l4 + 368);
__storeI64($l4 + 4480, $t486);
} while (false);
F303::run(($l4 + 344) & 0xFFFFFFFF, $l20 + ($l15 * (-0.6)));
$t487 = __loadI64($l4 + 360);
__storeI64($l4 + 5288, $t487);
$t488 = __loadI64($l4 + 352);
__storeI64($l4 + 5280, $t488);
$t489 = __loadI64($l4 + 344);
__storeI64($l4 + 5272, $t489);
F300::run(($l4 + 5272) & 0xFFFFFFFF, ($l4 + 4480) & 0xFFFFFFFF);
do {
$t490 = __loadI64($l4 + 5288);
$t491 = ($t490 < 1);
if ($t491) { break 1; }
F61::run(($l4 + 5272) & 0xFFFFFFFF);
} while (false);
$t492 = __loadI64($l4 + 4488);
$l11 = $t492;
do {
do {
$t493 = __loadI64($l4 + 4496);
$l7 = $t493;
$t494 = ($l7 < 1);
if ($t494) { break 1; }
$l12 = __add64($l11, 9);
$t495 = __ltu64($l7, $l12);
if ($t495) { break 1; }
$t496 = __loadI32($l4 + 4480);
$l10 = ($t496 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t497 = __loadI64(0 + 303450);
__storeI64($l10, $t497);
$t498 = __loadI328U(0 + 303458);
__storeI328($l10 + 8, $t498);
__storeI64($l4 + 4488, $l12);
break 2;
} while (false);
__storeI64($l4 + 5080, $l7);
__storeI64($l4 + 5072, $l11);
$t499 = __loadI64($l4 + 4480);
__storeI64($l4 + 5064, $t499);
F301::run(($l4 + 320) & 0xFFFFFFFF, $l40, 303450, 9, 421802997);
$t500 = __loadI64($l4 + 336);
__storeI64($l4 + 4496, $t500);
$t501 = __loadI64($l4 + 328);
__storeI64($l4 + 4488, $t501);
$t502 = __loadI64($l4 + 320);
__storeI64($l4 + 4480, $t502);
} while (false);
F303::run(($l4 + 296) & 0xFFFFFFFF, $l30);
$t503 = __loadI64($l4 + 312);
__storeI64($l4 + 5264, $t503);
$t504 = __loadI64($l4 + 304);
__storeI64($l4 + 5256, $t504);
$t505 = __loadI64($l4 + 296);
__storeI64($l4 + 5248, $t505);
F300::run(($l4 + 5248) & 0xFFFFFFFF, ($l4 + 4480) & 0xFFFFFFFF);
do {
$t506 = __loadI64($l4 + 5264);
$t507 = ($t506 < 1);
if ($t507) { break 1; }
F61::run(($l4 + 5248) & 0xFFFFFFFF);
} while (false);
$t508 = __loadI64($l4 + 4488);
$l11 = $t508;
do {
do {
$t509 = __loadI64($l4 + 4496);
$l7 = $t509;
$t510 = ($l7 < 1);
if ($t510) { break 1; }
$l12 = __add64($l11, 10);
$t511 = __ltu64($l7, $l12);
if ($t511) { break 1; }
$t512 = __loadI32($l4 + 4480);
$l10 = ($t512 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t513 = __loadI64(0 + 303137);
__storeI64($l10, $t513);
$t514 = __loadI3216U(0 + 303145);
__storeI3216($l10 + 8, $t514);
__storeI64($l4 + 4488, $l12);
break 2;
} while (false);
__storeI64($l4 + 5000, $l7);
__storeI64($l4 + 4992, $l11);
$t515 = __loadI64($l4 + 4480);
__storeI64($l4 + 4984, $t515);
F301::run(($l4 + 272) & 0xFFFFFFFF, $l22, 303137, 10, 421802997);
$t516 = __loadI64($l4 + 288);
__storeI64($l4 + 4496, $t516);
$t517 = __loadI64($l4 + 280);
__storeI64($l4 + 4488, $t517);
$t518 = __loadI64($l4 + 272);
__storeI64($l4 + 4480, $t518);
} while (false);
F303::run(($l4 + 248) & 0xFFFFFFFF, $l15 * (1.2));
$t519 = __loadI64($l4 + 264);
__storeI64($l4 + 5240, $t519);
$t520 = __loadI64($l4 + 256);
__storeI64($l4 + 5232, $t520);
$t521 = __loadI64($l4 + 248);
__storeI64($l4 + 5224, $t521);
F300::run(($l4 + 5224) & 0xFFFFFFFF, ($l4 + 4480) & 0xFFFFFFFF);
do {
$t522 = __loadI64($l4 + 5240);
$t523 = ($t522 < 1);
if ($t523) { break 1; }
F61::run(($l4 + 5224) & 0xFFFFFFFF);
} while (false);
$t524 = __loadI64($l4 + 4488);
$l11 = $t524;
do {
do {
do {
$t525 = __loadI64($l4 + 4496);
$l7 = $t525;
$t526 = ($l7 < 1);
if ($t526) { break 1; }
$l12 = __add64($l11, 37);
$t527 = __ltu64($l7, $l12);
if ($t527) { break 1; }
$t528 = __loadI32($l4 + 4480);
__copy($__bloodpdfEngineM, ($t528 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF, 278559, 37);
__storeI64($l4 + 4488, $l12);
F89::run($l0, ($l4 + 4480) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l4 + 4920, $l7);
__storeI64($l4 + 4912, $l11);
$t529 = __loadI64($l4 + 4480);
__storeI64($l4 + 4904, $t529);
F301::run(($l4 + 224) & 0xFFFFFFFF, $l9, 278559, 37, 421802997);
$t530 = __loadI64($l4 + 240);
$l11 = $t530;
__storeI64($l4 + 4496, $l11);
$t531 = __loadI64($l4 + 232);
__storeI64($l4 + 4488, $t531);
$t532 = __loadI64($l4 + 224);
__storeI64($l4 + 4480, $t532);
F89::run($l0, ($l4 + 4480) & 0xFFFFFFFF);
$t533 = ($l11 < 1);
if ($t533) { break 2; }
} while (false);
F61::run(($l4 + 4480) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 5216, 0);
__storeI64($l4 + 5208, 6);
__storeI32($l4 + 5204, 0);
__storeI32($l4 + 5200, 270936);
__storeI64($l4 + 5192, 0);
__storeI64($l4 + 5184, 7);
__storeI32($l4 + 5180, 0);
__storeI32($l4 + 5176, 301302);
F324::run($l0, ($l4 + 4824) & 0xFFFFFFFF, $l23, $l20, ($l4 + 5200) & 0xFFFFFFFF, ($l4 + 5768) & 0xFFFFFFFF, ($l4 + 3704) & 0xFFFFFFFF, $l15, ($l4 + 5176) & 0xFFFFFFFF);
do {
$t534 = __loadI64($l4 + 5216);
$t535 = ($t534 < 1);
if ($t535) { break 1; }
F61::run(($l4 + 5200) & 0xFFFFFFFF);
} while (false);
do {
$t536 = __loadI64($l4 + 4840);
$t537 = ($t536 < 1);
if ($t537) { break 1; }
F61::run(($l4 + 4824) & 0xFFFFFFFF);
} while (false);
$t538 = ($l8 === -1);
if ($t538) { break 3; }
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
$t539 = __loadI328U($l4 + 5768);
$t540 = ($t539 >= 2);
if ($t540) { break 2; }
break 3;
} while (false);
F38::run(210901498, 186);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F292::run(($l4 + 5768) & 0xFFFFFFFF);
} while (false);
do {
$t541 = __loadI328U($l4 + 3704);
$t542 = ($t541 < 2);
if ($t542) { break 1; }
F292::run(($l4 + 3704) & 0xFFFFFFFF);
} while (false);
$t543 = __loadI328U($l4 + 3896);
$t544 = ($t543 < 2);
if ($t544) { break 2; }
} while (false);
F292::run(($l4 + 3896) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 5824) & 0xFFFFFFFF;
}
}
