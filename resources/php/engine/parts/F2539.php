<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2539 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
$l3 = $l3 & 1;
$t0 = ($l3 === 0);
if ($t0) { break 1; }
if (($addr = $l0 + 544) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($t1 + 1) & 0xFFFFFFFF;
$t2 = ($l4 === 0);
if ($t2) { break 2; }
__storeI32($l0 + 544, $l4);
if (($addr = $l0 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t4 = !__ltu64(($l2 & 65535), $t3);
if ($t4) { break 3; }
if (($addr = $l0 + 392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t6 = F299::run(($t5 + (__mul32(($l2 & 65535), 24))) & 0xFFFFFFFF, 1248432);
$t7 = (($t6 & 1) === 0);
if ($t7) { break 7; }
if (($addr = $l0 + 548) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($t8 + 1) & 0xFFFFFFFF;
$t9 = ($l4 === 0);
if ($t9) { break 4; }
__storeI32($l0 + 548, $l4);
break 7;
} while (false);
$l4 = $l2 & 65535;
if (($addr = $l0 + 580) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t11 = ($l4 === $t10);
if ($t11) { break 5; }
if (($addr = $l0 + 582) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t13 = ($l4 !== $t12);
if ($t13) { break 6; }
if (($addr = $l0 + 556) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($t14 + 1) & 0xFFFFFFFF;
$t15 = ($l4 === 0);
if ($t15) { break 4; }
__storeI32($l0 + 556, $l4);
break 6;
} while (false);
F45::run(1698005900, 7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1698005900, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1698005900, 22);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1698005900, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0 + 552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($t16 + 1) & 0xFFFFFFFF;
$t17 = ($l4 === 0);
if ($t17) { break 2; }
__storeI32($l0 + 552, $l4);
} while (false);
do {
do {
if (($addr = $l0 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t18;
$t19 = ((127 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t19) { break 1; }
$t20 = F74::run(($l0 + 440) & 0xFFFFFFFF, 4, 3396011801);
__storeI32($t20, $l1);
break 2;
} while (false);
$t21 = F74::run(($l0 + 464) & 0xFFFFFFFF, 4, 3396011801);
$l0 = $t21;
__storeI328($l0 + 2, $l3);
__storeI3216($l0, $l2);
} while (false);
$s0 = (int)((($l5 ^ \PHP_INT_MIN) < (128 ^ \PHP_INT_MIN)));
return $s0;
} while (false);
F45::run(1698005900, 35);
throw new \RuntimeException('wasm trap: unreachable');
}
}
