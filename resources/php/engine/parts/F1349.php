<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1349 {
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
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0.0;
$l43 = 0.0;
$l44 = 0.0;
$l45 = 0.0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0.0;
$l50 = 0.0;
$l51 = 0.0;
$l52 = 0.0;
$l53 = 0;
$l54 = 0.0;
$l55 = 0.0;
$l56 = 0.0;
$l57 = 0.0;
$l58 = 0.0;
$l59 = 0;
$l4 = ($__bloodpdfEngineG0 - 5152) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (($l4 + 3248) & 0xFFFFFFFF) | 1;
$l6 = (($l4 + 4960) & 0xFFFFFFFF);
$l7 = (($l4 + 4984) & 0xFFFFFFFF);
$l8 = (($l4 + 5008) & 0xFFFFFFFF);
$l9 = (($l4 + 5032) & 0xFFFFFFFF);
$l10 = (($l4 + 5056) & 0xFFFFFFFF);
$l11 = (($l4 + 5080) & 0xFFFFFFFF);
$l12 = (($l4 + 5104) & 0xFFFFFFFF);
$l13 = (($l4 + 5128) & 0xFFFFFFFF);
$l14 = (($l4 + 3328) & 0xFFFFFFFF);
$l15 = (($l4 + 3352) & 0xFFFFFFFF);
$l16 = (($l4 + 3544) & 0xFFFFFFFF);
$l17 = (($l4 + 3568) & 0xFFFFFFFF);
$l18 = (($l4 + 3592) & 0xFFFFFFFF);
$l19 = (($l4 + 3616) & 0xFFFFFFFF);
$l20 = (($l4 + 3640) & 0xFFFFFFFF);
$l21 = (($l4 + 3664) & 0xFFFFFFFF);
$l22 = (($l4 + 3688) & 0xFFFFFFFF);
$l23 = (($l4 + 3712) & 0xFFFFFFFF);
$l24 = (($l4 + 3736) & 0xFFFFFFFF);
$l25 = (($l4 + 3760) & 0xFFFFFFFF);
$l26 = (($l4 + 3376) & 0xFFFFFFFF);
$l27 = (($l4 + 3400) & 0xFFFFFFFF);
$l28 = (($l4 + 3424) & 0xFFFFFFFF);
$l29 = (($l4 + 3448) & 0xFFFFFFFF);
$l30 = (($l4 + 3472) & 0xFFFFFFFF);
$l31 = (($l4 + 3496) & 0xFFFFFFFF);
$l32 = (($l4 + 3520) & 0xFFFFFFFF);
$l33 = $l3 & 1;
$l34 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = F313::run($l2);
$l35 = $t0;
do {
do {
$t1 = __ltu64(4095, $l34);
if ($t1) { break 1; }
$t2 = !__ltu64($l34, $l35);
if ($t2) { break 1; }
F305::run(($l4 + 3272) & 0xFFFFFFFF, $l2, $l34);
__storeI64($l4 + 2832, 0);
__storeI64($l4 + 2824, 7);
__storeI32($l4 + 2820, 0);
__storeI32($l4 + 2816, 263113);
F297::run(($l4 + 2760) & 0xFFFFFFFF, ($l4 + 3272) & 0xFFFFFFFF, ($l4 + 2816) & 0xFFFFFFFF);
$t3 = __loadI328U($l4 + 2760);
$l3 = $t3;
$t4 = __loadI328U($l4 + 2768);
$l36 = ((int)(($l3 !== 1))) | $t4;
do {
$t5 = ($l3 < 2);
if ($t5) { break 1; }
F292::run(($l4 + 2760) & 0xFFFFFFFF);
} while (false);
$l34 = __add64($l34, 1);
do {
do {
$t6 = (($l36 & 1) === 0);
if ($t6) { break 1; }
__storeI64($l4 + 2752, 0);
__storeI64($l4 + 2744, 6);
__storeI32($l4 + 2740, 0);
__storeI32($l4 + 2736, 270357);
F297::run(($l4 + 2680) & 0xFFFFFFFF, ($l4 + 3272) & 0xFFFFFFFF, ($l4 + 2736) & 0xFFFFFFFF);
$t7 = __loadI328U($l4 + 2680);
$l3 = $t7;
$t8 = __loadI328U($l4 + 2688);
$l36 = ((int)(($l3 === 1))) & $t8;
do {
$t9 = ($l3 < 2);
if ($t9) { break 1; }
F292::run(($l4 + 2680) & 0xFFFFFFFF);
} while (false);
$t10 = ($l33 === $l36);
if ($t10) { break 2; }
} while (false);
$t11 = __loadI328U($l4 + 3272);
$t12 = ($t11 < 2);
if ($t12) { continue 4; }
break 3;
} while (false);
__storeI64($l4 + 2672, 0);
__storeI64($l4 + 2664, 4);
__storeI32($l4 + 2660, 0);
__storeI32($l4 + 2656, 270504);
F297::run(($l4 + 2600) & 0xFFFFFFFF, ($l4 + 3272) & 0xFFFFFFFF, ($l4 + 2656) & 0xFFFFFFFF);
F314::run(($l4 + 1400) & 0xFFFFFFFF, ($l4 + 2600) & 0xFFFFFFFF, 270585, 0, 4, 0);
$t13 = __loadI64($l4 + 1416);
$l35 = $t13;
$t14 = __loadI64($l4 + 1408);
$l37 = $t14;
$t15 = __loadI32($l4 + 1404);
$l36 = $t15;
$t16 = __loadI32($l4 + 1400);
$l3 = $t16;
do {
$t17 = __loadI328U($l4 + 2600);
$t18 = ($t17 < 2);
if ($t18) { break 1; }
F292::run(($l4 + 2600) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3264, $l35);
__storeI64($l4 + 3256, $l37);
__storeI32($l4 + 3252, $l36);
__storeI32($l4 + 3248, $l3);
__storeI64($l4 + 2592, 0);
__storeI64($l4 + 2584, 2);
__storeI32($l4 + 2580, 0);
__storeI32($l4 + 2576, 301195);
F297::run(($l4 + 2520) & 0xFFFFFFFF, ($l4 + 3272) & 0xFFFFFFFF, ($l4 + 2576) & 0xFFFFFFFF);
$t19 = F302::run(($l4 + 2520) & 0xFFFFFFFF, 0.0);
$l38 = $t19;
do {
$t20 = __loadI328U($l4 + 2520);
$t21 = ($t20 < 2);
if ($t21) { break 1; }
F292::run(($l4 + 2520) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2512, 0);
__storeI64($l4 + 2504, 2);
__storeI32($l4 + 2500, 0);
__storeI32($l4 + 2496, 301192);
$t22 = __loadF64($l1 + 16);
$l39 = $t22;
$t23 = __loadF64($l1);
$l40 = $t23;
F297::run(($l4 + 2440) & 0xFFFFFFFF, ($l4 + 3272) & 0xFFFFFFFF, ($l4 + 2496) & 0xFFFFFFFF);
$t24 = F302::run(($l4 + 2440) & 0xFFFFFFFF, 0.0);
$l41 = $t24;
do {
$t25 = __loadI328U($l4 + 2440);
$t26 = ($t25 < 2);
if ($t26) { break 1; }
F292::run(($l4 + 2440) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2432, 0);
__storeI64($l4 + 2424, 2);
__storeI32($l4 + 2420, 0);
__storeI32($l4 + 2416, 301096);
$t27 = __loadF64($l1 + 24);
$l42 = $t27;
$t28 = __loadF64($l1 + 8);
$l43 = $t28;
F297::run(($l4 + 2360) & 0xFFFFFFFF, ($l4 + 3272) & 0xFFFFFFFF, ($l4 + 2416) & 0xFFFFFFFF);
$t29 = F302::run(($l4 + 2360) & 0xFFFFFFFF, 1.0);
$l44 = $t29;
do {
$t30 = __loadI328U($l4 + 2360);
$t31 = ($t30 < 2);
if ($t31) { break 1; }
F292::run(($l4 + 2360) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2352, 0);
__storeI64($l4 + 2344, 2);
__storeI32($l4 + 2340, 0);
__storeI32($l4 + 2336, 301093);
F297::run(($l4 + 2280) & 0xFFFFFFFF, ($l4 + 3272) & 0xFFFFFFFF, ($l4 + 2336) & 0xFFFFFFFF);
$t32 = F302::run(($l4 + 2280) & 0xFFFFFFFF, 1.0);
$l45 = $t32;
do {
$t33 = __loadI328U($l4 + 2280);
$t34 = ($t33 < 2);
if ($t34) { break 1; }
F292::run(($l4 + 2280) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2272, 0);
__storeI64($l4 + 2264, 6);
__storeI32($l4 + 2260, 0);
__storeI32($l4 + 2256, 271178);
F297::run(($l4 + 2200) & 0xFFFFFFFF, ($l4 + 3272) & 0xFFFFFFFF, ($l4 + 2256) & 0xFFFFFFFF);
F314::run(($l4 + 1376) & 0xFFFFFFFF, ($l4 + 2200) & 0xFFFFFFFF, 300973, 0, 7, 0);
$t35 = __loadI64($l4 + 1392);
$l46 = $t35;
$t36 = __loadI64($l4 + 1384);
$l47 = $t36;
$t37 = __loadI32($l4 + 1380);
$l36 = $t37;
$t38 = __loadI32($l4 + 1376);
$l48 = $t38;
do {
$t39 = __loadI328U($l4 + 2200);
$t40 = ($t39 < 2);
if ($t40) { break 1; }
F292::run(($l4 + 2200) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2192, $l46);
__storeI64($l4 + 2184, $l47);
__storeI32($l4 + 2180, $l36);
__storeI32($l4 + 2176, $l48);
F299::run(($l4 + 1352) & 0xFFFFFFFF, ($l4 + 2176) & 0xFFFFFFFF);
$t41 = __loadI64($l4 + 1368);
$l46 = $t41;
$t42 = __loadI64($l4 + 1360);
$l47 = $t42;
$t43 = __loadI32($l4 + 1356);
$l36 = $t43;
$t44 = __loadI32($l4 + 1352);
$l48 = $t44;
do {
$t45 = __loadI64($l4 + 2192);
$t46 = ($t45 < 1);
if ($t46) { break 1; }
F61::run(($l4 + 2176) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3240, $l46);
__storeI64($l4 + 3232, $l47);
__storeI32($l4 + 3228, $l36);
__storeI32($l4 + 3224, $l48);
__storeI64($l4 + 2168, 0);
__storeI64($l4 + 2160, 11);
__storeI32($l4 + 2156, 0);
__storeI32($l4 + 2152, 269141);
F297::run(($l4 + 2096) & 0xFFFFFFFF, ($l4 + 3272) & 0xFFFFFFFF, ($l4 + 2152) & 0xFFFFFFFF);
$t47 = F302::run(($l4 + 2096) & 0xFFFFFFFF, 2.0);
$l49 = $t47;
do {
$t48 = __loadI328U($l4 + 2096);
$t49 = ($t48 < 2);
if ($t49) { break 1; }
F292::run(($l4 + 2096) & 0xFFFFFFFF);
} while (false);
F303::run(($l4 + 1328) & 0xFFFFFFFF, $l49);
$t50 = __loadI64($l4 + 1344);
$l46 = $t50;
__storeI64($l4 + 3216, $l46);
$t51 = __loadI64($l4 + 1336);
__storeI64($l4 + 3208, $t51);
$t52 = __loadI64($l4 + 1328);
__storeI64($l4 + 3200, $t52);
do {
do {
do {
do {
do {
do {
$l36 = (int)(($l35 < -6917529027641081856));
$l37 = __add64((($l36) ? ((__shru64($l35, 56)) & 31) : $l37), -3);
$t53 = __ltu64(2, $l37);
if ($t53) { break 1; }
$l49 = $l40 + ($l38 * $l39);
$l38 = $l43 + (((1.0) - $l41) * $l42);
$l41 = $l40 + ($l39 * $l44);
$l44 = $l43 + ($l42 * ((1.0) - $l45));
$l48 = ($l36) ? (($l4 + 3248) & 0xFFFFFFFF) : $l3;
do {
do {
do {
do {
do {
$t54 = ($l37 & 0xFFFFFFFF);
if ($t54 === 0) { break 2; } elseif ($t54 === 1) { break 5; } elseif ($t54 === 2) { break 1; } else { break 2; }
} while (false);
$t55 = __loadI6432U((($l36) ? $l5 : (($l3 + 1) & 0xFFFFFFFF)));
$t56 = __loadI6432U($l48);
$l37 = ($t55 << (32 & 63)) | $t56;
$t57 = ($l37 === 7810757299196289388);
if ($t57) { break 7; }
$t58 = ($l37 !== 8389759083152502640);
if ($t58) { break 5; }
__storeI64($l4 + 1808, 0);
__storeI64($l4 + 1800, 4);
__storeI32($l4 + 1796, 0);
__storeI32($l4 + 1792, 268297);
F297::run(($l4 + 1736) & 0xFFFFFFFF, ($l4 + 3272) & 0xFFFFFFFF, ($l4 + 1792) & 0xFFFFFFFF);
F314::run(($l4 + 1304) & 0xFFFFFFFF, ($l4 + 1736) & 0xFFFFFFFF, 269585, 0, 7, 0);
$t59 = __loadI64($l4 + 1320);
$l37 = $t59;
$t60 = __loadI64($l4 + 1312);
$l46 = $t60;
$t61 = __loadI32($l4 + 1308);
$l3 = $t61;
$t62 = __loadI32($l4 + 1304);
$l36 = $t62;
do {
$t63 = __loadI328U($l4 + 1736);
$t64 = ($t63 < 2);
if ($t64) { break 1; }
F292::run(($l4 + 1736) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1728, $l37);
__storeI64($l4 + 1720, $l46);
__storeI32($l4 + 1716, $l3);
__storeI32($l4 + 1712, $l36);
F299::run(($l4 + 1280) & 0xFFFFFFFF, ($l4 + 1712) & 0xFFFFFFFF);
$t65 = __loadI64($l4 + 1296);
$l37 = $t65;
$t66 = __loadI64($l4 + 1288);
$l46 = $t66;
$t67 = __loadI32($l4 + 1284);
$l3 = $t67;
$t68 = __loadI32($l4 + 1280);
$l36 = $t68;
do {
$t69 = __loadI64($l4 + 1728);
$t70 = ($t69 < 1);
if ($t70) { break 1; }
F61::run(($l4 + 1712) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3000, $l37);
__storeI64($l4 + 2992, $l46);
__storeI32($l4 + 2988, $l3);
__storeI32($l4 + 2984, $l36);
__storeI64($l4 + 1704, 0);
__storeI64($l4 + 1696, 6);
__storeI32($l4 + 1692, 0);
__storeI32($l4 + 1688, 265244);
F297::run(($l4 + 1632) & 0xFFFFFFFF, ($l4 + 3272) & 0xFFFFFFFF, ($l4 + 1688) & 0xFFFFFFFF);
$t71 = F302::run(($l4 + 1632) & 0xFFFFFFFF, 10.0);
$l45 = $t71;
do {
$t72 = __loadI328U($l4 + 1632);
$t73 = ($t72 < 2);
if ($t73) { break 1; }
F292::run(($l4 + 1632) & 0xFFFFFFFF);
} while (false);
F303::run(($l4 + 1256) & 0xFFFFFFFF, $l45);
$t74 = __loadI64($l4 + 1272);
__storeI64($l4 + 2976, $t74);
$t75 = __loadI64($l4 + 1264);
__storeI64($l4 + 2968, $t75);
$t76 = __loadI64($l4 + 1256);
__storeI64($l4 + 2960, $t76);
F303::run(($l4 + 1232) & 0xFFFFFFFF, ($l49 + $l41) * (0.5));
$t77 = __loadI64($l4 + 1248);
__storeI64($l4 + 2952, $t77);
$t78 = __loadI64($l4 + 1240);
__storeI64($l4 + 2944, $t78);
$t79 = __loadI64($l4 + 1232);
__storeI64($l4 + 2936, $t79);
F303::run(($l4 + 1208) & 0xFFFFFFFF, ($l38 + $l44) * (0.5));
__storeI64($l4 + 1624, 0);
__storeI64($l4 + 1616, 8);
__storeI32($l4 + 1612, 0);
__storeI32($l4 + 1608, 267256);
$t80 = __loadI64($l4 + 1224);
__storeI64($l4 + 2928, $t80);
$t81 = __loadI64($l4 + 1216);
__storeI64($l4 + 2920, $t81);
$t82 = __loadI64($l4 + 1208);
__storeI64($l4 + 2912, $t82);
F297::run(($l4 + 1552) & 0xFFFFFFFF, ($l4 + 3272) & 0xFFFFFFFF, ($l4 + 1608) & 0xFFFFFFFF);
$t83 = F302::run(($l4 + 1552) & 0xFFFFFFFF, 0.0);
$l45 = $t83;
do {
$t84 = __loadI328U($l4 + 1552);
$t85 = ($t84 < 2);
if ($t85) { break 1; }
F292::run(($l4 + 1552) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2904, 0);
__storeI64($l4 + 2896, 12);
__storeI32($l4 + 2892, 0);
__storeI32($l4 + 2888, 303047);
F300::run(($l4 + 2936) & 0xFFFFFFFF, ($l4 + 2888) & 0xFFFFFFFF);
$t86 = __loadI64($l4 + 2896);
$l37 = $t86;
$t87 = __loadI64($l4 + 2904);
$l46 = $t87;
$t88 = ($l46 < 1);
if ($t88) { break 2; }
$l47 = __add64($l37, 6);
$t89 = __ltu64($l46, $l47);
if ($t89) { break 2; }
$t90 = __loadI32($l4 + 2888);
$l3 = ($t90 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t91 = __loadI32(0 + 303000);
__storeI32($l3, $t91);
$t92 = __loadI3216U(0 + 303004);
__storeI3216($l3 + 4, $t92);
__storeI64($l4 + 2896, $l47);
break 3;
} while (false);
$t93 = __loadI648U((($l36) ? $l5 : (($l3 + 1) & 0xFFFFFFFF)));
$t94 = __loadI648U($l48);
$t95 = __loadI648U((($l48 + 2) & 0xFFFFFFFF));
$t96 = (((($t93 << (8 & 63)) | $t94) | ($t95 << (16 & 63))) !== 7892834);
if ($t96) { break 4; }
__storeI64($l4 + 1992, 0);
__storeI64($l4 + 1984, 4);
__storeI32($l4 + 1980, 0);
__storeI32($l4 + 1976, 268297);
F297::run(($l4 + 1920) & 0xFFFFFFFF, ($l4 + 3272) & 0xFFFFFFFF, ($l4 + 1976) & 0xFFFFFFFF);
F314::run(($l4 + 800) & 0xFFFFFFFF, ($l4 + 1920) & 0xFFFFFFFF, 270540, 0, 4, 0);
$t97 = __loadI64($l4 + 816);
$l37 = $t97;
$t98 = __loadI64($l4 + 808);
$l46 = $t98;
$t99 = __loadI32($l4 + 804);
$l3 = $t99;
$t100 = __loadI32($l4 + 800);
$l36 = $t100;
do {
$t101 = __loadI328U($l4 + 1920);
$t102 = ($t101 < 2);
if ($t102) { break 1; }
F292::run(($l4 + 1920) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1912, $l37);
__storeI64($l4 + 1904, $l46);
__storeI32($l4 + 1900, $l3);
__storeI32($l4 + 1896, $l36);
F299::run(($l4 + 776) & 0xFFFFFFFF, ($l4 + 1896) & 0xFFFFFFFF);
$t103 = __loadI64($l4 + 792);
$l37 = $t103;
$t104 = __loadI64($l4 + 784);
$l46 = $t104;
$t105 = __loadI32($l4 + 780);
$l3 = $t105;
$t106 = __loadI32($l4 + 776);
$l36 = $t106;
do {
$t107 = __loadI64($l4 + 1912);
$t108 = ($t107 < 1);
if ($t108) { break 1; }
F61::run(($l4 + 1896) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3168, $l37);
__storeI64($l4 + 3160, $l46);
__storeI32($l4 + 3156, $l3);
__storeI32($l4 + 3152, $l36);
$t109 = F54::run($l49, $l41);
F303::run(($l4 + 752) & 0xFFFFFFFF, $t109);
$t110 = __loadI64($l4 + 768);
__storeI64($l4 + 3144, $t110);
$t111 = __loadI64($l4 + 760);
__storeI64($l4 + 3136, $t111);
$t112 = __loadI64($l4 + 752);
__storeI64($l4 + 3128, $t112);
$t113 = F54::run($l38, $l44);
F303::run(($l4 + 728) & 0xFFFFFFFF, $t113);
$t114 = __loadI64($l4 + 744);
__storeI64($l4 + 3120, $t114);
$t115 = __loadI64($l4 + 736);
__storeI64($l4 + 3112, $t115);
$t116 = __loadI64($l4 + 728);
__storeI64($l4 + 3104, $t116);
F303::run(($l4 + 704) & 0xFFFFFFFF, \abs(($l41 - $l49)));
$t117 = __loadI64($l4 + 720);
__storeI64($l4 + 3096, $t117);
$t118 = __loadI64($l4 + 712);
__storeI64($l4 + 3088, $t118);
$t119 = __loadI64($l4 + 704);
__storeI64($l4 + 3080, $t119);
F303::run(($l4 + 680) & 0xFFFFFFFF, \abs(($l44 - $l38)));
__storeI64($l4 + 1888, 0);
__storeI64($l4 + 1880, 12);
__storeI32($l4 + 1876, 0);
__storeI32($l4 + 1872, 265251);
$t120 = __loadI64($l4 + 696);
__storeI64($l4 + 3072, $t120);
$t121 = __loadI64($l4 + 688);
__storeI64($l4 + 3064, $t121);
$t122 = __loadI64($l4 + 680);
__storeI64($l4 + 3056, $t122);
F297::run(($l4 + 1816) & 0xFFFFFFFF, ($l4 + 3272) & 0xFFFFFFFF, ($l4 + 1872) & 0xFFFFFFFF);
$t123 = F302::run(($l4 + 1816) & 0xFFFFFFFF, 0.0);
$l45 = $t123;
do {
$t124 = __loadI328U($l4 + 1816);
$t125 = ($t124 < 2);
if ($t125) { break 1; }
F292::run(($l4 + 1816) & 0xFFFFFFFF);
} while (false);
F303::run(($l4 + 656) & 0xFFFFFFFF, $l45);
__storeI64($l4 + 3024, 0);
__storeI64($l4 + 3016, 9);
__storeI32($l4 + 3012, 0);
__storeI32($l4 + 3008, 303111);
$t126 = __loadI64($l4 + 672);
__storeI64($l4 + 3048, $t126);
$t127 = __loadI64($l4 + 664);
__storeI64($l4 + 3040, $t127);
$t128 = __loadI64($l4 + 656);
__storeI64($l4 + 3032, $t128);
F300::run(($l4 + 3128) & 0xFFFFFFFF, ($l4 + 3008) & 0xFFFFFFFF);
do {
$t129 = __loadI64($l4 + 3144);
$t130 = ($t129 < 1);
if ($t130) { break 1; }
F61::run(($l4 + 3128) & 0xFFFFFFFF);
} while (false);
$t131 = __loadI64($l4 + 3016);
$l37 = $t131;
do {
do {
$t132 = __loadI64($l4 + 3024);
$l46 = $t132;
$t133 = ($l46 < 1);
if ($t133) { break 1; }
$l47 = __add64($l37, 5);
$t134 = __ltu64($l46, $l47);
if ($t134) { break 1; }
$t135 = __loadI32($l4 + 3008);
$l3 = ($t135 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t136 = __loadI328U(0 + 303031);
__storeI328($l3 + 4, $t136);
$t137 = __loadI32(0 + 303027);
__storeI32($l3, $t137);
__storeI64($l4 + 3016, $l47);
break 2;
} while (false);
__storeI64($l4 + 3680, $l46);
__storeI64($l4 + 3672, $l37);
$t138 = __loadI64($l4 + 3008);
__storeI64($l4 + 3664, $t138);
F301::run(($l4 + 632) & 0xFFFFFFFF, $l21, 303027, 5, 850124173);
$t139 = __loadI64($l4 + 648);
__storeI64($l4 + 3024, $t139);
$t140 = __loadI64($l4 + 640);
__storeI64($l4 + 3016, $t140);
$t141 = __loadI64($l4 + 632);
__storeI64($l4 + 3008, $t141);
} while (false);
F300::run(($l4 + 3104) & 0xFFFFFFFF, ($l4 + 3008) & 0xFFFFFFFF);
do {
$t142 = __loadI64($l4 + 3120);
$t143 = ($t142 < 1);
if ($t143) { break 1; }
F61::run(($l4 + 3104) & 0xFFFFFFFF);
} while (false);
$t144 = __loadI64($l4 + 3016);
$l37 = $t144;
do {
do {
$t145 = __loadI64($l4 + 3024);
$l46 = $t145;
$t146 = ($l46 < 1);
if ($t146) { break 1; }
$l47 = __add64($l37, 9);
$t147 = __ltu64($l46, $l47);
if ($t147) { break 1; }
$t148 = __loadI32($l4 + 3008);
$l3 = ($t148 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t149 = __loadI328U(0 + 303458);
__storeI328($l3 + 8, $t149);
$t150 = __loadI64(0 + 303450);
__storeI64($l3, $t150);
__storeI64($l4 + 3016, $l47);
break 2;
} while (false);
__storeI64($l4 + 3656, $l46);
__storeI64($l4 + 3648, $l37);
$t151 = __loadI64($l4 + 3008);
__storeI64($l4 + 3640, $t151);
F301::run(($l4 + 608) & 0xFFFFFFFF, $l20, 303450, 9, 850124173);
$t152 = __loadI64($l4 + 624);
__storeI64($l4 + 3024, $t152);
$t153 = __loadI64($l4 + 616);
__storeI64($l4 + 3016, $t153);
$t154 = __loadI64($l4 + 608);
__storeI64($l4 + 3008, $t154);
} while (false);
F300::run(($l4 + 3080) & 0xFFFFFFFF, ($l4 + 3008) & 0xFFFFFFFF);
do {
$t155 = __loadI64($l4 + 3096);
$t156 = ($t155 < 1);
if ($t156) { break 1; }
F61::run(($l4 + 3080) & 0xFFFFFFFF);
} while (false);
$t157 = __loadI64($l4 + 3016);
$l37 = $t157;
do {
do {
$t158 = __loadI64($l4 + 3024);
$l46 = $t158;
$t159 = ($l46 < 1);
if ($t159) { break 1; }
$l47 = __add64($l37, 10);
$t160 = __ltu64($l46, $l47);
if ($t160) { break 1; }
$t161 = __loadI32($l4 + 3008);
$l3 = ($t161 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t162 = __loadI3216U(0 + 303145);
__storeI3216($l3 + 8, $t162);
$t163 = __loadI64(0 + 303137);
__storeI64($l3, $t163);
__storeI64($l4 + 3016, $l47);
break 2;
} while (false);
__storeI64($l4 + 3632, $l46);
__storeI64($l4 + 3624, $l37);
$t164 = __loadI64($l4 + 3008);
__storeI64($l4 + 3616, $t164);
F301::run(($l4 + 584) & 0xFFFFFFFF, $l19, 303137, 10, 850124173);
$t165 = __loadI64($l4 + 600);
__storeI64($l4 + 3024, $t165);
$t166 = __loadI64($l4 + 592);
__storeI64($l4 + 3016, $t166);
$t167 = __loadI64($l4 + 584);
__storeI64($l4 + 3008, $t167);
} while (false);
F300::run(($l4 + 3056) & 0xFFFFFFFF, ($l4 + 3008) & 0xFFFFFFFF);
do {
$t168 = __loadI64($l4 + 3072);
$t169 = ($t168 < 1);
if ($t169) { break 1; }
F61::run(($l4 + 3056) & 0xFFFFFFFF);
} while (false);
$t170 = __loadI64($l4 + 3016);
$l37 = $t170;
do {
do {
$t171 = __loadI64($l4 + 3024);
$l46 = $t171;
$t172 = ($l46 < 1);
if ($t172) { break 1; }
$l47 = __add64($l37, 6);
$t173 = __ltu64($l46, $l47);
if ($t173) { break 1; }
$t174 = __loadI32($l4 + 3008);
$l3 = ($t174 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t175 = __loadI3216U(0 + 303037);
__storeI3216($l3 + 4, $t175);
$t176 = __loadI32(0 + 303033);
__storeI32($l3, $t176);
__storeI64($l4 + 3016, $l47);
break 2;
} while (false);
__storeI64($l4 + 3608, $l46);
__storeI64($l4 + 3600, $l37);
$t177 = __loadI64($l4 + 3008);
__storeI64($l4 + 3592, $t177);
F301::run(($l4 + 560) & 0xFFFFFFFF, $l18, 303033, 6, 850124173);
$t178 = __loadI64($l4 + 576);
__storeI64($l4 + 3024, $t178);
$t179 = __loadI64($l4 + 568);
__storeI64($l4 + 3016, $t179);
$t180 = __loadI64($l4 + 560);
__storeI64($l4 + 3008, $t180);
} while (false);
F300::run(($l4 + 3032) & 0xFFFFFFFF, ($l4 + 3008) & 0xFFFFFFFF);
do {
$t181 = __loadI64($l4 + 3048);
$t182 = ($t181 < 1);
if ($t182) { break 1; }
F61::run(($l4 + 3032) & 0xFFFFFFFF);
} while (false);
$t183 = __loadI64($l4 + 3016);
$l37 = $t183;
do {
do {
$t184 = __loadI64($l4 + 3024);
$l46 = $t184;
$t185 = ($l46 < 1);
if ($t185) { break 1; }
$l47 = __add64($l37, 8);
$t186 = __ltu64($l46, $l47);
if ($t186) { break 1; }
$t187 = __loadI32($l4 + 3008);
__storeI64((($t187 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF), 2467247383749468194);
__storeI64($l4 + 3016, $l47);
break 2;
} while (false);
__storeI64($l4 + 3584, $l46);
__storeI64($l4 + 3576, $l37);
$t188 = __loadI64($l4 + 3008);
__storeI64($l4 + 3568, $t188);
F301::run(($l4 + 536) & 0xFFFFFFFF, $l17, 303352, 8, 850124173);
$t189 = __loadI64($l4 + 552);
__storeI64($l4 + 3024, $t189);
$t190 = __loadI64($l4 + 544);
__storeI64($l4 + 3016, $t190);
$t191 = __loadI64($l4 + 536);
__storeI64($l4 + 3008, $t191);
} while (false);
F300::run(($l4 + 3152) & 0xFFFFFFFF, ($l4 + 3008) & 0xFFFFFFFF);
do {
$t192 = __loadI64($l4 + 3168);
$t193 = ($t192 < 1);
if ($t193) { break 1; }
F61::run(($l4 + 3152) & 0xFFFFFFFF);
} while (false);
$t194 = __loadI64($l4 + 3016);
$l37 = $t194;
do {
do {
$t195 = __loadI64($l4 + 3024);
$l46 = $t195;
$t196 = ($l46 < 1);
if ($t196) { break 1; }
$t197 = !__ltu64($l37, $l46);
if ($t197) { break 1; }
$t198 = __loadI32($l4 + 3008);
__storeI328((($t198 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF), 34);
__storeI64($l4 + 3016, __add64($l37, 1));
F89::run($l0, ($l4 + 3008) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l4 + 3560, $l46);
__storeI64($l4 + 3552, $l37);
$t199 = __loadI64($l4 + 3008);
__storeI64($l4 + 3544, $t199);
F301::run(($l4 + 512) & 0xFFFFFFFF, $l16, 303938, 1, 850124173);
$t200 = __loadI64($l4 + 528);
$l37 = $t200;
__storeI64($l4 + 3024, $l37);
$t201 = __loadI64($l4 + 512);
__storeI64($l4 + 3008, $t201);
$t202 = __loadI64($l4 + 520);
__storeI64($l4 + 3016, $t202);
F89::run($l0, ($l4 + 3008) & 0xFFFFFFFF);
$t203 = ($l37 < 1);
if ($t203) { break 9; }
} while (false);
F61::run(($l4 + 3008) & 0xFFFFFFFF);
break 8;
} while (false);
__storeI64($l4 + 3536, $l46);
__storeI64($l4 + 3528, $l37);
$t204 = __loadI64($l4 + 2888);
__storeI64($l4 + 3520, $t204);
F301::run(($l4 + 1184) & 0xFFFFFFFF, $l32, 303000, 6, 850124173);
$t205 = __loadI64($l4 + 1200);
__storeI64($l4 + 2904, $t205);
$t206 = __loadI64($l4 + 1192);
__storeI64($l4 + 2896, $t206);
$t207 = __loadI64($l4 + 1184);
__storeI64($l4 + 2888, $t207);
} while (false);
F300::run(($l4 + 2912) & 0xFFFFFFFF, ($l4 + 2888) & 0xFFFFFFFF);
$t208 = __loadI64($l4 + 2896);
$l37 = $t208;
do {
do {
$t209 = __loadI64($l4 + 2904);
$l46 = $t209;
$t210 = ($l46 < 1);
if ($t210) { break 1; }
$l47 = __add64($l37, 5);
$t211 = __ltu64($l46, $l47);
if ($t211) { break 1; }
$t212 = __loadI32($l4 + 2888);
$l3 = ($t212 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t213 = __loadI32(0 + 303272);
__storeI32($l3, $t213);
$t214 = __loadI328U(0 + 303276);
__storeI328($l3 + 4, $t214);
__storeI64($l4 + 2896, $l47);
break 2;
} while (false);
__storeI64($l4 + 3512, $l46);
__storeI64($l4 + 3504, $l37);
$t215 = __loadI64($l4 + 2888);
__storeI64($l4 + 3496, $t215);
F301::run(($l4 + 1160) & 0xFFFFFFFF, $l31, 303272, 5, 850124173);
$t216 = __loadI64($l4 + 1176);
__storeI64($l4 + 2904, $t216);
$t217 = __loadI64($l4 + 1168);
__storeI64($l4 + 2896, $t217);
$t218 = __loadI64($l4 + 1160);
__storeI64($l4 + 2888, $t218);
} while (false);
F300::run(($l4 + 2960) & 0xFFFFFFFF, ($l4 + 2888) & 0xFFFFFFFF);
do {
$t219 = __loadI64($l4 + 2976);
$t220 = ($t219 < 1);
if ($t220) { break 1; }
F61::run(($l4 + 2960) & 0xFFFFFFFF);
} while (false);
$t221 = __loadI64($l4 + 2896);
$l37 = $t221;
do {
do {
$t222 = __loadI64($l4 + 2904);
$l46 = $t222;
$t223 = ($l46 < 1);
if ($t223) { break 1; }
$l47 = __add64($l37, 8);
$t224 = __ltu64($l46, $l47);
if ($t224) { break 1; }
$t225 = __loadI32($l4 + 2888);
__storeI64((($t225 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF), 2467247383749468194);
__storeI64($l4 + 2896, $l47);
break 2;
} while (false);
__storeI64($l4 + 3488, $l46);
__storeI64($l4 + 3480, $l37);
$t226 = __loadI64($l4 + 2888);
__storeI64($l4 + 3472, $t226);
F301::run(($l4 + 1136) & 0xFFFFFFFF, $l30, 303352, 8, 850124173);
$t227 = __loadI64($l4 + 1152);
__storeI64($l4 + 2904, $t227);
$t228 = __loadI64($l4 + 1144);
__storeI64($l4 + 2896, $t228);
$t229 = __loadI64($l4 + 1136);
__storeI64($l4 + 2888, $t229);
} while (false);
F300::run(($l4 + 2984) & 0xFFFFFFFF, ($l4 + 2888) & 0xFFFFFFFF);
do {
$t230 = __loadI64($l4 + 3000);
$t231 = ($t230 < 1);
if ($t231) { break 1; }
F61::run(($l4 + 2984) & 0xFFFFFFFF);
} while (false);
$t232 = __loadI64($l4 + 2896);
$l37 = $t232;
do {
do {
do {
$t233 = __loadI64($l4 + 2904);
$l46 = $t233;
$t234 = ($l46 < 1);
if ($t234) { break 1; }
$t235 = !__ltu64($l37, $l46);
if ($t235) { break 1; }
$t236 = __loadI32($l4 + 2888);
__storeI328((($t236 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF), 34);
__storeI64($l4 + 2896, __add64($l37, 1));
F89::run($l0, ($l4 + 2888) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l4 + 3464, $l46);
__storeI64($l4 + 3456, $l37);
$t237 = __loadI64($l4 + 2888);
__storeI64($l4 + 3448, $t237);
F301::run(($l4 + 1112) & 0xFFFFFFFF, $l29, 303938, 1, 850124173);
$t238 = __loadI64($l4 + 1128);
$l37 = $t238;
__storeI64($l4 + 2904, $l37);
$t239 = __loadI64($l4 + 1112);
__storeI64($l4 + 2888, $t239);
$t240 = __loadI64($l4 + 1120);
__storeI64($l4 + 2896, $t240);
F89::run($l0, ($l4 + 2888) & 0xFFFFFFFF);
$t241 = ($l37 < 1);
if ($t241) { break 2; }
} while (false);
F61::run(($l4 + 2888) & 0xFFFFFFFF);
} while (false);
do {
$t242 = ($l45 == (0.0));
if ($t242) { break 1; }
__storeI64($l4 + 2880, 0);
__storeI64($l4 + 2872, 19);
__storeI32($l4 + 2868, 0);
__storeI32($l4 + 2864, 302642);
F303::run(($l4 + 1088) & 0xFFFFFFFF, $l45);
$t243 = __loadI64($l4 + 1104);
__storeI64($l4 + 1544, $t243);
$t244 = __loadI64($l4 + 1096);
__storeI64($l4 + 1536, $t244);
$t245 = __loadI64($l4 + 1088);
__storeI64($l4 + 1528, $t245);
F300::run(($l4 + 1528) & 0xFFFFFFFF, ($l4 + 2864) & 0xFFFFFFFF);
do {
$t246 = __loadI64($l4 + 1544);
$t247 = ($t246 < 1);
if ($t247) { break 1; }
F61::run(($l4 + 1528) & 0xFFFFFFFF);
} while (false);
$t248 = __loadI64($l4 + 2872);
$l37 = $t248;
do {
do {
$t249 = __loadI64($l4 + 2880);
$l46 = $t249;
$t250 = ($l46 < 1);
if ($t250) { break 1; }
$t251 = !__ltu64($l37, $l46);
if ($t251) { break 1; }
$t252 = __loadI32($l4 + 2864);
__storeI328((($t252 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF), 32);
$l37 = __add64($l37, 1);
break 2;
} while (false);
__storeI64($l4 + 3440, $l46);
__storeI64($l4 + 3432, $l37);
$t253 = __loadI64($l4 + 2864);
__storeI64($l4 + 3424, $t253);
F301::run(($l4 + 1064) & 0xFFFFFFFF, $l28, 306681, 1, 850124173);
$t254 = __loadI64($l4 + 1080);
__storeI64($l4 + 2880, $t254);
$t255 = __loadI64($l4 + 1064);
__storeI64($l4 + 2864, $t255);
$t256 = __loadI64($l4 + 1072);
$l37 = $t256;
} while (false);
__storeI64($l4 + 2872, $l37);
F300::run(($l4 + 2936) & 0xFFFFFFFF, ($l4 + 2864) & 0xFFFFFFFF);
do {
$t257 = __loadI64($l4 + 2952);
$t258 = ($t257 < 1);
if ($t258) { break 1; }
F61::run(($l4 + 2936) & 0xFFFFFFFF);
} while (false);
$t259 = __loadI64($l4 + 2872);
$l37 = $t259;
do {
do {
$t260 = __loadI64($l4 + 2880);
$l46 = $t260;
$t261 = ($l46 < 1);
if ($t261) { break 1; }
$t262 = !__ltu64($l37, $l46);
if ($t262) { break 1; }
$t263 = __loadI32($l4 + 2864);
__storeI328((($t263 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF), 32);
$l37 = __add64($l37, 1);
break 2;
} while (false);
__storeI64($l4 + 3416, $l46);
__storeI64($l4 + 3408, $l37);
$t264 = __loadI64($l4 + 2864);
__storeI64($l4 + 3400, $t264);
F301::run(($l4 + 1040) & 0xFFFFFFFF, $l27, 306681, 1, 850124173);
$t265 = __loadI64($l4 + 1056);
__storeI64($l4 + 2880, $t265);
$t266 = __loadI64($l4 + 1040);
__storeI64($l4 + 2864, $t266);
$t267 = __loadI64($l4 + 1048);
$l37 = $t267;
} while (false);
__storeI64($l4 + 2872, $l37);
F300::run(($l4 + 2912) & 0xFFFFFFFF, ($l4 + 2864) & 0xFFFFFFFF);
do {
$t268 = __loadI64($l4 + 2928);
$t269 = ($t268 < 1);
if ($t269) { break 1; }
F61::run(($l4 + 2912) & 0xFFFFFFFF);
} while (false);
$t270 = __loadI64($l4 + 2872);
$l37 = $t270;
do {
$t271 = __loadI64($l4 + 2880);
$l46 = $t271;
$t272 = ($l46 < 1);
if ($t272) { break 1; }
$l47 = __add64($l37, 2);
$t273 = __ltu64($l46, $l47);
if ($t273) { break 1; }
$t274 = __loadI32($l4 + 2864);
__storeI3216((($t274 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF), 8745);
__storeI64($l4 + 2872, $l47);
F89::run($l0, ($l4 + 2864) & 0xFFFFFFFF);
$l3 = ($l4 + 2864) & 0xFFFFFFFF;
break 5;
} while (false);
__storeI64($l4 + 3392, $l46);
__storeI64($l4 + 3384, $l37);
$t275 = __loadI64($l4 + 2864);
__storeI64($l4 + 3376, $t275);
F301::run(($l4 + 1016) & 0xFFFFFFFF, $l26, 303937, 2, 850124173);
$t276 = __loadI64($l4 + 1032);
$l37 = $t276;
__storeI64($l4 + 2880, $l37);
$t277 = __loadI64($l4 + 1024);
__storeI64($l4 + 2872, $t277);
$t278 = __loadI64($l4 + 1016);
__storeI64($l4 + 2864, $t278);
F89::run($l0, ($l4 + 2864) & 0xFFFFFFFF);
$t279 = ($l37 < 1);
if ($t279) { break 5; }
$l3 = ($l4 + 2864) & 0xFFFFFFFF;
break 4;
} while (false);
do {
$t280 = __loadI64($l4 + 2928);
$t281 = ($t280 < 1);
if ($t281) { break 1; }
F61::run(($l4 + 2912) & 0xFFFFFFFF);
} while (false);
$t282 = __loadI64($l4 + 2952);
$t283 = ($t282 < 1);
if ($t283) { break 4; }
$l3 = ($l4 + 2936) & 0xFFFFFFFF;
break 3;
} while (false);
$t284 = __loadI32($l48);
$t285 = ($t284 === 1701734764);
if ($t285) { break 4; }
} while (false);
do {
$t286 = ($l46 < 1);
if ($t286) { break 1; }
F61::run(($l4 + 3200) & 0xFFFFFFFF);
} while (false);
do {
$t287 = __loadI64($l4 + 3240);
$t288 = ($t287 < 1);
if ($t288) { break 1; }
F61::run(($l4 + 3224) & 0xFFFFFFFF);
} while (false);
do {
$t289 = ($l35 < 1);
if ($t289) { break 1; }
F61::run(($l4 + 3248) & 0xFFFFFFFF);
} while (false);
$t290 = __loadI328U($l4 + 3272);
$t291 = ($t290 < 2);
if ($t291) { continue 8; }
break 7;
} while (false);
F61::run($l3);
} while (false);
$t292 = F20::run($l48, 268369, 5);
$l3 = (int)(($t292 !== 0));
break 3;
} while (false);
__storeI64($l4 + 3192, 0);
__storeI64($l4 + 3184, 10);
__storeI32($l4 + 3180, 0);
__storeI32($l4 + 3176, 303689);
F303::run(($l4 + 992) & 0xFFFFFFFF, $l49);
$t293 = __loadI64($l4 + 1008);
__storeI64($l4 + 2088, $t293);
$t294 = __loadI64($l4 + 1000);
__storeI64($l4 + 2080, $t294);
$t295 = __loadI64($l4 + 992);
__storeI64($l4 + 2072, $t295);
F300::run(($l4 + 2072) & 0xFFFFFFFF, ($l4 + 3176) & 0xFFFFFFFF);
do {
$t296 = __loadI64($l4 + 2088);
$t297 = ($t296 < 1);
if ($t297) { break 1; }
F61::run(($l4 + 2072) & 0xFFFFFFFF);
} while (false);
$t298 = __loadI64($l4 + 3184);
$l37 = $t298;
do {
do {
$t299 = __loadI64($l4 + 3192);
$l46 = $t299;
$t300 = ($l46 < 1);
if ($t300) { break 1; }
$l47 = __add64($l37, 6);
$t301 = __ltu64($l46, $l47);
if ($t301) { break 1; }
$t302 = __loadI32($l4 + 3176);
$l3 = ($t302 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t303 = __loadI32(0 + 303682);
__storeI32($l3, $t303);
$t304 = __loadI3216U(0 + 303686);
__storeI3216($l3 + 4, $t304);
__storeI64($l4 + 3184, $l47);
break 2;
} while (false);
__storeI64($l4 + 3776, $l46);
__storeI64($l4 + 3768, $l37);
$t305 = __loadI64($l4 + 3176);
__storeI64($l4 + 3760, $t305);
F301::run(($l4 + 968) & 0xFFFFFFFF, $l25, 303682, 6, 850124173);
$t306 = __loadI64($l4 + 984);
__storeI64($l4 + 3192, $t306);
$t307 = __loadI64($l4 + 976);
__storeI64($l4 + 3184, $t307);
$t308 = __loadI64($l4 + 968);
__storeI64($l4 + 3176, $t308);
} while (false);
F303::run(($l4 + 944) & 0xFFFFFFFF, $l38);
$t309 = __loadI64($l4 + 960);
__storeI64($l4 + 2064, $t309);
$t310 = __loadI64($l4 + 952);
__storeI64($l4 + 2056, $t310);
$t311 = __loadI64($l4 + 944);
__storeI64($l4 + 2048, $t311);
F300::run(($l4 + 2048) & 0xFFFFFFFF, ($l4 + 3176) & 0xFFFFFFFF);
do {
$t312 = __loadI64($l4 + 2064);
$t313 = ($t312 < 1);
if ($t313) { break 1; }
F61::run(($l4 + 2048) & 0xFFFFFFFF);
} while (false);
$t314 = __loadI64($l4 + 3184);
$l37 = $t314;
do {
do {
$t315 = __loadI64($l4 + 3192);
$l46 = $t315;
$t316 = ($l46 < 1);
if ($t316) { break 1; }
$l47 = __add64($l37, 6);
$t317 = __ltu64($l46, $l47);
if ($t317) { break 1; }
$t318 = __loadI32($l4 + 3176);
$l3 = ($t318 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t319 = __loadI32(0 + 303675);
__storeI32($l3, $t319);
$t320 = __loadI3216U(0 + 303679);
__storeI3216($l3 + 4, $t320);
__storeI64($l4 + 3184, $l47);
break 2;
} while (false);
__storeI64($l4 + 3752, $l46);
__storeI64($l4 + 3744, $l37);
$t321 = __loadI64($l4 + 3176);
__storeI64($l4 + 3736, $t321);
F301::run(($l4 + 920) & 0xFFFFFFFF, $l24, 303675, 6, 850124173);
$t322 = __loadI64($l4 + 936);
__storeI64($l4 + 3192, $t322);
$t323 = __loadI64($l4 + 928);
__storeI64($l4 + 3184, $t323);
$t324 = __loadI64($l4 + 920);
__storeI64($l4 + 3176, $t324);
} while (false);
F303::run(($l4 + 896) & 0xFFFFFFFF, $l41);
$t325 = __loadI64($l4 + 912);
__storeI64($l4 + 2040, $t325);
$t326 = __loadI64($l4 + 904);
__storeI64($l4 + 2032, $t326);
$t327 = __loadI64($l4 + 896);
__storeI64($l4 + 2024, $t327);
F300::run(($l4 + 2024) & 0xFFFFFFFF, ($l4 + 3176) & 0xFFFFFFFF);
do {
$t328 = __loadI64($l4 + 2040);
$t329 = ($t328 < 1);
if ($t329) { break 1; }
F61::run(($l4 + 2024) & 0xFFFFFFFF);
} while (false);
$t330 = __loadI64($l4 + 3184);
$l37 = $t330;
do {
do {
$t331 = __loadI64($l4 + 3192);
$l46 = $t331;
$t332 = ($l46 < 1);
if ($t332) { break 1; }
$l47 = __add64($l37, 6);
$t333 = __ltu64($l46, $l47);
if ($t333) { break 1; }
$t334 = __loadI32($l4 + 3176);
$l3 = ($t334 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t335 = __loadI32(0 + 303668);
__storeI32($l3, $t335);
$t336 = __loadI3216U(0 + 303672);
__storeI3216($l3 + 4, $t336);
__storeI64($l4 + 3184, $l47);
break 2;
} while (false);
__storeI64($l4 + 3728, $l46);
__storeI64($l4 + 3720, $l37);
$t337 = __loadI64($l4 + 3176);
__storeI64($l4 + 3712, $t337);
F301::run(($l4 + 872) & 0xFFFFFFFF, $l23, 303668, 6, 850124173);
$t338 = __loadI64($l4 + 888);
__storeI64($l4 + 3192, $t338);
$t339 = __loadI64($l4 + 880);
__storeI64($l4 + 3184, $t339);
$t340 = __loadI64($l4 + 872);
__storeI64($l4 + 3176, $t340);
} while (false);
F303::run(($l4 + 848) & 0xFFFFFFFF, $l44);
$t341 = __loadI64($l4 + 864);
__storeI64($l4 + 2016, $t341);
$t342 = __loadI64($l4 + 856);
__storeI64($l4 + 2008, $t342);
$t343 = __loadI64($l4 + 848);
__storeI64($l4 + 2000, $t343);
F300::run(($l4 + 2000) & 0xFFFFFFFF, ($l4 + 3176) & 0xFFFFFFFF);
do {
$t344 = __loadI64($l4 + 2016);
$t345 = ($t344 < 1);
if ($t345) { break 1; }
F61::run(($l4 + 2000) & 0xFFFFFFFF);
} while (false);
$t346 = __loadI64($l4 + 3184);
$l37 = $t346;
do {
do {
$t347 = __loadI64($l4 + 3192);
$l46 = $t347;
$t348 = ($l46 < 1);
if ($t348) { break 1; }
$t349 = !__ltu64($l37, $l46);
if ($t349) { break 1; }
$t350 = __loadI32($l4 + 3176);
__storeI328((($t350 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF), 34);
__storeI64($l4 + 3184, __add64($l37, 1));
F89::run($l0, ($l4 + 3176) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l4 + 3704, $l46);
__storeI64($l4 + 3696, $l37);
$t351 = __loadI64($l4 + 3176);
__storeI64($l4 + 3688, $t351);
F301::run(($l4 + 824) & 0xFFFFFFFF, $l22, 303938, 1, 850124173);
$t352 = __loadI64($l4 + 840);
$l37 = $t352;
__storeI64($l4 + 3192, $l37);
$t353 = __loadI64($l4 + 824);
__storeI64($l4 + 3176, $t353);
$t354 = __loadI64($l4 + 832);
__storeI64($l4 + 3184, $t354);
F89::run($l0, ($l4 + 3176) & 0xFFFFFFFF);
$t355 = ($l37 < 1);
if ($t355) { break 2; }
} while (false);
F61::run(($l4 + 3176) & 0xFFFFFFFF);
} while (false);
$l3 = 1;
} while (false);
do {
$t356 = ($l35 < 1);
if ($t356) { break 1; }
F61::run(($l4 + 3248) & 0xFFFFFFFF);
} while (false);
do {
do {
$t357 = ($l3 === 0);
if ($t357) { break 1; }
__storeI64($l4 + 2856, 0);
__storeI64($l4 + 2848, 9);
__storeI32($l4 + 2844, 0);
__storeI32($l4 + 2840, 303538);
F300::run(($l4 + 3224) & 0xFFFFFFFF, ($l4 + 2840) & 0xFFFFFFFF);
do {
$t358 = __loadI64($l4 + 3240);
$t359 = ($t358 < 1);
if ($t359) { break 1; }
F61::run(($l4 + 3224) & 0xFFFFFFFF);
} while (false);
$t360 = __loadI64($l4 + 2848);
$l35 = $t360;
do {
do {
$t361 = __loadI64($l4 + 2856);
$l37 = $t361;
$t362 = ($l37 < 1);
if ($t362) { break 1; }
$l46 = __add64($l35, 16);
$t363 = __ltu64($l37, $l46);
if ($t363) { break 1; }
$t364 = __loadI32($l4 + 2840);
$l3 = ($t364 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t365 = __loadI64(0 + 303361);
__storeI64($l3, $t365);
$t366 = __loadI64(0 + 303369);
__storeI64($l3 + 8, $t366);
__storeI64($l4 + 2848, $l46);
break 2;
} while (false);
__storeI64($l4 + 3368, $l37);
__storeI64($l4 + 3360, $l35);
$t367 = __loadI64($l4 + 2840);
__storeI64($l4 + 3352, $t367);
F301::run(($l4 + 488) & 0xFFFFFFFF, $l15, 303361, 16, 850124173);
$t368 = __loadI64($l4 + 504);
__storeI64($l4 + 2856, $t368);
$t369 = __loadI64($l4 + 496);
__storeI64($l4 + 2848, $t369);
$t370 = __loadI64($l4 + 488);
__storeI64($l4 + 2840, $t370);
} while (false);
F300::run(($l4 + 3200) & 0xFFFFFFFF, ($l4 + 2840) & 0xFFFFFFFF);
do {
$t371 = __loadI64($l4 + 3216);
$t372 = ($t371 < 1);
if ($t372) { break 1; }
F61::run(($l4 + 3200) & 0xFFFFFFFF);
} while (false);
$t373 = __loadI64($l4 + 2848);
$l35 = $t373;
do {
do {
do {
$t374 = __loadI64($l4 + 2856);
$l37 = $t374;
$t375 = ($l37 < 1);
if ($t375) { break 1; }
$t376 = !__ltu64($l35, $l37);
if ($t376) { break 1; }
$t377 = __loadI32($l4 + 2840);
__storeI328((($t377 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF), 34);
__storeI64($l4 + 2848, __add64($l35, 1));
F89::run($l0, ($l4 + 2840) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l4 + 3344, $l37);
__storeI64($l4 + 3336, $l35);
$t378 = __loadI64($l4 + 2840);
__storeI64($l4 + 3328, $t378);
F301::run(($l4 + 464) & 0xFFFFFFFF, $l14, 303938, 1, 850124173);
$t379 = __loadI64($l4 + 480);
$l35 = $t379;
__storeI64($l4 + 2856, $l35);
$t380 = __loadI64($l4 + 464);
__storeI64($l4 + 2840, $t380);
$t381 = __loadI64($l4 + 472);
__storeI64($l4 + 2848, $t381);
F89::run($l0, ($l4 + 2840) & 0xFFFFFFFF);
$t382 = ($l35 < 1);
if ($t382) { break 2; }
} while (false);
F61::run(($l4 + 2840) & 0xFFFFFFFF);
} while (false);
F333::run($l0, ($l4 + 3272) & 0xFFFFFFFF);
__storeI64($l4 + 1520, 0);
__storeI64($l4 + 1512, 2);
__storeI32($l4 + 1508, 0);
__storeI32($l4 + 1504, 278599);
F89::run($l0, ($l4 + 1504) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t383 = __loadI64($l4 + 3216);
$t384 = ($t383 < 1);
if ($t384) { break 1; }
F61::run(($l4 + 3200) & 0xFFFFFFFF);
} while (false);
$t385 = __loadI64($l4 + 3240);
$t386 = ($t385 < 1);
if ($t386) { break 1; }
F61::run(($l4 + 3224) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1496, 0);
__storeI64($l4 + 1488, 5);
__storeI32($l4 + 1484, 0);
__storeI32($l4 + 1480, 268369);
F297::run(($l4 + 4880) & 0xFFFFFFFF, ($l4 + 3272) & 0xFFFFFFFF, ($l4 + 1480) & 0xFFFFFFFF);
do {
$t387 = __loadI328U($l4 + 3272);
$t388 = ($t387 < 2);
if ($t388) { break 1; }
F292::run(($l4 + 3272) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 1424) & 0xFFFFFFFF, ($l4 + 4880) & 0xFFFFFFFF, 56);
__storeI64($l4 + 4728, 0);
__storeI64($l4 + 4720, 4);
__storeI32($l4 + 4716, 0);
__storeI32($l4 + 4712, 263469);
F297::run(($l4 + 4656) & 0xFFFFFFFF, ($l4 + 1424) & 0xFFFFFFFF, ($l4 + 4712) & 0xFFFFFFFF);
F314::run(($l4 + 440) & 0xFFFFFFFF, ($l4 + 4656) & 0xFFFFFFFF, 309776, 0, 0, 0);
$t389 = __loadI64($l4 + 456);
$l35 = $t389;
__storeI64($l4 + 4952, $l35);
$t390 = __loadI64($l4 + 448);
$l37 = $t390;
__storeI64($l4 + 4944, $l37);
$t391 = __loadI64($l4 + 440);
__storeI64($l4 + 4936, $t391);
do {
$t392 = __loadI328U($l4 + 4656);
$t393 = ($t392 < 2);
if ($t393) { break 1; }
F292::run(($l4 + 4656) & 0xFFFFFFFF);
$t394 = __loadI64($l4 + 4952);
$l35 = $t394;
$t395 = __loadI64($l4 + 4944);
$l37 = $t395;
} while (false);
do {
do {
do {
$t396 = (((($l35 < -6917529027641081856)) ? ((__shru64($l35, 56)) & 31) : $l37) !== 0);
if ($t396) { break 1; }
$t397 = ($l35 < 1);
if ($t397) { break 3; }
break 2;
} while (false);
__storeI64($l4 + 4648, 0);
__storeI64($l4 + 4640, 8);
__storeI32($l4 + 4636, 0);
__storeI32($l4 + 4632, 269864);
F297::run(($l4 + 4576) & 0xFFFFFFFF, ($l4 + 1424) & 0xFFFFFFFF, ($l4 + 4632) & 0xFFFFFFFF);
$t398 = F302::run(($l4 + 4576) & 0xFFFFFFFF, 12.0);
$l45 = $t398;
do {
$t399 = __loadI328U($l4 + 4576);
$t400 = ($t399 < 2);
if ($t400) { break 1; }
F292::run(($l4 + 4576) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 4568, 0);
__storeI64($l4 + 4560, 8);
__storeI32($l4 + 4556, 0);
__storeI32($l4 + 4552, 267239);
F297::run(($l4 + 4496) & 0xFFFFFFFF, ($l4 + 1424) & 0xFFFFFFFF, ($l4 + 4552) & 0xFFFFFFFF);
$t401 = F302::run(($l4 + 4496) & 0xFFFFFFFF, 0.5);
$l50 = $t401;
do {
$t402 = __loadI328U($l4 + 4496);
$t403 = ($t402 < 2);
if ($t403) { break 1; }
F292::run(($l4 + 4496) & 0xFFFFFFFF);
} while (false);
$l37 = 0;
__storeI64($l4 + 4488, 0);
__storeI64($l4 + 4480, 7);
__storeI32($l4 + 4476, 0);
__storeI32($l4 + 4472, 269503);
F297::run(($l4 + 4880) & 0xFFFFFFFF, ($l4 + 1424) & 0xFFFFFFFF, ($l4 + 4472) & 0xFFFFFFFF);
__storeI64($l4 + 4464, 0);
__storeI64($l4 + 4456, 4);
__storeI32($l4 + 4452, 0);
__storeI32($l4 + 4448, 264762);
$t404 = F1355::run(($l4 + 4880) & 0xFFFFFFFF, ($l4 + 4448) & 0xFFFFFFFF);
$l51 = $t404;
__storeI64($l4 + 4440, 0);
__storeI64($l4 + 4432, 3);
__storeI32($l4 + 4428, 0);
__storeI32($l4 + 4424, 266919);
$t405 = F1355::run(($l4 + 4880) & 0xFFFFFFFF, ($l4 + 4424) & 0xFFFFFFFF);
$l52 = $t405;
__storeI64($l4 + 4416, 0);
__storeI64($l4 + 4408, 1);
__storeI32($l4 + 4404, 0);
__storeI32($l4 + 4400, 309766);
F801::run(($l4 + 4856) & 0xFFFFFFFF, ($l4 + 4936) & 0xFFFFFFFF, ($l4 + 4400) & 0xFFFFFFFF);
$t406 = __loadI64($l4 + 4872);
$l47 = $t406;
$t407 = __loadI64($l4 + 4864);
$l53 = $t407;
$l35 = $l53;
$t408 = __loadI32($l4 + 4856);
$l36 = $t408;
$l3 = $l36;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t409 = ($l35 === 0);
if ($t409) { break 2; }
$t410 = F331::run($l3);
$l46 = $t410;
$l37 = (__ltu64($l37, $l46)) ? $l46 : $l37;
$l35 = __add64($l35, -1);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F69::run($l36, $l53, $l47);
do {
do {
$t411 = __loadI64($l4 + 4952);
$l35 = $t411;
$t412 = __loadI64($l4 + 4944);
$l3 = (int)(($l35 < -6917529027641081856));
$l35 = ($l3) ? ((__shru64($l35, 56)) & 31) : $t412;
$t413 = (((int)(($l35 === 0))) === 0);
if ($t413) { break 1; }
$l3 = 0;
$l35 = 1;
break 2;
} while (false);
$t414 = __loadI32($l4 + 4936);
$t415 = F1356::run(($l3) ? (($l4 + 4936) & 0xFFFFFFFF) : $t414, $l35, 10);
$l35 = __add64($t415, 1);
$l3 = (int)(($l35 === 0));
} while (false);
do {
$t416 = $l3 & 1;
if ($t416) { break 1; }
__storeI64($l4 + 4392, 0);
__storeI64($l4 + 4384, 5);
__storeI32($l4 + 4380, 0);
__storeI32($l4 + 4376, 264594);
$t417 = F1355::run(($l4 + 4880) & 0xFFFFFFFF, ($l4 + 4376) & 0xFFFFFFFF);
$l54 = $t417;
__storeI64($l4 + 4368, 0);
__storeI64($l4 + 4360, 6);
__storeI32($l4 + 4356, 0);
__storeI32($l4 + 4352, 267791);
$l55 = ($l45 * (1.2)) * (__u64tof($l35));
$l56 = $l52 + $l55;
$l57 = ($l45 * (0.6)) * (__u64tof($l37));
$l54 = $l54 + ($l51 + $l57);
$t418 = F1355::run(($l4 + 4880) & 0xFFFFFFFF, ($l4 + 4352) & 0xFFFFFFFF);
$l58 = $t418;
do {
$t419 = __loadI328U($l4 + 4880);
$t420 = ($t419 < 2);
if ($t420) { break 1; }
F292::run(($l4 + 4880) & 0xFFFFFFFF);
} while (false);
$l39 = $l39 - $l54;
$t421 = F620::run(($l49 + (($l41 - $l49) * $l50)) - ($l54 * (0.5)), $l40, $l40 + ((($l39 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l39))[1]) & 9223372036854775807))) ? (0.0) : $l39) : (0.0)));
$l40 = $t421;
$l39 = $l56 + $l58;
$l42 = $l42 - $l39;
$t422 = F620::run(($l38 + (($l44 - $l38) * $l50)) - ($l39 * (0.5)), $l43, $l43 + ((($l42 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l42))[1]) & 9223372036854775807))) ? (0.0) : $l42) : (0.0)));
$l43 = $t422;
__storeI64($l4 + 4344, 0);
__storeI64($l4 + 4336, 15);
__storeI32($l4 + 4332, 0);
__storeI32($l4 + 4328, 266160);
F297::run(($l4 + 4272) & 0xFFFFFFFF, ($l4 + 1424) & 0xFFFFFFFF, ($l4 + 4328) & 0xFFFFFFFF);
F314::run(($l4 + 416) & 0xFFFFFFFF, ($l4 + 4272) & 0xFFFFFFFF, 301011, 0, 7, 0);
$t423 = __loadI64($l4 + 432);
__storeI64($l4 + 4264, $t423);
$t424 = __loadI64($l4 + 424);
__storeI64($l4 + 4256, $t424);
$t425 = __loadI64($l4 + 416);
__storeI64($l4 + 4248, $t425);
do {
$t426 = __loadI328U($l4 + 4272);
$t427 = ($t426 < 2);
if ($t427) { break 1; }
F292::run(($l4 + 4272) & 0xFFFFFFFF);
} while (false);
F299::run(($l4 + 392) & 0xFFFFFFFF, ($l4 + 4248) & 0xFFFFFFFF);
$t428 = __loadI64($l4 + 408);
$l46 = $t428;
__storeI64($l4 + 4848, $l46);
$t429 = __loadI64($l4 + 400);
__storeI64($l4 + 4840, $t429);
$t430 = __loadI64($l4 + 392);
__storeI64($l4 + 4832, $t430);
do {
$t431 = __loadI64($l4 + 4264);
$t432 = ($t431 < 1);
if ($t432) { break 1; }
F61::run(($l4 + 4248) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 4240, 0);
__storeI64($l4 + 4232, 11);
__storeI32($l4 + 4228, 0);
__storeI32($l4 + 4224, 266148);
F297::run(($l4 + 4168) & 0xFFFFFFFF, ($l4 + 1424) & 0xFFFFFFFF, ($l4 + 4224) & 0xFFFFFFFF);
F314::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 4168) & 0xFFFFFFFF, 270540, 0, 4, 0);
$t433 = __loadI64($l4 + 384);
__storeI64($l4 + 4160, $t433);
$t434 = __loadI64($l4 + 376);
__storeI64($l4 + 4152, $t434);
$t435 = __loadI64($l4 + 368);
__storeI64($l4 + 4144, $t435);
do {
$t436 = __loadI328U($l4 + 4168);
$t437 = ($t436 < 2);
if ($t437) { break 1; }
F292::run(($l4 + 4168) & 0xFFFFFFFF);
} while (false);
F299::run(($l4 + 344) & 0xFFFFFFFF, ($l4 + 4144) & 0xFFFFFFFF);
$t438 = __loadI64($l4 + 360);
$l47 = $t438;
__storeI64($l4 + 4824, $l47);
$t439 = __loadI64($l4 + 352);
__storeI64($l4 + 4816, $t439);
$t440 = __loadI64($l4 + 344);
__storeI64($l4 + 4808, $t440);
do {
$t441 = __loadI64($l4 + 4160);
$t442 = ($t441 < 1);
if ($t442) { break 1; }
F61::run(($l4 + 4144) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 4136, 0);
__storeI64($l4 + 4128, 11);
__storeI32($l4 + 4124, 0);
__storeI32($l4 + 4120, 269100);
F297::run(($l4 + 4064) & 0xFFFFFFFF, ($l4 + 1424) & 0xFFFFFFFF, ($l4 + 4120) & 0xFFFFFFFF);
$t443 = F302::run(($l4 + 4064) & 0xFFFFFFFF, 0.0);
$l42 = $t443;
do {
$t444 = __loadI328U($l4 + 4064);
$t445 = ($t444 < 2);
if ($t445) { break 1; }
F292::run(($l4 + 4064) & 0xFFFFFFFF);
} while (false);
F303::run(($l4 + 320) & 0xFFFFFFFF, $l42);
__storeI64($l4 + 4056, 0);
__storeI64($l4 + 4048, 12);
__storeI32($l4 + 4044, 0);
__storeI32($l4 + 4040, 265251);
$t446 = __loadI64($l4 + 336);
$l53 = $t446;
__storeI64($l4 + 4800, $l53);
$t447 = __loadI64($l4 + 328);
__storeI64($l4 + 4792, $t447);
$t448 = __loadI64($l4 + 320);
__storeI64($l4 + 4784, $t448);
F297::run(($l4 + 3984) & 0xFFFFFFFF, ($l4 + 1424) & 0xFFFFFFFF, ($l4 + 4040) & 0xFFFFFFFF);
$t449 = F302::run(($l4 + 3984) & 0xFFFFFFFF, 3.0);
$l42 = $t449;
do {
$t450 = __loadI328U($l4 + 3984);
$t451 = ($t450 < 2);
if ($t451) { break 1; }
F292::run(($l4 + 3984) & 0xFFFFFFFF);
} while (false);
F303::run(($l4 + 296) & 0xFFFFFFFF, $l42);
__storeI64($l4 + 4752, 0);
__storeI64($l4 + 4744, 9);
__storeI32($l4 + 4740, 0);
__storeI32($l4 + 4736, 303111);
$t452 = __loadI64($l4 + 312);
__storeI64($l4 + 4776, $t452);
$t453 = __loadI64($l4 + 304);
__storeI64($l4 + 4768, $t453);
$t454 = __loadI64($l4 + 296);
__storeI64($l4 + 4760, $t454);
F303::run(($l4 + 272) & 0xFFFFFFFF, $l40);
$t455 = __loadI64($l4 + 288);
__storeI64($l4 + 3976, $t455);
$t456 = __loadI64($l4 + 280);
__storeI64($l4 + 3968, $t456);
$t457 = __loadI64($l4 + 272);
__storeI64($l4 + 3960, $t457);
F300::run(($l4 + 3960) & 0xFFFFFFFF, ($l4 + 4736) & 0xFFFFFFFF);
do {
$t458 = __loadI64($l4 + 3976);
$t459 = ($t458 < 1);
if ($t459) { break 1; }
F61::run(($l4 + 3960) & 0xFFFFFFFF);
} while (false);
$t460 = __loadI64($l4 + 4744);
$l35 = $t460;
do {
do {
$t461 = __loadI64($l4 + 4752);
$l37 = $t461;
$t462 = ($l37 < 1);
if ($t462) { break 1; }
$l59 = __add64($l35, 5);
$t463 = __ltu64($l37, $l59);
if ($t463) { break 1; }
$t464 = __loadI32($l4 + 4736);
$l3 = ($t464 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t465 = __loadI328U(0 + 303031);
__storeI328($l3 + 4, $t465);
$t466 = __loadI32(0 + 303027);
__storeI32($l3, $t466);
__storeI64($l4 + 4744, $l59);
break 2;
} while (false);
__storeI64($l4 + 5144, $l37);
__storeI64($l4 + 5136, $l35);
$t467 = __loadI64($l4 + 4736);
__storeI64($l4 + 5128, $t467);
F301::run(($l4 + 248) & 0xFFFFFFFF, $l13, 303027, 5, 2401986447);
$t468 = __loadI64($l4 + 264);
__storeI64($l4 + 4752, $t468);
$t469 = __loadI64($l4 + 256);
__storeI64($l4 + 4744, $t469);
$t470 = __loadI64($l4 + 248);
__storeI64($l4 + 4736, $t470);
} while (false);
F303::run(($l4 + 224) & 0xFFFFFFFF, $l43);
$t471 = __loadI64($l4 + 240);
__storeI64($l4 + 3952, $t471);
$t472 = __loadI64($l4 + 232);
__storeI64($l4 + 3944, $t472);
$t473 = __loadI64($l4 + 224);
__storeI64($l4 + 3936, $t473);
F300::run(($l4 + 3936) & 0xFFFFFFFF, ($l4 + 4736) & 0xFFFFFFFF);
do {
$t474 = __loadI64($l4 + 3952);
$t475 = ($t474 < 1);
if ($t475) { break 1; }
F61::run(($l4 + 3936) & 0xFFFFFFFF);
} while (false);
$t476 = __loadI64($l4 + 4744);
$l35 = $t476;
do {
do {
$t477 = __loadI64($l4 + 4752);
$l37 = $t477;
$t478 = ($l37 < 1);
if ($t478) { break 1; }
$l59 = __add64($l35, 9);
$t479 = __ltu64($l37, $l59);
if ($t479) { break 1; }
$t480 = __loadI32($l4 + 4736);
$l3 = ($t480 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t481 = __loadI328U(0 + 303458);
__storeI328($l3 + 8, $t481);
$t482 = __loadI64(0 + 303450);
__storeI64($l3, $t482);
__storeI64($l4 + 4744, $l59);
break 2;
} while (false);
__storeI64($l4 + 5120, $l37);
__storeI64($l4 + 5112, $l35);
$t483 = __loadI64($l4 + 4736);
__storeI64($l4 + 5104, $t483);
F301::run(($l4 + 200) & 0xFFFFFFFF, $l12, 303450, 9, 2401986447);
$t484 = __loadI64($l4 + 216);
__storeI64($l4 + 4752, $t484);
$t485 = __loadI64($l4 + 208);
__storeI64($l4 + 4744, $t485);
$t486 = __loadI64($l4 + 200);
__storeI64($l4 + 4736, $t486);
} while (false);
F303::run(($l4 + 176) & 0xFFFFFFFF, $l54);
$t487 = __loadI64($l4 + 192);
__storeI64($l4 + 3928, $t487);
$t488 = __loadI64($l4 + 184);
__storeI64($l4 + 3920, $t488);
$t489 = __loadI64($l4 + 176);
__storeI64($l4 + 3912, $t489);
F300::run(($l4 + 3912) & 0xFFFFFFFF, ($l4 + 4736) & 0xFFFFFFFF);
do {
$t490 = __loadI64($l4 + 3928);
$t491 = ($t490 < 1);
if ($t491) { break 1; }
F61::run(($l4 + 3912) & 0xFFFFFFFF);
} while (false);
$t492 = __loadI64($l4 + 4744);
$l35 = $t492;
do {
do {
$t493 = __loadI64($l4 + 4752);
$l37 = $t493;
$t494 = ($l37 < 1);
if ($t494) { break 1; }
$l59 = __add64($l35, 10);
$t495 = __ltu64($l37, $l59);
if ($t495) { break 1; }
$t496 = __loadI32($l4 + 4736);
$l3 = ($t496 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t497 = __loadI3216U(0 + 303145);
__storeI3216($l3 + 8, $t497);
$t498 = __loadI64(0 + 303137);
__storeI64($l3, $t498);
__storeI64($l4 + 4744, $l59);
break 2;
} while (false);
__storeI64($l4 + 5096, $l37);
__storeI64($l4 + 5088, $l35);
$t499 = __loadI64($l4 + 4736);
__storeI64($l4 + 5080, $t499);
F301::run(($l4 + 152) & 0xFFFFFFFF, $l11, 303137, 10, 2401986447);
$t500 = __loadI64($l4 + 168);
__storeI64($l4 + 4752, $t500);
$t501 = __loadI64($l4 + 160);
__storeI64($l4 + 4744, $t501);
$t502 = __loadI64($l4 + 152);
__storeI64($l4 + 4736, $t502);
} while (false);
F303::run(($l4 + 128) & 0xFFFFFFFF, $l39);
$t503 = __loadI64($l4 + 144);
__storeI64($l4 + 3904, $t503);
$t504 = __loadI64($l4 + 136);
__storeI64($l4 + 3896, $t504);
$t505 = __loadI64($l4 + 128);
__storeI64($l4 + 3888, $t505);
F300::run(($l4 + 3888) & 0xFFFFFFFF, ($l4 + 4736) & 0xFFFFFFFF);
do {
$t506 = __loadI64($l4 + 3904);
$t507 = ($t506 < 1);
if ($t507) { break 1; }
F61::run(($l4 + 3888) & 0xFFFFFFFF);
} while (false);
$t508 = __loadI64($l4 + 4744);
$l35 = $t508;
do {
do {
$t509 = __loadI64($l4 + 4752);
$l37 = $t509;
$t510 = ($l37 < 1);
if ($t510) { break 1; }
$l59 = __add64($l35, 6);
$t511 = __ltu64($l37, $l59);
if ($t511) { break 1; }
$t512 = __loadI32($l4 + 4736);
$l3 = ($t512 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t513 = __loadI3216U(0 + 303037);
__storeI3216($l3 + 4, $t513);
$t514 = __loadI32(0 + 303033);
__storeI32($l3, $t514);
__storeI64($l4 + 4744, $l59);
break 2;
} while (false);
__storeI64($l4 + 5072, $l37);
__storeI64($l4 + 5064, $l35);
$t515 = __loadI64($l4 + 4736);
__storeI64($l4 + 5056, $t515);
F301::run(($l4 + 104) & 0xFFFFFFFF, $l10, 303033, 6, 2401986447);
$t516 = __loadI64($l4 + 120);
__storeI64($l4 + 4752, $t516);
$t517 = __loadI64($l4 + 112);
__storeI64($l4 + 4744, $t517);
$t518 = __loadI64($l4 + 104);
__storeI64($l4 + 4736, $t518);
} while (false);
F300::run(($l4 + 4760) & 0xFFFFFFFF, ($l4 + 4736) & 0xFFFFFFFF);
do {
$t519 = __loadI64($l4 + 4776);
$t520 = ($t519 < 1);
if ($t520) { break 1; }
F61::run(($l4 + 4760) & 0xFFFFFFFF);
} while (false);
$t521 = __loadI64($l4 + 4744);
$l35 = $t521;
do {
do {
$t522 = __loadI64($l4 + 4752);
$l37 = $t522;
$t523 = ($l37 < 1);
if ($t523) { break 1; }
$l59 = __add64($l35, 8);
$t524 = __ltu64($l37, $l59);
if ($t524) { break 1; }
$t525 = __loadI32($l4 + 4736);
__storeI64((($t525 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF), 2467247383749468194);
__storeI64($l4 + 4744, $l59);
break 2;
} while (false);
__storeI64($l4 + 5048, $l37);
__storeI64($l4 + 5040, $l35);
$t526 = __loadI64($l4 + 4736);
__storeI64($l4 + 5032, $t526);
F301::run(($l4 + 80) & 0xFFFFFFFF, $l9, 303352, 8, 2401986447);
$t527 = __loadI64($l4 + 96);
__storeI64($l4 + 4752, $t527);
$t528 = __loadI64($l4 + 88);
__storeI64($l4 + 4744, $t528);
$t529 = __loadI64($l4 + 80);
__storeI64($l4 + 4736, $t529);
} while (false);
F300::run(($l4 + 4832) & 0xFFFFFFFF, ($l4 + 4736) & 0xFFFFFFFF);
do {
$t530 = ($l46 < 1);
if ($t530) { break 1; }
F61::run(($l4 + 4832) & 0xFFFFFFFF);
} while (false);
$t531 = __loadI64($l4 + 4744);
$l35 = $t531;
do {
do {
$t532 = __loadI64($l4 + 4752);
$l37 = $t532;
$t533 = ($l37 < 1);
if ($t533) { break 1; }
$l46 = __add64($l35, 10);
$t534 = __ltu64($l37, $l46);
if ($t534) { break 1; }
$t535 = __loadI32($l4 + 4736);
$l3 = ($t535 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t536 = __loadI3216U(0 + 303545);
__storeI3216($l3 + 8, $t536);
$t537 = __loadI64(0 + 303537);
__storeI64($l3, $t537);
__storeI64($l4 + 4744, $l46);
break 2;
} while (false);
__storeI64($l4 + 5024, $l37);
__storeI64($l4 + 5016, $l35);
$t538 = __loadI64($l4 + 4736);
__storeI64($l4 + 5008, $t538);
F301::run(($l4 + 56) & 0xFFFFFFFF, $l8, 303537, 10, 2401986447);
$t539 = __loadI64($l4 + 72);
__storeI64($l4 + 4752, $t539);
$t540 = __loadI64($l4 + 64);
__storeI64($l4 + 4744, $t540);
$t541 = __loadI64($l4 + 56);
__storeI64($l4 + 4736, $t541);
} while (false);
F300::run(($l4 + 4808) & 0xFFFFFFFF, ($l4 + 4736) & 0xFFFFFFFF);
do {
$t542 = ($l47 < 1);
if ($t542) { break 1; }
F61::run(($l4 + 4808) & 0xFFFFFFFF);
} while (false);
$t543 = __loadI64($l4 + 4744);
$l35 = $t543;
do {
do {
$t544 = __loadI64($l4 + 4752);
$l37 = $t544;
$t545 = ($l37 < 1);
if ($t545) { break 1; }
$l46 = __add64($l35, 16);
$t546 = __ltu64($l37, $l46);
if ($t546) { break 1; }
$t547 = __loadI32($l4 + 4736);
$l3 = ($t547 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t548 = __loadI64(0 + 303369);
__storeI64($l3 + 8, $t548);
$t549 = __loadI64(0 + 303361);
__storeI64($l3, $t549);
__storeI64($l4 + 4744, $l46);
break 2;
} while (false);
__storeI64($l4 + 5000, $l37);
__storeI64($l4 + 4992, $l35);
$t550 = __loadI64($l4 + 4736);
__storeI64($l4 + 4984, $t550);
F301::run(($l4 + 32) & 0xFFFFFFFF, $l7, 303361, 16, 2401986447);
$t551 = __loadI64($l4 + 48);
__storeI64($l4 + 4752, $t551);
$t552 = __loadI64($l4 + 40);
__storeI64($l4 + 4744, $t552);
$t553 = __loadI64($l4 + 32);
__storeI64($l4 + 4736, $t553);
} while (false);
F300::run(($l4 + 4784) & 0xFFFFFFFF, ($l4 + 4736) & 0xFFFFFFFF);
do {
$t554 = ($l53 < 1);
if ($t554) { break 1; }
F61::run(($l4 + 4784) & 0xFFFFFFFF);
} while (false);
$t555 = __loadI64($l4 + 4744);
$l35 = $t555;
do {
do {
$t556 = __loadI64($l4 + 4752);
$l37 = $t556;
$t557 = ($l37 < 1);
if ($t557) { break 1; }
$l46 = __add64($l35, 3);
$t558 = __ltu64($l37, $l46);
if ($t558) { break 1; }
$t559 = __loadI32($l4 + 4736);
$l3 = ($t559 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t560 = __loadI328U(0 + 278600);
__storeI328($l3 + 2, $t560);
$t561 = __loadI3216U(0 + 278598);
__storeI3216($l3, $t561);
__storeI64($l4 + 4744, $l46);
break 2;
} while (false);
__storeI64($l4 + 4976, $l37);
__storeI64($l4 + 4968, $l35);
$t562 = __loadI64($l4 + 4736);
__storeI64($l4 + 4960, $t562);
F301::run(($l4 + 8) & 0xFFFFFFFF, $l6, 278598, 3, 2401986447);
$t563 = __loadI64($l4 + 24);
__storeI64($l4 + 4752, $t563);
$t564 = __loadI64($l4 + 16);
__storeI64($l4 + 4744, $t564);
$t565 = __loadI64($l4 + 8);
__storeI64($l4 + 4736, $t565);
} while (false);
F89::run($l0, ($l4 + 4736) & 0xFFFFFFFF);
do {
$t566 = __loadI64($l4 + 4752);
$t567 = ($t566 < 1);
if ($t567) { break 1; }
F61::run(($l4 + 4736) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3880, 0);
__storeI64($l4 + 3872, 6);
__storeI32($l4 + 3868, 0);
__storeI32($l4 + 3864, 270936);
__storeI328($l4 + 3808, 0);
__storeI64($l4 + 3800, 0);
__storeI64($l4 + 3792, 7);
__storeI32($l4 + 3788, 0);
__storeI32($l4 + 3784, 269585);
F324::run($l0, ($l4 + 4936) & 0xFFFFFFFF, ($l57 * (0.5)) + ($l51 + $l40), ($l55 * (0.5)) + ($l52 + $l43), ($l4 + 3864) & 0xFFFFFFFF, ($l4 + 1424) & 0xFFFFFFFF, ($l4 + 3808) & 0xFFFFFFFF, $l45, ($l4 + 3784) & 0xFFFFFFFF);
$t568 = __loadI64($l4 + 4952);
$t569 = ($t568 > 0);
if ($t569) { break 2; }
break 3;
} while (false);
F38::run(1200993223, 65);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F61::run(($l4 + 4936) & 0xFFFFFFFF);
} while (false);
do {
$t570 = __loadI328U($l4 + 1424);
$t571 = ($t570 < 2);
if ($t571) { break 1; }
F292::run(($l4 + 1424) & 0xFFFFFFFF);
} while (false);
$t572 = __loadI64($l0 + 24);
$t573 = __ltu64($t572, 16777217);
if ($t573) { continue 3; }
} while (false);
$__bloodpdfEngineG0 = ($l4 + 5152) & 0xFFFFFFFF;
return;
} while (false);
F292::run(($l4 + 3272) & 0xFFFFFFFF);
continue 1;
}
}
}
