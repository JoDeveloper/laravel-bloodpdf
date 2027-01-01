<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1730 {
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
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l3 = ($__bloodpdfEngineG0 - 560) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
do {
$t0 = ($l2 >= 17);
if ($t0) { break 1; }
F65::run(($l3 + 8) & 0xFFFFFFFF, $l1);
$t1 = __loadI64($l3 + 24);
$l5 = $t1;
__storeI64($l3 + 424, $l5);
$t2 = __loadI64($l3 + 16);
$l6 = $t2;
__storeI64($l3 + 416, $l6);
$t3 = __loadI64($l3 + 8);
__storeI64($l3 + 408, $t3);
do {
$l6 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l6;
$t4 = ($l6 !== 0);
if ($t4) { break 1; }
$t5 = ($l5 < 1);
if ($t5) { break 2; }
F64::run(($l3 + 408) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l3 + 400, 0);
__storeI64($l3 + 392, 0);
__storeI64($l3 + 384, 0);
__storeI64($l3 + 360, 0);
__storeI64($l3 + 368, 0);
__storeI64($l3 + 376, 0);
__storeI64($l3 + 352, 0);
F2046::run(($l3 + 216) & 0xFFFFFFFF, ($l3 + 408) & 0xFFFFFFFF, ($l3 + 352) & 0xFFFFFFFF, $l2);
do {
do {
$t6 = __loadI328U($l3 + 216);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$l7 = ($l0 + 72) & 0xFFFFFFFF;
$l8 = ($l0 + 8) & 0xFFFFFFFF;
$t8 = F68::run(($l3 + 384) & 0xFFFFFFFF, 128, 2940101539);
__copy($__bloodpdfEngineM, $t8, ((($l3 + 216) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, 128);
$l9 = ((($l3 + 80) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
break 2;
} while (false);
$l4 = 0;
F2047::run(0, 0, 0);
$t9 = __loadI64($l3 + 424);
$t10 = ($t9 < 1);
if ($t10) { break 2; }
F64::run(($l3 + 408) & 0xFFFFFFFF);
break 2;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t11 = __loadI64($l3 + 352);
$l5 = $t11;
$t12 = !__ltu64($l5, $l6);
if ($t12) { break 1; }
$t13 = __loadI32($l3 + 408);
$t14 = __loadI64($l3 + 424);
$l10 = $t14;
$l11 = (($l10 < -6917529027641081856)) ? (($l3 + 408) & 0xFFFFFFFF) : $t13;
$l4 = ($l11 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l12 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t15 = ($l6 === $l5);
if ($t15) { break 2; }
$t16 = __loadI328U($l4);
$l1 = $t16;
$t17 = ($l1 > 32);
if ($t17) { break 3; }
$t18 = (((((__shru64(4294981120, $l1)) & 0xFFFFFFFF)) & 1) === 0);
if ($t18) { break 3; }
$l12 = 1;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
} while (false);
$t19 = ($l10 >= 1);
if ($t19) { break 3; }
break 4;
} while (false);
do {
do {
$t20 = ($l1 === 43);
if ($t20) { break 1; }
do {
do {
$t21 = ($l1 === 126);
if ($t21) { break 1; }
$t22 = ($l1 !== 62);
if ($t22) { break 2; }
$l5 = __add64($l5, 1);
$l1 = 1;
break 4;
} while (false);
$l5 = __add64($l5, 1);
$l1 = 3;
break 3;
} while (false);
$l1 = 0;
$t23 = $l12 & 1;
if ($t23) { break 2; }
do {
$t24 = __loadI64($l3 + 376);
$t25 = ($t24 === 0);
if ($t25) { break 1; }
$t26 = __loadI6432U($l3 + 360);
F85::run($t26);
} while (false);
$t27 = __loadI32($l3 + 384);
$t28 = __loadI64($l3 + 392);
$t29 = __loadI64($l3 + 400);
F2047::run($t27, $t28, $t29);
$l4 = 0;
$t30 = __loadI64($l3 + 424);
$t31 = ($t30 < 1);
if ($t31) { break 9; }
F64::run(($l3 + 408) & 0xFFFFFFFF);
break 9;
} while (false);
$l5 = __add64($l5, 1);
$l1 = 2;
} while (false);
$l13 = (__ltu64($l5, $l6)) ? $l6 : $l5;
$l4 = ($l11 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t32 = ($l13 === $l5);
if ($t32) { break 6; }
$t33 = __loadI648U($l4);
$l10 = $t33;
$t34 = __ltu64(32, $l10);
if ($t34) { break 5; }
$t35 = (((((__shru64(4294981120, $l10)) & 0xFFFFFFFF)) & 1) === 0);
if ($t35) { break 5; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
} while (false);
$t36 = __loadI64($l3 + 424);
$t37 = ($t36 < 1);
if ($t37) { break 2; }
} while (false);
F64::run(($l3 + 408) & 0xFFFFFFFF);
} while (false);
__storeI32($l3 + 72, 0);
__storeI64($l3 + 64, 0);
$t38 = __loadI32($l3 + 384);
$l2 = $t38;
$t39 = __loadI64($l3 + 392);
$l14 = $t39;
$l5 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t40 = ($l5 === $l14);
if ($t40) { break 3; }
$l4 = ($l5 & 0xFFFFFFFF);
do {
$l15 = __add64($l5, 1);
$t41 = !__ltu64($l15, $l14);
if ($t41) { break 1; }
$t42 = __loadI328U((((($l2 + (($l4 << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 120) & 0xFFFFFFFF));
$t43 = ($t42 === 0);
if ($t43) { break 1; }
do {
$t44 = __loadI64($l3 + 376);
$t45 = ($t44 === 0);
if ($t45) { break 1; }
$t46 = __loadI6432U($l3 + 360);
F85::run($t46);
} while (false);
$t47 = __loadI64($l3 + 400);
F2047::run($l2, $l14, $t47);
$l4 = 0;
break 8;
} while (false);
$l12 = ($l2 + (($l4 << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t48 = __loadI32($l12 + 56);
$l4 = $t48;
$t49 = __loadI32($l12 + 80);
$l1 = ($l4 + $t49) & 0xFFFFFFFF;
$t50 = ($l1 < $l4);
if ($t50) { break 2; }
__storeI32($l3 + 548, $l1);
$t51 = __loadI64($l12 + 32);
__storeI6432($l3 + 544, $t51);
$l5 = 0;
$t52 = __loadI64((($l12 + 16) & 0xFFFFFFFF));
$l6 = $t52;
$t53 = __loadI64((($l12 + 8) & 0xFFFFFFFF));
$l4 = (int)((((($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $t53) !== 0));
$t54 = __loadI328U($l12 + 120);
__storeI32($l3 + 552, ($t54) ? (($l4) ? 2 : 1) : $l4);
$t55 = __loadI64($l12 + 104);
$l10 = $t55;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t56 = ($l5 === $l10);
if ($t56) { break 1; }
$l4 = ($l5 & 0xFFFFFFFF);
$l6 = __add64($l5, 1);
$l5 = $l6;
do {
do {
do {
do {
$t57 = __loadI32($l12 + 96);
$l1 = ($t57 + (__mul32($l4, 40))) & 0xFFFFFFFF;
$t58 = __loadI328U($l1);
$l4 = $t58;
$t59 = ($l4 + 4294967274) & 0xFFFFFFFF;
if ($t59 === 0) { break 2; } elseif ($t59 === 1) { break 3; } elseif ($t59 === 2) { continue 8; } elseif ($t59 === 3) { break 1; } else { break 4; }
} while (false);
__storeI32($l3 + 536, 0);
__storeI64($l3 + 528, 0);
$t60 = __loadI64($l1 + 16);
$l5 = $t60;
$l4 = 64;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t61 = ($l5 === 0);
if ($t61) { break 2; }
$t62 = __loadI32($l1 + 8);
F2048::run(($l3 + 456) & 0xFFFFFFFF, ($l3 + 528) & 0xFFFFFFFF, ($t62 + $l4) & 0xFFFFFFFF);
$t63 = __loadI32($l3 + 464);
__storeI32($l3 + 536, $t63);
$t64 = __loadI64($l3 + 456);
__storeI64($l3 + 528, $t64);
$l5 = __add64($l5, -1);
$l4 = ($l4 + 88) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F2049::run(($l3 + 444) & 0xFFFFFFFF, ($l3 + 544) & 0xFFFFFFFF, ($l3 + 528) & 0xFFFFFFFF);
$t65 = __loadI32($l3 + 452);
__storeI32($l3 + 552, $t65);
$t66 = __loadI64($l3 + 444);
__storeI64($l3 + 544, $t66);
$l5 = $l6;
continue 7;
} while (false);
$t67 = __loadI32($l1 + 8);
$t68 = __loadI64($l1 + 16);
$l5 = $t68;
F2050::run(($l3 + 516) & 0xFFFFFFFF, (($l5 === 0)) ? 1298624 : $t67, $l5);
F2049::run(($l3 + 480) & 0xFFFFFFFF, ($l3 + 544) & 0xFFFFFFFF, ($l3 + 516) & 0xFFFFFFFF);
$t69 = __loadI32($l3 + 488);
__storeI32($l3 + 552, $t69);
$t70 = __loadI64($l3 + 480);
__storeI64($l3 + 544, $t70);
$l5 = $l6;
continue 6;
} while (false);
$t71 = __loadI32($l1 + 8);
$t72 = __loadI64($l1 + 16);
$l5 = $t72;
F2050::run(($l3 + 504) & 0xFFFFFFFF, (($l5 === 0)) ? 1298624 : $t71, $l5);
F2049::run(($l3 + 468) & 0xFFFFFFFF, ($l3 + 544) & 0xFFFFFFFF, ($l3 + 504) & 0xFFFFFFFF);
$t73 = __loadI32($l3 + 476);
__storeI32($l3 + 552, $t73);
$t74 = __loadI64($l3 + 468);
__storeI64($l3 + 544, $t74);
$l5 = $l6;
continue 5;
} while (false);
$t75 = ((($l4 + 4294967290) & 0xFFFFFFFF) < 2);
if ($t75) { break 3; }
$t76 = __loadI32($l3 + 548);
$l4 = ($t76 + 1) & 0xFFFFFFFF;
$t77 = $l4;
if ($t77) { break 2; }
F45::run(952630192, 108);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t78 = __loadI32($l3 + 552);
__storeI32($l3 + 56, $t78);
$t79 = __loadI64($l3 + 544);
__storeI64($l3 + 48, $t79);
F2049::run(($l3 + 36) & 0xFFFFFFFF, ($l3 + 64) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
$t80 = __loadI32($l3 + 44);
__storeI32($l3 + 72, $t80);
$t81 = __loadI64($l3 + 36);
__storeI64($l3 + 64, $t81);
$l5 = $l15;
continue 4;
} while (false);
__storeI32($l3 + 548, $l4);
$l5 = $l6;
continue 2;
} while (false);
do {
$t82 = __loadI32($l3 + 548);
$l4 = ($t82 + 1) & 0xFFFFFFFF;
$t83 = ($l4 === 0);
if ($t83) { break 1; }
__storeI32($l3 + 548, $l4);
$l5 = $l6;
$t84 = __loadI64((($l1 + 24) & 0xFFFFFFFF));
$l13 = $t84;
$t85 = ($l13 === 0);
if ($t85) { continue 2; }
$t86 = __loadI32($l1 + 16);
F2050::run(($l3 + 492) & 0xFFFFFFFF, $t86, $l13);
F2049::run(($l3 + 432) & 0xFFFFFFFF, ($l3 + 544) & 0xFFFFFFFF, ($l3 + 492) & 0xFFFFFFFF);
$t87 = __loadI32($l3 + 440);
__storeI32($l3 + 552, $t87);
$t88 = __loadI64($l3 + 432);
__storeI64($l3 + 544, $t88);
$l5 = $l6;
continue 2;
} while (false);
break;
}
break;
}
F45::run(952630192, 88);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(952630192, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$l5 = __add64($l14, -1);
$t89 = __ltu64($l14, $l5);
if ($t89) { break 1; }
$t90 = __loadI328U((((($l2 + (((($l5 & 0xFFFFFFFF)) << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 120) & 0xFFFFFFFF));
$l9 = $t90;
$l5 = 0;
$t91 = F2051::run(((($l2 + (((($l14 & 0xFFFFFFFF)) << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967168) & 0xFFFFFFFF);
$l15 = $t91;
$t92 = __loadI32($l3 + 360);
$l11 = $t92;
$t93 = __loadI64($l3 + 368);
$l10 = $t93;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l5 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = $l1;
$l6 = $l5;
$t94 = ($l10 === $l6);
if ($t94) { break 2; }
do {
$t95 = __loadI328U((($l11 + $l4) & 0xFFFFFFFF));
$l12 = $t95;
$t96 = ($l12 === 1);
if ($t96) { break 1; }
$l5 = __add64($l6, 1);
$l1 = ($l4 + 1) & 0xFFFFFFFF;
$t97 = $l12;
if ($t97) { continue 2; }
} while (false);
break;
}
$l5 = __add64($l6, 1);
$t98 = !__ltu64($l6, $l14);
if ($t98) { break 4; }
$t99 = F2051::run(($l2 + (($l4 << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF);
$l13 = $t99 | $l13;
continue 2;
} while (false);
break;
}
$t100 = __loadI64($l3 + 400);
__storeI64($l8 + 16, $t100);
$t101 = __loadI64($l3 + 392);
__storeI64($l8 + 8, $t101);
$t102 = __loadI64($l3 + 384);
__storeI64($l8, $t102);
$t103 = __loadI64($l3 + 64);
__storeI64($l7, $t103);
$t104 = __loadI32($l3 + 72);
__storeI32($l7 + 8, $t104);
$t105 = __loadI64($l3 + 360);
__storeI64($l0 + 32, $t105);
$t106 = __loadI64($l3 + 368);
__storeI64($l0 + 40, $t106);
$t107 = __loadI64($l3 + 376);
__storeI64($l0 + 48, $t107);
__storeI328($l0 + 84, $l9);
__storeI64($l0 + 64, $l13);
__storeI64($l0 + 56, $l15);
$l4 = 1;
break 6;
} while (false);
F45::run(1470050769, 196);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1470050769, 231);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = $l5;
} while (false);
__storeI64($l3 + 352, $l13);
F2046::run(($l3 + 80) & 0xFFFFFFFF, ($l3 + 408) & 0xFFFFFFFF, ($l3 + 352) & 0xFFFFFFFF, $l2);
do {
$t108 = __loadI328U($l3 + 80);
$t109 = ($t108 === 0);
if ($t109) { break 1; }
$t110 = F74::run(($l3 + 360) & 0xFFFFFFFF, 1, 2940101539);
__storeI328($t110, $l1);
$t111 = F68::run(($l3 + 384) & 0xFFFFFFFF, 128, 2940101539);
__copy($__bloodpdfEngineM, $t111, $l9, 128);
continue 2;
} while (false);
break;
}
do {
$t112 = __loadI64($l3 + 376);
$t113 = ($t112 === 0);
if ($t113) { break 1; }
$t114 = __loadI6432U($l3 + 360);
F85::run($t114);
} while (false);
$t115 = __loadI32($l3 + 384);
$t116 = __loadI64($l3 + 392);
$t117 = __loadI64($l3 + 400);
F2047::run($t115, $t116, $t117);
$l4 = 0;
$t118 = __loadI64($l3 + 424);
$t119 = ($t118 < 1);
if ($t119) { break 1; }
F64::run(($l3 + 408) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 560) & 0xFFFFFFFF;
}
}
