<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2479 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
do {
do {
$t0 = $l5 & 1;
if ($t0) { break 1; }
$t1 = (($l3 & 255) === 0);
if ($t1) { break 1; }
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t2;
$t3 = ($l10 === 0);
if ($t3) { break 1; }
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t5 = !(($l4 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN));
if ($t5) { break 2; }
$l11 = 0.0;
do {
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t6 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l5 + 1488) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$t8 = ($t7 !== 1);
if ($t8) { break 1; }
$l11 = 0.0;
if (($addr = $l5 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t9;
$t10 = (((int)(($l12 >= (0.0)))) === 0);
if ($t10) { break 1; }
$l11 = $l12;
$t11 = ($l12 != (0.0));
if ($t11) { break 1; }
$l11 = 0.0;
} while (false);
do {
if (($addr = $l5 + 1560) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$t13 = ($t12 !== 1);
if ($t13) { break 1; }
if (($addr = $l5 + 1544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t14;
$t15 = ($l11 > $l12);
if ($t15) { break 1; }
$t16 = ($l12 != $l12);
if ($t16) { break 1; }
do {
$t17 = ($l11 == $l12);
if ($t17) { break 1; }
$l11 = $l12;
break 2;
} while (false);
$l11 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l12))[1]) & (\unpack('q', \pack('e', $l11))[1]))))[1];
} while (false);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t18;
$t19 = ($l11 <= ($l12 + (0.01)));
if ($t19) { break 1; }
$l13 = 0;
F78::run(($l9 + 24) & 0xFFFFFFFF, 0, 0, 0, 8, $l10, 0, 2620178107);
__storeI64($l9 + 112, 0);
__storeI32($l9 + 108, 0);
if (($addr = $l9 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 120, $t20);
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l9 + 104, $t21);
F78::run($l9, 0, 0, 0, 24, $l10, 0, 2620178107);
__storeI64($l9 + 88, 0);
__storeI32($l9 + 84, 0);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 96, $t22);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l9 + 80, $t23);
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($t24 + 24) & 0xFFFFFFFF;
$l14 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t25 = ($l10 === $l13);
if ($t25) { break 2; }
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F948::run(($l9 + 104) & 0xFFFFFFFF, $t26);
do {
do {
$t27 = (($l13 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t27) { break 1; }
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l4 = 0;
break 2;
} while (false);
$t28 = __loadI32((($l6 + 18) & 0xFFFFFFFF));
__storeI32($l9 + 72, $t28);
$t29 = __loadI3216U((($l6 + 22) & 0xFFFFFFFF));
__storeI3216($l9 + 76, $t29);
$t30 = __loadI328U((($l6 + 17) & 0xFFFFFFFF));
$l4 = $t30;
$t31 = __loadI328U((($l6 + 16) & 0xFFFFFFFF));
$l15 = $t31;
$t32 = __loadI64((($l6 + 8) & 0xFFFFFFFF));
$l17 = $t32;
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t33;
} while (false);
$t34 = F74::run(($l9 + 80) & 0xFFFFFFFF, 24, 2620178107);
$l5 = $t34;
__storeI328($l5 + 17, $l4);
__storeI328($l5 + 16, $l15);
__storeI64($l5 + 8, $l17);
__storeI64($l5, $l16);
if (($addr = $l9 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l5 + 18, $t35);
if (($addr = $l9 + 76) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l5 + 22, $t36);
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$l3 = ($l3 + 104) & 0xFFFFFFFF;
$l6 = ($l6 + 24) & 0xFFFFFFFF;
$l14 = __add64($l14, ((($l4 ^ 4294967295) & 1)));
continue 1;
}
} while (false);
$l18 = 0.0;
$l12 = $l11 - $l12;
do {
$l11 = $l11 - ((((1 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? ($l8 * (__u64tof(((\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1)))))) : (0.0));
$t37 = (((int)(($l11 >= (0.0)))) === 0);
if ($t37) { break 1; }
$l18 = $l11;
$t38 = ($l11 != (0.0));
if ($t38) { break 1; }
$l18 = 0.0;
} while (false);
if (($addr = $l9 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t39;
if (($addr = $l9 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t40;
if (($addr = $l9 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t41;
if (($addr = $l9 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t42;
F956::run(($l9 + 48) & 0xFFFFFFFF, (($l13 === 0)) ? 1298688 : $l6, $l13, (($l7 === 0)) ? 1298688 : $l5, $l7, $l12, 1, $l18);
do {
if (($addr = $l9 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t44 = ($t43 === 0);
if ($t44) { break 1; }
F85::run($l5);
} while (false);
do {
if (($addr = $l9 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t46 = ($t45 === 0);
if ($t46) { break 1; }
F85::run($l6);
} while (false);
if (($addr = $l9 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t47;
if (($addr = $l9 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t48;
$t49 = F957::run($l0, $l1, $l2, (($l13 === 0)) ? 1298688 : $l6, $l13, 0);
if (($addr = $l9 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t51 = ($t50 === 0);
if ($t51) { break 1; }
F85::run($l6);
} while (false);
$__bloodpdfEngineG0 = ($l9 + 128) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1310089053, 14);
throw new \RuntimeException('wasm trap: unreachable');
}
}
