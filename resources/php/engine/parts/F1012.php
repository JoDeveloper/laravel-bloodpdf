<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1012 {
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
$l4 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ((($l4 + 128) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l6 = ($l4 + 16) & 0xFFFFFFFF;
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t0;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t2;
$l10 = $l3 & 1;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t3 = ($l2 === $l11);
if ($t3) { break 1; }
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$t4 = ($l8 === 0);
if ($t4) { break 2; }
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
__copy($__bloodpdfEngineM, ($l4 + 128) & 0xFFFFFFFF, ($l9 + (__mul32((($l8 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, 104);
do {
$t5 = ($l7 !== 0);
if ($t5) { break 1; }
__storeI64($l4 + 248, 0);
__storeI64($l4 + 240, $l8);
__storeI32($l4 + 236, 0);
__storeI32($l4 + 232, $l9);
F474::run(($l4 + 232) & 0xFFFFFFFF, $l8, $l8, 1627311993);
if (($addr = $l4 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t6;
if (($addr = $l4 + 232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t7;
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t8;
__storeI64($l0 + 16, $l7);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l9);
F329::run(($l4 + 128) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 8, $l8);
if (($addr = $l4 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6, $t9);
if (($addr = $l4 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t10);
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t11);
if (($addr = $l4 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 24, $t12);
if (($addr = $l4 + 160) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t13;
if (($addr = $l4 + 164) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t14;
if (($addr = $l4 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t15;
if (($addr = $l4 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t16;
__copy($__bloodpdfEngineM, ($l4 + 48) & 0xFFFFFFFF, $l5, 48);
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 96, $t17);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 104, $t18);
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 112, $t19);
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 120, $t20);
do {
$t21 = ($l10 === 0);
if ($t21) { break 1; }
$t22 = F74::run($l1, 104, 1724786551);
$l3 = $t22;
__storeI64($l3 + 48, $l15);
__storeI64($l3 + 40, $l14);
__storeI32($l3 + 36, $l13);
__storeI32($l3 + 32, $l12);
if (($addr = $l4 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 24, $t23);
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t24);
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t25);
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3, $t26);
__copy($__bloodpdfEngineM, ($l3 + 56) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF, 48);
continue 4;
} while (false);
F473::run($l12, $l14, $l15);
continue 3;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 256) & 0xFFFFFFFF;
return;
} while (false);
$l8 = 0;
continue 1;
}
}
}
