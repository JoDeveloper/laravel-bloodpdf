<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1517 {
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
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 1;
do {
$t0 = ($l2 >= 64);
if ($t0) { break 1; }
$l5 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
$l7 = $l1;
$t2 = !(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t4 = __loadI32((($t3 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l5 = $t4;
} while (false);
do {
do {
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t5;
$t6 = !(($l5 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t6) { break 1; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t7;
$l5 = ($l9 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l5 + 3108) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$t9 = ($t8 === 2);
if ($t9) { break 4; }
$l4 = 1;
if (($addr = $l5 + 3004) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t11 = ($t10 > 1);
if ($t11) { break 4; }
$t12 = __loadI328U((($l5 + 2280) & 0xFFFFFFFF));
$t13 = $t12;
if ($t13) { break 4; }
F880::run(($l3 + 16) & 0xFFFFFFFF, $l0, $l1);
F881::run($l3, $l0, $l1);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 32, $t14);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 40, $t15);
$l5 = ($l3 + 32) & 0xFFFFFFFF;
$l10 = 2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t16 = ($l10 === 0);
if ($t16) { break 2; }
do {
do {
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$t18 = ($t17 !== 1);
if ($t18) { break 1; }
$t19 = __loadI32((($l5 + 4) & 0xFFFFFFFF));
$l11 = $t19;
$t20 = !(($l11 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t20) { break 2; }
$l4 = 1;
$t21 = F1749::run(($l9 + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$t22 = $t21 & 1;
if ($t22) { break 8; }
} while (false);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(731330276, 52);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 4294967295;
do {
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t23;
$t24 = !(($l7 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t24) { break 1; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t26 = __loadI32((((($t25 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l5 = $t26;
} while (false);
$l13 = ($l2 + 1) & 0xFFFFFFFF;
$l11 = ($l8 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t27 = ($l5 !== 4294967295);
if ($t27) { break 1; }
$l4 = 0;
break 6;
} while (false);
$l10 = $l5;
$t28 = !(($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t28) { break 3; }
do {
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ($t29 + ((($l5 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t30 = __loadI328U((($l2 + 26) & 0xFFFFFFFF));
$t31 = ($t30 !== 1);
if ($t31) { break 1; }
$l4 = 0;
do {
$t32 = !(($l10 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t32) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t34 = __loadI32((($t33 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $t34;
} while (false);
$t35 = ($l4 >= $l11);
if ($t35) { break 5; }
$l1 = ($l9 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t36 = \ord($__bloodpdfEngineM[$addr]);
$t37 = ($t36 === 20);
if ($t37) { break 1; }
$l4 = 1;
$t38 = F1749::run($l1);
$t39 = $t38 & 1;
if ($t39) { break 6; }
$l4 = 1;
$t40 = F1517::run($l0, $l5, $l13);
$t41 = $t40 & 1;
if ($t41) { break 6; }
} while (false);
$t42 = __loadI32((($l2 + 8) & 0xFFFFFFFF));
$l5 = $t42;
continue 1;
}
} while (false);
F48::run(731330276, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(731330276, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(731330276, 87);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
return $l4;
}
}
