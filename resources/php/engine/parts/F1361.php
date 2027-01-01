<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1361 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = ($l2 >= 33);
if ($t0) { break 1; }
F880::run(($l3 + 16) & 0xFFFFFFFF, $l0, $l1);
do {
do {
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
$t2 = (($l4 & 255) !== 1);
if ($t2) { break 1; }
do {
$l4 = (($l4 >> 32) & 4294967295);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t4 = (($l4 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
F48::run(65219187, 15);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t6 = __loadI328U((((($t5 + (__mul32((($l4 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$t7 = (($t6 & 6) === 2);
if ($t7) { break 2; }
} while (false);
F881::run($l3, $l0, $l1);
do {
do {
do {
do {
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t8;
$t9 = (($l4 & 255) !== 1);
if ($t9) { break 1; }
$l4 = (($l4 >> 32) & 4294967295);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t11 = !(($l4 ^ \PHP_INT_MIN) < ($t10 ^ \PHP_INT_MIN));
if ($t11) { break 2; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t13 = __loadI328U((((($t12 + (__mul32((($l4 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$t14 = (($t13 & 6) === 2);
if ($t14) { break 5; }
} while (false);
$l5 = 4294967295;
do {
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t15;
$t16 = !(($l1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t16) { break 1; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t18 = __loadI32((((($t17 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l5 = $t18;
} while (false);
$l7 = ($l2 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l5 === 4294967295);
if ($t19) { break 6; }
$l4 = $l5;
$t20 = !(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t20) { break 3; }
do {
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t21 + ((($l5 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t22 = __loadI328U((($l1 + 26) & 0xFFFFFFFF));
$t23 = ($t22 !== 1);
if ($t23) { break 1; }
$l2 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t25 = !(($l4 ^ \PHP_INT_MIN) < ($t24 ^ \PHP_INT_MIN));
if ($t25) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t27 = __loadI32((($t26 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = $t27;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t29 = !(($l2 ^ \PHP_INT_MIN) < ($t28 ^ \PHP_INT_MIN));
if ($t29) { break 5; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t31 = __loadI328U((((($t30 + ((($l2 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$t32 = (($t31 & 6) === 2);
if ($t32) { break 6; }
$l2 = 1;
$t33 = F1361::run($l0, $l5, $l7);
$t34 = $t33 & 1;
if ($t34) { break 8; }
} while (false);
$t35 = __loadI32((($l1 + 8) & 0xFFFFFFFF));
$l5 = $t35;
continue 1;
}
} while (false);
F48::run(65219187, 42);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(65219187, 74);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(65219187, 92);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = 1;
break 2;
} while (false);
$l2 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
return $l2;
}
}
