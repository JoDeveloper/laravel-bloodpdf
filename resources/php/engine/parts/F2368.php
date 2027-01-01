<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2368 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l7 = ($__bloodpdfEngineG0 - 576) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
__storeI64($l7 + 568, 0);
__storeI64($l7 + 560, 0);
__storeI64($l7 + 552, 0);
do {
do {
do {
$t0 = (($l3 & 1) === 0);
if ($t0) { break 1; }
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1;
$t2 = $l4 & 1;
if ($t2) { break 3; }
$l4 = 16;
break 2;
} while (false);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t3;
$t4 = $l4 & 1;
if ($t4) { break 2; }
$l4 = 24;
} while (false);
$t5 = __loadF64((($l2 + $l4) & 0xFFFFFFFF));
$l8 = $l8 + $t5;
} while (false);
F182::run(($l7 + 312) & 0xFFFFFFFF, $l1, 1234344);
F189::run(($l7 + 72) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF, 1097352, 0, 0, 0);
if (($addr = $l7 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t6;
__storeI64($l7 + 544, $l9);
if (($addr = $l7 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 536, $t7);
if (($addr = $l7 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 528, $t8);
do {
if (($addr = $l7 + 312) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$t10 = ($t9 < 2);
if ($t10) { break 1; }
F178::run(($l7 + 312) & 0xFFFFFFFF);
} while (false);
F182::run(($l7 + 256) & 0xFFFFFFFF, $l1, 1246848);
$t11 = F195::run(($l7 + 256) & 0xFFFFFFFF, 0.0);
$l10 = $t11;
do {
if (($addr = $l7 + 256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$t13 = ($t12 < 2);
if ($t13) { break 1; }
F178::run(($l7 + 256) & 0xFFFFFFFF);
} while (false);
F182::run(($l7 + 200) & 0xFFFFFFFF, $l1, 1235040);
if (($addr = $l7 + 208) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t14;
do {
if (($addr = $l7 + 200) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t15;
$t16 = ($l11 < 2);
if ($t16) { break 1; }
F178::run(($l7 + 200) & 0xFFFFFFFF);
} while (false);
$l11 = (int)(($l11 === 1));
F182::run(($l7 + 144) & 0xFFFFFFFF, $l1, 1244856);
if (($addr = $l7 + 144) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$l12 = $t17;
$l13 = (int)(($l12 === 1));
if (($addr = $l7 + 152) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$l14 = $t18;
do {
$t19 = ($l12 < 2);
if ($t19) { break 1; }
F178::run(($l7 + 144) & 0xFFFFFFFF);
} while (false);
$l12 = $l11 & $l4;
$l11 = $l13 & $l14;
__storeI64($l7 + 520, 0);
__storeI64($l7 + 512, 0);
__storeI64($l7 + 504, 0);
F182::run(($l7 + 448) & 0xFFFFFFFF, $l1, 1247472);
$t20 = F184::run(($l7 + 448) & 0xFFFFFFFF);
$l15 = $t20;
$l5 = $l5 & 1;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t21 = (($l15 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t21) { break 1; }
$t22 = !(($l16 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t22) { break 2; }
F193::run(($l7 + 392) & 0xFFFFFFFF, ($l7 + 448) & 0xFFFFFFFF, $l16);
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
if (($addr = $l7 + 392) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t23 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t23;
$t24 = ($l1 === 0);
if ($t24) { break 3; }
F2370::run(($l7 + 48) & 0xFFFFFFFF, $l3, ($l7 + 392) & 0xFFFFFFFF, $l2);
if (($addr = $l7 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t25;
if (($addr = $l7 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t26;
if (($addr = $l7 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t27;
do {
$t28 = ($l1 === 1);
if ($t28) { break 1; }
F178::run(($l7 + 392) & 0xFFFFFFFF);
} while (false);
$t29 = F74::run(($l7 + 504) & 0xFFFFFFFF, 24, 3694584805);
$l1 = $t29;
__storeF64($l1 + 16, $l17);
__storeF64($l1, $l19);
__storeF64($l1 + 8, ($l5) ? $l17 : $l18);
continue 5;
} while (false);
do {
if (($addr = $l7 + 448) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t30 = \ord($__bloodpdfEngineM[$addr]);
$t31 = ($t30 < 2);
if ($t31) { break 1; }
F178::run(($l7 + 448) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l7 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t33 = ($t32 === 0);
if ($t33) { break 1; }
$t34 = __loadI6432U($l7 + 504);
F85::run($t34);
} while (false);
do {
$t35 = ($l9 < 1);
if ($t35) { break 1; }
F64::run(($l7 + 528) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t36);
if (($addr = $l7 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t37);
if (($addr = $l7 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t38);
$__bloodpdfEngineG0 = ($l7 + 576) & 0xFFFFFFFF;
return;
} while (false);
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
$t39 = (((int)(($l16 === 0))) === 0);
if ($t39) { break 2; }
F45::run(1847292402, 107);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t40 = $l11;
if ($t40) { continue 2; }
} while (false);
do {
do {
if (($addr = $l7 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t41;
$t42 = (($l20 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t42) { break 1; }
do {
$l1 = $l6 & 1;
$t43 = ($l1 === 0);
if ($t43) { break 1; }
$t44 = ($l20 === 2);
if ($t44) { break 3; }
} while (false);
if (($addr = $l7 + 504) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t45;
F2375::run(($l7 + 552) & 0xFFFFFFFF, $l4, $l20, $l3, 0, ($l7 + 528) & 0xFFFFFFFF, $l10, $l12);
do {
$t46 = $l1;
if ($t46) { break 1; }
__storeI64($l7 + 384, 0);
__storeI64($l7 + 376, 2);
__storeI32($l7 + 372, 0);
__storeI32($l7 + 368, 1061224);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t47;
$t48 = __loadF64((((($l4 + (__mul32((($l20 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF));
F2376::run(($l7 + 24) & 0xFFFFFFFF, $l3, $t48, $l8);
if (($addr = $l7 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 136, $t49);
if (($addr = $l7 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 128, $t50);
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 120, $t51);
F191::run(($l7 + 120) & 0xFFFFFFFF, ($l7 + 368) & 0xFFFFFFFF);
do {
if (($addr = $l7 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t53 = ($t52 < 1);
if ($t53) { break 1; }
F64::run(($l7 + 120) & 0xFFFFFFFF);
} while (false);
F186::run(($l7 + 368) & 0xFFFFFFFF, 1061224, 2, 3694584805);
F2376::run($l7, $l3, $l17, $l8);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 112, $t54);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 104, $t55);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 96, $t56);
F191::run(($l7 + 96) & 0xFFFFFFFF, ($l7 + 368) & 0xFFFFFFFF);
do {
if (($addr = $l7 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t58 = ($t57 < 1);
if ($t58) { break 1; }
F64::run(($l7 + 96) & 0xFFFFFFFF);
} while (false);
F187::run(($l7 + 552) & 0xFFFFFFFF, ($l7 + 368) & 0xFFFFFFFF);
if (($addr = $l7 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t60 = ($t59 < 1);
if ($t60) { break 1; }
F64::run(($l7 + 368) & 0xFFFFFFFF);
} while (false);
F187::run(($l7 + 552) & 0xFFFFFFFF, 1233912);
break 2;
} while (false);
$t61 = ($l20 === 0);
if ($t61) { continue 2; }
} while (false);
__storeI64($l7 + 512, 0);
continue 1;
}
}
}
