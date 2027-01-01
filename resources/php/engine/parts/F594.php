<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F594 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l13 = ($__bloodpdfEngineG0 - 640) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
__storeI64($l13 + 608, 0);
__storeI64($l13 + 600, 0);
__storeI64($l13 + 592, 0);
$l14 = ($l1 + 2616) & 0xFFFFFFFF;
$l15 = ($l1 + 1896) & 0xFFFFFFFF;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t0;
$l17 = $l9 + $l16;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t1;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t2;
$l20 = $l19;
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t3;
$l4 = $l21;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l20 === 0);
if ($t4) { break 2; }
__copy($__bloodpdfEngineM, ($l13 + 384) & 0xFFFFFFFF, $l4, 104);
do {
$t5 = ($l18 !== 0);
if ($t5) { break 1; }
F329::run(($l13 + 384) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l13 + 488) & 0xFFFFFFFF, ($l13 + 384) & 0xFFFFFFFF, 104);
if (($addr = $l13 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F556::run(($l13 + 488) & 0xFFFFFFFF, 0.0, $l17 - $t6, $l15, $l14);
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : __add64($l20, -1));
$l4 = ($l4 + 104) & 0xFFFFFFFF;
if (($addr = $l13 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $l17 + $t7;
F406::run(($l13 + 592) & 0xFFFFFFFF, ($l13 + 488) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t8 = __loadI64(0 + 1298456);
$l20 = $t8;
$l22 = $l20 & 4294967295;
__storeI64(0 + 1298456, ((($l22 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l22 + 1) ? $v64 : __add64($l22, 1)))) | ($l20 & -4294967296));
F153::run($l21, ($l21) ? ((($l18 === 0)) ? $l19 : 0) : $l19, $l18);
__storeI6432(0 + 1298456, $l20);
do {
do {
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t9;
$t10 = (((int)(($l20 === 0))) === 0);
if ($t10) { break 1; }
$l4 = 1298688;
break 2;
} while (false);
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t11;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t13 = ($t12 !== 0);
if ($t13) { break 1; }
__storeI64($l13 + 632, 0);
__storeI64($l13 + 624, $l20);
__storeI32($l13 + 620, 0);
__storeI32($l13 + 616, $l4);
F474::run(($l13 + 616) & 0xFFFFFFFF, $l20, $l20, 742105273);
if (($addr = $l13 + 616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t14;
if (($addr = $l13 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t15;
if (($addr = $l13 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 16, $t16);
__storeI64($l5 + 8, $l18);
__storeI32($l5 + 4, 0);
__storeI32($l5, $l4);
} while (false);
$l9 = $l17;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t17 = ($l20 === 0);
if ($t17) { break 2; }
$t18 = __loadF64((($l4 + 8) & 0xFFFFFFFF));
F556::run($l4, 0.0, $l9 - $t18, $l15, $l14);
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : __add64($l20, -1));
$t19 = __loadF64((($l4 + 24) & 0xFFFFFFFF));
$l9 = $l9 + $t19;
$l4 = ($l4 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t20;
__storeF64($l13 + 24, $l23);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t21;
__storeF64($l13 + 8, $l24);
__storeF64($l13 + 16, $l17);
__storeF64($l13 + 32, $l9 - $l17);
F145::run(($l13 + 280) & 0xFFFFFFFF, 8, ($l13 + 8) & 0xFFFFFFFF, $l7, $l8, 0, 0, $l5);
F406::run(($l13 + 592) & 0xFFFFFFFF, ($l13 + 280) & 0xFFFFFFFF);
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t22;
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t23;
$l20 = $l19;
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t24;
$l4 = $l5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t25 = ($l20 === 0);
if ($t25) { break 2; }
__copy($__bloodpdfEngineM, ($l13 + 72) & 0xFFFFFFFF, $l4, 104);
do {
$t26 = ($l18 !== 0);
if ($t26) { break 1; }
F329::run(($l13 + 72) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l13 + 176) & 0xFFFFFFFF, ($l13 + 72) & 0xFFFFFFFF, 104);
if (($addr = $l13 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F556::run(($l13 + 176) & 0xFFFFFFFF, 0.0, $l9 - $t27, $l15, $l14);
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : __add64($l20, -1));
$l4 = ($l4 + 104) & 0xFFFFFFFF;
if (($addr = $l13 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $l9 + $t28;
F406::run(($l13 + 592) & 0xFFFFFFFF, ($l13 + 176) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t29 = __loadI64(0 + 1298456);
$l20 = $t29;
$l22 = $l20 & 4294967295;
__storeI64(0 + 1298456, ((($l22 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l22 + 1) ? $v64 : __add64($l22, 1)))) | ($l20 & -4294967296));
F153::run($l5, ($l5) ? ((($l18 === 0)) ? $l19 : 0) : $l19, $l18);
__storeI6432(0 + 1298456, $l20);
__storeF64($l13 + 56, $l23);
__storeF64($l13 + 40, $l24);
__storeF64($l13 + 48, $l16);
__storeF64($l13 + 64, $l10 + ($l9 - $l16));
F591::run($l0, $l1, $l2, ($l13 + 40) & 0xFFFFFFFF, ($l13 + 40) & 0xFFFFFFFF, $l11, $l12, ($l13 + 592) & 0xFFFFFFFF, $l3);
$__bloodpdfEngineG0 = ($l13 + 640) & 0xFFFFFFFF;
}
}
