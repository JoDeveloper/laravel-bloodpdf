<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F470 {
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
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
$t0 = ($l1 === 4294967295);
if ($t0) { break 1; }
$t1 = ($l3 > 63);
if ($t1) { break 1; }
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2;
$t3 = !(($l1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
do {
do {
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
$l7 = ($l6 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t5 = __loadI328U((($l7 + 26) & 0xFFFFFFFF));
$t6 = ($t5 + 4294967295) & 0xFFFFFFFF;
if ($t6 === 0) { break 2; } elseif ($t6 === 1) { break 1; } else { break 3; }
} while (false);
F471::run($l4, $l0, $l1);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t7;
__storeI64($l4 + 40, $l5);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t8;
__storeI64($l4 + 32, $l8);
if (($addr = $l4 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t9;
__storeI32($l4 + 28, $l3);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t10;
__storeI32($l4 + 24, $l1);
do {
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t11;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t13 = ((int)(($l9 !== (PHP_INT_MIN)))) & ((int)((($l9 | $t12) !== 0)));
if ($t13) { break 1; }
$t14 = __ltu64(-6917529027641081857, $l5);
if ($t14) { break 1; }
__storeI64($l2 + 16, $l5);
__storeI64($l2 + 8, $l8);
__storeI32($l2 + 4, $l3);
__storeI32($l2, $l1);
break 3;
} while (false);
$l3 = (int)(($l5 < -6917529027641081856));
F469::run($l2, ($l3) ? (($l4 + 24) & 0xFFFFFFFF) : $l1, ($l3) ? (((($l5 >> 56) & 255)) & 31) : $l8, 965773511);
$t15 = ($l5 < 1);
if ($t15) { break 2; }
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t17 = ($t16 < 1);
if ($t17) { break 2; }
F64::run(($l4 + 24) & 0xFFFFFFFF);
break 2;
} while (false);
$l10 = ($l3 + 1) & 0xFFFFFFFF;
$t18 = __loadI32((($l7 + 4) & 0xFFFFFFFF));
$l3 = $t18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = $l3;
$t19 = ($l1 === 4294967295);
if ($t19) { break 2; }
F470::run($l0, $l1, $l2, $l10);
$l3 = 4294967295;
$t20 = !(($l1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t20) { continue 1; }
$t21 = __loadI32((((($l6 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l3 = $t21;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
