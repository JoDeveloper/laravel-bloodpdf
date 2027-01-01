<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2171 {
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
F2172::run(($l2 + 312) & 0xFFFFFFFF, $l1);
do {
do {
if (($addr = $l2 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
$t1 = !__ltu64(((\is_int($v64 = $l3 + -6) ? $v64 : __add64($l3, -6))), -2);
if ($t1) { break 1; }
if (($addr = $l2 + 312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t2, $l3, $t3);
__storeI328($l0, 0);
break 2;
} while (false);
__storeI64($l2 + 280, 0);
__storeI64($l2 + 272, 78);
__storeI32($l2 + 268, 0);
__storeI32($l2 + 264, 1086996);
if (($addr = $l2 + 312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t4;
F670::run(($l2 + 216) & 0xFFFFFFFF, $l1);
if (($addr = $l2 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t5;
__storeI64($l2 + 256, $l4);
if (($addr = $l2 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 248, $t6);
if (($addr = $l2 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 240, $t7);
$t8 = F63::run(($l2 + 264) & 0xFFFFFFFF, ($l2 + 240) & 0xFFFFFFFF);
$l5 = $t8;
do {
$t9 = ($l4 < 1);
if ($t9) { break 1; }
F64::run(($l2 + 240) & 0xFFFFFFFF);
} while (false);
do {
$t10 = (($l5 >= 0x80000000 ? $l5 - 0x100000000 : $l5) > __s32(4294967295));
if ($t10) { break 1; }
if (($addr = $l2 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l1, $l3, $t11);
__storeI328($l0, 0);
break 2;
} while (false);
F888::run(($l2 + 288) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 288) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$t13 = ($t12 === 1);
if ($t13) { break 1; }
if (($addr = $l2 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l1, $l3, $t14);
__storeI328($l0, 0);
break 2;
} while (false);
if (($addr = $l2 + 304) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t15;
if (($addr = $l2 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t16;
F888::run(($l2 + 288) & 0xFFFFFFFF, ($l1 + 48) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 288) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$t18 = ($t17 === 1);
if ($t18) { break 1; }
if (($addr = $l2 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l1, $l3, $t19);
__storeI328($l0, 0);
break 2;
} while (false);
if (($addr = $l2 + 304) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t20 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t20;
if (($addr = $l2 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t21;
F888::run(($l2 + 288) & 0xFFFFFFFF, ($l1 + 72) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 288) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t22 = \ord($__bloodpdfEngineM[$addr]);
$t23 = ($t22 === 1);
if ($t23) { break 1; }
if (($addr = $l2 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l1, $l3, $t24);
__storeI328($l0, 0);
break 2;
} while (false);
if (($addr = $l2 + 304) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t25 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t25;
if (($addr = $l2 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t26;
do {
do {
$t27 = ($l3 !== 5);
if ($t27) { break 1; }
F2173::run(($l2 + 200) & 0xFFFFFFFF, ($l1 + 96) & 0xFFFFFFFF);
if (($addr = $l2 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t28;
if (($addr = $l2 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t29;
if (($addr = $l2 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l1, 5, $t30);
$t31 = ($l4 === 1);
if ($t31) { break 2; }
__storeI328($l0, 0);
break 3;
} while (false);
if (($addr = $l2 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l1, $l3, $t32);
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
F2002::run(($l2 + 128) & 0xFFFFFFFF, $l7, $l9, $l11);
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t34;
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t35;
if (($addr = $l2 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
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
$t37 = F1658::run($l7);
$l7 = $t37;
$t38 = F1658::run($l9);
$l9 = $t38;
$t39 = F1658::run($l11);
$l11 = $t39;
F2002::run(($l2 + 8) & 0xFFFFFFFF, (($l7 * (0.4865709486482162)) + ($l9 * (0.26566769316909306))) + ($l11 * (0.1982172852343625)), (($l7 * (0.2289745640697488)) + ($l9 * (0.6917385218365064))) + ($l11 * (0.079286914093745)), (($l7 * (0.0)) + ($l9 * (0.04511338185890264))) + ($l11 * (1.043944368900976)));
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t40;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t41;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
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
$t44 = F1659::run(-$l7, 2.19921875);
$l7 = -$t44;
break 6;
} while (false);
$t45 = F2182::run($l7);
$l7 = $t45;
$t46 = F2182::run($l9);
$l9 = $t46;
$t47 = F2182::run($l11);
$l11 = $t47;
F2004::run(($l2 + 80) & 0xFFFFFFFF, (($l7 * (0.7977604896723027)) + ($l9 * (0.13518583717574031))) + ($l11 * (0.0313493495815248)), (($l7 * (0.2880711282292934)) + ($l9 * (0.7118432178101014))) + ($l11 * (8.565396060525902E-5)), (($l7 * (0.0)) + ($l9 * (0.0))) + ($l11 * (0.8251046025104601)));
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F2002::run(($l2 + 56) & 0xFFFFFFFF, $t48, $t49, $t50);
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t51;
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t52;
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t53;
__storeI328($l0 + 40, 0);
__storeI64($l0 + 32, $l3);
__storeF64($l0 + 24, $l11);
__storeF64($l0 + 16, $l9);
__storeF64($l0 + 8, $l7);
__storeI328($l0, 1);
break 6;
} while (false);
$t54 = F2183::run($l7);
$l7 = $t54;
$t55 = F2183::run($l9);
$l9 = $t55;
$t56 = F2183::run($l11);
$l11 = $t56;
F2002::run(($l2 + 104) & 0xFFFFFFFF, (($l7 * (0.6369580483012914)) + ($l9 * (0.14461690358620832))) + ($l11 * (0.1688809751641721)), (($l7 * (0.2627002120112671)) + ($l9 * (0.6779980715188708))) + ($l11 * (0.05930171646986196)), (($l7 * (0.0)) + ($l9 * (0.028072693049087428))) + ($l11 * (1.060985057710791)));
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t57;
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t58;
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t59;
__storeI328($l0 + 40, 0);
__storeI64($l0 + 32, $l3);
__storeF64($l0 + 24, $l11);
__storeF64($l0 + 16, $l9);
__storeF64($l0 + 8, $l7);
__storeI328($l0, 1);
break 5;
} while (false);
F2004::run(($l2 + 176) & 0xFFFFFFFF, $l7, $l9, $l11);
if (($addr = $l2 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F2002::run(($l2 + 152) & 0xFFFFFFFF, $t60, $t61, $t62);
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t63;
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t64;
if (($addr = $l2 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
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
$t66 = F1659::run($l7, 2.19921875);
$l7 = $t66;
} while (false);
do {
do {
$t67 = (((int)(($l9 < (0.0)))) === 0);
if ($t67) { break 1; }
$t68 = F1659::run(-$l9, 2.19921875);
$l9 = -$t68;
break 2;
} while (false);
$t69 = F1659::run($l9, 2.19921875);
$l9 = $t69;
} while (false);
do {
do {
$t70 = (((int)(($l11 < (0.0)))) === 0);
if ($t70) { break 1; }
$t71 = F1659::run(-$l11, 2.19921875);
$l11 = -$t71;
break 2;
} while (false);
$t72 = F1659::run($l11, 2.19921875);
$l11 = $t72;
} while (false);
F2002::run(($l2 + 32) & 0xFFFFFFFF, (($l7 * (0.5766690429101305)) + ($l9 * (0.1855582379065463))) + ($l11 * (0.1882286462349947)), (($l7 * (0.29734497525053605)) + ($l9 * (0.6273635662554661))) + ($l11 * (0.07529145849399788)), (($l7 * (0.02703136138641234)) + ($l9 * (0.07068885253582723))) + ($l11 * (0.9913375368376388)));
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t73;
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t74;
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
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
