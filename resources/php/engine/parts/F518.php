<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F518 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0;
$l12 = ($__bloodpdfEngineG0 - 512) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$l13 = 0;
$l14 = 0;
do {
$t0 = ($l6 === 0);
if ($t0) { break 1; }
F138::run(($l12 + 88) & 0xFFFFFFFF, 0, 0, 0, 4, $l6, 0, 2397271191);
$t1 = __loadI32($l12 + 88);
$l13 = $t1;
$t2 = __loadI64($l12 + 104);
$l14 = $t2;
} while (false);
$l15 = (($l12 + 456) & 0xFFFFFFFF) | 1;
$l16 = (($l12 + 456) & 0xFFFFFFFF) | 2;
$l17 = 0;
$l18 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t3 = ($l17 === $l6);
if ($t3) { break 1; }
$l19 = __add64($l17, 1);
$l20 = ($l5 + (__mul32((($l17 & 0xFFFFFFFF)), 72))) & 0xFFFFFFFF;
$t4 = __loadI328U($l20 + 32);
$l21 = $t4;
$t5 = $l21;
if ($t5) { break 2; }
$l17 = 0;
__storeI64($l12 + 480, 0);
__storeI64($l12 + 488, 0);
__storeI64($l12 + 496, 0);
__storeI64($l12 + 504, 0);
$t6 = __loadI32($l20 + 40);
$t7 = __loadI64($l20 + 56);
$l22 = $t7;
$l23 = (int)(($l22 < -6917529027641081856));
$l21 = ($l23) ? (($l20 + 40) & 0xFFFFFFFF) : $t6;
$t8 = __loadI64($l20 + 48);
$l22 = ($l23) ? ((__shru64($l22, 56)) & 31) : $t8;
$l24 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l25 = $l24;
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
$l26 = ($l21 + (($l17 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l22 === $l17);
if ($t9) { break 3; }
$l17 = __add64($l17, 1);
$t10 = __loadI328U($l26);
$l23 = $t10;
$t11 = ((($l25 | ((int)(($l23 > 32)))) & 1) === 0);
if ($t11) { break 2; }
do {
$t12 = ($l23 > 13);
if ($t12) { break 1; }
$t13 = ((((1 << ($l23 & 31)) & 0xFFFFFFFF) & 9728) === 0);
if ($t13) { break 1; }
$l26 = ($l26 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
do {
$t14 = $l25 & 1;
if ($t14) { break 1; }
$t15 = ($l23 === 35);
if ($t15) { break 10; }
$t16 = ($l23 === 47);
if ($t16) { break 14; }
$t17 = ($l23 === 58);
if ($t17) { break 6; }
$t18 = ($l23 === 63);
if ($t18) { break 10; }
$t19 = ($l23 === 92);
if ($t19) { break 14; }
break 2;
} while (false);
$t20 = $l24 & 1;
if ($t20) { break 12; }
$t21 = ($l23 === 35);
if ($t21) { break 8; }
$t22 = ($l23 === 47);
if ($t22) { break 8; }
$t23 = ($l23 === 58);
if ($t23) { break 7; }
$t24 = ($l23 === 63);
if ($t24) { break 8; }
} while (false);
F88::run(($l12 + 480) & 0xFFFFFFFF, ((((($l23 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? ($l23 | 32) : $l23);
$l25 = 1;
continue 3;
} while (false);
$l25 = 0;
continue 2;
} while (false);
break;
}
$t25 = $l25 & 1;
if ($t25) { break 2; }
F118::run(($l12 + 480) & 0xFFFFFFFF);
$l17 = $l19;
continue 13;
} while (false);
$t26 = (($l24 & 1) === 0);
if ($t26) { break 2; }
} while (false);
F118::run(($l12 + 480) & 0xFFFFFFFF);
break 5;
} while (false);
F120::run(($l12 + 72) & 0xFFFFFFFF, ($l12 + 480) & 0xFFFFFFFF);
$t27 = __loadI32($l12 + 72);
$t28 = __loadI64($l12 + 80);
F598::run(($l12 + 48) & 0xFFFFFFFF, $t27, $t28);
$t29 = __loadI32($l12 + 48);
$l23 = $t29;
$t30 = __loadI32($l12 + 52);
$l26 = $t30;
$t31 = __loadI64($l12 + 56);
$l22 = $t31;
$t32 = __loadI64($l12 + 64);
$l17 = $t32;
F118::run(($l12 + 480) & 0xFFFFFFFF);
__storeI64($l12 + 472, $l17);
__storeI64($l12 + 464, $l22);
__storeI32($l12 + 460, $l26);
__storeI32($l12 + 456, $l23);
$l25 = 0;
do {
$l26 = (int)(($l17 < -6917529027641081856));
$l22 = __add64((($l26) ? ((__shru64($l17, 56)) & 31) : $l22), -3);
$t33 = __ltu64(3, $l22);
if ($t33) { break 1; }
$l21 = ($l26) ? (($l12 + 456) & 0xFFFFFFFF) : $l23;
do {
do {
do {
do {
$t34 = ($l22 & 0xFFFFFFFF);
if ($t34 === 0) { break 4; } elseif ($t34 === 1) { break 1; } elseif ($t34 === 2) { break 2; } elseif ($t34 === 3) { break 3; } else { break 4; }
} while (false);
$t35 = __loadI32($l21);
$t36 = ($t35 !== 1886680168);
if ($t36) { break 4; }
$t37 = ($l17 < 1);
if ($t37) { break 8; }
F61::run(($l12 + 456) & 0xFFFFFFFF);
break 8;
} while (false);
$t38 = __loadI6432U((($l26) ? $l15 : (($l23 + 1) & 0xFFFFFFFF)));
$t39 = __loadI6432U($l21);
$t40 = ((($t38 << (32 & 63)) | $t39) !== 8318276555205014632);
if ($t40) { break 3; }
$t41 = ($l17 < 1);
if ($t41) { break 7; }
F61::run(($l12 + 456) & 0xFFFFFFFF);
break 7;
} while (false);
$t42 = __loadI6432U((($l26) ? $l16 : (($l23 + 2) & 0xFFFFFFFF)));
$t43 = __loadI6432U($l21);
$t44 = ((($t42 << (32 & 63)) | $t43) !== 8031163235554648429);
if ($t44) { break 2; }
$t45 = ($l17 < 1);
if ($t45) { break 6; }
F61::run(($l12 + 456) & 0xFFFFFFFF);
break 6;
} while (false);
$t46 = __loadI648U((($l26) ? $l15 : (($l23 + 1) & 0xFFFFFFFF)));
$t47 = __loadI648U($l21);
$t48 = __loadI648U((($l26) ? $l16 : (($l23 + 2) & 0xFFFFFFFF)));
$t49 = (((($t46 << (8 & 63)) | $t47) | ($t48 << (16 & 63))) === 7103860);
if ($t49) { break 4; }
$t50 = F20::run($l21, 266892, 3);
$l25 = (int)(($t50 === 0));
} while (false);
do {
$t51 = ($l17 < 1);
if ($t51) { break 1; }
F61::run(($l12 + 456) & 0xFFFFFFFF);
} while (false);
$l17 = $l19;
$t52 = ($l25 === 0);
if ($t52) { continue 10; }
break 4;
} while (false);
F118::run(($l12 + 480) & 0xFFFFFFFF);
break 3;
} while (false);
F118::run(($l12 + 480) & 0xFFFFFFFF);
break 2;
} while (false);
$t53 = ($l17 < 1);
if ($t53) { break 1; }
F61::run(($l12 + 456) & 0xFFFFFFFF);
} while (false);
$l21 = 0;
break 5;
} while (false);
F118::run(($l12 + 480) & 0xFFFFFFFF);
$l21 = 0;
$l17 = $l19;
$t54 = ($l23 === 47);
if ($t54) { continue 5; }
$l17 = $l19;
$t55 = ($l23 === 92);
if ($t55) { continue 5; }
break 4;
} while (false);
$l24 = 1;
continue 1;
}
} while (false);
__storeI64($l0 + 16, $l14);
__storeI64($l0 + 8, $l18);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l13);
$__bloodpdfEngineG0 = ($l12 + 512) & 0xFFFFFFFF;
return;
} while (false);
__storeI64($l12 + 424, 0);
__storeI64($l12 + 432, 0);
__storeI64($l12 + 440, 0);
__storeI64($l12 + 448, 0);
__storeI64($l12 + 392, 0);
__storeI64($l12 + 384, 38);
__storeI32($l12 + 380, 0);
__storeI32($l12 + 376, 272850);
$t56 = __loadF64($l20 + 16);
$l27 = $t56;
$t57 = __loadF64($l20 + 24);
$l28 = $t57;
$t58 = __loadF64($l20 + 8);
$l29 = $t58;
$t59 = __loadF64($l20);
$l30 = $t59;
F89::run(($l12 + 424) & 0xFFFFFFFF, ($l12 + 376) & 0xFFFFFFFF);
F94::run(($l12 + 424) & 0xFFFFFFFF, $l30);
F88::run(($l12 + 424) & 0xFFFFFFFF, 32);
$l29 = $l7 - $l29;
F94::run(($l12 + 424) & 0xFFFFFFFF, $l29 - $l28);
F88::run(($l12 + 424) & 0xFFFFFFFF, 32);
F94::run(($l12 + 424) & 0xFFFFFFFF, $l30 + $l27);
F88::run(($l12 + 424) & 0xFFFFFFFF, 32);
F94::run(($l12 + 424) & 0xFFFFFFFF, $l29);
__storeI64($l12 + 368, 0);
__storeI64($l12 + 360, 22);
__storeI32($l12 + 356, 0);
__storeI32($l12 + 352, 272747);
$l23 = ($l20 + 64) & 0xFFFFFFFF;
F89::run(($l12 + 424) & 0xFFFFFFFF, ($l12 + 352) & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t60 = __loadI32($l23);
$l26 = $t60;
$t61 = ($l26 === 0);
if ($t61) { break 2; }
$t62 = !__ltu64($l26, $l3);
if ($t62) { break 2; }
do {
do {
$l23 = ($l2 + (__mul32($l26, 112))) & 0xFFFFFFFF;
$t63 = __loadI64($l23 + 16);
$l17 = $t63;
$t64 = __loadI64($l23 + 8);
$l25 = (int)(($l17 < -6917529027641081856));
$t65 = ((($l25) ? ((__shru64($l17, 56)) & 31) : $t64) !== 4);
if ($t65) { break 1; }
$t66 = __loadI32($l23);
$t67 = __loadI32((($l25) ? $l23 : $t66));
$t68 = ($t67 === 1802398028);
if ($t68) { break 2; }
} while (false);
$l23 = ($l23 + 96) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
__storeI64($l12 + 344, 0);
__storeI64($l12 + 336, 15);
__storeI32($l12 + 332, 0);
__storeI32($l12 + 328, 304317);
F89::run(($l12 + 424) & 0xFFFFFFFF, ($l12 + 328) & 0xFFFFFFFF);
$t69 = __loadI64($l1 + 64);
$l17 = $t69;
F93::run(($l12 + 424) & 0xFFFFFFFF, $l17);
F68::run(($l12 + 32) & 0xFFFFFFFF, 0, 0, 0, 4, 2397271191);
$t70 = __loadI64($l12 + 40);
$l22 = $t70;
$t71 = __loadI32($l12 + 32);
$l25 = $t71;
__storeI32($l25, $l26);
$t72 = __loadI32($l1 + 56);
$l23 = $t72;
$t73 = __loadI32($l1 + 104);
$l26 = $t73;
do {
$t74 = __loadI64($l1 + 72);
$l31 = $t74;
$t75 = __ltu64($l17, $l31);
if ($t75) { break 1; }
F68::run(($l12 + 16) & 0xFFFFFFFF, $l23, $l17, $l31, 40, 2397271191);
$t76 = __loadI32($l12 + 16);
$l23 = $t76;
$t77 = __loadI64($l12 + 24);
$l31 = $t77;
__storeI64($l1 + 56, 0);
__storeI64($l1 + 72, $l31);
__storeI32($l1 + 56, $l23);
} while (false);
__storeI64($l1 + 64, __add64($l17, 1));
$l23 = ($l23 + (__mul32((($l17 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
__storeI328($l23 + 32, 1);
__storeI32($l23 + 28, $l26);
__storeI32($l23 + 24, $l4);
__storeI64($l23 + 16, $l22);
__storeI64($l23 + 8, 1);
__storeI32($l23 + 4, 0);
__storeI32($l23, $l25);
} while (false);
$l23 = ($l20 + 40) & 0xFFFFFFFF;
do {
do {
$t78 = $l21;
if ($t78) { break 1; }
__storeI64($l12 + 320, 0);
__storeI64($l12 + 312, 11);
__storeI32($l12 + 308, 0);
__storeI32($l12 + 304, 304477);
F89::run(($l12 + 424) & 0xFFFFFFFF, ($l12 + 304) & 0xFFFFFFFF);
do {
do {
$t79 = __loadI64((($l20 + 56) & 0xFFFFFFFF));
$l17 = $t79;
$t80 = __loadI64((($l20 + 48) & 0xFFFFFFFF));
$l26 = (int)(($l17 < -6917529027641081856));
$l22 = ($l26) ? ((__shru64($l17, 56)) & 31) : $t80;
$t81 = ($l22 === 0);
if ($t81) { break 1; }
__storeI64($l12 + 408, $l22);
__storeI32($l12 + 404, 0);
$l25 = (int)(($l17 === 0));
__storeI64($l12 + 416, ($l25) ? 0 : -5764607523034234880);
$t82 = __loadI32($l23);
__storeI32($l12 + 400, ($l26) ? $l23 : $t82);
$t83 = $l25;
if ($t83) { break 2; }
F179::run(($l12 + 400) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l12 + 416, 0);
__storeI64($l12 + 408, 13);
__storeI32($l12 + 404, 0);
__storeI32($l12 + 400, 268567);
} while (false);
$t84 = __loadI64($l12 + 416);
__storeI64($l12 + 296, $t84);
$t85 = __loadI64($l12 + 408);
__storeI64($l12 + 288, $t85);
$t86 = __loadI64($l12 + 400);
__storeI64($l12 + 280, $t86);
F1364::run(($l12 + 424) & 0xFFFFFFFF, ($l12 + 280) & 0xFFFFFFFF);
do {
$t87 = __loadI64($l12 + 296);
$t88 = ($t87 < 1);
if ($t88) { break 1; }
F61::run(($l12 + 280) & 0xFFFFFFFF);
} while (false);
__storeI64($l12 + 272, 0);
__storeI64($l12 + 264, 34);
__storeI32($l12 + 260, 0);
__storeI32($l12 + 256, 305908);
F89::run(($l12 + 424) & 0xFFFFFFFF, ($l12 + 256) & 0xFFFFFFFF);
F1365::run(($l12 + 424) & 0xFFFFFFFF, $l23);
__storeI64($l12 + 248, 0);
__storeI64($l12 + 240, 3);
__storeI32($l12 + 236, 0);
__storeI32($l12 + 232, 278521);
$l23 = ($l12 + 232) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t89 = __loadI6432U($l23);
$l17 = $t89;
$l17 = (__ltu64($l17, $l9)) ? $l17 : 0;
$t90 = __ltu64($l17, $l11);
if ($t90) { break 1; }
F41::run(1198635595, 148);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l12 + 224, 0);
__storeI64($l12 + 216, 23);
__storeI32($l12 + 212, 0);
__storeI32($l12 + 208, 305597);
$l23 = ($l17 & 0xFFFFFFFF);
$t91 = __loadF64((($l10 + (($l23 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l30 = $t91;
$t92 = __loadF64($l20 + 48);
$l27 = $t92;
F89::run(($l12 + 424) & 0xFFFFFFFF, ($l12 + 208) & 0xFFFFFFFF);
F93::run(($l12 + 424) & 0xFFFFFFFF, __add64($l17, 1));
__storeI64($l12 + 200, 0);
__storeI64($l12 + 192, 9);
__storeI32($l12 + 188, 0);
__storeI32($l12 + 184, 272840);
F89::run(($l12 + 424) & 0xFFFFFFFF, ($l12 + 184) & 0xFFFFFFFF);
do {
$t93 = !__ltu64($l17, $l9);
if ($t93) { break 1; }
$t94 = __loadI6432U((($l8 + (($l23 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
F93::run(($l12 + 424) & 0xFFFFFFFF, $t94);
__storeI64($l12 + 176, 0);
__storeI64($l12 + 168, 15);
__storeI32($l12 + 164, 0);
__storeI32($l12 + 160, 304991);
F89::run(($l12 + 424) & 0xFFFFFFFF, ($l12 + 160) & 0xFFFFFFFF);
F94::run(($l12 + 424) & 0xFFFFFFFF, $l30 - $l27);
__storeI64($l12 + 152, 0);
__storeI64($l12 + 144, 6);
__storeI32($l12 + 140, 0);
__storeI32($l12 + 136, 272674);
$l23 = ($l12 + 136) & 0xFFFFFFFF;
break 2;
} while (false);
F41::run(1198635595, 167);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F89::run(($l12 + 424) & 0xFFFFFFFF, $l23);
__storeI64($l12 + 128, 0);
__storeI64($l12 + 120, 3);
__storeI32($l12 + 116, 0);
__storeI32($l12 + 112, 278521);
F89::run(($l12 + 424) & 0xFFFFFFFF, ($l12 + 112) & 0xFFFFFFFF);
$t95 = __loadI64($l12 + 448);
$l22 = $t95;
$t96 = __loadI64($l12 + 432);
$l17 = $t96;
$t97 = __loadI32($l12 + 424);
$l23 = $t97;
$t98 = __loadI64($l12 + 440);
__storeI64($l12 + 496, $t98);
__storeI32($l12 + 480, $l23);
__storeI64($l12 + 488, ($l23) ? ((__ltu64($l22, $l17)) ? $l22 : $l17) : $l17);
$t99 = F95::run($l1, ($l12 + 480) & 0xFFFFFFFF);
$l23 = $t99;
do {
do {
$t100 = __ltu64($l18, $l14);
if ($t100) { break 1; }
$t101 = ($l18 === -1);
if ($t101) { break 2; }
F68::run($l12, $l13, $l18, $l14, 4, 2397271191);
$t102 = __loadI32($l12);
$l13 = $t102;
$t103 = __loadI64($l12 + 8);
$l14 = $t103;
} while (false);
__storeI32((($l13 + (((($l18 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l23);
$l18 = __add64($l18, 1);
$l17 = $l19;
continue 2;
} while (false);
break;
}
F44::run(1198635595, 182);
throw new \RuntimeException('wasm trap: unreachable');
}
}
