<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2671 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l6 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
$t0 = (($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t1;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t3 = __ltu64(((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t2), $l2);
if ($t3) { break 1; }
do {
do {
$t4 = (($l4 & 1) === 0);
if ($t4) { break 1; }
$t5 = F2672::run($l0, $l1, $l2, $l5);
$l2 = $t5;
break 2;
} while (false);
F2633::run($l6, $l0, $l1, $l2, $l3);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = (($t7 === 0)) ? $l2 : $t6;
} while (false);
$__bloodpdfEngineG0 = ($l6 + 16) & 0xFFFFFFFF;
$s0 = $l2;
return $s0;
} while (false);
F49::run(1437661611);
throw new \RuntimeException('wasm trap: unreachable');
}
}
