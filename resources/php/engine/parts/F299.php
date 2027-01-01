<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F299 {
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
$l15 = 0;
$l4 = ($__bloodpdfEngineG0 - 896) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F300::run(($l4 + 464) & 0xFFFFFFFF, $l1, $l3, $l2);
do {
do {
$t0 = __loadI328U($l4 + 464);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
__storeI328($l0 + 16, 0);
__copy($__bloodpdfEngineM, ($l0 + 24) & 0xFFFFFFFF, ((($l4 + 464) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, 96);
__storeI328($l0, 0);
__storeI328($l0 + 8, 1);
break 2;
} while (false);
F301::run(($l4 + 432) & 0xFFFFFFFF, $l1, $l3);
do {
$t2 = __loadI328U($l4 + 432);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
__storeI328($l0 + 16, 1);
$t4 = __loadI64($l4 + 440);
__storeI64($l0 + 24, $t4);
$t5 = __loadI64($l4 + 448);
__storeI64($l0 + 32, $t5);
$t6 = __loadI64($l4 + 456);
__storeI64($l0 + 40, $t6);
__storeI328($l0 + 8, 1);
__storeI328($l0, 0);
break 2;
} while (false);
F65::run(($l4 + 24) & 0xFFFFFFFF, $l3);
$t7 = __loadI64($l4 + 40);
$l5 = $t7;
__storeI64($l4 + 424, $l5);
$t8 = __loadI64($l4 + 32);
$l6 = $t8;
__storeI64($l4 + 416, $l6);
$t9 = __loadI32($l4 + 28);
__storeI32($l4 + 412, $t9);
$t10 = __loadI32($l4 + 24);
$l3 = $t10;
__storeI32($l4 + 408, $l3);
do {
$l7 = (int)(($l5 < -6917529027641081856));
$l6 = ($l7) ? ((__shru64($l5, 56)) & 31) : $l6;
$t11 = __ltu64(4, $l6);
if ($t11) { break 1; }
do {
$t12 = ($l5 < 1);
if ($t12) { break 1; }
F64::run(($l4 + 408) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
__storeI328($l0 + 8, 0);
break 2;
} while (false);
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
do {
$t13 = ($l6 === 5);
if ($t13) { break 1; }
$t14 = __loadI328S(((((($l5 < -6917529027641081856)) ? (($l4 + 408) & 0xFFFFFFFF) : $l3) + 5) & 0xFFFFFFFF));
$t15 = (__s32($t14) <= __s32(4294967231));
if ($t15) { break 2; }
} while (false);
__storeI64($l4 + 64, -5764607523034234880);
__storeI64($l4 + 56, 5);
__storeI32($l4 + 52, 0);
__storeI32($l4 + 48, ($l7) ? (($l4 + 408) & 0xFFFFFFFF) : $l3);
do {
$t16 = F302::run(($l4 + 48) & 0xFFFFFFFF, 1225248);
$t17 = $t16 & 1;
if ($t17) { break 1; }
do {
$t18 = __loadI64($l4 + 424);
$t19 = ($t18 < 1);
if ($t19) { break 1; }
F64::run(($l4 + 408) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
__storeI328($l0 + 8, 0);
break 15;
} while (false);
$t20 = __loadI64($l4 + 416);
$l6 = $t20;
$t21 = __loadI64($l4 + 424);
$l5 = $t21;
$t22 = F303::run(($l4 + 408) & 0xFFFFFFFF);
$l8 = $t22;
F304::run(($l4 + 304) & 0xFFFFFFFF, $l1, $l8, ($l4 + 408) & 0xFFFFFFFF, $l2);
do {
$t23 = __loadI328U($l4 + 304);
$t24 = ($t23 === 0);
if ($t24) { break 1; }
do {
$t25 = __loadI64($l4 + 424);
$t26 = ($t25 < 1);
if ($t26) { break 1; }
F64::run(($l4 + 408) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 16, 0);
__copy($__bloodpdfEngineM, ($l0 + 24) & 0xFFFFFFFF, ($l4 + 312) & 0xFFFFFFFF, 96);
__storeI328($l0, 0);
__storeI328($l0 + 8, 1);
break 15;
} while (false);
F305::run(($l4 + 720) & 0xFFFFFFFF, $l2, ($l4 + 408) & 0xFFFFFFFF);
$t27 = __loadI328U($l4 + 720);
$t28 = $t27;
if ($t28) { break 8; }
$t29 = __loadI328U($l4 + 728);
$l3 = $t29;
__copy($__bloodpdfEngineM, ($l4 + 568) & 0xFFFFFFFF, ($l4 + 729) & 0xFFFFFFFF, 103);
do {
$t30 = $l3;
if ($t30) { break 1; }
$l9 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l6;
__copy($__bloodpdfEngineM, ($l4 + 208) & 0xFFFFFFFF, ($l4 + 575) & 0xFFFFFFFF, 96);
do {
$t31 = __loadI328U($l4 + 296);
$t32 = ($t31 === 0);
if ($t32) { break 1; }
do {
$t33 = __loadI328U($l4 + 299);
$t34 = $t33;
if ($t34) { break 1; }
$t35 = __loadI32($l4 + 208);
$l3 = $t35;
$t36 = __loadI64($l4 + 216);
$l5 = $t36;
F306::run(($l4 + 720) & 0xFFFFFFFF, (($l5 === 0)) ? 1298624 : $l3, $l5);
do {
$t37 = __loadI64($l4 + 224);
$t38 = ($t37 === 0);
if ($t38) { break 1; }
F85::run($l3);
} while (false);
$t39 = __loadI64($l4 + 736);
__storeI64($l4 + 224, $t39);
$t40 = __loadI64($l4 + 728);
__storeI64($l4 + 216, $t40);
$t41 = __loadI64($l4 + 720);
__storeI64($l4 + 208, $t41);
__storeI328($l4 + 299, 1);
} while (false);
$t42 = __loadI64($l4 + 240);
$l5 = $t42;
$t43 = ($l5 === 0);
if ($t43) { break 1; }
$t44 = __loadI328U($l4 + 300);
$t45 = $t44 & 1;
if ($t45) { break 1; }
$l3 = ($l4 + 232) & 0xFFFFFFFF;
$t46 = __loadI32($l4 + 232);
$l2 = $t46;
F306::run(($l4 + 568) & 0xFFFFFFFF, $l2, $l5);
do {
$t47 = __loadI64($l4 + 248);
$t48 = ($t47 === 0);
if ($t48) { break 1; }
F85::run($l2);
} while (false);
$t49 = __loadI64($l4 + 584);
__storeI64($l3 + 16, $t49);
$t50 = __loadI64($l4 + 576);
__storeI64($l3 + 8, $t50);
$t51 = __loadI64($l4 + 568);
__storeI64($l3, $t51);
__storeI328($l4 + 300, 1);
} while (false);
do {
$t52 = __loadI64($l1 + 88);
$l10 = $t52;
$t53 = __ltu64($l10, $l9);
if ($t53) { break 1; }
$l3 = ((($l4 + 72) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t54 = __loadI64($l4 + 424);
__storeI64($l3 + 16, $t54);
$t55 = __loadI64($l4 + 416);
__storeI64($l3 + 8, $t55);
$t56 = __loadI64($l4 + 408);
__storeI64($l3, $t56);
do {
do {
$t57 = __loadI64($l4 + 96);
$l5 = $t57;
$t58 = ($l5 > 0);
if ($t58) { break 1; }
$t59 = ($l5 !== -5764607523034234880);
if ($t59) { break 2; }
} while (false);
F73::run($l3);
} while (false);
do {
$t60 = __loadI64($l4 + 424);
$t61 = ($t60 < 1);
if ($t61) { break 1; }
F64::run(($l4 + 408) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 72, 1);
$t62 = __loadI64($l4 + 216);
$l5 = __add64($l9, $t62);
$t63 = __ltu64($l5, $l9);
if ($t63) { break 4; }
$t64 = __loadI64($l4 + 240);
$l6 = __add64($l5, $t64);
$t65 = __ltu64($l6, $l5);
if ($t65) { break 5; }
$t66 = __loadI64($l4 + 264);
$l11 = __add64($l6, $t66);
$t67 = __ltu64($l11, $l6);
if ($t67) { break 6; }
$t68 = __ltu64($l10, $l11);
if ($t68) { break 7; }
$l2 = ($l1 + 48) & 0xFFFFFFFF;
$t69 = __loadI32($l1 + 48);
$l7 = $t69;
$l3 = ($l7 + 144) & 0xFFFFFFFF;
$t70 = __loadI64($l1 + 72);
$l5 = $t70;
$t71 = __loadI64($l1 + 80);
$l12 = $t71;
$l13 = 0;
$t72 = __loadI64($l1 + 56);
$l14 = $t72;
$l6 = $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t73 = (((int)(($l6 === 0))) === 0);
if ($t73) { break 1; }
$l13 = $l14;
break 13;
} while (false);
do {
$t74 = !__ltu64($l6, $l12);
if ($t74) { break 1; }
$l15 = __add64($l5, $l11);
$t75 = __ltu64($l15, $l5);
if ($t75) { break 10; }
$t76 = !__ltu64($l10, $l15);
if ($t76) { break 13; }
} while (false);
$t77 = __loadI64($l3);
$l15 = __sub64($l5, $t77);
$t78 = __ltu64($l5, $l15);
if ($t78) { break 10; }
__storeI64($l1 + 72, $l15);
$l6 = __add64($l6, -1);
$l3 = ($l3 + 152) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
$l5 = $l15;
continue 1;
}
} while (false);
$t79 = __loadI64($l4 + 424);
$t80 = ($t79 < 1);
if ($t80) { break 11; }
F64::run(($l4 + 408) & 0xFFFFFFFF);
break 11;
} while (false);
do {
$t81 = __loadI64($l4 + 424);
$t82 = ($t81 < 1);
if ($t82) { break 1; }
F64::run(($l4 + 408) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 105) & 0xFFFFFFFF, ($l4 + 568) & 0xFFFFFFFF, 103);
break 11;
} while (false);
F52::run(2118311486, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(180054727, 3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(180054727, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(180054727, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F307::run(($l4 + 72) & 0xFFFFFFFF);
break 5;
} while (false);
F45::run(180054727, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(180054727, 59);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = ($l0 + 8) & 0xFFFFFFFF;
$l1 = ($l4 + 728) & 0xFFFFFFFF;
$t83 = __loadI64($l1 + 16);
__storeI64($l3 + 16, $t83);
$t84 = __loadI64($l1 + 8);
__storeI64($l3 + 8, $t84);
$t85 = __loadI64($l1);
__storeI64($l3, $t85);
do {
$t86 = __loadI64($l4 + 424);
$t87 = ($t86 < 1);
if ($t87) { break 1; }
F64::run(($l4 + 408) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 1);
break 6;
} while (false);
do {
$t88 = ($l13 === 0);
if ($t88) { break 1; }
$l6 = __sub64($l14, $l13);
$t89 = __ltu64($l14, $l6);
if ($t89) { break 4; }
F78::run($l4, 0, 0, 0, 152, __add64($l6, 1), 0, 360109455);
$t90 = __loadI64($l1 + 64);
$l15 = $t90;
$t91 = __loadI64($l4);
$l6 = $t91;
$t92 = __loadI64($l4 + 16);
$l12 = $t92;
__storeI64($l2 + 16, 0);
__storeI64($l2, 0);
__storeI64($l2 + 8, 0);
__storeI64($l4 + 880, 0);
__storeI32($l4 + 876, 0);
__storeI64($l4 + 888, $l12);
__storeI6432($l4 + 872, $l6);
$l6 = $l14;
$l3 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t93 = ($l6 === 0);
if ($t93) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 720) & 0xFFFFFFFF, $l3, 152);
do {
$t94 = ($l15 !== 0);
if ($t94) { break 1; }
F308::run(($l4 + 720) & 0xFFFFFFFF);
} while (false);
do {
do {
$t95 = ($l13 === 0);
if ($t95) { break 1; }
$l13 = __add64($l13, -1);
F309::run(($l4 + 720) & 0xFFFFFFFF);
break 2;
} while (false);
$t96 = F74::run(($l4 + 872) & 0xFFFFFFFF, 152, 360109455);
__copy($__bloodpdfEngineM, $t96, ($l4 + 720) & 0xFFFFFFFF, 152);
$l13 = 0;
} while (false);
$l6 = __add64($l6, -1);
$l3 = ($l3 + 152) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t97 = __loadI64(0 + 1298392);
$l6 = $t97;
$l13 = $l6 & 4294967295;
__storeI64(0 + 1298392, ((($l13 === 4294967295)) ? 4294967295 : (__add64($l13, 1))) | ($l6 & -4294967296));
F310::run($l7, ($l7) ? ((($l15 === 0)) ? $l14 : 0) : $l14, $l15);
__storeI6432(0 + 1298392, $l6);
$t98 = __loadI32($l2);
$t99 = __loadI64($l2 + 8);
$t100 = __loadI64($l2 + 16);
F310::run($t98, $t99, $t100);
$t101 = __loadI64($l4 + 888);
__storeI64($l2 + 16, $t101);
$t102 = __loadI64($l4 + 880);
__storeI64($l2 + 8, $t102);
$t103 = __loadI64($l4 + 872);
__storeI64($l2, $t103);
} while (false);
$l6 = __add64($l5, $l11);
$t104 = __ltu64($l6, $l5);
if ($t104) { break 4; }
__storeI64($l1 + 72, $l6);
F311::run(($l4 + 568) & 0xFFFFFFFF, ($l4 + 208) & 0xFFFFFFFF, 0);
__storeI64($l4 + 712, $l11);
__storeI64($l4 + 704, $l9);
__storeI64($l4 + 696, $l8);
$t105 = __loadI64($l4 + 96);
__storeI64($l4 + 688, $t105);
$t106 = __loadI64($l4 + 88);
__storeI64($l4 + 680, $t106);
$t107 = __loadI64($l4 + 80);
__storeI64($l4 + 672, $t107);
$t108 = __loadI64($l4 + 72);
__storeI64($l4 + 664, $t108);
$t109 = F74::run($l2, 152, 360109455);
__copy($__bloodpdfEngineM, $t109, ($l4 + 568) & 0xFFFFFFFF, 152);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 112) & 0xFFFFFFFF, ($l4 + 208) & 0xFFFFFFFF, 96);
$l3 = 0;
} while (false);
__storeI328($l0 + 16, $l3);
__storeI328($l0 + 8, 1);
__storeI328($l0, 0);
__copy($__bloodpdfEngineM, ($l0 + 17) & 0xFFFFFFFF, ($l4 + 105) & 0xFFFFFFFF, 103);
break 3;
} while (false);
F45::run(180054727, 82);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(180054727, 120);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 896) & 0xFFFFFFFF;
}
}
