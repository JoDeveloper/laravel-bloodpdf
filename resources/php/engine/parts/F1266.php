<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1266 {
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
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l3 = ($__bloodpdfEngineG0 - 624) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
do {
$t0 = ($l2 >= 17);
if ($t0) { break 1; }
F59::run(($l3 + 56) & 0xFFFFFFFF, $l1);
$t1 = __loadI64($l3 + 72);
$l5 = $t1;
__storeI64($l3 + 536, $l5);
$t2 = __loadI64($l3 + 64);
$l6 = $t2;
__storeI64($l3 + 528, $l6);
$t3 = __loadI64($l3 + 56);
__storeI64($l3 + 520, $t3);
do {
$l6 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l6;
$t4 = ($l6 !== 0);
if ($t4) { break 1; }
$t5 = ($l5 < 1);
if ($t5) { break 2; }
F61::run(($l3 + 520) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l3 + 512, 0);
F1581::run(($l3 + 376) & 0xFFFFFFFF, ($l3 + 520) & 0xFFFFFFFF, ($l3 + 512) & 0xFFFFFFFF, $l2);
do {
$t6 = __loadI328U($l3 + 376);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$l7 = ($l0 + 72) & 0xFFFFFFFF;
$l8 = 0;
F180::run(($l3 + 40) & 0xFFFFFFFF, 0, 0, 0, 128, 2940101539);
$t8 = __loadI64($l3 + 48);
$l9 = $t8;
$t9 = __loadI32($l3 + 40);
$l10 = $t9;
__copy($__bloodpdfEngineM, $l10, ((($l3 + 376) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, 128);
$l11 = ((($l3 + 240) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l12 = 0;
$l13 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = __add64($l8, 1);
do {
do {
do {
do {
do {
$t10 = __loadI64($l3 + 512);
$l5 = $t10;
$t11 = !__ltu64($l5, $l6);
if ($t11) { break 1; }
$t12 = __loadI32($l3 + 520);
$t13 = __loadI64($l3 + 536);
$l15 = $t13;
$l16 = (($l15 < -6917529027641081856)) ? (($l3 + 520) & 0xFFFFFFFF) : $t12;
$l4 = ($l16 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l17 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t14 = ($l6 === $l5);
if ($t14) { break 2; }
$t15 = __loadI328U($l4);
$l1 = $t15;
$t16 = ($l1 > 32);
if ($t16) { break 3; }
$t17 = (((((__shru64(4294981120, $l1)) & 0xFFFFFFFF)) & 1) === 0);
if ($t17) { break 3; }
$l17 = 1;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
} while (false);
__storeI64($l3 + 512, $l6);
$t18 = ($l15 >= 1);
if ($t18) { break 3; }
break 4;
} while (false);
do {
do {
$t19 = ($l1 === 43);
if ($t19) { break 1; }
do {
do {
$t20 = ($l1 === 126);
if ($t20) { break 1; }
$t21 = ($l1 !== 62);
if ($t21) { break 2; }
$l5 = __add64($l5, 1);
$l1 = 1;
break 4;
} while (false);
$l5 = __add64($l5, 1);
$l1 = 3;
break 3;
} while (false);
$l1 = 0;
$t22 = $l17 & 1;
if ($t22) { break 2; }
do {
$t23 = ($l13 === 0);
if ($t23) { break 1; }
F70::run($l12);
} while (false);
F1582::run($l10, $l14, $l9);
$l4 = 0;
$t24 = __loadI64($l3 + 536);
$t25 = ($t24 < 1);
if ($t25) { break 11; }
F61::run(($l3 + 520) & 0xFFFFFFFF);
break 11;
} while (false);
$l5 = __add64($l5, 1);
$l1 = 2;
} while (false);
$l18 = (__ltu64($l5, $l6)) ? $l6 : $l5;
$l4 = ($l16 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t26 = ($l18 === $l5);
if ($t26) { break 6; }
$t27 = __loadI648U($l4);
$l15 = $t27;
$t28 = __ltu64(32, $l15);
if ($t28) { break 5; }
$t29 = (((((__shru64(4294981120, $l15)) & 0xFFFFFFFF)) & 1) === 0);
if ($t29) { break 5; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
} while (false);
$t30 = __loadI64($l3 + 536);
$t31 = ($t30 < 1);
if ($t31) { break 2; }
} while (false);
F61::run(($l3 + 520) & 0xFFFFFFFF);
} while (false);
__storeI32($l3 + 104, 0);
__storeI64($l3 + 96, 0);
$l19 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t32 = __ltu64($l8, $l19);
if ($t32) { break 3; }
$l2 = ($l19 & 0xFFFFFFFF);
do {
$t33 = !__ltu64($l19, $l8);
if ($t33) { break 1; }
$t34 = __loadI328U((($l10 + (($l2 << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 120);
$t35 = ($t34 === 0);
if ($t35) { break 1; }
do {
$t36 = ($l13 === 0);
if ($t36) { break 1; }
F70::run($l12);
} while (false);
F1582::run($l10, $l14, $l9);
$l4 = 0;
break 10;
} while (false);
$l1 = ($l10 + (($l2 << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t37 = __loadI32($l1 + 56);
$l2 = $t37;
$t38 = __loadI32($l1 + 80);
$l4 = ($l2 + $t38) & 0xFFFFFFFF;
$t39 = ($l4 < $l2);
if ($t39) { break 2; }
$l19 = __add64($l19, 1);
__storeI32($l3 + 612, $l4);
$t40 = __loadI64($l1 + 32);
__storeI6432($l3 + 608, $t40);
$l5 = 0;
$t41 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l6 = $t41;
$t42 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$l2 = (int)((((($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $t42) !== 0));
$t43 = __loadI328U($l1 + 120);
__storeI32($l3 + 616, ($t43) ? (($l2) ? 2 : 1) : $l2);
$t44 = __loadI64($l1 + 104);
$l15 = $t44;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t45 = ($l5 === $l15);
if ($t45) { break 1; }
$l2 = ($l5 & 0xFFFFFFFF);
$l6 = __add64($l5, 1);
$l5 = $l6;
do {
do {
do {
do {
$t46 = __loadI32($l1 + 96);
$l4 = ($t46 + (__mul32($l2, 40))) & 0xFFFFFFFF;
$t47 = __loadI328U($l4);
$l2 = $t47;
$t48 = ($l2 + 4294967274) & 0xFFFFFFFF;
if ($t48 === 0) { break 2; } elseif ($t48 === 1) { break 3; } elseif ($t48 === 2) { continue 8; } elseif ($t48 === 3) { break 1; } else { break 4; }
} while (false);
__storeI32($l3 + 600, 0);
__storeI64($l3 + 592, 0);
$t49 = __loadI64($l4 + 16);
$l5 = $t49;
$l2 = 64;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t50 = ($l5 === 0);
if ($t50) { break 2; }
$t51 = __loadI32($l4 + 8);
F1576::run(($l3 + 544) & 0xFFFFFFFF, ($l3 + 592) & 0xFFFFFFFF, ($t51 + $l2) & 0xFFFFFFFF);
$t52 = __loadI32($l3 + 552);
__storeI32($l3 + 600, $t52);
$t53 = __loadI64($l3 + 544);
__storeI64($l3 + 592, $t53);
$l5 = __add64($l5, -1);
$l2 = ($l2 + 88) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1573::run(($l3 + 544) & 0xFFFFFFFF, ($l3 + 608) & 0xFFFFFFFF, ($l3 + 592) & 0xFFFFFFFF);
$t54 = __loadI32($l3 + 552);
__storeI32($l3 + 616, $t54);
$t55 = __loadI64($l3 + 544);
__storeI64($l3 + 608, $t55);
$l5 = $l6;
continue 7;
} while (false);
$t56 = __loadI32($l4 + 8);
$t57 = __loadI64($l4 + 16);
$l5 = $t57;
F1577::run(($l3 + 580) & 0xFFFFFFFF, (($l5 === 0)) ? 437376 : $t56, $l5);
F1573::run(($l3 + 544) & 0xFFFFFFFF, ($l3 + 608) & 0xFFFFFFFF, ($l3 + 580) & 0xFFFFFFFF);
$t58 = __loadI32($l3 + 552);
__storeI32($l3 + 616, $t58);
$t59 = __loadI64($l3 + 544);
__storeI64($l3 + 608, $t59);
$l5 = $l6;
continue 6;
} while (false);
$t60 = __loadI32($l4 + 8);
$t61 = __loadI64($l4 + 16);
$l5 = $t61;
F1577::run(($l3 + 568) & 0xFFFFFFFF, (($l5 === 0)) ? 437376 : $t60, $l5);
F1573::run(($l3 + 544) & 0xFFFFFFFF, ($l3 + 608) & 0xFFFFFFFF, ($l3 + 568) & 0xFFFFFFFF);
$t62 = __loadI32($l3 + 552);
__storeI32($l3 + 616, $t62);
$t63 = __loadI64($l3 + 544);
__storeI64($l3 + 608, $t63);
$l5 = $l6;
continue 5;
} while (false);
$t64 = ((($l2 + 4294967290) & 0xFFFFFFFF) < 2);
if ($t64) { break 3; }
$t65 = __loadI32($l3 + 612);
$l2 = ($t65 + 1) & 0xFFFFFFFF;
$t66 = $l2;
if ($t66) { break 2; }
F38::run(952630192, 108);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t67 = __loadI32($l3 + 616);
__storeI32($l3 + 88, $t67);
$t68 = __loadI64($l3 + 608);
__storeI64($l3 + 80, $t68);
F1573::run(($l3 + 608) & 0xFFFFFFFF, ($l3 + 96) & 0xFFFFFFFF, ($l3 + 80) & 0xFFFFFFFF);
$t69 = __loadI32($l3 + 616);
__storeI32($l3 + 104, $t69);
$t70 = __loadI64($l3 + 608);
__storeI64($l3 + 96, $t70);
continue 4;
} while (false);
__storeI32($l3 + 612, $l2);
$l5 = $l6;
continue 2;
} while (false);
do {
$t71 = __loadI32($l3 + 612);
$l2 = ($t71 + 1) & 0xFFFFFFFF;
$t72 = ($l2 === 0);
if ($t72) { break 1; }
__storeI32($l3 + 612, $l2);
$l5 = $l6;
$t73 = __loadI64((($l4 + 24) & 0xFFFFFFFF));
$l18 = $t73;
$t74 = ($l18 === 0);
if ($t74) { continue 2; }
$t75 = __loadI32($l4 + 16);
F1577::run(($l3 + 556) & 0xFFFFFFFF, $t75, $l18);
F1573::run(($l3 + 544) & 0xFFFFFFFF, ($l3 + 608) & 0xFFFFFFFF, ($l3 + 556) & 0xFFFFFFFF);
$t76 = __loadI32($l3 + 552);
__storeI32($l3 + 616, $t76);
$t77 = __loadI64($l3 + 544);
__storeI64($l3 + 608, $t77);
$l5 = $l6;
continue 2;
} while (false);
break;
}
break;
}
F38::run(952630192, 88);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(952630192, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t78 = __loadI328U((($l10 + (((($l8 & 0xFFFFFFFF)) << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 120);
$l1 = $t78;
$l5 = 0;
$t79 = F1575::run(((($l10 + (((($l14 & 0xFFFFFFFF)) << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967168) & 0xFFFFFFFF);
$l18 = $t79;
$l15 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = ($l5 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = $l4;
$l6 = $l5;
$t80 = ($l8 === $l6);
if ($t80) { break 2; }
$l4 = ($l2 + 1) & 0xFFFFFFFF;
$l5 = __add64($l6, 1);
$t81 = __loadI328U((($l12 + $l2) & 0xFFFFFFFF));
$t82 = ($t81 > 1);
if ($t82) { continue 1; }
break;
}
$t83 = __ltu64($l8, $l6);
if ($t83) { break 3; }
$t84 = F1575::run(($l10 + (($l2 << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF);
$l15 = $t84 | $l15;
continue 2;
} while (false);
break;
}
__storeI64($l0 + 24, $l9);
__storeI64($l0 + 16, $l14);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, $l10);
$t85 = __loadI64($l3 + 96);
__storeI64($l7, $t85);
$t86 = __loadI32($l3 + 104);
__storeI32($l7 + 8, $t86);
__storeI328($l0 + 84, $l1);
__storeI64($l0 + 48, $l13);
__storeI64($l0 + 40, $l8);
__storeI32($l0 + 36, 0);
__storeI32($l0 + 32, $l12);
__storeI64($l0 + 64, $l15);
__storeI64($l0 + 56, $l18);
$l4 = 1;
break 7;
} while (false);
F41::run(1470050769, 231);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l18 = $l5;
} while (false);
__storeI64($l3 + 512, $l18);
F1581::run(($l3 + 240) & 0xFFFFFFFF, ($l3 + 520) & 0xFFFFFFFF, ($l3 + 512) & 0xFFFFFFFF, $l2);
do {
$t87 = __loadI328U($l3 + 240);
$t88 = ($t87 === 0);
if ($t88) { break 1; }
__copy($__bloodpdfEngineM, ($l3 + 112) & 0xFFFFFFFF, $l11, 128);
do {
$t89 = __ltu64($l8, $l13);
if ($t89) { break 1; }
$t90 = ($l8 === -1);
if ($t90) { break 4; }
F68::run(($l3 + 24) & 0xFFFFFFFF, $l12, $l8, $l13, 1, 2940101539);
$t91 = __loadI32($l3 + 24);
$l12 = $t91;
$t92 = __loadI64($l3 + 32);
$l13 = $t92;
} while (false);
__storeI328((($l12 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l1);
do {
$t93 = __ltu64($l14, $l9);
if ($t93) { break 1; }
F180::run(($l3 + 8) & 0xFFFFFFFF, $l10, $l14, $l9, 128, 2940101539);
$t94 = __loadI32($l3 + 8);
$l10 = $t94;
$t95 = __loadI64($l3 + 16);
$l9 = $t95;
} while (false);
__copy($__bloodpdfEngineM, ($l10 + (((($l14 & 0xFFFFFFFF)) << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, ($l3 + 112) & 0xFFFFFFFF, 128);
$l8 = $l14;
continue 2;
} while (false);
break;
}
do {
$t96 = ($l13 === 0);
if ($t96) { break 1; }
F70::run($l12);
} while (false);
F1582::run($l10, $l14, $l9);
$l4 = 0;
$t97 = __loadI64($l3 + 536);
$t98 = ($t97 < 1);
if ($t98) { break 3; }
F61::run(($l3 + 520) & 0xFFFFFFFF);
break 3;
} while (false);
F44::run(1470050769, 147);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 0;
F1582::run(0, 0, 0);
$t99 = __loadI64($l3 + 536);
$t100 = ($t99 < 1);
if ($t100) { break 1; }
F61::run(($l3 + 520) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 624) & 0xFFFFFFFF;
}
}
