<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2579 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l6 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI64($l6 + 88, $l5);
__storeI64($l6 + 80, $l4);
__storeI64($l6 + 72, 8);
__storeI64($l6 + 64, 312);
__storeI64($l6 + 56, 32);
$l5 = $l2 << (16 & 63);
$l7 = $l5 | 3;
$l8 = $l5 | $l3;
$l9 = ($l1 & 0xFFFFFFFF);
$l10 = ($l9 + 56) & 0xFFFFFFFF;
$l11 = ($l9 + 48) & 0xFFFFFFFF;
$l12 = ($l9 + 40) & 0xFFFFFFFF;
$l13 = ($l9 + 32) & 0xFFFFFFFF;
$l14 = ($l9 + 24) & 0xFFFFFFFF;
$l15 = ($l9 + 16) & 0xFFFFFFFF;
$l16 = ($l9 + 8) & 0xFFFFFFFF;
$l17 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
$t1 = (((($l5 >> 16) & 281474976710655)) !== $l2);
if ($t1) { break 4; }
$l18 = $l5 & 65535;
$t2 = ($l18 === 0);
if ($t2) { break 4; }
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t3;
__storeI64($l6 + 48, $l4);
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 40, $t4);
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t5;
__storeI64($l6 + 32, $l19);
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 24, $t6);
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 16, $t7);
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 8, $t8);
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t9;
__storeI64($l6, $l20);
do {
do {
do {
do {
do {
$t10 = ($l3 !== 1);
if ($t10) { break 1; }
$t11 = ($l4 === 4777280506599853908);
if ($t11) { break 3; }
$t12 = ($l4 !== 4777280506600573010);
if ($t12) { break 2; }
$l21 = 1;
break 5;
} while (false);
$t13 = ($l4 === 4777280506599853908);
if ($t13) { break 3; }
$t14 = ($l4 === 4777280506600573010);
if ($t14) { break 3; }
} while (false);
$l21 = 0;
break 3;
} while (false);
$t15 = __loadI64(0 + 1298552);
$l22 = $t15;
$l21 = ((int)(($l22 !== 0))) & ((int)(($l19 === $l22)));
break 2;
} while (false);
$t16 = __loadI64(0 + 1298552);
$l22 = $t16;
$l21 = ((int)(($l22 !== 0))) & ((int)(($l19 === $l22)));
} while (false);
do {
$t17 = ($l18 === $l3);
if ($t17) { break 1; }
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t19 = (((($t18 >> 16) & 281474976710655)) !== $l2);
if ($t19) { break 5; }
$t20 = F2580::run(($l6 + 56) & 0xFFFFFFFF, $l6, $l21);
$t21 = (($t20 & 1) === 0);
if ($t21) { break 5; }
$l17 = (((int)(($l3 === 1))) & ((int)((($l5 & 65534) === 2))));
break 5;
} while (false);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t23 = (((($t22 >> 16) & 281474976710655)) !== $l2);
if ($t23) { break 4; }
$t24 = F2580::run(($l6 + 56) & 0xFFFFFFFF, $l6, $l21);
$t25 = (($t24 & 1) === 0);
if ($t25) { break 4; }
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t26;
__storeI64($l9, (($l5 === $l8)) ? $l7 : $l5);
do {
do {
$t27 = ($l5 !== $l8);
if ($t27) { break 1; }
$t28 = ($l4 !== 4777280506600573010);
if ($t28) { break 4; }
$l5 = (\is_int($v64 = $l1 + 40) ? $v64 : __add64($l1, 40));
$t29 = (($l5 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t29) { break 2; }
$t30 = __loadI64((($l5 & 0xFFFFFFFF)));
$l5 = $t30;
do {
$t31 = ($l3 === 1);
if ($t31) { break 1; }
$t32 = __loadI64(0 + 1298552);
$l3 = $t32;
$t33 = ($l3 === 0);
if ($t33) { break 6; }
$t34 = ($l5 !== $l3);
if ($t34) { break 6; }
break 5;
} while (false);
$t35 = ($l5 === 0);
if ($t35) { break 4; }
break 5;
} while (false);
$t36 = ($l3 === 1);
if ($t36) { continue 2; }
break 5;
} while (false);
break;
}
F45::run(2108502254, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t37 = F2574::run($l20, $l2);
$t38 = (($t37 & 1) === 0);
if ($t38) { break 1; }
$l17 = $l20;
break 2;
} while (false);
__storeI64($l9, $l8);
} while (false);
__storeI64($l0, $l17);
__storeI64($l0 + 8, -1);
$__bloodpdfEngineG0 = ($l6 + 96) & 0xFFFFFFFF;
}
}
