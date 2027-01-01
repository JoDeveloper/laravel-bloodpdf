<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F550 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 3136) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = __loadI32($l0 + 5992);
$l3 = ($t0 + 1) & 0xFFFFFFFF;
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$l4 = ($l0 + 5496) & 0xFFFFFFFF;
$t2 = __loadI32($l1);
$t3 = __loadI64($l1 + 16);
$l5 = $t3;
$l6 = (int)(($l5 < -6917529027641081856));
$l7 = ($l6) ? $l1 : $t2;
$l8 = 0;
do {
do {
$t4 = __loadI64($l1 + 8);
$l9 = ($l6) ? ((__shru64($l5, 56)) & 31) : $t4;
$t5 = __loadI64($l0 + 5512);
$l5 = $t5;
$t6 = __loadI64($l0 + 5504);
$l6 = (int)(($l5 < -6917529027641081856));
$t7 = ($l9 !== (($l6) ? ((__shru64($l5, 56)) & 31) : $t6));
if ($t7) { break 1; }
do {
$t8 = ($l9 === 0);
if ($t8) { break 1; }
$t9 = __loadI32($l0 + 5496);
$t10 = F21::run($l7, ($l6) ? $l4 : $t9, ($l9 & 0xFFFFFFFF));
$t11 = $t10;
if ($t11) { break 2; }
} while (false);
$t12 = __loadI32($l0 + 5996);
$l8 = ($t12 + 1) & 0xFFFFFFFF;
$t13 = ($l8 === 0);
if ($t13) { break 2; }
} while (false);
do {
do {
do {
$t14 = __loadI64($l0 + 5456);
$l10 = $l3;
$l11 = (int)(($t14 !== $l10));
$t15 = $l11;
if ($t15) { break 1; }
$l12 = ($l2 + 32) & 0xFFFFFFFF;
$l13 = ($l0 + 5128) & 0xFFFFFFFF;
$t16 = __loadI64($l0 + 5160);
$l5 = __add64($t16, 1);
$t17 = __loadI32($l0 + 5152);
$l6 = ($t17 + 911) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = __add64($l5, -1);
$t18 = ($l5 === 0);
if ($t18) { break 2; }
$t19 = __loadI328U($l6);
$l14 = $t19;
$l6 = ($l6 + 920) & 0xFFFFFFFF;
$t20 = ($l14 === 0);
if ($t20) { continue 1; }
break;
}
$t21 = __loadI328U($l0 + 6042);
$t22 = __loadI32($l0 + 5448);
$t23 = __loadF64($t22 + 864);
F551::run(($l2 + 1872) & 0xFFFFFFFF, $l13, ($l0 + 4424) & 0xFFFFFFFF, $l3, $l1, $t21, $t23, $l8);
break 2;
} while (false);
$t24 = __loadI64($l0 + 5480);
$l14 = $l3 & 1;
$l5 = $l14;
$t25 = !__ltu64($l5, $t24);
if ($t25) { break 4; }
do {
$t26 = __loadI32($l0 + 5472);
$l6 = ($t26 + (__mul32($l14, 928))) & 0xFFFFFFFF;
$t27 = __loadI328U($l6);
$t28 = ($t27 === 0);
if ($t28) { break 1; }
$t29 = __loadI64($l6 + 592);
$l15 = $t29;
$t30 = __loadI64($l6 + 584);
$l16 = (int)(($l15 < -6917529027641081856));
$t31 = ((($l16) ? ((__shru64($l15, 56)) & 31) : $t30) !== $l9);
if ($t31) { break 1; }
do {
$t32 = ($l9 === 0);
if ($t32) { break 1; }
$t33 = __loadI32($l6 + 576);
$t34 = F21::run(($l16) ? (($l6 + 576) & 0xFFFFFFFF) : $t33, $l7, ($l9 & 0xFFFFFFFF));
$t35 = $t34;
if ($t35) { break 2; }
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 952) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF, 920);
F446::run(($l2 + 952) & 0xFFFFFFFF);
F552::run($l0, ($l2 + 952) & 0xFFFFFFFF);
break 3;
} while (false);
$t36 = __loadI328U($l0 + 6042);
$t37 = __loadI32($l0 + 5448);
$t38 = __loadF64($t37 + 864);
F551::run(($l2 + 1872) & 0xFFFFFFFF, $l13, ($l0 + 4424) & 0xFFFFFFFF, $l3, $l1, $t36, $t38, $l8);
__copy($__bloodpdfEngineM, $l12, ($l2 + 1872) & 0xFFFFFFFF, 920);
F446::run($l12);
__storeI328($l2 + 24, 1);
$t39 = __loadI64($l0 + 5480);
$l9 = $t39;
$t40 = !__ltu64($l5, $l9);
if ($t40) { break 3; }
$t41 = __loadI32($l0 + 5472);
$l6 = $t41;
do {
$t42 = __loadI64($l0 + 5488);
$t43 = ($t42 !== 0);
if ($t43) { break 1; }
__storeI64($l2 + 968, 0);
__storeI64($l2 + 960, $l9);
__storeI32($l2 + 956, 0);
__storeI32($l2 + 952, $l6);
F553::run(($l2 + 952) & 0xFFFFFFFF, $l9, $l9);
$t44 = __loadI32($l2 + 952);
$l6 = $t44;
$t45 = __loadI64($l2 + 960);
$l5 = $t45;
$t46 = __loadI64($l2 + 968);
__storeI64($l0 + 5488, $t46);
__storeI64($l0 + 5480, $l5);
__storeI32($l0 + 5476, 0);
__storeI32($l0 + 5472, $l6);
} while (false);
do {
$l6 = ($l6 + (__mul32($l14, 928))) & 0xFFFFFFFF;
$t47 = __loadI328U($l6);
$t48 = ($t47 !== 1);
if ($t48) { break 1; }
F554::run($l6);
} while (false);
__copy($__bloodpdfEngineM, $l6, ($l2 + 24) & 0xFFFFFFFF, 928);
} while (false);
F552::run($l0, ($l2 + 1872) & 0xFFFFFFFF);
} while (false);
__storeI32($l0 + 5992, $l3);
$t49 = __loadI64($l1);
__storeI64($l2, $t49);
$t50 = __loadI64($l1 + 8);
__storeI64($l2 + 8, $t50);
$t51 = __loadI64($l1 + 16);
$l5 = $t51;
__storeI64($l2 + 16, $l5);
do {
do {
$t52 = ($l5 > 0);
if ($t52) { break 1; }
$t53 = ($l5 !== -5764607523034234880);
if ($t53) { break 2; }
} while (false);
F73::run($l2);
} while (false);
do {
$t54 = __loadI64($l0 + 5512);
$t55 = ($t54 < 1);
if ($t55) { break 1; }
F64::run($l4);
} while (false);
$t56 = __loadI64($l2 + 16);
__storeI64($l4 + 16, $t56);
$t57 = __loadI64($l2 + 8);
__storeI64($l4 + 8, $t57);
$t58 = __loadI64($l2);
__storeI64($l4, $t58);
__storeI328($l0 + 6037, 0);
__storeI32($l0 + 5996, $l8);
__storeI3216($l0 + 6038, 1);
$t59 = __loadF64($l0 + 5936);
__storeF64($l0 + 5928, $t59);
do {
do {
$t60 = $l11;
if ($t60) { break 1; }
$t61 = __loadI64($l0 + 5456);
$t62 = !__ltu64($l10, $t61);
if ($t62) { break 2; }
$t63 = __loadI32($l0 + 5448);
$t64 = __loadI328U((((($t63 + (__mul32($l3, 920))) & 0xFFFFFFFF) + 563) & 0xFFFFFFFF));
$t65 = ($t64 !== 1);
if ($t65) { break 1; }
__storeI32($l0 + 6024, 0);
} while (false);
do {
$t66 = __loadI64($l0 + 5840);
$l5 = $t66;
$t67 = ($l5 === 0);
if ($t67) { break 1; }
__storeI64($l0 + 5840, 0);
$t68 = __loadI32($l0 + 5832);
$l6 = $t68;
__storeI64($l0 + 5832, 0);
$t69 = __loadI64($l0 + 5848);
$l9 = $t69;
__storeI64($l0 + 5848, 0);
$t70 = __loadI32($l0 + 5992);
F555::run($l0, $l6, $l5, $t70, 1);
$t71 = ($l9 === 0);
if ($t71) { break 1; }
F85::run($l6);
} while (false);
$t72 = __loadI64($l0 + 5528);
$l9 = $t72;
$t73 = ($l9 === 0);
if ($t73) { break 6; }
$t74 = __loadI32($l0 + 5520);
$l13 = $t74;
$l3 = ($l0 + 5520) & 0xFFFFFFFF;
__storeI64($l3, 0);
__storeI64($l3 + 8, 0);
$t75 = __loadI64($l0 + 5536);
$l10 = $t75;
__storeI64($l3 + 16, 0);
$l6 = ($l13 + 120) & 0xFFFFFFFF;
$l17 = 0.0;
$l5 = $l9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t76 = ($l5 === 0);
if ($t76) { break 2; }
$l5 = __add64($l5, -1);
$t77 = __loadF64($l6);
$t78 = F157::run($l17, $t77);
$l17 = $t78;
$l6 = ($l6 + 128) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t79 = F417::run($l0);
$l18 = $t79 + (0.5);
$l19 = 1.0E+18;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = ($l13 + (((($l5 & 0xFFFFFFFF)) << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t80 = ($l9 === $l5);
if ($t80) { break 2; }
$l5 = __add64($l5, 1);
do {
do {
$t81 = __loadI328U($l6);
$t82 = ($t81 === 0);
if ($t82) { break 1; }
$t83 = __loadF64((($l6 + 120) & 0xFFFFFFFF));
$l20 = $t83 - $l17;
$t84 = (((int)(($l20 > (0.05)))) === 0);
if ($t84) { break 1; }
$t85 = __loadF64((($l6 + 32) & 0xFFFFFFFF));
$t86 = (($l20 + $t85) > $l18);
if ($t86) { break 2; }
} while (false);
$l6 = ($l6 + 128) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t87 = F157::run($l19, $l20);
$l19 = $t87;
continue 2;
} while (false);
break;
}
$l8 = ($l0 + 5424) & 0xFFFFFFFF;
$l11 = ($l0 + 4704) & 0xFFFFFFFF;
$l18 = $l19 + (-0.05);
$l1 = ($l2 + 3016) & 0xFFFFFFFF;
$l7 = ($l2 + 2800) & 0xFFFFFFFF;
$t88 = __loadI32($l0 + 5992);
$l4 = $t88;
$l5 = $l9;
$l6 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t89 = ($l5 === 0);
if ($t89) { break 1; }
__copy($__bloodpdfEngineM, ($l2 + 3008) & 0xFFFFFFFF, $l6, 128);
do {
$t90 = ($l10 !== 0);
if ($t90) { break 1; }
F556::run(($l2 + 3008) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 952) & 0xFFFFFFFF, ($l2 + 3008) & 0xFFFFFFFF, 128);
$t91 = __loadI328U($l2 + 952);
$l14 = $t91;
__storeI328($l2 + 952, 0);
$t92 = ($l14 === 0);
if ($t92) { break 2; }
$t93 = __loadF64($l2 + 1072);
$l20 = $t93;
__copy($__bloodpdfEngineM, ($l2 + 2904) & 0xFFFFFFFF, $l1, 104);
do {
$l20 = $l20 - $l17;
$t94 = (((int)(($l20 >= $l18))) === 0);
if ($t94) { break 1; }
__copy($__bloodpdfEngineM, $l7, $l1, 104);
$t95 = __loadF64($l2 + 1064);
$l21 = $t95;
F557::run(($l2 + 952) & 0xFFFFFFFF);
$t96 = F68::run($l3, 128, 1286043915);
$l14 = $t96;
__storeI328($l14, 1);
__copy($__bloodpdfEngineM, ($l14 + 1) & 0xFFFFFFFF, ($l2 + 2793) & 0xFFFFFFFF, 111);
__storeF64($l14 + 120, $l20 - $l19);
__storeF64($l14 + 112, $l21);
break 4;
} while (false);
$t97 = F558::run($l0);
$l21 = $t97;
$t98 = __loadF64($l2 + 1064);
$l22 = $t98;
F557::run(($l2 + 952) & 0xFFFFFFFF);
$t99 = F411::run($l0);
$t100 = __loadF64($l0 + 5928);
$t101 = __loadF64($l2 + 2912);
F559::run(($l2 + 2904) & 0xFFFFFFFF, $l21 + $l22, ($l20 + ($t99 + $t100)) - $t101, $l11, $l8);
F560::run($l0, ($l2 + 2904) & 0xFFFFFFFF, $l4);
F561::run($l0, $l4, ($l2 + 2904) & 0xFFFFFFFF);
break 3;
} while (false);
$t102 = __loadI64(0 + 1298392);
$l5 = $t102;
$l15 = $l5 & 4294967295;
__storeI64(0 + 1298392, ((($l15 === 4294967295)) ? 4294967295 : (__add64($l15, 1))) | ($l5 & -4294967296));
F429::run($l13, ($l13) ? ((($l10 === 0)) ? $l9 : 0) : $l9, $l10);
__storeI6432(0 + 1298392, $l5);
break 9;
} while (false);
F557::run(($l2 + 952) & 0xFFFFFFFF);
} while (false);
$l5 = __add64($l5, -1);
$l6 = ($l6 + 128) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(1754789626, 128);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1754789626, 82);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1754789626, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1754789626, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1754789626, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l2 + 3136) & 0xFFFFFFFF;
}
}
