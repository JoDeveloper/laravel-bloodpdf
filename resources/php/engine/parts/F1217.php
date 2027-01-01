<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1217 {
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
$l4 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
do {
$t0 = ($l3 > 15);
if ($t0) { break 1; }
do {
do {
if (($addr = $l2 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = ($t1 !== 3);
if ($t2) { break 1; }
if (($addr = $l2 + 100) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
$t4 = (($l5 & 65535) === 0);
if ($t4) { break 1; }
$l3 = ($l0 + 1752) & 0xFFFFFFFF;
$t5 = __loadI6432U($l2 + 96);
$l6 = $t5;
$l7 = $l5 & 65535;
$l8 = (\is_int($v64 = $l6 + $l7) ? $v64 : __add64($l6, $l7));
F1218::run($l4, $l3, (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1)));
if (($addr = $l4 + 280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t7 = F1219::run($l1, $t6, 0, 0, 400, 0, 8230);
$l9 = $t7;
F344::run(0, 0, 0);
if (($addr = $l4 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t12 = F126::run($l1, $l3, $l9, 1234584, $t8, ($l4 + 293) & 0xFFFFFFFF, $t9 + $t10, $t11, 0.0, 0.0, 1, 0, 0, 0);
$l1 = $t12;
F125::run($l4);
do {
do {
$l10 = $l1;
$t13 = ($l8 === $l10);
if ($t13) { break 1; }
if (($addr = $l0 + 1968) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t15 = ($l7 === 0);
if ($t15) { break 3; }
$t16 = F1157::run($l3, $l6);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
continue 1;
}
} while (false);
$l3 = (($l5 & 65535) + 1) & 0xFFFFFFFF;
$t17 = (($l3 & 65535) === $l3);
if ($t17) { break 3; }
F45::run(476220614, 85);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t18 = F1157::run($l3, $l10);
__storeI32($l2 + 96, $l1);
$l3 = (($l5 & 65535) + 1) & 0xFFFFFFFF;
$t19 = (($l3 & 65535) === $l3);
if ($t19) { break 2; }
F45::run(476220614, 121);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = ($l3 + 1) & 0xFFFFFFFF;
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t20;
$l3 = __mul32((($l6 & 0xFFFFFFFF)), 104);
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t21;
$l7 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t22 = (((int)(($l7 === 0))) === 0);
if ($t22) { break 1; }
$l5 = 0;
break 4;
} while (false);
do {
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$t23 = !(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t23) { break 1; }
do {
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t25 = ($t24 !== 0);
if ($t25) { break 1; }
__storeI64($l4 + 328, 0);
__storeI64($l4 + 320, $l6);
__storeI32($l4 + 316, 0);
__storeI32($l4 + 312, $l9);
F474::run(($l4 + 312) & 0xFFFFFFFF, $l6, $l6, 952441229);
if (($addr = $l4 + 312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t26;
if (($addr = $l4 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t27;
if (($addr = $l4 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 48, $t28);
__storeI64($l2 + 40, $l6);
__storeI32($l2 + 36, 0);
__storeI32($l2 + 32, $l9);
} while (false);
$l5 = 1;
$l3 = ($l3 + 4294967192) & 0xFFFFFFFF;
$t29 = F1217::run($l0, $l1, ($l9 + $l3) & 0xFFFFFFFF, $l11);
$t30 = $t29 & 1;
if ($t30) { break 4; }
continue 2;
} while (false);
break;
}
F48::run(476220614, 152);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI3216($l2 + 100, $l3);
$l5 = 1;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 336) & 0xFFFFFFFF;
return $l5;
}
}
