<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F607 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l4 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = ($l3 > 15);
if ($t0) { break 1; }
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = (($t1 & 255) === 6);
if ($t2) { break 1; }
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
__storeI64($l0 + 32, 0);
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
__storeI64($l0 + 40, 0);
if (($addr = $l0 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t5;
__storeI64($l0 + 48, 0);
$l8 = ($l3 + 1) & 0xFFFFFFFF;
$l9 = $l1 + (-0.05);
$l10 = ($l0 + 32) & 0xFFFFFFFF;
$l11 = $l6;
$l0 = $l5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l11 === 0);
if ($t6) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 104) & 0xFFFFFFFF, $l0, 104);
do {
$t7 = ($l7 !== 0);
if ($t7) { break 1; }
F329::run(($l4 + 104) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, $l4, ($l4 + 104) & 0xFFFFFFFF, 104);
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t9;
$t10 = !(($l3 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN));
if ($t10) { break 4; }
do {
do {
if (($addr = $l2 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t12 = __loadI328U((((($t11 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$t13 = (($t12 & 6) === 2);
if ($t13) { break 1; }
do {
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t15 = (((int)(($t14 >= $l9))) === 0);
if ($t15) { break 1; }
if (($addr = $l4 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t16, $t17, $t18);
break 3;
} while (false);
F607::run($l4, $l1, $l2, $l8);
} while (false);
F406::run($l10, $l4);
} while (false);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$l0 = ($l0 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t19 = __loadI64(0 + 1298456);
$l11 = $t19;
$l12 = $l11 & 4294967295;
__storeI64(0 + 1298456, ((($l12 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1)))) | ($l11 & -4294967296));
F153::run($l5, ($l5) ? ((($l7 === 0)) ? $l6 : 0) : $l6, $l7);
__storeI6432(0 + 1298456, $l11);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 208) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1203700135, 22);
throw new \RuntimeException('wasm trap: unreachable');
}
}
