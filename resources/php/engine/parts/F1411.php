<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1411 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0.0;
$l1 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F1412::run(($l1 + 312) & 0xFFFFFFFF, $l0);
do {
do {
do {
do {
$t0 = __loadI64($l1 + 320);
$l2 = $t0;
$t1 = !__ltu64((__add64($l2, -6)), -2);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 312);
$t3 = __loadI64($l1 + 328);
F69::run($t2, $l2, $t3);
break 2;
} while (false);
__storeI64($l1 + 280, 0);
__storeI64($l1 + 272, 78);
__storeI32($l1 + 268, 0);
__storeI32($l1 + 264, 299952);
$t4 = __loadI32($l1 + 312);
$l0 = $t4;
F60::run(($l1 + 216) & 0xFFFFFFFF, $l0);
$t5 = __loadI64($l1 + 232);
$l3 = $t5;
__storeI64($l1 + 256, $l3);
$t6 = __loadI64($l1 + 224);
__storeI64($l1 + 248, $t6);
$t7 = __loadI64($l1 + 216);
__storeI64($l1 + 240, $t7);
$t8 = F58::run(($l1 + 264) & 0xFFFFFFFF, ($l1 + 240) & 0xFFFFFFFF);
$l4 = $t8;
do {
$t9 = ($l3 < 1);
if ($t9) { break 1; }
F61::run(($l1 + 240) & 0xFFFFFFFF);
} while (false);
do {
$t10 = (__s32($l4) > __s32(4294967295));
if ($t10) { break 1; }
$t11 = __loadI64($l1 + 328);
F69::run($l0, $l2, $t11);
break 2;
} while (false);
F1048::run(($l1 + 288) & 0xFFFFFFFF, ($l0 + 24) & 0xFFFFFFFF);
do {
$t12 = __loadI328U($l1 + 288);
$t13 = ($t12 === 1);
if ($t13) { break 1; }
$t14 = __loadI64($l1 + 328);
F69::run($l0, $l2, $t14);
break 2;
} while (false);
$t15 = __loadI328U($l1 + 304);
$l5 = $t15;
$t16 = __loadF64($l1 + 296);
$l6 = $t16;
F1048::run(($l1 + 288) & 0xFFFFFFFF, ($l0 + 48) & 0xFFFFFFFF);
do {
$t17 = __loadI328U($l1 + 288);
$t18 = ($t17 === 1);
if ($t18) { break 1; }
$t19 = __loadI64($l1 + 328);
F69::run($l0, $l2, $t19);
break 2;
} while (false);
$t20 = __loadI328U($l1 + 304);
$l7 = $t20;
$t21 = __loadF64($l1 + 296);
$l8 = $t21;
F1048::run(($l1 + 288) & 0xFFFFFFFF, ($l0 + 72) & 0xFFFFFFFF);
$t22 = __loadI328U($l1 + 288);
$t23 = ($t22 === 1);
if ($t23) { break 2; }
$t24 = __loadI64($l1 + 328);
F69::run($l0, $l2, $t24);
} while (false);
$l2 = 0;
break 2;
} while (false);
$t25 = __loadI328U($l1 + 304);
$l9 = $t25;
$t26 = __loadF64($l1 + 296);
$l10 = $t26;
do {
do {
$t27 = ($l2 !== 5);
if ($t27) { break 1; }
F1046::run(($l1 + 200) & 0xFFFFFFFF, ($l0 + 96) & 0xFFFFFFFF);
$t28 = __loadI64($l1 + 208);
$l11 = $t28;
$t29 = __loadI64($l1 + 200);
$l3 = $t29;
$t30 = __loadI64($l1 + 328);
F69::run($l0, 5, $t30);
$l2 = 0;
$t31 = ($l3 !== 1);
if ($t31) { break 3; }
$l12 = \unpack('e', \pack('q', $l11))[1];
break 2;
} while (false);
$t32 = __loadI64($l1 + 328);
F69::run($l0, $l2, $t32);
$l12 = 1.0;
} while (false);
$l10 = ($l9 & 1) ? (__fdiv($l10, (100.0))) : $l10;
$l8 = ($l7 & 1) ? (__fdiv($l8, (100.0))) : $l8;
$l6 = ($l5 & 1) ? (__fdiv($l6, (100.0))) : $l6;
$l0 = 0;
$l2 = 0;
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
$t33 = $l4;
if ($t33 === 0) { break 2; } elseif ($t33 === 1) { break 3; } elseif ($t33 === 2) { break 4; } elseif ($t33 === 3) { break 5; } elseif ($t33 === 4) { break 6; } elseif ($t33 === 5) { break 7; } elseif ($t33 === 6) { break 1; } elseif ($t33 === 7) { break 1; } elseif ($t33 === 8) { break 8; } else { break 13; }
} while (false);
F1413::run(($l1 + 128) & 0xFFFFFFFF, $l6, $l8, $l10);
$t34 = __loadF64($l1 + 128);
$t35 = __loadF64($l1 + 136);
$t36 = __loadF64($l1 + 144);
F1414::run(($l1 + 288) & 0xFFFFFFFF, $t34, $t35, $t36, $l12);
break 10;
} while (false);
$t37 = F1049::run($l6 * (255.0));
$l0 = $t37;
$t38 = F1049::run($l8 * (255.0));
$l4 = $t38;
$t39 = F1049::run($l10 * (255.0));
$l5 = $t39;
$t40 = F1049::run($l12 * (255.0));
$l0 = (((($t40 << (24 & 31)) & 0xFFFFFFFF) | ((($l5 & 255) << (16 & 31)) & 0xFFFFFFFF)) | ((($l4 & 255) << (8 & 31)) & 0xFFFFFFFF)) | ($l0 & 255);
break 10;
} while (false);
F1414::run(($l1 + 288) & 0xFFFFFFFF, $l6, $l8, $l10, $l12);
break 8;
} while (false);
$t41 = F1415::run($l6);
$l6 = $t41;
$t42 = F1415::run($l8);
$l8 = $t42;
$t43 = F1415::run($l10);
$l10 = $t43;
F1413::run(($l1 + 8) & 0xFFFFFFFF, (($l6 * (0.4865709486482162)) + ($l8 * (0.26566769316909306))) + ($l10 * (0.1982172852343625)), (($l6 * (0.2289745640697488)) + ($l8 * (0.6917385218365064))) + ($l10 * (0.079286914093745)), (($l6 * (0.0)) + ($l8 * (0.04511338185890264))) + ($l10 * (1.043944368900976)));
$t44 = __loadF64($l1 + 8);
$t45 = __loadF64($l1 + 16);
$t46 = __loadF64($l1 + 24);
F1414::run(($l1 + 288) & 0xFFFFFFFF, $t44, $t45, $t46, $l12);
break 7;
} while (false);
$t47 = (((int)(($l6 < (0.0)))) === 0);
if ($t47) { break 4; }
$t48 = F212::run(-$l6, 2.19921875);
$l6 = -$t48;
break 5;
} while (false);
$t49 = F1416::run($l6);
$l6 = $t49;
$t50 = F1416::run($l8);
$l8 = $t50;
$t51 = F1416::run($l10);
$l10 = $t51;
F1417::run(($l1 + 80) & 0xFFFFFFFF, (($l6 * (0.7977604896723027)) + ($l8 * (0.13518583717574031))) + ($l10 * (0.0313493495815248)), (($l6 * (0.2880711282292934)) + ($l8 * (0.7118432178101014))) + ($l10 * (8.565396060525902E-5)), (($l6 * (0.0)) + ($l8 * (0.0))) + ($l10 * (0.8251046025104601)));
$t52 = __loadF64($l1 + 80);
$t53 = __loadF64($l1 + 88);
$t54 = __loadF64($l1 + 96);
F1413::run(($l1 + 56) & 0xFFFFFFFF, $t52, $t53, $t54);
$t55 = __loadF64($l1 + 56);
$t56 = __loadF64($l1 + 64);
$t57 = __loadF64($l1 + 72);
F1414::run(($l1 + 288) & 0xFFFFFFFF, $t55, $t56, $t57, $l12);
break 5;
} while (false);
$t58 = F1418::run($l6);
$l6 = $t58;
$t59 = F1418::run($l8);
$l8 = $t59;
$t60 = F1418::run($l10);
$l10 = $t60;
F1413::run(($l1 + 104) & 0xFFFFFFFF, (($l6 * (0.6369580483012914)) + ($l8 * (0.14461690358620832))) + ($l10 * (0.1688809751641721)), (($l6 * (0.2627002120112671)) + ($l8 * (0.6779980715188708))) + ($l10 * (0.05930171646986196)), (($l6 * (0.0)) + ($l8 * (0.028072693049087428))) + ($l10 * (1.060985057710791)));
$t61 = __loadF64($l1 + 104);
$t62 = __loadF64($l1 + 112);
$t63 = __loadF64($l1 + 120);
F1414::run(($l1 + 288) & 0xFFFFFFFF, $t61, $t62, $t63, $l12);
break 4;
} while (false);
F1417::run(($l1 + 176) & 0xFFFFFFFF, $l6, $l8, $l10);
$t64 = __loadF64($l1 + 176);
$t65 = __loadF64($l1 + 184);
$t66 = __loadF64($l1 + 192);
F1413::run(($l1 + 152) & 0xFFFFFFFF, $t64, $t65, $t66);
$t67 = __loadF64($l1 + 152);
$t68 = __loadF64($l1 + 160);
$t69 = __loadF64($l1 + 168);
F1414::run(($l1 + 288) & 0xFFFFFFFF, $t67, $t68, $t69, $l12);
break 3;
} while (false);
$t70 = F212::run($l6, 2.19921875);
$l6 = $t70;
} while (false);
do {
do {
$t71 = (((int)(($l8 < (0.0)))) === 0);
if ($t71) { break 1; }
$t72 = F212::run(-$l8, 2.19921875);
$l8 = -$t72;
break 2;
} while (false);
$t73 = F212::run($l8, 2.19921875);
$l8 = $t73;
} while (false);
do {
do {
$t74 = (((int)(($l10 < (0.0)))) === 0);
if ($t74) { break 1; }
$t75 = F212::run(-$l10, 2.19921875);
$l10 = -$t75;
break 2;
} while (false);
$t76 = F212::run($l10, 2.19921875);
$l10 = $t76;
} while (false);
F1413::run(($l1 + 32) & 0xFFFFFFFF, (($l6 * (0.5766690429101305)) + ($l8 * (0.1855582379065463))) + ($l10 * (0.1882286462349947)), (($l6 * (0.29734497525053605)) + ($l8 * (0.6273635662554661))) + ($l10 * (0.07529145849399788)), (($l6 * (0.02703136138641234)) + ($l8 * (0.07068885253582723))) + ($l10 * (0.9913375368376388)));
$t77 = __loadF64($l1 + 32);
$t78 = __loadF64($l1 + 40);
$t79 = __loadF64($l1 + 48);
F1414::run(($l1 + 288) & 0xFFFFFFFF, $t77, $t78, $t79, $l12);
} while (false);
$t80 = __loadI32($l1 + 288);
$l0 = $t80;
} while (false);
$l2 = 1;
} while (false);
$l2 = ($l0 << (8 & 63)) | $l2;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 336) & 0xFFFFFFFF;
return $l2;
}
}
