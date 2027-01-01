<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1312 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = $l2 >> (16 & 31);
do {
do {
do {
$t0 = (($l1 & 255) === 0);
if ($t0) { break 1; }
$l4 = $l1 >> (8 & 31);
$t1 = (($l4 & 255) === 0);
if ($t1) { break 1; }
$t2 = __loadI64((($l0 + 1432) & 0xFFFFFFFF));
$l5 = $t2;
$t3 = ($l5 === 0);
if ($t3) { break 1; }
do {
do {
do {
$l4 = (($l4 & 255) + 4294967264) & 0xFFFFFFFF;
$t4 = (($l4 & 255) !== $l4);
if ($t4) { break 1; }
$l1 = (($l1 & 255) + 4294967264) & 0xFFFFFFFF;
$t5 = (($l1 & 255) !== $l1);
if ($t5) { break 2; }
$l6 = __add64((__mul64(($l4 & 255), 95)), ($l1 & 255));
$t6 = !(($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t6) { break 3; }
if (($addr = $l0 + 1424) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t8 = __loadI3216U((($t7 + (((($l6 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = $t8;
$t9 = ($l1 === 0);
if ($t9) { break 5; }
$t10 = ($l1 === 32768);
if ($t10) { break 6; }
if (($addr = $l0 + 768) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$s0 = __fdiv((((float)__s32((__s16_32($l1 & 65535)))) * (1000.0)), ((float)$t11));
return $s0;
} while (false);
F45::run(2050405075, 41);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2050405075, 46);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2050405075, 35);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t12 = __loadI64((($l0 + 1456) & 0xFFFFFFFF));
$l5 = $t12;
$t13 = ($l5 === 0);
if ($t13) { break 2; }
do {
$l1 = ((((($l3 * 97) & 0xFFFFFFFF)) + $l2) & 0xFFFFFFFF) & 255;
$t14 = !(($l1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t14) { break 1; }
$t15 = ($l2 === 0);
if ($t15) { break 3; }
if (($addr = $l0 + 1448) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t16 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t18 = ($t17 !== $l2);
if ($t18) { break 3; }
if (($addr = $l1 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t19;
$t20 = ($l2 === 0);
if ($t20) { break 2; }
if (($addr = $l0 + 768) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$s0 = __fdiv((((float)($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2)) * (1000.0)), ((float)$t21));
return $s0;
} while (false);
F48::run(2050405075, 83);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$s0 = 0.0;
return $s0;
} while (false);
$t22 = F1310::run($l0, $l3, $l2);
return $t22;
}
}
