<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1077 {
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
$l4 = ($__bloodpdfEngineG0 - 400) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F59::run(($l4 + 104) & 0xFFFFFFFF, $l0);
$t0 = __loadI64($l4 + 120);
$l5 = $t0;
__storeI64($l4 + 392, $l5);
$t1 = __loadI64($l4 + 112);
$l6 = $t1;
__storeI64($l4 + 384, $l6);
$t2 = __loadI32($l4 + 108);
__storeI32($l4 + 380, $t2);
$t3 = __loadI32($l4 + 104);
$l0 = $t3;
__storeI32($l4 + 376, $l0);
F59::run(($l4 + 80) & 0xFFFFFFFF, $l1);
$t4 = __loadI64($l4 + 96);
$l7 = $t4;
__storeI64($l4 + 368, $l7);
$t5 = __loadI64($l4 + 88);
$l8 = $t5;
__storeI64($l4 + 360, $l8);
$t6 = __loadI32($l4 + 84);
__storeI32($l4 + 356, $t6);
$t7 = __loadI32($l4 + 80);
$l9 = $t7;
__storeI32($l4 + 352, $l9);
do {
do {
$l1 = (int)(($l5 < -6917529027641081856));
$l6 = ($l1) ? ((__shru64($l5, 56)) & 31) : $l6;
$t8 = ($l6 !== 1);
if ($t8) { break 1; }
$t9 = __loadI328U((($l1) ? (($l4 + 376) & 0xFFFFFFFF) : $l0));
$t10 = ($t9 !== 42);
if ($t10) { break 1; }
do {
$t11 = ($l7 < 1);
if ($t11) { break 1; }
F61::run(($l4 + 352) & 0xFFFFFFFF);
} while (false);
$l0 = 1;
$t12 = ($l5 < 1);
if ($t12) { break 2; }
F61::run(($l4 + 376) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$l10 = (__shru64($l7, 56)) & 31;
$t13 = (((($l7 < -6917529027641081856)) ? $l10 : $l8) !== 0);
if ($t13) { break 1; }
do {
$t14 = ($l7 < 1);
if ($t14) { break 1; }
F61::run(($l4 + 352) & 0xFFFFFFFF);
} while (false);
$l0 = 0;
$t15 = ($l5 < 1);
if ($t15) { break 2; }
F61::run(($l4 + 376) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
do {
do {
$l6 = __add64($l6, -7);
$t16 = __ltu64(12, $l6);
if ($t16) { break 1; }
$l0 = (($l5 < -6917529027641081856)) ? (($l4 + 376) & 0xFFFFFFFF) : $l0;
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
$t18 = F20::run($l0, 277914, 7);
$t19 = $t18;
if ($t19) { break 6; }
do {
$t20 = ($l5 < 1);
if ($t20) { break 1; }
F61::run(($l4 + 376) & 0xFFFFFFFF);
} while (false);
$t21 = F1084::run(($l4 + 352) & 0xFFFFFFFF);
$l5 = $t21;
do {
$t22 = __loadI64($l4 + 368);
$t23 = ($t22 < 1);
if ($t23) { break 1; }
F61::run(($l4 + 352) & 0xFFFFFFFF);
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
F61::run(($l4 + 376) & 0xFFFFFFFF);
$t27 = __loadI64($l4 + 368);
$l7 = $t27;
$l10 = (__shru64($l7, 56)) & 31;
$t28 = __loadI64($l4 + 360);
$l8 = $t28;
$t29 = __loadI32($l4 + 352);
$l9 = $t29;
} while (false);
do {
$l0 = (int)(($l7 < -6917529027641081856));
$l5 = __add64((($l0) ? $l10 : $l8), -1);
$t30 = __ltu64(2, $l5);
if ($t30) { break 1; }
$l0 = ($l0) ? (($l4 + 352) & 0xFFFFFFFF) : $l9;
do {
do {
do {
$t31 = ($l5 & 0xFFFFFFFF);
if ($t31 === 0) { break 3; } elseif ($t31 === 1) { break 1; } elseif ($t31 === 2) { break 2; } else { break 3; }
} while (false);
$t32 = __loadI328U(((((($l7 < -6917529027641081856)) ? (($l4 + 352) & 0xFFFFFFFF) : $l9) + 1) & 0xFFFFFFFF));
$t33 = __loadI328U($l0);
$t34 = ((((((($t32 << (8 & 31)) & 0xFFFFFFFF) | $t33) + 4294954965) & 0xFFFFFFFF) & 65533) === 0);
if ($t34) { break 14; }
break 3;
} while (false);
$l1 = (($l7 < -6917529027641081856)) ? (($l4 + 352) & 0xFFFFFFFF) : $l9;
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
F74::run(($l4 + 320) & 0xFFFFFFFF, ($l4 + 352) & 0xFFFFFFFF, 12.0, 12.0, $l2, $l3);
do {
$t41 = __loadI64($l4 + 368);
$t42 = ($t41 < 1);
if ($t42) { break 1; }
F61::run(($l4 + 352) & 0xFFFFFFFF);
} while (false);
$l0 = 0;
$t43 = __loadI328U($l4 + 320);
$t44 = ($t43 !== 1);
if ($t44) { break 12; }
$t45 = __loadI328U($l4 + 344);
$l0 = (int)((($t45 & 255) === 1));
break 12;
} while (false);
$t46 = F20::run($l0, 278153, 12);
$t47 = $t46;
if ($t47) { break 7; }
do {
$t48 = ($l5 < 1);
if ($t48) { break 1; }
F61::run(($l4 + 376) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 312, 0);
__storeI64($l4 + 304, 1);
$l0 = 0;
__storeI32($l4 + 300, 0);
__storeI32($l4 + 296, 302843);
do {
$t49 = F76::run(($l4 + 352) & 0xFFFFFFFF, ($l4 + 296) & 0xFFFFFFFF);
$t50 = (($t49 & 1) === 0);
if ($t50) { break 1; }
$t51 = __loadI64($l4 + 368);
$l5 = $t51;
$t52 = __loadI64($l4 + 360);
$l5 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t52;
$l7 = __add64($l5, -1);
$t53 = __ltu64($l5, $l7);
if ($t53) { break 9; }
F78::run(($l4 + 56) & 0xFFFFFFFF, ($l4 + 352) & 0xFFFFFFFF, 0, $l7);
$t54 = __loadI64($l4 + 72);
$l5 = $t54;
__storeI64($l4 + 288, $l5);
$t55 = __loadI64($l4 + 64);
__storeI64($l4 + 280, $t55);
$t56 = __loadI64($l4 + 56);
__storeI64($l4 + 272, $t56);
do {
$t57 = __loadI64($l4 + 368);
$t58 = ($t57 < 1);
if ($t58) { break 1; }
F61::run(($l4 + 352) & 0xFFFFFFFF);
} while (false);
F77::run(($l4 + 40) & 0xFFFFFFFF, ($l4 + 272) & 0xFFFFFFFF);
$t59 = __loadI64($l4 + 40);
$l7 = $t59;
do {
$t60 = ($l5 < 1);
if ($t60) { break 1; }
F61::run(($l4 + 272) & 0xFFFFFFFF);
} while (false);
$l0 = (int)(($l7 !== 0));
break 12;
} while (false);
$t61 = __loadI64($l4 + 368);
$t62 = ($t61 < 1);
if ($t62) { break 11; }
F61::run(($l4 + 352) & 0xFFFFFFFF);
break 11;
} while (false);
$t63 = F20::run($l0, 278166, 19);
$t64 = $t63;
if ($t64) { break 6; }
do {
$t65 = ($l5 < 1);
if ($t65) { break 1; }
F61::run(($l4 + 376) & 0xFFFFFFFF);
} while (false);
F74::run(($l4 + 320) & 0xFFFFFFFF, ($l4 + 352) & 0xFFFFFFFF, 12.0, 12.0, $l2, $l3);
do {
$t66 = __loadI64($l4 + 368);
$t67 = ($t66 < 1);
if ($t67) { break 1; }
F61::run(($l4 + 352) & 0xFFFFFFFF);
} while (false);
$t68 = __loadI328U($l4 + 320);
$t69 = __loadI328U($l4 + 344);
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
F61::run(($l4 + 376) & 0xFFFFFFFF);
} while (false);
F77::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 352) & 0xFFFFFFFF);
$t73 = __loadI64($l4 + 24);
$l5 = $t73;
do {
$t74 = __loadI64($l4 + 368);
$t75 = ($t74 < 1);
if ($t75) { break 1; }
F61::run(($l4 + 352) & 0xFFFFFFFF);
} while (false);
$l0 = (int)(($l5 !== 0));
break 9;
} while (false);
$t76 = F20::run($l0, 277922, 9);
$t77 = $t76;
if ($t77) { break 4; }
do {
$t78 = ($l5 < 1);
if ($t78) { break 1; }
F61::run(($l4 + 376) & 0xFFFFFFFF);
} while (false);
$t79 = F1085::run(($l4 + 352) & 0xFFFFFFFF);
$l5 = $t79;
do {
$t80 = __loadI64($l4 + 368);
$t81 = ($t80 < 1);
if ($t81) { break 1; }
F61::run(($l4 + 352) & 0xFFFFFFFF);
} while (false);
$l0 = (int)((($l5 & 255) !== 0));
break 8;
} while (false);
do {
$t82 = F20::run($l0, 278145, 7);
$t83 = $t82;
if ($t83) { break 1; }
do {
$t84 = ($l5 < 1);
if ($t84) { break 1; }
F61::run(($l4 + 376) & 0xFFFFFFFF);
} while (false);
F81::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 352) & 0xFFFFFFFF);
$t85 = __loadI64($l4 + 8);
$l5 = $t85;
do {
$t86 = __loadI64($l4 + 368);
$t87 = ($t86 < 1);
if ($t87) { break 1; }
F61::run(($l4 + 352) & 0xFFFFFFFF);
} while (false);
$l0 = (int)(($l5 !== 0));
break 8;
} while (false);
$t88 = F20::run($l0, 277858, 7);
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
F61::run(($l4 + 376) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 240, 0);
__storeI64($l4 + 232, 1);
__storeI32($l4 + 228, 0);
__storeI32($l4 + 224, 303938);
do {
$t93 = F165::run(($l4 + 352) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF);
$t94 = (($t93 & 1) === 0);
if ($t94) { break 1; }
__storeI64($l4 + 216, 0);
__storeI64($l4 + 208, 1);
__storeI32($l4 + 204, 0);
__storeI32($l4 + 200, 303938);
$t95 = F76::run(($l4 + 352) & 0xFFFFFFFF, ($l4 + 200) & 0xFFFFFFFF);
$t96 = (($t95 & 1) === 0);
if ($t96) { break 1; }
$l0 = 1;
$t97 = __loadI64($l4 + 368);
$t98 = ($t97 < 1);
if ($t98) { break 7; }
F61::run(($l4 + 352) & 0xFFFFFFFF);
break 7;
} while (false);
__storeI64($l4 + 192, 0);
__storeI64($l4 + 184, 1);
__storeI32($l4 + 180, 0);
__storeI32($l4 + 176, 302830);
do {
$t99 = F165::run(($l4 + 352) & 0xFFFFFFFF, ($l4 + 176) & 0xFFFFFFFF);
$t100 = (($t99 & 1) === 0);
if ($t100) { break 1; }
__storeI64($l4 + 168, 0);
__storeI32($l4 + 156, 0);
__storeI32($l4 + 152, 302830);
__storeI64($l4 + 160, 1);
$t101 = F76::run(($l4 + 352) & 0xFFFFFFFF, ($l4 + 152) & 0xFFFFFFFF);
$l0 = $t101;
$t102 = __loadI64($l4 + 368);
$t103 = ($t102 < 1);
if ($t103) { break 7; }
F61::run(($l4 + 352) & 0xFFFFFFFF);
break 7;
} while (false);
$l0 = 0;
$t104 = __loadI64($l4 + 368);
$t105 = ($t104 < 1);
if ($t105) { break 6; }
F61::run(($l4 + 352) & 0xFFFFFFFF);
break 6;
} while (false);
$t106 = F20::run($l0, 277866, 14);
$t107 = ($t106 === 0);
if ($t107) { break 3; }
} while (false);
__storeI64($l4 + 144, 0);
__storeI64($l4 + 136, 1);
__storeI32($l4 + 132, 0);
__storeI32($l4 + 128, 278859);
do {
$t108 = F165::run(($l4 + 376) & 0xFFFFFFFF, ($l4 + 128) & 0xFFFFFFFF);
$t109 = $t108 & 1;
if ($t109) { break 1; }
$t110 = F674::run(($l4 + 376) & 0xFFFFFFFF, ($l4 + 352) & 0xFFFFFFFF);
$l0 = $t110;
do {
$t111 = ($l7 < 1);
if ($t111) { break 1; }
F61::run(($l4 + 352) & 0xFFFFFFFF);
} while (false);
$t112 = ($l5 < 1);
if ($t112) { break 5; }
F61::run(($l4 + 376) & 0xFFFFFFFF);
break 5;
} while (false);
do {
$t113 = ($l7 < 1);
if ($t113) { break 1; }
F61::run(($l4 + 352) & 0xFFFFFFFF);
} while (false);
$l0 = 1;
$t114 = ($l5 < 1);
if ($t114) { break 4; }
F61::run(($l4 + 376) & 0xFFFFFFFF);
break 4;
} while (false);
F38::run(1443520341, 84);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t115 = ($l5 < 1);
if ($t115) { break 1; }
F61::run(($l4 + 376) & 0xFFFFFFFF);
$t116 = __loadI64($l4 + 368);
$l7 = $t116;
$l10 = (__shru64($l7, 56)) & 31;
$t117 = __loadI64($l4 + 360);
$l8 = $t117;
} while (false);
do {
$t118 = (((($l7 < -6917529027641081856)) ? $l10 : $l8) === 0);
if ($t118) { break 1; }
__storeI64($l4 + 264, 0);
__storeI32($l4 + 252, 0);
__storeI32($l4 + 248, 306681);
__storeI64($l4 + 256, 1);
$t119 = F210::run(($l4 + 352) & 0xFFFFFFFF, ($l4 + 248) & 0xFFFFFFFF);
$l0 = $t119;
do {
$t120 = __loadI64($l4 + 368);
$t121 = ($t120 < 1);
if ($t121) { break 1; }
F61::run(($l4 + 352) & 0xFFFFFFFF);
} while (false);
$l0 = $l0 ^ 1;
break 3;
} while (false);
$l0 = 0;
$t122 = ($l7 < 1);
if ($t122) { break 2; }
F61::run(($l4 + 352) & 0xFFFFFFFF);
break 2;
} while (false);
$l0 = 1;
$t123 = ($l7 < 1);
if ($t123) { break 1; }
F61::run(($l4 + 352) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 400) & 0xFFFFFFFF;
return $l0;
}
}
