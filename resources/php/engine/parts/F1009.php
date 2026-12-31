<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1009 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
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
$l3 = ($__bloodpdfEngineG0 - 448) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
$t0 = __loadI64($l0 + 368);
$l4 = $t0;
$t1 = __loadI64($l0 + 360);
$t2 = (((($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $t1) === 0);
if ($t2) { break 1; }
$l5 = ($l0 + 352) & 0xFFFFFFFF;
F1019::run(($l3 + 376) & 0xFFFFFFFF, $l5);
do {
do {
do {
$t3 = __loadI64($l0 + 344);
$l4 = $t3;
$t4 = __loadI64($l0 + 336);
$l6 = (($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $t4;
$t5 = ($l6 === 0);
if ($t5) { break 1; }
$t6 = __loadF64($l0 + 416);
$l7 = $t6;
$l8 = ($l0 + 328) & 0xFFFFFFFF;
$t7 = __loadI32($l0 + 328);
$l9 = (($l4 < -6917529027641081856)) ? $l8 : $t7;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = !__ltu64($l10, $l6);
if ($t8) { break 3; }
$l14 = ($l9 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l6 === $l4);
if ($t9) { break 4; }
do {
do {
$t10 = __loadI648U($l14);
$l15 = $t10;
$t11 = __ltu64(32, $l15);
if ($t11) { break 1; }
$t12 = (((__shru64(4294981120, $l15)) & 0xFFFFFFFF)) & 1;
if ($t12) { break 2; }
} while (false);
$l10 = (__ltu64($l4, $l6)) ? $l6 : $l4;
$l15 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t13 = !__ltu64($l15, $l6);
if ($t13) { break 1; }
$t14 = __loadI648U($l14);
$l16 = $t14;
$t15 = __ltu64(32, $l16);
if ($t15) { break 2; }
$t16 = (((((__shru64(4294981120, $l16)) & 0xFFFFFFFF)) & 1) === 0);
if ($t16) { break 2; }
$l10 = $l15;
} while (false);
F308::run(($l3 + 112) & 0xFFFFFFFF, $l8, $l4, $l10, 0, 3048749963);
$t17 = __loadI64($l3 + 128);
$l4 = $t17;
$t18 = __loadI64($l3 + 120);
$l15 = $t18;
$t19 = __loadI32($l3 + 116);
$l17 = $t19;
$t20 = __loadI32($l3 + 112);
$l18 = $t20;
do {
$t21 = __ltu64($l13, $l12);
if ($t21) { break 1; }
F68::run(($l3 + 96) & 0xFFFFFFFF, $l11, $l13, $l12, 24, 3048749963);
$t22 = __loadI32($l3 + 96);
$l11 = $t22;
$t23 = __loadI64($l3 + 104);
$l12 = $t23;
} while (false);
$l14 = ($l11 + (__mul32((($l13 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
__storeI64($l14 + 16, $l4);
__storeI64($l14 + 8, $l15);
__storeI32($l14 + 4, $l17);
__storeI32($l14, $l18);
$l13 = __add64($l13, 1);
continue 5;
} while (false);
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l15 = __add64($l15, 1);
continue 1;
}
} while (false);
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l4 = __add64($l4, 1);
continue 1;
}
break;
}
} while (false);
F1020::run(($l3 + 136) & 0xFFFFFFFF, $l0, ($l3 + 376) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, $l0, ($l3 + 136) & 0xFFFFFFFF, 48);
break 2;
} while (false);
$l6 = 0;
do {
do {
do {
do {
do {
do {
$t24 = ($l13 !== 0);
if ($t24) { break 1; }
F69::run($l11, 0, $l12);
$l1 = 0.0;
break 2;
} while (false);
F1006::run(($l3 + 72) & 0xFFFFFFFF, $l11);
$l9 = 0;
__storeI32($l3 + 140, 0);
$t25 = __loadI64($l3 + 88);
$l15 = $t25;
__storeI64($l3 + 152, $l15);
$t26 = __loadI64($l3 + 80);
$l16 = $t26;
__storeI64($l3 + 144, $l16);
$t27 = __loadI32($l3 + 72);
$l8 = $t27;
__storeI32($l3 + 136, $l8);
$l14 = 309776;
$l4 = 0;
do {
$t28 = ($l13 === 1);
if ($t28) { break 1; }
F1006::run(($l3 + 48) & 0xFFFFFFFF, ($l11 + 24) & 0xFFFFFFFF);
$t29 = __loadI64($l3 + 64);
$l4 = $t29;
$t30 = __loadI64($l3 + 56);
$l6 = $t30;
$t31 = __loadI32($l3 + 48);
$l14 = $t31;
} while (false);
__storeI64($l3 + 440, $l4);
__storeI64($l3 + 432, $l6);
__storeI32($l3 + 428, 0);
__storeI32($l3 + 424, $l14);
do {
do {
$l16 = __add64(((($l15 < -6917529027641081856)) ? ((__shru64($l15, 56)) & 31) : $l16), -3);
$t32 = __ltu64(3, $l16);
if ($t32) { break 1; }
do {
do {
do {
do {
do {
do {
do {
$t33 = ($l16 & 0xFFFFFFFF);
if ($t33 === 0) { break 1; } elseif ($t33 === 1) { break 4; } elseif ($t33 === 2) { break 6; } elseif ($t33 === 3) { break 2; } else { break 1; }
} while (false);
$t34 = F20::run((($l15 < -6917529027641081856)) ? (($l3 + 136) & 0xFFFFFFFF) : $l8, 266919, 3);
$t35 = $t34;
if ($t35) { break 7; }
$l2 = 0.0;
break 2;
} while (false);
$l9 = (($l15 < -6917529027641081856)) ? (($l3 + 136) & 0xFFFFFFFF) : $l8;
$t36 = F20::run($l9, 267791, 6);
$t37 = $t36;
if ($t37) { break 3; }
} while (false);
do {
$t38 = ($l15 < 1);
if ($t38) { break 1; }
F61::run(($l3 + 136) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$l6 = (($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l6;
$l15 = __add64($l6, -4);
$t39 = __ltu64(2, $l15);
if ($t39) { break 1; }
do {
do {
do {
$t40 = ($l15 & 0xFFFFFFFF);
if ($t40 === 0) { break 3; } elseif ($t40 === 1) { break 1; } elseif ($t40 === 2) { break 2; } else { break 3; }
} while (false);
$t41 = F20::run((($l4 < -6917529027641081856)) ? (($l3 + 424) & 0xFFFFFFFF) : $l14, 264594, 5);
$t42 = $t41;
if ($t42) { break 3; }
$t43 = ($l4 < 1);
if ($t43) { break 14; }
F61::run(($l3 + 424) & 0xFFFFFFFF);
break 14;
} while (false);
$t44 = F20::run((($l4 < -6917529027641081856)) ? (($l3 + 424) & 0xFFFFFFFF) : $l14, 266334, 6);
$t45 = $t44;
if ($t45) { break 2; }
$t46 = ($l4 < 1);
if ($t46) { break 3; }
F61::run(($l3 + 424) & 0xFFFFFFFF);
break 3;
} while (false);
$t47 = __loadI32(((($l4 < -6917529027641081856)) ? (($l3 + 424) & 0xFFFFFFFF) : $l14));
$t48 = ($t47 === 1952867692);
if ($t48) { break 13; }
} while (false);
do {
$t49 = ($l4 < 1);
if ($t49) { break 1; }
F61::run(($l3 + 424) & 0xFFFFFFFF);
} while (false);
$t50 = ($l6 !== 0);
if ($t50) { break 2; }
} while (false);
F69::run($l11, $l13, $l12);
$l1 = $l1 * (0.5);
break 12;
} while (false);
$t51 = ($l13 === 1);
if ($t51) { break 4; }
F1012::run(($l3 + 32) & 0xFFFFFFFF, ($l11 + 24) & 0xFFFFFFFF, $l1, $l7);
$t52 = __loadF64($l3 + 40);
$l1 = $t52;
$t53 = __loadI64($l3 + 32);
$l4 = $t53;
F69::run($l11, $l13, $l12);
$l1 = (($l4 === 0)) ? (0.0) : $l1;
break 11;
} while (false);
$t54 = __loadI32(((($l15 < -6917529027641081856)) ? (($l3 + 136) & 0xFFFFFFFF) : $l8));
$t55 = ($t54 !== 1952867692);
if ($t55) { break 4; }
$l1 = 0.0;
$t56 = ($l15 < 1);
if ($t56) { break 5; }
F61::run(($l3 + 136) & 0xFFFFFFFF);
break 5;
} while (false);
$t57 = F20::run($l9, 266334, 6);
$l9 = (int)(($t57 === 0));
break 3;
} while (false);
$t58 = F20::run((($l15 < -6917529027641081856)) ? (($l3 + 136) & 0xFFFFFFFF) : $l8, 264594, 5);
$t59 = $t58;
if ($t59) { break 2; }
$t60 = ($l15 < 1);
if ($t60) { break 3; }
F61::run(($l3 + 136) & 0xFFFFFFFF);
break 3;
} while (false);
F41::run(1524374981, 149);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t61 = ($l15 < 1);
if ($t61) { break 1; }
F61::run(($l3 + 136) & 0xFFFFFFFF);
} while (false);
do {
$t62 = ($l9 === 0);
if ($t62) { break 1; }
$l1 = $l1 * (0.5);
break 2;
} while (false);
F1012::run(($l3 + 16) & 0xFFFFFFFF, $l11, $l1, $l7);
$t63 = __loadF64($l3 + 24);
$t64 = __loadI64($l3 + 16);
$l1 = (($t64 === 0)) ? (0.0) : $t63;
} while (false);
$l9 = 0;
$l15 = (($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l6;
$t65 = __ltu64(6, $l15);
if ($t65) { break 2; }
do {
do {
do {
do {
$t66 = ($l15 & 0xFFFFFFFF);
if ($t66 === 0) { break 2; } elseif ($t66 === 1) { break 6; } elseif ($t66 === 2) { break 6; } elseif ($t66 === 3) { break 4; } elseif ($t66 === 4) { break 6; } elseif ($t66 === 5) { break 6; } elseif ($t66 === 6) { break 1; } else { break 2; }
} while (false);
$l14 = (($l4 < -6917529027641081856)) ? (($l3 + 424) & 0xFFFFFFFF) : $l14;
$t67 = F20::run($l14, 266334, 6);
$t68 = $t67;
if ($t68) { break 2; }
} while (false);
do {
$t69 = ($l4 < 1);
if ($t69) { break 1; }
F61::run(($l3 + 424) & 0xFFFFFFFF);
} while (false);
F69::run($l11, $l13, $l12);
$l2 = $l2 * (0.5);
break 7;
} while (false);
$t70 = F20::run($l14, 267791, 6);
$l9 = (int)(($t70 === 0));
break 3;
} while (false);
$t71 = F20::run((($l4 < -6917529027641081856)) ? (($l3 + 424) & 0xFFFFFFFF) : $l14, 266919, 3);
$t72 = $t71;
if ($t72) { break 2; }
do {
$t73 = ($l4 < 1);
if ($t73) { break 1; }
F61::run(($l3 + 424) & 0xFFFFFFFF);
} while (false);
F69::run($l11, $l13, $l12);
} while (false);
$l2 = 0.0;
break 4;
} while (false);
do {
$t74 = ($l4 < 1);
if ($t74) { break 1; }
F61::run(($l3 + 424) & 0xFFFFFFFF);
} while (false);
$t75 = $l9;
if ($t75) { break 1; }
do {
$t76 = ($l13 === 1);
if ($t76) { break 1; }
F1012::run($l3, ($l11 + 24) & 0xFFFFFFFF, $l2, $l7);
$t77 = __loadF64($l3 + 8);
$l2 = $t77;
$t78 = __loadI64($l3);
$l4 = $t78;
F69::run($l11, $l13, $l12);
$l2 = (($l4 === 0)) ? (0.0) : $l2;
break 4;
} while (false);
F41::run(1524374981, 223);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F69::run($l11, $l13, $l12);
break 2;
} while (false);
do {
$t79 = ($l4 < 1);
if ($t79) { break 1; }
F61::run(($l3 + 424) & 0xFFFFFFFF);
} while (false);
F69::run($l11, $l13, $l12);
$l1 = 0.0;
} while (false);
do {
$t80 = ($l1 != (0.0));
if ($t80) { break 1; }
$t81 = ($l2 != (0.0));
if ($t81) { break 1; }
F1020::run(($l3 + 136) & 0xFFFFFFFF, $l0, ($l3 + 376) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, $l0, ($l3 + 136) & 0xFFFFFFFF, 48);
break 2;
} while (false);
__storeI64($l3 + 240, 0);
__storeI64($l3 + 232, 4607182418800017408);
__storeI64($l3 + 248, 0);
__storeI64($l3 + 256, 4607182418800017408);
__storeI64($l3 + 288, 0);
__storeI64($l3 + 280, 4607182418800017408);
__storeI64($l3 + 296, 0);
__storeI64($l3 + 304, 4607182418800017408);
__storeF64($l3 + 272, $l2);
__storeF64($l3 + 320, -$l2);
__storeF64($l3 + 264, $l1);
__storeF64($l3 + 312, -$l1);
F1020::run(($l3 + 184) & 0xFFFFFFFF, ($l3 + 376) & 0xFFFFFFFF, ($l3 + 280) & 0xFFFFFFFF);
F1020::run(($l3 + 328) & 0xFFFFFFFF, ($l3 + 232) & 0xFFFFFFFF, ($l3 + 184) & 0xFFFFFFFF);
F1020::run(($l3 + 136) & 0xFFFFFFFF, $l0, ($l3 + 328) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, $l0, ($l3 + 136) & 0xFFFFFFFF, 48);
} while (false);
do {
$t82 = __loadI64($l0 + 368);
$t83 = ($t82 < 1);
if ($t83) { break 1; }
F61::run($l5);
} while (false);
__storeI64($l0 + 356, 0);
__storeI32($l0 + 352, 309776);
__storeI64($l0 + 364, 0);
__storeI32($l0 + 372, 0);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 448) & 0xFFFFFFFF;
}
}
