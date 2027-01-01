<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2482 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 72, 0);
__storeI64($l2 + 64, 0);
__storeI64($l2 + 56, 0);
$t0 = __loadI6432S($l1 + 52);
F1978::run(($l2 + 56) & 0xFFFFFFFF, $t0);
F98::run(($l2 + 56) & 0xFFFFFFFF, 1093906, 3);
$t1 = __loadI6432S($l1 + 56);
$t2 = __loadI6432S($l1 + 60);
$t3 = __loadI6432S($l1 + 64);
$t4 = __loadI6432S($l1 + 68);
F1977::run(($l2 + 56) & 0xFFFFFFFF, $t1, $t2, $t3, $t4);
F98::run(($l2 + 56) & 0xFFFFFFFF, 1097070, 4);
do {
$t5 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$l3 = $t5;
$t6 = ($l3 === 0);
if ($t6) { break 1; }
__storeI64($l2 + 128, 0);
__storeI64($l2 + 136, 0);
__storeI64($l2 + 144, 0);
$t7 = __loadI32($l1);
$l4 = $t7;
__storeI64($l2 + 152, 0);
__storeI64($l2 + 160, 0);
__storeI64($l2 + 168, 0);
$l5 = 0.0;
$l6 = 0;
$l7 = $l3;
$l1 = $l4;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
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
$t8 = ($l7 === 0);
if ($t8) { break 1; }
do {
do {
do {
do {
$t9 = __loadI328U($l1);
$t10 = $t9;
if ($t10 === 0) { break 2; } elseif ($t10 === 1) { break 3; } elseif ($t10 === 2) { break 4; } elseif ($t10 === 3) { break 1; } else { break 2; }
} while (false);
do {
$t11 = (($l6 & 1) === 0);
if ($t11) { break 1; }
F2489::run(($l2 + 128) & 0xFFFFFFFF, $l8, $l5, $l10, $l9);
} while (false);
$l6 = 0;
$t12 = __loadI64($l2 + 136);
$t13 = ($t12 === 0);
if ($t13) { break 11; }
$t14 = F74::run(($l2 + 152) & 0xFFFFFFFF, 24, 1028080867);
$l11 = $t14;
$t15 = __loadI64($l2 + 144);
__storeI64($l11 + 16, $t15);
$t16 = __loadI64($l2 + 136);
__storeI64($l11 + 8, $t16);
$t17 = __loadI64($l2 + 128);
__storeI64($l11, $t17);
__storeI64($l2 + 128, 0);
__storeI64($l2 + 136, 0);
__storeI64($l2 + 144, 0);
break 11;
} while (false);
$t18 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
$l5 = $t18;
$t19 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$l8 = $t19;
$l6 = 1;
$t20 = __loadI64($l2 + 136);
$t21 = (((int)(($t20 === 0))) === 0);
if ($t21) { break 8; }
break 9;
} while (false);
$t22 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
$l12 = $t22;
$t23 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$l13 = $t23;
$t24 = $l6 & 1;
if ($t24) { break 5; }
$l6 = 0;
break 6;
} while (false);
$t25 = __loadF64((($l1 + 48) & 0xFFFFFFFF));
$l12 = $t25;
$t26 = __loadF64((($l1 + 40) & 0xFFFFFFFF));
$l13 = $t26;
$t27 = $l6 & 1;
if ($t27) { break 2; }
$l6 = 0;
break 3;
} while (false);
do {
do {
$t28 = __loadI64($l2 + 136);
$t29 = ($t28 === 0);
if ($t29) { break 1; }
$t30 = F74::run(($l2 + 152) & 0xFFFFFFFF, 24, 1028080867);
$l1 = $t30;
$t31 = __loadI64($l2 + 144);
__storeI64($l1 + 16, $t31);
$t32 = __loadI64($l2 + 136);
__storeI64($l1 + 8, $t32);
$t33 = __loadI64($l2 + 128);
__storeI64($l1, $t33);
break 2;
} while (false);
$t34 = __loadI64($l2 + 144);
$t35 = ($t34 === 0);
if ($t35) { break 1; }
$t36 = __loadI6432U($l2 + 128);
F85::run($t36);
} while (false);
$l14 = 0;
$l15 = 0;
$l1 = 0;
$l7 = 0;
do {
$t37 = __loadI64($l2 + 160);
$l16 = $t37;
$t38 = ($l16 === 0);
if ($t38) { break 1; }
F78::run(($l2 + 32) & 0xFFFFFFFF, 0, 0, 0, 8, $l16, 0, 1028080867);
$t39 = __loadI32($l2 + 32);
$l1 = $t39;
$t40 = __loadI64($l2 + 48);
$l7 = $t40;
$l15 = $l16;
} while (false);
__storeI64($l2 + 120, $l7);
__storeI64($l2 + 112, 0);
__storeI32($l2 + 108, 0);
__storeI32($l2 + 104, $l1);
$l8 = 0.0;
$t41 = __loadI32($l2 + 152);
$l17 = $t41;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t42 = ($l14 === $l15);
if ($t42) { break 2; }
$l11 = ($l17 + (__mul32((($l14 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t43 = __loadI64((($l11 + 8) & 0xFFFFFFFF));
$l7 = $t43;
$l5 = 0.0;
$l6 = 56;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t44 = ($l7 === 0);
if ($t44) { break 2; }
$t45 = __loadI32($l11);
$l1 = ($t45 + $l6) & 0xFFFFFFFF;
$t46 = __loadF64((($l1 + 4294967240) & 0xFFFFFFFF));
$t47 = __loadF64($l1);
$t48 = __loadF64((($l1 + 4294967248) & 0xFFFFFFFF));
$t49 = __loadF64((($l1 + 4294967288) & 0xFFFFFFFF));
$l5 = $l5 + (($t46 * $t47) - ($t48 * $t49));
$l7 = __add64($l7, -1);
$l6 = ($l6 + 72) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t50 = F74::run(($l2 + 104) & 0xFFFFFFFF, 8, 1028080867);
__storeF64($t50, $l5);
$l8 = $l8 + $l5;
$l14 = __add64($l14, 1);
continue 1;
}
} while (false);
$l18 = (int)(($l8 <= (0.0)));
$l19 = ($l18) ? (1.0) : (-1.0);
$t51 = __loadI32($l2 + 104);
$l20 = $t51;
$t52 = __loadI64($l2 + 112);
$l21 = $t52;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t53 = ($l14 === $l16);
if ($t53) { break 1; }
$t54 = ($l14 !== $l21);
if ($t54) { break 2; }
F48::run(514040433, 186);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t55 = __loadI64($l2 + 120);
$t56 = ($t55 === 0);
if ($t56) { break 1; }
F85::run($l20);
} while (false);
$t57 = __loadI64($l2 + 168);
F2490::run($l17, $l16, $t57);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t58 = ($l3 === 0);
if ($t58) { break 3; }
do {
do {
do {
do {
do {
$t59 = __loadI328U($l4);
$t60 = $t59;
if ($t60 === 0) { break 1; } elseif ($t60 === 1) { break 2; } elseif ($t60 === 2) { break 3; } elseif ($t60 === 3) { break 4; } else { break 1; }
} while (false);
$t61 = __loadF64((($l4 + 8) & 0xFFFFFFFF));
$t62 = __loadF64((($l4 + 16) & 0xFFFFFFFF));
F1404::run(($l2 + 56) & 0xFFFFFFFF, $t61, $t62, 1244072);
break 4;
} while (false);
$t63 = __loadF64((($l4 + 8) & 0xFFFFFFFF));
$t64 = __loadF64((($l4 + 16) & 0xFFFFFFFF));
F1404::run(($l2 + 56) & 0xFFFFFFFF, $t63, $t64, 1243904);
break 3;
} while (false);
$t65 = __loadF64((($l4 + 48) & 0xFFFFFFFF));
$l5 = $t65;
$t66 = __loadF64((($l4 + 40) & 0xFFFFFFFF));
$l8 = $t66;
$t67 = __loadF64((($l4 + 32) & 0xFFFFFFFF));
$l13 = $t67;
$t68 = __loadF64((($l4 + 24) & 0xFFFFFFFF));
$l12 = $t68;
$t69 = __loadF64((($l4 + 8) & 0xFFFFFFFF));
$t70 = __loadF64((($l4 + 16) & 0xFFFFFFFF));
F1404::run(($l2 + 56) & 0xFFFFFFFF, $t69, $t70, 1243952);
F1404::run(($l2 + 56) & 0xFFFFFFFF, $l12, $l13, 1243952);
F1404::run(($l2 + 56) & 0xFFFFFFFF, $l8, $l5, 1244000);
break 2;
} while (false);
F98::run(($l2 + 56) & 0xFFFFFFFF, 1094169, 2);
} while (false);
$l3 = __add64($l3, -1);
$l4 = ($l4 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l1 = ($l14 & 0xFFFFFFFF);
$t71 = __loadF64((($l20 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l5 = $t71;
do {
do {
$t72 = ($l18 === 0);
if ($t72) { break 1; }
$l22 = (int)(($l5 <= (0.0)));
break 2;
} while (false);
$l22 = 0;
$t73 = (((int)(($l5 >= (0.0)))) === 0);
if ($t73) { break 1; }
$l22 = 1;
} while (false);
do {
do {
$l23 = ($l17 + (__mul32($l1, 24))) & 0xFFFFFFFF;
$l24 = ($l23 + 8) & 0xFFFFFFFF;
$t74 = __loadI64($l24);
$l15 = $t74;
$t75 = (((int)(($l15 === 0))) === 0);
if ($t75) { break 1; }
$l7 = 0;
$l1 = 0;
break 2;
} while (false);
F78::run(($l2 + 8) & 0xFFFFFFFF, 0, 0, 0, 72, $l15, 0, 1028080867);
$t76 = __loadI32($l2 + 8);
$l1 = $t76;
$t77 = __loadI64($l2 + 24);
$l7 = $t77;
} while (false);
$l14 = __add64($l14, 1);
__storeI64($l2 + 96, $l7);
__storeI64($l2 + 88, 0);
__storeI32($l2 + 84, 0);
__storeI32($l2 + 80, $l1);
$l7 = __add64($l15, -1);
$l6 = ((__mul32((($l15 & 0xFFFFFFFF)), 72)) + 4294967224) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t78 = ($l7 === -1);
if ($t78) { break 2; }
$t79 = __loadI64($l24);
$t80 = !__ltu64($l7, $t79);
if ($t80) { break 4; }
do {
do {
$t81 = __loadI32($l23);
$l1 = ($t81 + $l6) & 0xFFFFFFFF;
$t82 = __loadI328U((($l1 + 64) & 0xFFFFFFFF));
$t83 = ($t82 === 1);
if ($t83) { break 1; }
$l5 = 0.0;
$l11 = 0;
$l8 = 0.0;
$l13 = 0.0;
$l12 = 0.0;
break 2;
} while (false);
$t84 = __loadF64((($l1 + 24) & 0xFFFFFFFF));
$l12 = $t84;
$t85 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
$l13 = $t85;
$t86 = __loadF64((($l1 + 40) & 0xFFFFFFFF));
$l8 = $t86;
$t87 = __loadF64((($l1 + 32) & 0xFFFFFFFF));
$l5 = $t87;
$l11 = 1;
} while (false);
$t88 = __loadF64((($l1 + 48) & 0xFFFFFFFF));
$l9 = $t88;
$t89 = __loadF64((($l1 + 56) & 0xFFFFFFFF));
$l10 = $t89;
$t90 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$l25 = $t90;
$t91 = __loadF64($l1);
$l26 = $t91;
$t92 = F74::run(($l2 + 80) & 0xFFFFFFFF, 72, 1028080867);
$l1 = $t92;
__storeI328($l1 + 64, $l11);
__storeF64($l1 + 56, $l25);
__storeF64($l1 + 48, $l26);
__storeF64($l1 + 40, $l12);
__storeF64($l1 + 32, $l13);
__storeF64($l1 + 24, $l8);
__storeF64($l1 + 16, $l5);
__storeF64($l1 + 8, $l10);
__storeF64($l1, $l9);
$l6 = ($l6 + 4294967224) & 0xFFFFFFFF;
$l7 = __add64($l7, -1);
continue 1;
}
} while (false);
$t93 = $l22;
if ($t93) { break 3; }
$t94 = __loadI32($l2 + 80);
$l1 = $t94;
$t95 = __loadI64($l2 + 88);
$l7 = $t95;
F2491::run(($l2 + 56) & 0xFFFFFFFF, (($l7 === 0)) ? 1298368 : $l1, $l7, $l19);
$t96 = __loadI64($l2 + 96);
$t97 = (((int)(($t96 === 0))) === 0);
if ($t97) { break 4; }
break 5;
} while (false);
F98::run(($l2 + 56) & 0xFFFFFFFF, 1094222, 2);
break 14;
} while (false);
F48::run(514040433, 226);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t98 = __loadI32($l23);
$t99 = __loadI64($l24);
$l7 = $t99;
F2491::run(($l2 + 56) & 0xFFFFFFFF, (($l7 === 0)) ? 1298368 : $t98, $l7, $l19);
$t100 = __loadI32($l2 + 80);
$l1 = $t100;
$t101 = __loadI64($l2 + 88);
$l7 = $t101;
F2491::run(($l2 + 56) & 0xFFFFFFFF, (($l7 === 0)) ? 1298368 : $l1, $l7, $l19);
$t102 = __loadI64($l2 + 96);
$t103 = ($t102 === 0);
if ($t103) { continue 3; }
F85::run($l1);
continue 3;
} while (false);
F85::run($l1);
} while (false);
$t104 = __loadI32($l23);
$t105 = __loadI64($l24);
$l7 = $t105;
F2491::run(($l2 + 56) & 0xFFFFFFFF, (($l7 === 0)) ? 1298368 : $t104, $l7, $l19);
continue 1;
}
} while (false);
$t106 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$l25 = $t106;
$t107 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
$l26 = $t107;
$t108 = __loadF64((($l1 + 24) & 0xFFFFFFFF));
$l19 = $t108;
$t109 = __loadF64((($l1 + 32) & 0xFFFFFFFF));
$l27 = $t109;
$t110 = F283::run(($l2 + 128) & 0xFFFFFFFF, 72, 1028080867);
$l11 = $t110;
__storeF64($l11 + 56, $l12);
__storeF64($l11 + 48, $l13);
__storeF64($l11 + 40, $l27);
__storeF64($l11 + 32, $l19);
__storeF64($l11 + 24, $l26);
__storeF64($l11 + 16, $l25);
__storeF64($l11 + 8, $l5);
__storeF64($l11, $l8);
$l6 = 1;
__storeI328($l11 + 64, 1);
$t111 = __loadI64($l2 + 136);
__storeI64($l2 + 136, __add64($t111, 1));
} while (false);
$l5 = $l12;
$l8 = $l13;
break 5;
} while (false);
F2489::run(($l2 + 128) & 0xFFFFFFFF, $l8, $l5, $l13, $l12);
$l6 = 1;
} while (false);
$l5 = $l12;
$l8 = $l13;
break 3;
} while (false);
$t112 = F74::run(($l2 + 152) & 0xFFFFFFFF, 24, 1028080867);
$l11 = $t112;
$t113 = __loadI64($l2 + 144);
__storeI64($l11 + 16, $t113);
$t114 = __loadI64($l2 + 136);
__storeI64($l11 + 8, $t114);
$t115 = __loadI64($l2 + 128);
__storeI64($l11, $t115);
__storeI64($l2 + 128, 0);
__storeI64($l2 + 136, 0);
__storeI64($l2 + 144, 0);
} while (false);
$l9 = $l5;
$l10 = $l8;
} while (false);
$l7 = __add64($l7, -1);
$l1 = ($l1 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t116 = __loadI32($l2 + 56);
$l6 = $t116;
$t117 = __loadI64($l2 + 64);
$l7 = $t117;
$t118 = F1077::run($l0, 1097374, 0, (($l7 === 0)) ? 1298368 : $l6, $l7, 1);
$l1 = $t118;
do {
$t119 = __loadI64($l2 + 72);
$t120 = ($t119 === 0);
if ($t120) { break 1; }
F85::run($l6);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 176) & 0xFFFFFFFF;
return $l1;
}
}
