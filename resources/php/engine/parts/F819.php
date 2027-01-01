<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F819 {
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
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l4 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l0 + 2616) & 0xFFFFFFFF;
$l6 = ($l0 + 1896) & 0xFFFFFFFF;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t0;
$l8 = $l3 & 1;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1;
$l10 = $l9;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t2;
$l1 = $l11;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l10 === 0);
if ($t3) { break 2; }
__copy($__bloodpdfEngineM, $l4, $l1, 104);
do {
$t4 = ($l7 !== 0);
if ($t4) { break 1; }
F329::run($l4);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 104) & 0xFFFFFFFF, $l4, 104);
if (($addr = $l0 + 2280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t6;
$t7 = !(($l3 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN));
if ($t7) { break 3; }
if (($addr = $l0 + 2272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($t8 + ((($l3 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t9;
$l13 = 0.0;
do {
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t10;
$t11 = (((int)(($l14 >= (0.0)))) === 0);
if ($t11) { break 1; }
$l13 = $l14;
$t12 = ($l14 != (0.0));
if ($t12) { break 1; }
$l13 = 0.0;
} while (false);
do {
do {
$t13 = (((int)(($l12 >= (0.0)))) === 0);
if ($t13) { break 1; }
$t14 = ($l12 != (0.0));
if ($t14) { break 2; }
} while (false);
$l12 = 0.0;
} while (false);
if (($addr = $l4 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t15;
do {
$t16 = ($l8 === 0);
if ($t16) { break 1; }
$t17 = F414::run($l0);
$t18 = (((int)((($l13 + $l14) > ($t17 + (0.02))))) === 0);
if ($t18) { break 1; }
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$t20 = $t19 & 1;
if ($t20) { break 1; }
F417::run($l0);
} while (false);
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t21;
$t22 = F555::run($l0);
$t23 = F408::run($l0);
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F556::run(($l4 + 104) & 0xFFFFFFFF, $l2 + $t22, ($l13 + ($t23 + $t24)) - $t25, $l6, $l5);
F557::run($l0, ($l4 + 104) & 0xFFFFFFFF, $l3);
F558::run($l0, $l3, ($l4 + 104) & 0xFFFFFFFF);
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 3144, $l12 + ($l14 + ($l13 + $t26)));
do {
$t27 = (((int)(($l14 > (0.0)))) === 0);
if ($t27) { break 1; }
__storeI328($l0 + 3254, 0);
} while (false);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t28 = __loadI64(0 + 1298456);
$l10 = $t28;
$l15 = $l10 & 4294967295;
__storeI64(0 + 1298456, ((($l15 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1)))) | ($l10 & -4294967296));
F153::run($l11, ($l11) ? ((($l7 === 0)) ? $l9 : 0) : $l9, $l7);
__storeI6432(0 + 1298456, $l10);
$__bloodpdfEngineG0 = ($l4 + 208) & 0xFFFFFFFF;
return;
} while (false);
F48::run(914711209, 3);
throw new \RuntimeException('wasm trap: unreachable');
}
}
