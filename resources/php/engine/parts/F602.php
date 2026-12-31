<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F602 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l1 = ($__bloodpdfEngineG0 - 416) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
__storeI328($l0 + 96, 0);
$l2 = 0;
$l3 = 0;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l3 === 14);
if ($t0) { break 2; }
$t1 = __loadI64($l0 + 8);
$l4 = $t1;
$t2 = !__ltu64($l3, $l4);
if ($t2) { break 3; }
$t3 = __loadI32($l0);
$l5 = $t3;
do {
$t4 = __loadI64($l0 + 16);
$t5 = ($t4 !== 0);
if ($t5) { break 1; }
__storeI64($l1 + 368, 0);
__storeI64($l1 + 384, 0);
__storeI64($l1 + 376, $l4);
__storeI32($l1 + 368, $l5);
F1143::run(($l1 + 368) & 0xFFFFFFFF, $l4, $l4, 651248161);
$t6 = __loadI32($l1 + 368);
$l5 = $t6;
__storeI32($l0, $l5);
$t7 = __loadI64($l1 + 376);
__storeI64($l0 + 8, $t7);
$t8 = __loadI64($l1 + 384);
__storeI64($l0 + 16, $t8);
} while (false);
__storeI328((($l5 + $l2) & 0xFFFFFFFF), 0);
$l3 = __add64($l3, 1);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t9 = __loadI32($l0 + 72);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$t11 = __loadI64($l0 + 80);
$t12 = ($t11 === 0);
if ($t12) { break 1; }
__storeI64($l0 + 80, 0);
} while (false);
$l6 = ($l0 + 24) & 0xFFFFFFFF;
$t13 = __loadI32($l0 + 24);
$l7 = ($t13 + 4294967293) & 0xFFFFFFFF;
$t14 = __loadI64($l0 + 32);
$l8 = $t14;
$l5 = __mul32((($l8 & 0xFFFFFFFF)), 1384);
$l4 = $l8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = $l5;
do {
$l3 = $l4;
$t15 = (((int)(($l3 === 0))) === 0);
if ($t15) { break 1; }
$l9 = 0;
break 3;
} while (false);
$l5 = ($l2 + 4294965912) & 0xFFFFFFFF;
$l4 = __add64($l3, -1);
$t16 = __loadI328U((($l7 + $l2) & 0xFFFFFFFF));
$t17 = $t16;
if ($t17) { continue 1; }
break;
}
$l9 = __add64($l4, 1);
} while (false);
do {
$t18 = !__ltu64($l9, $l8);
if ($t18) { break 1; }
do {
$t19 = __loadI32($l6);
$l5 = $t19;
$t20 = ($l5 === 0);
if ($t20) { break 1; }
$t21 = __loadI64($l6 + 8);
$l4 = $t21;
$t22 = !__ltu64($l9, $l4);
if ($t22) { break 1; }
do {
do {
$t23 = __loadI64($l6 + 16);
$t24 = ($t23 === 0);
if ($t24) { break 1; }
$l2 = ($l5 + $l2) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t25 = ($l3 === $l4);
if ($t25) { break 3; }
$l4 = __add64($l4, -1);
F1144::run($l2);
$l2 = ($l2 + 1384) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t26 = ($l9 !== 0);
if ($t26) { break 1; }
__storeI64($l6 + 16, 0);
__storeI64($l6 + 8, 0);
__storeI64($l6, 0);
break 3;
} while (false);
__storeI64($l1 + 392, 0);
__storeI64($l1 + 408, 0);
__storeI64($l1 + 400, $l9);
__storeI32($l1 + 392, $l5);
F237::run(($l1 + 392) & 0xFFFFFFFF, $l9, $l9, 1420533761);
$t27 = __loadI32($l1 + 392);
__storeI32($l6, $t27);
$t28 = __loadI64($l1 + 400);
__storeI64($l6 + 8, $t28);
$t29 = __loadI64($l1 + 408);
__storeI64($l6 + 16, $t29);
break 2;
} while (false);
__storeI64($l0 + 32, $l9);
} while (false);
$t30 = __loadI32($l0 + 48);
$l2 = $t30;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t31 = __loadI64($l0 + 56);
$l3 = $t31;
$t32 = ($l3 === 0);
if ($t32) { break 2; }
$t33 = __loadI64((((($l2 + (__mul32((($l3 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF) + 4294967240) & 0xFFFFFFFF));
$t34 = __ltu64($t33, $l9);
if ($t34) { break 2; }
$l3 = __add64($l3, -1);
$t35 = __loadI64($l0 + 56);
$l4 = $t35;
$t36 = __loadI32($l0 + 48);
$t37 = ($t36 === 0);
if ($t37) { continue 1; }
$t38 = !__ltu64($l3, $l4);
if ($t38) { continue 1; }
__storeI64($l0 + 56, $l3);
continue 1;
}
} while (false);
$t39 = __loadI64($l0 + 32);
$l8 = $t39;
} while (false);
$l10 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = $l10;
$t40 = ($l3 === $l8);
if ($t40) { break 2; }
$t41 = __loadI64($l0 + 32);
$l4 = $t41;
$t42 = !__ltu64($l3, $l4);
if ($t42) { break 4; }
$t43 = __loadI32($l0 + 24);
$l2 = $t43;
do {
$t44 = __loadI64($l0 + 40);
$t45 = ($t44 !== 0);
if ($t45) { break 1; }
__storeI64($l1 + 344, 0);
__storeI64($l1 + 360, 0);
__storeI64($l1 + 352, $l4);
__storeI32($l1 + 344, $l2);
F237::run(($l1 + 344) & 0xFFFFFFFF, $l4, $l4, 651248161);
$t46 = __loadI32($l1 + 344);
$l2 = $t46;
__storeI32($l6, $l2);
$t47 = __loadI64($l1 + 352);
__storeI64($l6 + 8, $t47);
$t48 = __loadI64($l1 + 360);
__storeI64($l6 + 16, $t48);
} while (false);
$l10 = __add64($l3, 1);
$l7 = __mul32((($l3 & 0xFFFFFFFF)), 1384);
__storeI328((($l2 + $l7) & 0xFFFFFFFF) + 1376, 0);
$l5 = ($l2 + $l7) & 0xFFFFFFFF;
__storeI328($l5 + 1377, 0);
do {
$t49 = __loadI328U($l5 + 1382);
$t50 = $t49;
if ($t50) { break 1; }
$t51 = __loadI64($l5 + 960);
$t52 = __ltu64($t51, 2);
if ($t52) { continue 2; }
} while (false);
__fill($__bloodpdfEngineM, ($l1 + 72) & 0xFFFFFFFF, 0, 128);
F584::run(($l1 + 72) & 0xFFFFFFFF, 0, 0);
$t53 = __loadI64($l0 + 32);
$l4 = $t53;
$t54 = !__ltu64($l3, $l4);
if ($t54) { break 5; }
do {
$t55 = __loadI64($l0 + 40);
$t56 = ($t55 !== 0);
if ($t56) { break 1; }
__storeI64($l1 + 320, 0);
__storeI64($l1 + 336, 0);
__storeI64($l1 + 328, $l4);
__storeI32($l1 + 320, $l2);
F237::run(($l1 + 320) & 0xFFFFFFFF, $l4, $l4, 651248161);
$t57 = __loadI32($l1 + 320);
$l2 = $t57;
__storeI32($l6, $l2);
$t58 = __loadI64($l1 + 328);
__storeI64($l6 + 8, $t58);
$t59 = __loadI64($l1 + 336);
__storeI64($l6 + 16, $t59);
} while (false);
$l2 = ((($l2 + $l7) & 0xFFFFFFFF) + 712) & 0xFFFFFFFF;
F451::run($l2);
__copy($__bloodpdfEngineM, $l2, ($l1 + 72) & 0xFFFFFFFF, 128);
F68::run(($l1 + 56) & 0xFFFFFFFF, 0, 0, 0, 2, 651248161);
$t60 = __loadI64($l1 + 64);
$l3 = $t60;
$t61 = __loadI32($l1 + 56);
$l2 = $t61;
__storeI3216($l2, 0);
do {
$t62 = __loadI32($l6);
$l5 = ($t62 + $l7) & 0xFFFFFFFF;
$t63 = __loadI64($l5 + 968);
$t64 = ($t63 === 0);
if ($t64) { break 1; }
$t65 = __loadI6432U($l5 + 952);
F70::run($t65);
} while (false);
__storeI64($l5 + 968, $l3);
__storeI64($l5 + 960, 1);
__storeI32($l5 + 956, 0);
__storeI32($l5 + 952, $l2);
F68::run(($l1 + 40) & 0xFFFFFFFF, 0, 0, 0, 2, 651248161);
$t66 = __loadI64($l1 + 48);
$l3 = $t66;
$t67 = __loadI32($l1 + 40);
$l2 = $t67;
__storeI3216($l2, 65535);
do {
$t68 = __loadI64($l5 + 992);
$t69 = ($t68 === 0);
if ($t69) { break 1; }
$t70 = __loadI6432U($l5 + 976);
F70::run($t70);
} while (false);
__storeI328($l5 + 1374, 0);
__storeI64($l5 + 992, $l3);
__storeI64($l5 + 984, 1);
__storeI32($l5 + 980, 0);
__storeI32($l5 + 976, $l2);
F68::run(($l1 + 24) & 0xFFFFFFFF, 0, 0, 0, 4, 651248161);
$t71 = __loadI64($l1 + 32);
$l3 = $t71;
$t72 = __loadI32($l1 + 24);
$l2 = $t72;
__storeI32($l2, 0);
do {
$t73 = __loadI64($l5 + 1016);
$t74 = ($t73 === 0);
if ($t74) { break 1; }
$t75 = __loadI6432U($l5 + 1000);
F70::run($t75);
} while (false);
__storeI64($l5 + 1016, $l3);
__storeI64($l5 + 1008, 1);
__storeI32($l5 + 1004, 0);
__storeI32($l5 + 1000, $l2);
$l2 = ($l5 + 1024) & 0xFFFFFFFF;
do {
$t76 = __loadI64($l5 + 1040);
$t77 = ($t76 === 0);
if ($t77) { break 1; }
$t78 = __loadI6432U($l2);
F70::run($t78);
} while (false);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
$l2 = ($l5 + 1048) & 0xFFFFFFFF;
do {
$t79 = __loadI64($l5 + 1064);
$t80 = ($t79 === 0);
if ($t80) { break 1; }
$t81 = __loadI6432U($l2);
F70::run($t81);
} while (false);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
$l2 = ($l5 + 1072) & 0xFFFFFFFF;
do {
$t82 = __loadI64($l5 + 1088);
$t83 = ($t82 === 0);
if ($t83) { break 1; }
$t84 = __loadI6432U($l2);
F70::run($t84);
} while (false);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
$l2 = ($l5 + 1096) & 0xFFFFFFFF;
do {
$t85 = __loadI64($l5 + 1112);
$t86 = ($t85 === 0);
if ($t86) { break 1; }
$t87 = __loadI6432U($l2);
F70::run($t87);
} while (false);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
$t88 = __loadI32($l5 + 1120);
$t89 = __loadI64($l5 + 1128);
$t90 = __loadI64($l5 + 1136);
F69::run($t88, $t89, $t90);
__storeI64($l5 + 1136, 0);
__storeI64($l5 + 1128, 0);
__storeI64($l5 + 1120, 0);
F68::run(($l1 + 8) & 0xFFFFFFFF, 0, 0, 0, 1, 651248161);
$t91 = __loadI64($l1 + 16);
$l3 = $t91;
$t92 = __loadI32($l1 + 8);
$l11 = $t92;
__storeI328($l11, 0);
do {
$t93 = __loadI64($l5 + 1160);
$t94 = ($t93 === 0);
if ($t94) { break 1; }
$t95 = __loadI6432U($l5 + 1144);
F70::run($t95);
} while (false);
__storeI64($l5 + 1160, $l3);
__storeI64($l5 + 1152, 1);
$l2 = 0;
__storeI32($l5 + 1148, 0);
__storeI32($l5 + 1144, $l11);
$l3 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t96 = ($l3 === 128);
if ($t96) { break 2; }
$t97 = __loadI32($l0 + 24);
$l5 = $t97;
do {
$t98 = __loadI64($l0 + 40);
$t99 = ($t98 !== 0);
if ($t99) { break 1; }
__storeI64($l1 + 296, 0);
__storeI64($l1 + 312, 0);
__storeI32($l1 + 296, $l5);
$t100 = __loadI64($l0 + 32);
$l4 = $t100;
__storeI64($l1 + 304, $l4);
F237::run(($l1 + 296) & 0xFFFFFFFF, $l4, $l4, 651248161);
$t101 = __loadI32($l1 + 296);
$l5 = $t101;
__storeI32($l0 + 24, $l5);
$t102 = __loadI64($l1 + 304);
__storeI64($l0 + 32, $t102);
$t103 = __loadI64($l1 + 312);
__storeI64($l0 + 40, $t103);
} while (false);
$l5 = ($l5 + $l7) & 0xFFFFFFFF;
$t104 = __loadI64($l5 + 1176);
$l4 = $t104;
$t105 = !__ltu64($l3, $l4);
if ($t105) { break 8; }
$t106 = __loadI32($l5 + 1168);
$l11 = $t106;
do {
$t107 = __loadI64($l5 + 1184);
$t108 = ($t107 !== 0);
if ($t108) { break 1; }
__storeI64($l1 + 272, 0);
__storeI64($l1 + 288, 0);
__storeI64($l1 + 280, $l4);
__storeI32($l1 + 272, $l11);
F1145::run(($l1 + 272) & 0xFFFFFFFF, $l4, $l4, 651248161);
$t109 = __loadI32($l1 + 272);
$l11 = $t109;
__storeI32($l5 + 1168, $l11);
$t110 = __loadI64($l1 + 280);
__storeI64($l5 + 1176, $t110);
$t111 = __loadI64($l1 + 288);
__storeI64($l5 + 1184, $t111);
} while (false);
__storeI3216((($l11 + $l2) & 0xFFFFFFFF), 0);
$l3 = __add64($l3, 1);
$l2 = ($l2 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t112 = __loadI32($l6);
$t113 = __loadI64((($t112 + $l7) & 0xFFFFFFFF) + 1200);
$l4 = $t113;
$l3 = 0;
$l2 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t114 = ($l4 === $l3);
if ($t114) { break 2; }
$t115 = __loadI32($l0 + 24);
$l5 = $t115;
do {
$t116 = __loadI64($l0 + 40);
$t117 = ($t116 !== 0);
if ($t117) { break 1; }
__storeI64($l1 + 248, 0);
__storeI64($l1 + 264, 0);
__storeI32($l1 + 248, $l5);
$t118 = __loadI64($l0 + 32);
$l9 = $t118;
__storeI64($l1 + 256, $l9);
F237::run(($l1 + 248) & 0xFFFFFFFF, $l9, $l9, 651248161);
$t119 = __loadI32($l1 + 248);
$l5 = $t119;
__storeI32($l0 + 24, $l5);
$t120 = __loadI64($l1 + 256);
__storeI64($l0 + 32, $t120);
$t121 = __loadI64($l1 + 264);
__storeI64($l0 + 40, $t121);
} while (false);
$l5 = ($l5 + $l7) & 0xFFFFFFFF;
$t122 = __loadI64($l5 + 1200);
$l9 = $t122;
$t123 = !__ltu64($l3, $l9);
if ($t123) { break 9; }
$t124 = __loadI32($l5 + 1192);
$l11 = $t124;
do {
$t125 = __loadI64($l5 + 1208);
$t126 = ($t125 !== 0);
if ($t126) { break 1; }
__storeI64($l1 + 224, 0);
__storeI64($l1 + 240, 0);
__storeI64($l1 + 232, $l9);
__storeI32($l1 + 224, $l11);
F1145::run(($l1 + 224) & 0xFFFFFFFF, $l9, $l9, 651248161);
$t127 = __loadI32($l1 + 224);
$l11 = $t127;
__storeI32($l5 + 1192, $l11);
$t128 = __loadI64($l1 + 232);
__storeI64($l5 + 1200, $t128);
$t129 = __loadI64($l1 + 240);
__storeI64($l5 + 1208, $t129);
} while (false);
__storeI3216((($l11 + $l2) & 0xFFFFFFFF), 0);
$l3 = __add64($l3, 1);
$l2 = ($l2 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t130 = __loadI32($l0 + 24);
$l2 = $t130;
do {
$t131 = __loadI64($l0 + 40);
$t132 = ($t131 !== 0);
if ($t132) { break 1; }
__storeI64($l1 + 200, 0);
__storeI64($l1 + 216, 0);
__storeI32($l1 + 200, $l2);
$t133 = __loadI64($l0 + 32);
$l3 = $t133;
__storeI64($l1 + 208, $l3);
F237::run(($l1 + 200) & 0xFFFFFFFF, $l3, $l3, 651248161);
$t134 = __loadI32($l1 + 200);
$l2 = $t134;
__storeI32($l0 + 24, $l2);
$t135 = __loadI64($l1 + 208);
__storeI64($l0 + 32, $t135);
$t136 = __loadI64($l1 + 216);
__storeI64($l0 + 40, $t136);
} while (false);
__storeI328((($l2 + $l7) & 0xFFFFFFFF) + 1382, 0);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l1 + 416) & 0xFFFFFFFF;
return;
} while (false);
F41::run(325624080, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(325624080, 93);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(325624080, 129);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(325624080, 213);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(325624080, 230);
throw new \RuntimeException('wasm trap: unreachable');
}
}
