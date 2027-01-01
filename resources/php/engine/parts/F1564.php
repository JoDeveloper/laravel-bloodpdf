<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1564 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
do {
do {
if (($addr = $l1 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = !(($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
do {
if (($addr = $l1 + 280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($l2 & 0xFFFFFFFF);
$t3 = F378::run(($t2 + (($l4 << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l3);
$l5 = $t3;
$t4 = (($l5 & 255) !== 1);
if ($t4) { break 1; }
$s0 = $l5 & -4294967295;
return $s0;
} while (false);
$l5 = 0;
do {
if (($addr = $l1 + 372) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$t6 = $t5;
if ($t6) { break 1; }
F2050::run($l0, $l1);
if (($addr = $l1 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = !(($l2 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN));
if ($t8) { break 3; }
if (($addr = $l1 + 280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t10 = F378::run(($t9 + (($l4 << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l3);
$l5 = $t10;
} while (false);
$s0 = $l5;
return $s0;
} while (false);
F48::run(1782596857, 7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1782596857, 26);
throw new \RuntimeException('wasm trap: unreachable');
}
}
