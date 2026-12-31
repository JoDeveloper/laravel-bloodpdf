<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F256 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l39 = 0;
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0.0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0.0;
$l51 = 0.0;
$l52 = 0.0;
$l53 = 0.0;
$l54 = 0;
$l55 = 0;
$l56 = 0;
$l57 = 0.0;
$l58 = 0;
$l59 = 0;
$l60 = 0.0;
$l61 = 0.0;
$l62 = 0.0;
$l63 = 0;
$l64 = 0;
$l65 = 0;
$l66 = 0.0;
$l67 = 0.0;
$l68 = 0;
$l69 = 0;
$l70 = 0;
$l71 = 0;
$l72 = 0.0;
$l73 = 0;
$l74 = 0;
$l75 = 0;
$l76 = 0.0;
$l77 = 0;
$l78 = 0.0;
$l17 = ($__bloodpdfEngineG0 - 2064) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l17;
$l18 = 0;
__fill($__bloodpdfEngineM, ($l17 + 1712) & 0xFFFFFFFF, 0, 280);
__storeI64($l17 + 1328, 0);
__storeI64($l17 + 1320, 0);
__storeI64($l17 + 1312, 0);
__storeI64($l17 + 1304, 0);
__fill($__bloodpdfEngineM, ($l17 + 872) & 0xFFFFFFFF, 0, 280);
$l19 = ($l17 + 560) & 0xFFFFFFFF;
$l20 = ((($l17 + 488) & 0xFFFFFFFF) + 240) & 0xFFFFFFFF;
$l21 = 0;
$l22 = 0;
$l23 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t0 = ($l9 !== $l23);
if ($t0) { break 1; }
$l24 = (int)(($l11 > (0.0)));
$l25 = (int)(($l12 > (0.0)));
$l26 = $l24 | $l25;
$l27 = ($l0 + 1632) & 0xFFFFFFFF;
$l28 = ((($l17 + 1712) & 0xFFFFFFFF) + 72) & 0xFFFFFFFF;
$l29 = ((($l17 + 1712) & 0xFFFFFFFF) + 240) & 0xFFFFFFFF;
$l30 = (($l17 + 1584) & 0xFFFFFFFF) | 4;
$l31 = ($l17 + 1436) & 0xFFFFFFFF;
$l20 = ((($l17 + 1304) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l32 = (($l17 + 1336) & 0xFFFFFFFF) | 4;
$l33 = ((($l17 + 128) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l34 = ((($l17 + 208) & 0xFFFFFFFF) + 240) & 0xFFFFFFFF;
$l35 = (($l17 + 2040) & 0xFFFFFFFF);
$l36 = (($l17 + 2016) & 0xFFFFFFFF);
$l37 = (($l17 + 1992) & 0xFFFFFFFF);
break 3;
} while (false);
do {
do {
$t1 = __loadI328U((($l8 + 236) & 0xFFFFFFFF));
$l27 = $t1;
$t2 = ($l27 === 1);
if ($t2) { break 1; }
$l38 = $l10;
break 2;
} while (false);
$t3 = __loadF64((($l8 + 104) & 0xFFFFFFFF));
$l38 = $l10 + $t3;
$t4 = __loadF64((($l8 + 96) & 0xFFFFFFFF));
$l10 = $l38 + $t4;
} while (false);
__storeI64($l20 + 16, 0);
__storeI64($l20 + 8, 0);
__storeI64($l20, 0);
__copy($__bloodpdfEngineM, ($l17 + 488) & 0xFFFFFFFF, $l8, 240);
F179::run($l19);
__storeF64($l17 + 752, $l38);
__storeI328($l17 + 760, $l27);
do {
$t5 = __ltu64($l23, $l22);
if ($t5) { break 1; }
F68::run(($l17 + 112) & 0xFFFFFFFF, $l18, $l23, $l22, 280, 2993177813);
$t6 = __loadI32($l17 + 112);
$l18 = $t6;
$t7 = __loadI64($l17 + 120);
$l22 = $t7;
} while (false);
__copy($__bloodpdfEngineM, ($l18 + $l21) & 0xFFFFFFFF, ($l17 + 488) & 0xFFFFFFFF, 280);
$l23 = __add64($l23, 1);
$l8 = ($l8 + 240) & 0xFFFFFFFF;
$l21 = ($l21 + 280) & 0xFFFFFFFF;
continue 1;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l39 = -1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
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
$t8 = __ltu64($l6, $l7);
if ($t8) { break 1; }
$l6 = __add64($l9, -1);
$l8 = ((($l18 + (__mul32((($l9 & 0xFFFFFFFF)), 280))) & 0xFFFFFFFF) + 4294967016) & 0xFFFFFFFF;
$l19 = ($l17 + 944) & 0xFFFFFFFF;
$l21 = ((($l17 + 872) & 0xFFFFFFFF) + 240) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l6 === -1);
if ($t9) { break 3; }
__copy($__bloodpdfEngineM, ($l17 + 872) & 0xFFFFFFFF, $l8, 280);
$t10 = __loadF64($l17 + 992);
$l38 = $t10;
$t11 = __loadI328U($l17 + 1144);
$l27 = $t11;
$t12 = __loadF64($l17 + 1136);
$l40 = $t12;
$t13 = __loadI328U($l17 + 1108);
$l20 = $t13;
$t14 = __loadF64($l17 + 984);
$l41 = $t14;
$t15 = __loadI64((($l8 + 240) & 0xFFFFFFFF));
$l23 = $t15;
$t16 = __loadI64((($l8 + 248) & 0xFFFFFFFF));
$l42 = $t16;
$t17 = __loadI64((($l8 + 256) & 0xFFFFFFFF));
$l43 = $t17;
__storeI64($l21, 0);
__storeI64($l21 + 8, 0);
__storeI64($l21 + 16, 0);
__storeI64($l17 + 200, $l43);
__storeI64($l17 + 192, $l42);
__storeI64($l17 + 184, $l23);
$l41 = $l10 + $l41;
F257::run(($l17 + 768) & 0xFFFFFFFF, $l0, $l1, ($l17 + 872) & 0xFFFFFFFF, $l40, ($l20) ? $l41 : $l10, $l27, $l20, $l14, ($l17 + 184) & 0xFFFFFFFF);
F61::run($l19);
__fill($__bloodpdfEngineM, ($l17 + 872) & 0xFFFFFFFF, 0, 240);
F258::run($l18, $l6, $l15, ($l17 + 768) & 0xFFFFFFFF);
$l10 = ($l20) ? ($l41 + $l38) : $l10;
$l8 = ($l8 + 4294967016) & 0xFFFFFFFF;
$l6 = __add64($l6, -1);
continue 1;
}
} while (false);
$t18 = !__ltu64($l6, $l5);
if ($t18) { break 2; }
$t19 = __loadI64((($l4 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l23 = $t19;
$t20 = !__ltu64($l23, $l3);
if ($t20) { break 3; }
do {
do {
do {
do {
do {
$l21 = ($l2 + (__mul32((($l23 & 0xFFFFFFFF)), 304))) & 0xFFFFFFFF;
$t21 = __loadI328U($l21 + 72);
$l8 = $t21;
$t22 = $l8;
if ($t22 === 0) { break 2; } elseif ($t22 === 1) { break 2; } elseif ($t22 === 2) { break 19; } elseif ($t22 === 3) { break 4; } elseif ($t22 === 4) { break 17; } elseif ($t22 === 5) { break 17; } elseif ($t22 === 6) { break 1; } elseif ($t22 === 7) { break 3; } elseif ($t22 === 8) { break 5; } elseif ($t22 === 9) { break 17; } else { break 2; }
} while (false);
$t23 = __loadI32($l21 + 80);
$l8 = $t23;
$t24 = F259::run($l8);
$l21 = $t24;
$t25 = __loadF64($l21 + 96);
$l38 = $t25;
$t26 = __loadF64($l21 + 104);
$l40 = $t26;
F260::run(($l17 + 208) & 0xFFFFFFFF, $l8);
__storeI64($l34 + 16, 0);
__storeI64($l34 + 8, 0);
__storeI64($l34, 0);
__storeI328($l17 + 480, 1);
$l10 = $l10 + $l40;
__storeF64($l17 + 472, $l10);
do {
$t27 = __ltu64($l9, $l22);
if ($t27) { break 1; }
F68::run(($l17 + 8) & 0xFFFFFFFF, $l18, $l9, $l22, 280, 2993177813);
$t28 = __loadI32($l17 + 8);
$l18 = $t28;
$t29 = __loadI64($l17 + 16);
$l22 = $t29;
} while (false);
$l10 = $l10 + $l38;
__copy($__bloodpdfEngineM, ($l18 + (__mul32((($l9 & 0xFFFFFFFF)), 280))) & 0xFFFFFFFF, ($l17 + 208) & 0xFFFFFFFF, 280);
$l6 = __add64($l6, 1);
$l9 = __add64($l9, 1);
continue 17;
} while (false);
$t30 = ($l25 === 0);
if ($t30) { break 9; }
$t31 = $l8;
if ($t31) { break 9; }
$t32 = ($l39 === -1);
if ($t32) { break 9; }
$t33 = !__ltu64($l39, $l5);
if ($t33) { break 7; }
$t34 = __loadI64((($l4 + (((($l39 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l23 = $t34;
$t35 = !__ltu64($l23, $l3);
if ($t35) { break 8; }
do {
$t36 = F261::run(($l2 + (__mul32((($l23 & 0xFFFFFFFF)), 304))) & 0xFFFFFFFF);
$t37 = (($t36 & 1) === 0);
if ($t37) { break 1; }
$l40 = $l12 + $l10;
break 11;
} while (false);
$t38 = F262::run($l21);
$l40 = ($t38 & 1) ? ($l12 + $l10) : $l10;
break 10;
} while (false);
$t39 = (((int)(($l9 === 0))) === 0);
if ($t39) { break 13; }
$l9 = 0;
break 14;
} while (false);
$t40 = __loadF64($l21 + 152);
$l38 = $t40;
$l41 = $l13 + $l38;
$l40 = $l10 + $l41;
$t41 = (((int)(($l38 > (0.01)))) === 0);
if ($t41) { break 10; }
$t42 = ($l41 >= ($l38 + (-0.01)));
if ($t42) { break 9; }
break 10;
} while (false);
$l6 = __add64($l6, 1);
$t43 = F231::run($l0, $l21, $l10, $l14, (($l9 === 0)) ? $l15 : (((($l18 + (__mul32((($l9 & 0xFFFFFFFF)), 280))) & 0xFFFFFFFF) + 4294967256) & 0xFFFFFFFF));
$l10 = $t43;
continue 15;
} while (false);
F263::run($l18, 0, $l22);
$__bloodpdfEngineG0 = ($l17 + 2064) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1496588906, 58);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1496588906, 56);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1496588906, 413);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1496588906, 413);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l40 = $l10;
} while (false);
__copy($__bloodpdfEngineM, ($l17 + 1384) & 0xFFFFFFFF, $l21, 72);
$t44 = __loadI64($l21 + 144);
$l23 = $t44;
__storeI64($l17 + 176, $l23);
$t45 = __loadI64($l21 + 128);
__storeI64($l17 + 160, $t45);
$t46 = __loadI64($l21 + 136);
__storeI64($l17 + 168, $t46);
$t47 = __loadI32($l21 + 280);
$l44 = $t47;
$t48 = __loadI32($l21 + 276);
$l45 = $t48;
$t49 = __loadI32($l21 + 272);
$l46 = $t49;
do {
do {
$t50 = ($l23 > 0);
if ($t50) { break 1; }
$t51 = ($l23 !== -5764607523034234880);
if ($t51) { break 2; }
} while (false);
F179::run(($l17 + 160) & 0xFFFFFFFF);
} while (false);
$t52 = __loadI64($l17 + 176);
__storeI64($l17 + 1376, $t52);
$t53 = __loadI64($l17 + 168);
__storeI64($l17 + 1368, $t53);
$t54 = __loadI64($l17 + 160);
__storeI64($l17 + 1360, $t54);
$t55 = __loadF64($l21 + 240);
$l47 = $t55;
$t56 = __loadF64($l21 + 248);
$l48 = $t56;
$t57 = __loadF64($l21 + 192);
$l49 = $t57;
$t58 = __loadF64($l21 + 200);
$l50 = $t58;
$t59 = __loadF64($l21 + 208);
$l51 = $t59;
$t60 = __loadF64($l21 + 216);
$l52 = $t60;
$t61 = __loadF64($l21 + 256);
$l38 = $t61;
$t62 = __loadF64($l21 + 264);
$l53 = $t62;
$t63 = __loadI32($l21 + 288);
$l54 = $t63;
$t64 = __loadI32($l21 + 292);
$l55 = $t64;
$t65 = __loadF64($l21 + 176);
$l41 = $t65;
$t66 = __loadF64($l21 + 184);
$l10 = $t66;
$t67 = __loadI328U($l21 + 300);
$l56 = $t67;
$t68 = __loadF64($l21 + 224);
$l57 = $t68;
$l58 = 0;
__storeI64($l32, 0);
__storeI64($l32 + 8, 0);
$l59 = 0;
__storeI32($l32 + 16, 0);
__storeI32($l17 + 1336, 309776);
$l60 = 0.0;
$l61 = $l40 + (($l56) ? $l57 : (0.0));
$l62 = (($l10 > (0.0))) ? $l10 : $l41;
$l63 = $l56 ^ 1;
$l64 = $l56 & ((int)(($l11 > (0.0))));
$l65 = 0;
$l66 = 0.0;
$l23 = $l6;
$l67 = $l40;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t69 = __loadI3216U($l17 + 1432);
$l68 = $t69;
$l69 = (int)(($l68 === 0));
$t70 = __loadI64($l17 + 1352);
$l70 = $t70;
$t71 = __loadI64($l17 + 1344);
$l71 = $t71;
$l6 = $l23;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l72 = $l57 + $l40;
do {
do {
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l73 = (($l70 < -6917529027641081856)) ? ((__shru64($l70, 56)) & 31) : $l71;
$l74 = ((int)(($l68 === 0))) | ((int)(($l73 === 0)));
$l75 = $l63 | ((int)((($l73 | $l65) === 0)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l76 = $l40;
$l10 = $l67;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l43 = (__ltu64($l5, $l6)) ? $l6 : $l5;
$l42 = (__ltu64($l7, $l6)) ? $l6 : $l7;
$l8 = ($l4 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t72 = ($l42 !== $l6);
if ($t72) { break 1; }
$l6 = $l42;
break 17;
} while (false);
$t73 = ($l43 === $l6);
if ($t73) { break 3; }
$t74 = __loadI64($l8);
$l23 = $t74;
$t75 = !__ltu64($l23, $l3);
if ($t75) { break 4; }
do {
$l19 = ($l2 + (__mul32((($l23 & 0xFFFFFFFF)), 304))) & 0xFFFFFFFF;
$t76 = __loadI328U($l19 + 72);
$l77 = $t76;
$t77 = ($l77 !== 5);
if ($t77) { break 1; }
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
continue 2;
} while (false);
break;
}
$t78 = ($l74 === 0);
if ($t78) { break 15; }
$t79 = F264::run($l19, $l21);
$t80 = (($t79 & 1) === 0);
if ($t80) { break 15; }
do {
$t81 = $l75;
if ($t81) { break 1; }
$t82 = __loadF64($l19 + 224);
$t83 = ($t82 > (0.0));
if ($t83) { break 16; }
} while (false);
do {
do {
$t84 = $l77;
if ($t84 === 0) { break 1; } elseif ($t84 === 1) { break 2; } elseif ($t84 === 2) { break 17; } elseif ($t84 === 3) { break 17; } elseif ($t84 === 4) { break 17; } elseif ($t84 === 5) { break 6; } else { break 17; }
} while (false);
$l8 = ($l19 + 80) & 0xFFFFFFFF;
$t85 = $l25;
if ($t85) { break 9; }
break 10;
} while (false);
$t86 = $l64;
if ($t86) { break 5; }
do {
$t87 = ($l24 === 0);
if ($t87) { break 1; }
do {
$t88 = ($l73 === 0);
if ($t88) { break 1; }
$l39 = -1;
$l76 = $l40;
$l10 = $l67;
break 17;
} while (false);
$l6 = __add64($l6, 1);
$l39 = -1;
$t89 = __loadF64($l19 + 152);
$l76 = $l11 + ($l10 + $t89);
$l10 = $l76;
continue 2;
} while (false);
break;
}
do {
$t90 = __loadI64($l19 + 96);
$l23 = $t90;
$t91 = __loadI64($l19 + 88);
$l8 = (int)(($l23 < -6917529027641081856));
$l23 = ($l8) ? ((__shru64($l23, 56)) & 31) : $t91;
$t92 = ($l23 === 0);
if ($t92) { break 1; }
$t93 = __loadI32($l19 + 80);
$l8 = ($l8) ? (($l19 + 80) & 0xFFFFFFFF) : $t93;
do {
$t94 = __loadI32($l17 + 1336);
$l77 = $t94;
$t95 = ($l77 === 0);
if ($t95) { break 1; }
$t96 = ($l70 < 1);
if ($t96) { break 1; }
$t97 = __ltu64($l70, $l71);
if ($t97) { break 1; }
$t98 = __ltu64((__sub64($l70, $l71)), $l23);
if ($t98) { break 1; }
do {
$l74 = ($l23 & 0xFFFFFFFF);
$t99 = ($l74 === 0);
if ($t99) { break 1; }
__copy($__bloodpdfEngineM, ($l77 + (($l71 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l8, $l74);
} while (false);
$l71 = __add64($l71, $l23);
__storeI64($l17 + 1344, $l71);
break 2;
} while (false);
__storeI64($l17 + 2008, $l70);
__storeI64($l17 + 2000, $l71);
$t100 = __loadI32($l17 + 1340);
__storeI32($l17 + 1996, $t100);
__storeI32($l17 + 1992, $l77);
F265::run(($l17 + 88) & 0xFFFFFFFF, $l37, $l8, $l23, 2993177813);
$t101 = __loadI64($l17 + 104);
$l70 = $t101;
__storeI64($l17 + 1352, $l70);
$t102 = __loadI64($l17 + 96);
$l71 = $t102;
__storeI64($l17 + 1344, $l71);
$t103 = __loadI64($l17 + 88);
__storeI64($l17 + 1336, $t103);
} while (false);
$l6 = __add64($l6, 1);
$t104 = __loadF64($l19 + 152);
$l66 = $l66 + $t104;
$t105 = __loadF64($l19 + 232);
$l78 = $t105;
$t106 = ($l56 === 0);
if ($t106) { break 15; }
$l39 = -1;
$t107 = (((int)(($l78 > (0.0)))) === 0);
if ($t107) { continue 6; }
$l76 = $l40;
$l10 = $l67;
$l60 = $l78;
break 14;
} while (false);
F41::run(1496588906, 515);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1496588906, 513);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = __add64($l6, 1);
$l40 = $l76;
$l67 = $l10;
continue 13;
} while (false);
$l6 = __add64($l6, 1);
$t108 = __loadF64($l19 + 152);
$l61 = $l11 + ($l61 + $t108);
$l66 = $l61 - $l72;
$l39 = -1;
$t109 = __loadF64($l19 + 232);
$l78 = $t109;
$t110 = (((int)(($l78 > (0.0)))) === 0);
if ($t110) { continue 1; }
break;
}
break;
}
$l76 = $l40;
$l10 = $l67;
$l60 = $l78;
break 8;
} while (false);
$t111 = ((((($l70 < -6917529027641081856)) ? ((__shru64($l70, 56)) & 31) : $l71) | $l65) === 0);
if ($t111) { break 1; }
$t112 = ($l39 === -1);
if ($t112) { break 1; }
$t113 = !__ltu64($l39, $l5);
if ($t113) { break 2; }
$t114 = __loadI64((($l4 + (((($l39 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l23 = $t114;
$t115 = !__ltu64($l23, $l3);
if ($t115) { break 3; }
do {
$t116 = F261::run(($l2 + (__mul32((($l23 & 0xFFFFFFFF)), 304))) & 0xFFFFFFFF);
$t117 = $t116 & 1;
if ($t117) { break 1; }
$t118 = F262::run($l19);
$t119 = (($t118 & 1) === 0);
if ($t119) { break 2; }
} while (false);
$t120 = ($l56 === 0);
if ($t120) { break 7; }
$t121 = $l68;
if ($t121) { break 7; }
$l61 = $l12 + $l61;
$l69 = 1;
break 4;
} while (false);
$t122 = $l56;
if ($t122) { break 3; }
break 4;
} while (false);
F41::run(1496588906, 591);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1496588906, 591);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t123 = (($l26 & $l69) !== 1);
if ($t123) { break 1; }
$t124 = __loadI64($l8 + 16);
__storeI64($l33 + 16, $t124);
$t125 = __loadI64($l8 + 8);
__storeI64($l33 + 8, $t125);
$t126 = __loadI64($l8);
__storeI64($l33, $t126);
do {
do {
$t127 = __loadI64($l17 + 152);
$l23 = $t127;
$t128 = ($l23 > 0);
if ($t128) { break 1; }
$t129 = ($l23 !== -5764607523034234880);
if ($t129) { break 2; }
} while (false);
F179::run($l33);
} while (false);
__storeF64($l17 + 128, $l61);
do {
$t130 = __ltu64($l65, $l58);
if ($t130) { break 1; }
F180::run(($l17 + 48) & 0xFFFFFFFF, $l59, $l65, $l58, 32, 2993177813);
$t131 = __loadI32($l17 + 48);
$l59 = $t131;
$t132 = __loadI64($l17 + 56);
$l58 = $t132;
} while (false);
$l8 = ($l59 + (((($l65 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t133 = __loadI64($l17 + 152);
__storeI64($l8 + 24, $t133);
$t134 = __loadI64($l17 + 144);
__storeI64($l8 + 16, $t134);
$t135 = __loadI64($l17 + 136);
__storeI64($l8 + 8, $t135);
$t136 = __loadI64($l17 + 128);
__storeI64($l8, $t136);
$t137 = __loadF64($l19 + 152);
$l61 = $l61 + $t137;
$l66 = $l61 - ($l57 + $l76);
$l65 = __add64($l65, 1);
break 2;
} while (false);
do {
$t138 = __loadI64($l19 + 96);
$l23 = $t138;
$t139 = __loadI64($l19 + 88);
$l77 = (int)(($l23 < -6917529027641081856));
$l23 = ($l77) ? ((__shru64($l23, 56)) & 31) : $t139;
$t140 = ($l23 === 0);
if ($t140) { break 1; }
$t141 = __loadI32($l19 + 80);
$l8 = ($l77) ? $l8 : $t141;
$t142 = __loadI64($l17 + 1344);
$l42 = $t142;
$t143 = __loadI64($l17 + 1352);
$l43 = $t143;
do {
$t144 = __loadI32($l17 + 1336);
$l77 = $t144;
$t145 = ($l77 === 0);
if ($t145) { break 1; }
$t146 = ($l43 < 1);
if ($t146) { break 1; }
$t147 = __ltu64($l43, $l42);
if ($t147) { break 1; }
$t148 = __ltu64((__sub64($l43, $l42)), $l23);
if ($t148) { break 1; }
do {
$l68 = ($l23 & 0xFFFFFFFF);
$t149 = ($l68 === 0);
if ($t149) { break 1; }
__copy($__bloodpdfEngineM, ($l77 + (($l42 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l8, $l68);
} while (false);
__storeI64($l17 + 1344, __add64($l42, $l23));
break 2;
} while (false);
__storeI64($l17 + 2032, $l43);
__storeI64($l17 + 2024, $l42);
$t150 = __loadI32($l17 + 1340);
__storeI32($l17 + 2020, $t150);
__storeI32($l17 + 2016, $l77);
F265::run(($l17 + 64) & 0xFFFFFFFF, $l36, $l8, $l23, 2993177813);
$t151 = __loadI64($l17 + 80);
__storeI64($l17 + 1352, $t151);
$t152 = __loadI64($l17 + 72);
__storeI64($l17 + 1344, $t152);
$t153 = __loadI64($l17 + 64);
__storeI64($l17 + 1336, $t153);
} while (false);
$t154 = __loadF64($l19 + 152);
$l66 = $l66 + $t154;
} while (false);
$t155 = __loadF64($l19 + 232);
$l72 = $t155;
$l8 = (int)(($l72 > (0.0)));
$l60 = ($l63) ? (($l8) ? $l72 : $l60) : $l60;
$l23 = __add64($l6, 1);
$l40 = $l76;
$l39 = $l6;
$l67 = $l10;
$t156 = ($l56 === 0);
if ($t156) { continue 4; }
$l40 = $l76;
$l39 = $l6;
$l67 = $l10;
$t157 = ($l8 === 0);
if ($t157) { continue 4; }
$l60 = $l72;
$l39 = $l6;
$l6 = $l23;
} while (false);
do {
$t158 = ($l65 === 0);
if ($t158) { break 1; }
do {
$t159 = __loadI64($l17 + 1352);
$t160 = ($t159 < 1);
if ($t160) { break 1; }
F61::run(($l17 + 1336) & 0xFFFFFFFF);
} while (false);
$t161 = __loadF64($l17 + 1408);
$l10 = $t161;
$t162 = F235::run($l1, $l44, $l10);
$l61 = $t162;
$t163 = F236::run($l1, $l44, $l10);
$l72 = -$t163;
$l8 = 0;
do {
$t164 = ($l44 < 14);
if ($t164) { break 1; }
$t165 = __loadI64($l1 + 32);
$l8 = (int)(__ltu64(((($l44 + 4294967282) & 0xFFFFFFFF)), $t165));
} while (false);
$t166 = F228::run($l8, ($l17 + 1384) & 0xFFFFFFFF, $l61, $l72, $l41, $l62, $l49, $l50, $l51, $l52, $l14);
$t167 = __loadF64($l14 + 16);
$l40 = $l53 + ($t166 + $t167);
$l56 = (((__ltu64($l65, 65535)) ? $l65 : 65535) & 0xFFFFFFFF);
$t168 = __loadI32($l0 + 1848);
$l68 = $t168;
$l23 = 0;
$t169 = __loadI328U($l17 + 1441);
$l77 = $t169;
$t170 = __loadF64($l17 + 1424);
$l41 = $t170;
$t171 = __loadF64($l17 + 1416);
$l67 = $t171;
$l8 = $l59;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t172 = ($l65 === $l23);
if ($t172) { break 2; }
$t173 = __loadI64($l8 + 24);
__storeI64($l17 + 1328, $t173);
$t174 = __loadI64($l8 + 16);
__storeI64($l17 + 1320, $t174);
$t175 = __loadI64($l8 + 8);
__storeI64($l17 + 1312, $t175);
$t176 = __loadI64($l8);
__storeI64($l17 + 1304, $t176);
do {
$t177 = ($l58 !== 0);
if ($t177) { break 1; }
F179::run($l20);
} while (false);
$t178 = __loadI64($l20);
$l42 = $t178;
__storeI64($l20, 0);
$t179 = __loadI64($l20 + 8);
$l43 = $t179;
__storeI64($l20 + 8, 0);
$t180 = __loadI64($l20 + 16);
$l70 = $t180;
__storeI64($l20 + 16, 0);
__storeI64($l17 + 1280, $l42);
__storeI64($l17 + 1288, $l43);
__storeI64($l17 + 1296, $l70);
$t181 = __loadF64($l17 + 1304);
$t182 = F243::run($l1, $l27, $l44, ($l17 + 1280) & 0xFFFFFFFF, $l10, $l31, $l38 + $t181, $l40, $l67, $l41, 1, $l77, 0);
$l19 = $t182;
do {
$t183 = __loadI64($l17 + 1296);
$t184 = ($t183 < 1);
if ($t184) { break 1; }
F61::run(($l17 + 1280) & 0xFFFFFFFF);
} while (false);
$t185 = __loadI32($l21 + 284);
F225::run($l27, $l19, $t185);
$l8 = ($l8 + 32) & 0xFFFFFFFF;
$l23 = __add64($l23, 1);
$t186 = ($l23 !== 65536);
if ($t186) { continue 1; }
break;
}
F38::run(1496588906, 894);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t187 = __loadI64(0 + 437080);
$l23 = $t187;
$l42 = $l23 & 4294967295;
__storeI64(0 + 437080, ((($l42 === 4294967295)) ? 4294967295 : (__add64($l42, 1))) | ($l23 & -4294967296));
F266::run($l59, ($l59) ? ((($l58 === 0)) ? $l65 : 0) : $l65, $l58);
__storeI6432(0 + 437080, $l23);
$l41 = $l38 + $l76;
$l38 = $l38 + ($l57 + $l76);
$l10 = ($l57 + $l66) + $l60;
$t188 = __loadF64($l14 + 40);
$l67 = $t188;
do {
do {
do {
$t189 = ($l9 === 0);
if ($t189) { break 1; }
F247::run($l0, $l46, ($l17 + 1360) & 0xFFFFFFFF, $l41, $l38, $l40, $l61, $l72, $l47, $l48, $l10, $l66, $l68, $l56, $l67, ((($l18 + (__mul32((($l9 & 0xFFFFFFFF)), 280))) & 0xFFFFFFFF) + 4294967256) & 0xFFFFFFFF);
$t190 = __loadI64($l17 + 1376);
$t191 = ($t190 >= 1);
if ($t191) { break 2; }
break 3;
} while (false);
F247::run($l0, $l46, ($l17 + 160) & 0xFFFFFFFF, $l41, $l38, $l40, $l61, $l72, $l47, $l48, $l10, $l66, $l68, $l56, $l67, $l15);
$t192 = __loadI64($l17 + 1376);
$t193 = ($t192 < 1);
if ($t193) { break 2; }
} while (false);
F61::run(($l17 + 1360) & 0xFFFFFFFF);
} while (false);
$l10 = $l76 + $l10;
continue 10;
} while (false);
F266::run($l59, 0, $l58);
do {
do {
do {
do {
$t194 = __loadI64($l17 + 1352);
$l23 = $t194;
$t195 = __loadI64($l17 + 1344);
$t196 = (((($l23 < -6917529027641081856)) ? ((__shru64($l23, 56)) & 31) : $t195) === 0);
if ($t196) { break 1; }
__storeI328($l17 + 1272, $l56);
__storeI32($l17 + 1268, $l55);
__storeI32($l17 + 1264, $l54);
__storeI32($l17 + 1256, $l45);
__storeF64($l17 + 1248, $l53);
__storeF64($l17 + 1240, $l38);
__storeF64($l17 + 1232, $l66);
__storeF64($l17 + 1224, $l52);
__storeF64($l17 + 1216, $l51);
__storeF64($l17 + 1208, $l50);
__storeF64($l17 + 1200, $l49);
__storeF64($l17 + 1192, $l62);
__storeF64($l17 + 1184, $l41);
__storeF64($l17 + 1176, $l48);
__storeF64($l17 + 1168, $l47);
__storeF64($l17 + 1160, $l60);
__storeF64($l17 + 1152, $l57);
$l8 = (int)(($l9 !== 0));
__storeI328($l17 + 1273, $l8);
$t197 = __loadI32($l21 + 284);
__storeI32($l17 + 1260, $t197);
$t198 = ($l8 === 0);
if ($t198) { break 2; }
$t199 = F234::run($l0, $l1, $l44, ($l17 + 1336) & 0xFFFFFFFF, ($l17 + 1384) & 0xFFFFFFFF, $l46, ($l17 + 160) & 0xFFFFFFFF, ($l17 + 1152) & 0xFFFFFFFF, $l76, $l14, ((($l18 + (__mul32((($l9 & 0xFFFFFFFF)), 280))) & 0xFFFFFFFF) + 4294967256) & 0xFFFFFFFF, $l16);
$l10 = $t199;
do {
$t200 = __loadI64($l17 + 1352);
$t201 = ($t200 < 1);
if ($t201) { break 1; }
F61::run(($l17 + 1336) & 0xFFFFFFFF);
} while (false);
$t202 = __loadI64($l17 + 1376);
$t203 = ($t202 < 1);
if ($t203) { continue 13; }
F61::run(($l17 + 1360) & 0xFFFFFFFF);
continue 13;
} while (false);
do {
$t204 = ($l23 < 1);
if ($t204) { break 1; }
F61::run(($l17 + 1336) & 0xFFFFFFFF);
} while (false);
do {
$t205 = __loadI64($l17 + 1376);
$t206 = ($t205 < 1);
if ($t206) { break 1; }
F61::run(($l17 + 160) & 0xFFFFFFFF);
} while (false);
$t207 = !__ltu64($l6, $l7);
if ($t207) { continue 12; }
$t208 = !__ltu64($l6, $l5);
if ($t208) { break 2; }
$t209 = __loadI64((($l4 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l23 = $t209;
$t210 = !__ltu64($l23, $l3);
if ($t210) { break 3; }
$l8 = ($l2 + (__mul32((($l23 & 0xFFFFFFFF)), 304))) & 0xFFFFFFFF;
$t211 = __loadI328U($l8 + 72);
$t212 = ($t211 !== 1);
if ($t212) { continue 12; }
$l6 = __add64($l6, 1);
$t213 = __loadF64($l8 + 152);
$l10 = $l11 + ($l10 + $t213);
continue 14;
} while (false);
$t214 = F234::run($l0, $l1, $l44, ($l17 + 1336) & 0xFFFFFFFF, ($l17 + 1384) & 0xFFFFFFFF, $l46, ($l17 + 160) & 0xFFFFFFFF, ($l17 + 1152) & 0xFFFFFFFF, $l76, $l14, $l15, $l16);
$l10 = $t214;
do {
$t215 = __loadI64($l17 + 1352);
$t216 = ($t215 < 1);
if ($t216) { break 1; }
F61::run(($l17 + 1336) & 0xFFFFFFFF);
} while (false);
$l9 = 0;
$t217 = __loadI64($l17 + 1376);
$t218 = ($t217 < 1);
if ($t218) { continue 11; }
F61::run(($l17 + 160) & 0xFFFFFFFF);
continue 11;
} while (false);
F41::run(1496588906, 1049);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1496588906, 1046);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l60 = (($l78 > (0.0))) ? $l78 : $l60;
$l39 = -1;
continue 1;
}
break;
}
} while (false);
$t219 = __loadI64((($l21 + 96) & 0xFFFFFFFF));
$l23 = $t219;
$t220 = __loadI64((($l21 + 88) & 0xFFFFFFFF));
$l8 = (int)(($l23 < -6917529027641081856));
$l23 = ($l8) ? ((__shru64($l23, 56)) & 31) : $t220;
$t221 = ($l23 === 0);
if ($t221) { break 1; }
$t222 = __loadF64($l14 + 24);
$t223 = __loadF64($l14 + 32);
$l41 = $t222 + $t223;
$l39 = __sat_s64((\floor(((__fdiv(($l41 - $l10), $l38)) + (1.0E-6)))));
$l42 = __sat_s64((\ceil(((__fdiv(($l41 - $l40), $l38)) + (-1.0E-6)))));
$t224 = (int)(($l39 < $l42));
$l42 = __sub64($l39, $l42);
$t225 = ($t224 !== ((int)(($l42 < 0))));
if ($t225) { break 2; }
$t226 = ($l42 < 1);
if ($t226) { break 1; }
$l65 = 0;
__storeI64($l30, 0);
__storeI64($l30 + 8, 0);
$l59 = 0;
__storeI32($l30 + 16, 0);
$l56 = 309776;
__storeI32($l17 + 1584, 309776);
$l58 = (__ltu64($l42, 512)) ? $l42 : 512;
$l19 = ($l21 + 80) & 0xFFFFFFFF;
$t227 = __loadI32($l19);
$l44 = ($l8) ? $l19 : $t227;
$l73 = $l44;
$l19 = ($l23 & 0xFFFFFFFF);
$l42 = 0;
$l43 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l77 = ((int)(($l56 !== 0))) & ((int)(($l65 > 0)));
$l70 = __sub64($l65, $l42);
$l8 = ($l56 + (($l42 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t228 = ($l58 === $l43);
if ($t228) { break 2; }
$l43 = __add64($l43, 1);
do {
$t229 = (($l77 & (((int)(!__ltu64($l65, $l42))) & ((int)(!__ltu64($l70, $l23))))) !== 1);
if ($t229) { break 1; }
do {
$t230 = ($l19 === 0);
if ($t230) { break 1; }
__copy($__bloodpdfEngineM, $l8, $l44, $l19);
} while (false);
$l42 = __add64($l42, $l23);
__storeI64($l17 + 1592, $l42);
$l70 = __sub64($l70, $l23);
$l8 = ($l8 + $l19) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
__storeI64($l17 + 2056, $l65);
__storeI64($l17 + 2048, $l42);
__storeI32($l17 + 2044, $l59);
__storeI32($l17 + 2040, $l56);
F265::run(($l17 + 24) & 0xFFFFFFFF, $l35, $l73, $l23, 2993177813);
$t231 = __loadI64($l17 + 40);
$l65 = $t231;
__storeI64($l17 + 1600, $l65);
$t232 = __loadI64($l17 + 32);
$l42 = $t232;
__storeI64($l17 + 1592, $l42);
$t233 = __loadI32($l17 + 28);
$l59 = $t233;
__storeI32($l17 + 1588, $l59);
$t234 = __loadI32($l17 + 24);
$l56 = $t234;
__storeI32($l17 + 1584, $l56);
continue 2;
} while (false);
break;
}
__storeI32($l17 + 1560, 4294967295);
__storeI64($l17 + 1568, -1);
__storeI64($l17 + 1456, 0);
__storeI64($l17 + 1464, 0);
__storeI64($l17 + 1472, 0);
__storeI64($l17 + 1480, 0);
__storeI328($l17 + 1576, 0);
$t235 = __loadI32($l21 + 284);
__storeI32($l17 + 1564, $t235);
$t236 = __loadF64($l21 + 216);
__storeF64($l17 + 1528, $t236);
$t237 = __loadF64($l21 + 208);
__storeF64($l17 + 1520, $t237);
$t238 = __loadF64($l21 + 200);
__storeF64($l17 + 1512, $t238);
$t239 = __loadF64($l21 + 192);
__storeF64($l17 + 1504, $t239);
$t240 = __loadF64($l21 + 176);
$l10 = $t240;
__storeF64($l17 + 1488, $l10);
__storeI328($l17 + 1577, (int)(($l9 !== 0)));
$t241 = __loadF64($l21 + 264);
__storeF64($l17 + 1552, $t241);
$t242 = __loadF64($l21 + 256);
__storeF64($l17 + 1544, $t242);
__storeF64($l17 + 1536, $l38 * (__u64tof($l58)));
$t243 = __loadF64($l21 + 184);
$l67 = $t243;
__storeF64($l17 + 1496, (($l67 > (0.0))) ? $l67 : $l10);
$l8 = ($l21 + 128) & 0xFFFFFFFF;
$l10 = $l41 - ($l38 * ((float)$l39));
$t244 = __loadI32($l21 + 272);
$l19 = $t244;
$t245 = __loadI32($l21 + 280);
$l77 = $t245;
do {
do {
$t246 = ($l9 === 0);
if ($t246) { break 1; }
$t247 = F234::run($l0, $l1, $l77, ($l17 + 1584) & 0xFFFFFFFF, $l21, $l19, $l8, ($l17 + 1456) & 0xFFFFFFFF, $l10, $l14, ((($l18 + (__mul32((($l9 & 0xFFFFFFFF)), 280))) & 0xFFFFFFFF) + 4294967256) & 0xFFFFFFFF, $l16);
$t248 = __loadI64($l17 + 1600);
$t249 = ($t248 >= 1);
if ($t249) { break 2; }
break 3;
} while (false);
$t250 = F234::run($l0, $l1, $l77, ($l17 + 1584) & 0xFFFFFFFF, $l21, $l19, $l8, ($l17 + 1456) & 0xFFFFFFFF, $l10, $l14, $l15, $l16);
$t251 = __loadI64($l17 + 1600);
$t252 = ($t251 < 1);
if ($t252) { break 2; }
} while (false);
F61::run(($l17 + 1584) & 0xFFFFFFFF);
} while (false);
$l6 = __add64($l6, 1);
$l39 = -1;
$l10 = $l40;
continue 4;
} while (false);
F38::run(1496588906, 222);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = __add64($l9, -1);
__copy($__bloodpdfEngineM, ($l17 + 1712) & 0xFFFFFFFF, ($l18 + (__mul32((($l9 & 0xFFFFFFFF)), 280))) & 0xFFFFFFFF, 280);
$t253 = __loadF64($l17 + 1832);
$l38 = $t253;
$t254 = __loadI328U($l17 + 1984);
$l8 = $t254;
$t255 = __loadF64($l17 + 1976);
$l40 = $t255;
$t256 = __loadF64($l17 + 1824);
$l41 = $t256;
$t257 = __loadI64($l29);
$l23 = $t257;
__storeI64($l29, 0);
$t258 = __loadI64($l29 + 8);
$l42 = $t258;
__storeI64($l29 + 8, 0);
$t259 = __loadI64($l29 + 16);
$l43 = $t259;
__storeI64($l29 + 16, 0);
__storeI64($l17 + 200, $l43);
__storeI64($l17 + 192, $l42);
__storeI64($l17 + 184, $l23);
$l10 = $l10 + $l41;
F257::run(($l17 + 1608) & 0xFFFFFFFF, $l0, $l1, ($l17 + 1712) & 0xFFFFFFFF, $l40, $l10, $l8, 1, $l14, ($l17 + 184) & 0xFFFFFFFF);
F61::run($l28);
__fill($__bloodpdfEngineM, ($l17 + 1712) & 0xFFFFFFFF, 0, 240);
F258::run($l18, $l9, $l15, ($l17 + 1608) & 0xFFFFFFFF);
$l10 = $l10 + $l38;
} while (false);
$l6 = __add64($l6, 1);
continue 1;
}
} while (false);
$l6 = __add64($l6, 1);
$t260 = __loadF64($l21 + 152);
$l10 = $l10 + $t260;
continue 1;
}
}
}
