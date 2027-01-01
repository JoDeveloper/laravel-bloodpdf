<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2059 {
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
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
$l7 = $l6;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l8 & 0xFFFFFFFF);
$l10 = ($l9 + 4294967295) & 0xFFFFFFFF;
$l9 = ((($l5 + ((($l9 * 56) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967240) & 0xFFFFFFFF;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l6 === $l8);
if ($t2) { break 4; }
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
do {
$l9 = ($l9 + 56) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = $t3;
if ($t4 === 0) { break 1; } elseif ($t4 === 1) { break 3; } elseif ($t4 === 2) { break 4; } elseif ($t4 === 3) { continue 2; } else { break 1; }
} while (false);
break;
}
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $l3 + $t5;
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $l2 + $t6;
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = (((int)(($t7 === 0))) === 0);
if ($t8) { break 1; }
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, $l7);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, $l5);
F2063::run(($l4 + 8) & 0xFFFFFFFF, $l7, $l7);
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t9;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t10;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t11);
__storeI64($l1 + 8, $l7);
__storeI32($l1 + 4, 0);
__storeI32($l1, $l5);
} while (false);
$l9 = ($l5 + ((($l10 * 56) & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeF64($l9 + 16, $l11);
__storeF64($l9 + 8, $l12);
__storeI328($l9, 0);
continue 4;
} while (false);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $l3 + $t12;
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $l2 + $t13;
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = (((int)(($t14 === 0))) === 0);
if ($t15) { break 1; }
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, $l7);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, $l5);
F2063::run(($l4 + 8) & 0xFFFFFFFF, $l7, $l7);
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t16;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t17;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t18);
__storeI64($l1 + 8, $l7);
__storeI32($l1 + 4, 0);
__storeI32($l1, $l5);
} while (false);
$l9 = ($l5 + ((($l10 * 56) & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeF64($l9 + 16, $l11);
__storeF64($l9 + 8, $l12);
__storeI328($l9, 1);
continue 3;
} while (false);
if (($addr = $l9 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $l3 + $t19;
if (($addr = $l9 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $l2 + $t20;
if (($addr = $l9 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $l3 + $t21;
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $l2 + $t22;
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $l3 + $t23;
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $l2 + $t24;
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t26 = (((int)(($t25 === 0))) === 0);
if ($t26) { break 1; }
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, $l7);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, $l5);
F2063::run(($l4 + 8) & 0xFFFFFFFF, $l7, $l7);
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t27;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t28;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t29);
__storeI64($l1 + 8, $l7);
__storeI32($l1 + 4, 0);
__storeI32($l1, $l5);
} while (false);
$l9 = ($l5 + ((($l10 * 56) & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeF64($l9 + 48, $l11);
__storeF64($l9 + 40, $l12);
__storeF64($l9 + 32, $l13);
__storeF64($l9 + 24, $l14);
__storeF64($l9 + 16, $l15);
__storeF64($l9 + 8, $l16);
__storeI328($l9, 2);
continue 2;
} while (false);
break;
}
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t30);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t31);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t32);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
