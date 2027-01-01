<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1382 {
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
$l4 = ($__bloodpdfEngineG0 - 384) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (($addr = $l1 + 3128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t0 + 72) & 0xFFFFFFFF;
if (($addr = $l1 + 3136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
$l7 = ($l6 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l6 === 0);
if ($t2) { break 2; }
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t3;
$l7 = (($l8 > $l7)) ? $l8 : $l7;
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l5 = ($l5 + 96) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t4 = ($l7 === 0);
if ($t4) { break 1; }
if (($addr = $l1 + 3568) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t5;
F296::run(($l4 + 32) & 0xFFFFFFFF, ($l1 + 2688) & 0xFFFFFFFF, (($l5 > $l7)) ? $l5 : $l7, $l2);
do {
do {
if (($addr = $l4 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$t7 = $t6;
if ($t7) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 272) & 0xFFFFFFFF, ($l4 + 40) & 0xFFFFFFFF, 112);
do {
do {
if (($addr = $l4 + 272) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$t9 = $t8;
if ($t9) { break 1; }
F65::run(($l4 + 8) & 0xFFFFFFFF, $l2);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t10;
__storeI64($l4 + 192, $l6);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t11;
__storeI64($l4 + 184, $l9);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 176, $t12);
$l9 = (($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $l9;
do {
$t13 = ($l6 < 1);
if ($t13) { break 1; }
F64::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
$t14 = ($l9 === 0);
if ($t14) { break 2; }
do {
$t15 = (($l3 & 1) === 0);
if ($t15) { break 1; }
__storeI328($l1 + 3657, 1);
break 3;
} while (false);
__storeI328($l1 + 3656, 1);
break 2;
} while (false);
__storeI64($l4 + 168, 0);
__storeI32($l4 + 156, 0);
$l7 = $l3 & 1;
__storeI64($l4 + 160, ($l7) ? 8 : 3);
__storeI32($l4 + 152, ($l7) ? 1058883 : 1056982);
F379::run(($l4 + 280) & 0xFFFFFFFF, ($l4 + 152) & 0xFFFFFFFF, ($l1 + 3344) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l4 + 272) & 0xFFFFFFFF, 112);
break 2;
} while (false);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t16;
__storeI64($l4 + 264, $l6);
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 256, $t17);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 248, $t18);
__storeI64($l4 + 240, 0);
__storeI32($l4 + 228, 0);
__storeI64($l4 + 204, 0);
__storeI32($l4 + 200, 1097352);
__storeI64($l4 + 212, 0);
__storeI32($l4 + 220, 0);
$l7 = $l3 & 1;
__storeI64($l4 + 232, ($l7) ? 8 : 3);
__storeI32($l4 + 224, ($l7) ? 1058883 : 1056982);
F191::run(($l4 + 224) & 0xFFFFFFFF, ($l4 + 200) & 0xFFFFFFFF);
F186::run(($l4 + 200) & 0xFFFFFFFF, 1093575, 16, 1596444081);
F191::run(($l4 + 248) & 0xFFFFFFFF, ($l4 + 200) & 0xFFFFFFFF);
do {
$t19 = ($l6 < 1);
if ($t19) { break 1; }
F64::run(($l4 + 248) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 204) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F343::run(($l1 + 3344) & 0xFFFFFFFF, $t20, $t21, $t22, $t23);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 384) & 0xFFFFFFFF;
return;
} while (false);
F45::run(798222040, 21);
throw new \RuntimeException('wasm trap: unreachable');
}
}
