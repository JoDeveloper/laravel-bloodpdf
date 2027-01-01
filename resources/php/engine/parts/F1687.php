<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1687 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
do {
if (($addr = $l0 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
$t1 = !(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$l4 = 0;
do {
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = $t2;
if ($t3) { break 1; }
$l0 = ($l1 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l0 + 3084) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = ($t4 === 2);
if ($t5) { break 1; }
$t6 = F168::run($l0);
$t7 = $t6 & 1;
if ($t7) { break 1; }
if (($addr = $l0 + 3038) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$l4 = (int)(($t8 === 0));
} while (false);
$s0 = $l4;
return $s0;
} while (false);
F48::run(854686291, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}
