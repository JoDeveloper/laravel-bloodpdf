<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1063 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 3104) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F181::run(($l2 + 168) & 0xFFFFFFFF);
$t0 = __loadI32($l1 + 2844);
__storeI32($l2 + 3012, $t0);
do {
$t1 = __loadI64((($l1 + 1856) & 0xFFFFFFFF));
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = __loadI64($l1 + 1864);
__storeI64($l2 + 160, $t3);
$t4 = __loadI64($l1 + 1856);
__storeI64($l2 + 152, $t4);
$t5 = __loadI64($l1 + 1848);
__storeI64($l2 + 144, $t5);
F601::run(($l2 + 144) & 0xFFFFFFFF);
$t6 = __loadI32($l2 + 2016);
$t7 = __loadI64($l2 + 2024);
$t8 = __loadI64($l2 + 2032);
F69::run($t6, $t7, $t8);
$t9 = __loadI64($l2 + 160);
__storeI64($l2 + 2032, $t9);
$t10 = __loadI64($l2 + 152);
__storeI64($l2 + 2024, $t10);
$t11 = __loadI64($l2 + 144);
__storeI64($l2 + 2016, $t11);
} while (false);
$t12 = __loadF64($l1 + 2656);
__storeF64($l2 + 2824, $t12);
$t13 = __loadF64($l1 + 2648);
__storeF64($l2 + 2816, $t13);
$t14 = __loadF64($l1 + 2640);
__storeF64($l2 + 2808, $t14);
$t15 = __loadF64($l1 + 2632);
__storeF64($l2 + 2800, $t15);
$t16 = __loadI3216U($l1 + 2828);
__storeI3216($l2 + 2996, $t16);
$t17 = __loadF64($l1 + 2776);
__storeF64($l2 + 2944, $t17);
$t18 = __loadF64($l1 + 2784);
__storeF64($l2 + 2952, $t18);
$t19 = __loadI3216U($l1 + 2915);
__storeI3216($l2 + 3083, $t19);
$t20 = __loadI32($l1 + 2865);
__storeI32($l2 + 3033, $t20);
$t21 = __loadI328U($l1 + 2912);
__storeI328($l2 + 3080, $t21);
$t22 = __loadI3216U($l1 + 2869);
__storeI3216($l2 + 3037, $t22);
$t23 = __loadI64($l1 + 1696);
__storeI64($l2 + 136, $t23);
$t24 = __loadI64($l1 + 1688);
__storeI64($l2 + 128, $t24);
$t25 = __loadI64($l1 + 1680);
__storeI64($l2 + 120, $t25);
F1906::run(($l2 + 120) & 0xFFFFFFFF);
$l3 = ($l2 + 1848) & 0xFFFFFFFF;
do {
$t26 = __loadI64($l2 + 1864);
$t27 = ($t26 === 0);
if ($t27) { break 1; }
$t28 = __loadI6432U($l2 + 1848);
F70::run($t28);
} while (false);
$t29 = __loadI64($l2 + 136);
__storeI64($l3 + 16, $t29);
$t30 = __loadI64($l2 + 128);
__storeI64($l3 + 8, $t30);
$t31 = __loadI64($l2 + 120);
__storeI64($l3, $t31);
$t32 = __loadF64($l1 + 2664);
__storeF64($l2 + 2832, $t32);
$t33 = __loadF64($l1 + 2792);
__storeF64($l2 + 2960, $t33);
$t34 = __loadI328U($l1 + 2871);
__storeI328($l2 + 3039, $t34);
$t35 = __loadF64($l1 + 2672);
__storeF64($l2 + 2840, $t35);
$t36 = __loadI3216U($l1 + 2872);
__storeI3216($l2 + 3040, $t36);
$t37 = __loadI64($l1 + 2200);
__storeI64($l2 + 2368, $t37);
$t38 = __loadI64($l1 + 2192);
__storeI64($l2 + 2360, $t38);
$t39 = __loadI64($l1 + 2184);
__storeI64($l2 + 2352, $t39);
$t40 = __loadI328U($l1 + 2857);
__storeI328($l2 + 3025, $t40);
$t41 = __loadI328U($l1 + 2917);
__storeI328($l2 + 3085, $t41);
do {
$t42 = __loadI64((($l1 + 2224) & 0xFFFFFFFF));
$l4 = $t42;
$t43 = __loadI64((($l1 + 2216) & 0xFFFFFFFF));
$t44 = (((($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $t43) === 0);
if ($t44) { break 1; }
$t45 = __loadI64($l1 + 2224);
$l4 = $t45;
__storeI64($l2 + 112, $l4);
$t46 = __loadI64($l1 + 2216);
__storeI64($l2 + 104, $t46);
$t47 = __loadI64($l1 + 2208);
__storeI64($l2 + 96, $t47);
do {
do {
$t48 = ($l4 > 0);
if ($t48) { break 1; }
$t49 = ($l4 !== -5764607523034234880);
if ($t49) { break 2; }
} while (false);
F179::run(($l2 + 96) & 0xFFFFFFFF);
} while (false);
$l3 = ($l2 + 2376) & 0xFFFFFFFF;
do {
$t50 = __loadI64($l2 + 2392);
$t51 = ($t50 < 1);
if ($t51) { break 1; }
F61::run($l3);
} while (false);
$t52 = __loadI64($l2 + 112);
__storeI64($l3 + 16, $t52);
$t53 = __loadI64($l2 + 104);
__storeI64($l3 + 8, $t53);
$t54 = __loadI64($l2 + 96);
__storeI64($l3, $t54);
} while (false);
do {
$t55 = __loadI64((($l1 + 2248) & 0xFFFFFFFF));
$l4 = $t55;
$t56 = __loadI64((($l1 + 2240) & 0xFFFFFFFF));
$t57 = (((($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $t56) === 0);
if ($t57) { break 1; }
$t58 = __loadI64($l1 + 2248);
$l4 = $t58;
__storeI64($l2 + 88, $l4);
$t59 = __loadI64($l1 + 2240);
__storeI64($l2 + 80, $t59);
$t60 = __loadI64($l1 + 2232);
__storeI64($l2 + 72, $t60);
do {
do {
$t61 = ($l4 > 0);
if ($t61) { break 1; }
$t62 = ($l4 !== -5764607523034234880);
if ($t62) { break 2; }
} while (false);
F179::run(($l2 + 72) & 0xFFFFFFFF);
} while (false);
$l3 = ($l2 + 2400) & 0xFFFFFFFF;
do {
$t63 = __loadI64($l2 + 2416);
$t64 = ($t63 < 1);
if ($t64) { break 1; }
F61::run($l3);
} while (false);
$t65 = __loadI64($l2 + 88);
__storeI64($l3 + 16, $t65);
$t66 = __loadI64($l2 + 80);
__storeI64($l3 + 8, $t66);
$t67 = __loadI64($l2 + 72);
__storeI64($l3, $t67);
} while (false);
$t68 = __loadI328U($l1 + 2908);
__storeI328($l2 + 3076, $t68);
$t69 = __loadI3216U($l1 + 2884);
__storeI3216($l2 + 3052, $t69);
do {
$t70 = __loadI64((($l1 + 1888) & 0xFFFFFFFF));
$l4 = $t70;
$t71 = __loadI64((($l1 + 1880) & 0xFFFFFFFF));
$t72 = (((($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $t71) === 0);
if ($t72) { break 1; }
$t73 = __loadI64($l1 + 1888);
$l4 = $t73;
__storeI64($l2 + 64, $l4);
$t74 = __loadI64($l1 + 1880);
__storeI64($l2 + 56, $t74);
$t75 = __loadI64($l1 + 1872);
__storeI64($l2 + 48, $t75);
do {
do {
$t76 = ($l4 > 0);
if ($t76) { break 1; }
$t77 = ($l4 !== -5764607523034234880);
if ($t77) { break 2; }
} while (false);
F179::run(($l2 + 48) & 0xFFFFFFFF);
} while (false);
$l3 = ($l2 + 2040) & 0xFFFFFFFF;
do {
$t78 = __loadI64($l2 + 2056);
$t79 = ($t78 < 1);
if ($t79) { break 1; }
F61::run($l3);
} while (false);
$t80 = __loadI64($l2 + 64);
__storeI64($l3 + 16, $t80);
$t81 = __loadI64($l2 + 56);
__storeI64($l3 + 8, $t81);
$t82 = __loadI64($l2 + 48);
__storeI64($l3, $t82);
} while (false);
do {
$t83 = __loadI64((($l1 + 1912) & 0xFFFFFFFF));
$l4 = $t83;
$t84 = __loadI64((($l1 + 1904) & 0xFFFFFFFF));
$t85 = (((($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $t84) === 0);
if ($t85) { break 1; }
$t86 = __loadI64($l1 + 1912);
$l4 = $t86;
__storeI64($l2 + 40, $l4);
$t87 = __loadI64($l1 + 1904);
__storeI64($l2 + 32, $t87);
$t88 = __loadI64($l1 + 1896);
__storeI64($l2 + 24, $t88);
do {
do {
$t89 = ($l4 > 0);
if ($t89) { break 1; }
$t90 = ($l4 !== -5764607523034234880);
if ($t90) { break 2; }
} while (false);
F179::run(($l2 + 24) & 0xFFFFFFFF);
} while (false);
$l3 = ($l2 + 2064) & 0xFFFFFFFF;
do {
$t91 = __loadI64($l2 + 2080);
$t92 = ($t91 < 1);
if ($t92) { break 1; }
F61::run($l3);
} while (false);
$t93 = __loadI64($l2 + 40);
__storeI64($l3 + 16, $t93);
$t94 = __loadI64($l2 + 32);
__storeI64($l3 + 8, $t94);
$t95 = __loadI64($l2 + 24);
__storeI64($l3, $t95);
} while (false);
$t96 = __loadI328U($l1 + 2834);
__storeI328($l2 + 3002, $t96);
$t97 = __loadI32($l1 + 2830);
__storeI32($l2 + 2998, $t97);
$t98 = __loadI328U($l1 + 2893);
__storeI328($l2 + 3061, $t98);
$t99 = __loadF64($l1 + 2728);
__storeF64($l2 + 2896, $t99);
$t100 = __loadF64($l1 + 2736);
__storeF64($l2 + 2904, $t100);
$t101 = __loadI328U($l1 + 2895);
__storeI328($l2 + 3063, $t101);
$t102 = __loadI64($l1 + 2812);
__storeI64($l2 + 2980, $t102);
$t103 = __loadI32($l1 + 2878);
__storeI32($l2 + 3046, $t103);
$t104 = __loadI328U($l1 + 2882);
__storeI328($l2 + 3050, $t104);
$t105 = __loadI328U($l1 + 2883);
__storeI328($l2 + 3051, $t105);
$t106 = __loadI328U($l1 + 2920);
__storeI328($l2 + 3088, $t106);
do {
$t107 = __loadI64((($l1 + 2360) & 0xFFFFFFFF));
$t108 = ($t107 === 0);
if ($t108) { break 1; }
$t109 = __loadI64($l1 + 2368);
__storeI64($l2 + 16, $t109);
$t110 = __loadI64($l1 + 2360);
__storeI64($l2 + 8, $t110);
$t111 = __loadI64($l1 + 2352);
__storeI64($l2, $t111);
F601::run($l2);
$t112 = __loadI32($l2 + 2520);
$t113 = __loadI64($l2 + 2528);
$t114 = __loadI64($l2 + 2536);
F69::run($t112, $t113, $t114);
$t115 = __loadI64($l2 + 16);
__storeI64($l2 + 2536, $t115);
$t116 = __loadI64($l2 + 8);
__storeI64($l2 + 2528, $t116);
$t117 = __loadI64($l2);
__storeI64($l2 + 2520, $t117);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l2 + 168) & 0xFFFFFFFF, 2936);
$__bloodpdfEngineG0 = ($l2 + 3104) & 0xFFFFFFFF;
}
}
