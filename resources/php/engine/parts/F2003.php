<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2003 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
$t0 = ($l3 >= 256);
if ($t0) { break 1; }
$t1 = __loadF64($l1 + 8);
$l5 = $t1;
F740::run($l0, $l1, $l2, $l5);
do {
$t2 = __loadI32($l1 + 92);
$l6 = $t2;
$t3 = ($l6 === 4294967295);
if ($t3) { break 1; }
$t4 = __loadI64($l0 + 5432);
$l7 = $l6;
$t5 = !__ltu64($l7, $t4);
if ($t5) { break 1; }
F741::run($l0, $l1, $l2, $l5);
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
$t6 = __loadI64($l0 + 5456);
$l8 = $l2;
$t7 = !__ltu64($l8, $t6);
if ($t7) { break 1; }
$t8 = __loadI64($l0 + 5432);
$t9 = !__ltu64($l7, $t8);
if ($t9) { break 2; }
$t10 = __loadI32($l0 + 5448);
$l9 = ($t10 + (__mul32($l2, 920))) & 0xFFFFFFFF;
$t11 = __loadF64($l9 + 864);
$l10 = $t11;
$t12 = __loadF64($l9 + 816);
$l11 = $t12;
$t13 = __loadF64($l9 + 808);
$l12 = $t13;
do {
$t14 = __loadI32($l0 + 5424);
$l9 = ($t14 + (__mul32($l6, 696))) & 0xFFFFFFFF;
$t15 = __loadI64((($l9 + 536) & 0xFFFFFFFF));
$t16 = ($t15 === 0);
if ($t16) { break 1; }
$t17 = __loadI64($l0 + 5816);
$t18 = ($t17 === 0);
if ($t18) { break 1; }
$t19 = __loadI64((($l9 + 544) & 0xFFFFFFFF));
__storeI64($l4 + 200, $t19);
$t20 = __loadI64((($l9 + 536) & 0xFFFFFFFF));
__storeI64($l4 + 192, $t20);
$t21 = __loadI64((($l9 + 528) & 0xFFFFFFFF));
__storeI64($l4 + 184, $t21);
F503::run(($l4 + 184) & 0xFFFFFFFF);
$t22 = __loadI32($l4 + 184);
$l9 = $t22;
$t23 = __loadI64($l4 + 192);
$l13 = $t23;
F555::run($l0, (($l13 === 0)) ? 1298624 : $l9, $l13, $l2, 0);
$t24 = __loadI64($l4 + 200);
$t25 = ($t24 === 0);
if ($t25) { break 1; }
F85::run($l9);
} while (false);
$t26 = __loadI64($l0 + 5432);
$t27 = !__ltu64($l7, $t26);
if ($t27) { break 3; }
do {
$t28 = __loadI32($l0 + 5424);
$t29 = __loadI32((((($t28 + (__mul32($l6, 696))) & 0xFFFFFFFF) + 684) & 0xFFFFFFFF));
$l9 = $t29;
$t30 = ($l9 === 4294967295);
if ($t30) { break 1; }
$t31 = __loadI64($l0 + 5864);
$t32 = !__ltu64($l9, $t31);
if ($t32) { break 1; }
$t33 = __loadI64($l0 + 5456);
$l14 = $t33;
$t34 = !__ltu64($l8, $l14);
if ($t34) { break 1; }
$t35 = __loadI32($l0 + 5856);
$l15 = ($t35 + (__mul32($l9, 136))) & 0xFFFFFFFF;
$t36 = __loadI64((($l15 + 104) & 0xFFFFFFFF));
__storeI64($l4 + 160, $t36);
$t37 = __loadI64((($l15 + 112) & 0xFFFFFFFF));
__storeI64($l4 + 168, $t37);
$t38 = __loadI64((($l15 + 120) & 0xFFFFFFFF));
$l13 = $t38;
__storeI64($l4 + 176, $l13);
do {
do {
$t39 = ($l13 > 0);
if ($t39) { break 1; }
$t40 = ($l13 !== -5764607523034234880);
if ($t40) { break 2; }
} while (false);
F73::run(($l4 + 160) & 0xFFFFFFFF);
} while (false);
do {
$t41 = __loadI32($l0 + 5448);
$l15 = $t41;
$l16 = ($l15 + (__mul32($l2, 920))) & 0xFFFFFFFF;
$t42 = __loadI32((($l16 + 688) & 0xFFFFFFFF));
$t43 = __loadI64((($l16 + 696) & 0xFFFFFFFF));
$l13 = $t43;
$t44 = F742::run((($l13 === 0)) ? 1298624 : $t42, $l13, ($l4 + 160) & 0xFFFFFFFF);
$t45 = $t44 & 1;
if ($t45) { break 1; }
do {
$t46 = __loadI64($l0 + 5464);
$t47 = ($t46 !== 0);
if ($t47) { break 1; }
__storeI64($l4 + 80, 0);
__storeI64($l4 + 72, $l14);
__storeI32($l4 + 68, 0);
__storeI32($l4 + 64, $l15);
F562::run(($l4 + 64) & 0xFFFFFFFF, $l14, $l14, 2393348797);
$t48 = __loadI32($l4 + 64);
$l15 = $t48;
$t49 = __loadI64($l4 + 72);
$l14 = $t49;
$t50 = __loadI64($l4 + 80);
__storeI64($l0 + 5464, $t50);
__storeI64($l0 + 5456, $l14);
__storeI32($l0 + 5452, 0);
__storeI32($l0 + 5448, $l15);
} while (false);
F71::run(((($l15 + (__mul32($l2, 920))) & 0xFFFFFFFF) + 688) & 0xFFFFFFFF, ($l4 + 160) & 0xFFFFFFFF, $l9);
} while (false);
$t51 = !__ltu64($l8, $l14);
if ($t51) { break 5; }
do {
$t52 = __loadI64($l0 + 5464);
$t53 = ($t52 !== 0);
if ($t53) { break 1; }
__storeI64($l4 + 80, 0);
__storeI64($l4 + 72, $l14);
__storeI32($l4 + 68, 0);
__storeI32($l4 + 64, $l15);
F562::run(($l4 + 64) & 0xFFFFFFFF, $l14, $l14, 2393348797);
$t54 = __loadI32($l4 + 64);
$l15 = $t54;
$t55 = __loadI64($l4 + 72);
$l8 = $t55;
$t56 = __loadI64($l4 + 80);
__storeI64($l0 + 5464, $t56);
__storeI64($l0 + 5456, $l8);
__storeI32($l0 + 5452, 0);
__storeI32($l0 + 5448, $l15);
} while (false);
F71::run(((($l15 + (__mul32($l2, 920))) & 0xFFFFFFFF) + 712) & 0xFFFFFFFF, ($l4 + 160) & 0xFFFFFFFF, $l9);
$t57 = __loadI64($l4 + 176);
$t58 = ($t57 < 1);
if ($t58) { break 1; }
F64::run(($l4 + 160) & 0xFFFFFFFF);
} while (false);
$t59 = __loadI64($l0 + 5432);
$l8 = $t59;
$t60 = !__ltu64($l7, $l8);
if ($t60) { break 5; }
$l17 = (1.0) - $l10;
$l11 = $l17 * $l11;
do {
$t61 = __loadI32($l0 + 5424);
$l9 = ($t61 + (__mul32($l6, 696))) & 0xFFFFFFFF;
$t62 = __loadI64((($l9 + 304) & 0xFFFFFFFF));
$l13 = $t62;
$t63 = __loadI64((($l9 + 296) & 0xFFFFFFFF));
$t64 = (((($l13 < -6917529027641081856)) ? ((__shru64($l13, 56)) & 31) : $t63) === 0);
if ($t64) { break 1; }
$l15 = ($l0 + 5296) & 0xFFFFFFFF;
$t65 = F743::run($l15, ($l9 + 288) & 0xFFFFFFFF);
$t66 = $t65 & 1;
if ($t66) { break 1; }
$t67 = __loadI32($l0 + 5552);
$l16 = $t67;
$t68 = F74::run(($l0 + 5544) & 0xFFFFFFFF, 16, 2393348797);
$l9 = $t68;
__storeI32($l9 + 8, $l2);
__storeF64($l9, ($l5 * $l10) + $l11);
$t69 = __loadI64($l0 + 5432);
$t70 = !__ltu64($l7, $t69);
if ($t70) { break 7; }
$t71 = __loadI32($l0 + 5424);
$l9 = ($t71 + (__mul32($l6, 696))) & 0xFFFFFFFF;
$t72 = __loadI64((($l9 + 288) & 0xFFFFFFFF));
__storeI64($l4 + 136, $t72);
$t73 = __loadI64((($l9 + 296) & 0xFFFFFFFF));
__storeI64($l4 + 144, $t73);
$t74 = __loadI64((($l9 + 304) & 0xFFFFFFFF));
$l8 = $t74;
__storeI64($l4 + 152, $l8);
do {
do {
$t75 = ($l8 > 0);
if ($t75) { break 1; }
$t76 = ($l8 !== -5764607523034234880);
if ($t76) { break 2; }
} while (false);
F73::run(($l4 + 136) & 0xFFFFFFFF);
$t77 = __loadI64($l4 + 152);
$l8 = $t77;
} while (false);
$t78 = __loadI32($l4 + 136);
$t79 = __loadI32($l4 + 140);
$t80 = __loadI64($l4 + 144);
F384::run($l15, $t78, $t79, $t80, $l8, $l16);
$t81 = __loadI64($l0 + 5432);
$l8 = $t81;
} while (false);
$t82 = !__ltu64($l7, $l8);
if ($t82) { break 7; }
do {
$t83 = __loadI32($l0 + 5424);
$l9 = ($t83 + (__mul32($l6, 696))) & 0xFFFFFFFF;
$t84 = __loadI328U($l9 + 690);
$l15 = $t84;
$t85 = ($l15 === 0);
if ($t85) { break 1; }
$l16 = ($l9 + 376) & 0xFFFFFFFF;
$t86 = __loadI64($l16);
$l13 = $t86;
$l18 = ($l9 + 368) & 0xFFFFFFFF;
$t87 = __loadI64($l18);
$t88 = (((($l13 < -6917529027641081856)) ? ((__shru64($l13, 56)) & 31) : $t87) === 0);
if ($t88) { break 1; }
$t89 = __loadI64($l16);
$l8 = $t89;
__storeI64($l4 + 112, $l8);
$t90 = __loadI64($l18);
__storeI64($l4 + 104, $t90);
$t91 = __loadI64((($l9 + 360) & 0xFFFFFFFF));
__storeI64($l4 + 96, $t91);
$l19 = ($l5 * $l10) + $l11;
do {
do {
$t92 = ($l8 > 0);
if ($t92) { break 1; }
$t93 = ($l8 !== -5764607523034234880);
if ($t93) { break 2; }
} while (false);
F73::run(($l4 + 96) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 133, $l15);
__storeI32($l4 + 128, $l2);
__storeF64($l4 + 120, $l19);
$t94 = __loadI328U((($l9 + 689) & 0xFFFFFFFF));
__storeI328($l4 + 132, $t94);
$t95 = F74::run(($l0 + 5568) & 0xFFFFFFFF, 40, 2393348797);
__copy($__bloodpdfEngineM, $t95, ($l4 + 96) & 0xFFFFFFFF, 40);
$t96 = __loadI64($l0 + 5432);
$l8 = $t96;
} while (false);
$t97 = !__ltu64($l7, $l8);
if ($t97) { break 8; }
$t98 = __loadI32($l0 + 5424);
$l6 = ($t98 + (__mul32($l6, 696))) & 0xFFFFFFFF;
$t99 = __loadI64((($l6 + 272) & 0xFFFFFFFF));
$t100 = __loadI64((($l6 + 280) & 0xFFFFFFFF));
$t101 = F343::run($l1, $t99, $t100);
$t102 = (($t101 & 1) === 0);
if ($t102) { break 11; }
$l9 = ($l4 + 32) & 0xFFFFFFFF;
$l12 = $l12 * $l17;
$t103 = __loadI3216U($l1 + 100);
$t104 = ($t103 === 0);
if ($t104) { break 9; }
$t105 = __loadI64($l0 + 4920);
$t106 = __loadI6432U($l1 + 96);
$l7 = $t106;
$t107 = !__ltu64($l7, $t105);
if ($t107) { break 9; }
F1087::run(($l4 + 64) & 0xFFFFFFFF, ($l0 + 4704) & 0xFFFFFFFF, $l7);
$t108 = __loadI32($l4 + 88);
$l15 = $t108;
break 10;
} while (false);
F48::run(1196674398, 39);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1196674398, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1196674398, 73);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1196674398, 132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1196674398, 140);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1196674398, 178);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1196674398, 187);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1196674398, 233);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t109 = __loadI32($l1 + 80);
$l15 = $t109;
} while (false);
$t110 = __loadI64((($l6 + 280) & 0xFFFFFFFF));
__storeI64($l9 + 16, $t110);
$t111 = __loadI64((($l6 + 264) & 0xFFFFFFFF));
__storeI64($l9, $t111);
$t112 = __loadI64((($l6 + 272) & 0xFFFFFFFF));
__storeI64($l9 + 8, $t112);
$t113 = __loadF64($l1 + 24);
__storeF64($l4 + 24, $l10 * $t113);
$t114 = __loadF64($l1 + 16);
__storeF64($l4 + 16, $l10 * $t114);
__storeF64($l4 + 8, ($l5 * $l10) + $l11);
$t115 = __loadF64($l1);
__storeF64($l4, ($l10 * $t115) + $l12);
do {
do {
$t116 = __loadI64($l4 + 48);
$l7 = $t116;
$t117 = ($l7 > 0);
if ($t117) { break 1; }
$t118 = ($l7 !== -5764607523034234880);
if ($t118) { break 2; }
} while (false);
F73::run($l9);
} while (false);
__storeI32($l4 + 60, $l2);
__storeI32($l4 + 56, $l15);
$t119 = F68::run(($l0 + 5592) & 0xFFFFFFFF, 64, 2393348797);
__copy($__bloodpdfEngineM, $t119, $l4, 64);
} while (false);
$l6 = ($l3 + 1) & 0xFFFFFFFF;
$t120 = __loadI64($l1 + 40);
$l7 = $t120;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t121 = ($l7 === 0);
if ($t121) { break 2; }
$t122 = __loadI32($l1 + 32);
F2003::run($l0, ($t122 + $l3) & 0xFFFFFFFF, $l2, $l6);
$l7 = __add64($l7, -1);
$l3 = ($l3 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 208) & 0xFFFFFFFF;
}
}
