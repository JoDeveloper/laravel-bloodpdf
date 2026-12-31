<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F976 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l55 = 0.0;
$l56 = 0.0;
$l57 = 0.0;
$l58 = 0.0;
$l59 = 0.0;
$l60 = 0.0;
$l61 = 0.0;
$l14 = ($__bloodpdfEngineG0 - 9968) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l14;
do {
do {
do {
do {
do {
$t0 = __loadI32($l1 + 3256);
$t1 = ($t0 <= 127);
if ($t1) { break 1; }
F143::run($l0, 0, 0);
break 2;
} while (false);
$l15 = 0;
do {
$t2 = __loadI64($l1 + 1344);
$l16 = $t2;
$l17 = $l3;
$t3 = !__ltu64($l17, $l16);
if ($t3) { break 1; }
$t4 = __loadI32($l1 + 1336);
$t5 = __loadI32((($t4 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t5;
} while (false);
__fill($__bloodpdfEngineM, ($l14 + 6600) & 0xFFFFFFFF, 0, 256);
do {
do {
$t6 = __loadI64($l1 + 264);
$t7 = !__ltu64($l15, $t6);
if ($t7) { break 1; }
do {
$t8 = __loadI32($l1 + 256);
$t9 = __loadI64((((($t8 + (__mul32($l15, 2936))) & 0xFFFFFFFF) + 1208) & 0xFFFFFFFF));
$t10 = (((int)(($t9 === 0))) === 0);
if ($t10) { break 1; }
$l18 = 1;
$l19 = $l15;
break 3;
} while (false);
$l20 = ($l14 + 6456) & 0xFFFFFFFF;
$l21 = ($l14 + 6432) & 0xFFFFFFFF;
$l22 = ($l14 + 6400) & 0xFFFFFFFF;
F365::run(($l14 + 6960) & 0xFFFFFFFF, $l1, $l15);
$t11 = __loadI32($l14 + 8160);
$l23 = $t11;
__storeI64($l14 + 8160, 0);
$t12 = __loadI64($l14 + 8168);
$l24 = $t12;
__storeI64($l14 + 8168, 0);
$t13 = __loadI64($l14 + 8176);
$l25 = $t13;
__storeI64($l14 + 8176, 0);
$l26 = ($l4 + 16) & 0xFFFFFFFF;
$l27 = ($l4 + 24) & 0xFFFFFFFF;
$l28 = (($l14 + 6856) & 0xFFFFFFFF) | 2;
$l29 = (($l14 + 6856) & 0xFFFFFFFF) | 1;
$l30 = ($l14 + 6712) & 0xFFFFFFFF;
$l31 = ($l14 + 6832) & 0xFFFFFFFF;
$l32 = ($l14 + 6752) & 0xFFFFFFFF;
$l18 = ($l14 + 6689) & 0xFFFFFFFF;
$l33 = ($l14 + 6504) & 0xFFFFFFFF;
$l34 = ((($l14 + 6880) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l35 = (($l14 + 9944) & 0xFFFFFFFF);
$l16 = $l24;
$l36 = $l23;
$l37 = 0;
$l38 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t14 = ($l16 === 0);
if ($t14) { break 1; }
__copy($__bloodpdfEngineM, ($l14 + 6880) & 0xFFFFFFFF, $l36, 80);
do {
$t15 = ($l25 !== 0);
if ($t15) { break 1; }
F998::run(($l14 + 6880) & 0xFFFFFFFF);
} while (false);
$t16 = __loadI64($l14 + 6896);
$l39 = $t16;
__storeI64($l14 + 6872, $l39);
$t17 = __loadI64($l14 + 6888);
$l40 = $t17;
__storeI64($l14 + 6864, $l40);
$t18 = __loadI64($l14 + 6880);
$l41 = $t18;
__storeI64($l14 + 6856, $l41);
__storeI64($l14 + 6880, 0);
__storeI64($l14 + 6888, 0);
__storeI64($l14 + 6896, 0);
$l42 = ($l41 & 0xFFFFFFFF);
$l19 = (int)(($l39 < -6917529027641081856));
$l43 = ($l19) ? (($l14 + 6856) & 0xFFFFFFFF) : $l42;
do {
do {
do {
$l39 = ($l19) ? ((__shru64($l39, 56)) & 31) : $l40;
$l40 = __add64($l39, -6);
$t19 = !__ltu64(4, $l40);
if ($t19) { break 1; }
$t20 = ($l39 !== 3);
if ($t20) { break 2; }
$l44 = $l27;
$t21 = __loadI648U((($l19) ? $l29 : (($l42 + 1) & 0xFFFFFFFF)));
$t22 = __loadI648U($l43);
$t23 = __loadI648U((($l19) ? $l28 : (($l42 + 2) & 0xFFFFFFFF)));
$t24 = (((($t21 << (8 & 63)) | $t22) | ($t23 << (16 & 63))) !== 7368564);
if ($t24) { break 2; }
break 3;
} while (false);
do {
do {
$t25 = ($l40 & 0xFFFFFFFF);
if ($t25 === 0) { break 1; } elseif ($t25 === 1) { break 3; } elseif ($t25 === 2) { break 3; } elseif ($t25 === 3) { break 3; } elseif ($t25 === 4) { break 2; } else { break 1; }
} while (false);
$l44 = $l27;
$t26 = __loadI6432U((($l19) ? $l28 : (($l42 + 2) & 0xFFFFFFFF)));
$t27 = __loadI6432U($l43);
$l40 = ($t26 << (32 & 63)) | $t27;
$t28 = ($l40 === 7885649516067843938);
if ($t28) { break 3; }
$l44 = $l27;
$t29 = ($l40 !== 8388068008381736296);
if ($t29) { break 2; }
break 3;
} while (false);
do {
$t30 = __loadI328U((($l19) ? $l29 : (($l42 + 1) & 0xFFFFFFFF)));
$l44 = $t30;
$t31 = ($l44 === 97);
if ($t31) { break 1; }
$t32 = ($l44 !== 105);
if ($t32) { break 2; }
$l44 = $l27;
$t33 = F20::run($l43, 264642, 10);
$t34 = $t33;
if ($t34) { break 2; }
break 3;
} while (false);
$l44 = $l27;
$t35 = F20::run($l43, 264631, 10);
$t36 = ($t35 === 0);
if ($t36) { break 2; }
} while (false);
$l44 = $l26;
} while (false);
$t37 = __loadI64($l34);
$l40 = $t37;
__storeI64($l34, 0);
__storeI64($l33, $l40);
$t38 = __loadI64($l34 + 8);
$l40 = $t38;
__storeI64($l34 + 8, 0);
__storeI64($l33 + 8, $l40);
$t39 = __loadI64($l34 + 16);
$l40 = $t39;
__storeI64($l34 + 16, 0);
__storeI64($l33 + 16, $l40);
__storeI328($l14 + 6688, 0);
__storeI328($l14 + 6600, 0);
$t40 = __loadF64($l1 + 3192);
$l45 = $t40;
$t41 = __loadF64($l1 + 3200);
$l46 = $t41;
$t42 = __loadI64($l44);
$l40 = $t42;
$t43 = __loadF64($l14 + 9592);
$l47 = $t43;
$t44 = __loadF64($l14 + 6928);
$l48 = $t44;
$t45 = __loadF64($l14 + 6936);
$l49 = $t45;
$t46 = __loadF64($l14 + 6944);
$l50 = $t46;
$t47 = __loadF64($l14 + 6952);
$l51 = $t47;
__copy($__bloodpdfEngineM, $l18, ($l14 + 6481) & 0xFFFFFFFF, 47);
__storeI64($l32, 0);
__storeI64($l32 + 8, 0);
__storeI64($l32 + 16, 0);
__storeI64($l31, 0);
__storeI64($l31 + 8, 0);
__storeI64($l31 + 13, 0);
__storeI64($l14 + 6744, $l40);
__storeI64($l14 + 6736, 1);
__storeF64($l14 + 6824, $l51);
__storeF64($l14 + 6816, $l50);
__storeF64($l14 + 6808, $l49);
__storeF64($l14 + 6800, $l46);
__storeF64($l14 + 6792, $l45);
__storeF64($l14 + 6784, $l48);
__storeF64($l14 + 6776, $l47);
do {
$l39 = __add64($l39, -3);
$t48 = __ltu64(3, $l39);
if ($t48) { break 1; }
do {
do {
do {
do {
do {
$t49 = ($l39 & 0xFFFFFFFF);
if ($t49 === 0) { break 1; } elseif ($t49 === 1) { break 4; } elseif ($t49 === 2) { break 2; } elseif ($t49 === 3) { break 3; } else { break 1; }
} while (false);
$t50 = __loadI648U((($l19) ? $l29 : (($l42 + 1) & 0xFFFFFFFF)));
$t51 = __loadI648U($l43);
$t52 = __loadI648U((($l19) ? $l28 : (($l42 + 2) & 0xFFFFFFFF)));
$t53 = (((($t50 << (8 & 63)) | $t51) | ($t52 << (16 & 63))) === 7368564);
if ($t53) { break 4; }
break 5;
} while (false);
$t54 = __loadI6432U((($l19) ? $l29 : (($l42 + 1) & 0xFFFFFFFF)));
$t55 = __loadI6432U($l43);
$t56 = ((($t54 << (32 & 63)) | $t55) === 8388068008398383474);
if ($t56) { break 3; }
break 4;
} while (false);
$t57 = __loadI6432U((($l19) ? $l28 : (($l42 + 2) & 0xFFFFFFFF)));
$t58 = __loadI6432U($l43);
$t59 = ((($t57 << (32 & 63)) | $t58) === 7885649516067843938);
if ($t59) { break 2; }
break 3;
} while (false);
$t60 = __loadI32($l43);
$t61 = ($t60 !== 1952867692);
if ($t61) { break 2; }
} while (false);
__storeI64($l14 + 6592, 0);
__storeI64($l14 + 6584, 0);
__storeI64($l14 + 6576, 0);
F1786::run($l1, $l6, $l7, ($l14 + 6576) & 0xFFFFFFFF, 0);
$t62 = __loadI64($l14 + 6872);
__storeI64($l21 + 16, $t62);
$t63 = __loadI64($l14 + 6864);
__storeI64($l21 + 8, $t63);
$t64 = __loadI64($l14 + 6856);
__storeI64($l21, $t64);
do {
do {
$t65 = __loadI64($l14 + 6448);
$l39 = $t65;
$t66 = ($l39 > 0);
if ($t66) { break 1; }
$t67 = ($l39 !== -5764607523034234880);
if ($t67) { break 2; }
} while (false);
F179::run($l21);
} while (false);
$t68 = __loadI64($l14 + 6592);
__storeI64($l20 + 16, $t68);
$t69 = __loadI64($l14 + 6584);
__storeI64($l20 + 8, $t69);
$t70 = __loadI64($l14 + 6576);
__storeI64($l20, $t70);
$t71 = __loadI64($l4);
__storeI64($l22, $t71);
$t72 = __loadI64($l4 + 8);
__storeI64($l22 + 8, $t72);
$t73 = __loadI64($l4 + 16);
__storeI64($l22 + 16, $t73);
$t74 = __loadI64($l4 + 24);
__storeI64($l22 + 24, $t74);
__storeI328($l14 + 6392, 1);
do {
$t75 = __loadI328U($l14 + 6600);
$t76 = ($t75 !== 1);
if ($t76) { break 1; }
F1798::run(($l14 + 6600) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l14 + 6600) & 0xFFFFFFFF, ($l14 + 6392) & 0xFFFFFFFF, 88);
} while (false);
F207::run(($l14 + 3456) & 0xFFFFFFFF, ($l14 + 6600) & 0xFFFFFFFF);
$t77 = __loadI328U($l14 + 3456);
$t78 = ($t77 !== 1);
if ($t78) { break 2; }
$t79 = __loadI64($l14 + 6768);
$t80 = __loadI64($l14 + 6728);
$l39 = $t80;
$t81 = __loadI64($l14 + 6720);
$t82 = ($t79 !== ((($l39 < -6917529027641081856)) ? ((__shru64($l39, 56)) & 31) : $t81));
if ($t82) { break 2; }
$t83 = __loadF64($l14 + 3464);
$l45 = $t83;
do {
$t84 = __loadI328U($l14 + 6600);
$t85 = ($t84 !== 1);
if ($t85) { break 1; }
F1798::run(($l14 + 6600) & 0xFFFFFFFF);
$t86 = __loadI64($l14 + 6728);
$l39 = $t86;
} while (false);
__fill($__bloodpdfEngineM, ($l14 + 6600) & 0xFFFFFFFF, 0, 88);
do {
$t87 = ($l39 < 1);
if ($t87) { break 1; }
F61::run($l30);
} while (false);
__storeI64($l30 + 16, 0);
__storeI64($l30 + 8, 0);
__storeI64($l30, 0);
$l19 = 1;
break 3;
} while (false);
$t88 = __loadI64(0 + 437080);
$l16 = $t88;
$l39 = $l16 & 4294967295;
__storeI64(0 + 437080, ((($l39 === 4294967295)) ? 4294967295 : (__add64($l39, 1))) | ($l16 & -4294967296));
F999::run($l23, ($l23) ? ((($l25 === 0)) ? $l24 : 0) : $l24, $l25);
__storeI6432(0 + 437080, $l16);
$t89 = __loadI328U($l14 + 8200);
$l34 = $t89;
$l19 = ($l34) ? (($l14 + 9921) & 0xFFFFFFFF) : (($l14 + 9898) & 0xFFFFFFFF);
$t90 = __loadI32($l19 + 7);
$l42 = $t90;
$t91 = __loadF64($l19 + 15);
$l52 = $t91;
__copy($__bloodpdfEngineM, ($l14 + 3456) & 0xFFFFFFFF, ($l14 + 6960) & 0xFFFFFFFF, 2936);
$l18 = (int)((((($l34) ? $l38 : $l37) & 255) !== 1));
$t92 = F168::run($l1, ($l14 + 3456) & 0xFFFFFFFF);
$l19 = $t92;
$t93 = __loadI64($l1 + 1344);
$l16 = $t93;
break 5;
} while (false);
__storeI328($l14 + 6688, 0);
do {
$t94 = __loadI328U($l14 + 6600);
$t95 = ($t94 !== 1);
if ($t95) { break 1; }
F1798::run(($l14 + 6600) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, ($l14 + 6600) & 0xFFFFFFFF, 0, 88);
do {
$t96 = __loadI64($l14 + 6728);
$t97 = ($t96 < 1);
if ($t97) { break 1; }
F61::run($l30);
} while (false);
__storeI64($l30 + 16, 0);
__storeI64($l30 + 8, 0);
__storeI64($l30, 0);
__storeI64($l14 + 6568, 0);
__storeI64($l14 + 6560, 48);
__storeI32($l14 + 6556, 0);
__storeI32($l14 + 6552, 304827);
F300::run(($l14 + 6856) & 0xFFFFFFFF, ($l14 + 6552) & 0xFFFFFFFF);
$t98 = __loadI64($l14 + 6560);
$l40 = $t98;
do {
do {
$t99 = __loadI64($l14 + 6568);
$l39 = $t99;
$t100 = ($l39 < 1);
if ($t100) { break 1; }
$l41 = __add64($l40, 12);
$t101 = __ltu64($l39, $l41);
if ($t101) { break 1; }
$t102 = __loadI32($l14 + 6552);
$l19 = $t102;
$l42 = ($l19 + (($l40 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t103 = __loadI64(0 + 267022);
__storeI64($l42, $t103);
$t104 = __loadI32(0 + 267030);
__storeI32($l42 + 8, $t104);
__storeI64($l14 + 6560, $l41);
$t105 = __loadI32($l14 + 6556);
$l42 = $t105;
break 2;
} while (false);
__storeI64($l14 + 9960, $l39);
__storeI64($l14 + 9952, $l40);
$t106 = __loadI64($l14 + 6552);
__storeI64($l14 + 9944, $t106);
F301::run(($l14 + 64) & 0xFFFFFFFF, $l35, 267022, 12, 2183022735);
$t107 = __loadI64($l14 + 80);
$l39 = $t107;
__storeI64($l14 + 6568, $l39);
$t108 = __loadI64($l14 + 72);
$l41 = $t108;
__storeI64($l14 + 6560, $l41);
$t109 = __loadI32($l14 + 68);
$l42 = $t109;
__storeI32($l14 + 6556, $l42);
$t110 = __loadI32($l14 + 64);
$l19 = $t110;
__storeI32($l14 + 6552, $l19);
} while (false);
F983::run($l1, $l19, $l42, $l41, $l39);
$l45 = 0.0;
$l19 = 0;
} while (false);
__storeI328($l14 + 6544, $l19);
__storeI64($l14 + 6536, 0);
__storeF64($l14 + 6528, $l45);
do {
$t111 = __loadI64($l14 + 6872);
$l39 = $t111;
$t112 = __loadI64($l14 + 6864);
$l19 = (int)(($l39 < -6917529027641081856));
$l39 = __add64((($l19) ? ((__shru64($l39, 56)) & 31) : $t112), -3);
$t113 = __ltu64(3, $l39);
if ($t113) { break 1; }
$t114 = __loadI32($l14 + 6856);
$l19 = ($l19) ? (($l14 + 6856) & 0xFFFFFFFF) : $t114;
do {
do {
do {
$t115 = ($l39 & 0xFFFFFFFF);
if ($t115 === 0) { break 1; } elseif ($t115 === 1) { break 4; } elseif ($t115 === 2) { break 4; } elseif ($t115 === 3) { break 2; } else { break 1; }
} while (false);
$t116 = F20::run($l19, 266919, 3);
$t117 = $t116;
if ($t117) { break 3; }
$l19 = ($l14 + 9921) & 0xFFFFFFFF;
$t118 = __loadI328U($l14 + 6688);
$l38 = $t118;
break 2;
} while (false);
$t119 = F20::run($l19, 267791, 6);
$t120 = $t119;
if ($t120) { break 2; }
$l19 = ($l14 + 9898) & 0xFFFFFFFF;
$t121 = __loadI328U($l14 + 6688);
$l37 = $t121;
} while (false);
$t122 = __loadI64($l18 + 15);
__storeI64($l19 + 15, $t122);
$t123 = __loadI64($l18 + 8);
__storeI64($l19 + 8, $t123);
$t124 = __loadI64($l18);
__storeI64($l19, $t124);
} while (false);
F1001::run(($l14 + 6960) & 0xFFFFFFFF, ($l14 + 6856) & 0xFFFFFFFF, ($l14 + 6528) & 0xFFFFFFFF);
do {
$t125 = __loadI64($l14 + 6872);
$t126 = ($t125 < 1);
if ($t126) { break 1; }
F61::run(($l14 + 6856) & 0xFFFFFFFF);
} while (false);
$l16 = __add64($l16, -1);
$l36 = ($l36 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F41::run(1091511367, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
do {
$t127 = !__ltu64($l17, $l16);
if ($t127) { break 1; }
$t128 = __loadI32($l1 + 1336);
$l34 = $t128;
do {
$t129 = __loadI64($l1 + 1352);
$t130 = ($t129 !== 0);
if ($t130) { break 1; }
__storeI64($l14 + 3432, 0);
__storeI64($l14 + 3448, 0);
__storeI64($l14 + 3440, $l16);
__storeI32($l14 + 3432, $l34);
F169::run(($l14 + 3432) & 0xFFFFFFFF, $l16, $l16, 1043307385);
$t131 = __loadI32($l14 + 3432);
$l34 = $t131;
__storeI32($l1 + 1336, $l34);
$t132 = __loadI64($l14 + 3440);
__storeI64($l1 + 1344, $t132);
$t133 = __loadI64($l14 + 3448);
__storeI64($l1 + 1352, $t133);
} while (false);
__storeI32((($l34 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l19);
$t134 = __loadI64($l1 + 264);
$t135 = !__ltu64($l19, $t134);
if ($t135) { break 2; }
$t136 = __loadI32($l1 + 256);
$l34 = ($t136 + (__mul32($l19, 2936))) & 0xFFFFFFFF;
$t137 = __loadF64($l4 + 16);
$l45 = $t137;
F148::run(($l14 + 3328) & 0xFFFFFFFF, $l34, $l45);
F149::run(($l14 + 3296) & 0xFFFFFFFF, $l34);
F150::run(($l14 + 3264) & 0xFFFFFFFF, $l34, $l45);
$t138 = __loadI64($l34 + 1312);
__storeI64($l14 + 3256, $t138);
$t139 = __loadI64($l34 + 1304);
__storeI64($l14 + 3248, $t139);
$t140 = __loadI64($l34 + 1296);
__storeI64($l14 + 3240, $t140);
$t141 = __loadI64($l34 + 1248);
__storeI64($l14 + 3216, $t141);
$t142 = __loadI64($l34 + 1256);
__storeI64($l14 + 3224, $t142);
$t143 = __loadI64($l34 + 1264);
__storeI64($l14 + 3232, $t143);
$t144 = __loadI64($l34 + 1224);
__storeI64($l14 + 3192, $t144);
$t145 = __loadI64($l34 + 1232);
__storeI64($l14 + 3200, $t145);
$t146 = __loadI64($l34 + 1240);
__storeI64($l14 + 3208, $t146);
$t147 = __loadI64($l34 + 1288);
__storeI64($l14 + 3184, $t147);
$t148 = __loadI64($l34 + 1280);
__storeI64($l14 + 3176, $t148);
$t149 = __loadI64($l34 + 1272);
__storeI64($l14 + 3168, $t149);
$t150 = __loadI328U((($l34 + 1552) & 0xFFFFFFFF));
$l30 = $t150;
$t151 = __loadI328U((($l34 + 1504) & 0xFFFFFFFF));
$l31 = $t151;
$t152 = __loadI328U((($l34 + 1480) & 0xFFFFFFFF));
$l32 = $t152;
$t153 = __loadI328U((($l34 + 1528) & 0xFFFFFFFF));
$l33 = $t153;
$t154 = __loadF64($l14 + 3304);
$l46 = $t154;
$t155 = __loadF64($l14 + 3320);
$l47 = $t155;
$t156 = __loadF64($l14 + 3352);
$l48 = $t156;
$t157 = __loadF64($l14 + 3336);
$l49 = $t157;
$t158 = __loadF64($l14 + 3312);
$l53 = $t158;
$t159 = __loadF64($l14 + 3296);
$l54 = $t159;
$t160 = __loadF64($l14 + 3328);
$l55 = $t160;
$t161 = __loadF64($l14 + 3344);
$l56 = $t161;
$t162 = __loadF64($l14 + 3288);
$l51 = $t162;
$t163 = __loadF64($l14 + 3272);
$l50 = $t163;
$t164 = __loadF64($l14 + 3264);
$l57 = $t164;
$t165 = __loadF64($l14 + 3280);
$l58 = $t165;
F189::run(($l14 + 40) & 0xFFFFFFFF, ($l1 + 1360) & 0xFFFFFFFF, $l3);
$t166 = __loadI64($l14 + 56);
$l16 = $t166;
__storeI64($l14 + 3160, $l16);
$t167 = __loadI64($l14 + 48);
__storeI64($l14 + 3152, $t167);
$t168 = __loadI64($l14 + 40);
__storeI64($l14 + 3144, $t168);
$t169 = __loadI64($l1 + 1512);
$t170 = !__ltu64($l17, $t169);
if ($t170) { break 3; }
$l59 = ($l48 + $l49) + $l47;
$t171 = __loadI32($l1 + 1504);
$t172 = __loadI328U((($t171 + (__mul32($l3, 28))) & 0xFFFFFFFF) + 27);
$t173 = F981::run(($l14 + 3144) & 0xFFFFFFFF, $t172);
$l22 = $t173;
do {
$t174 = ($l16 < 1);
if ($t174) { break 1; }
F61::run(($l14 + 3144) & 0xFFFFFFFF);
} while (false);
$l50 = ($l31) ? $l50 : (0.0);
$l51 = ($l30) ? $l51 : (0.0);
$l58 = ($l33) ? $l58 : (0.0);
$l57 = ($l32) ? $l57 : (0.0);
$l59 = $l59 + $l46;
$t175 = __loadI328U((($l34 + 1336) & 0xFFFFFFFF));
$l21 = $t175;
$t176 = F934::run(($l14 + 3240) & 0xFFFFFFFF, $l45);
$l60 = $t176;
$t177 = F934::run(($l14 + 3216) & 0xFFFFFFFF, $l45);
$l61 = $t177;
F197::run(($l14 + 24) & 0xFFFFFFFF, ($l34 + 1320) & 0xFFFFFFFF, $l45);
$t178 = __loadI328U($l34 + 2851);
$l36 = $t178 & 30;
do {
$t179 = __loadI64($l14 + 24);
$t180 = ($t179 === 1);
if ($t180) { break 1; }
$l43 = 1;
do {
$t181 = ((($l22 | ((int)(($l36 === 8)))) & 1) === 0);
if ($t181) { break 1; }
$l16 = 0;
$l47 = 0.0;
$l44 = 0;
$l46 = 0.0;
break 8;
} while (false);
$l61 = ((($l45 - $l60) - $l61) - $l51) - $l50;
do {
do {
do {
$t182 = __loadI328U($l14 + 3256);
$t183 = ($t182 === 0);
if ($t183) { break 1; }
$t184 = __loadI328U($l14 + 3232);
$t185 = $t184 & 255;
if ($t185) { break 2; }
} while (false);
F153::run(($l14 + 6960) & 0xFFFFFFFF, $l1, $l2, $l3, 0);
$t186 = __loadF64($l14 + 6968);
$l60 = ((($l51 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l51))[1]) & 9223372036854775807))) ? (0.0) : $l51) : (0.0)) + ((($l50 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l50))[1]) & 9223372036854775807))) ? (0.0) : $l50) : (0.0));
$t187 = __loadF64($l14 + 6960);
$t188 = F55::run($t187 - $l60, $l61);
$t189 = F54::run($t186 - $l60, $t188);
$l60 = $t189 - $l59;
break 2;
} while (false);
$l60 = 0.0;
$l61 = $l61 - $l59;
$t190 = ($l61 < (0.0));
if ($t190) { break 1; }
$t191 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l61))[1]) & 9223372036854775807));
if ($t191) { break 1; }
$l60 = (($l61 > (0.0))) ? $l61 : (0.0);
} while (false);
$t192 = F945::run($l34, $l60, $l45, $l49, $l48, $l46, $l47);
$l47 = $l59 + $t192;
break 5;
} while (false);
$t193 = __loadI328U((($l34 + 2853) & 0xFFFFFFFF));
$t194 = __loadI64($l14 + 32);
$t195 = F151::run($t193, \unpack('e', \pack('q', $t194))[1], $l49, $l48, $l46, $l47);
$t196 = F945::run($l34, $t195, $l45, $l49, $l48, $l46, $l47);
$l47 = $l59 + $t196;
$l44 = 1;
$t197 = ((($l22 | ((int)(($l36 === 8)))) & 1) === 0);
if ($t197) { break 4; }
$l46 = 0.0;
$l16 = 0;
break 5;
} while (false);
F41::run(521653692, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(521653692, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(521653692, 136);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t198 = __loadF64($l4 + 24);
$l48 = $t198;
F197::run(($l14 + 8) & 0xFFFFFFFF, ($l34 + 1344) & 0xFFFFFFFF, $l48);
$l16 = 0;
$l46 = 0.0;
$l44 = 1;
$t199 = __loadI64($l14 + 8);
$t200 = ($t199 !== 0);
if ($t200) { break 1; }
$t201 = __loadI328U($l14 + 3208);
$t202 = (($t201 & 255) === 0);
if ($t202) { break 1; }
$t203 = __loadI328U($l14 + 3184);
$t204 = (($t203 & 255) === 0);
if ($t204) { break 1; }
$t205 = F934::run(($l14 + 3192) & 0xFFFFFFFF, $l48);
$t206 = F934::run(($l14 + 3168) & 0xFFFFFFFF, $l48);
$l49 = (($l55 + $l56) + $l54) + $l53;
$l46 = (((($l48 - $t205) - $t206) - $l57) - $l58) - $l49;
$t207 = F1103::run($l34, (($l46 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l46))[1]) & 9223372036854775807))) ? (0.0) : $l46) : (0.0), $l48, $l55, $l56, $l54, $l53);
$l48 = $t207;
F365::run(($l14 + 208) & 0xFFFFFFFF, $l1, $l19);
__storeI328($l14 + 1568, 1);
__storeI64($l14 + 1560, 0);
$l46 = $l49 + $l48;
$t208 = __loadI328U($l14 + 3061);
__storeF64($l14 + 1552, ($t208) ? $l46 : $l48);
$t209 = F168::run($l1, ($l14 + 208) & 0xFFFFFFFF);
$l44 = $t209;
$t210 = __loadI64($l1 + 1344);
$l16 = $t210;
$t211 = !__ltu64($l17, $l16);
if ($t211) { break 4; }
$t212 = __loadI32($l1 + 1336);
$l34 = $t212;
do {
$t213 = __loadI64($l1 + 1352);
$t214 = ($t213 !== 0);
if ($t214) { break 1; }
__storeI64($l14 + 3408, 0);
__storeI64($l14 + 3424, 0);
__storeI64($l14 + 3416, $l16);
__storeI32($l14 + 3408, $l34);
F169::run(($l14 + 3408) & 0xFFFFFFFF, $l16, $l16, 1043307385);
$t215 = __loadI32($l14 + 3408);
$l34 = $t215;
__storeI32($l1 + 1336, $l34);
$t216 = __loadI64($l14 + 3416);
__storeI64($l1 + 1344, $t216);
$t217 = __loadI64($l14 + 3424);
__storeI64($l1 + 1352, $t217);
} while (false);
__storeI32((($l34 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l44);
$l16 = 1;
$l43 = 0;
$l44 = 1;
break 2;
} while (false);
$l43 = 1;
} while (false);
__storeF64($l14 + 200, $l46);
__storeI64($l14 + 192, $l16);
$l46 = $l45;
do {
$t218 = ($l36 !== 8);
if ($t218) { break 1; }
$l46 = $l45;
$t219 = $l21 & 255;
if ($t219) { break 1; }
$l46 = $l45;
$t220 = __loadI328U($l14 + 3256);
$t221 = (($t220 & 255) === 0);
if ($t221) { break 1; }
$l46 = $l45;
$t222 = __loadI328U($l14 + 3232);
$t223 = (($t222 & 255) === 0);
if ($t223) { break 1; }
$l46 = 0.0;
$t224 = F934::run(($l14 + 3240) & 0xFFFFFFFF, $l45);
$t225 = F934::run(($l14 + 3216) & 0xFFFFFFFF, $l45);
$l48 = ($l45 - $t224) - $t225;
$t226 = ($l48 < (0.0));
if ($t226) { break 1; }
$t227 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l48))[1]) & 9223372036854775807));
if ($t227) { break 1; }
$l46 = (($l48 > (0.0))) ? $l48 : (0.0);
} while (false);
$t228 = __loadF64($l4 + 24);
$l48 = $t228;
F137::run(($l14 + 88) & 0xFFFFFFFF, $l1, $l2, $l3, $l46, $l48, $l5, $l44, $l47, ($l14 + 192) & 0xFFFFFFFF);
$t229 = __loadI64($l1 + 1344);
$l16 = $t229;
$t230 = !__ltu64($l17, $l16);
if ($t230) { break 3; }
$t231 = __loadI32($l1 + 1336);
$l34 = $t231;
do {
$t232 = __loadI64($l1 + 1352);
$t233 = ($t232 !== 0);
if ($t233) { break 1; }
__storeI64($l14 + 3384, 0);
__storeI64($l14 + 3400, 0);
__storeI64($l14 + 3392, $l16);
__storeI32($l14 + 3384, $l34);
F169::run(($l14 + 3384) & 0xFFFFFFFF, $l16, $l16, 1043307385);
$t234 = __loadI32($l14 + 3384);
$l34 = $t234;
__storeI32($l1 + 1336, $l34);
$t235 = __loadI64($l14 + 3392);
__storeI64($l1 + 1344, $t235);
$t236 = __loadI64($l14 + 3400);
__storeI64($l1 + 1352, $t236);
} while (false);
__storeI32((($l34 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l15);
do {
$t237 = $l43;
if ($t237) { break 1; }
__storeI32($l14 + 172, $l19);
} while (false);
$t238 = __loadF64($l4);
$t239 = __loadF64($l14 + 104);
$t240 = F1796::run(($l14 + 3240) & 0xFFFFFFFF, ($l14 + 3216) & 0xFFFFFFFF, (int)(($l30 === 0)), (int)(($l31 === 0)), $l51, $l50, $t238, $l45, $t239, $l8, $l9, $l10, $l12);
$t241 = __loadF64($l14 + 88);
$t242 = __loadF64($l4 + 8);
$t243 = __loadF64($l14 + 112);
$t244 = F1797::run(($l14 + 3192) & 0xFFFFFFFF, ($l14 + 3168) & 0xFFFFFFFF, (int)(($l32 === 0)), (int)(($l33 === 0)), $l57, $l58, $t242, $l48, $t243, $l9, $l11, $l13);
$l45 = $t244;
$t245 = __loadF64($l14 + 96);
F171::run($l1, ($l14 + 88) & 0xFFFFFFFF, $t240 - $t241, $l45 - $t245);
do {
$t246 = $l18 | ((int)(($l42 === 4294967295)));
if ($t246) { break 1; }
$l19 = ($l1 + 2808) & 0xFFFFFFFF;
$t247 = F254::run(($l14 + 88) & 0xFFFFFFFF, $l19);
$l16 = $t247;
$t248 = __loadI64($l1 + 2816);
$l39 = $t248;
$t249 = !__ltu64($l16, $l39);
if ($t249) { break 5; }
$l45 = $l45 - $l52;
$t250 = __loadI32($l1 + 2808);
$l34 = $t250;
do {
$t251 = __loadI64($l1 + 2824);
$t252 = ($t251 !== 0);
if ($t252) { break 1; }
__storeI64($l14 + 3360, 0);
__storeI64($l14 + 3376, 0);
__storeI64($l14 + 3368, $l39);
__storeI32($l14 + 3360, $l34);
F255::run(($l14 + 3360) & 0xFFFFFFFF, $l39, $l39, 1043307385);
$t253 = __loadI32($l14 + 3360);
$l34 = $t253;
__storeI32($l19, $l34);
$t254 = __loadI64($l14 + 3368);
__storeI64($l19 + 8, $t254);
$t255 = __loadI64($l14 + 3376);
__storeI64($l19 + 16, $t255);
} while (false);
$l34 = ($l34 + (__mul32((($l16 & 0xFFFFFFFF)), 672))) & 0xFFFFFFFF;
__storeF64($l34 + 352, $l45);
__storeI32($l34 + 344, $l42);
__storeI328($l34 + 336, 1);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l14 + 88) & 0xFFFFFFFF, 104);
} while (false);
$__bloodpdfEngineG0 = ($l14 + 9968) & 0xFFFFFFFF;
return;
} while (false);
F41::run(521653692, 336);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(521653692, 394);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(521653692, 473);
throw new \RuntimeException('wasm trap: unreachable');
}
}
