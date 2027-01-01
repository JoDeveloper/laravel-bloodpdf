<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F565 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
if (($addr = $l1 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = (($l0 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
F48::run(1240786188, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l1 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3 = __loadF64((($t2 + ((($l0 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF));
return $t3;
}
}
