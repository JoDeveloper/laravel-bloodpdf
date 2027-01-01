<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1311 {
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
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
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
do {
$t0 = !__ltu64($l3, $l4);
if ($t0) { break 1; }
$l8 = __sub64($l4, $l3);
$t1 = __ltu64(255, $l8);
if ($t1) { break 1; }
F1493::run(($l5 + 152) & 0xFFFFFFFF, $l1, $l2, $l3, $l4);
do {
do {
$t2 = __loadI328U($l5 + 152);
$t3 = ($t2 !== 1);
if ($t3) { break 1; }
$t4 = __loadI64($l5 + 160);
$l7 = $t4;
break 2;
} while (false);
$t5 = __loadI32($l5 + 176);
$l9 = $t5;
$t6 = __loadI64($l5 + 168);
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
__storeI64($l5 + 96, $l4);
$t12 = __loadI64($l2 + 8);
__storeI64($l5 + 88, $t12);
$t13 = __loadI64($l2);
__storeI64($l5 + 80, $t13);
do {
$t14 = ($l4 > 0);
if ($t14) { break 1; }
$t15 = ($l4 !== -5764607523034234880);
if ($t15) { break 3; }
} while (false);
F73::run(($l5 + 80) & 0xFFFFFFFF);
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
$t19 = (__s32($t18) <= __s32(4294967231));
if ($t19) { break 3; }
do {
$t20 = ($l4 === $l6);
if ($t20) { break 1; }
$t21 = __loadI328S((($l13 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t22 = (__s32($t21) <= __s32(4294967231));
if ($t22) { break 5; }
} while (false);
F645::run(($l5 + 24) & 0xFFFFFFFF, $l12, $l8, 2488860541);
$t23 = __loadI64($l5 + 40);
__storeI64($l5 + 96, $t23);
$t24 = __loadI64($l5 + 32);
__storeI64($l5 + 88, $t24);
$t25 = __loadI64($l5 + 24);
__storeI64($l5 + 80, $t25);
} while (false);
$t26 = __loadI64($l5 + 96);
$l4 = $t26;
F1494::run(($l5 + 128) & 0xFFFFFFFF, $l1, ($l5 + 80) & 0xFFFFFFFF, 1, 1, 0);
do {
$t27 = ($l4 < 1);
if ($t27) { break 1; }
F64::run(($l5 + 80) & 0xFFFFFFFF);
} while (false);
do {
$t28 = __loadI64($l5 + 136);
$l4 = $t28;
$t29 = __ltu64($l4, 256);
if ($t29) { break 1; }
do {
$t30 = __loadI64($l5 + 144);
$t31 = (((int)(($t30 === 0))) === 0);
if ($t31) { break 1; }
$l6 = 0;
$l7 = 0;
break 9;
} while (false);
$t32 = __loadI6432U($l5 + 128);
F85::run($t32);
$l7 = 0;
$l6 = 0;
break 8;
} while (false);
$t33 = __loadI32($l5 + 128);
F1313::run(($l5 + 104) & 0xFFFFFFFF, $l1, (($l4 === 0)) ? 1298624 : $t33, $l4);
$t34 = __loadF64($l5 + 112);
$l14 = $t34;
$t35 = __loadF64($l5 + 104);
$l15 = $t35;
do {
$t36 = __loadI64($l1 + 1480);
$l6 = $t36;
$t37 = ($l6 !== 0);
if ($t37) { break 1; }
$t38 = F270::run(49152, 4, 2488860541);
$l12 = ($t38 & 0xFFFFFFFF);
do {
$t39 = __loadI64($l1 + 1488);
$t40 = ($t39 === 0);
if ($t40) { break 1; }
$t41 = __loadI6432U($l1 + 1472);
F85::run($t41);
} while (false);
__storeI64($l1 + 1488, 49152);
__storeI64($l1 + 1480, 49152);
__storeI32($l1 + 1476, 0);
__storeI32($l1 + 1472, $l12);
$t42 = F270::run(16384, 4, 2488860541);
$l12 = ($t42 & 0xFFFFFFFF);
do {
$t43 = __loadI64($l1 + 1512);
$t44 = ($t43 === 0);
if ($t44) { break 1; }
$t45 = __loadI6432U($l1 + 1496);
F85::run($t45);
} while (false);
__storeI64($l1 + 1512, 16384);
__storeI64($l1 + 1504, 16384);
__storeI32($l1 + 1500, 0);
__storeI32($l1 + 1496, $l12);
$t46 = F270::run(16384, 4, 2488860541);
$l12 = ($t46 & 0xFFFFFFFF);
do {
$t47 = __loadI64($l1 + 1536);
$t48 = ($t47 === 0);
if ($t48) { break 1; }
$t49 = __loadI6432U($l1 + 1520);
F85::run($t49);
} while (false);
__storeI64($l1 + 1536, 16384);
__storeI64($l1 + 1528, 16384);
__storeI32($l1 + 1524, 0);
__storeI32($l1 + 1520, $l12);
break 6;
} while (false);
$t50 = __loadI64($l1 + 1552);
$l16 = $t50;
do {
$t51 = __loadI64($l1 + 1576);
$l17 = $t51;
$t52 = __ltu64(120000, (__add64($l4, $l17)));
if ($t52) { break 1; }
$t53 = __ltu64((__add64($l16, $l8)), 393217);
if ($t53) { break 6; }
} while (false);
do {
$t54 = ($l16 === 0);
if ($t54) { break 1; }
__storeI64($l1 + 1552, 0);
} while (false);
do {
$t55 = ($l17 === 0);
if ($t55) { break 1; }
__storeI64($l1 + 1576, 0);
} while (false);
$t56 = __loadI64($l1 + 1488);
$l16 = $t56;
$t57 = __loadI32($l1 + 1472);
$l13 = $t57;
$l4 = 0;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t58 = ($l4 === 49152);
if ($t58) { break 6; }
$t59 = !__ltu64($l4, $l6);
if ($t59) { break 5; }
do {
$t60 = ($l16 !== 0);
if ($t60) { break 1; }
__storeI64($l5 + 200, 0);
__storeI64($l5 + 192, $l6);
__storeI32($l5 + 188, 0);
__storeI32($l5 + 184, $l13);
F530::run(($l5 + 184) & 0xFFFFFFFF, $l6, $l6, 2488860541);
$t61 = __loadI32($l5 + 184);
$l13 = $t61;
$t62 = __loadI64($l5 + 192);
$l6 = $t62;
$t63 = __loadI64($l5 + 200);
$l16 = $t63;
__storeI64($l1 + 1488, $l16);
__storeI64($l1 + 1480, $l6);
__storeI32($l1 + 1476, 0);
__storeI32($l1 + 1472, $l13);
} while (false);
__storeI32((($l13 + $l12) & 0xFFFFFFFF), 0);
$l4 = __add64($l4, 3);
$l12 = ($l12 + 12) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(1244430270, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1244430270, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1244430270, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1244430270, 128);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = (int)(($l10 < -6917529027641081856));
$l4 = ($l12) ? ((__shru64($l10, 56)) & 31) : $l11;
$l6 = __sub64($l4, $l3);
$l6 = (__ltu64($l4, $l6)) ? 0 : $l6;
$l13 = ($l1 + 1544) & 0xFFFFFFFF;
$t64 = __loadI32($l2);
$l12 = ((($l12) ? $l2 : $t64) + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t65 = __loadI32($l1 + 1552);
$l18 = $t65;
$l4 = $l8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t66 = ($l4 === 0);
if ($t66) { break 2; }
$t67 = ($l6 === 0);
if ($t67) { break 5; }
$t68 = __loadI328U($l12);
$l2 = $t68;
$t69 = F74::run($l13, 1, 2488860541);
__storeI328($t69, $l2);
$l4 = __add64($l4, -1);
$l6 = __add64($l6, -1);
$l12 = ($l12 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l13 = ($l1 + 1568) & 0xFFFFFFFF;
$t70 = __loadI64($l1 + 1576);
$l3 = $t70;
$t71 = __loadI64($l5 + 136);
$l16 = $t71;
$l4 = $l16;
$t72 = __loadI32($l5 + 128);
$l19 = $t72;
$l12 = $l19;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t73 = ($l4 === 0);
if ($t73) { break 2; }
$t74 = __loadI32($l12 + 24);
__storeI32($l5 + 72, $t74);
$t75 = __loadI64($l12 + 16);
__storeI64($l5 + 64, $t75);
$t76 = __loadI64($l12 + 8);
__storeI64($l5 + 56, $t76);
$t77 = __loadI64($l12);
__storeI64($l5 + 48, $t77);
$t78 = F74::run($l13, 28, 2488860541);
$l2 = $t78;
$t79 = __loadI32($l5 + 72);
__storeI32($l2 + 24, $t79);
$t80 = __loadI64($l5 + 64);
__storeI64($l2 + 16, $t80);
$t81 = __loadI64($l5 + 56);
__storeI64($l2 + 8, $t81);
$t82 = __loadI64($l5 + 48);
__storeI64($l2, $t82);
$l4 = __add64($l4, -1);
$l12 = ($l12 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F20::run($l5, $l7, 0, 3, 0);
$t83 = __loadI64($l5 + 8);
$t84 = (((int)(($t83 === 0))) === 0);
if ($t84) { break 4; }
$t85 = __loadI64($l5);
$l4 = $t85;
$t86 = __loadI64($l1 + 1480);
$l6 = $t86;
$t87 = !__ltu64($l4, $l6);
if ($t87) { break 5; }
$t88 = __loadI32($l1 + 1472);
$l12 = $t88;
do {
$t89 = __loadI64($l1 + 1488);
$t90 = ($t89 !== 0);
if ($t90) { break 1; }
__storeI64($l5 + 200, 0);
__storeI64($l5 + 192, $l6);
__storeI32($l5 + 188, 0);
__storeI32($l5 + 184, $l12);
F530::run(($l5 + 184) & 0xFFFFFFFF, $l6, $l6, 2488860541);
$t91 = __loadI32($l5 + 184);
$l12 = $t91;
$t92 = __loadI64($l5 + 192);
$l6 = $t92;
$t93 = __loadI64($l5 + 200);
__storeI64($l1 + 1488, $t93);
__storeI64($l1 + 1480, $l6);
__storeI32($l1 + 1476, 0);
__storeI32($l1 + 1472, $l12);
} while (false);
__storeI32((($l12 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l9);
$l10 = __add64($l4, 1);
$t94 = !__ltu64($l10, $l6);
if ($t94) { break 6; }
__storeI32((($l12 + (((($l10 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), (($l18 << (8 & 31)) & 0xFFFFFFFF) | (($l8 & 0xFFFFFFFF)));
$l4 = __add64($l4, 2);
do {
$t95 = __loadI64($l5 + 144);
$t96 = ($t95 === 0);
if ($t96) { break 1; }
F85::run($l19);
} while (false);
$t97 = !__ltu64($l4, $l6);
if ($t97) { break 7; }
__storeI32((($l12 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), ((($l16 & 0xFFFFFFFF)) & 255) | (((($l3 & 0xFFFFFFFF)) << (8 & 31)) & 0xFFFFFFFF));
$t98 = __loadI64($l1 + 1504);
$l4 = $t98;
$t99 = !__ltu64($l7, $l4);
if ($t99) { break 8; }
$l20 = __f32($l15);
$t100 = __loadI32($l1 + 1496);
$l12 = $t100;
do {
$t101 = __loadI64($l1 + 1512);
$t102 = ($t101 !== 0);
if ($t102) { break 1; }
__storeI64($l5 + 200, 0);
__storeI64($l5 + 192, $l4);
__storeI32($l5 + 188, 0);
__storeI32($l5 + 184, $l12);
F1308::run(($l5 + 184) & 0xFFFFFFFF, $l4, $l4, 2488860541);
$t103 = __loadI32($l5 + 184);
$l12 = $t103;
$t104 = __loadI64($l5 + 192);
$l4 = $t104;
$t105 = __loadI64($l5 + 200);
__storeI64($l1 + 1512, $t105);
__storeI64($l1 + 1504, $l4);
__storeI32($l1 + 1500, 0);
__storeI32($l1 + 1496, $l12);
} while (false);
$l2 = ($l7 & 0xFFFFFFFF);
__storeF32((($l12 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l20);
$t106 = __loadI64($l1 + 1528);
$l4 = $t106;
$t107 = !__ltu64($l7, $l4);
if ($t107) { break 9; }
$l20 = __f32($l14);
$t108 = __loadI32($l1 + 1520);
$l12 = $t108;
do {
$t109 = __loadI64($l1 + 1536);
$t110 = ($t109 !== 0);
if ($t110) { break 1; }
__storeI64($l5 + 200, 0);
__storeI64($l5 + 192, $l4);
__storeI32($l5 + 188, 0);
__storeI32($l5 + 184, $l12);
F1308::run(($l5 + 184) & 0xFFFFFFFF, $l4, $l4, 2488860541);
$t111 = __loadI32($l5 + 184);
$l12 = $t111;
$t112 = __loadI64($l5 + 192);
$l4 = $t112;
$t113 = __loadI64($l5 + 200);
__storeI64($l1 + 1536, $t113);
__storeI64($l1 + 1528, $l4);
__storeI32($l1 + 1524, 0);
__storeI32($l1 + 1520, $l12);
} while (false);
__storeF32((($l12 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l20);
} while (false);
$l6 = 1;
} while (false);
__storeI64($l0, $l6);
__storeI64($l0 + 8, $l7);
$__bloodpdfEngineG0 = ($l5 + 208) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1244430270, 149);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1244430270, 169);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1244430270, 173);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1244430270, 179);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1244430270, 194);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1244430270, 210);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1244430270, 217);
throw new \RuntimeException('wasm trap: unreachable');
}
}
