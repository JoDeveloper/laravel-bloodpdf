<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F122 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l4 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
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
do {
do {
do {
$l5 = $l1 & 65535;
$t0 = ($l5 === 65535);
if ($t0) { break 1; }
$t1 = $l5;
if ($t1) { break 2; }
__storeI328($l0 + 1616, 1);
$l6 = 0;
if (($addr = $l0 + 1610) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = ($t2 === 0);
if ($t3) { break 13; }
do {
do {
$t4 = F79::run($l0, 65533);
$l5 = $t4;
$t5 = (($l5 & 65535) === 0);
if ($t5) { break 1; }
F1331::run(($l4 + 80) & 0xFFFFFFFF, $l0, $l5);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t6;
do {
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = __loadI6432U($l4 + 80);
F85::run($t9);
} while (false);
$t10 = ($l7 === 0);
if ($t10) { break 2; }
} while (false);
do {
$t11 = F79::run($l0, 63);
$l5 = $t11;
$t12 = (($l5 & 65535) === 0);
if ($t12) { break 1; }
F1331::run(($l4 + 56) & 0xFFFFFFFF, $l0, $l5);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t13;
do {
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t14 === 0);
if ($t15) { break 1; }
$t16 = __loadI6432U($l4 + 56);
F85::run($t16);
} while (false);
$t17 = ($l7 === 0);
if ($t17) { break 2; }
} while (false);
$l5 = 65535;
$t18 = F79::run($l0, 32);
$l8 = $t18;
$t19 = (($l8 & 65535) === 0);
if ($t19) { break 1; }
F1331::run(($l4 + 32) & 0xFFFFFFFF, $l0, $l8);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t20;
do {
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t22 = ($t21 === 0);
if ($t22) { break 1; }
$t23 = __loadI6432U($l4 + 32);
F85::run($t23);
} while (false);
$l5 = (($l7 === 0)) ? $l8 : 4294967295;
} while (false);
$l8 = 63;
do {
$t24 = ((($l2 + 1) & 0xFFFFFFFF) < 2);
if ($t24) { break 1; }
$t25 = ((($l2 + 4294901762) & 0xFFFFFFFF) < 2);
if ($t25) { break 1; }
$t26 = ($l2 === 65279);
if ($t26) { break 1; }
$l8 = $l2;
} while (false);
$t27 = F1332::run($l0, $l5, $l8, $l3);
$l5 = $t27;
$t28 = (($l5 & 65535) === 0);
if ($t28) { break 13; }
if (($addr = $l0 + 1360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t29;
$t30 = !__ltu64(($l5 & 65535), $l7);
if ($t30) { break 3; }
if (($addr = $l0 + 1352) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t31;
$l10 = $l5 & 65535;
$t32 = __loadI328U((($l9 + $l10) & 0xFFFFFFFF));
$t33 = $t32;
if ($t33) { break 12; }
do {
if (($addr = $l0 + 1368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t35 = ($t34 !== 0);
if ($t35) { break 1; }
__storeI64($l4 + 168, 0);
__storeI64($l4 + 160, $l7);
__storeI32($l4 + 156, 0);
__storeI32($l4 + 152, $l9);
F1333::run(($l4 + 152) & 0xFFFFFFFF, $l7, $l7, 3693084755);
if (($addr = $l4 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t36;
if (($addr = $l4 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t37;
if (($addr = $l4 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1368, $t38);
__storeI64($l0 + 1360, $l7);
__storeI32($l0 + 1356, 0);
__storeI32($l0 + 1352, $l9);
} while (false);
__storeI328((($l9 + $l10) & 0xFFFFFFFF), 1);
$t39 = F74::run(($l0 + 1304) & 0xFFFFFFFF, 8, 3693084755);
$l0 = $t39;
__storeI3216($l0 + 4, $l5);
__storeI32($l0, $l8);
break 12;
} while (false);
$t40 = F1332::run($l0, 65535, $l2, $l3);
$l6 = $t40;
break 7;
} while (false);
$l11 = $l1 & 65535;
do {
if (($addr = $l0 + 1408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t41;
$t42 = ($l7 !== 0);
if ($t42) { break 1; }
if (($addr = $l0 + 772) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l8 = $t43;
$l5 = $l8 & 65535;
$t44 = ($l5 > 4096);
if ($t44) { break 1; }
do {
do {
$t45 = $l5;
if ($t45) { break 1; }
$l5 = 0;
$l7 = 0;
break 2;
} while (false);
$l7 = $l8 & 65535;
$t46 = F267::run($l7, 2, 3693084755);
$l5 = ($t46 & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l0 + 1416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t48 = ($t47 === 0);
if ($t48) { break 1; }
$t49 = __loadI6432U($l0 + 1400);
F85::run($t49);
} while (false);
__storeI64($l0 + 1416, $l7);
__storeI64($l0 + 1408, $l7);
__storeI32($l0 + 1404, 0);
__storeI32($l0 + 1400, $l5);
} while (false);
do {
do {
$t50 = !(($l11 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t50) { break 1; }
if (($addr = $l0 + 1400) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $l1 & 65535;
$t52 = __loadI3216U((($t51 + (($l8 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l6 = $t52;
$t53 = $l6;
if ($t53) { break 2; }
break 6;
} while (false);
$l8 = $l1 & 65535;
F545::run(($l4 + 16) & 0xFFFFFFFF, ($l0 + 792) & 0xFFFFFFFF, $l8);
$l6 = 0;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t54;
$l5 = ((($l7 & 255) === 1)) ? ((((((($l7 >> 16) & 281474976710655)) & 0xFFFFFFFF)) & 4294901760) | 1) : 0;
$t55 = (($l5 & 1) === 0);
if ($t55) { break 5; }
$t56 = ($l5 < 65536);
if ($t56) { break 9; }
$l6 = $l5 >> (16 & 31);
} while (false);
$t57 = (($l3 & 65535) !== 65535);
if ($t57) { break 5; }
if (($addr = $l0 + 1216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t58;
$l7 = $l6;
$t59 = !(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t59) { break 2; }
if (($addr = $l0 + 1208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t60;
$t61 = __loadI32((($l8 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l5 = $t61;
$t62 = ($l5 === $l2);
if ($t62) { break 7; }
$t63 = ($l5 !== 4294967295);
if ($t63) { break 3; }
do {
$t64 = ((($l2 + 4294840320) & 0xFFFFFFFF) >= 2816);
if ($t64) { break 1; }
__storeI328($l0 + 1608, 1);
} while (false);
do {
if (($addr = $l0 + 1224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t66 = ($t65 !== 0);
if ($t66) { break 1; }
__storeI64($l4 + 168, 0);
__storeI64($l4 + 160, $l11);
__storeI32($l4 + 156, 0);
__storeI32($l4 + 152, $l8);
F527::run(($l4 + 152) & 0xFFFFFFFF, $l11, $l11, 3693084755);
if (($addr = $l4 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t67;
if (($addr = $l4 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t68;
if (($addr = $l4 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1224, $t69);
__storeI64($l0 + 1216, $l11);
__storeI32($l0 + 1212, 0);
__storeI32($l0 + 1208, $l8);
} while (false);
__storeI32((($l8 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l2);
break 7;
} while (false);
F48::run(1846542377, 136);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1846542377, 248);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t70 = F1332::run($l0, $l1, $l2, 65535);
$l6 = $t70;
break 3;
} while (false);
$l9 = ($l0 + 792) & 0xFFFFFFFF;
$t71 = F1334::run($l0, $l1, 65535, ((($l3 & 65535) === 65535)) ? $l2 : 4294967295);
$l6 = $t71;
F291::run($l9, $l8, $l6 & 65535);
do {
if (($addr = $l0 + 1408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t72;
$t73 = !(($l11 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t73) { break 1; }
if (($addr = $l0 + 1400) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t74;
do {
if (($addr = $l0 + 1416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t76 = ($t75 !== 0);
if ($t76) { break 1; }
__storeI64($l4 + 168, 0);
__storeI64($l4 + 160, $l7);
__storeI32($l4 + 156, 0);
__storeI32($l4 + 152, $l5);
F1328::run(($l4 + 152) & 0xFFFFFFFF, $l7, $l7, 3693084755);
if (($addr = $l4 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t77;
if (($addr = $l4 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t78;
if (($addr = $l4 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1416, $t79);
__storeI64($l0 + 1408, $l7);
__storeI32($l0 + 1404, 0);
__storeI32($l0 + 1400, $l5);
} while (false);
__storeI3216((($l5 + (($l8 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l6);
} while (false);
F75::run($l4, 0, 0, 0, 2, 3693084755);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t80;
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t81;
__storeI3216($l5, $l1);
__storeI64($l4 + 136, 1);
__storeI32($l4 + 132, 0);
__storeI64($l4 + 144, $l7);
__storeI32($l4 + 128, $l5);
$l7 = 1;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t82 = !(($l12 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t82) { break 1; }
if (($addr = $l4 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t84 = __loadI3216U((($t83 + (((($l12 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
F1331::run(($l4 + 104) & 0xFFFFFFFF, $l0, $t84);
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t85;
if (($addr = $l4 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t86;
$l8 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t87 = ($l7 === 0);
if ($t87) { break 3; }
do {
if (($addr = $l8) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l5 = $t88;
$t89 = F531::run($l9, $l5);
$t90 = $t89 & 1;
if ($t90) { break 1; }
if (($addr = $l0 + 772) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t92 = ($l5 >= ($t91 & 65535));
if ($t92) { break 1; }
$t93 = F1334::run($l0, $l5, 65535, 4294967295);
$l10 = $t93;
F291::run($l9, $l5, $l10 & 65535);
do {
if (($addr = $l0 + 1408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t94;
$t95 = !(($l5 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t95) { break 1; }
if (($addr = $l0 + 1400) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t96;
do {
if (($addr = $l0 + 1416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t98 = ($t97 !== 0);
if ($t98) { break 1; }
__storeI64($l4 + 168, 0);
__storeI64($l4 + 160, $l11);
__storeI32($l4 + 156, 0);
__storeI32($l4 + 152, $l14);
F1328::run(($l4 + 152) & 0xFFFFFFFF, $l11, $l11, 3693084755);
if (($addr = $l4 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t99;
if (($addr = $l4 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t100;
if (($addr = $l4 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1416, $t101);
__storeI64($l0 + 1408, $l11);
__storeI32($l0 + 1404, 0);
__storeI32($l0 + 1400, $l14);
} while (false);
__storeI3216((($l14 + (($l5 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l10);
} while (false);
$t102 = F74::run(($l4 + 128) & 0xFFFFFFFF, 2, 3693084755);
__storeI3216($t102, $l5);
} while (false);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l8 = ($l8 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t104 = ($t103 === 0);
if ($t104) { break 1; }
$t105 = __loadI6432U($l4 + 128);
F85::run($t105);
} while (false);
$t106 = (($l3 & 65535) === 65535);
if ($t106) { break 4; }
break 3;
} while (false);
do {
if (($addr = $l4 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t108 = ($t107 === 0);
if ($t108) { break 1; }
F85::run($l13);
} while (false);
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
if (($addr = $l4 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t109;
continue 1;
}
} while (false);
$t110 = F1332::run($l0, $l1, $l2, $l3);
$l6 = $t110;
} while (false);
do {
$t111 = $l6 & 65535;
if ($t111) { break 1; }
$l6 = 0;
break 3;
} while (false);
$l7 = $l6 & 65535;
} while (false);
if (($addr = $l0 + 1360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t112;
$t113 = !(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t113) { break 2; }
if (($addr = $l0 + 1352) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t114;
$l8 = $l6 & 65535;
$t115 = __loadI328U((($l5 + $l8) & 0xFFFFFFFF));
$t116 = $t115;
if ($t116) { break 1; }
do {
do {
do {
$t117 = ((($l2 + 1) & 0xFFFFFFFF) < 2);
if ($t117) { break 1; }
$t118 = ((($l2 + 4294901762) & 0xFFFFFFFF) < 2);
if ($t118) { break 1; }
$t119 = ($l2 === 57344);
if ($t119) { break 1; }
$t120 = ($l2 === 65279);
if ($t120) { break 1; }
if (($addr = $l0 + 1368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t122 = ($t121 !== 0);
if ($t122) { break 3; }
__storeI64($l4 + 168, 0);
__storeI64($l4 + 160, $l11);
__storeI32($l4 + 156, 0);
__storeI32($l4 + 152, $l5);
F1333::run(($l4 + 152) & 0xFFFFFFFF, $l11, $l11, 3693084755);
if (($addr = $l4 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t123;
if (($addr = $l4 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t124;
if (($addr = $l4 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1368, $t125);
__storeI64($l0 + 1360, $l7);
__storeI32($l0 + 1356, 0);
break 2;
} while (false);
if (($addr = $l0 + 1611) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t126 = \ord($__bloodpdfEngineM[$addr]);
$t127 = ($t126 !== 1);
if ($t127) { break 3; }
$l2 = 8203;
if (($addr = $l0 + 1368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t129 = ($t128 !== 0);
if ($t129) { break 2; }
__storeI64($l4 + 168, 0);
__storeI64($l4 + 160, $l11);
__storeI32($l4 + 156, 0);
__storeI32($l4 + 152, $l5);
F1333::run(($l4 + 152) & 0xFFFFFFFF, $l11, $l11, 3693084755);
if (($addr = $l4 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t130;
if (($addr = $l4 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t131;
if (($addr = $l4 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1368, $t132);
__storeI64($l0 + 1360, $l7);
__storeI32($l0 + 1356, 0);
} while (false);
__storeI32($l0 + 1352, $l5);
} while (false);
__storeI328((($l5 + $l8) & 0xFFFFFFFF), 1);
$t133 = F74::run(($l0 + 1304) & 0xFFFFFFFF, 8, 3693084755);
$l5 = $t133;
__storeI3216($l5 + 4, $l6);
__storeI32($l5, $l2);
} while (false);
__storeI328($l0 + 1616, 1);
break 3;
} while (false);
F48::run(1846542377, 420);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = $l5;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 176) & 0xFFFFFFFF;
return $l6;
}
}
