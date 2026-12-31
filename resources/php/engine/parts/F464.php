<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F464 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l4 = ($__bloodpdfEngineG0 - 3552) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__fill($__bloodpdfEngineM, ($l4 + 808) & 0xFFFFFFFF, 0, 120);
$t0 = __loadI328U($l3);
$l5 = $t0;
__storeI328($l3, 0);
do {
do {
do {
do {
$t1 = $l5;
if ($t1) { break 1; }
$t2 = __loadI32($l1);
$l3 = $t2;
$t3 = __loadI64($l1 + 8);
$l6 = $t3;
break 2;
} while (false);
$l5 = ($l3 + 8) & 0xFFFFFFFF;
$t4 = __loadI32($l3 + 592);
$t5 = __loadI64($l3 + 600);
$l7 = $t5;
$t6 = __loadI32($l1);
$l3 = $t6;
$t7 = __loadI64($l1 + 8);
$l6 = $t7;
$t8 = F667::run((($l7 === 0)) ? 437376 : $t4, $l7, (($l6 === 0)) ? 437376 : $l3, $l6);
$t9 = $t8 & 1;
if ($t9) { break 2; }
F668::run($l5);
} while (false);
$l8 = 0;
__storeI64($l4 + 2600, 0);
__storeI64($l4 + 1416, 0);
__fill($__bloodpdfEngineM, ($l4 + 1048) & 0xFFFFFFFF, 0, 128);
$l5 = (int)(($l6 === 0));
$t10 = __loadF64($l2 + 224);
$l9 = $t10;
$t11 = __loadF64($l2 + 216);
$l10 = $t11;
do {
do {
$t12 = __loadI328U($l2 + 274);
$t13 = ($t12 !== 1);
if ($t13) { break 1; }
$t14 = (((int)(($l10 < $l9))) === 0);
if ($t14) { break 1; }
$l11 = $l9;
$l9 = $l10;
break 2;
} while (false);
$l11 = $l10;
} while (false);
$l12 = 1000;
$l13 = ($l5) ? 437376 : $l3;
$l3 = $l13;
$l5 = 0;
$l14 = 0;
$l7 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t15 = ($l6 === $l7);
if ($t15) { break 2; }
F573::run(($l4 + 2480) & 0xFFFFFFFF, $l3, $l12, $l11, $l9);
__copy($__bloodpdfEngineM, ($l4 + 2360) & 0xFFFFFFFF, ($l4 + 2480) & 0xFFFFFFFF, 120);
__fill($__bloodpdfEngineM, ($l4 + 2480) & 0xFFFFFFFF, 0, 120);
$t16 = __loadI32($l4 + 2600);
$l12 = $t16;
do {
$t17 = __ltu64($l7, $l8);
if ($t17) { break 1; }
F68::run(($l4 + 136) & 0xFFFFFFFF, $l14, $l7, $l8, 120, 2286205619);
$t18 = __loadI32($l4 + 136);
$l14 = $t18;
$t19 = __loadI64($l4 + 144);
$l8 = $t19;
} while (false);
__copy($__bloodpdfEngineM, ($l14 + $l5) & 0xFFFFFFFF, ($l4 + 2360) & 0xFFFFFFFF, 120);
$l7 = __add64($l7, 1);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$l5 = ($l5 + 120) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l15 = ($l2 + 72) & 0xFFFFFFFF;
do {
do {
$t20 = __loadI64((($l2 + 88) & 0xFFFFFFFF));
$l7 = $t20;
$t21 = __loadI64((($l2 + 80) & 0xFFFFFFFF));
$l16 = (int)((((($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $t21) === 0));
$t22 = ($l16 === 0);
if ($t22) { break 1; }
$l7 = $l6;
break 2;
} while (false);
F573::run(($l4 + 2232) & 0xFFFFFFFF, $l15, $l12, $l11, $l9);
__copy($__bloodpdfEngineM, ($l4 + 2112) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 120);
do {
$t23 = __ltu64($l6, $l8);
if ($t23) { break 1; }
F68::run(($l4 + 120) & 0xFFFFFFFF, $l14, $l6, $l8, 120, 2286205619);
$t24 = __loadI32($l4 + 120);
$l14 = $t24;
$t25 = __loadI64($l4 + 128);
$l8 = $t25;
} while (false);
__copy($__bloodpdfEngineM, ($l14 + (__mul32((($l6 & 0xFFFFFFFF)), 120))) & 0xFFFFFFFF, ($l4 + 2112) & 0xFFFFFFFF, 120);
$l7 = __add64($l6, 1);
} while (false);
F574::run(($l4 + 1992) & 0xFFFFFFFF, $l14, $l7);
F575::run($l14, $l7, $l8);
$t26 = __loadF64($l2 + 264);
$l10 = $t26;
F484::run(($l4 + 1424) & 0xFFFFFFFF, ($l4 + 1992) & 0xFFFFFFFF, $l2);
$t27 = __loadF64($l4 + 1896);
$l17 = (($l10 != $l10)) ? (1.0) : ((($l10 < (0.1))) ? (0.1) : ((($l10 > (2.0))) ? (2.0) : $l10));
$l10 = __fdiv($t27, $l17);
do {
do {
$t28 = __loadF64($l4 + 1888);
$l18 = __fdiv($t28, $l17);
$t29 = ((\abs(($l18 - $l11))) > (0.5));
if ($t29) { break 1; }
$t30 = ((\abs(($l10 - $l9))) > (0.5));
if ($t30) { break 1; }
F486::run(($l4 + 1424) & 0xFFFFFFFF);
break 2;
} while (false);
$l5 = 1000;
$l8 = 0;
$l3 = 0;
$l12 = 0;
$l7 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t31 = ($l6 === $l7);
if ($t31) { break 2; }
F573::run(($l4 + 1296) & 0xFFFFFFFF, $l13, $l5, $l18, $l10);
__copy($__bloodpdfEngineM, ($l4 + 1176) & 0xFFFFFFFF, ($l4 + 1296) & 0xFFFFFFFF, 120);
__fill($__bloodpdfEngineM, ($l4 + 1296) & 0xFFFFFFFF, 0, 120);
$t32 = __loadI32($l4 + 1416);
$l5 = $t32;
do {
$t33 = __ltu64($l7, $l8);
if ($t33) { break 1; }
F68::run(($l4 + 104) & 0xFFFFFFFF, $l12, $l7, $l8, 120, 2286205619);
$t34 = __loadI32($l4 + 104);
$l12 = $t34;
$t35 = __loadI64($l4 + 112);
$l8 = $t35;
} while (false);
__copy($__bloodpdfEngineM, ($l12 + $l3) & 0xFFFFFFFF, ($l4 + 1176) & 0xFFFFFFFF, 120);
$l7 = __add64($l7, 1);
$l13 = ($l13 + 24) & 0xFFFFFFFF;
$l3 = ($l3 + 120) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t36 = $l16;
if ($t36) { break 1; }
F573::run(($l4 + 1048) & 0xFFFFFFFF, $l15, $l5, $l18, $l10);
__copy($__bloodpdfEngineM, ($l4 + 928) & 0xFFFFFFFF, ($l4 + 1048) & 0xFFFFFFFF, 120);
do {
$t37 = __ltu64($l6, $l8);
if ($t37) { break 1; }
F68::run(($l4 + 88) & 0xFFFFFFFF, $l12, $l6, $l8, 120, 2286205619);
$t38 = __loadI32($l4 + 88);
$l12 = $t38;
$t39 = __loadI64($l4 + 96);
$l8 = $t39;
} while (false);
__copy($__bloodpdfEngineM, ($l12 + (__mul32((($l6 & 0xFFFFFFFF)), 120))) & 0xFFFFFFFF, ($l4 + 928) & 0xFFFFFFFF, 120);
$l6 = __add64($l6, 1);
} while (false);
F574::run(($l4 + 2608) & 0xFFFFFFFF, $l12, $l6);
F575::run($l12, $l6, $l8);
F394::run(($l4 + 1992) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l4 + 1992) & 0xFFFFFFFF, ($l4 + 2608) & 0xFFFFFFFF, 120);
do {
$t40 = ($l17 == (1.0));
if ($t40) { break 1; }
$t41 = __loadF64($l4 + 1896);
$l9 = $t41;
$t42 = __loadF64($l4 + 1888);
$l11 = $t42;
F486::run(($l4 + 1424) & 0xFFFFFFFF);
$t43 = __loadI64($l4 + 2024);
$l7 = $t43;
$t44 = ($l7 === 0);
if ($t44) { break 2; }
$t45 = __loadI32($l4 + 1992);
$t46 = __loadI64($l4 + 2000);
$l6 = $t46;
$l3 = (($l6 === 0)) ? 437376 : $t45;
$t47 = F669::run($l3, $l6, $l11, $l9);
$l17 = $t47;
F670::run(($l4 + 3528) & 0xFFFFFFFF, $l3, $l6);
$t48 = __loadI32($l4 + 3528);
$l13 = $t48;
$t49 = __loadI64($l4 + 3536);
$l8 = $t49;
$l5 = (($l8 === 0)) ? 437376 : $l13;
$t50 = __loadI32($l4 + 2016);
$l3 = $t50;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t51 = ($l7 === 0);
if ($t51) { break 2; }
do {
$t52 = __loadI64((($l3 + 752) & 0xFFFFFFFF));
$l6 = $t52;
$t53 = __loadI64((($l3 + 744) & 0xFFFFFFFF));
$t54 = (((($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $t53) === 0);
if ($t54) { break 1; }
F671::run(($l4 + 2608) & 0xFFFFFFFF, ($l3 + 712) & 0xFFFFFFFF, ($l3 + 736) & 0xFFFFFFFF, $l5, $l8, $l17, $l11, $l9);
F672::run($l3);
__copy($__bloodpdfEngineM, $l3, ($l4 + 2608) & 0xFFFFFFFF, 920);
} while (false);
$l7 = __add64($l7, -1);
$l3 = ($l3 + 920) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t55 = __loadI64($l4 + 3544);
F69::run($l13, $l8, $t55);
break 2;
} while (false);
F486::run(($l4 + 1424) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2612, 0);
__storeI32($l4 + 2608, 309776);
__storeI64($l4 + 2620, 0);
$l19 = 0;
__storeI32($l4 + 2628, 0);
F673::run(($l4 + 72) & 0xFFFFFFFF, ($l4 + 1992) & 0xFFFFFFFF, $l2, 0, ($l4 + 2608) & 0xFFFFFFFF);
$t56 = __loadF64($l4 + 80);
$l9 = $t56;
$t57 = __loadF64($l4 + 72);
$l11 = $t57;
__copy($__bloodpdfEngineM, ($l4 + 808) & 0xFFFFFFFF, ($l4 + 1992) & 0xFFFFFFFF, 120);
$t58 = __loadI32($l4 + 808);
$l16 = $t58;
$t59 = __loadI32($l4 + 812);
$l20 = $t59;
$t60 = __loadI64($l4 + 816);
$l21 = $t60;
$t61 = __loadI64($l4 + 824);
$l22 = $t61;
__copy($__bloodpdfEngineM, ($l4 + 712) & 0xFFFFFFFF, ((($l4 + 808) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF, 96);
$l23 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t62 = ($l23 === $l21);
if ($t62) { break 2; }
$l24 = __add64($l23, 1);
$l2 = ($l16 + (__mul32((($l23 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t63 = __loadI64($l2 + 32);
$l25 = $t63;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t64 = (((int)(($l25 === 0))) === 0);
if ($t64) { break 1; }
$l23 = $l24;
continue 3;
} while (false);
do {
do {
$t65 = __loadI32($l2 + 24);
$l3 = ($t65 + $l5) & 0xFFFFFFFF;
$l12 = ($l3 + 16) & 0xFFFFFFFF;
$t66 = __loadI64($l12);
$l7 = $t66;
$l6 = (__shru64($l7, 56)) & 31;
$l14 = ($l3 + 8) & 0xFFFFFFFF;
$t67 = __loadI64($l14);
$l8 = $t67;
$l13 = (int)(($l7 < -6917529027641081856));
$t68 = ((($l13) ? $l6 : $l8) !== 5);
if ($t68) { break 1; }
$t69 = __loadI32($l3);
$t70 = F20::run(($l13) ? $l3 : $t69, 264993, 5);
$t71 = $t70;
if ($t71) { break 1; }
F59::run(($l4 + 48) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF);
__storeI64($l4 + 1440, 0);
__storeI64($l4 + 1432, 8);
__storeI32($l4 + 1428, 0);
__storeI32($l4 + 1424, 270162);
$t72 = __loadI64($l4 + 64);
$l7 = $t72;
__storeI64($l4 + 2624, $l7);
$t73 = __loadI64($l4 + 56);
__storeI64($l4 + 2616, $t73);
$t74 = __loadI64($l4 + 48);
__storeI64($l4 + 2608, $t74);
$t75 = F674::run(($l4 + 2608) & 0xFFFFFFFF, ($l4 + 1424) & 0xFFFFFFFF);
$l13 = $t75;
do {
$t76 = ($l7 < 1);
if ($t76) { break 1; }
F61::run(($l4 + 2608) & 0xFFFFFFFF);
} while (false);
$t77 = $l13 & 1;
if ($t77) { break 2; }
$t78 = __loadI64($l12);
$l7 = $t78;
$l6 = (__shru64($l7, 56)) & 31;
$t79 = __loadI64($l14);
$l8 = $t79;
} while (false);
do {
$l13 = (int)(($l7 < -6917529027641081856));
$t80 = ((($l13) ? $l6 : $l8) !== 8);
if ($t80) { break 1; }
$t81 = __loadI32($l3);
$t82 = __loadI64((($l13) ? $l3 : $t81));
$t83 = ($t82 !== 7957695015293251440);
if ($t83) { break 1; }
F59::run(($l4 + 24) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF);
$t84 = __loadI64($l4 + 40);
$l6 = $t84;
__storeI64($l4 + 2496, $l6);
$t85 = __loadI64($l4 + 32);
__storeI64($l4 + 2488, $t85);
$t86 = __loadI64($l4 + 24);
__storeI64($l4 + 2480, $t86);
F60::run($l4, ($l4 + 2480) & 0xFFFFFFFF);
$t87 = __loadI64($l4 + 16);
$l7 = $t87;
$t88 = __loadI64($l4 + 8);
$l8 = $t88;
$t89 = __loadI32($l4 + 4);
$l13 = $t89;
$t90 = __loadI32($l4);
$l15 = $t90;
do {
$t91 = ($l6 < 1);
if ($t91) { break 1; }
F61::run(($l4 + 2480) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2240, $l8);
__storeI32($l4 + 2236, $l13);
__storeI32($l4 + 2232, $l15);
__storeI64($l4 + 1312, 0);
__storeI64($l4 + 1304, 8);
__storeI32($l4 + 1300, 0);
__storeI32($l4 + 1296, 302620);
__storeI64($l4 + 2248, $l7);
$t92 = F165::run(($l4 + 2232) & 0xFFFFFFFF, ($l4 + 1296) & 0xFFFFFFFF);
$l13 = $t92;
do {
$t93 = ($l7 < 1);
if ($t93) { break 1; }
F61::run(($l4 + 2232) & 0xFFFFFFFF);
} while (false);
$t94 = $l13 & 1;
if ($t94) { break 2; }
$t95 = __loadI64($l12);
$l7 = $t95;
$l6 = (__shru64($l7, 56)) & 31;
$t96 = __loadI64($l14);
$l8 = $t96;
} while (false);
do {
$l13 = (int)(($l7 < -6917529027641081856));
$t97 = ((($l13) ? $l6 : $l8) !== 7);
if ($t97) { break 1; }
$t98 = __loadI32($l3);
$t99 = F20::run(($l13) ? $l3 : $t98, 264112, 7);
$t100 = $t99;
if ($t100) { break 1; }
__storeI64($l4 + 1064, 0);
__storeI64($l4 + 1056, 14);
__storeI32($l4 + 1052, 0);
__storeI32($l4 + 1048, 266299);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$t101 = F210::run($l3, ($l4 + 1048) & 0xFFFFFFFF);
$t102 = $t101 & 1;
if ($t102) { break 2; }
__storeI64($l4 + 2376, 0);
__storeI64($l4 + 2368, 11);
__storeI32($l4 + 2364, 0);
__storeI32($l4 + 2360, 263462);
$t103 = F210::run($l3, ($l4 + 2360) & 0xFFFFFFFF);
$t104 = $t103 & 1;
if ($t104) { break 2; }
} while (false);
$l25 = __add64($l25, -1);
$l5 = ($l5 + 56) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
break;
}
$l19 = (int)(__ltu64($l23, $l21));
} while (false);
F675::run(($l4 + 248) & 0xFFFFFFFF, ($l4 + 808) & 0xFFFFFFFF);
do {
$t105 = __loadI328U($l4 + 710);
$t106 = $t105;
if ($t106) { break 1; }
F471::run($l16, $l21, $l22);
$l21 = 0;
$l16 = 0;
$l20 = 0;
$l22 = 0;
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 152) & 0xFFFFFFFF, ($l4 + 712) & 0xFFFFFFFF, 96);
__storeI64($l0 + 480, $l22);
__storeI64($l0 + 472, $l21);
__storeI32($l0 + 468, $l20);
__storeI32($l0 + 464, $l16);
__copy($__bloodpdfEngineM, ($l0 + 488) & 0xFFFFFFFF, ($l4 + 152) & 0xFFFFFFFF, 96);
__storeF64($l0 + 632, $l9);
__storeF64($l0 + 624, $l11);
__storeF64($l0 + 616, $l10);
__storeF64($l0 + 608, $l18);
__storeI328($l0 + 640, $l19);
$t107 = __loadI64($l1 + 16);
__storeI64($l0 + 600, $t107);
$t108 = __loadI64($l1 + 8);
__storeI64($l0 + 592, $t108);
$t109 = __loadI64($l1);
__storeI64($l0 + 584, $t109);
__copy($__bloodpdfEngineM, $l0, ($l4 + 248) & 0xFFFFFFFF, 464);
break 2;
} while (false);
$t110 = __loadI32($l1);
$t111 = __loadI64($l1 + 8);
$t112 = __loadI64($l1 + 16);
F69::run($t110, $t111, $t112);
__copy($__bloodpdfEngineM, $l0, $l5, 648);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 3552) & 0xFFFFFFFF;
}
}
