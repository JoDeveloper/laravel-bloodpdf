<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1213 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l10 = ($__bloodpdfEngineG0 - 368) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
__storeI64($l10 + 312, 0);
__storeI64($l10 + 304, 0);
__storeI64($l10 + 296, 0);
__storeI64($l10 + 288, 0);
$l11 = 0;
$l12 = 0;
do {
$t0 = ($l9 === 0);
if ($t0) { break 1; }
F78::run(($l10 + 32) & 0xFFFFFFFF, 0, 0, 0, 40, $l9, 0, 800864549);
if (($addr = $l10 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1;
if (($addr = $l10 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t2;
} while (false);
__storeI64($l10 + 360, $l12);
__storeI64($l10 + 352, 0);
__storeI32($l10 + 348, 0);
__storeI32($l10 + 344, $l11);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l9 === 0);
if ($t3) { break 2; }
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
F966::run(($l10 + 344) & 0xFFFFFFFF, $l8);
$l8 = ($l8 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l10 + 336, 0);
__storeI64($l10 + 328, 0);
__storeI64($l10 + 320, 0);
F1192::run(($l10 + 288) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6, 0.0, -1.0, 0, $l7, 0, 0, ($l10 + 344) & 0xFFFFFFFF, ($l10 + 320) & 0xFFFFFFFF);
do {
if (($addr = $l10 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$t6 = __loadI6432U($l10 + 344);
F85::run($t6);
} while (false);
if (($addr = $l10 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t7;
if (($addr = $l10 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t8;
if (($addr = $l10 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t9;
if (($addr = $l10 + 288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t10;
do {
do {
if (($addr = $l10 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t11;
$t12 = ($l14 === 0);
if ($t12) { break 1; }
F78::run(($l10 + 8) & 0xFFFFFFFF, 0, 0, 0, 104, (\is_int($v64 = $l14 + $l12) ? $v64 : __add64($l14, $l12)), 0, 800864549);
__storeI64($l10 + 272, 0);
__storeI32($l10 + 268, 0);
if (($addr = $l10 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 280, $t13);
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l10 + 264, $t14);
if (($addr = $l10 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t15;
$l9 = $l14;
if (($addr = $l10 + 320) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t16;
$l8 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t17 = ($l9 === 0);
if ($t17) { break 2; }
__copy($__bloodpdfEngineM, ($l10 + 160) & 0xFFFFFFFF, $l8, 104);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$l8 = ($l8 + 104) & 0xFFFFFFFF;
F113::run(($l10 + 264) & 0xFFFFFFFF, ($l10 + 160) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t18 = __loadI64(0 + 1298456);
$l9 = $t18;
$l16 = $l9 & 4294967295;
__storeI64(0 + 1298456, ((($l16 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1)))) | ($l9 & -4294967296));
F153::run($l7, ($l7) ? ((($l15 === 0)) ? $l14 : 0) : $l14, $l15);
__storeI6432(0 + 1298456, $l9);
$l9 = $l12;
$l8 = $l11;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l9 === 0);
if ($t19) { break 2; }
__copy($__bloodpdfEngineM, ($l10 + 56) & 0xFFFFFFFF, $l8, 104);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$l8 = ($l8 + 104) & 0xFFFFFFFF;
F113::run(($l10 + 264) & 0xFFFFFFFF, ($l10 + 56) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t20 = __loadI64(0 + 1298456);
$l9 = $t20;
$l14 = $l9 & 4294967295;
__storeI64(0 + 1298456, ((($l14 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1)))) | ($l9 & -4294967296));
F153::run($l11, ($l11) ? ((($l13 === 0)) ? $l12 : 0) : $l12, $l13);
__storeI6432(0 + 1298456, $l9);
if (($addr = $l10 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t21);
if (($addr = $l10 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t22);
if (($addr = $l10 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t23);
break 2;
} while (false);
if (($addr = $l10 + 292) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t24;
if (($addr = $l10 + 320) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t25, 0, $t26);
__storeI64($l0 + 16, $l13);
__storeI64($l0 + 8, $l12);
__storeI32($l0 + 4, $l8);
__storeI32($l0, $l11);
} while (false);
__storeF64($l0 + 24, $l6);
$__bloodpdfEngineG0 = ($l10 + 368) & 0xFFFFFFFF;
}
}
