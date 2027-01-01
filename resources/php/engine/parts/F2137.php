<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2137 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F2138::run(($l2 + 312) & 0xFFFFFFFF, $l1);
do {
do {
$t0 = __loadI64($l2 + 320);
$l3 = $t0;
$t1 = !__ltu64((__add64($l3, -6)), -2);
if ($t1) { break 1; }
$t2 = __loadI32($l2 + 312);
$t3 = __loadI64($l2 + 328);
F347::run($t2, $l3, $t3);
__storeI328($l0, 0);
break 2;
} while (false);
__storeI64($l2 + 280, 0);
__storeI64($l2 + 272, 78);
__storeI32($l2 + 268, 0);
__storeI32($l2 + 264, 1086984);
$t4 = __loadI32($l2 + 312);
$l1 = $t4;
F831::run(($l2 + 216) & 0xFFFFFFFF, $l1);
$t5 = __loadI64($l2 + 232);
$l4 = $t5;
__storeI64($l2 + 256, $l4);
$t6 = __loadI64($l2 + 224);
__storeI64($l2 + 248, $t6);
$t7 = __loadI64($l2 + 216);
__storeI64($l2 + 240, $t7);
$t8 = F63::run(($l2 + 264) & 0xFFFFFFFF, ($l2 + 240) & 0xFFFFFFFF);
$l5 = $t8;
do {
$t9 = ($l4 < 1);
if ($t9) { break 1; }
F64::run(($l2 + 240) & 0xFFFFFFFF);
} while (false);
do {
$t10 = (__s32($l5) > __s32(4294967295));
if ($t10) { break 1; }
$t11 = __loadI64($l2 + 328);
F347::run($l1, $l3, $t11);
__storeI328($l0, 0);
break 2;
} while (false);
F833::run(($l2 + 288) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
do {
$t12 = __loadI328U($l2 + 288);
$t13 = ($t12 === 1);
if ($t13) { break 1; }
$t14 = __loadI64($l2 + 328);
F347::run($l1, $l3, $t14);
__storeI328($l0, 0);
break 2;
} while (false);
$t15 = __loadI328U($l2 + 304);
$l6 = $t15;
$t16 = __loadF64($l2 + 296);
$l7 = $t16;
F833::run(($l2 + 288) & 0xFFFFFFFF, ($l1 + 48) & 0xFFFFFFFF);
do {
$t17 = __loadI328U($l2 + 288);
$t18 = ($t17 === 1);
if ($t18) { break 1; }
$t19 = __loadI64($l2 + 328);
F347::run($l1, $l3, $t19);
__storeI328($l0, 0);
break 2;
} while (false);
$t20 = __loadI328U($l2 + 304);
$l8 = $t20;
$t21 = __loadF64($l2 + 296);
$l9 = $t21;
F833::run(($l2 + 288) & 0xFFFFFFFF, ($l1 + 72) & 0xFFFFFFFF);
do {
$t22 = __loadI328U($l2 + 288);
$t23 = ($t22 === 1);
if ($t23) { break 1; }
$t24 = __loadI64($l2 + 328);
F347::run($l1, $l3, $t24);
__storeI328($l0, 0);
break 2;
} while (false);
$t25 = __loadI328U($l2 + 304);
$l10 = $t25;
$t26 = __loadF64($l2 + 296);
$l11 = $t26;
do {
do {
$t27 = ($l3 !== 5);
if ($t27) { break 1; }
F2139::run(($l2 + 200) & 0xFFFFFFFF, ($l1 + 96) & 0xFFFFFFFF);
$t28 = __loadI64($l2 + 208);
$l3 = $t28;
$t29 = __loadI64($l2 + 200);
$l4 = $t29;
$t30 = __loadI64($l2 + 328);
F347::run($l1, 5, $t30);
$t31 = ($l4 === 1);
if ($t31) { break 2; }
__storeI328($l0, 0);
break 3;
} while (false);
$t32 = __loadI64($l2 + 328);
F347::run($l1, $l3, $t32);
$l3 = 4607182418800017408;
} while (false);
$l11 = ($l10 & 1) ? (__fdiv($l11, (100.0))) : $l11;
$l9 = ($l8 & 1) ? (__fdiv($l9, (100.0))) : $l9;
$l7 = ($l6 & 1) ? (__fdiv($l7, (100.0))) : $l7;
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
$t33 = $l5;
if ($t33 === 0) { break 2; } elseif ($t33 === 1) { break 3; } elseif ($t33 === 2) { break 4; } elseif ($t33 === 3) { break 5; } elseif ($t33 === 4) { break 6; } elseif ($t33 === 5) { break 7; } elseif ($t33 === 6) { break 1; } elseif ($t33 === 7) { break 1; } elseif ($t33 === 8) { break 8; } else { break 9; }
} while (false);
F1969::run(($l2 + 128) & 0xFFFFFFFF, $l7, $l9, $l11);
$t34 = __loadF64($l2 + 128);
$l7 = $t34;
$t35 = __loadF64($l2 + 136);
$l9 = $t35;
$t36 = __loadF64($l2 + 144);
$l11 = $t36;
__storeI328($l0 + 40, 0);
__storeI64($l0 + 32, $l3);
__storeF64($l0 + 24, $l11);
__storeF64($l0 + 16, $l9);
__storeF64($l0 + 8, $l7);
__storeI328($l0, 1);
break 11;
} while (false);
__storeI328($l0 + 40, 1);
__storeI64($l0 + 32, $l3);
__storeF64($l0 + 24, $l11);
__storeF64($l0 + 16, $l9);
__storeF64($l0 + 8, $l7);
__storeI328($l0, 1);
break 10;
} while (false);
__storeI328($l0 + 40, 0);
__storeI64($l0 + 32, $l3);
__storeF64($l0 + 24, $l11);
__storeF64($l0 + 16, $l9);
__storeF64($l0 + 8, $l7);
__storeI328($l0, 1);
break 9;
} while (false);
$t37 = F1620::run($l7);
$l7 = $t37;
$t38 = F1620::run($l9);
$l9 = $t38;
$t39 = F1620::run($l11);
$l11 = $t39;
F1969::run(($l2 + 8) & 0xFFFFFFFF, (($l7 * (0.4865709486482162)) + ($l9 * (0.26566769316909306))) + ($l11 * (0.1982172852343625)), (($l7 * (0.2289745640697488)) + ($l9 * (0.6917385218365064))) + ($l11 * (0.079286914093745)), (($l7 * (0.0)) + ($l9 * (0.04511338185890264))) + ($l11 * (1.043944368900976)));
$t40 = __loadF64($l2 + 8);
$l7 = $t40;
$t41 = __loadF64($l2 + 16);
$l9 = $t41;
$t42 = __loadF64($l2 + 24);
$l11 = $t42;
__storeI328($l0 + 40, 0);
__storeI64($l0 + 32, $l3);
__storeF64($l0 + 24, $l11);
__storeF64($l0 + 16, $l9);
__storeF64($l0 + 8, $l7);
__storeI328($l0, 1);
break 8;
} while (false);
$t43 = (((int)(($l7 < (0.0)))) === 0);
if ($t43) { break 5; }
$t44 = F1621::run(-$l7, 2.19921875);
$l7 = -$t44;
break 6;
} while (false);
$t45 = F2148::run($l7);
$l7 = $t45;
$t46 = F2148::run($l9);
$l9 = $t46;
$t47 = F2148::run($l11);
$l11 = $t47;
F1971::run(($l2 + 80) & 0xFFFFFFFF, (($l7 * (0.7977604896723027)) + ($l9 * (0.13518583717574031))) + ($l11 * (0.0313493495815248)), (($l7 * (0.2880711282292934)) + ($l9 * (0.7118432178101014))) + ($l11 * (8.565396060525902E-5)), (($l7 * (0.0)) + ($l9 * (0.0))) + ($l11 * (0.8251046025104601)));
$t48 = __loadF64($l2 + 80);
$t49 = __loadF64($l2 + 88);
$t50 = __loadF64($l2 + 96);
F1969::run(($l2 + 56) & 0xFFFFFFFF, $t48, $t49, $t50);
$t51 = __loadF64($l2 + 56);
$l7 = $t51;
$t52 = __loadF64($l2 + 64);
$l9 = $t52;
$t53 = __loadF64($l2 + 72);
$l11 = $t53;
__storeI328($l0 + 40, 0);
__storeI64($l0 + 32, $l3);
__storeF64($l0 + 24, $l11);
__storeF64($l0 + 16, $l9);
__storeF64($l0 + 8, $l7);
__storeI328($l0, 1);
break 6;
} while (false);
$t54 = F2149::run($l7);
$l7 = $t54;
$t55 = F2149::run($l9);
$l9 = $t55;
$t56 = F2149::run($l11);
$l11 = $t56;
F1969::run(($l2 + 104) & 0xFFFFFFFF, (($l7 * (0.6369580483012914)) + ($l9 * (0.14461690358620832))) + ($l11 * (0.1688809751641721)), (($l7 * (0.2627002120112671)) + ($l9 * (0.6779980715188708))) + ($l11 * (0.05930171646986196)), (($l7 * (0.0)) + ($l9 * (0.028072693049087428))) + ($l11 * (1.060985057710791)));
$t57 = __loadF64($l2 + 104);
$l7 = $t57;
$t58 = __loadF64($l2 + 112);
$l9 = $t58;
$t59 = __loadF64($l2 + 120);
$l11 = $t59;
__storeI328($l0 + 40, 0);
__storeI64($l0 + 32, $l3);
__storeF64($l0 + 24, $l11);
__storeF64($l0 + 16, $l9);
__storeF64($l0 + 8, $l7);
__storeI328($l0, 1);
break 5;
} while (false);
F1971::run(($l2 + 176) & 0xFFFFFFFF, $l7, $l9, $l11);
$t60 = __loadF64($l2 + 176);
$t61 = __loadF64($l2 + 184);
$t62 = __loadF64($l2 + 192);
F1969::run(($l2 + 152) & 0xFFFFFFFF, $t60, $t61, $t62);
$t63 = __loadF64($l2 + 152);
$l7 = $t63;
$t64 = __loadF64($l2 + 160);
$l9 = $t64;
$t65 = __loadF64($l2 + 168);
$l11 = $t65;
__storeI328($l0 + 40, 0);
__storeI64($l0 + 32, $l3);
__storeF64($l0 + 24, $l11);
__storeF64($l0 + 16, $l9);
__storeF64($l0 + 8, $l7);
__storeI328($l0, 1);
break 4;
} while (false);
__storeI328($l0, 0);
break 3;
} while (false);
$t66 = F1621::run($l7, 2.19921875);
$l7 = $t66;
} while (false);
do {
do {
$t67 = (((int)(($l9 < (0.0)))) === 0);
if ($t67) { break 1; }
$t68 = F1621::run(-$l9, 2.19921875);
$l9 = -$t68;
break 2;
} while (false);
$t69 = F1621::run($l9, 2.19921875);
$l9 = $t69;
} while (false);
do {
do {
$t70 = (((int)(($l11 < (0.0)))) === 0);
if ($t70) { break 1; }
$t71 = F1621::run(-$l11, 2.19921875);
$l11 = -$t71;
break 2;
} while (false);
$t72 = F1621::run($l11, 2.19921875);
$l11 = $t72;
} while (false);
F1969::run(($l2 + 32) & 0xFFFFFFFF, (($l7 * (0.5766690429101305)) + ($l9 * (0.1855582379065463))) + ($l11 * (0.1882286462349947)), (($l7 * (0.29734497525053605)) + ($l9 * (0.6273635662554661))) + ($l11 * (0.07529145849399788)), (($l7 * (0.02703136138641234)) + ($l9 * (0.07068885253582723))) + ($l11 * (0.9913375368376388)));
$t73 = __loadF64($l2 + 32);
$l7 = $t73;
$t74 = __loadF64($l2 + 40);
$l9 = $t74;
$t75 = __loadF64($l2 + 48);
$l11 = $t75;
__storeI328($l0 + 40, 0);
__storeI64($l0 + 32, $l3);
__storeF64($l0 + 24, $l11);
__storeF64($l0 + 16, $l9);
__storeF64($l0 + 8, $l7);
__storeI328($l0, 1);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 336) & 0xFFFFFFFF;
}
}
