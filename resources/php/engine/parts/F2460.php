<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2460 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l4 = ($__bloodpdfEngineG0 - 464) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
$t0 = __loadI64($l0 + 392);
$l5 = $t0;
$t1 = __loadI64($l0 + 384);
$t2 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t1) === 0);
if ($t2) { break 1; }
$l6 = ($l0 + 376) & 0xFFFFFFFF;
F1855::run(($l4 + 368) & 0xFFFFFFFF, $l6);
do {
do {
do {
$t3 = __loadI64($l0 + 368);
$l5 = $t3;
$t4 = __loadI64($l0 + 360);
$l7 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t4;
$t5 = ($l7 === 0);
if ($t5) { break 1; }
$t6 = __loadF64($l0 + 440);
$l8 = $t6;
$l9 = 0;
__storeI64($l4 + 128, 0);
__storeI64($l4 + 136, 0);
__storeI64($l4 + 144, 0);
$l10 = ($l0 + 352) & 0xFFFFFFFF;
$t7 = __loadI32($l0 + 352);
$l11 = (($l5 < -6917529027641081856)) ? $l10 : $t7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = !__ltu64($l9, $l7);
if ($t8) { break 3; }
$l12 = ($l11 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l7 === $l5);
if ($t9) { break 4; }
do {
do {
$t10 = __loadI648U($l12);
$l13 = $t10;
$t11 = __ltu64(32, $l13);
if ($t11) { break 1; }
$t12 = (((__shru64(4294981120, $l13)) & 0xFFFFFFFF)) & 1;
if ($t12) { break 2; }
} while (false);
$l9 = (__ltu64($l5, $l7)) ? $l7 : $l5;
$l13 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t13 = !__ltu64($l13, $l7);
if ($t13) { break 1; }
$t14 = __loadI648U($l12);
$l14 = $t14;
$t15 = __ltu64(32, $l14);
if ($t15) { break 2; }
$t16 = (((((__shru64(4294981120, $l14)) & 0xFFFFFFFF)) & 1) === 0);
if ($t16) { break 2; }
$l9 = $l13;
} while (false);
F524::run(($l4 + 104) & 0xFFFFFFFF, $l10, $l5, $l9, 0, 3048749963);
$t17 = __loadI64($l4 + 104);
$l5 = $t17;
$t18 = __loadI64($l4 + 112);
$l13 = $t18;
$t19 = __loadI64($l4 + 120);
$l14 = $t19;
$t20 = F74::run(($l4 + 128) & 0xFFFFFFFF, 24, 3048749963);
$l12 = $t20;
__storeI64($l12 + 16, $l14);
__storeI64($l12 + 8, $l13);
__storeI64($l12, $l5);
continue 5;
} while (false);
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
continue 1;
}
} while (false);
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
break;
}
} while (false);
F1397::run(($l4 + 128) & 0xFFFFFFFF, $l0, ($l4 + 368) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, $l0, ($l4 + 128) & 0xFFFFFFFF, 48);
break 2;
} while (false);
$l7 = 0;
$t21 = __loadI32($l4 + 128);
$l12 = $t21;
do {
do {
$t22 = __loadI64($l4 + 136);
$l14 = $t22;
$t23 = ($l14 !== 0);
if ($t23) { break 1; }
$t24 = __loadI64($l4 + 144);
F347::run($l12, 0, $t24);
$l1 = 0.0;
$l2 = 0.0;
break 2;
} while (false);
F1706::run(($l4 + 80) & 0xFFFFFFFF, $l12);
$l10 = 0;
__storeI32($l4 + 444, 0);
$t25 = __loadI64($l4 + 96);
$l13 = $t25;
__storeI64($l4 + 456, $l13);
$t26 = __loadI64($l4 + 88);
$l9 = $t26;
__storeI64($l4 + 448, $l9);
$t27 = __loadI32($l4 + 80);
$l15 = $t27;
__storeI32($l4 + 440, $l15);
$l11 = 1097345;
$l5 = 0;
do {
$t28 = ($l14 === 1);
if ($t28) { break 1; }
F1706::run(($l4 + 56) & 0xFFFFFFFF, ($l12 + 24) & 0xFFFFFFFF);
$t29 = __loadI64($l4 + 72);
$l5 = $t29;
$t30 = __loadI64($l4 + 64);
$l7 = $t30;
$t31 = __loadI32($l4 + 56);
$l11 = $t31;
} while (false);
__storeI64($l4 + 432, $l5);
__storeI64($l4 + 424, $l7);
__storeI32($l4 + 420, 0);
__storeI32($l4 + 416, $l11);
do {
do {
do {
$l9 = __add64(((($l13 < -6917529027641081856)) ? ((__shru64($l13, 56)) & 31) : $l9), -3);
$t32 = __ltu64(3, $l9);
if ($t32) { break 1; }
do {
do {
do {
do {
do {
do {
do {
$t33 = ($l9 & 0xFFFFFFFF);
if ($t33 === 0) { break 1; } elseif ($t33 === 1) { break 4; } elseif ($t33 === 2) { break 6; } elseif ($t33 === 3) { break 2; } else { break 1; }
} while (false);
$t34 = F21::run((($l13 < -6917529027641081856)) ? (($l4 + 440) & 0xFFFFFFFF) : $l15, 1054172, 3);
$t35 = $t34;
if ($t35) { break 7; }
$l2 = 0.0;
break 2;
} while (false);
$l10 = (($l13 < -6917529027641081856)) ? (($l4 + 440) & 0xFFFFFFFF) : $l15;
$t36 = F21::run($l10, 1055137, 6);
$t37 = $t36;
if ($t37) { break 3; }
} while (false);
do {
$t38 = ($l13 < 1);
if ($t38) { break 1; }
F64::run(($l4 + 440) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$l7 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l7;
$l13 = __add64($l7, -4);
$t39 = __ltu64(2, $l13);
if ($t39) { break 1; }
do {
do {
do {
$t40 = ($l13 & 0xFFFFFFFF);
if ($t40 === 0) { break 3; } elseif ($t40 === 1) { break 1; } elseif ($t40 === 2) { break 2; } else { break 3; }
} while (false);
$t41 = F21::run((($l5 < -6917529027641081856)) ? (($l4 + 416) & 0xFFFFFFFF) : $l11, 1051657, 5);
$t42 = $t41;
if ($t42) { break 3; }
do {
$t43 = ($l5 < 1);
if ($t43) { break 1; }
F64::run(($l4 + 416) & 0xFFFFFFFF);
} while (false);
$t44 = __loadI64($l4 + 144);
F347::run($l12, $l14, $t44);
break 13;
} while (false);
$t45 = F21::run((($l5 < -6917529027641081856)) ? (($l4 + 416) & 0xFFFFFFFF) : $l11, 1053570, 6);
$t46 = $t45;
if ($t46) { break 2; }
$t47 = ($l5 < 1);
if ($t47) { break 3; }
F64::run(($l4 + 416) & 0xFFFFFFFF);
break 3;
} while (false);
$t48 = __loadI32(((($l5 < -6917529027641081856)) ? (($l4 + 416) & 0xFFFFFFFF) : $l11));
$t49 = ($t48 === 1952867692);
if ($t49) { break 10; }
} while (false);
do {
$t50 = ($l5 < 1);
if ($t50) { break 1; }
F64::run(($l4 + 416) & 0xFFFFFFFF);
} while (false);
$t51 = ($l7 !== 0);
if ($t51) { break 2; }
} while (false);
$t52 = __loadI64($l4 + 144);
F347::run($l12, $l14, $t52);
$l1 = $l1 * (0.5);
break 9;
} while (false);
$t53 = ($l14 === 1);
if ($t53) { break 4; }
F1949::run(($l4 + 40) & 0xFFFFFFFF, ($l12 + 24) & 0xFFFFFFFF, $l1, $l8, $l3);
$t54 = __loadF64($l4 + 48);
$l1 = $t54;
$t55 = __loadI64($l4 + 40);
$l5 = $t55;
$t56 = __loadI64($l4 + 144);
F347::run($l12, $l14, $t56);
$l1 = (($l5 === 0)) ? (0.0) : $l1;
break 8;
} while (false);
$t57 = __loadI32(((($l13 < -6917529027641081856)) ? (($l4 + 440) & 0xFFFFFFFF) : $l15));
$t58 = ($t57 !== 1952867692);
if ($t58) { break 4; }
$l1 = 0.0;
$t59 = ($l13 < 1);
if ($t59) { break 5; }
F64::run(($l4 + 440) & 0xFFFFFFFF);
break 5;
} while (false);
$t60 = F21::run($l10, 1053570, 6);
$l10 = (int)(($t60 === 0));
break 3;
} while (false);
$t61 = F21::run((($l13 < -6917529027641081856)) ? (($l4 + 440) & 0xFFFFFFFF) : $l15, 1051657, 5);
$t62 = $t61;
if ($t62) { break 2; }
$t63 = ($l13 < 1);
if ($t63) { break 3; }
F64::run(($l4 + 440) & 0xFFFFFFFF);
break 3;
} while (false);
F48::run(1524374981, 149);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t64 = ($l13 < 1);
if ($t64) { break 1; }
F64::run(($l4 + 440) & 0xFFFFFFFF);
} while (false);
do {
$t65 = ($l10 === 0);
if ($t65) { break 1; }
$l1 = $l1 * (0.5);
break 2;
} while (false);
F1949::run(($l4 + 24) & 0xFFFFFFFF, $l12, $l1, $l8, $l3);
$t66 = __loadF64($l4 + 32);
$t67 = __loadI64($l4 + 24);
$l1 = (($t67 === 0)) ? (0.0) : $t66;
} while (false);
$l10 = 0;
do {
$l13 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l7;
$t68 = __ltu64(6, $l13);
if ($t68) { break 1; }
do {
do {
do {
do {
$t69 = ($l13 & 0xFFFFFFFF);
if ($t69 === 0) { break 2; } elseif ($t69 === 1) { break 5; } elseif ($t69 === 2) { break 5; } elseif ($t69 === 3) { break 4; } elseif ($t69 === 4) { break 5; } elseif ($t69 === 5) { break 5; } elseif ($t69 === 6) { break 1; } else { break 2; }
} while (false);
$l11 = (($l5 < -6917529027641081856)) ? (($l4 + 416) & 0xFFFFFFFF) : $l11;
$t70 = F21::run($l11, 1053570, 6);
$t71 = $t70;
if ($t71) { break 2; }
} while (false);
do {
$t72 = ($l5 < 1);
if ($t72) { break 1; }
F64::run(($l4 + 416) & 0xFFFFFFFF);
} while (false);
$t73 = __loadI64($l4 + 144);
F347::run($l12, $l14, $t73);
$l2 = $l2 * (0.5);
break 5;
} while (false);
$t74 = F21::run($l11, 1055137, 6);
$l10 = (int)(($t74 === 0));
break 2;
} while (false);
$t75 = F21::run((($l5 < -6917529027641081856)) ? (($l4 + 416) & 0xFFFFFFFF) : $l11, 1054172, 3);
$t76 = $t75;
if ($t76) { break 1; }
do {
$t77 = ($l5 < 1);
if ($t77) { break 1; }
F64::run(($l4 + 416) & 0xFFFFFFFF);
} while (false);
$t78 = __loadI64($l4 + 144);
F347::run($l12, $l14, $t78);
$l2 = 0.0;
break 3;
} while (false);
do {
$t79 = ($l5 < 1);
if ($t79) { break 1; }
F64::run(($l4 + 416) & 0xFFFFFFFF);
} while (false);
do {
$t80 = ($l10 === 0);
if ($t80) { break 1; }
$t81 = __loadI64($l4 + 144);
F347::run($l12, $l14, $t81);
break 3;
} while (false);
do {
$t82 = ($l14 === 1);
if ($t82) { break 1; }
F1949::run(($l4 + 8) & 0xFFFFFFFF, ($l12 + 24) & 0xFFFFFFFF, $l2, $l8, $l3);
$t83 = __loadF64($l4 + 16);
$l2 = $t83;
$t84 = __loadI64($l4 + 8);
$l5 = $t84;
$t85 = __loadI64($l4 + 144);
F347::run($l12, $l14, $t85);
$l2 = (($l5 === 0)) ? (0.0) : $l2;
break 3;
} while (false);
F48::run(1524374981, 225);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t86 = ($l5 < 1);
if ($t86) { break 1; }
F64::run(($l4 + 416) & 0xFFFFFFFF);
} while (false);
$t87 = __loadI64($l4 + 144);
F347::run($l12, $l14, $t87);
$l1 = 0.0;
} while (false);
do {
$t88 = ($l1 != (0.0));
if ($t88) { break 1; }
$t89 = ($l2 != (0.0));
if ($t89) { break 1; }
F1397::run(($l4 + 128) & 0xFFFFFFFF, $l0, ($l4 + 368) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, $l0, ($l4 + 128) & 0xFFFFFFFF, 48);
break 2;
} while (false);
__storeI64($l4 + 232, 0);
__storeI64($l4 + 224, 4607182418800017408);
__storeI64($l4 + 240, 0);
__storeI64($l4 + 248, 4607182418800017408);
__storeI64($l4 + 280, 0);
__storeI64($l4 + 272, 4607182418800017408);
__storeI64($l4 + 288, 0);
__storeI64($l4 + 296, 4607182418800017408);
__storeF64($l4 + 264, $l2);
__storeF64($l4 + 312, -$l2);
__storeF64($l4 + 256, $l1);
__storeF64($l4 + 304, -$l1);
F1397::run(($l4 + 176) & 0xFFFFFFFF, ($l4 + 368) & 0xFFFFFFFF, ($l4 + 272) & 0xFFFFFFFF);
F1397::run(($l4 + 320) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, ($l4 + 176) & 0xFFFFFFFF);
F1397::run(($l4 + 128) & 0xFFFFFFFF, $l0, ($l4 + 320) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, $l0, ($l4 + 128) & 0xFFFFFFFF, 48);
} while (false);
do {
$t90 = __loadI64($l0 + 392);
$t91 = ($t90 < 1);
if ($t91) { break 1; }
F64::run($l6);
} while (false);
__storeI64($l0 + 380, 0);
__storeI32($l0 + 376, 1097345);
__storeI64($l0 + 388, 0);
__storeI32($l0 + 396, 0);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 464) & 0xFFFFFFFF;
}
}
