<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2388 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F65::run(($l4 + 96) & 0xFFFFFFFF, $l0);
$t0 = __loadI64($l4 + 112);
$l5 = $t0;
__storeI64($l4 + 216, $l5);
$t1 = __loadI64($l4 + 104);
$l6 = $t1;
__storeI64($l4 + 208, $l6);
$t2 = __loadI32($l4 + 100);
__storeI32($l4 + 204, $t2);
$t3 = __loadI32($l4 + 96);
$l0 = $t3;
__storeI32($l4 + 200, $l0);
F65::run(($l4 + 72) & 0xFFFFFFFF, $l1);
$t4 = __loadI64($l4 + 88);
$l7 = $t4;
__storeI64($l4 + 192, $l7);
$t5 = __loadI64($l4 + 80);
$l8 = $t5;
__storeI64($l4 + 184, $l8);
$t6 = __loadI32($l4 + 76);
__storeI32($l4 + 180, $t6);
$t7 = __loadI32($l4 + 72);
$l9 = $t7;
__storeI32($l4 + 176, $l9);
do {
do {
$l1 = (int)(($l5 < -6917529027641081856));
$l6 = ($l1) ? ((__shru64($l5, 56)) & 31) : $l6;
$t8 = ($l6 !== 1);
if ($t8) { break 1; }
$t9 = __loadI328U((($l1) ? (($l4 + 200) & 0xFFFFFFFF) : $l0));
$t10 = ($t9 !== 42);
if ($t10) { break 1; }
do {
$t11 = ($l7 < 1);
if ($t11) { break 1; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
$l0 = 1;
$t12 = ($l5 < 1);
if ($t12) { break 2; }
F64::run(($l4 + 200) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$l10 = (__shru64($l7, 56)) & 31;
$t13 = (((($l7 < -6917529027641081856)) ? $l10 : $l8) !== 0);
if ($t13) { break 1; }
do {
$t14 = ($l7 < 1);
if ($t14) { break 1; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
$l0 = 0;
$t15 = ($l5 < 1);
if ($t15) { break 2; }
F64::run(($l4 + 200) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
do {
do {
$l6 = __add64($l6, -7);
$t16 = __ltu64(12, $l6);
if ($t16) { break 1; }
$l0 = (($l5 < -6917529027641081856)) ? (($l4 + 200) & 0xFFFFFFFF) : $l0;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t17 = ($l6 & 0xFFFFFFFF);
if ($t17 === 0) { break 1; } elseif ($t17 === 1) { break 2; } elseif ($t17 === 2) { break 6; } elseif ($t17 === 3) { break 10; } elseif ($t17 === 4) { break 10; } elseif ($t17 === 5) { break 3; } elseif ($t17 === 6) { break 10; } elseif ($t17 === 7) { break 9; } elseif ($t17 === 8) { break 10; } elseif ($t17 === 9) { break 10; } elseif ($t17 === 10) { break 10; } elseif ($t17 === 11) { break 10; } elseif ($t17 === 12) { break 4; } else { break 1; }
} while (false);
$t18 = F21::run($l0, 1067485, 7);
$t19 = $t18;
if ($t19) { break 6; }
do {
$t20 = ($l5 < 1);
if ($t20) { break 1; }
F64::run(($l4 + 200) & 0xFFFFFFFF);
} while (false);
$t21 = F2400::run(($l4 + 176) & 0xFFFFFFFF);
$l5 = $t21;
do {
$t22 = __loadI64($l4 + 192);
$t23 = ($t22 < 1);
if ($t23) { break 1; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
$l0 = (int)((($l5 & 255) !== 0));
break 13;
} while (false);
$t24 = __loadI64($l0);
$t25 = ($t24 !== 4496972215512034364);
if ($t25) { break 3; }
do {
$t26 = ($l5 < 1);
if ($t26) { break 1; }
F64::run(($l4 + 200) & 0xFFFFFFFF);
$t27 = __loadI64($l4 + 192);
$l7 = $t27;
$l10 = (__shru64($l7, 56)) & 31;
$t28 = __loadI64($l4 + 184);
$l8 = $t28;
$t29 = __loadI32($l4 + 176);
$l9 = $t29;
} while (false);
do {
$l0 = (int)(($l7 < -6917529027641081856));
$l5 = __add64((($l0) ? $l10 : $l8), -1);
$t30 = __ltu64(2, $l5);
if ($t30) { break 1; }
$l0 = ($l0) ? (($l4 + 176) & 0xFFFFFFFF) : $l9;
do {
do {
do {
$t31 = ($l5 & 0xFFFFFFFF);
if ($t31 === 0) { break 3; } elseif ($t31 === 1) { break 1; } elseif ($t31 === 2) { break 2; } else { break 3; }
} while (false);
$t32 = __loadI328U(((((($l7 < -6917529027641081856)) ? (($l4 + 176) & 0xFFFFFFFF) : $l9) + 1) & 0xFFFFFFFF));
$t33 = __loadI328U($l0);
$t34 = ((((((($t32 << (8 & 31)) & 0xFFFFFFFF) | $t33) + 4294954965) & 0xFFFFFFFF) & 65533) === 0);
if ($t34) { break 14; }
break 3;
} while (false);
$l1 = (($l7 < -6917529027641081856)) ? (($l4 + 176) & 0xFFFFFFFF) : $l9;
$t35 = __loadI648U((($l1 + 1) & 0xFFFFFFFF));
$t36 = __loadI648U($l0);
$t37 = __loadI648U((($l1 + 2) & 0xFFFFFFFF));
$t38 = (((($t35 << (8 & 63)) | $t36) | ($t37 << (16 & 63))) !== 3157552);
if ($t38) { break 2; }
break 13;
} while (false);
$t39 = __loadI328U($l0);
$t40 = ($t39 === 48);
if ($t40) { break 12; }
} while (false);
F1007::run(($l4 + 144) & 0xFFFFFFFF, ($l4 + 176) & 0xFFFFFFFF, 12.0, 12.0, $l2, $l3);
do {
$t41 = __loadI64($l4 + 192);
$t42 = ($t41 < 1);
if ($t42) { break 1; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
do {
$t43 = __loadI328U($l4 + 144);
$t44 = ($t43 !== 1);
if ($t44) { break 1; }
$t45 = __loadI328U($l4 + 168);
$l0 = (int)(($t45 === 1));
break 13;
} while (false);
$l0 = 0;
break 12;
} while (false);
$t46 = F21::run($l0, 1067733, 12);
$t47 = $t46;
if ($t47) { break 7; }
do {
$t48 = ($l5 < 1);
if ($t48) { break 1; }
F64::run(($l4 + 200) & 0xFFFFFFFF);
} while (false);
do {
$t49 = F832::run(($l4 + 176) & 0xFFFFFFFF, 1246560);
$t50 = (($t49 & 1) === 0);
if ($t50) { break 1; }
$t51 = __loadI64($l4 + 192);
$l5 = $t51;
$t52 = __loadI64($l4 + 184);
$l5 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t52;
$l7 = __add64($l5, -1);
$t53 = __ltu64($l5, $l7);
if ($t53) { break 9; }
F67::run(($l4 + 48) & 0xFFFFFFFF, ($l4 + 176) & 0xFFFFFFFF, 0, $l7);
$t54 = __loadI64($l4 + 64);
$l5 = $t54;
__storeI64($l4 + 136, $l5);
$t55 = __loadI64($l4 + 56);
__storeI64($l4 + 128, $t55);
$t56 = __loadI64($l4 + 48);
__storeI64($l4 + 120, $t56);
do {
$t57 = __loadI64($l4 + 192);
$t58 = ($t57 < 1);
if ($t58) { break 1; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
F834::run(($l4 + 32) & 0xFFFFFFFF, ($l4 + 120) & 0xFFFFFFFF);
$t59 = __loadI64($l4 + 32);
$l7 = $t59;
do {
$t60 = ($l5 < 1);
if ($t60) { break 1; }
F64::run(($l4 + 120) & 0xFFFFFFFF);
} while (false);
$l0 = (int)(($l7 !== 0));
break 12;
} while (false);
$l0 = 0;
$t61 = __loadI64($l4 + 192);
$t62 = ($t61 < 1);
if ($t62) { break 11; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
break 11;
} while (false);
$t63 = F21::run($l0, 1067746, 19);
$t64 = $t63;
if ($t64) { break 6; }
do {
$t65 = ($l5 < 1);
if ($t65) { break 1; }
F64::run(($l4 + 200) & 0xFFFFFFFF);
} while (false);
F1007::run(($l4 + 144) & 0xFFFFFFFF, ($l4 + 176) & 0xFFFFFFFF, 12.0, 12.0, $l2, $l3);
do {
$t66 = __loadI64($l4 + 192);
$t67 = ($t66 < 1);
if ($t67) { break 1; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
$t68 = __loadI328U($l4 + 144);
$t69 = __loadI328U($l4 + 168);
$l0 = $t69;
$l0 = (((int)(($t68 === 1))) & ((int)(($l0 < 4)))) & ((int)(($l0 !== 0)));
break 10;
} while (false);
$t70 = __loadI64($l0);
$t71 = ($t70 !== 4499770451114159676);
if ($t71) { break 3; }
do {
$t72 = ($l5 < 1);
if ($t72) { break 1; }
F64::run(($l4 + 200) & 0xFFFFFFFF);
} while (false);
F834::run(($l4 + 16) & 0xFFFFFFFF, ($l4 + 176) & 0xFFFFFFFF);
$t73 = __loadI64($l4 + 16);
$l5 = $t73;
do {
$t74 = __loadI64($l4 + 192);
$t75 = ($t74 < 1);
if ($t75) { break 1; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
$l0 = (int)(($l5 !== 0));
break 9;
} while (false);
$t76 = F21::run($l0, 1067493, 9);
$t77 = $t76;
if ($t77) { break 4; }
do {
$t78 = ($l5 < 1);
if ($t78) { break 1; }
F64::run(($l4 + 200) & 0xFFFFFFFF);
} while (false);
$t79 = F949::run(($l4 + 176) & 0xFFFFFFFF);
$l5 = $t79;
do {
$t80 = __loadI64($l4 + 192);
$t81 = ($t80 < 1);
if ($t81) { break 1; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
$l0 = (int)((($l5 & 255) !== 0));
break 8;
} while (false);
do {
$t82 = F21::run($l0, 1067725, 7);
$t83 = $t82;
if ($t83) { break 1; }
do {
$t84 = ($l5 < 1);
if ($t84) { break 1; }
F64::run(($l4 + 200) & 0xFFFFFFFF);
} while (false);
F830::run($l4, ($l4 + 176) & 0xFFFFFFFF);
$t85 = __loadI64($l4);
$l5 = $t85;
do {
$t86 = __loadI64($l4 + 192);
$t87 = ($t86 < 1);
if ($t87) { break 1; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
$l0 = (int)(($l5 !== 0));
break 8;
} while (false);
$t88 = F21::run($l0, 1067429, 7);
$t89 = $t88;
if ($t89) { break 3; }
break 5;
} while (false);
$t90 = __loadI64($l0);
$t91 = ($t90 !== 4496684152123585340);
if ($t91) { break 2; }
do {
$t92 = ($l5 < 1);
if ($t92) { break 1; }
F64::run(($l4 + 200) & 0xFFFFFFFF);
} while (false);
do {
$t93 = F66::run(($l4 + 176) & 0xFFFFFFFF, 1235224);
$t94 = (($t93 & 1) === 0);
if ($t94) { break 1; }
$t95 = F832::run(($l4 + 176) & 0xFFFFFFFF, 1235224);
$t96 = (($t95 & 1) === 0);
if ($t96) { break 1; }
$l0 = 1;
$t97 = __loadI64($l4 + 192);
$t98 = ($t97 < 1);
if ($t98) { break 7; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
break 7;
} while (false);
do {
$t99 = F66::run(($l4 + 176) & 0xFFFFFFFF, 1235656);
$t100 = (($t99 & 1) === 0);
if ($t100) { break 1; }
$t101 = F832::run(($l4 + 176) & 0xFFFFFFFF, 1235656);
$l0 = $t101;
$t102 = __loadI64($l4 + 192);
$t103 = ($t102 < 1);
if ($t103) { break 7; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
break 7;
} while (false);
$l0 = 0;
$t104 = __loadI64($l4 + 192);
$t105 = ($t104 < 1);
if ($t105) { break 6; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
break 6;
} while (false);
$t106 = F21::run($l0, 1067437, 14);
$t107 = ($t106 === 0);
if ($t107) { break 3; }
} while (false);
do {
$t108 = F66::run(($l4 + 200) & 0xFFFFFFFF, 1247544);
$t109 = $t108 & 1;
if ($t109) { break 1; }
$t110 = F302::run(($l4 + 200) & 0xFFFFFFFF, ($l4 + 176) & 0xFFFFFFFF);
$l0 = $t110;
do {
$t111 = __loadI64($l4 + 192);
$t112 = ($t111 < 1);
if ($t112) { break 1; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
$t113 = ($l5 < 1);
if ($t113) { break 5; }
F64::run(($l4 + 200) & 0xFFFFFFFF);
break 5;
} while (false);
do {
$t114 = ($l7 < 1);
if ($t114) { break 1; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
$l0 = 1;
$t115 = ($l5 < 1);
if ($t115) { break 4; }
F64::run(($l4 + 200) & 0xFFFFFFFF);
break 4;
} while (false);
F45::run(1443520341, 84);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t116 = ($l5 < 1);
if ($t116) { break 1; }
F64::run(($l4 + 200) & 0xFFFFFFFF);
$t117 = __loadI64($l4 + 192);
$l7 = $t117;
$l10 = (__shru64($l7, 56)) & 31;
$t118 = __loadI64($l4 + 184);
$l8 = $t118;
} while (false);
do {
$t119 = (((($l7 < -6917529027641081856)) ? $l10 : $l8) === 0);
if ($t119) { break 1; }
$t120 = F344::run(($l4 + 176) & 0xFFFFFFFF, 1244208);
$l0 = $t120;
do {
$t121 = __loadI64($l4 + 192);
$t122 = ($t121 < 1);
if ($t122) { break 1; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
$l0 = $l0 ^ 1;
break 3;
} while (false);
$l0 = 0;
$t123 = ($l7 < 1);
if ($t123) { break 2; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
break 2;
} while (false);
$l0 = 1;
$t124 = ($l7 < 1);
if ($t124) { break 1; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 224) & 0xFFFFFFFF;
return $l0;
}
}
