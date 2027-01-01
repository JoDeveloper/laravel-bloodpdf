<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F404 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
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
$l3 = ($__bloodpdfEngineG0 - 3152) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
do {
$t0 = ($l2 > 31);
if ($t0) { break 1; }
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
$t2 = ($l4 === 0);
if ($t2) { break 1; }
if (($addr = $l0 + 100) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t4 = $t3 & 65535;
if ($t4) { break 1; }
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t5;
$t6 = F580::run($l5);
$t7 = $t6 & 1;
if ($t7) { break 1; }
$t8 = (((($l5 + 4294967292) & 0xFFFFFFFF) & 255) <= 2);
if ($t8) { break 1; }
$l6 = ($l2 + 1) & 0xFFFFFFFF;
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t9;
$l8 = $l4;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = ((($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l8 : $l9;
$l5 = ($l9 & 0xFFFFFFFF);
$l2 = ($l7 + ((($l5 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t10;
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = $l9;
$t12 = ($l4 === $l13);
if ($t12) { break 3; }
$t13 = ($l10 === $l13);
if ($t13) { break 4; }
$l14 = ($l2 + 84) & 0xFFFFFFFF;
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t14;
$t15 = ($l15 >= $l11);
if ($t15) { break 5; }
$l9 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
do {
do {
$l15 = ($l12 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l15 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
$t17 = (($t16 & 6) === 2);
if ($t17) { break 1; }
if (($addr = $l15 + 3087) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$t19 = ($t18 === 0);
if ($t19) { break 2; }
} while (false);
$l2 = ($l2 + 104) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t20 = __loadI328U((($l2 + 102) & 0xFFFFFFFF));
$t21 = ($t20 + 4294967295) & 0xFFFFFFFF;
if ($t21 === 0) { break 3; } elseif ($t21 === 1) { break 1; } elseif ($t21 === 2) { break 3; } else { break 1; }
} while (false);
$t22 = F1931::run($l2, $l1, 0);
$l2 = $t22;
do {
if (($addr = $l15 + 3082) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t23 = \ord($__bloodpdfEngineM[$addr]);
$t24 = F416::run($t23);
$t25 = (($t24 & 1) === 0);
if ($t25) { break 1; }
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F497::run($l3, $l1, $t26);
__storeI328($l3 + 3082, 0);
$t27 = F139::run($l1, $l3);
$l15 = $t27;
do {
if (($addr = $l0 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t29 = ($t28 !== 0);
if ($t29) { break 1; }
__storeI64($l3 + 3144, 0);
__storeI64($l3 + 3136, $l8);
__storeI32($l3 + 3132, 0);
__storeI32($l3 + 3128, $l7);
F474::run(($l3 + 3128) & 0xFFFFFFFF, $l8, $l8, 3475218139);
if (($addr = $l3 + 3128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t30;
if (($addr = $l3 + 3136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t31;
if (($addr = $l3 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 48, $t32);
__storeI64($l0 + 40, $l8);
__storeI32($l0 + 36, 0);
__storeI32($l0 + 32, $l7);
} while (false);
__storeI32((((($l7 + ((($l5 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 84) & 0xFFFFFFFF), $l15);
} while (false);
$t33 = !(($l13 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t33) { break 5; }
do {
if (($addr = $l0 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t35 = ($t34 !== 0);
if ($t35) { break 1; }
__storeI64($l3 + 3144, 0);
__storeI64($l3 + 3136, $l8);
__storeI32($l3 + 3132, 0);
__storeI32($l3 + 3128, $l7);
F474::run(($l3 + 3128) & 0xFFFFFFFF, $l8, $l8, 3475218139);
if (($addr = $l3 + 3128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t36;
if (($addr = $l3 + 3136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t37;
if (($addr = $l3 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 48, $t38);
__storeI64($l0 + 40, $l8);
__storeI32($l0 + 36, 0);
__storeI32($l0 + 32, $l7);
} while (false);
F404::run(($l7 + ((($l5 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l1, $l6);
$t39 = $l2 & 1;
if ($t39) { continue 1; }
break;
}
} while (false);
$__bloodpdfEngineG0 = ($l3 + 3152) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1737609069, 42);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1737609069, 48);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1737609069, 129);
throw new \RuntimeException('wasm trap: unreachable');
}
}
