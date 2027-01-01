<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2130 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l5 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = ($l4 + 1) & 0xFFFFFFFF;
$l7 = ($l5 + 40) & 0xFFFFFFFF;
$l8 = ($l1 & 0xFFFFFFFF);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t0;
$l10 = (int)(($l4 > 15));
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1;
$l12 = $l11;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t2;
$l2 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t3 = ($l12 === 0);
if ($t3) { break 1; }
__copy($__bloodpdfEngineM, ($l5 + 8) & 0xFFFFFFFF, $l2, 104);
do {
$t4 = ($l9 !== 0);
if ($t4) { break 1; }
F329::run(($l5 + 8) & 0xFFFFFFFF);
} while (false);
if (($addr = $l5 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t5;
$t6 = ($l4 >= $l8);
if ($t6) { break 2; }
$t7 = $l10;
if ($t7) { break 3; }
$t8 = __loadI328U((((($l0 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3095) & 0xFFFFFFFF));
$t9 = $t8 & 1;
if ($t9) { break 3; }
if (($addr = $l5 + 110) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$t11 = $t10 & 255;
if ($t11) { break 3; }
$t12 = F2129::run(($l5 + 8) & 0xFFFFFFFF, $l0, $l1, 0);
$t13 = (($t12 & 1) === 0);
if ($t13) { break 3; }
F473::run(0, 0, 0);
F2130::run($l0, $l1, $l7, $l3, $l6);
break 4;
} while (false);
$t14 = __loadI64(0 + 1298456);
$l12 = $t14;
$l1 = $l12 & 4294967295;
__storeI64(0 + 1298456, ((($l1 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l1 + 1) ? $v64 : __add64($l1, 1)))) | ($l12 & -4294967296));
F153::run($l13, ($l13) ? ((($l9 === 0)) ? $l11 : 0) : $l11, $l9);
__storeI6432(0 + 1298456, $l12);
$__bloodpdfEngineG0 = ($l5 + 112) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1801182449, 3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F113::run($l3, ($l5 + 8) & 0xFFFFFFFF);
} while (false);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : __add64($l12, -1));
$l2 = ($l2 + 104) & 0xFFFFFFFF;
continue 1;
}
}
}
