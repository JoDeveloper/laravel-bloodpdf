<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F748 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__bloodpdfEngineG0 - 720) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
$l5 = 0;
$l6 = 1097345;
$l7 = 0;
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
do {
$l1 = $l1 & 255;
$t0 = $l1;
if ($t0 === 0) { break 20; } elseif ($t0 === 1) { break 7; } elseif ($t0 === 2) { break 8; } elseif ($t0 === 3) { break 9; } elseif ($t0 === 4) { break 18; } elseif ($t0 === 5) { break 1; } elseif ($t0 === 6) { break 12; } elseif ($t0 === 7) { break 13; } elseif ($t0 === 8) { break 14; } elseif ($t0 === 9) { break 15; } elseif ($t0 === 10) { break 2; } elseif ($t0 === 11) { break 3; } elseif ($t0 === 12) { break 4; } elseif ($t0 === 13) { break 5; } elseif ($t0 === 14) { break 6; } elseif ($t0 === 15) { break 16; } elseif ($t0 === 16) { break 17; } elseif ($t0 === 17) { break 3; } elseif ($t0 === 18) { break 10; } elseif ($t0 === 19) { break 11; } elseif ($t0 === 20) { break 20; } else { break 20; }
} while (false);
$t1 = ((($l2 + 9) & 0xFFFFFFFF) >= 19);
if ($t1) { break 17; }
__storeI64($l3 + 664, 0);
__storeI64($l3 + 656, 0);
__storeI64($l3 + 648, 0);
do {
do {
$t2 = (__s32($l2) > __s32(4294967295));
if ($t2) { break 1; }
F99::run(($l3 + 648) & 0xFFFFFFFF, 45);
F99::run(($l3 + 648) & 0xFFFFFFFF, 48);
$l2 = (0 - $l2) & 0xFFFFFFFF;
break 2;
} while (false);
F99::run(($l3 + 648) & 0xFFFFFFFF, 48);
} while (false);
F99::run(($l3 + 648) & 0xFFFFFFFF, ($l2 + 48) & 0xFFFFFFFF);
F267::run(($l3 + 24) & 0xFFFFFFFF, ($l3 + 648) & 0xFFFFFFFF);
$t3 = __loadI64($l3 + 40);
$l7 = $t3;
$t4 = __loadI64($l3 + 32);
$l4 = $t4;
$t5 = __loadI32($l3 + 28);
$l5 = $t5;
$t6 = __loadI32($l3 + 24);
$l6 = $t6;
break 19;
} while (false);
$t7 = (__s32($l2) <= __s32(0));
if ($t7) { break 16; }
__storeI64($l3 + 712, 0);
__storeI64($l3 + 704, 0);
__storeI64($l3 + 696, 0);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = ($l2 === 0);
if ($t8) { break 2; }
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t9 = $l2;
$l2 = __divu($l2, 24);
$l6 = ($t9 + (__mul32($l2, 4294967272))) & 0xFFFFFFFF;
F133::run(($l3 + 696) & 0xFFFFFFFF, ((($l6 + ((int)(($l6 > 16)))) & 0xFFFFFFFF) + 945) & 0xFFFFFFFF);
continue 1;
}
} while (false);
__storeI64($l3 + 688, 0);
__storeI64($l3 + 680, 0);
__storeI64($l3 + 672, 0);
$t10 = __loadI64($l3 + 704);
$l4 = $t10;
$t11 = __loadI32($l3 + 696);
$l6 = $t11;
$l2 = ((((((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $l6) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t12 = ($l4 === 0);
if ($t12) { break 2; }
$t13 = __loadI32($l2);
F953::run(($l3 + 672) & 0xFFFFFFFF, $t13);
$l2 = ($l2 + 4294967292) & 0xFFFFFFFF;
$l4 = __add64($l4, -1);
continue 1;
}
} while (false);
do {
$t14 = __loadI64($l3 + 712);
$t15 = ($t14 === 0);
if ($t15) { break 1; }
F85::run($l6);
} while (false);
F267::run(($l3 + 144) & 0xFFFFFFFF, ($l3 + 672) & 0xFFFFFFFF);
$t16 = __loadI64($l3 + 160);
$l7 = $t16;
$t17 = __loadI64($l3 + 152);
$l4 = $t17;
$t18 = __loadI32($l3 + 148);
$l5 = $t18;
$t19 = __loadI32($l3 + 144);
$l6 = $t19;
break 18;
} while (false);
F1999::run(($l3 + 192) & 0xFFFFFFFF, $l2);
__storeI64($l3 + 600, 0);
__storeI64($l3 + 608, 0);
__storeI64($l3 + 616, 0);
$t20 = __loadI64($l3 + 208);
$l7 = $t20;
__storeI64($l3 + 640, $l7);
$t21 = __loadI64($l3 + 200);
$l4 = $t21;
__storeI64($l3 + 632, $l4);
$t22 = __loadI32($l3 + 196);
__storeI32($l3 + 628, $t22);
$t23 = __loadI32($l3 + 192);
$l2 = $t23;
__storeI32($l3 + 624, $l2);
$l6 = (int)(($l7 < -6917529027641081856));
$l4 = ($l6) ? ((__shru64($l7, 56)) & 31) : $l4;
$l2 = ($l6) ? (($l3 + 624) & 0xFFFFFFFF) : $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t24 = ($l4 === 0);
if ($t24) { break 1; }
$t25 = __loadI328U($l2);
$l6 = $t25;
$t26 = ($l6 !== 45);
if ($t26) { break 2; }
F99::run(($l3 + 600) & 0xFFFFFFFF, 45);
break 3;
} while (false);
do {
$t27 = ($l7 < 1);
if ($t27) { break 1; }
F64::run(($l3 + 624) & 0xFFFFFFFF);
} while (false);
F267::run(($l3 + 168) & 0xFFFFFFFF, ($l3 + 600) & 0xFFFFFFFF);
$t28 = __loadI64($l3 + 184);
$l7 = $t28;
$t29 = __loadI64($l3 + 176);
$l4 = $t29;
$t30 = __loadI32($l3 + 172);
$l5 = $t30;
$t31 = __loadI32($l3 + 168);
$l6 = $t31;
break 20;
} while (false);
$l5 = ($l6 + 4294967248) & 0xFFFFFFFF;
$t32 = (($l5 & 255) > 9);
if ($t32) { break 1; }
do {
$t33 = ($l1 !== 11);
if ($t33) { break 1; }
__storeI64($l3 + 520, 0);
__storeI64($l3 + 512, 30);
__storeI32($l3 + 508, 0);
__storeI32($l3 + 504, 1048967);
F2033::run(($l3 + 600) & 0xFFFFFFFF, ($l3 + 504) & 0xFFFFFFFF, $l5 & 255, 3);
break 2;
} while (false);
F99::run(($l3 + 600) & 0xFFFFFFFF, 217);
F99::run(($l3 + 600) & 0xFFFFFFFF, ($l6 + 112) & 0xFFFFFFFF);
} while (false);
$l4 = __add64($l4, -1);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t34 = ((($l2 + 4294967295) & 0xFFFFFFFF) >= 9999);
if ($t34) { break 14; }
__storeI64($l3 + 592, 0);
__storeI64($l3 + 584, 0);
__storeI64($l3 + 576, 0);
$l1 = $l2 & 65535;
$l8 = __divu($l1, 10);
$l6 = __remu($l8, 10);
$l5 = __remu(((__divu($l1, 100)) & 255), 10);
do {
$t35 = ($l2 < 1000);
if ($t35) { break 1; }
F953::run(($l3 + 576) & 0xFFFFFFFF, ((__divu($l1, 1000)) + 1355) & 0xFFFFFFFF);
} while (false);
$l1 = __mul32($l8, 4294967286);
do {
$t36 = ($l5 === 0);
if ($t36) { break 1; }
F953::run(($l3 + 576) & 0xFFFFFFFF, ($l5 + 1346) & 0xFFFFFFFF);
} while (false);
$l2 = ($l1 + $l2) & 0xFFFFFFFF;
do {
$t37 = ($l6 === 0);
if ($t37) { break 1; }
F953::run(($l3 + 576) & 0xFFFFFFFF, ($l6 + 1337) & 0xFFFFFFFF);
} while (false);
do {
$t38 = (($l2 & 65535) === 0);
if ($t38) { break 1; }
F953::run(($l3 + 576) & 0xFFFFFFFF, ($l2 | 1328) & 65535);
} while (false);
F267::run(($l3 + 216) & 0xFFFFFFFF, ($l3 + 576) & 0xFFFFFFFF);
$t39 = __loadI64($l3 + 232);
$l7 = $t39;
$t40 = __loadI64($l3 + 224);
$l4 = $t40;
$t41 = __loadI32($l3 + 220);
$l5 = $t41;
$t42 = __loadI32($l3 + 216);
$l6 = $t42;
break 16;
} while (false);
$t43 = ((($l2 + 4294967295) & 0xFFFFFFFF) >= 19999);
if ($t43) { break 13; }
__storeI64($l3 + 568, 0);
__storeI64($l3 + 560, 0);
__storeI64($l3 + 552, 0);
do {
$l8 = (int)(($l2 < 10000));
$t44 = $l8;
if ($t44) { break 1; }
F98::run(($l3 + 552) & 0xFFFFFFFF, 1048597, 3);
} while (false);
$l6 = $l2 & 65535;
$l9 = __divu($l6, 10);
$l5 = __remu($l9, 10);
$l1 = __remu(((__divu($l6, 100)) & 255), 10);
do {
$l4 = (__divu($l6, 1000));
$l4 = ($l8) ? $l4 : (__add64($l4, -10));
$t45 = ($l4 === 0);
if ($t45) { break 1; }
__storeI64($l3 + 496, 0);
__storeI64($l3 + 488, 108);
__storeI32($l3 + 484, 0);
__storeI32($l3 + 480, 1048746);
F2033::run(($l3 + 552) & 0xFFFFFFFF, ($l3 + 480) & 0xFFFFFFFF, __add64($l4, 26), 3);
} while (false);
$l6 = __mul32($l9, 4294967286);
do {
$t46 = ($l1 === 0);
if ($t46) { break 1; }
__storeI64($l3 + 472, 0);
__storeI64($l3 + 464, 108);
__storeI32($l3 + 460, 0);
__storeI32($l3 + 456, 1048746);
F2033::run(($l3 + 552) & 0xFFFFFFFF, ($l3 + 456) & 0xFFFFFFFF, (($l1 + 17) & 0xFFFFFFFF), 3);
} while (false);
$l2 = ($l6 + $l2) & 0xFFFFFFFF;
do {
$t47 = ($l5 === 0);
if ($t47) { break 1; }
__storeI64($l3 + 448, 0);
__storeI64($l3 + 440, 108);
__storeI32($l3 + 436, 0);
__storeI32($l3 + 432, 1048746);
F2033::run(($l3 + 552) & 0xFFFFFFFF, ($l3 + 432) & 0xFFFFFFFF, (($l5 + 8) & 0xFFFFFFFF), 3);
} while (false);
do {
$t48 = (($l2 & 65535) === 0);
if ($t48) { break 1; }
__storeI64($l3 + 424, 0);
__storeI64($l3 + 416, 108);
__storeI32($l3 + 412, 0);
__storeI32($l3 + 408, 1048746);
F2033::run(($l3 + 552) & 0xFFFFFFFF, ($l3 + 408) & 0xFFFFFFFF, __add64(($l2 & 65535), -1), 3);
} while (false);
F267::run(($l3 + 240) & 0xFFFFFFFF, ($l3 + 552) & 0xFFFFFFFF);
$t49 = __loadI64($l3 + 256);
$l7 = $t49;
$t50 = __loadI64($l3 + 248);
$l4 = $t50;
$t51 = __loadI32($l3 + 244);
$l5 = $t51;
$t52 = __loadI32($l3 + 240);
$l6 = $t52;
break 15;
} while (false);
$t53 = ((($l2 + 4294967295) & 0xFFFFFFFF) >= 999);
if ($t53) { break 12; }
__storeI64($l3 + 544, 0);
__storeI64($l3 + 536, 0);
__storeI64($l3 + 528, 0);
$l6 = __divu(($l2 & 65535), 100);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t54 = ($l6 < 5);
if ($t54) { break 2; }
F98::run(($l3 + 528) & 0xFFFFFFFF, 1048898, 2);
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t55 = ($l6 === 0);
if ($t55) { break 1; }
F953::run(($l3 + 528) & 0xFFFFFFFF, ($l6 + 1510) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t56 = ((__remu($l2, 100)) + 4294967281) & 0xFFFFFFFF;
if ($t56 === 0) { break 1; } elseif ($t56 === 1) { break 2; } else { break 3; }
} while (false);
F98::run(($l3 + 528) & 0xFFFFFFFF, 1049019, 4);
break 3;
} while (false);
F98::run(($l3 + 528) & 0xFFFFFFFF, 1049014, 4);
break 2;
} while (false);
$l6 = __divu($l2, 10);
$l2 = ((__mul32($l6, 4294967286)) + $l2) & 0xFFFFFFFF;
do {
$l6 = __remu($l6, 10);
$t57 = ($l6 === 0);
if ($t57) { break 1; }
__storeI64($l3 + 400, 0);
__storeI64($l3 + 392, 18);
__storeI32($l3 + 388, 0);
__storeI32($l3 + 384, 1048924);
F2033::run(($l3 + 528) & 0xFFFFFFFF, ($l3 + 384) & 0xFFFFFFFF, (($l6 + 4294967295) & 0xFFFFFFFF), 2);
} while (false);
$t58 = ($l2 === 0);
if ($t58) { break 1; }
F953::run(($l3 + 528) & 0xFFFFFFFF, ($l2 + 1487) & 0xFFFFFFFF);
} while (false);
F267::run(($l3 + 264) & 0xFFFFFFFF, ($l3 + 528) & 0xFFFFFFFF);
$t59 = __loadI64($l3 + 280);
$l7 = $t59;
$t60 = __loadI64($l3 + 272);
$l4 = $t60;
$t61 = __loadI32($l3 + 268);
$l5 = $t61;
$t62 = __loadI32($l3 + 264);
$l6 = $t62;
break 14;
} while (false);
$l7 = 0;
$l4 = 3;
$l6 = 1048963;
break 13;
} while (false);
$l7 = 0;
$l4 = 3;
$l6 = 1048943;
break 12;
} while (false);
$l7 = 0;
$l4 = 3;
$l6 = 1048901;
break 11;
} while (false);
$l7 = 0;
$l4 = 3;
$l6 = 1048579;
break 10;
} while (false);
$l7 = 0;
$l4 = 3;
$l6 = 1048593;
break 9;
} while (false);
$t63 = (__s32($l2) <= __s32(0));
if ($t63) { break 6; }
F2034::run(($l3 + 48) & 0xFFFFFFFF, $l2, 0);
$t64 = __loadI64($l3 + 64);
$l7 = $t64;
$t65 = __loadI64($l3 + 56);
$l4 = $t65;
$t66 = __loadI32($l3 + 52);
$l5 = $t66;
$t67 = __loadI32($l3 + 48);
$l6 = $t67;
break 8;
} while (false);
$t68 = (__s32($l2) <= __s32(0));
if ($t68) { break 5; }
F2034::run(($l3 + 72) & 0xFFFFFFFF, $l2, 1);
$t69 = __loadI64($l3 + 88);
$l7 = $t69;
$t70 = __loadI64($l3 + 80);
$l4 = $t70;
$t71 = __loadI32($l3 + 76);
$l5 = $t71;
$t72 = __loadI32($l3 + 72);
$l6 = $t72;
break 7;
} while (false);
$t73 = (__s32($l2) <= __s32(0));
if ($t73) { break 4; }
F2035::run(($l3 + 96) & 0xFFFFFFFF, $l2, 0);
$t74 = __loadI64($l3 + 112);
$l7 = $t74;
$t75 = __loadI64($l3 + 104);
$l4 = $t75;
$t76 = __loadI32($l3 + 100);
$l5 = $t76;
$t77 = __loadI32($l3 + 96);
$l6 = $t77;
break 6;
} while (false);
$t78 = (__s32($l2) <= __s32(0));
if ($t78) { break 3; }
F2035::run(($l3 + 120) & 0xFFFFFFFF, $l2, 1);
$t79 = __loadI64($l3 + 136);
$l7 = $t79;
$t80 = __loadI64($l3 + 128);
$l4 = $t80;
$t81 = __loadI32($l3 + 124);
$l5 = $t81;
$t82 = __loadI32($l3 + 120);
$l6 = $t82;
break 5;
} while (false);
$t83 = (__s32($l2) <= __s32(0));
if ($t83) { break 2; }
__storeI64($l3 + 376, 0);
__storeI64($l3 + 368, 144);
__storeI32($l3 + 364, 0);
__storeI32($l3 + 360, 1049032);
F2036::run(($l3 + 288) & 0xFFFFFFFF, ($l3 + 360) & 0xFFFFFFFF, (__remu((($l2 + 4294967295) & 0xFFFFFFFF), 48)));
$t84 = __loadI64($l3 + 304);
$l7 = $t84;
$t85 = __loadI64($l3 + 296);
$l4 = $t85;
$t86 = __loadI32($l3 + 292);
$l5 = $t86;
$t87 = __loadI32($l3 + 288);
$l6 = $t87;
break 4;
} while (false);
$t88 = (__s32($l2) > __s32(0));
if ($t88) { break 2; }
} while (false);
F1999::run($l3, $l2);
$t89 = __loadI64($l3 + 16);
$l7 = $t89;
$t90 = __loadI64($l3 + 8);
$l4 = $t90;
$t91 = __loadI32($l3 + 4);
$l5 = $t91;
$t92 = __loadI32($l3);
$l6 = $t92;
break 2;
} while (false);
__storeI64($l3 + 352, 0);
__storeI64($l3 + 344, 144);
__storeI32($l3 + 340, 0);
__storeI32($l3 + 336, 1048601);
F2036::run(($l3 + 312) & 0xFFFFFFFF, ($l3 + 336) & 0xFFFFFFFF, (__remu((($l2 + 4294967295) & 0xFFFFFFFF), 48)));
$t93 = __loadI64($l3 + 328);
$l7 = $t93;
$t94 = __loadI64($l3 + 320);
$l4 = $t94;
$t95 = __loadI32($l3 + 316);
$l5 = $t95;
$t96 = __loadI32($l3 + 312);
$l6 = $t96;
} while (false);
__storeI32($l0, $l6);
__storeI32($l0 + 4, $l5);
__storeI64($l0 + 8, $l4);
__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l3 + 720) & 0xFFFFFFFF;
}
}
