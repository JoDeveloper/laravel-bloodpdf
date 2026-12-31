<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1694 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l17 = 0.0;
$l18 = 0;
$l19 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
$l7 = 0;
do {
do {
do {
do {
do {
do {
do {
$t0 = !__ltu64($l3, $l4);
if ($t0) { break 1; }
$l8 = __sub64($l4, $l3);
$t1 = !__ltu64($l8, 256);
if ($t1) { break 1; }
F924::run(($l5 + 168) & 0xFFFFFFFF, $l1, $l2, $l3, $l4);
do {
do {
$t2 = __loadI328U($l5 + 168);
$t3 = ($t2 !== 1);
if ($t3) { break 1; }
$t4 = __loadI64($l5 + 176);
$l7 = $t4;
break 2;
} while (false);
$t5 = __loadI32($l5 + 192);
$l9 = $t5;
$t6 = __loadI64($l5 + 184);
$l7 = $t6;
$t7 = __loadI64($l2 + 16);
$l10 = $t7;
$t8 = __loadI64($l2 + 8);
$l11 = $t8;
do {
do {
do {
do {
do {
do {
do {
do {
$t9 = ($l3 === 0);
if ($t9) { break 1; }
$l6 = (__shru64($l10, 56)) & 31;
break 2;
} while (false);
$l6 = (__shru64($l10, 56)) & 31;
$t10 = ($l4 !== ((($l10 < -6917529027641081856)) ? $l6 : $l11));
if ($t10) { break 1; }
$t11 = __loadI64($l2 + 16);
$l4 = $t11;
__storeI64($l5 + 120, $l4);
$t12 = __loadI64($l2 + 8);
__storeI64($l5 + 112, $t12);
$t13 = __loadI64($l2);
__storeI64($l5 + 104, $t13);
do {
$t14 = ($l4 > 0);
if ($t14) { break 1; }
$t15 = ($l4 !== -5764607523034234880);
if ($t15) { break 3; }
} while (false);
F179::run(($l5 + 104) & 0xFFFFFFFF);
break 2;
} while (false);
$l12 = (int)(($l10 < -6917529027641081856));
$l6 = ($l12) ? $l6 : $l11;
$t16 = __ltu64($l6, $l4);
if ($t16) { break 2; }
$t17 = __loadI32($l2);
$l13 = ($l12) ? $l2 : $t17;
$l12 = ($l13 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t18 = __loadI328S($l12);
$l14 = $t18;
$t19 = (__s32($l14) <= __s32(4294967231));
if ($t19) { break 3; }
do {
$t20 = ($l4 === $l6);
if ($t20) { break 1; }
$t21 = __loadI328S((($l13 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t22 = (__s32($t21) <= __s32(4294967231));
if ($t22) { break 5; }
} while (false);
do {
do {
$t23 = __ltu64(15, $l8);
if ($t23) { break 1; }
do {
do {
$t24 = __ltu64($l8, 8);
if ($t24) { break 1; }
$t25 = __loadI64($l12);
$l4 = $t25;
$l6 = 0;
$t26 = ($l8 === 8);
if ($t26) { break 2; }
$t27 = __loadI64((((($l12 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l6 = __shru64($t27, (__sub64(128, ($l8 << (3 & 63)))));
break 2;
} while (false);
do {
do {
$t28 = __ltu64($l8, 4);
if ($t28) { break 1; }
$l4 = __add64($l8, -4);
$t29 = __loadI6432U((($l12 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t30 = __loadI6432U($l12);
$l4 = ($t29 << (($l4 << (3 & 63)) & 63)) | $t30;
break 2;
} while (false);
do {
$t31 = __ltu64($l8, 2);
if ($t31) { break 1; }
$t32 = __loadI6416U($l12);
$l4 = $t32;
$l6 = 0;
$t33 = ($l8 === 2);
if ($t33) { break 3; }
$t34 = __loadI648U($l12 + 2);
$l4 = ($t34 << (16 & 63)) | $l4;
break 3;
} while (false);
$l4 = $l14 & 255;
} while (false);
$l6 = 0;
} while (false);
$l15 = ($l8 << (56 & 63)) | (PHP_INT_MIN);
$l12 = ((__shru64($l4, 32)) & 0xFFFFFFFF);
$l13 = ($l4 & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t35 = __ltu64(23, $l8);
if ($t35) { break 1; }
$t36 = __loadI64($l12 + 8);
$l6 = $t36;
$t37 = __loadI64($l12);
$l4 = $t37;
$l15 = 0;
do {
$t38 = ($l8 === 16);
if ($t38) { break 1; }
$t39 = __loadI64((((($l12 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l15 = __shru64($t39, (__sub64(192, ($l8 << (3 & 63)))));
} while (false);
$l15 = (($l8 << (56 & 63)) | $l15) | (PHP_INT_MIN);
$l12 = ((__shru64($l4, 32)) & 0xFFFFFFFF);
$l13 = ($l4 & 0xFFFFFFFF);
break 2;
} while (false);
F1216::run(($l5 + 56) & 0xFFFFFFFF, $l12, $l8, 2488860541);
$t40 = __loadI64($l5 + 72);
$l15 = $t40;
$t41 = __loadI64($l5 + 64);
$l6 = $t41;
$t42 = __loadI32($l5 + 60);
$l12 = $t42;
$t43 = __loadI32($l5 + 56);
$l13 = $t43;
} while (false);
__storeI32($l5 + 104, $l13);
__storeI32($l5 + 108, $l12);
__storeI64($l5 + 112, $l6);
__storeI64($l5 + 120, $l15);
} while (false);
$t44 = __loadI64($l5 + 120);
$l4 = $t44;
F925::run(($l5 + 144) & 0xFFFFFFFF, $l1, ($l5 + 104) & 0xFFFFFFFF, 1, 1);
do {
$t45 = ($l4 < 1);
if ($t45) { break 1; }
F61::run(($l5 + 104) & 0xFFFFFFFF);
} while (false);
do {
$t46 = __loadI64($l5 + 152);
$l15 = $t46;
$t47 = __ltu64($l15, 256);
if ($t47) { break 1; }
do {
$t48 = __loadI64($l5 + 160);
$t49 = (((int)(($t48 === 0))) === 0);
if ($t49) { break 1; }
$l6 = 0;
$l7 = 0;
break 9;
} while (false);
$t50 = __loadI6432U($l5 + 144);
F70::run($t50);
$l7 = 0;
$l6 = 0;
break 8;
} while (false);
$t51 = __loadI32($l5 + 144);
$l16 = $t51;
F926::run(($l5 + 128) & 0xFFFFFFFF, $l1, (($l15 === 0)) ? 437376 : $l16, $l15);
$t52 = __loadF64($l5 + 128);
$l17 = $t52;
do {
$t53 = __loadI64($l1 + 1272);
$t54 = ($t53 !== 0);
if ($t54) { break 1; }
$t55 = F721::run(49152, 4, 2488860541);
$l12 = ($t55 & 0xFFFFFFFF);
do {
$t56 = __loadI64($l1 + 1280);
$t57 = ($t56 === 0);
if ($t57) { break 1; }
$t58 = __loadI6432U($l1 + 1264);
F70::run($t58);
} while (false);
__storeI64($l1 + 1280, 49152);
__storeI64($l1 + 1272, 49152);
__storeI32($l1 + 1268, 0);
__storeI32($l1 + 1264, $l12);
$t59 = F721::run(16384, 4, 2488860541);
$l12 = ($t59 & 0xFFFFFFFF);
do {
$t60 = __loadI64($l1 + 1304);
$t61 = ($t60 === 0);
if ($t61) { break 1; }
$t62 = __loadI6432U($l1 + 1288);
F70::run($t62);
} while (false);
__storeI64($l1 + 1304, 16384);
__storeI64($l1 + 1296, 16384);
__storeI32($l1 + 1292, 0);
__storeI32($l1 + 1288, $l12);
break 6;
} while (false);
do {
$t63 = __loadI64($l1 + 1344);
$t64 = __ltu64(120000, (__add64($l15, $t63)));
if ($t64) { break 1; }
$t65 = __loadI64($l1 + 1320);
$t66 = __ltu64((__add64($t65, $l8)), 393217);
if ($t66) { break 6; }
} while (false);
do {
$t67 = __loadI32($l1 + 1312);
$t68 = ($t67 === 0);
if ($t68) { break 1; }
$t69 = __loadI64($l1 + 1320);
$t70 = ($t69 === 0);
if ($t70) { break 1; }
__storeI64($l1 + 1320, 0);
} while (false);
do {
$t71 = __loadI32($l1 + 1336);
$t72 = ($t71 === 0);
if ($t72) { break 1; }
$t73 = __loadI64($l1 + 1344);
$t74 = ($t73 === 0);
if ($t74) { break 1; }
__storeI64($l1 + 1344, 0);
} while (false);
$l4 = 0;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t75 = ($l4 === 49152);
if ($t75) { break 6; }
$t76 = __loadI64($l1 + 1272);
$l6 = $t76;
$t77 = !__ltu64($l4, $l6);
if ($t77) { break 5; }
$t78 = __loadI32($l1 + 1264);
$l13 = $t78;
do {
$t79 = __loadI64($l1 + 1280);
$t80 = ($t79 !== 0);
if ($t80) { break 1; }
__storeI64($l5 + 248, 0);
__storeI64($l5 + 264, 0);
__storeI64($l5 + 256, $l6);
__storeI32($l5 + 248, $l13);
F169::run(($l5 + 248) & 0xFFFFFFFF, $l6, $l6, 2488860541);
$t81 = __loadI32($l5 + 248);
$l13 = $t81;
__storeI32($l1 + 1264, $l13);
$t82 = __loadI64($l5 + 256);
__storeI64($l1 + 1272, $t82);
$t83 = __loadI64($l5 + 264);
__storeI64($l1 + 1280, $t83);
} while (false);
__storeI32((($l13 + $l12) & 0xFFFFFFFF), 0);
$l4 = __add64($l4, 3);
$l12 = ($l12 + 12) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F41::run(1244430270, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1244430270, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1244430270, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1244430270, 122);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = (int)(($l10 < -6917529027641081856));
$l4 = ($l12) ? ((__shru64($l10, 56)) & 31) : $l11;
$l6 = __sub64($l4, $l3);
$l6 = (__ltu64($l4, $l6)) ? 0 : $l6;
$t84 = __loadI32($l2);
$l12 = ((($l12) ? $l2 : $t84) + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t85 = __loadI64($l1 + 1328);
$l10 = $t85;
$l4 = $l8;
$t86 = __loadI64($l1 + 1320);
$l3 = $t86;
$l18 = ($l3 & 0xFFFFFFFF);
$l13 = $l18;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t87 = ($l4 === 0);
if ($t87) { break 2; }
$t88 = ($l6 === 0);
if ($t88) { break 5; }
$t89 = __loadI32($l1 + 1312);
$l2 = $t89;
$t90 = __loadI328U($l12);
$l14 = $t90;
do {
$t91 = __ltu64($l3, $l10);
if ($t91) { break 1; }
F68::run(($l5 + 40) & 0xFFFFFFFF, $l2, $l3, $l10, 1, 2488860541);
$t92 = __loadI32($l5 + 40);
$l2 = $t92;
$t93 = __loadI64($l5 + 48);
$l10 = $t93;
__storeI64($l1 + 1312, 0);
__storeI64($l1 + 1328, $l10);
__storeI32($l1 + 1312, $l2);
} while (false);
$l3 = __add64($l3, 1);
__storeI64($l1 + 1320, $l3);
__storeI328((($l2 + $l13) & 0xFFFFFFFF), $l14);
$l4 = __add64($l4, -1);
$l6 = __add64($l6, -1);
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l13 = ($l13 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t94 = __loadI64($l1 + 1344);
$l6 = $t94;
$l14 = ($l6 & 0xFFFFFFFF);
$l2 = __mul32($l14, 20);
$t95 = __loadI64($l1 + 1352);
$l3 = $t95;
$l12 = 0;
$l4 = $l15;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t96 = ($l4 === 0);
if ($t96) { break 2; }
$l13 = ($l16 + $l12) & 0xFFFFFFFF;
$t97 = __loadI32($l13 + 16);
__storeI32($l5 + 96, $t97);
$t98 = __loadI64($l13 + 8);
__storeI64($l5 + 88, $t98);
$t99 = __loadI64($l13);
__storeI64($l5 + 80, $t99);
$t100 = __loadI32($l1 + 1336);
$l13 = $t100;
do {
$t101 = __ltu64($l6, $l3);
if ($t101) { break 1; }
F68::run(($l5 + 24) & 0xFFFFFFFF, $l13, $l6, $l3, 20, 2488860541);
$t102 = __loadI32($l5 + 24);
$l13 = $t102;
$t103 = __loadI64($l5 + 32);
$l3 = $t103;
__storeI64($l1 + 1336, 0);
__storeI64($l1 + 1352, $l3);
__storeI32($l1 + 1336, $l13);
} while (false);
$l6 = __add64($l6, 1);
__storeI64($l1 + 1344, $l6);
$l13 = ((($l13 + $l2) & 0xFFFFFFFF) + $l12) & 0xFFFFFFFF;
$t104 = __loadI32($l5 + 96);
__storeI32($l13 + 16, $t104);
$t105 = __loadI64($l5 + 88);
__storeI64($l13 + 8, $t105);
$t106 = __loadI64($l5 + 80);
__storeI64($l13, $t106);
$l4 = __add64($l4, -1);
$l12 = ($l12 + 20) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F19::run($l5, $l7, 0, 3, 0);
$t107 = __loadI64($l5 + 8);
$t108 = (((int)(($t107 === 0))) === 0);
if ($t108) { break 4; }
$t109 = __loadI64($l5);
$l4 = $t109;
$t110 = __loadI64($l1 + 1272);
$l6 = $t110;
$t111 = !__ltu64($l4, $l6);
if ($t111) { break 5; }
$t112 = __loadI32($l1 + 1264);
$l12 = $t112;
do {
$t113 = __loadI64($l1 + 1280);
$t114 = ($t113 !== 0);
if ($t114) { break 1; }
__storeI64($l5 + 224, 0);
__storeI64($l5 + 240, 0);
__storeI64($l5 + 232, $l6);
__storeI32($l5 + 224, $l12);
F169::run(($l5 + 224) & 0xFFFFFFFF, $l6, $l6, 2488860541);
$t115 = __loadI32($l5 + 224);
$l12 = $t115;
__storeI32($l1 + 1264, $l12);
$t116 = __loadI64($l5 + 232);
$l6 = $t116;
__storeI64($l1 + 1272, $l6);
$t117 = __loadI64($l5 + 240);
__storeI64($l1 + 1280, $t117);
} while (false);
__storeI32((($l12 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l9);
$l3 = __add64($l4, 1);
$t118 = !__ltu64($l3, $l6);
if ($t118) { break 6; }
$t119 = __loadI32($l1 + 1264);
$l12 = $t119;
__storeI32((($l12 + (((($l3 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), (($l18 << (8 & 31)) & 0xFFFFFFFF) | (($l8 & 0xFFFFFFFF)));
$l4 = __add64($l4, 2);
do {
$t120 = __loadI64($l5 + 160);
$t121 = ($t120 === 0);
if ($t121) { break 1; }
F70::run($l16);
} while (false);
$t122 = !__ltu64($l4, $l6);
if ($t122) { break 7; }
__storeI32((($l12 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), (($l14 << (8 & 31)) & 0xFFFFFFFF) | (($l15 & 0xFFFFFFFF)));
$t123 = __loadI64($l1 + 1296);
$l4 = $t123;
$t124 = !__ltu64($l7, $l4);
if ($t124) { break 8; }
$t125 = __loadI32($l1 + 1288);
$l12 = $t125;
$l19 = __f32($l17);
do {
$t126 = __loadI64($l1 + 1304);
$t127 = ($t126 !== 0);
if ($t127) { break 1; }
__storeI64($l5 + 200, 0);
__storeI64($l5 + 216, 0);
__storeI64($l5 + 208, $l4);
__storeI32($l5 + 200, $l12);
F1305::run(($l5 + 200) & 0xFFFFFFFF, $l4, $l4, 2488860541);
$t128 = __loadI32($l5 + 200);
$l12 = $t128;
__storeI32($l1 + 1288, $l12);
$t129 = __loadI64($l5 + 208);
__storeI64($l1 + 1296, $t129);
$t130 = __loadI64($l5 + 216);
__storeI64($l1 + 1304, $t130);
} while (false);
__storeF32((($l12 + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l19);
} while (false);
$l6 = 1;
} while (false);
__storeI64($l0, $l6);
__storeI64($l0 + 8, $l7);
$__bloodpdfEngineG0 = ($l5 + 272) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1244430270, 143);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1244430270, 163);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1244430270, 167);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1244430270, 173);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1244430270, 188);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1244430270, 204);
throw new \RuntimeException('wasm trap: unreachable');
}
}
