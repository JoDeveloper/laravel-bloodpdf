<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1136 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
if (($addr = $l0 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = (($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
F48::run(75403080, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0 + 2552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3 = __loadI64((((($t2 + (__mul32((($l1 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF) + 488) & 0xFFFFFFFF));
return (int)(!(($l2 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)));
}
}
