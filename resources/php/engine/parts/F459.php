<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F459 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22, $l23, $l24, $l25, $l26, $l27, $l28, $l29) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0.0;
$l46 = 0.0;
$l47 = 0.0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0.0;
$l51 = 0.0;
$l52 = 0.0;
$l53 = 0.0;
$l54 = 0.0;
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0.0;
$l64 = 0.0;
$l65 = 0.0;
$l66 = 0.0;
$l67 = 0.0;
$l68 = 0.0;
$l30 = ($__bloodpdfEngineG0 - 14992) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l30;
__fill($__bloodpdfEngineM, ($l30 + 10464) & 0xFFFFFFFF, 0, 40);
__storeI64($l30 + 10544, 0);
__storeI64($l30 + 10536, 0);
__storeI64($l30 + 10528, 0);
$l31 = ($l19 & 0xFFFFFFFF);
$l32 = ($l30 + 10472) & 0xFFFFFFFF;
$t0 = __loadI64($l1 + 328);
$l33 = $t0;
$l34 = 0;
$l35 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l36 = __mul32((($l35 & 0xFFFFFFFF)), 608);
$l37 = $l35;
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
$t1 = ($l33 === $l37);
if ($t1) { break 2; }
do {
do {
$t2 = __loadI32($l1 + 320);
$l38 = ($t2 + $l36) & 0xFFFFFFFF;
$l39 = ($l38 + 232) & 0xFFFFFFFF;
$t3 = __loadI64($l39);
$l35 = $t3;
$t4 = ($l35 === 0);
if ($t4) { break 1; }
$l40 = ($l38 + 224) & 0xFFFFFFFF;
$t5 = __loadI32($l40);
F1538::run(($l30 + 10864) & 0xFFFFFFFF, $t5, $l35);
do {
$t6 = __loadI328U($l30 + 10464);
$t7 = ($t6 !== 1);
if ($t7) { break 1; }
F1539::run(($l30 + 10464) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l30 + 10464) & 0xFFFFFFFF, ($l30 + 10864) & 0xFFFFFFFF, 40);
__copy($__bloodpdfEngineM, ($l30 + 104) & 0xFFFFFFFF, ($l30 + 10464) & 0xFFFFFFFF, 40);
F1540::run(($l30 + 104) & 0xFFFFFFFF, ($l30 + 10464) & 0xFFFFFFFF);
do {
do {
$t8 = __loadI328U($l30 + 104);
$l41 = $t8;
$t9 = ($l41 === 0);
if ($t9) { break 1; }
$t10 = __loadI64($l32);
$l35 = $t10;
__storeI64($l32, 0);
$t11 = __loadI64($l32 + 8);
$l42 = $t11;
__storeI64($l32 + 8, 0);
$t12 = __loadI64($l32 + 16);
$l43 = $t12;
__storeI64($l32 + 16, 0);
__storeI64($l30 + 10520, $l43);
__storeI64($l30 + 10512, $l42);
__storeI64($l30 + 10504, $l35);
$t13 = __loadI328U($l30 + 10496);
$t14 = F1541::run(($l30 + 10504) & 0xFFFFFFFF, $t13, $l20, $l21, $l22, $l23, $l24, $l25);
$l35 = $t14;
do {
$t15 = __loadI64($l30 + 10520);
$t16 = ($t15 < 1);
if ($t16) { break 1; }
F64::run(($l30 + 10504) & 0xFFFFFFFF);
} while (false);
$l42 = __shru64($l35, 32);
$l39 = ((($l35 & 255) === 1)) ? ((__ltu64($l42, $l19)) ? (($l42 & 0xFFFFFFFF)) : 4294967295) : 4294967295;
$l42 = 0;
$l40 = 0;
$l44 = 1097374;
$l35 = 0;
break 2;
} while (false);
$t17 = __loadI32($l40);
$t18 = __loadI64($l39);
$l35 = $t18;
F1543::run(($l30 + 56) & 0xFFFFFFFF, (($l35 === 0)) ? 1298368 : $t17, $l35, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14);
$l39 = 4294967295;
$t19 = __loadI64($l30 + 72);
$l35 = $t19;
$t20 = __loadI64($l30 + 64);
$l42 = $t20;
$t21 = __loadI32($l30 + 60);
$l40 = $t21;
$t22 = __loadI32($l30 + 56);
$l44 = $t22;
} while (false);
__storeI64($l30 + 10456, $l35);
__storeI64($l30 + 10448, $l42);
__storeI32($l30 + 10444, $l40);
__storeI32($l30 + 10440, $l44);
$t23 = ($l41 === 0);
if ($t23) { break 2; }
$t24 = ($l39 !== 4294967295);
if ($t24) { break 2; }
$t25 = ($l35 < 1);
if ($t25) { break 1; }
F64::run(($l30 + 10440) & 0xFFFFFFFF);
} while (false);
$l37 = __add64($l37, 1);
$l36 = ($l36 + 608) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t26 = __loadF64($l1 + 496);
$l45 = $t26;
$t27 = __loadF64($l1 + 488);
$l46 = $t27;
$t28 = F152::run(1.0, $l2);
$l47 = $t28;
$l42 = 0;
$l36 = 0;
$l48 = 0.0;
$t29 = F152::run(1.0, $l3);
$l49 = $t29;
$t30 = __loadF64($l1 + 504);
$l50 = $t30;
$t31 = F157::run($l4, $l50);
$l51 = $t31;
$t32 = F152::run($l50 + $l47, $l5);
$l52 = $t32;
$l53 = 0.0;
$t33 = __loadF64($l1 + 480);
$l54 = $t33;
$l47 = $l54;
$l41 = 4;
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
$t34 = __loadI328U($l38 + 594);
$l40 = $t34;
$t35 = $l40;
if ($t35 === 0) { break 20; } elseif ($t35 === 1) { break 4; } elseif ($t35 === 2) { break 6; } elseif ($t35 === 3) { break 8; } elseif ($t35 === 4) { break 1; } elseif ($t35 === 5) { break 2; } elseif ($t35 === 6) { break 5; } elseif ($t35 === 7) { break 7; } elseif ($t35 === 8) { break 9; } elseif ($t35 === 9) { break 3; } elseif ($t35 === 10) { break 11; } elseif ($t35 === 11) { break 11; } elseif ($t35 === 12) { break 11; } else { break 10; }
} while (false);
$l47 = $l54;
break 17;
} while (false);
$t36 = __loadF64($l1 + 472);
$l48 = $t36 - $l45;
$l47 = $l45;
$l53 = 0.0;
break 17;
} while (false);
$t37 = __loadF64($l1 + 472);
$l48 = $t37 - $l45;
$l47 = $l45;
break 15;
} while (false);
$l41 = 0;
$l36 = 1;
$t38 = F152::run(1.0, $l52 - $l51);
$l50 = $t38;
break 13;
} while (false);
$t39 = __loadF64($l1 + 472);
$l48 = $t39 - $l45;
$l36 = 1;
$t40 = F152::run(1.0, $l52 - $l51);
$l50 = $t40;
break 11;
} while (false);
$l42 = 1;
$l41 = 0;
$l36 = 1;
$t41 = F152::run(1.0, $l52 - $l51);
$l50 = $t41;
break 11;
} while (false);
$t42 = __loadF64($l1 + 472);
$l48 = $t42 - $l45;
$l42 = 1;
$l36 = 1;
$t43 = F152::run(1.0, $l52 - $l51);
$l50 = $t43;
break 9;
} while (false);
$l42 = 2;
$l41 = 0;
$l36 = 1;
$t44 = F152::run(1.0, $l52 - $l51);
$l50 = $t44;
break 9;
} while (false);
$t45 = __loadF64($l1 + 472);
$l48 = $t45 - $l45;
$l42 = 2;
$l36 = 1;
$t46 = F152::run(1.0, $l52 - $l51);
$l50 = $t46;
break 7;
} while (false);
$l50 = $l46;
$l53 = $l52;
} while (false);
$l41 = 0;
$l36 = 1;
$l47 = $l49;
$l48 = $l54;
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
$t47 = ($l40 + 4294967295) & 0xFFFFFFFF;
if ($t47 === 0) { break 20; } elseif ($t47 === 1) { break 1; } elseif ($t47 === 2) { break 2; } elseif ($t47 === 3) { break 11; } elseif ($t47 === 4) { break 11; } elseif ($t47 === 5) { break 5; } elseif ($t47 === 6) { break 3; } elseif ($t47 === 7) { break 4; } elseif ($t47 === 8) { break 11; } elseif ($t47 === 9) { break 13; } elseif ($t47 === 10) { break 6; } elseif ($t47 === 11) { break 7; } elseif ($t47 === 12) { break 10; } elseif ($t47 === 13) { break 8; } elseif ($t47 === 14) { break 9; } else { break 11; }
} while (false);
$l42 = 1;
break 14;
} while (false);
$l42 = 2;
break 13;
} while (false);
$l42 = 1;
break 2;
} while (false);
$l42 = 2;
} while (false);
$l36 = 1;
$l47 = $l49;
$l48 = $l54;
$l41 = 1;
break 15;
} while (false);
$l42 = 1;
break 7;
} while (false);
$l42 = 2;
break 6;
} while (false);
$l42 = 1;
break 2;
} while (false);
$l42 = 2;
} while (false);
$l41 = 3;
break 4;
} while (false);
$l36 = 0;
$l47 = $l49;
$l48 = $l54;
break 8;
} while (false);
$l39 = ($l30 + 14168) & 0xFFFFFFFF;
$l44 = ((($l30 + 14088) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l55 = ((($l30 + 10552) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l31 = ($l30 + 14304) & 0xFFFFFFFF;
$l56 = ($l30 + 14280) & 0xFFFFFFFF;
$l57 = ((($l30 + 14784) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l24 = ($l30 + 12096) & 0xFFFFFFFF;
$l41 = ($l30 + 11944) & 0xFFFFFFFF;
$l20 = ($l30 + 10720) & 0xFFFFFFFF;
$l58 = ((($l30 + 14912) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l22 = ($l30 + 13898) & 0xFFFFFFFF;
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t48 = ($l25 === $l34);
if ($t48) { break 1; }
$t49 = __loadI32($l30 + 10528);
$l36 = $t49;
$l38 = ($l36 + (__mul32((($l25 & 0xFFFFFFFF)), 160))) & 0xFFFFFFFF;
$t50 = __loadI64($l38 + 120);
$l35 = $t50;
$t51 = !__ltu64($l35, $l33);
if ($t51) { break 2; }
$t52 = __loadI32($l1 + 320);
$l59 = $t52;
$t53 = __loadI328U($l38 + 153);
$l40 = $t53;
$l60 = (int)(($l40 < 2));
do {
do {
$t54 = __loadI328U($l38 + 152);
$t55 = $t54;
if ($t55) { break 1; }
$t56 = __loadF64($l38 + 136);
$l47 = $t56;
break 2;
} while (false);
$t57 = __loadF64((($l38 + (($l60) ? 16 : 24)) & 0xFFFFFFFF));
$l47 = $t57;
$t58 = ($l40 === 4);
if ($t58) { break 1; }
$l37 = 0;
__storeI64($l30 + 10880, 0);
__storeI64($l30 + 10872, 0);
__storeI64($l30 + 10864, 0);
$l61 = 0;
__storeI328($l30 + 14090, 0);
__storeI3216($l30 + 14088, 0);
$l62 = (((($l34 === 0)) ? 1298368 : $l36) + 153) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l32 = ($l62 + (__mul32((($l37 & 0xFFFFFFFF)), 160))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l36 = $l32;
$t59 = ($l34 === $l37);
if ($t59) { break 2; }
$l32 = ($l36 + 160) & 0xFFFFFFFF;
$l37 = __add64($l37, 1);
$t60 = __loadI328U($l36);
$t61 = ($t60 !== $l40);
if ($t61) { continue 1; }
break;
}
$l36 = ($l36 + 4294967143) & 0xFFFFFFFF;
$t62 = __loadI64($l36 + 128);
$l42 = $t62;
$t63 = !__ltu64($l42, 3);
if ($t63) { break 6; }
$l32 = ($l42 & 0xFFFFFFFF);
$t64 = __loadI328U($l36 + 152);
__storeI328((((($l30 + 14088) & 0xFFFFFFFF) + $l32) & 0xFFFFFFFF), $t64);
$t65 = __loadF64($l36 + 136);
__storeF64((((($l30 + 10864) & 0xFFFFFFFF) + (($l32 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $t65);
$l61 = ((int)(($l42 === 1))) | $l61;
continue 2;
} while (false);
break;
}
do {
$t66 = (($l61 & 1) === 0);
if ($t66) { break 1; }
$t67 = __loadF64($l30 + 10872);
$l50 = $t67;
do {
$t68 = __loadI328U($l30 + 14089);
$t69 = ($t68 !== 1);
if ($t69) { break 1; }
$t70 = __loadF64($l30 + 10864);
$l53 = $t70;
$t71 = __loadI328U($l30 + 14088);
$l36 = $t71;
$t72 = __loadF64($l30 + 10880);
$l5 = $t72;
$t73 = __loadI328U($l30 + 14090);
$l32 = $t73;
$t74 = F152::run(($l36) ? (0.0) : $l53, ($l32) ? (0.0) : $l5);
$l51 = $t74;
$l48 = $l47;
do {
$t75 = F152::run(($l36) ? $l53 : (0.0), ($l32) ? $l5 : (0.0));
$l53 = $t75;
$l53 = $l50 + ($l53 + $l53);
$t76 = (((int)(($l53 > (0.0)))) === 0);
if ($t76) { break 1; }
$l48 = __fdiv(($l47 * $l50), $l53);
} while (false);
$t77 = F157::run($l48, $l47 - ($l51 + $l51));
$t78 = F152::run(0.0, $t77);
$l50 = $t78;
} while (false);
do {
$t79 = __loadI64($l38 + 128);
$t80 = ($t79 !== 1);
if ($t80) { break 1; }
$l47 = $l50;
break 3;
} while (false);
$t81 = F152::run(0.0, ($l47 - $l50) * (0.5));
$l47 = $t81;
break 2;
} while (false);
$t82 = __loadI64($l38 + 128);
$l37 = __sub64(2, $t82);
$t83 = !__ltu64($l37, 3);
if ($t83) { break 5; }
do {
$l36 = ($l37 & 0xFFFFFFFF);
$t84 = __loadI328U((((($l30 + 14088) & 0xFFFFFFFF) + $l36) & 0xFFFFFFFF));
$t85 = $t84;
if ($t85) { break 1; }
$t86 = __loadF64((((($l30 + 10864) & 0xFFFFFFFF) + (($l36 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t87 = F152::run(0.0, $l47 - $t86);
$l47 = $t87;
break 2;
} while (false);
do {
$t88 = __loadF64($l30 + 10864);
$t89 = __loadF64($l30 + 10880);
$l50 = $t88 + $t89;
$t90 = (((int)(($l50 > (0.0)))) === 0);
if ($t90) { break 1; }
$t91 = __loadF64($l38 + 136);
$l47 = __fdiv(($l47 * $t91), $l50);
break 2;
} while (false);
$l47 = $l47 * (0.5);
} while (false);
$l32 = ($l59 + (__mul32((($l35 & 0xFFFFFFFF)), 608))) & 0xFFFFFFFF;
$t92 = __loadF64($l38 + 16);
$l53 = $t92;
$t93 = __loadF64($l38 + 88);
$l51 = $t93;
$t94 = __loadF64($l38 + 72);
$l4 = $t94;
$t95 = __loadF64($l38 + 56);
$t96 = __loadF64($l38 + 40);
$t97 = __loadI328U($l32 + 598);
$l36 = $t97;
$t98 = F1544::run(($l32 + 320) & 0xFFFFFFFF, ($l32 + 368) & 0xFFFFFFFF, ($l32 + 392) & 0xFFFFFFFF, $l53, ((($l60) ? $l47 : $l53) - $l51) - $l4, $t95 + $t96, $l36);
$l50 = $t98;
$t99 = __loadF64($l38 + 24);
$l5 = $t99;
$l60 = $l40 & 254;
$t100 = __loadF64($l38 + 64);
$l48 = $t100;
$t101 = __loadF64($l38 + 80);
$l3 = $t101;
$t102 = __loadF64($l38 + 32);
$t103 = __loadF64($l38 + 48);
$t104 = F1544::run(($l32 + 344) & 0xFFFFFFFF, ($l32 + 416) & 0xFFFFFFFF, ($l32 + 440) & 0xFFFFFFFF, $l5, (((($l60 === 2)) ? $l47 : $l5) - $l48) - $l3, $t102 + $t103, $l36);
$l47 = $t104;
$t105 = __loadI328U($l32 + 594);
$l36 = $t105;
do {
do {
$t106 = ($l40 !== 2);
if ($t106) { break 1; }
$l59 = (int)((($l36 & 11) === 0));
$l40 = 1;
break 2;
} while (false);
do {
$t107 = $l40;
if ($t107) { break 1; }
$l59 = 1;
break 7;
} while (false);
$l59 = (int)((($l36 & 11) === 0));
$t108 = ($l40 <= 1);
if ($t108) { break 6; }
$l36 = $l36 & 255;
$l40 = ((int)(($l36 === 0))) | ((int)(($l36 === 5)));
} while (false);
$l53 = $l53 - $l50;
$t109 = __loadI328U((($l32 + 40) & 0xFFFFFFFF));
$l36 = $t109;
do {
do {
do {
$t110 = __loadI328U((($l32 + 88) & 0xFFFFFFFF));
$t111 = $t110;
if ($t111) { break 1; }
$t112 = $l36 & 255;
if ($t112) { break 2; }
$l51 = $l53 * (0.5);
break 3;
} while (false);
$t113 = ($l40 ^ 1) | ((int)((($l36 & 255) === 0)));
if ($t113) { break 2; }
} while (false);
$l51 = $l53 - $l4;
} while (false);
$t114 = ($l60 !== 2);
if ($t114) { break 6; }
$t115 = __loadI64($l38 + 128);
$l48 = $l48 + ((((($l5 - $l47) - $l48) - $l3) * (__u64tof($t115))) * (0.5));
break 7;
} while (false);
$t116 = __loadI32($l30 + 10528);
$t117 = __loadI64($l30 + 10544);
F1545::run($t116, $l34, $t117);
do {
$t118 = __loadI328U($l30 + 10464);
$t119 = ($t118 !== 1);
if ($t119) { break 1; }
F1539::run(($l30 + 10464) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l30 + 14992) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1378629295, 410);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1130382839, 41);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1130382839, 158);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t120 = __loadI64($l38 + 128);
$l51 = $l51 + ((((($l53 - $l50) - $l51) - $l4) * (__u64tof($t120))) * (0.5));
} while (false);
$l53 = $l5 - $l47;
$t121 = __loadI328U((($l32 + 64) & 0xFFFFFFFF));
$l36 = $t121;
do {
do {
$t122 = __loadI328U((($l32 + 16) & 0xFFFFFFFF));
$t123 = $t122;
if ($t123) { break 1; }
$t124 = $l36 & 255;
if ($t124) { break 2; }
$l48 = $l53 * (0.5);
break 3;
} while (false);
$t125 = ($l59 ^ 1) | ((int)((($l36 & 255) === 0)));
if ($t125) { break 2; }
} while (false);
$l48 = $l53 - $l3;
} while (false);
__storeF64($l30 + 10408, $l47);
$t126 = __loadF64($l38 + 8);
$l3 = $l48 + $t126;
__storeF64($l30 + 10392, $l3);
$t127 = __loadF64($l38);
$l4 = $l51 + $t127;
__storeF64($l30 + 10384, $l4);
__storeF64($l30 + 10400, $l50);
do {
$t128 = (((int)(($l50 > (0.0)))) === 0);
if ($t128) { break 1; }
$t129 = (((int)(($l47 > (0.0)))) === 0);
if ($t129) { break 1; }
F1509::run(($l30 + 14056) & 0xFFFFFFFF, ($l30 + 10384) & 0xFFFFFFFF);
$t130 = __loadF64($l30 + 14072);
$l48 = $t130;
$t131 = __loadF64($l30 + 14080);
$l53 = $t131;
F1510::run(($l30 + 13992) & 0xFFFFFFFF, ($l32 + 96) & 0xFFFFFFFF, $l48, $l53);
do {
$t132 = __loadI328U((($l32 + 593) & 0xFFFFFFFF));
$t133 = ($t132 === 0);
if ($t133) { break 1; }
$t134 = __loadI32($l32 + 590);
F1513::run($l0, ($l30 + 14056) & 0xFFFFFFFF, ($l30 + 13992) & 0xFFFFFFFF, $t134);
} while (false);
$l60 = ((int)(($l48 > (0.0)))) & ((int)(($l53 > (0.0))));
$l5 = ($l48 + $l48) * $l53;
$t135 = __loadI64($l32 + 304);
$l43 = $t135;
$l35 = __add64($l43, -1);
$l37 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t136 = ($l43 === $l37);
if ($t136) { break 1; }
$l42 = __sub64($l35, $l37);
$t137 = __ltu64($l35, $l42);
if ($t137) { break 2; }
do {
$t138 = __loadI32($l32 + 296);
$l36 = ($t138 + (__mul32((($l42 & 0xFFFFFFFF)), 472))) & 0xFFFFFFFF;
$t139 = __loadI64($l36 + 464);
$l42 = $t139;
$t140 = (($l42 & 255) !== 1);
if ($t140) { break 1; }
F782::run(($l30 + 10864) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, $l41, ($l36 + 304) & 0xFFFFFFFF, 56);
__copy($__bloodpdfEngineM, $l24, ($l36 + 360) & 0xFFFFFFFF, 48);
$t141 = __loadI3216U($l36 + 432);
$l40 = $t141;
$t142 = __loadI328U((($l36 + 434) & 0xFFFFFFFF));
__storeI328($l22, $t142);
__storeI3216($l30 + 13896, $l40);
F1059::run(($l30 + 14784) & 0xFFFFFFFF, ((__shru64($l42, 32)) & 0xFFFFFFFF), $l41, $l50, $l47, $l16, $l17);
do {
$t143 = __loadI328U($l30 + 14784);
$t144 = ($t143 === 0);
if ($t144) { break 1; }
F484::run(($l30 + 14088) & 0xFFFFFFFF);
$t145 = F74::run($l56, 48, 3105222937);
__copy($__bloodpdfEngineM, $t145, $l57, 48);
$t146 = F74::run($l31, 4, 3105222937);
__storeI32($t146, 0);
F1503::run($l0, ($l30 + 14088) & 0xFFFFFFFF, ($l30 + 10384) & 0xFFFFFFFF, ($l30 + 10384) & 0xFFFFFFFF, ($l30 + 13992) & 0xFFFFFFFF, ($l30 + 10864) & 0xFFFFFFFF);
F1546::run(($l30 + 14088) & 0xFFFFFFFF);
} while (false);
F805::run(($l30 + 10864) & 0xFFFFFFFF);
break 6;
} while (false);
$t147 = __loadI64((($l36 + 456) & 0xFFFFFFFF));
$l42 = $t147;
$t148 = __loadI64((($l36 + 448) & 0xFFFFFFFF));
$t149 = (((($l42 < -6917529027641081856)) ? ((__shru64($l42, 56)) & 31) : $t148) === 0);
if ($t149) { break 5; }
__storeI64($l44, 0);
__storeI64($l44 + 8, 0);
__storeI64($l39, 0);
__storeI64($l39 + 8, 0);
__storeI328($l39 + 16, 0);
__storeI64($l30 + 14128, 4618441417868443648);
__storeI64($l30 + 14120, 4622945017495814144);
__storeI64($l30 + 14112, 4650616558573448069);
__storeI64($l30 + 14104, 4648447354073241354);
__storeI64($l30 + 14096, 4622945017495814144);
__storeI64($l30 + 14088, 4622945017495814144);
__storeI64($l30 + 14160, 4624971637328130867);
__storeI64($l30 + 14152, 4624971637328130867);
$l36 = ($l36 + 440) & 0xFFFFFFFF;
$t150 = __loadI32($l32 + 586);
F1010::run(($l30 + 14912) & 0xFFFFFFFF, $l36, $t150, ($l30 + 14088) & 0xFFFFFFFF);
do {
$t151 = __loadI328U($l30 + 14912);
$t152 = ($t151 === 0);
if ($t152) { break 1; }
__copy($__bloodpdfEngineM, ($l30 + 14840) & 0xFFFFFFFF, $l58, 72);
$t153 = __loadI328U($l30 + 14906);
$t154 = ((int)(($t153 !== 0))) & $l60;
if ($t154) { break 4; }
$t155 = __loadF64($l30 + 14864);
$l51 = __fdiv(($t155 * (3.141592653589793)), (180.0));
$t156 = F221::run($l51);
$t157 = F220::run($l51);
$l51 = ($l48 * (\abs($t156))) + ($l53 * (\abs($t157)));
break 5;
} while (false);
__storeI64($l44, 0);
__storeI64($l44 + 8, 0);
__storeI64($l39, 0);
__storeI64($l39 + 8, 0);
__storeI328($l39 + 16, 0);
__storeI64($l30 + 14128, 4618441417868443648);
__storeI64($l30 + 14120, 4622945017495814144);
__storeI64($l30 + 14112, 4650616558573448069);
__storeI64($l30 + 14104, 4648447354073241354);
__storeI64($l30 + 14096, 4622945017495814144);
__storeI64($l30 + 14088, 4622945017495814144);
__storeI64($l30 + 14160, 4624971637328130867);
__storeI64($l30 + 14152, 4624971637328130867);
F1009::run(($l30 + 10552) & 0xFFFFFFFF, $l36, 4278190080, ($l30 + 14088) & 0xFFFFFFFF);
$t158 = __loadI328U($l30 + 10552);
$t159 = ($t158 === 0);
if ($t159) { break 5; }
F1516::run($l0, ($l30 + 14056) & 0xFFFFFFFF, ($l30 + 13992) & 0xFFFFFFFF, $l55);
break 5;
} while (false);
__storeI328($l30 + 14088, 0);
F1547::run($l0, ($l30 + 14056) & 0xFFFFFFFF, ($l30 + 13992) & 0xFFFFFFFF, ($l32 + 488) & 0xFFFFFFFF, ($l32 + 536) & 0xFFFFFFFF, ($l32 + 504) & 0xFFFFFFFF, ($l32 + 520) & 0xFFFFFFFF, 0, ($l30 + 14088) & 0xFFFFFFFF);
break 6;
} while (false);
F45::run(783496810, 30);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t160 = F855::run($l48, $l53);
$l51 = __fdiv($l5, $t160);
} while (false);
F858::run(($l30 + 14840) & 0xFFFFFFFF, $l51);
__copy($__bloodpdfEngineM, $l20, ($l30 + 14840) & 0xFFFFFFFF, 72);
__copy($__bloodpdfEngineM, ($l30 + 10792) & 0xFFFFFFFF, $l20, 72);
F1515::run($l0, ($l30 + 14056) & 0xFFFFFFFF, ($l30 + 13992) & 0xFFFFFFFF, ($l30 + 10792) & 0xFFFFFFFF);
} while (false);
$l37 = __add64($l37, 1);
continue 1;
}
} while (false);
$l25 = __add64($l25, 1);
do {
$t161 = __loadI32($l38 + 148);
$l36 = $t161;
$t162 = ($l36 === 4294967295);
if ($t162) { break 1; }
$t163 = !__ltu64($l36, $l19);
if ($t163) { break 1; }
$l51 = 0.0;
$t164 = __loadF64($l38 + 56);
$t165 = __loadF64($l38 + 40);
$t166 = F152::run(0.0, ($l50 - $t164) - $t165);
$l50 = $t166;
$t167 = __loadF64($l38 + 32);
$t168 = __loadF64($l38 + 48);
$t169 = F152::run(0.0, ($l47 - $t167) - $t168);
$l47 = $t169;
$t170 = __loadI64($l29 + 8);
$l37 = $t170;
$t171 = __loadI64($l28 + 216);
$l35 = $t171;
F110::run(($l30 + 10280) & 0xFFFFFFFF, ($l18 + (__mul32($l36, 136))) & 0xFFFFFFFF, $l28, $l29);
$t172 = __loadF64($l38 + 56);
$t173 = __loadF64($l30 + 10296);
$t174 = __loadI328U($l32 + 596);
$t175 = F1236::run($l4 + $t172, $l50, $t173, $t174);
$l50 = $t175;
$t176 = __loadF64($l38 + 32);
$l48 = $l3 + $t176;
$t177 = __loadF64($l30 + 10304);
$l47 = $l47 - $t177;
do {
do {
do {
$t178 = __loadI328U($l32 + 597);
$t179 = ($t178 + 4294967295) & 0xFFFFFFFF;
if ($t179 === 0) { break 3; } elseif ($t179 === 1) { break 2; } elseif ($t179 === 2) { break 2; } elseif ($t179 === 3) { break 1; } else { break 2; }
} while (false);
$l51 = $l47;
break 2;
} while (false);
$l51 = $l47 * (0.5);
} while (false);
$t180 = __loadF64($l30 + 10280);
$t181 = __loadF64($l30 + 10288);
F558::run(($l30 + 10280) & 0xFFFFFFFF, $l50 - $t180, ($l48 + $l51) - $t181, $l28, $l29);
__storeI64($l30 + 152, 0);
__storeI64($l30 + 144, 0);
__storeI64($l30 + 168, -4616189618054758400);
__storeI64($l30 + 160, -4616189618054758400);
F696::run($l0, ($l30 + 10280) & 0xFFFFFFFF, $l26, $l27, $l28, $l29, $l15, $l16, $l17, ($l30 + 144) & 0xFFFFFFFF);
F700::run($l28, $l35);
F461::run($l29, $l37);
continue 2;
} while (false);
$l36 = ($l38 + 96) & 0xFFFFFFFF;
$t182 = __loadI64((($l38 + 112) & 0xFFFFFFFF));
$l37 = $t182;
$t183 = __loadI64((($l38 + 104) & 0xFFFFFFFF));
$t184 = (((($l37 < -6917529027641081856)) ? ((__shru64($l37, 56)) & 31) : $t183) === 0);
if ($t184) { continue 1; }
$t185 = __loadF64($l32 + 552);
$t186 = ($t185 <= (0.0));
if ($t186) { continue 1; }
$t187 = __loadI32($l38 + 144);
$l40 = $t187;
F1548::run(($l30 + 10864) & 0xFFFFFFFF, $l32);
__copy($__bloodpdfEngineM, ($l30 + 7152) & 0xFFFFFFFF, ($l30 + 10864) & 0xFFFFFFFF, 3128);
$t188 = __loadF64($l38 + 56);
$t189 = __loadF64($l38 + 40);
$t190 = F152::run(0.0, ($l50 - $t188) - $t189);
$l48 = $t190;
$t191 = __loadF64($l38 + 32);
$t192 = __loadF64($l38 + 48);
$t193 = F152::run(0.0, ($l47 - $t191) - $t192);
$l51 = $t193;
$t194 = __loadF64($l32 + 552);
F1549::run(($l30 + 7128) & 0xFFFFFFFF, $l15, $l40, $l36, $t194, $l48, ($l30 + 7152) & 0xFFFFFFFF);
$t195 = F1127::run($l15, $l40, ($l30 + 7152) & 0xFFFFFFFF);
$l47 = $t195;
F805::run(($l30 + 7152) & 0xFFFFFFFF);
$t196 = __loadF64($l32 + 552);
$t197 = F117::run($l15, $l40, $t196);
$l50 = $t197;
$t198 = __loadF64($l32 + 552);
$t199 = F118::run($l15, $l40, $t198);
$l53 = -$t199;
$l60 = 0;
do {
$t200 = ($l40 < 14);
if ($t200) { break 1; }
$t201 = __loadI64($l15 + 32);
$l60 = (int)(__ltu64(((($l40 + 4294967282) & 0xFFFFFFFF)), $t201));
} while (false);
F140::run(($l30 + 24) & 0xFFFFFFFF, $l60, $l47, $l50, $l53);
$t202 = __loadI64($l30 + 7136);
$l35 = $t202;
$l5 = $l51 - ($l47 * (__u64tof($l35)));
$l51 = 0.0;
$t203 = __loadF64($l30 + 24);
$l53 = $t203;
do {
do {
do {
$t204 = __loadI328U($l32 + 597);
$t205 = ($t204 + 4294967295) & 0xFFFFFFFF;
if ($t205 === 0) { break 3; } elseif ($t205 === 1) { break 2; } elseif ($t205 === 2) { break 2; } elseif ($t205 === 3) { break 1; } else { break 2; }
} while (false);
$l51 = $l5;
break 2;
} while (false);
$l51 = $l5 * (0.5);
} while (false);
$t206 = __loadF64($l38 + 32);
$l50 = $l53 + ($l50 + ($l51 + ($l3 + $t206)));
$l51 = $l50;
do {
$t207 = ($l60 === 0);
if ($t207) { break 1; }
$t208 = F1550::run($l50);
$l51 = $t208;
} while (false);
do {
do {
$t209 = ($l35 === 1);
if ($t209) { break 1; }
$t210 = __loadI32($l30 + 7128);
$l59 = $t210;
break 2;
} while (false);
$t211 = __loadI32($l30 + 7128);
$l59 = $t211;
$t212 = __loadI64($l32 + 232);
$t213 = ($l60 ^ 1) | ((int)(__ltu64($t212, 2)));
if ($t213) { break 1; }
$t214 = __loadF64($l59 + 32);
$t215 = ($t214 != (0.0));
if ($t215) { break 1; }
$t216 = __loadI64($l30 + 7144);
F1551::run($l59, 1, $t216);
$l35 = 0;
__storeI64($l30 + 7120, 0);
__storeI64($l30 + 7112, 0);
__storeI64($l30 + 7104, 0);
__storeI64($l30 + 7080, 0);
__storeI64($l30 + 7088, 0);
__storeI64($l30 + 7096, 0);
$t217 = __loadI64($l32 + 232);
$l43 = $t217;
$l50 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l36 = __mul32((($l35 & 0xFFFFFFFF)), 112);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t218 = ($l43 === $l35);
if ($t218) { break 2; }
$t219 = __loadI32($l32 + 224);
$t220 = __loadI64($l32 + 232);
F1543::run($l30, (($t220 === 0)) ? 1298368 : (($t219 + $l36) & 0xFFFFFFFF), 1, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14);
$t221 = __loadI64($l30 + 16);
$l37 = $t221;
__storeI64($l30 + 7072, $l37);
$t222 = __loadI64($l30 + 8);
$l42 = $t222;
__storeI64($l30 + 7064, $l42);
$t223 = __loadI64($l30);
__storeI64($l30 + 7056, $t223);
do {
$t224 = (((($l37 < -6917529027641081856)) ? ((__shru64($l37, 56)) & 31) : $l42) !== 0);
if ($t224) { break 1; }
do {
$t225 = ($l37 < 1);
if ($t225) { break 1; }
F64::run(($l30 + 7056) & 0xFFFFFFFF);
} while (false);
$l35 = __add64($l35, 1);
$l36 = ($l36 + 112) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l35 = __add64($l35, 1);
$t226 = __loadF64($l32 + 552);
$t227 = __loadF64($l32 + 568);
$t228 = __loadI328U($l32 + 599);
$t229 = __loadI328U($l32 + 600);
$t230 = F1137::run($l15, $l40, ($l30 + 7056) & 0xFFFFFFFF, $t226, $t227, $t228, $t229);
$l47 = $t230;
$t231 = F74::run(($l30 + 7104) & 0xFFFFFFFF, 24, 2757258591);
$l36 = $t231;
$t232 = __loadI64($l30 + 7072);
__storeI64($l36 + 16, $t232);
$t233 = __loadI64($l30 + 7064);
__storeI64($l36 + 8, $t233);
$t234 = __loadI64($l30 + 7056);
__storeI64($l36, $t234);
$t235 = F74::run(($l30 + 7080) & 0xFFFFFFFF, 8, 2757258591);
$l47 = (($l47 <= (0.0))) ? $l47 : ((\ceil((($l47 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
__storeF64($t235, $l47);
$l50 = $l50 + $l47;
continue 2;
} while (false);
break;
}
$l60 = ($l32 + 586) & 0xFFFFFFFF;
$l37 = 0;
$t236 = __loadF64($l38 + 56);
$t237 = __loadI328U($l32 + 596);
$t238 = F1236::run($l4 + $t236, $l48, $l50, $t237);
$l50 = $t238;
$t239 = __loadI64($l30 + 7088);
$l42 = $t239;
$t240 = __loadI64($l30 + 7112);
$l35 = $t240;
$t241 = __loadI32($l30 + 7104);
$l59 = $t241;
$l36 = $l59;
$t242 = __loadI32($l30 + 7080);
$l61 = $t242;
$l38 = $l61;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t243 = ($l35 === $l37);
if ($t243) { break 1; }
$t244 = __loadF64($l32 + 552);
$t245 = __loadF64($l32 + 568);
$t246 = __loadI328U($l32 + 599);
$t247 = __loadI328U($l32 + 600);
F1192::run(($l30 + 6744) & 0xFFFFFFFF, $l15, $l40, $l36, $t244, $l60, $l50, $l51, $t245, 0.0, $t246, $t247);
F1552::run($l15, ($l30 + 6744) & 0xFFFFFFFF);
F1368::run($l0, ($l30 + 6744) & 0xFFFFFFFF);
$t248 = ($l42 !== $l37);
if ($t248) { break 2; }
F48::run(1378629295, 806);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t249 = __loadI64($l30 + 7096);
$t250 = ($t249 === 0);
if ($t250) { break 1; }
F85::run($l61);
} while (false);
$t251 = __loadI64($l30 + 7120);
F347::run($l59, $l35, $t251);
continue 4;
} while (false);
$l36 = ($l36 + 24) & 0xFFFFFFFF;
$l37 = __add64($l37, 1);
$t252 = __loadF64($l38);
$l50 = $l50 + $t252;
$l38 = ($l38 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l61 = ($l32 + 586) & 0xFFFFFFFF;
$t253 = __loadI64($l30 + 7144);
$l42 = $t253;
$l37 = $l35;
$l36 = $l59;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t254 = ($l37 === 0);
if ($t254) { break 2; }
$t255 = __loadF64($l38 + 56);
$t256 = __loadF64((($l36 + 24) & 0xFFFFFFFF));
$t257 = __loadI328U($l32 + 596);
$t258 = F1236::run($l4 + $t255, $l48, $t256, $t257);
$l53 = $t258;
$t259 = __loadF64($l32 + 552);
$l5 = $t259;
$l51 = $l50;
do {
$t260 = ($l60 === 0);
if ($t260) { break 1; }
$t261 = F1550::run($l50);
$l51 = $t261;
} while (false);
$t262 = __loadF64($l32 + 568);
$t263 = __loadF64((($l36 + 32) & 0xFFFFFFFF));
$t264 = __loadI328U($l32 + 599);
$t265 = __loadI328U($l32 + 600);
F1192::run(($l30 + 6432) & 0xFFFFFFFF, $l15, $l40, $l36, $l5, $l61, $l53, $l51, $t262, $t263, $t264, $t265);
F1552::run($l15, ($l30 + 6432) & 0xFFFFFFFF);
F1368::run($l0, ($l30 + 6432) & 0xFFFFFFFF);
$l37 = __add64($l37, -1);
$l36 = ($l36 + 48) & 0xFFFFFFFF;
$l50 = $l47 + $l50;
continue 1;
}
} while (false);
F1551::run($l59, $l35, $l42);
continue 1;
}
} while (false);
$l41 = 2;
} while (false);
$l36 = 0;
} while (false);
$l47 = $l49;
$l48 = $l54;
break 5;
} while (false);
$l47 = $l45;
$l53 = $l51;
$l41 = 1;
break 4;
} while (false);
$l47 = $l54;
$l53 = $l51;
break 3;
} while (false);
$l53 = $l52;
$l50 = $l46;
} while (false);
$l41 = 4;
} while (false);
$t266 = F255::run($l38, $l47);
$l54 = $t266;
$t267 = F255::run(($l38 + 24) & 0xFFFFFFFF, $l50);
$l45 = $t267;
$t268 = F255::run(($l38 + 48) & 0xFFFFFFFF, $l47);
$l52 = $t268;
$t269 = F255::run(($l38 + 72) & 0xFFFFFFFF, $l50);
$l49 = $t269;
$t270 = __loadF64($l38 + 160);
$t271 = __loadF64($l38 + 192);
$l51 = $t270 + (($l47 * $t271) * (0.01));
$t272 = __loadF64($l38 + 488);
$t273 = __loadI328U((($l38 + 500) & 0xFFFFFFFF));
$t274 = F622::run($t272, $t273);
$l46 = $t274;
$t275 = __loadF64($l38 + 168);
$t276 = __loadF64($l38 + 200);
$l63 = $t275 + (($l50 * $t276) * (0.01));
$t277 = __loadF64($l38 + 536);
$t278 = __loadI328U((($l38 + 548) & 0xFFFFFFFF));
$t279 = F622::run($t277, $t278);
$l64 = $t279;
$t280 = __loadF64($l38 + 176);
$t281 = __loadF64($l38 + 208);
$l65 = $t280 + (($l47 * $t281) * (0.01));
$t282 = __loadF64($l38 + 504);
$t283 = __loadI328U((($l38 + 516) & 0xFFFFFFFF));
$t284 = F622::run($t282, $t283);
$l66 = $t284;
$t285 = __loadF64($l38 + 184);
$t286 = __loadF64($l38 + 216);
$l67 = $t285 + (($l50 * $t286) * (0.01));
$t287 = __loadF64($l38 + 520);
$t288 = __loadI328U((($l38 + 532) & 0xFFFFFFFF));
$t289 = F622::run($t287, $t288);
$l68 = $t289;
do {
do {
$t290 = __loadI64((($l38 + 472) & 0xFFFFFFFF));
$l35 = $t290;
$t291 = ($l35 !== 0);
if ($t291) { break 1; }
$t292 = __loadI64($l38 + 288);
$l35 = $t292;
__storeI64($l30 + 96, $l35);
$t293 = __loadI64($l38 + 280);
__storeI64($l30 + 88, $t293);
$t294 = __loadI64($l38 + 272);
__storeI64($l30 + 80, $t294);
do {
do {
$t295 = ($l35 > 0);
if ($t295) { break 1; }
$t296 = ($l35 !== -5764607523034234880);
if ($t296) { break 2; }
} while (false);
F73::run(($l30 + 80) & 0xFFFFFFFF);
} while (false);
F75::run(($l30 + 40) & 0xFFFFFFFF, 0, 0, 0, 24, 2757258591);
$t297 = __loadI64($l30 + 48);
$l35 = $t297;
$t298 = __loadI32($l30 + 40);
$l44 = $t298;
$t299 = __loadI64($l30 + 96);
__storeI64($l44 + 16, $t299);
$t300 = __loadI64($l30 + 88);
__storeI64($l44 + 8, $t300);
$t301 = __loadI64($l30 + 80);
__storeI64($l44, $t301);
$t302 = __loadI3216U($l38 + 584);
$t303 = __loadI328U($l38 + 595);
$t304 = F1126::run($l15, $l44, 1, $t302, $t303, 100.0);
$l40 = $t304;
F347::run($l44, 1, $l35);
break 2;
} while (false);
$t305 = __loadI32($l38 + 464);
$t306 = __loadI3216U($l38 + 584);
$t307 = __loadI328U($l38 + 595);
$t308 = F1126::run($l15, $t305, $l35, $t306, $t307, 100.0);
$l40 = $t308;
} while (false);
$l46 = $l46 + $l51;
$l63 = $l64 + $l63;
$l64 = $l66 + $l65;
$l65 = $l68 + $l67;
$t309 = __loadI328U($l38 + 598);
$l44 = $t309;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t310 = ($l36 === 0);
if ($t310) { break 1; }
$l57 = ($l38 + 320) & 0xFFFFFFFF;
$t311 = __loadI328U((($l38 + 336) & 0xFFFFFFFF));
$l36 = $t311;
$l56 = (int)(($l36 === 0));
$t312 = ($l39 === 4294967295);
if ($t312) { break 2; }
$t313 = ($l39 >= $l31);
if ($t313) { break 9; }
$l51 = $l63 + $l65;
$t314 = __loadF64((((($l18 + (__mul32($l39, 136))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF));
$t315 = F1544::run($l57, ($l38 + 368) & 0xFFFFFFFF, ($l38 + 392) & 0xFFFFFFFF, $l50, $l51 + $t314, $l51, (int)((($l44 & 255) !== 0)));
$l51 = $l45 + ($l49 + $t315);
break 8;
} while (false);
$l36 = ($l38 + 344) & 0xFFFFFFFF;
$t316 = __loadI328U((($l38 + 360) & 0xFFFFFFFF));
$l56 = (int)(($t316 === 0));
$t317 = ($l39 === 4294967295);
if ($t317) { break 2; }
$t318 = ($l39 >= $l31);
if ($t318) { break 8; }
$l51 = $l46 + $l64;
$t319 = __loadF64((((($l18 + (__mul32($l39, 136))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$t320 = F1544::run($l36, ($l38 + 416) & 0xFFFFFFFF, ($l38 + 440) & 0xFFFFFFFF, $l47, $l51 + $t319, $l51, (int)((($l44 & 255) !== 0)));
$l51 = $l52 + ($l54 + $t320);
break 7;
} while (false);
$l51 = 0.0;
$t321 = $l36;
if ($t321) { break 3; }
$t322 = __loadI64($l30 + 10456);
$l35 = $t322;
$t323 = __loadI64($l30 + 10448);
$t324 = (((($l35 < -6917529027641081856)) ? ((__shru64($l35, 56)) & 31) : $t323) === 0);
if ($t324) { break 3; }
$t325 = __loadF64($l38 + 552);
$l51 = $t325;
F1548::run(($l30 + 10864) & 0xFFFFFFFF, $l38);
__copy($__bloodpdfEngineM, ($l30 + 3304) & 0xFFFFFFFF, ($l30 + 10864) & 0xFFFFFFFF, 3128);
F1549::run(($l30 + 10416) & 0xFFFFFFFF, $l15, $l40, ($l30 + 10440) & 0xFFFFFFFF, $l51, 1000000000000.0, ($l30 + 3304) & 0xFFFFFFFF);
F805::run(($l30 + 3304) & 0xFFFFFFFF);
$t326 = __loadI32($l30 + 10416);
$l60 = $t326;
$l36 = ($l60 + 24) & 0xFFFFFFFF;
$l51 = 0.0;
$t327 = __loadI64($l30 + 10424);
$l43 = $t327;
$l35 = $l43;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t328 = ($l35 === 0);
if ($t328) { break 3; }
$l35 = __add64($l35, -1);
$t329 = __loadF64($l36);
$t330 = F152::run($l51, $t329);
$l51 = $t330;
$l36 = ($l36 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l51 = $l46 + $l64;
$t331 = __loadI64($l30 + 10456);
$l35 = $t331;
$t332 = __loadI64($l30 + 10448);
$t333 = (((int)((((($l35 < -6917529027641081856)) ? ((__shru64($l35, 56)) & 31) : $t332) === 0))) === 0);
if ($t333) { break 3; }
$l66 = 0.0;
break 4;
} while (false);
$t334 = __loadI64($l30 + 10432);
F1551::run($l60, $l43, $t334);
} while (false);
$l66 = $l63 + $l65;
$t335 = F1544::run($l57, ($l38 + 368) & 0xFFFFFFFF, ($l38 + 392) & 0xFFFFFFFF, $l50, $l66 + $l51, $l66, (int)((($l44 & 255) !== 0)));
$l51 = $l45 + ($l49 + $t335);
break 3;
} while (false);
F1548::run(($l30 + 176) & 0xFFFFFFFF, $l38);
$t336 = F1127::run($l15, $l40, ($l30 + 176) & 0xFFFFFFFF);
$l66 = $t336;
F805::run(($l30 + 176) & 0xFFFFFFFF);
} while (false);
$t337 = F1544::run($l36, ($l38 + 416) & 0xFFFFFFFF, ($l38 + 440) & 0xFFFFFFFF, $l47, $l51 + $l66, $l51, (int)((($l44 & 255) !== 0)));
$l51 = $l52 + ($l54 + $t337);
} while (false);
$l35 = __add64($l37, 1);
$t338 = F742::run(($l30 + 10528) & 0xFFFFFFFF, 160, 2757258591);
$l36 = $t338;
__storeI328($l36 + 153, $l41);
__storeI64($l36 + 120, $l37);
__storeI64($l36 + 128, $l42);
__storeI32($l36 + 144, $l40);
__storeF64($l36 + 88, $l49);
__storeF64($l36 + 80, $l52);
__storeF64($l36 + 72, $l45);
__storeF64($l36 + 64, $l54);
__storeF64($l36 + 56, $l65);
__storeF64($l36 + 48, $l64);
__storeF64($l36 + 40, $l63);
__storeF64($l36 + 32, $l46);
__storeF64($l36 + 24, $l47);
$t339 = __loadI64($l30 + 10456);
__storeI64($l36 + 112, $t339);
$t340 = __loadI64($l30 + 10448);
__storeI64($l36 + 104, $t340);
$t341 = __loadI64($l30 + 10440);
__storeI64($l36 + 96, $t341);
__storeF64($l36 + 16, $l50);
__storeF64($l36 + 8, $l48);
__storeF64($l36, $l53);
__storeI328($l36 + 152, $l56);
__storeF64($l36 + 136, $l51);
__storeI32($l36 + 148, $l39);
$t342 = __loadI64($l30 + 10536);
$l34 = __add64($t342, 1);
__storeI64($l30 + 10536, $l34);
continue 2;
} while (false);
break;
}
F48::run(1378629295, 234);
throw new \RuntimeException('wasm trap: unreachable');
}
}
