<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F603 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t1;
$t2 = !(($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$l3 = 0;
do {
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = ($t3 !== 4);
if ($t4) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t6 = __loadI328U((((($t5 + ((($l2 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3070) & 0xFFFFFFFF));
$l3 = (int)(($t6 < 2));
} while (false);
$s0 = $l3;
return $s0;
} while (false);
F48::run(821433828, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}
