<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2442 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l7 = ($__bloodpdfEngineG0 - 400) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = ($l1 + 1472) & 0xFFFFFFFF;
$l9 = $l4 & 1;
$l10 = 0;
$l11 = $l3;
$l12 = $l2;
$l13 = 0;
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
$t0 = ($l11 === 0);
if ($t0) { break 1; }
$t1 = __loadI32($l12);
$l14 = $t1;
$t2 = (__s32($l14) < __s32(4294967295));
if ($t2) { break 9; }
$t3 = __loadI64($l1 + 1624);
$l15 = $l14;
$t4 = !__ltu64($l15, $t3);
if ($t4) { break 2; }
do {
do {
$t5 = __loadI32($l1 + 1616);
$t6 = __loadI328U((((($t5 + (__mul32($l14, 28))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t7 = ($t6 + 4294967295) & 0xFFFFFFFF;
if ($t7 === 0) { break 2; } elseif ($t7 === 1) { break 1; } else { break 12; }
} while (false);
F474::run(($l7 + 104) & 0xFFFFFFFF, $l8, $l14);
$t8 = __loadI64($l7 + 120);
$l15 = $t8;
__storeI64($l7 + 176, $l15);
$t9 = __loadI64($l7 + 112);
__storeI64($l7 + 168, $t9);
$t10 = __loadI64($l7 + 104);
__storeI64($l7 + 160, $t10);
$t11 = F1451::run(($l7 + 160) & 0xFFFFFFFF);
$l14 = $t11;
do {
$t12 = ($l15 < 1);
if ($t12) { break 1; }
F64::run(($l7 + 160) & 0xFFFFFFFF);
} while (false);
$l10 = ($l14 ^ 1) | $l10;
break 11;
} while (false);
F814::run(($l7 + 80) & 0xFFFFFFFF, $l8, $l14);
$t13 = __loadI64($l7 + 96);
$l16 = $t13;
__storeI64($l7 + 392, $l16);
$t14 = __loadI64($l7 + 88);
__storeI64($l7 + 384, $t14);
$t15 = __loadI64($l7 + 80);
__storeI64($l7 + 376, $t15);
$t16 = F1312::run(($l7 + 376) & 0xFFFFFFFF);
$l17 = $t16;
do {
$t17 = ($l16 < 1);
if ($t17) { break 1; }
F64::run(($l7 + 376) & 0xFFFFFFFF);
} while (false);
$t18 = $l17 & 1;
if ($t18) { break 10; }
$l17 = 0;
do {
$t19 = __loadI64($l1 + 1424);
$t20 = !__ltu64($l15, $t19);
if ($t20) { break 1; }
$t21 = __loadI32($l1 + 1416);
$t22 = __loadI32((($t21 + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l17 = $t22;
} while (false);
$t23 = __loadI64($l1 + 264);
$t24 = !__ltu64($l17, $t23);
if ($t24) { break 3; }
$t25 = __loadI32($l1 + 256);
$l14 = ($t25 + (__mul32($l17, 3128))) & 0xFFFFFFFF;
$t26 = __loadI328U($l14 + 3035);
$l17 = $t26;
$t27 = ($l17 === 20);
if ($t27) { break 10; }
$t28 = __loadI328U($l14 + 3036);
$t29 = (($t28 & 6) === 2);
if ($t29) { break 10; }
$t30 = ($l17 !== 13);
if ($t30) { break 9; }
do {
$t31 = (($l10 & 1) === 0);
if ($t31) { break 1; }
$l13 = __add64($l13, 1);
$t32 = ($l13 === 0);
if ($t32) { break 5; }
} while (false);
$l13 = __add64($l13, 1);
$t33 = ($l13 === 0);
if ($t33) { break 5; }
$l10 = 0;
break 10;
} while (false);
do {
$t34 = (($l10 & 1) === 0);
if ($t34) { break 1; }
$l13 = __add64($l13, 1);
$t35 = ($l13 === 0);
if ($t35) { break 6; }
break 7;
} while (false);
$t36 = (((int)(($l13 === 0))) === 0);
if ($t36) { break 6; }
$l12 = 0;
$l13 = 0;
$l11 = 0;
break 7;
} while (false);
F48::run(1315547396, 24);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1315547396, 76);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1315547396, 115);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1315547396, 124);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1315547396, 134);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F285::run(($l7 + 64) & 0xFFFFFFFF, 32, $l13, 2631094793);
$t37 = __loadI32($l7 + 64);
$l12 = $t37;
$t38 = __loadI64($l7 + 72);
$l11 = $t38;
} while (false);
__storeI64($l7 + 368, $l11);
__storeI64($l7 + 360, 0);
__storeI32($l7 + 356, 0);
__storeI32($l7 + 352, $l12);
__storeI64($l7 + 328, 0);
__storeI64($l7 + 336, 0);
__storeI64($l7 + 344, 0);
__storeI64($l7 + 304, 0);
__storeI64($l7 + 312, 0);
__storeI64($l7 + 320, 0);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t39 = ($l3 === 0);
if ($t39) { break 1; }
do {
$t40 = __loadI32($l2);
$l12 = $t40;
$t41 = (__s32($l12) > __s32(4294967294));
if ($t41) { break 1; }
F133::run(($l7 + 304) & 0xFFFFFFFF, $l12);
break 7;
} while (false);
$t42 = __loadI64($l1 + 1624);
$l11 = $l12;
$t43 = !__ltu64($l11, $t42);
if ($t43) { break 2; }
do {
do {
$t44 = __loadI32($l1 + 1616);
$t45 = __loadI328U((((($t44 + (__mul32($l12, 28))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t46 = ($t45 + 4294967295) & 0xFFFFFFFF;
if ($t46 === 0) { break 2; } elseif ($t46 === 1) { break 1; } else { break 8; }
} while (false);
F133::run(($l7 + 304) & 0xFFFFFFFF, $l12);
break 7;
} while (false);
F814::run(($l7 + 40) & 0xFFFFFFFF, $l8, $l12);
$t47 = __loadI64($l7 + 56);
$l15 = $t47;
__storeI64($l7 + 296, $l15);
$t48 = __loadI64($l7 + 48);
__storeI64($l7 + 288, $t48);
$t49 = __loadI64($l7 + 40);
__storeI64($l7 + 280, $t49);
$t50 = F1312::run(($l7 + 280) & 0xFFFFFFFF);
$l14 = $t50;
do {
$t51 = ($l15 < 1);
if ($t51) { break 1; }
F64::run(($l7 + 280) & 0xFFFFFFFF);
} while (false);
$t52 = $l14 & 1;
if ($t52) { break 6; }
$l14 = 0;
do {
$t53 = __loadI64($l1 + 1424);
$t54 = !__ltu64($l11, $t53);
if ($t54) { break 1; }
$t55 = __loadI32($l1 + 1416);
$t56 = __loadI32((($t55 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t56;
} while (false);
$t57 = __loadI64($l1 + 264);
$t58 = !__ltu64($l14, $t57);
if ($t58) { break 3; }
$t59 = __loadI32($l1 + 256);
$l14 = ($t59 + (__mul32($l14, 3128))) & 0xFFFFFFFF;
$t60 = __loadI328U($l14 + 3035);
$l10 = $t60;
$t61 = ($l10 === 20);
if ($t61) { break 6; }
$t62 = __loadI328U($l14 + 3036);
$t63 = (($t62 & 6) === 2);
if ($t63) { break 6; }
$t64 = ($l10 !== 13);
if ($t64) { break 4; }
do {
$t65 = __loadI64($l7 + 312);
$l11 = $t65;
$t66 = ($l11 === 0);
if ($t66) { break 1; }
$t67 = __loadI32($l7 + 304);
$l10 = $t67;
F1985::run(($l7 + 24) & 0xFFFFFFFF, $l1, $l10, $l11);
do {
$t68 = __loadI64($l7 + 32);
$l15 = $t68;
$t69 = __loadI64($l7 + 24);
$l16 = $t69;
$t70 = !__ltu64($l16, $l15);
if ($t70) { break 1; }
$t71 = __ltu64($l11, $l15);
if ($t71) { break 7; }
$t72 = __loadI64($l7 + 360);
$l11 = $t72;
F1981::run(($l7 + 256) & 0xFFFFFFFF, $l1, ($l10 + (((($l16 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, __sub64($l15, $l16), $l11, (__ltu64($l11, $l13)) ? (__sub64($l13, $l11)) : 1, ($l7 + 328) & 0xFFFFFFFF, $l5, $l6);
do {
$t73 = __loadI64($l7 + 264);
$t74 = ($t73 === 0);
if ($t74) { break 1; }
__storeI32($l7 + 152, 4294967295);
$t75 = __loadI64($l7 + 256);
__storeI64($l7 + 128, $t75);
$t76 = __loadI64($l7 + 264);
__storeI64($l7 + 136, $t76);
$t77 = __loadI64($l7 + 272);
__storeI64($l7 + 144, $t77);
__storeI328($l7 + 156, $l9);
F1779::run(($l7 + 352) & 0xFFFFFFFF, ($l7 + 128) & 0xFFFFFFFF);
break 2;
} while (false);
$t78 = __loadI64($l7 + 272);
$t79 = ($t78 === 0);
if ($t79) { break 1; }
$t80 = __loadI6432U($l7 + 256);
F85::run($t80);
} while (false);
__storeI64($l7 + 312, 0);
} while (false);
$t81 = __loadI64($l7 + 360);
$l11 = $t81;
F2441::run(($l7 + 232) & 0xFFFFFFFF, $l1, $l12);
$t82 = __loadI32($l7 + 232);
$l10 = $t82;
$t83 = __loadI64($l7 + 240);
$l15 = $t83;
F1981::run(($l7 + 208) & 0xFFFFFFFF, $l1, (($l15 === 0)) ? 1298368 : $l10, $l15, $l11, (__ltu64($l11, $l13)) ? (__sub64($l13, $l11)) : 1, ($l7 + 328) & 0xFFFFFFFF, $l5, $l6);
do {
$t84 = __loadI64($l7 + 248);
$t85 = ($t84 === 0);
if ($t85) { break 1; }
F85::run($l10);
} while (false);
$l10 = 1;
do {
$t86 = $l4 & 1;
if ($t86) { break 1; }
$t87 = __loadI328U($l14 + 3041);
$l10 = (int)(($t87 === 2));
} while (false);
__storeI32($l7 + 152, $l12);
$t88 = __loadI64($l7 + 208);
__storeI64($l7 + 128, $t88);
$t89 = __loadI64($l7 + 216);
__storeI64($l7 + 136, $t89);
$t90 = __loadI64($l7 + 224);
__storeI64($l7 + 144, $t90);
__storeI328($l7 + 156, $l10);
F1779::run(($l7 + 352) & 0xFFFFFFFF, ($l7 + 128) & 0xFFFFFFFF);
break 6;
} while (false);
do {
do {
do {
do {
$t91 = __loadI64($l7 + 312);
$l3 = $t91;
$t92 = ($l3 === 0);
if ($t92) { break 1; }
$t93 = __loadI32($l7 + 304);
$l2 = $t93;
F1985::run(($l7 + 8) & 0xFFFFFFFF, $l1, $l2, $l3);
$t94 = __loadI64($l7 + 16);
$l11 = $t94;
$t95 = __loadI64($l7 + 8);
$l15 = $t95;
$t96 = !__ltu64($l15, $l11);
if ($t96) { break 2; }
$t97 = !__ltu64($l3, $l11);
if ($t97) { break 3; }
F48::run(1315547396, 370);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t98 = __loadI64($l7 + 320);
$t99 = ($t98 === 0);
if ($t99) { break 1; }
$t100 = __loadI6432U($l7 + 304);
F85::run($t100);
} while (false);
$t101 = __loadI64($l7 + 344);
$t102 = ($t101 === 0);
if ($t102) { break 3; }
$t103 = __loadI6432U($l7 + 328);
F85::run($t103);
break 3;
} while (false);
do {
$t104 = __loadI64($l7 + 320);
$t105 = ($t104 === 0);
if ($t105) { break 1; }
F85::run($l2);
} while (false);
$t106 = __loadI64($l7 + 344);
$t107 = ($t106 === 0);
if ($t107) { break 2; }
$t108 = __loadI6432U($l7 + 328);
F85::run($t108);
break 2;
} while (false);
$t109 = __loadI64($l7 + 360);
$l3 = $t109;
F1981::run(($l7 + 184) & 0xFFFFFFFF, $l1, ($l2 + (((($l15 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, __sub64($l11, $l15), $l3, (__ltu64($l3, $l13)) ? (__sub64($l13, $l3)) : 1, ($l7 + 328) & 0xFFFFFFFF, $l5, $l6);
do {
$t110 = __loadI64($l7 + 320);
$t111 = ($t110 === 0);
if ($t111) { break 1; }
F85::run($l2);
} while (false);
do {
$t112 = __loadI64($l7 + 344);
$t113 = ($t112 === 0);
if ($t113) { break 1; }
$t114 = __loadI6432U($l7 + 328);
F85::run($t114);
} while (false);
do {
$t115 = __loadI64($l7 + 192);
$t116 = ($t115 === 0);
if ($t116) { break 1; }
__storeI32($l7 + 152, 4294967295);
$t117 = __loadI64($l7 + 184);
__storeI64($l7 + 128, $t117);
$t118 = __loadI64($l7 + 192);
__storeI64($l7 + 136, $t118);
$t119 = __loadI64($l7 + 200);
__storeI64($l7 + 144, $t119);
__storeI328($l7 + 156, $l9);
F1779::run(($l7 + 352) & 0xFFFFFFFF, ($l7 + 128) & 0xFFFFFFFF);
break 2;
} while (false);
$t120 = __loadI64($l7 + 200);
$t121 = ($t120 === 0);
if ($t121) { break 1; }
$t122 = __loadI6432U($l7 + 184);
F85::run($t122);
} while (false);
$t123 = __loadI64($l7 + 368);
__storeI64($l0 + 16, $t123);
$t124 = __loadI64($l7 + 360);
__storeI64($l0 + 8, $t124);
$t125 = __loadI64($l7 + 352);
__storeI64($l0, $t125);
$__bloodpdfEngineG0 = ($l7 + 400) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1315547396, 165);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1315547396, 214);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F133::run(($l7 + 304) & 0xFFFFFFFF, $l12);
break 2;
} while (false);
F48::run(1315547396, 274);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = __add64($l3, -1);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l10 = 1;
} while (false);
$l11 = __add64($l11, -1);
$l12 = ($l12 + 4) & 0xFFFFFFFF;
continue 1;
}
}
}
