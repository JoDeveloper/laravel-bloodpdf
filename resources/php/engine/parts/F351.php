<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F351 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l4 = ($__bloodpdfEngineG0 - 5056) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__fill($__bloodpdfEngineM, ($l4 + 1552) & 0xFFFFFFFF, 0, 168);
__copy($__bloodpdfEngineM, ($l4 + 32) & 0xFFFFFFFF, $l3, 696);
__storeI328($l3, 0);
do {
if (($addr = $l4 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
F352::run(($l4 + 32) & 0xFFFFFFFF);
} while (false);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t2;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
__storeI64($l4 + 4088, 0);
__storeI64($l4 + 4096, 0);
__storeI64($l4 + 4104, 0);
__storeI64($l4 + 4080, 0);
__storeI64($l4 + 2232, 0);
if (($addr = $l2 + 274) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t4;
$t5 = __loadF64((($l2 + (($l6) ? 216 : 224)) & 0xFFFFFFFF));
$l7 = $t5;
$t6 = __loadF64((($l2 + (($l6) ? 224 : 216)) & 0xFFFFFFFF));
$l8 = $t6;
$l9 = 1000;
$l10 = $l5;
$l6 = (($l5 === 0)) ? 1298688 : $l3;
$l3 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l10 === 0);
if ($t7) { break 2; }
F353::run(($l4 + 3912) & 0xFFFFFFFF, $l3, $l9, $l8, $l7);
__copy($__bloodpdfEngineM, ($l4 + 3744) & 0xFFFFFFFF, ($l4 + 3912) & 0xFFFFFFFF, 168);
__fill($__bloodpdfEngineM, ($l4 + 3912) & 0xFFFFFFFF, 0, 168);
if (($addr = $l4 + 4080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t8;
$t9 = F74::run(($l4 + 4088) & 0xFFFFFFFF, 168, 2286205619);
__copy($__bloodpdfEngineM, $t9, ($l4 + 3744) & 0xFFFFFFFF, 168);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l3 = ($l3 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l11 = ($l2 + 72) & 0xFFFFFFFF;
do {
$t10 = __loadI64((($l2 + 88) & 0xFFFFFFFF));
$l10 = $t10;
$t11 = __loadI64((($l2 + 80) & 0xFFFFFFFF));
$l12 = (int)((((($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $t11) === 0));
$t12 = $l12;
if ($t12) { break 1; }
F353::run(($l4 + 3568) & 0xFFFFFFFF, $l11, $l9, $l8, $l7);
$t13 = F74::run(($l4 + 4088) & 0xFFFFFFFF, 168, 2286205619);
__copy($__bloodpdfEngineM, $t13, ($l4 + 3568) & 0xFFFFFFFF, 168);
} while (false);
if (($addr = $l4 + 4088) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t14;
if (($addr = $l4 + 4096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t15;
F354::run(($l4 + 3400) & 0xFFFFFFFF, $l3, $l10);
if (($addr = $l4 + 4104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F355::run($l3, $l10, $t16);
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t18 = F356::run($t17);
$l13 = $t18;
F357::run(($l4 + 2832) & 0xFFFFFFFF, ($l4 + 3400) & 0xFFFFFFFF, $l2);
F249::run(($l4 + 2264) & 0xFFFFFFFF, ($l4 + 3400) & 0xFFFFFFFF, $l2, 0, 1244976, 0, 0);
if (($addr = $l4 + 2736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = (\floor((__fdiv((__fdiv($t19, $l13)), (0.75))))) * (0.75);
if (($addr = $l4 + 2728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t20;
F358::run(($l4 + 2264) & 0xFFFFFFFF);
do {
do {
$l15 = (\floor((__fdiv((__fdiv($l15, $l13)), (0.75))))) * (0.75);
$t21 = ((\abs(($l15 - $l8))) > (0.5));
if ($t21) { break 1; }
$t22 = ((\abs(($l14 - $l7))) > (0.5));
if ($t22) { break 1; }
F358::run(($l4 + 2832) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l4 + 2256, 0);
__storeI64($l4 + 2248, 0);
__storeI64($l4 + 2240, 0);
$l3 = 1000;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t23 = ($l5 === 0);
if ($t23) { break 2; }
F353::run(($l4 + 2064) & 0xFFFFFFFF, $l6, $l3, $l15, $l14);
__copy($__bloodpdfEngineM, ($l4 + 1896) & 0xFFFFFFFF, ($l4 + 2064) & 0xFFFFFFFF, 168);
__fill($__bloodpdfEngineM, ($l4 + 2064) & 0xFFFFFFFF, 0, 168);
if (($addr = $l4 + 2232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t24;
$t25 = F74::run(($l4 + 2240) & 0xFFFFFFFF, 168, 2286205619);
__copy($__bloodpdfEngineM, $t25, ($l4 + 1896) & 0xFFFFFFFF, 168);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l6 = ($l6 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t26 = $l12;
if ($t26) { break 1; }
F353::run(($l4 + 1720) & 0xFFFFFFFF, $l11, $l3, $l15, $l14);
$t27 = F74::run(($l4 + 2240) & 0xFFFFFFFF, 168, 2286205619);
__copy($__bloodpdfEngineM, $t27, ($l4 + 1720) & 0xFFFFFFFF, 168);
} while (false);
if (($addr = $l4 + 2240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t28;
if (($addr = $l4 + 2248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t29;
F354::run(($l4 + 4112) & 0xFFFFFFFF, $l3, $l10);
if (($addr = $l4 + 2256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F355::run($l3, $l10, $t30);
F359::run(($l4 + 3400) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l4 + 3400) & 0xFFFFFFFF, ($l4 + 4112) & 0xFFFFFFFF, 168);
do {
$t31 = ($l13 == (1.0));
if ($t31) { break 1; }
if (($addr = $l4 + 3304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t32;
if (($addr = $l4 + 3296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t33;
F358::run(($l4 + 2832) & 0xFFFFFFFF);
if (($addr = $l4 + 3432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t34;
$t35 = ($l10 === 0);
if ($t35) { break 2; }
if (($addr = $l4 + 3400) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 3408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t37;
$l3 = (($l5 === 0)) ? 1298688 : $t36;
$t38 = F360::run($l3, $l5, $l7, $l8);
$l14 = $t38;
F361::run(($l4 + 5032) & 0xFFFFFFFF, $l3, $l5);
if (($addr = $l4 + 5032) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t39;
if (($addr = $l4 + 5040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t40;
$l6 = (($l16 === 0)) ? 1298688 : $l9;
if (($addr = $l4 + 3424) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t41;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t42 = ($l10 === 0);
if ($t42) { break 2; }
do {
$t43 = __loadI64((($l3 + 752) & 0xFFFFFFFF));
$l5 = $t43;
$t44 = __loadI64((($l3 + 744) & 0xFFFFFFFF));
$t45 = (((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t44) === 0);
if ($t45) { break 1; }
F362::run(($l4 + 4112) & 0xFFFFFFFF, ($l3 + 712) & 0xFFFFFFFF, ($l3 + 736) & 0xFFFFFFFF, $l6, $l16, $l14, $l7, $l8);
F363::run($l3);
__copy($__bloodpdfEngineM, $l3, ($l4 + 4112) & 0xFFFFFFFF, 920);
} while (false);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l3 = ($l3 + 920) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l4 + 5048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l9, $l16, $t46);
break 2;
} while (false);
F358::run(($l4 + 2832) & 0xFFFFFFFF);
} while (false);
F248::run(($l4 + 16) & 0xFFFFFFFF, ($l4 + 3400) & 0xFFFFFFFF, $l2, 0, 1244976);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t47;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t48;
F364::run($l4, ($l4 + 3400) & 0xFFFFFFFF, $l2, 0, 1244976);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t49;
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t50;
__copy($__bloodpdfEngineM, ($l4 + 1552) & 0xFFFFFFFF, ($l4 + 3400) & 0xFFFFFFFF, 168);
__copy($__bloodpdfEngineM, ($l4 + 1384) & 0xFFFFFFFF, ($l4 + 1552) & 0xFFFFFFFF, 168);
F365::run(($l4 + 920) & 0xFFFFFFFF, ($l4 + 1384) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 1382) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t51 = \ord($__bloodpdfEngineM[$addr]);
$t52 = $t51;
if ($t52) { break 1; }
if (($addr = $l4 + 1384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 1400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F366::run($t53, $t54, $t55);
__storeI64($l4 + 1400, 0);
__storeI64($l4 + 1392, 0);
__storeI64($l4 + 1384, 0);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 728) & 0xFFFFFFFF, ($l4 + 1384) & 0xFFFFFFFF, 168);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 912, $t56);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 904, $t57);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 896, $t58);
__copy($__bloodpdfEngineM, ($l0 + 464) & 0xFFFFFFFF, ($l4 + 728) & 0xFFFFFFFF, 192);
__storeF64($l0 + 680, $l14);
__storeF64($l0 + 672, $l15);
__storeF64($l0 + 656, (\floor((__fdiv((__fdiv($l7, $l13)), (0.75))))) * (0.75));
__storeF64($l0 + 664, (\floor((__fdiv((__fdiv($l8, $l13)), (0.75))))) * (0.75));
__copy($__bloodpdfEngineM, $l0, ($l4 + 920) & 0xFFFFFFFF, 464);
$__bloodpdfEngineG0 = ($l4 + 5056) & 0xFFFFFFFF;
}
}
