<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F196 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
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
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0.0;
$l45 = 0.0;
$l46 = 0.0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0.0;
$l51 = 0.0;
$l52 = 0.0;
$l53 = 0.0;
$l54 = 0.0;
$l55 = 0;
$l56 = 0.0;
$l57 = 0;
$l58 = 0;
$l4 = ($__bloodpdfEngineG0 - 2912) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F184::run(($l4 + 1200) & 0xFFFFFFFF, $l1, 1234216);
F184::run(($l4 + 1144) & 0xFFFFFFFF, $l1, 1245456);
F201::run(($l4 + 1112) & 0xFFFFFFFF, $l1, $l2, $l3);
F184::run(($l4 + 968) & 0xFFFFFFFF, $l1, 1234168);
$t0 = F197::run(($l4 + 968) & 0xFFFFFFFF, 10.0);
$l5 = $t0;
do {
$t1 = __loadI328U($l4 + 968);
$t2 = ($t1 < 2);
if ($t2) { break 1; }
F180::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
__storeI3216($l4 + 1110, 256);
$l6 = $l2 * (0.5);
$l7 = ($l4 + 1504) & 0xFFFFFFFF;
$l8 = ($l4 + 1344) & 0xFFFFFFFF;
$l9 = ($l4 + 1320) & 0xFFFFFFFF;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 1.0;
$l13 = 1.0;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = $l11 + $l13;
$l16 = $l10 + $l12;
$l17 = $l11 + ($l13 * (0.5));
$l18 = $l10 + ($l12 * (0.5));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l14 === 2);
if ($t3) { break 2; }
$t4 = __loadI328U((((($l4 + 1110) & 0xFFFFFFFF) + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l19 = $t4;
$l20 = 0.0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l25 = $l15 + $l20;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l26 = $l11 - $l22;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l27 = $l16 + $l23;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t5 = F186::run(($l4 + 1200) & 0xFFFFFFFF);
$t6 = !__ltu64($l21, $t5);
if ($t6) { break 1; }
F195::run(($l4 + 1048) & 0xFFFFFFFF, ($l4 + 1200) & 0xFFFFFFFF, $l21);
F184::run(($l4 + 2744) & 0xFFFFFFFF, ($l4 + 1048) & 0xFFFFFFFF, 1246224);
$t7 = __loadI328U($l4 + 2752);
$t8 = __loadI328U($l4 + 2744);
$l28 = $t8;
$l29 = (($l28 === 1)) ? $t7 : 2;
$l29 = ((int)((($l29 & 255) === 2))) | $l29;
do {
$t9 = ($l28 < 2);
if ($t9) { break 1; }
F180::run(($l4 + 2744) & 0xFFFFFFFF);
} while (false);
$l21 = __add64($l21, 1);
do {
do {
$t10 = (($l29 & 1) === 0);
if ($t10) { break 1; }
F184::run(($l4 + 2856) & 0xFFFFFFFF, ($l4 + 1048) & 0xFFFFFFFF, 1247280);
F184::run(($l4 + 2800) & 0xFFFFFFFF, ($l4 + 1048) & 0xFFFFFFFF, 1234384);
F184::run(($l4 + 2632) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, 1245816);
F184::run(($l4 + 2688) & 0xFFFFFFFF, ($l4 + 1144) & 0xFFFFFFFF, 1245816);
$t11 = F197::run(($l4 + 2688) & 0xFFFFFFFF, 12.0);
$l3 = $t11;
do {
$t12 = __loadI328U($l4 + 2688);
$t13 = ($t12 < 2);
if ($t13) { break 1; }
F180::run(($l4 + 2688) & 0xFFFFFFFF);
} while (false);
$t14 = F197::run(($l4 + 2632) & 0xFFFFFFFF, $l3);
$l3 = $t14;
do {
$t15 = __loadI328U($l4 + 2632);
$t16 = ($t15 < 2);
if ($t16) { break 1; }
F180::run(($l4 + 2632) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 2576) & 0xFFFFFFFF, ($l4 + 1048) & 0xFFFFFFFF, 1245504);
F191::run(($l4 + 504) & 0xFFFFFFFF, ($l4 + 2576) & 0xFFFFFFFF, 1051826, 0, 4, 0);
$t17 = __loadI64($l4 + 520);
$l30 = $t17;
__storeI64($l4 + 1976, $l30);
$t18 = __loadI64($l4 + 512);
__storeI64($l4 + 1968, $t18);
$t19 = __loadI64($l4 + 504);
__storeI64($l4 + 1960, $t19);
do {
$t20 = __loadI328U($l4 + 2576);
$t21 = ($t20 < 2);
if ($t21) { break 1; }
F180::run(($l4 + 2576) & 0xFFFFFFFF);
} while (false);
$t22 = F2319::run(($l4 + 1960) & 0xFFFFFFFF);
$l31 = $t22;
do {
$t23 = ($l30 < 1);
if ($t23) { break 1; }
F64::run(($l4 + 1960) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 2520) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, 1246224);
$t24 = __loadI328U($l4 + 2528);
$t25 = __loadI328U($l4 + 2520);
$l28 = $t25;
$l29 = (($l28 === 1)) ? $t24 : 2;
$l29 = ((int)((($l29 & 255) === 2))) | $l29;
do {
$t26 = ($l28 < 2);
if ($t26) { break 1; }
F180::run(($l4 + 2520) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t27 = (($l29 & 1) === 0);
if ($t27) { break 1; }
$l30 = 0;
$t28 = F186::run(($l4 + 2800) & 0xFFFFFFFF);
$l32 = $t28;
$l33 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t29 = ($l32 === $l30);
if ($t29) { break 3; }
F195::run(($l4 + 2464) & 0xFFFFFFFF, ($l4 + 2800) & 0xFFFFFFFF, $l30);
F184::run(($l4 + 2072) & 0xFFFFFFFF, ($l4 + 2464) & 0xFFFFFFFF, 1246272);
do {
$t30 = __loadI328U($l4 + 2464);
$t31 = ($t30 < 2);
if ($t31) { break 1; }
F180::run(($l4 + 2464) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 2408) & 0xFFFFFFFF, ($l4 + 2072) & 0xFFFFFFFF, 56);
F191::run(($l4 + 480) & 0xFFFFFFFF, ($l4 + 2408) & 0xFFFFFFFF, 1097345, 0, 0, 0);
$t32 = __loadI64($l4 + 496);
$l34 = $t32;
$t33 = __loadI64($l4 + 488);
$l35 = $t33;
$t34 = __loadI32($l4 + 484);
$l28 = $t34;
$t35 = __loadI32($l4 + 480);
$l29 = $t35;
do {
$t36 = __loadI328U($l4 + 2408);
$t37 = ($t36 < 2);
if ($t37) { break 1; }
F180::run(($l4 + 2408) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2024, $l35);
__storeI32($l4 + 2020, $l28);
__storeI32($l4 + 2016, $l29);
__storeI64($l4 + 2032, $l34);
$t38 = F227::run(($l4 + 2016) & 0xFFFFFFFF);
$l35 = $t38;
do {
$t39 = ($l34 < 1);
if ($t39) { break 1; }
F64::run(($l4 + 2016) & 0xFFFFFFFF);
} while (false);
$l33 = (__ltu64($l33, $l35)) ? $l35 : $l33;
$l30 = __add64($l30, 1);
continue 1;
}
} while (false);
do {
$t40 = __loadI328U($l4 + 2800);
$t41 = ($t40 < 2);
if ($t41) { break 1; }
F180::run(($l4 + 2800) & 0xFFFFFFFF);
} while (false);
$l3 = 4.0;
$t42 = __loadI328U($l4 + 2856);
$t43 = ($t42 < 2);
if ($t43) { break 2; }
F180::run(($l4 + 2856) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t44 = __loadI328U($l4 + 2800);
$t45 = ($t44 < 2);
if ($t45) { break 1; }
F180::run(($l4 + 2800) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 2352) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, 1246032);
$t46 = F197::run(($l4 + 2352) & 0xFFFFFFFF, 0.0);
$l36 = $t46;
do {
$t47 = __loadI328U($l4 + 2352);
$t48 = ($t47 < 2);
if ($t48) { break 1; }
F180::run(($l4 + 2352) & 0xFFFFFFFF);
} while (false);
$l36 = __fdiv(($l36 * (3.141592653589793)), (180.0));
$t49 = F220::run($l36);
$l37 = $t49;
$t50 = F221::run($l36);
$l36 = $t50;
F184::run(($l4 + 2296) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, 1245216);
do {
$t51 = __loadI328U($l4 + 2856);
$t52 = ($t51 < 2);
if ($t52) { break 1; }
F180::run(($l4 + 2856) & 0xFFFFFFFF);
} while (false);
$l38 = $l3 * (__u64tof($l33));
$t53 = F197::run(($l4 + 2296) & 0xFFFFFFFF, 7.0);
$l39 = $t53;
do {
$t54 = __loadI328U($l4 + 2296);
$t55 = ($t54 < 2);
if ($t55) { break 1; }
F180::run(($l4 + 2296) & 0xFFFFFFFF);
} while (false);
$l38 = $l38 * (0.6);
$l37 = \abs($l37);
$l36 = \abs($l36);
do {
do {
$t56 = (($l31 & 1) === 0);
if ($t56) { break 1; }
$l3 = ($l38 * $l37) + ($l3 * $l36);
break 2;
} while (false);
$l3 = ($l3 * $l37) + ($l38 * $l36);
} while (false);
$l3 = ($l39 + $l3) + (4.0);
} while (false);
F184::run(($l4 + 2240) & 0xFFFFFFFF, ($l4 + 1048) & 0xFFFFFFFF, 1248144);
F191::run(($l4 + 456) & 0xFFFFFFFF, ($l4 + 2240) & 0xFFFFFFFF, 1097345, 0, 0, 0);
$t57 = __loadI64($l4 + 472);
$l30 = $t57;
__storeI64($l4 + 1920, $l30);
$t58 = __loadI64($l4 + 464);
$l33 = $t58;
__storeI64($l4 + 1912, $l33);
$t59 = __loadI64($l4 + 456);
__storeI64($l4 + 1904, $t59);
do {
$t60 = __loadI328U($l4 + 2240);
$t61 = ($t60 < 2);
if ($t61) { break 1; }
F180::run(($l4 + 2240) & 0xFFFFFFFF);
} while (false);
$l33 = (($l30 < -6917529027641081856)) ? ((__shru64($l30, 56)) & 31) : $l33;
do {
$t62 = ($l30 < 1);
if ($t62) { break 1; }
F64::run(($l4 + 1904) & 0xFFFFFFFF);
} while (false);
do {
$t63 = ($l33 === 0);
if ($t63) { break 1; }
F184::run(($l4 + 2184) & 0xFFFFFFFF, ($l4 + 1048) & 0xFFFFFFFF, 1234744);
F184::run(($l4 + 2128) & 0xFFFFFFFF, ($l4 + 2184) & 0xFFFFFFFF, 1245816);
do {
$t64 = __loadI328U($l4 + 2184);
$t65 = ($t64 < 2);
if ($t65) { break 1; }
F180::run(($l4 + 2184) & 0xFFFFFFFF);
} while (false);
$t66 = F197::run(($l4 + 2128) & 0xFFFFFFFF, 12.0);
$l36 = $t66;
do {
$t67 = __loadI328U($l4 + 2128);
$t68 = ($t67 < 2);
if ($t68) { break 1; }
F180::run(($l4 + 2128) & 0xFFFFFFFF);
} while (false);
$l3 = $l3 + ($l36 + (6.0));
} while (false);
$t69 = (((int)(($l3 <= (0.0)))) === 0);
if ($t69) { break 2; }
} while (false);
$t70 = __loadI328U($l4 + 1048);
$t71 = ($t70 < 2);
if ($t71) { continue 6; }
F180::run(($l4 + 1048) & 0xFFFFFFFF);
continue 6;
} while (false);
F184::run(($l4 + 912) & 0xFFFFFFFF, ($l4 + 1048) & 0xFFFFFFFF, 1245504);
F191::run(($l4 + 432) & 0xFFFFFFFF, ($l4 + 912) & 0xFFFFFFFF, 1051826, 0, 4, 0);
$t72 = __loadI64($l4 + 448);
$l32 = $t72;
$t73 = __loadI64($l4 + 440);
$l30 = $t73;
$t74 = __loadI32($l4 + 436);
$l28 = $t74;
$t75 = __loadI32($l4 + 432);
$l40 = $t75;
do {
$t76 = __loadI328U($l4 + 912);
$t77 = ($t76 < 2);
if ($t77) { break 1; }
F180::run(($l4 + 912) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 1028, $l28);
__storeI32($l4 + 1024, $l40);
__storeI64($l4 + 1040, $l32);
__storeI64($l4 + 1032, $l30);
$l41 = (int)(($l32 < -6917529027641081856));
$l30 = __add64((($l41) ? ((__shru64($l32, 56)) & 31) : $l30), -3);
$l42 = ($l30 & 0xFFFFFFFF);
do {
do {
$l43 = (int)(__ltu64(2, $l30));
$t78 = $l43;
if ($t78) { break 1; }
do {
do {
do {
$t79 = $l42;
if ($t79 === 0) { break 3; } elseif ($t79 === 1) { break 1; } elseif ($t79 === 2) { break 2; } else { break 3; }
} while (false);
$t80 = __loadI32((($l41) ? (($l4 + 1024) & 0xFFFFFFFF) : $l40));
$t81 = ($t80 !== 1952867692);
if ($t81) { break 3; }
$l44 = $l10 - $l24;
break 4;
} while (false);
$t82 = F21::run(($l41) ? (($l4 + 1024) & 0xFFFFFFFF) : $l40, 1051657, 5);
$t83 = $t82;
if ($t83) { break 2; }
$l44 = $l27;
break 3;
} while (false);
$t84 = F21::run(($l41) ? (($l4 + 1024) & 0xFFFFFFFF) : $l40, 1054172, 3);
$t85 = $t84;
if ($t85) { break 1; }
$l44 = $l26;
break 2;
} while (false);
$l44 = $l25;
} while (false);
$t86 = (($l19 & 1) === 0);
if ($t86) { break 2; }
$l45 = 1.0;
$l29 = 0;
$t87 = F2319::run(($l4 + 1024) & 0xFFFFFFFF);
$l28 = $t87;
do {
$t88 = __ltu64(1, $l30);
if ($t88) { break 1; }
do {
do {
do {
$t89 = $l42;
if ($t89 === 0) { break 2; } elseif ($t89 === 1) { break 1; } else { break 2; }
} while (false);
$t90 = __loadI32((($l41) ? (($l4 + 1024) & 0xFFFFFFFF) : $l40));
$t91 = ($t90 === 1952867692);
if ($t91) { break 2; }
break 3;
} while (false);
$t92 = F21::run(($l41) ? (($l4 + 1024) & 0xFFFFFFFF) : $l40, 1054172, 3);
$t93 = $t92;
if ($t93) { break 2; }
} while (false);
$l45 = -1.0;
$l29 = 1;
} while (false);
F184::run(($l4 + 2856) & 0xFFFFFFFF, ($l4 + 1048) & 0xFFFFFFFF, 1245960);
F184::run(($l4 + 2800) & 0xFFFFFFFF, ($l4 + 1048) & 0xFFFFFFFF, 1247352);
F184::run(($l4 + 2744) & 0xFFFFFFFF, ($l4 + 1048) & 0xFFFFFFFF, 1246728);
F184::run(($l4 + 2688) & 0xFFFFFFFF, ($l4 + 1048) & 0xFFFFFFFF, 1247280);
F184::run(($l4 + 2296) & 0xFFFFFFFF, ($l4 + 2688) & 0xFFFFFFFF, 1245216);
$t94 = F197::run(($l4 + 2296) & 0xFFFFFFFF, 7.0);
$l36 = $t94;
do {
$t95 = __loadI328U($l4 + 2296);
$t96 = ($t95 < 2);
if ($t96) { break 1; }
F180::run(($l4 + 2296) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 2184) & 0xFFFFFFFF, ($l4 + 2688) & 0xFFFFFFFF, 1245816);
F184::run(($l4 + 2240) & 0xFFFFFFFF, ($l4 + 1144) & 0xFFFFFFFF, 1245816);
$t97 = F197::run(($l4 + 2240) & 0xFFFFFFFF, 12.0);
$l37 = $t97;
do {
$t98 = __loadI328U($l4 + 2240);
$t99 = ($t98 < 2);
if ($t99) { break 1; }
F180::run(($l4 + 2240) & 0xFFFFFFFF);
} while (false);
$t100 = F197::run(($l4 + 2184) & 0xFFFFFFFF, $l37);
$l46 = $t100;
do {
$t101 = __loadI328U($l4 + 2184);
$t102 = ($t101 < 2);
if ($t102) { break 1; }
F180::run(($l4 + 2184) & 0xFFFFFFFF);
} while (false);
$l36 = $l45 * $l36;
F184::run(($l4 + 2632) & 0xFFFFFFFF, ($l4 + 1048) & 0xFFFFFFFF, 1234384);
F184::run(($l4 + 2128) & 0xFFFFFFFF, ($l4 + 2688) & 0xFFFFFFFF, 1234456);
$t103 = __loadI328U($l4 + 2136);
$t104 = __loadI328U($l4 + 2128);
$l31 = $t104;
$l47 = (($l31 === 1)) ? $t103 : 2;
$l47 = ((int)((($l47 & 255) === 2))) | $l47;
do {
$t105 = ($l31 < 2);
if ($t105) { break 1; }
F180::run(($l4 + 2128) & 0xFFFFFFFF);
} while (false);
$l48 = ($l29) ? 3 : 5;
$l49 = ($l29) ? 1059339 : 1050812;
$l50 = $l44 + $l36;
$l51 = $l50 + (($l45 * $l46) * (0.5));
$l52 = $l46 * (0.6);
$l53 = -100000.0;
$l54 = 0.0;
$l55 = 0;
$t106 = F186::run(($l4 + 2632) & 0xFFFFFFFF);
$l35 = $t106;
$l47 = $l47 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l30 = $l55;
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
$t107 = !__ltu64($l30, $l35);
if ($t107) { break 1; }
F195::run(($l4 + 2576) & 0xFFFFFFFF, ($l4 + 2632) & 0xFFFFFFFF, $l30);
F184::run(($l4 + 2072) & 0xFFFFFFFF, ($l4 + 2576) & 0xFFFFFFFF, 1233832);
$t108 = F197::run(($l4 + 2072) & 0xFFFFFFFF, 0.0);
$l36 = $t108;
do {
$t109 = __loadI328U($l4 + 2072);
$t110 = ($t109 < 2);
if ($t110) { break 1; }
F180::run(($l4 + 2072) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 2016) & 0xFFFFFFFF, ($l4 + 2800) & 0xFFFFFFFF, 1246224);
$l37 = $l12 * $l36;
$l36 = $l13 * ((1.0) - $l36);
$t111 = __loadI328U($l4 + 2016);
$l29 = $t111;
$t112 = __loadI328U($l4 + 2024);
$l31 = ((int)(($l29 === 1))) & $t112;
do {
$t113 = ($l29 < 2);
if ($t113) { break 1; }
F180::run(($l4 + 2016) & 0xFFFFFFFF);
} while (false);
$l37 = $l10 + $l37;
$l36 = $l11 + $l36;
$t114 = ($l31 === 0);
if ($t114) { break 4; }
F184::run(($l4 + 2520) & 0xFFFFFFFF, ($l4 + 2800) & 0xFFFFFFFF, 1246320);
$t115 = (($l28 & 1) === 0);
if ($t115) { break 2; }
F203::run($l0, $l10, $l36, $l16, $l36, ($l4 + 2520) & 0xFFFFFFFF, 1246200);
$t116 = __loadI328U($l4 + 2520);
$t117 = ($t116 >= 2);
if ($t117) { break 3; }
break 4;
} while (false);
do {
$t118 = __loadI328U($l4 + 2632);
$t119 = ($t118 < 2);
if ($t119) { break 1; }
F180::run(($l4 + 2632) & 0xFFFFFFFF);
} while (false);
do {
$t120 = __loadI328U($l4 + 2688);
$t121 = ($t120 < 2);
if ($t121) { break 1; }
F180::run(($l4 + 2688) & 0xFFFFFFFF);
} while (false);
do {
$t122 = __loadI328U($l4 + 2744);
$t123 = ($t122 < 2);
if ($t123) { break 1; }
F180::run(($l4 + 2744) & 0xFFFFFFFF);
} while (false);
do {
$t124 = __loadI328U($l4 + 2800);
$t125 = ($t124 < 2);
if ($t125) { break 1; }
F180::run(($l4 + 2800) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 1680) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, 1246224);
$t126 = __loadI328U($l4 + 1688);
$t127 = __loadI328U($l4 + 1680);
$l29 = $t127;
$l31 = (($l29 === 1)) ? $t126 : 2;
$l31 = ((int)((($l31 & 255) === 2))) | $l31;
do {
$t128 = ($l29 < 2);
if ($t128) { break 1; }
F180::run(($l4 + 1680) & 0xFFFFFFFF);
} while (false);
$t129 = (($l31 & 1) === 0);
if ($t129) { break 5; }
F184::run(($l4 + 2408) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, 1246320);
do {
$t130 = __loadI328U($l4 + 2856);
$t131 = ($t130 < 2);
if ($t131) { break 1; }
F180::run(($l4 + 2856) & 0xFFFFFFFF);
} while (false);
$t132 = (($l28 & 1) === 0);
if ($t132) { break 6; }
F203::run($l0, $l44, $l11, $l44, $l15, ($l4 + 2408) & 0xFFFFFFFF, 1244712);
$t133 = __loadI328U($l4 + 2408);
$t134 = ($t133 < 2);
if ($t134) { break 8; }
$l29 = ($l4 + 2408) & 0xFFFFFFFF;
break 7;
} while (false);
F203::run($l0, $l37, $l11, $l37, $l15, ($l4 + 2520) & 0xFFFFFFFF, 1246200);
$t135 = __loadI328U($l4 + 2520);
$t136 = ($t135 < 2);
if ($t136) { break 2; }
} while (false);
F180::run(($l4 + 2520) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 1960) & 0xFFFFFFFF, ($l4 + 2744) & 0xFFFFFFFF, 1246224);
$t137 = __loadI328U($l4 + 1968);
$t138 = __loadI328U($l4 + 1960);
$l29 = $t138;
$l31 = (($l29 === 1)) ? $t137 : 2;
$l31 = ((int)((($l31 & 255) === 2))) | $l31;
do {
$t139 = ($l29 < 2);
if ($t139) { break 1; }
F180::run(($l4 + 1960) & 0xFFFFFFFF);
} while (false);
do {
$t140 = (($l31 & 1) === 0);
if ($t140) { break 1; }
F184::run(($l4 + 1904) & 0xFFFFFFFF, ($l4 + 2744) & 0xFFFFFFFF, 1246680);
$t141 = F197::run(($l4 + 1904) & 0xFFFFFFFF, 4.0);
$l38 = $t141;
do {
$t142 = __loadI328U($l4 + 1904);
$t143 = ($t142 < 2);
if ($t143) { break 1; }
F180::run(($l4 + 1904) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 2464) & 0xFFFFFFFF, ($l4 + 2744) & 0xFFFFFFFF, 1246320);
$l38 = $l44 + ($l45 * $l38);
do {
do {
$t144 = (($l28 & 1) === 0);
if ($t144) { break 1; }
F203::run($l0, $l44, $l36, $l38, $l36, ($l4 + 2464) & 0xFFFFFFFF, 1244712);
$t145 = __loadI328U($l4 + 2464);
$t146 = ($t145 >= 2);
if ($t146) { break 2; }
break 3;
} while (false);
F203::run($l0, $l37, $l44, $l37, $l38, ($l4 + 2464) & 0xFFFFFFFF, 1244712);
$t147 = __loadI328U($l4 + 2464);
$t148 = ($t147 < 2);
if ($t148) { break 2; }
} while (false);
F180::run(($l4 + 2464) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 1848) & 0xFFFFFFFF, ($l4 + 2688) & 0xFFFFFFFF, 1246224);
$t149 = __loadI328U($l4 + 1856);
$t150 = __loadI328U($l4 + 1848);
$l29 = $t150;
$l31 = (($l29 === 1)) ? $t149 : 2;
$l31 = ((int)((($l31 & 255) === 2))) | $l31;
do {
$t151 = ($l29 < 2);
if ($t151) { break 1; }
F180::run(($l4 + 1848) & 0xFFFFFFFF);
} while (false);
do {
do {
$t152 = (($l31 & 1) === 0);
if ($t152) { break 1; }
F184::run(($l4 + 2408) & 0xFFFFFFFF, ($l4 + 2576) & 0xFFFFFFFF, 1246272);
do {
$t153 = __loadI328U($l4 + 2576);
$t154 = ($t153 < 2);
if ($t154) { break 1; }
F180::run(($l4 + 2576) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 1792) & 0xFFFFFFFF, ($l4 + 2408) & 0xFFFFFFFF, 56);
F191::run(($l4 + 384) & 0xFFFFFFFF, ($l4 + 1792) & 0xFFFFFFFF, 1097345, 0, 0, 0);
$t155 = __loadI64($l4 + 400);
$l33 = $t155;
$t156 = __loadI64($l4 + 392);
$l34 = $t156;
$t157 = __loadI32($l4 + 388);
$l29 = $t157;
$t158 = __loadI32($l4 + 384);
$l31 = $t158;
do {
$t159 = __loadI328U($l4 + 1792);
$t160 = ($t159 < 2);
if ($t160) { break 1; }
F180::run(($l4 + 1792) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1616, $l33);
__storeI64($l4 + 1608, $l34);
__storeI32($l4 + 1604, $l29);
__storeI32($l4 + 1600, $l31);
$t161 = F227::run(($l4 + 1600) & 0xFFFFFFFF);
$t162 = F199::run($l6, (($l46 * (__u64tof($t161))) * (0.3)) + (2.0));
$l38 = $t162;
$t163 = F239::run($l37, $l38, $l2 - $l38);
$l39 = $t163;
F184::run(($l4 + 1736) & 0xFFFFFFFF, ($l4 + 2688) & 0xFFFFFFFF, 1246032);
$t164 = F197::run(($l4 + 1736) & 0xFFFFFFFF, 0.0);
$l56 = $t164;
do {
$t165 = __loadI328U($l4 + 1736);
$t166 = ($t165 < 2);
if ($t166) { break 1; }
F180::run(($l4 + 1736) & 0xFFFFFFFF);
} while (false);
$l37 = $l52;
do {
$l29 = $l28 & 1;
$t167 = $l29;
if ($t167) { break 1; }
$t168 = F220::run(__fdiv(($l56 * (3.141592653589793)), (180.0)));
$l37 = $l38 * (\abs($t168));
} while (false);
$t169 = $l47;
if ($t169) { break 2; }
$l30 = $l55;
break 8;
} while (false);
$t170 = __loadI328U($l4 + 2576);
$t171 = ($t170 < 2);
if ($t171) { break 8; }
F180::run(($l4 + 2576) & 0xFFFFFFFF);
break 8;
} while (false);
$t172 = (((int)(((\abs(((($l29) ? $l36 : $l39) - $l53))) < (($l54 + $l37) + (2.0))))) === 0);
if ($t172) { break 6; }
do {
$t173 = __loadI64($l4 + 1616);
$t174 = ($t173 < 1);
if ($t174) { break 1; }
F64::run(($l4 + 1600) & 0xFFFFFFFF);
} while (false);
$l30 = __add64($l30, 1);
continue 1;
}
} while (false);
$t175 = __loadI328U($l4 + 2856);
$t176 = ($t175 < 2);
if ($t176) { break 3; }
$l29 = ($l4 + 2856) & 0xFFFFFFFF;
break 2;
} while (false);
F203::run($l0, $l10, $l44, $l16, $l44, ($l4 + 2408) & 0xFFFFFFFF, 1244712);
$t177 = __loadI328U($l4 + 2408);
$t178 = ($t177 < 2);
if ($t178) { break 2; }
$l29 = ($l4 + 2408) & 0xFFFFFFFF;
} while (false);
F180::run($l29);
} while (false);
F184::run(($l4 + 1624) & 0xFFFFFFFF, ($l4 + 1048) & 0xFFFFFFFF, 1248144);
F191::run(($l4 + 408) & 0xFFFFFFFF, ($l4 + 1624) & 0xFFFFFFFF, 1097345, 0, 0, 0);
$t179 = __loadI64($l4 + 424);
$l34 = $t179;
__storeI64($l4 + 1544, $l34);
$t180 = __loadI64($l4 + 416);
$l33 = $t180;
__storeI64($l4 + 1536, $l33);
$t181 = __loadI64($l4 + 408);
__storeI64($l4 + 1528, $t181);
$l30 = $l34;
do {
$t182 = __loadI328U($l4 + 1624);
$t183 = ($t182 < 2);
if ($t183) { break 1; }
F180::run(($l4 + 1624) & 0xFFFFFFFF);
$t184 = __loadI64($l4 + 1544);
$l30 = $t184;
$t185 = __loadI64($l4 + 1536);
$l33 = $t185;
} while (false);
do {
do {
do {
$t186 = (((($l30 < -6917529027641081856)) ? ((__shru64($l30, 56)) & 31) : $l33) !== 0);
if ($t186) { break 1; }
$t187 = ($l34 < 1);
if ($t187) { break 3; }
break 2;
} while (false);
F184::run(($l4 + 2352) & 0xFFFFFFFF, ($l4 + 1048) & 0xFFFFFFFF, 1234744);
F184::run(($l4 + 1424) & 0xFFFFFFFF, ($l4 + 2352) & 0xFFFFFFFF, 1245816);
$t188 = F197::run(($l4 + 1424) & 0xFFFFFFFF, 12.0);
$l36 = $t188;
do {
$t189 = __loadI328U($l4 + 1424);
$t190 = ($t189 < 2);
if ($t190) { break 1; }
F180::run(($l4 + 1424) & 0xFFFFFFFF);
} while (false);
$l36 = $l44 + ($l45 * (($l3 + ($l36 * (-0.5))) + (-3.0)));
do {
$t191 = (($l28 & 1) === 0);
if ($t191) { break 1; }
__fill($__bloodpdfEngineM, ($l4 + 1480) & 0xFFFFFFFF, 0, 48);
F231::run(($l4 + 1368) & 0xFFFFFFFF, $l45 * (-90.0));
F208::run(($l4 + 1480) & 0xFFFFFFFF, 1246032, ($l4 + 1368) & 0xFFFFFFFF);
do {
$t192 = __loadI328U($l4 + 1368);
$t193 = ($t192 < 2);
if ($t193) { break 1; }
F180::run(($l4 + 1368) & 0xFFFFFFFF);
} while (false);
$t194 = __loadI64($l4 + 1496);
__storeI64($l9 + 16, $t194);
$t195 = __loadI64($l4 + 1488);
__storeI64($l9 + 8, $t195);
$t196 = __loadI64($l4 + 1480);
__storeI64($l9, $t196);
$t197 = __loadI64($l7);
__storeI64($l8, $t197);
$t198 = __loadI64($l7 + 8);
__storeI64($l8 + 8, $t198);
$t199 = __loadI64($l7 + 16);
__storeI64($l8 + 16, $t199);
__storeI328($l4 + 1312, 5);
F212::run(($l4 + 1256) & 0xFFFFFFFF, ($l4 + 2352) & 0xFFFFFFFF, ($l4 + 1312) & 0xFFFFFFFF);
F180::run(($l4 + 1312) & 0xFFFFFFFF);
do {
$t200 = __loadI328U($l4 + 2352);
$t201 = ($t200 < 2);
if ($t201) { break 1; }
F180::run(($l4 + 2352) & 0xFFFFFFFF);
} while (false);
F206::run($l0, ($l4 + 1528) & 0xFFFFFFFF, $l36, $l17, 1247136, ($l4 + 1256) & 0xFFFFFFFF, ($l4 + 1144) & 0xFFFFFFFF, 12.0, 1246584);
do {
$t202 = __loadI328U($l4 + 1256);
$t203 = ($t202 < 2);
if ($t203) { break 1; }
F180::run(($l4 + 1256) & 0xFFFFFFFF);
} while (false);
$t204 = __loadI64($l4 + 1544);
$t205 = ($t204 >= 1);
if ($t205) { break 2; }
break 3;
} while (false);
F206::run($l0, ($l4 + 1528) & 0xFFFFFFFF, $l18, $l36, 1247136, ($l4 + 2352) & 0xFFFFFFFF, ($l4 + 1144) & 0xFFFFFFFF, 12.0, 1246584);
do {
$t206 = __loadI328U($l4 + 2352);
$t207 = ($t206 < 2);
if ($t207) { break 1; }
F180::run(($l4 + 2352) & 0xFFFFFFFF);
} while (false);
$t208 = __loadI64($l4 + 1544);
$t209 = ($t208 < 1);
if ($t209) { break 2; }
} while (false);
F64::run(($l4 + 1528) & 0xFFFFFFFF);
} while (false);
$t210 = __loadI328U($l4 + 1048);
$t211 = ($t210 >= 2);
if ($t211) { break 6; }
break 7;
} while (false);
do {
do {
$t212 = ($l29 === 0);
if ($t212) { break 1; }
__storeI64($l4 + 1592, 0);
__storeI64($l4 + 1584, $l48);
__storeI32($l4 + 1580, 0);
__storeI32($l4 + 1576, $l49);
F206::run($l0, ($l4 + 1600) & 0xFFFFFFFF, $l50, $l36, ($l4 + 1576) & 0xFFFFFFFF, ($l4 + 2688) & 0xFFFFFFFF, ($l4 + 1144) & 0xFFFFFFFF, $l46, 1247496);
do {
$t213 = __loadI64($l4 + 1592);
$t214 = ($t213 < 1);
if ($t214) { break 1; }
F64::run(($l4 + 1576) & 0xFFFFFFFF);
} while (false);
$t215 = __loadI64($l4 + 1616);
$t216 = ($t215 < 1);
if ($t216) { break 2; }
F64::run(($l4 + 1600) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l4 + 1568, 0);
__storeI32($l4 + 1556, 0);
$l29 = (int)((($l45 * $l56) > (0.0)));
$l31 = (int)(($l56 == (0.0)));
__storeI64($l4 + 1560, ($l31) ? 6 : (($l29) ? 3 : 5));
__storeI32($l4 + 1552, ($l31) ? 1058519 : (($l29) ? 1059339 : 1050812));
F206::run($l0, ($l4 + 1600) & 0xFFFFFFFF, $l39, $l51, ($l4 + 1552) & 0xFFFFFFFF, ($l4 + 2688) & 0xFFFFFFFF, ($l4 + 1144) & 0xFFFFFFFF, $l46, 1247496);
do {
$t217 = __loadI64($l4 + 1568);
$t218 = ($t217 < 1);
if ($t218) { break 1; }
F64::run(($l4 + 1552) & 0xFFFFFFFF);
} while (false);
do {
$t219 = __loadI64($l4 + 1616);
$t220 = ($t219 < 1);
if ($t220) { break 1; }
F64::run(($l4 + 1600) & 0xFFFFFFFF);
} while (false);
$l54 = $l37;
$l53 = $l39;
break 2;
} while (false);
$l54 = $l37;
$l53 = $l36;
} while (false);
$l55 = __add64($l30, 1);
continue 1;
}
} while (false);
$l14 = __add64($l14, 1);
$t221 = $l19 & 1;
if ($t221) { continue 10; }
$t222 = F198::run($l24, $l5);
$l3 = $t222;
$t223 = F198::run($l22, $l5);
$l36 = $t223;
$t224 = __loadF64($l4 + 1112);
$l37 = $t224;
$t225 = __loadF64($l4 + 1128);
$l10 = $l3 + $l37;
$t226 = F198::run($l23, $l5);
$t227 = F198::run(1.0, (($l37 + $t225) - $l10) - $t226);
$l12 = $t227;
$t228 = __loadF64($l4 + 1120);
$l3 = $t228;
$t229 = __loadF64($l4 + 1136);
$l11 = $l36 + $l3;
$t230 = F198::run($l20, $l5);
$t231 = F198::run(1.0, (($l3 + $t229) - $l11) - $t230);
$l13 = $t231;
continue 12;
} while (false);
$t232 = __loadI328U($l4 + 1048);
$t233 = ($t232 < 2);
if ($t233) { break 2; }
} while (false);
F180::run(($l4 + 1048) & 0xFFFFFFFF);
} while (false);
$l29 = 0;
$t234 = $l43;
if ($t234) { break 3; }
$l28 = ($l41) ? (($l4 + 1024) & 0xFFFFFFFF) : $l40;
do {
do {
$t235 = $l42;
if ($t235 === 0) { break 2; } elseif ($t235 === 1) { break 1; } elseif ($t235 === 2) { break 4; } else { break 2; }
} while (false);
$t236 = __loadI32($l28);
$t237 = ($t236 !== 1952867692);
if ($t237) { break 4; }
do {
$t238 = ($l32 < 1);
if ($t238) { break 1; }
F64::run(($l4 + 1024) & 0xFFFFFFFF);
} while (false);
$l24 = $l24 + $l3;
continue 2;
} while (false);
break;
}
$t239 = F21::run($l28, 1054172, 3);
$l29 = (int)(($t239 === 0));
break 2;
} while (false);
$t240 = F21::run($l28, 1051657, 5);
$t241 = $t240;
if ($t241) { break 1; }
do {
$t242 = ($l32 < 1);
if ($t242) { break 1; }
F64::run(($l4 + 1024) & 0xFFFFFFFF);
} while (false);
$l23 = $l23 + $l3;
continue 2;
} while (false);
break;
}
do {
$t243 = ($l32 < 1);
if ($t243) { break 1; }
F64::run(($l4 + 1024) & 0xFFFFFFFF);
} while (false);
do {
$t244 = ($l29 === 0);
if ($t244) { break 1; }
$l22 = $l22 + $l3;
continue 2;
} while (false);
break;
}
$l20 = $l20 + $l3;
continue 1;
}
break;
}
} while (false);
break;
}
do {
$t245 = __loadI328U($l4 + 1144);
$t246 = ($t245 < 2);
if ($t246) { break 1; }
F180::run(($l4 + 1144) & 0xFFFFFFFF);
} while (false);
do {
$t247 = __loadI328U($l4 + 1200);
$t248 = ($t247 < 2);
if ($t248) { break 1; }
F180::run(($l4 + 1200) & 0xFFFFFFFF);
} while (false);
__storeI3216($l4 + 904, 0);
__storeI64($l4 + 896, 4607182418800017408);
__storeI64($l4 + 888, 4607182418800017408);
__storeI64($l4 + 880, 4607182418800017408);
__storeI64($l4 + 872, 0);
__storeI64($l4 + 864, 4607182418800017408);
__storeI64($l4 + 856, 0);
__storeF64($l4 + 848, $l13);
__storeF64($l4 + 840, $l12);
__storeF64($l4 + 832, $l11);
__storeF64($l4 + 824, $l10);
F184::run(($l4 + 768) & 0xFFFFFFFF, $l1, 1233208);
F2320::run($l0, ($l4 + 824) & 0xFFFFFFFF, ($l4 + 768) & 0xFFFFFFFF, 1);
F184::run(($l4 + 552) & 0xFFFFFFFF, $l1, 1244688);
F194::run($l0, ($l4 + 552) & 0xFFFFFFFF);
do {
$t249 = __loadI328U($l4 + 552);
$t250 = ($t249 < 2);
if ($t250) { break 1; }
F180::run(($l4 + 552) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 712) & 0xFFFFFFFF, $l1, 1247184);
__storeI64($l4 + 704, 0);
__storeI64($l4 + 696, 0);
__storeI64($l4 + 688, 0);
__storeI64($l4 + 664, 0);
__storeI64($l4 + 672, 0);
__storeI64($l4 + 680, 0);
$l30 = 0;
$l57 = 0;
$l48 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t251 = F186::run(($l4 + 712) & 0xFFFFFFFF);
$t252 = !__ltu64($l48, $t251);
if ($t252) { break 1; }
F195::run(($l4 + 608) & 0xFFFFFFFF, ($l4 + 712) & 0xFFFFFFFF, $l48);
F184::run(($l4 + 2856) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1244472);
do {
$t253 = F2321::run(($l4 + 2856) & 0xFFFFFFFF);
$t254 = $t253 & 1;
if ($t254) { break 1; }
$t255 = __loadI328U($l4 + 2856);
$t256 = ($t255 < 2);
if ($t256) { break 4; }
F180::run(($l4 + 2856) & 0xFFFFFFFF);
break 4;
} while (false);
F184::run(($l4 + 2688) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1234432);
$t257 = __loadI328U($l4 + 2696);
$l28 = $t257;
do {
$t258 = __loadI328U($l4 + 2688);
$l29 = $t258;
$t259 = ($l29 < 2);
if ($t259) { break 1; }
F180::run(($l4 + 2688) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 2632) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, 1245240);
F191::run(($l4 + 360) & 0xFFFFFFFF, ($l4 + 2632) & 0xFFFFFFFF, 1059850, 0, 7, 0);
$t260 = __loadI64($l4 + 376);
$l58 = $t260;
__storeI64($l4 + 2256, $l58);
$t261 = __loadI64($l4 + 368);
__storeI64($l4 + 2248, $t261);
$t262 = __loadI64($l4 + 360);
__storeI64($l4 + 2240, $t262);
do {
$t263 = __loadI328U($l4 + 2632);
$t264 = ($t263 < 2);
if ($t264) { break 1; }
F180::run(($l4 + 2632) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 2576) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, 1233952);
$t265 = F197::run(($l4 + 2576) & 0xFFFFFFFF, 1.0);
$l3 = $t265;
do {
$t266 = __loadI328U($l4 + 2576);
$t267 = ($t266 < 2);
if ($t267) { break 1; }
F180::run(($l4 + 2576) & 0xFFFFFFFF);
} while (false);
$l29 = (int)(($l29 === 1));
F210::run(($l4 + 336) & 0xFFFFFFFF, $l3);
$t268 = __loadI64($l4 + 352);
__storeI64($l4 + 2200, $t268);
$t269 = __loadI64($l4 + 344);
__storeI64($l4 + 2192, $t269);
$t270 = __loadI64($l4 + 336);
__storeI64($l4 + 2184, $t270);
F184::run(($l4 + 2520) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, 1234552);
$t271 = __loadI328U($l4 + 2520);
$l31 = $t271;
$t272 = __loadI328U($l4 + 2528);
$l47 = ((int)(($l31 === 1))) & $t272;
do {
$t273 = ($l31 < 2);
if ($t273) { break 1; }
F180::run(($l4 + 2520) & 0xFFFFFFFF);
} while (false);
$l29 = $l29 & $l28;
do {
$t274 = ($l47 === 0);
if ($t274) { break 1; }
do {
$t275 = __loadI328U($l4 + 2856);
$t276 = ($t275 < 2);
if ($t276) { break 1; }
F180::run(($l4 + 2856) & 0xFFFFFFFF);
} while (false);
F2322::run(($l4 + 2800) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, ($l4 + 824) & 0xFFFFFFFF, $l29, 0, 0, 1);
do {
$t277 = __loadI64($l4 + 2808);
$l30 = $t277;
$t278 = ($l30 === 0);
if ($t278) { break 1; }
F189::run($l0, 1234504);
$t279 = __loadI32($l4 + 2800);
$l28 = $t279;
F214::run($l0, $l28, $l30);
do {
$t280 = __loadI64($l4 + 2816);
$t281 = ($t280 === 0);
if ($t281) { break 1; }
F85::run($l28);
} while (false);
__storeI64($l4 + 2760, 0);
__storeI64($l4 + 2752, 8);
__storeI32($l4 + 2748, 0);
__storeI32($l4 + 2744, 1090588);
F192::run(($l4 + 200) & 0xFFFFFFFF, ($l4 + 2240) & 0xFFFFFFFF);
$t282 = __loadI64($l4 + 216);
$l30 = $t282;
__storeI64($l4 + 2480, $l30);
$t283 = __loadI64($l4 + 208);
__storeI64($l4 + 2472, $t283);
$t284 = __loadI64($l4 + 200);
__storeI64($l4 + 2464, $t284);
do {
$t285 = ($l58 < 1);
if ($t285) { break 1; }
F64::run(($l4 + 2240) & 0xFFFFFFFF);
} while (false);
F193::run(($l4 + 2464) & 0xFFFFFFFF, ($l4 + 2744) & 0xFFFFFFFF);
do {
$t286 = ($l30 < 1);
if ($t286) { break 1; }
F64::run(($l4 + 2464) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 2744) & 0xFFFFFFFF, 1090159, 16, 3790236783);
F193::run(($l4 + 2184) & 0xFFFFFFFF, ($l4 + 2744) & 0xFFFFFFFF);
do {
$t287 = __loadI64($l4 + 2200);
$t288 = ($t287 < 1);
if ($t288) { break 1; }
F64::run(($l4 + 2184) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 2744) & 0xFFFFFFFF, 1068155, 3, 3790236783);
F189::run($l0, ($l4 + 2744) & 0xFFFFFFFF);
$t289 = __loadI64($l4 + 2760);
$t290 = ($t289 < 1);
if ($t290) { break 5; }
F64::run(($l4 + 2744) & 0xFFFFFFFF);
break 5;
} while (false);
do {
$t291 = __loadI64($l4 + 2816);
$t292 = ($t291 === 0);
if ($t292) { break 1; }
$t293 = __loadI6432U($l4 + 2800);
F85::run($t293);
} while (false);
do {
$t294 = __loadI64($l4 + 2200);
$t295 = ($t294 < 1);
if ($t295) { break 1; }
F64::run(($l4 + 2184) & 0xFFFFFFFF);
} while (false);
$t296 = ($l58 < 1);
if ($t296) { break 4; }
F64::run(($l4 + 2240) & 0xFFFFFFFF);
break 4;
} while (false);
F184::run(($l4 + 2464) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, 1233280);
F185::run(($l4 + 320) & 0xFFFFFFFF, ($l4 + 2464) & 0xFFFFFFFF);
$t297 = __loadI64($l4 + 328);
$l30 = $t297;
$t298 = __loadI64($l4 + 320);
$l21 = $t298;
do {
$t299 = __loadI328U($l4 + 2464);
$t300 = ($t299 < 2);
if ($t300) { break 1; }
F180::run(($l4 + 2464) & 0xFFFFFFFF);
} while (false);
do {
$t301 = ($l21 !== 1);
if ($t301) { break 1; }
F195::run(($l4 + 2744) & 0xFFFFFFFF, ($l4 + 712) & 0xFFFFFFFF, $l30);
break 3;
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 2744) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 56);
$t302 = __loadI328U($l4 + 2744);
$t303 = ($t302 <= 1);
if ($t303) { break 2; }
F247::run(($l4 + 2744) & 0xFFFFFFFF);
break 2;
} while (false);
$t304 = __loadI328U($l4 + 712);
$t305 = ($t304 >= 2);
if ($t305) { break 4; }
break 5;
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 2800) & 0xFFFFFFFF, ($l4 + 2744) & 0xFFFFFFFF, 56);
F184::run(($l4 + 2408) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, 1234600);
__storeI64($l4 + 2144, 0);
__storeI64($l4 + 2136, 8);
__storeI32($l4 + 2132, 0);
__storeI32($l4 + 2128, 1088660);
F187::run(($l4 + 2128) & 0xFFFFFFFF, $l48);
F249::run(($l4 + 296) & 0xFFFFFFFF, ($l4 + 2408) & 0xFFFFFFFF, ($l4 + 2128) & 0xFFFFFFFF);
$t306 = __loadI64($l4 + 312);
__storeI64($l4 + 1808, $t306);
$t307 = __loadI64($l4 + 304);
__storeI64($l4 + 1800, $t307);
$t308 = __loadI64($l4 + 296);
__storeI64($l4 + 1792, $t308);
do {
$t309 = __loadI328U($l4 + 2408);
$t310 = ($t309 < 2);
if ($t310) { break 1; }
F180::run(($l4 + 2408) & 0xFFFFFFFF);
} while (false);
do {
$t311 = __loadI64($l4 + 2144);
$t312 = ($t311 < 1);
if ($t312) { break 1; }
F64::run(($l4 + 2128) & 0xFFFFFFFF);
} while (false);
F192::run(($l4 + 272) & 0xFFFFFFFF, ($l4 + 1792) & 0xFFFFFFFF);
$t313 = __loadI64($l4 + 288);
__storeI64($l4 + 2088, $t313);
$t314 = __loadI64($l4 + 280);
__storeI64($l4 + 2080, $t314);
$t315 = __loadI64($l4 + 272);
__storeI64($l4 + 2072, $t315);
do {
$t316 = __loadI64($l4 + 1808);
$t317 = ($t316 < 1);
if ($t317) { break 1; }
F64::run(($l4 + 1792) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 2352) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, 1233520);
$t318 = __loadI328U($l4 + 2352);
$l28 = $t318;
$t319 = __loadI328U($l4 + 2360);
$l31 = ((int)(($l28 === 1))) & $t319;
do {
$t320 = ($l28 < 2);
if ($t320) { break 1; }
F180::run(($l4 + 2352) & 0xFFFFFFFF);
} while (false);
$l47 = $l29 ^ $l31;
$l19 = $l47 ^ 1;
$l30 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t321 = ($l30 === 2);
if ($t321) { break 1; }
__storeI64($l4 + 2032, 0);
__storeI64($l4 + 2024, 5);
__storeI32($l4 + 2020, 0);
$l28 = (int)(($l30 === 0));
__storeI32($l4 + 2016, ($l28) ? 1057336 : 1050386);
F2322::run(($l4 + 1680) & 0xFFFFFFFF, ($l4 + 2800) & 0xFFFFFFFF, ($l4 + 824) & 0xFFFFFFFF, $l29, $l47 ^ $l28, (int)(($l21 === 0)), 0);
$t322 = __loadI64($l4 + 1696);
$l34 = $t322;
$t323 = __loadI32($l4 + 1680);
$l31 = $t323;
$t324 = __loadI64($l4 + 1688);
$l33 = $t324;
F2322::run(($l4 + 1624) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, ($l4 + 824) & 0xFFFFFFFF, $l29, $l28 ^ $l19, 0, 0);
$t325 = __loadI64($l4 + 1640);
$l35 = $t325;
$t326 = __loadI32($l4 + 1624);
$l28 = $t326;
do {
$t327 = ($l33 === 0);
if ($t327) { break 1; }
$t328 = __loadI64($l4 + 1632);
$l32 = $t328;
$t329 = (((int)(($l32 === 0))) === 0);
if ($t329) { break 3; }
} while (false);
do {
$t330 = ($l35 === 0);
if ($t330) { break 1; }
F85::run($l28);
} while (false);
do {
$t331 = ($l34 === 0);
if ($t331) { break 1; }
F85::run($l31);
} while (false);
$t332 = __loadI64($l4 + 2032);
$t333 = ($t332 < 1);
if ($t333) { break 4; }
$l28 = ($l4 + 2016) & 0xFFFFFFFF;
break 3;
} while (false);
do {
$t334 = __loadI64($l4 + 2088);
$t335 = ($t334 < 1);
if ($t335) { break 1; }
F64::run(($l4 + 2072) & 0xFFFFFFFF);
} while (false);
do {
$t336 = __loadI328U($l4 + 2800);
$t337 = ($t336 < 2);
if ($t337) { break 1; }
F180::run(($l4 + 2800) & 0xFFFFFFFF);
} while (false);
do {
$t338 = __loadI64($l4 + 2200);
$t339 = ($t338 < 1);
if ($t339) { break 1; }
F64::run(($l4 + 2184) & 0xFFFFFFFF);
} while (false);
do {
$t340 = ($l58 < 1);
if ($t340) { break 1; }
F64::run(($l4 + 2240) & 0xFFFFFFFF);
} while (false);
$t341 = __loadI328U($l4 + 2856);
$t342 = ($t341 < 2);
if ($t342) { break 5; }
F180::run(($l4 + 2856) & 0xFFFFFFFF);
break 5;
} while (false);
F184::run(($l4 + 2296) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, ($l4 + 2016) & 0xFFFFFFFF);
F249::run(($l4 + 248) & 0xFFFFFFFF, ($l4 + 2296) & 0xFFFFFFFF, ($l4 + 2240) & 0xFFFFFFFF);
$t343 = __loadI64($l4 + 264);
$l14 = $t343;
$t344 = __loadI64($l4 + 256);
$l55 = $t344;
$t345 = __loadI32($l4 + 252);
$l40 = $t345;
$t346 = __loadI32($l4 + 248);
$l41 = $t346;
do {
$t347 = __loadI328U($l4 + 2296);
$t348 = ($t347 < 2);
if ($t348) { break 1; }
F180::run(($l4 + 2296) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1752, $l14);
__storeI64($l4 + 1744, $l55);
__storeI32($l4 + 1740, $l40);
__storeI32($l4 + 1736, $l41);
F192::run(($l4 + 224) & 0xFFFFFFFF, ($l4 + 1736) & 0xFFFFFFFF);
$t349 = __loadI64($l4 + 240);
$l14 = $t349;
$t350 = __loadI64($l4 + 232);
$l55 = $t350;
$t351 = __loadI32($l4 + 228);
$l40 = $t351;
$t352 = __loadI32($l4 + 224);
$l41 = $t352;
do {
$t353 = __loadI64($l4 + 1752);
$t354 = ($t353 < 1);
if ($t354) { break 1; }
F64::run(($l4 + 1736) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1976, $l14);
__storeI64($l4 + 1968, $l55);
__storeI32($l4 + 1964, $l40);
__storeI32($l4 + 1960, $l41);
__storeI64($l4 + 1920, 0);
__storeI64($l4 + 1912, 20);
__storeI32($l4 + 1908, 0);
__storeI32($l4 + 1904, 1090840);
F193::run(($l4 + 2072) & 0xFFFFFFFF, ($l4 + 1904) & 0xFFFFFFFF);
F188::run(($l4 + 1904) & 0xFFFFFFFF, 1088703, 1, 3790236783);
F193::run(($l4 + 2016) & 0xFFFFFFFF, ($l4 + 1904) & 0xFFFFFFFF);
F188::run(($l4 + 1904) & 0xFFFFFFFF, 1090892, 11, 3790236783);
F189::run($l0, ($l4 + 1904) & 0xFFFFFFFF);
do {
$t355 = __loadI64($l4 + 1920);
$t356 = ($t355 < 1);
if ($t356) { break 1; }
F64::run(($l4 + 1904) & 0xFFFFFFFF);
} while (false);
F214::run($l0, $l31, $l33);
do {
$t357 = ($l34 === 0);
if ($t357) { break 1; }
F85::run($l31);
} while (false);
F189::run($l0, 1234048);
F214::run($l0, $l28, $l32);
do {
$t358 = ($l35 === 0);
if ($t358) { break 1; }
F85::run($l28);
} while (false);
__storeI64($l4 + 1864, 0);
__storeI64($l4 + 1856, 8);
__storeI32($l4 + 1852, 0);
__storeI32($l4 + 1848, 1090588);
F193::run(($l4 + 1960) & 0xFFFFFFFF, ($l4 + 1848) & 0xFFFFFFFF);
do {
$t359 = __loadI64($l4 + 1976);
$t360 = ($t359 < 1);
if ($t360) { break 1; }
F64::run(($l4 + 1960) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 1848) & 0xFFFFFFFF, 1090159, 16, 3790236783);
F193::run(($l4 + 2184) & 0xFFFFFFFF, ($l4 + 1848) & 0xFFFFFFFF);
F188::run(($l4 + 1848) & 0xFFFFFFFF, 1090081, 18, 3790236783);
F193::run(($l4 + 2072) & 0xFFFFFFFF, ($l4 + 1848) & 0xFFFFFFFF);
F188::run(($l4 + 1848) & 0xFFFFFFFF, 1088703, 1, 3790236783);
F193::run(($l4 + 2016) & 0xFFFFFFFF, ($l4 + 1848) & 0xFFFFFFFF);
do {
$t361 = __loadI64($l4 + 2032);
$t362 = ($t361 < 1);
if ($t362) { break 1; }
F64::run(($l4 + 2016) & 0xFFFFFFFF);
} while (false);
F188::run(($l4 + 1848) & 0xFFFFFFFF, 1068154, 4, 3790236783);
F189::run($l0, ($l4 + 1848) & 0xFFFFFFFF);
$t363 = __loadI64($l4 + 1864);
$t364 = ($t363 <= 0);
if ($t364) { break 2; }
$l28 = ($l4 + 1848) & 0xFFFFFFFF;
} while (false);
F64::run($l28);
} while (false);
$l30 = __add64($l30, 1);
continue 1;
}
} while (false);
F209::run(($l4 + 176) & 0xFFFFFFFF, $l1, $l48);
$t365 = __loadI64($l4 + 192);
$l21 = $t365;
__storeI64($l4 + 544, $l21);
$t366 = __loadI64($l4 + 184);
__storeI64($l4 + 536, $t366);
$t367 = __loadI64($l4 + 176);
__storeI64($l4 + 528, $t367);
F184::run(($l4 + 2240) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1234432);
$t368 = __loadI328U($l4 + 2248);
$l29 = $t368;
do {
$t369 = __loadI328U($l4 + 2240);
$l31 = $t369;
$t370 = ($l31 < 2);
if ($t370) { break 1; }
F180::run(($l4 + 2240) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 2184) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1246104);
F191::run(($l4 + 152) & 0xFFFFFFFF, ($l4 + 2184) & 0xFFFFFFFF, 1097345, 0, 0, 0);
$t371 = __loadI64($l4 + 168);
$l35 = $t371;
$t372 = __loadI64($l4 + 160);
$l33 = $t372;
$t373 = __loadI32($l4 + 156);
$l47 = $t373;
$t374 = __loadI32($l4 + 152);
$l28 = $t374;
do {
$t375 = __loadI328U($l4 + 2184);
$t376 = ($t375 < 2);
if ($t376) { break 1; }
F180::run(($l4 + 2184) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1328, $l35);
__storeI64($l4 + 1320, $l33);
__storeI32($l4 + 1316, $l47);
__storeI32($l4 + 1312, $l28);
F184::run(($l4 + 2464) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1245336);
F184::run(($l4 + 2128) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1246056);
F191::run(($l4 + 128) & 0xFFFFFFFF, ($l4 + 2128) & 0xFFFFFFFF, 1058526, 0, 6, 0);
$t377 = __loadI64($l4 + 144);
$l14 = $t377;
__storeI64($l4 + 1272, $l14);
$t378 = __loadI64($l4 + 136);
__storeI64($l4 + 1264, $t378);
$t379 = __loadI64($l4 + 128);
__storeI64($l4 + 1256, $t379);
do {
$t380 = __loadI328U($l4 + 2128);
$t381 = ($t380 < 2);
if ($t381) { break 1; }
F180::run(($l4 + 2128) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 2072) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1245792);
$t382 = F197::run(($l4 + 2072) & 0xFFFFFFFF, 6.0);
$l39 = $t382;
do {
$t383 = __loadI328U($l4 + 2072);
$t384 = ($t383 < 2);
if ($t384) { break 1; }
F180::run(($l4 + 2072) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 2016) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1244544);
$t385 = F197::run(($l4 + 2016) & 0xFFFFFFFF, 0.0);
$l56 = $t385;
do {
$t386 = __loadI328U($l4 + 2016);
$t387 = ($t386 < 2);
if ($t387) { break 1; }
F180::run(($l4 + 2016) & 0xFFFFFFFF);
} while (false);
$l31 = (int)(($l31 === 1));
F184::run(($l4 + 1960) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1244832);
$t388 = __loadI328U($l4 + 1968);
$l47 = $t388;
do {
$t389 = __loadI328U($l4 + 1960);
$l19 = $t389;
$t390 = ($l19 < 2);
if ($t390) { break 1; }
F180::run(($l4 + 1960) & 0xFFFFFFFF);
} while (false);
$l19 = (int)(($l19 === 1));
$l31 = $l31 & $l29;
F184::run(($l4 + 1904) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1233856);
$t391 = F197::run(($l4 + 1904) & 0xFFFFFFFF, 0.0);
$l3 = $t391;
do {
$t392 = __loadI328U($l4 + 1904);
$t393 = ($t392 < 2);
if ($t393) { break 1; }
F180::run(($l4 + 1904) & 0xFFFFFFFF);
} while (false);
$l29 = $l19 & $l47;
$l30 = 0;
__storeI64($l4 + 1216, 0);
__storeI64($l4 + 1208, 0);
__storeI64($l4 + 1200, 0);
F184::run(($l4 + 2408) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1247448);
$l46 = $l3 * (($l31) ? $l13 : $l12);
$l47 = (int)(($l35 < -6917529027641081856));
$l19 = ($l47) ? (($l4 + 1312) & 0xFFFFFFFF) : $l28;
$l55 = ($l47) ? ((__shru64($l35, 56)) & 31) : $l33;
$l32 = __add64($l55, -3);
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t394 = F186::run(($l4 + 2408) & 0xFFFFFFFF);
$l34 = $t394;
$t395 = __loadI64($l4 + 1208);
$l33 = $t395;
$t396 = __loadI32($l4 + 1200);
$l47 = $t396;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t397 = !__ltu64($l30, $l34);
if ($t397) { break 2; }
F195::run(($l4 + 2352) & 0xFFFFFFFF, ($l4 + 2408) & 0xFFFFFFFF, $l30);
$t398 = __loadI328U($l4 + 2352);
$l28 = $t398;
$t399 = $l28;
if ($t399) { break 3; }
do {
$t400 = $l29;
if ($t400) { break 1; }
F2323::run($l0, ($l4 + 688) & 0xFFFFFFFF, $l47, $l33, ($l4 + 608) & 0xFFFFFFFF, $l31, ($l4 + 528) & 0xFFFFFFFF);
$l33 = (($l33 === 0)) ? $l33 : 0;
} while (false);
$l30 = __add64($l30, 1);
continue 1;
}
} while (false);
__storeI64($l4 + 1208, $l33);
do {
$t401 = __loadI328U($l4 + 2408);
$t402 = ($t401 < 2);
if ($t402) { break 1; }
F180::run(($l4 + 2408) & 0xFFFFFFFF);
} while (false);
do {
$t403 = ($l14 < 1);
if ($t403) { break 1; }
F64::run(($l4 + 1256) & 0xFFFFFFFF);
} while (false);
do {
$t404 = __loadI328U($l4 + 2464);
$t405 = ($t404 < 2);
if ($t405) { break 1; }
F180::run(($l4 + 2464) & 0xFFFFFFFF);
} while (false);
$t406 = ($l35 >= 1);
if ($t406) { break 3; }
break 4;
} while (false);
__storeI64($l4 + 1208, $l33);
F2324::run(($l4 + 104) & 0xFFFFFFFF, $l31, ($l4 + 2352) & 0xFFFFFFFF, ($l4 + 824) & 0xFFFFFFFF);
$t407 = __loadF64($l4 + 120);
$l38 = $t407;
$t408 = __loadF64($l4 + 112);
$l3 = $t408;
$t409 = __loadF64($l4 + 104);
$l36 = $t409;
F184::run(($l4 + 1848) & 0xFFFFFFFF, ($l4 + 2352) & 0xFFFFFFFF, 1245336);
F212::run(($l4 + 2856) & 0xFFFFFFFF, ($l4 + 2464) & 0xFFFFFFFF, ($l4 + 1848) & 0xFFFFFFFF);
do {
$t410 = __loadI328U($l4 + 1848);
$t411 = ($t410 < 2);
if ($t411) { break 1; }
F180::run(($l4 + 1848) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 2296) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, 56);
do {
do {
do {
do {
do {
do {
do {
$t412 = __ltu64(3, $l32);
if ($t412) { break 1; }
do {
do {
$t413 = ($l32 & 0xFFFFFFFF);
if ($t413 === 0) { break 2; } elseif ($t413 === 1) { break 3; } elseif ($t413 === 2) { break 3; } elseif ($t413 === 3) { break 1; } else { break 2; }
} while (false);
$t414 = F21::run($l19, 1058549, 6);
$t415 = $t414;
if ($t415) { break 2; }
break 3;
} while (false);
$t416 = F21::run($l19, 1054016, 3);
$t417 = ($t416 === 0);
if ($t417) { break 3; }
} while (false);
$t418 = F74::run(($l4 + 1200) & 0xFFFFFFFF, 24, 1799110705);
$l47 = $t418;
__storeF64($l47 + 16, $l38);
__storeF64($l47 + 8, $l3);
__storeF64($l47, $l36);
} while (false);
F184::run(($l4 + 1792) & 0xFFFFFFFF, ($l4 + 2352) & 0xFFFFFFFF, 1245792);
$t419 = F197::run(($l4 + 1792) & 0xFFFFFFFF, $l39);
$l37 = $t419;
do {
$t420 = __loadI328U($l4 + 1792);
$t421 = ($t420 < 2);
if ($t421) { break 1; }
F180::run(($l4 + 1792) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 1736) & 0xFFFFFFFF, ($l4 + 2352) & 0xFFFFFFFF, 1233448);
$t422 = F197::run(($l4 + 1736) & 0xFFFFFFFF, $l37 * (0.5));
$l37 = $t422;
do {
$t423 = __loadI328U($l4 + 1736);
$t424 = ($t423 < 2);
if ($t424) { break 1; }
F180::run(($l4 + 1736) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 1680) & 0xFFFFFFFF, ($l4 + 2352) & 0xFFFFFFFF, 1246056);
F249::run(($l4 + 64) & 0xFFFFFFFF, ($l4 + 1680) & 0xFFFFFFFF, ($l4 + 1256) & 0xFFFFFFFF);
$t425 = __loadI64($l4 + 80);
$l33 = $t425;
$t426 = __loadI64($l4 + 72);
$l34 = $t426;
$t427 = __loadI32($l4 + 68);
$l47 = $t427;
$t428 = __loadI32($l4 + 64);
$l40 = $t428;
do {
$t429 = __loadI328U($l4 + 1680);
$t430 = ($t429 < 2);
if ($t430) { break 1; }
F180::run(($l4 + 1680) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1160, $l33);
__storeI64($l4 + 1152, $l34);
__storeI32($l4 + 1148, $l47);
__storeI32($l4 + 1144, $l40);
F184::run(($l4 + 2856) & 0xFFFFFFFF, ($l4 + 2352) & 0xFFFFFFFF, 1244544);
do {
$t431 = ($l28 === 1);
if ($t431) { break 1; }
F180::run(($l4 + 2352) & 0xFFFFFFFF);
} while (false);
$l11 = ($l31) ? $l36 : $l3;
$l10 = ($l31) ? $l3 : $l36;
__copy($__bloodpdfEngineM, ($l4 + 1624) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, 56);
$t432 = F197::run(($l4 + 1624) & 0xFFFFFFFF, $l56);
$l44 = $t432;
do {
$t433 = __loadI328U($l4 + 1624);
$t434 = ($t433 < 2);
if ($t434) { break 1; }
F180::run(($l4 + 1624) & 0xFFFFFFFF);
} while (false);
F213::run(($l4 + 664) & 0xFFFFFFFF, $l10, $l11, $l37 + $l37, ($l4 + 1144) & 0xFFFFFFFF, $l44, ($l4 + 2296) & 0xFFFFFFFF, ($l4 + 528) & 0xFFFFFFFF);
do {
$t435 = ($l33 < 1);
if ($t435) { break 1; }
F64::run(($l4 + 1144) & 0xFFFFFFFF);
} while (false);
$t436 = __loadI328U($l4 + 2296);
$t437 = ($t436 < 2);
if ($t437) { break 3; }
break 2;
} while (false);
do {
$t438 = ($l28 === 1);
if ($t438) { break 1; }
F180::run(($l4 + 2352) & 0xFFFFFFFF);
} while (false);
F2325::run(($l4 + 88) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, $l36, $l46);
$t439 = __loadF64($l4 + 96);
$l37 = $t439;
$t440 = __loadF64($l4 + 88);
$l11 = $t440;
F184::run(($l4 + 2800) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1247112);
F184::run(($l4 + 2856) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1233304);
$t441 = F197::run(($l4 + 2856) & 0xFFFFFFFF, 0.9);
$l10 = $t441;
do {
$t442 = __loadI328U($l4 + 2856);
$t443 = ($t442 < 2);
if ($t443) { break 1; }
F180::run(($l4 + 2856) & 0xFFFFFFFF);
} while (false);
$t444 = F197::run(($l4 + 2800) & 0xFFFFFFFF, $l37 * $l10);
$l37 = $t444;
do {
$t445 = __loadI328U($l4 + 2800);
$t446 = ($t445 < 2);
if ($t446) { break 1; }
F180::run(($l4 + 2800) & 0xFFFFFFFF);
} while (false);
F184::run(($l4 + 2744) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1233232);
$t447 = F197::run(($l4 + 2744) & 0xFFFFFFFF, $l37);
$l10 = $t447;
do {
$t448 = __loadI328U($l4 + 2744);
$t449 = ($t448 < 2);
if ($t449) { break 1; }
F180::run(($l4 + 2744) & 0xFFFFFFFF);
} while (false);
$t450 = F199::run($l37, $l10);
$l37 = $t450;
F184::run(($l4 + 2688) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1234072);
$l10 = $l37 * (-0.5);
$t451 = F197::run(($l4 + 2688) & 0xFFFFFFFF, 0.0);
$l44 = $t451;
$l53 = \abs(($l3 - $l38));
do {
$t452 = __loadI328U($l4 + 2688);
$t453 = ($t452 < 2);
if ($t453) { break 1; }
F180::run(($l4 + 2688) & 0xFFFFFFFF);
} while (false);
$l11 = $l11 + $l10;
$t454 = F198::run($l53, $l44);
$l10 = $t454;
$l44 = (($l3 < $l38)) ? ($l38 - $l10) : $l38;
do {
do {
$t455 = ($l31 === 0);
if ($t455) { break 1; }
F2326::run($l0, $l44, $l11, $l10, $l37, ($l4 + 2296) & 0xFFFFFFFF, ($l4 + 528) & 0xFFFFFFFF);
break 2;
} while (false);
F2326::run($l0, $l11, $l44, $l37, $l10, ($l4 + 2296) & 0xFFFFFFFF, ($l4 + 528) & 0xFFFFFFFF);
} while (false);
$l37 = 0.0;
$t456 = __loadI328U($l4 + 2296);
$t457 = ($t456 < 2);
if ($t457) { break 3; }
} while (false);
F180::run(($l4 + 2296) & 0xFFFFFFFF);
} while (false);
$l40 = 0;
$t458 = ($l55 !== 3);
if ($t458) { break 2; }
} while (false);
$t459 = F21::run($l19, 1054016, 3);
$l40 = (int)(($t459 === 0));
} while (false);
F184::run(($l4 + 2856) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1233784);
F184::run(($l4 + 2800) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, 1246224);
$t460 = __loadI328U($l4 + 2800);
$l28 = $t460;
$t461 = __loadI328U($l4 + 2808);
$l47 = ((int)(($l28 === 1))) & $t461;
do {
$t462 = ($l28 < 2);
if ($t462) { break 1; }
F180::run(($l4 + 2800) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t463 = $l47;
if ($t463) { break 1; }
$t464 = __loadI328U($l4 + 2856);
$t465 = ($t464 < 2);
if ($t465) { break 3; }
break 2;
} while (false);
F184::run(($l4 + 2744) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1234312);
F195::run(($l4 + 2688) & 0xFFFFFFFF, ($l4 + 2744) & 0xFFFFFFFF, $l30);
do {
$t466 = __loadI328U($l4 + 2744);
$t467 = ($t466 < 2);
if ($t467) { break 1; }
F180::run(($l4 + 2744) & 0xFFFFFFFF);
} while (false);
F191::run(($l4 + 40) & 0xFFFFFFFF, ($l4 + 2688) & 0xFFFFFFFF, 1097345, 0, 0, 0);
$t468 = __loadI64($l4 + 56);
$l57 = $t468;
__storeI64($l4 + 1440, $l57);
$t469 = __loadI64($l4 + 48);
$l34 = $t469;
__storeI64($l4 + 1432, $l34);
$t470 = __loadI64($l4 + 40);
__storeI64($l4 + 1424, $t470);
$l33 = $l57;
do {
$t471 = __loadI328U($l4 + 2688);
$t472 = ($t471 < 2);
if ($t472) { break 1; }
F180::run(($l4 + 2688) & 0xFFFFFFFF);
$t473 = __loadI64($l4 + 1440);
$l33 = $t473;
$t474 = __loadI64($l4 + 1432);
$l34 = $t474;
} while (false);
do {
$t475 = (((($l33 < -6917529027641081856)) ? ((__shru64($l33, 56)) & 31) : $l34) !== 0);
if ($t475) { break 1; }
do {
$t476 = ($l57 < 1);
if ($t476) { break 1; }
F64::run(($l4 + 1424) & 0xFFFFFFFF);
} while (false);
$t477 = __loadI328U($l4 + 2856);
$t478 = ($t477 >= 2);
if ($t478) { break 2; }
break 3;
} while (false);
F184::run(($l4 + 2632) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, 1233880);
F191::run(($l4 + 16) & 0xFFFFFFFF, ($l4 + 2632) & 0xFFFFFFFF, 1053570, 0, 6, 0);
$t479 = __loadI64($l4 + 32);
$l33 = $t479;
$t480 = __loadI64($l4 + 24);
$l34 = $t480;
$t481 = __loadI32($l4 + 20);
$l47 = $t481;
$t482 = __loadI32($l4 + 16);
$l28 = $t482;
do {
$t483 = __loadI328U($l4 + 2632);
$t484 = ($t483 < 2);
if ($t484) { break 1; }
F180::run(($l4 + 2632) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1384, $l33);
__storeI64($l4 + 1376, $l34);
__storeI32($l4 + 1372, $l47);
__storeI32($l4 + 1368, $l28);
$l11 = (($l3 < $l38)) ? (-1.0) : (1.0);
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
$t485 = ($l40 === 0);
if ($t485) { break 1; }
F2325::run($l4, ($l4 + 608) & 0xFFFFFFFF, $l36, $l46);
$t486 = __loadF64($l4);
$l36 = $t486;
F184::run(($l4 + 2576) & 0xFFFFFFFF, ($l4 + 608) & 0xFFFFFFFF, 1234072);
$t487 = F197::run(($l4 + 2576) & 0xFFFFFFFF, 0.0);
$l37 = $t487;
$l10 = \abs(($l3 - $l38));
do {
$t488 = __loadI328U($l4 + 2576);
$t489 = ($t488 < 2);
if ($t489) { break 1; }
F180::run(($l4 + 2576) & 0xFFFFFFFF);
} while (false);
$l3 = 0.5;
$t490 = F198::run($l10, $l37);
$l37 = $t490;
$l47 = (int)(($l33 < -6917529027641081856));
$l34 = __add64((($l47) ? ((__shru64($l33, 56)) & 31) : $l34), -3);
$t491 = __ltu64(2, $l34);
if ($t491) { break 7; }
$t492 = ($l34 & 0xFFFFFFFF);
if ($t492 === 0) { break 2; } elseif ($t492 === 1) { break 7; } elseif ($t492 === 2) { break 3; } else { break 2; }
} while (false);
$l47 = 0;
$l40 = (int)(($l33 < -6917529027641081856));
$l34 = __add64((($l40) ? ((__shru64($l33, 56)) & 31) : $l34), -3);
$t493 = __ltu64(3, $l34);
if ($t493) { break 5; }
$t494 = ($l34 & 0xFFFFFFFF);
if ($t494 === 0) { break 3; } elseif ($t494 === 1) { break 5; } elseif ($t494 === 2) { break 5; } elseif ($t494 === 3) { break 4; } else { break 3; }
} while (false);
$t495 = F21::run(($l47) ? (($l4 + 1368) & 0xFFFFFFFF) : $l28, 1059339, 3);
$l3 = ($t495) ? (0.5) : (1.0);
break 5;
} while (false);
$t496 = F21::run(($l47) ? (($l4 + 1368) & 0xFFFFFFFF) : $l28, 1050812, 5);
$t497 = $t496;
if ($t497) { break 4; }
$l3 = 0.0;
$t498 = ($l33 < 1);
if ($t498) { break 6; }
break 5;
} while (false);
$t499 = F21::run(($l40) ? (($l4 + 1368) & 0xFFFFFFFF) : $l28, 1059339, 3);
$l47 = (int)(($t499 === 0));
break 2;
} while (false);
$t500 = F21::run(($l40) ? (($l4 + 1368) & 0xFFFFFFFF) : $l28, 1053570, 6);
$t501 = $t500;
if ($t501) { break 1; }
$t502 = ($l33 < 1);
if ($t502) { break 5; }
F64::run(($l4 + 1368) & 0xFFFFFFFF);
break 5;
} while (false);
do {
$t503 = ($l33 < 1);
if ($t503) { break 1; }
F64::run(($l4 + 1368) & 0xFFFFFFFF);
} while (false);
$l3 = $l3 + ($l37 * (($l47) ? $l11 : (-$l11)));
break 4;
} while (false);
$t504 = ($l33 < 1);
if ($t504) { break 2; }
} while (false);
F64::run(($l4 + 1368) & 0xFFFFFFFF);
} while (false);
$l3 = $l38 + (($l11 * $l37) * $l3);
} while (false);
do {
$t505 = $l31;
if ($t505) { break 1; }
__storeI328($l4 + 2520, 0);
F2204::run(($l4 + 664) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, ($l4 + 1424) & 0xFFFFFFFF, $l36, $l3, 0.0, $l11, ($l4 + 2520) & 0xFFFFFFFF, ($l4 + 528) & 0xFFFFFFFF);
do {
$t506 = __loadI64($l4 + 1440);
$t507 = ($t506 < 1);
if ($t507) { break 1; }
F64::run(($l4 + 1424) & 0xFFFFFFFF);
} while (false);
$t508 = __loadI328U($l4 + 2856);
$t509 = ($t508 >= 2);
if ($t509) { break 2; }
break 3;
} while (false);
__storeI328($l4 + 2520, 0);
F2204::run(($l4 + 664) & 0xFFFFFFFF, ($l4 + 2856) & 0xFFFFFFFF, ($l4 + 1424) & 0xFFFFFFFF, $l3, $l36, $l11, 0.0, ($l4 + 2520) & 0xFFFFFFFF, ($l4 + 528) & 0xFFFFFFFF);
do {
$t510 = __loadI64($l4 + 1440);
$t511 = ($t510 < 1);
if ($t511) { break 1; }
F64::run(($l4 + 1424) & 0xFFFFFFFF);
} while (false);
$t512 = __loadI328U($l4 + 2856);
$t513 = ($t512 <= 1);
if ($t513) { break 2; }
} while (false);
F180::run(($l4 + 2856) & 0xFFFFFFFF);
} while (false);
$l30 = __add64($l30, 1);
$t514 = __loadI64($l0 + 8);
$t515 = __loadI64($l4 + 696);
$t516 = __loadI64($l4 + 672);
$l57 = $t516;
$t517 = __ltu64((__add64((__add64($t514, $t515)), $l57)), 16777217);
if ($t517) { continue 1; }
break;
}
do {
$t518 = __loadI328U($l4 + 2408);
$t519 = ($t518 < 2);
if ($t519) { break 1; }
F180::run(($l4 + 2408) & 0xFFFFFFFF);
} while (false);
do {
$t520 = ($l14 < 1);
if ($t520) { break 1; }
F64::run(($l4 + 1256) & 0xFFFFFFFF);
} while (false);
do {
$t521 = __loadI328U($l4 + 2464);
$t522 = ($t521 < 2);
if ($t522) { break 1; }
F180::run(($l4 + 2464) & 0xFFFFFFFF);
} while (false);
$t523 = ($l35 < 1);
if ($t523) { break 2; }
} while (false);
F64::run(($l4 + 1312) & 0xFFFFFFFF);
} while (false);
$t524 = __loadI32($l4 + 1200);
$l28 = $t524;
$t525 = __loadI64($l4 + 1208);
F2323::run($l0, ($l4 + 688) & 0xFFFFFFFF, $l28, $t525, ($l4 + 608) & 0xFFFFFFFF, $l31, ($l4 + 528) & 0xFFFFFFFF);
do {
$t526 = __loadI64($l4 + 1216);
$t527 = ($t526 === 0);
if ($t527) { break 1; }
F85::run($l28);
} while (false);
do {
$t528 = ($l21 < 1);
if ($t528) { break 1; }
F64::run(($l4 + 528) & 0xFFFFFFFF);
} while (false);
do {
$t529 = __loadI328U($l4 + 608);
$t530 = ($t529 < 2);
if ($t530) { break 1; }
F180::run(($l4 + 608) & 0xFFFFFFFF);
} while (false);
$l48 = __add64($l48, 1);
$t531 = __loadI64($l0 + 8);
$t532 = __loadI64($l4 + 696);
$l30 = $t532;
$t533 = !__ltu64(16777216, (__add64((__add64($t531, $l30)), $l57)));
if ($t533) { continue 1; }
break;
}
$t534 = __loadI328U($l4 + 712);
$t535 = ($t534 < 2);
if ($t535) { break 2; }
} while (false);
F180::run(($l4 + 712) & 0xFFFFFFFF);
} while (false);
$t536 = __loadI32($l4 + 688);
$l28 = $t536;
F214::run($l0, (($l30 === 0)) ? 1298624 : $l28, $l30);
do {
$t537 = __loadI64($l4 + 704);
$t538 = ($t537 === 0);
if ($t538) { break 1; }
F85::run($l28);
} while (false);
$t539 = __loadI32($l4 + 664);
$l28 = $t539;
F214::run($l0, (($l57 === 0)) ? 1298624 : $l28, $l57);
do {
$t540 = __loadI64($l4 + 680);
$t541 = ($t540 === 0);
if ($t541) { break 1; }
F85::run($l28);
} while (false);
F2320::run($l0, ($l4 + 824) & 0xFFFFFFFF, ($l4 + 768) & 0xFFFFFFFF, 0);
do {
$t542 = __loadI328U($l4 + 768);
$t543 = ($t542 < 2);
if ($t543) { break 1; }
F180::run(($l4 + 768) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 2912) & 0xFFFFFFFF;
}
}
