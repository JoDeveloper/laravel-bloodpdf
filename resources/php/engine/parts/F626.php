<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F626 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
do {
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t1;
$t2 = (($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
F48::run(694808922, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t4 = __loadF64((((($t3 + ((($l1 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 904) & 0xFFFFFFFF));
return (int)(($t4 > (0.02)));
}
}
