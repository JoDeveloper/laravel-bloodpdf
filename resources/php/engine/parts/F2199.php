<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2199 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = ($l2 > 128);
if ($t0) { break 1; }
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
$t2 = !(($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
$l6 = ($l5 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t4 = __loadI328U((($l6 + 26) & 0xFFFFFFFF));
$t5 = ($t4 !== 1);
if ($t5) { break 1; }
F2051::run($l0, $l1, $l3);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l1 = ($l6 + 4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t6;
$t7 = ($l1 === 4294967295);
if ($t7) { break 2; }
F2199::run($l0, $l1, $l2, $l3);
$t8 = !(($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t8) { break 3; }
$l1 = ((($l5 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
return;
} while (false);
F48::run(2062150519, 56);
throw new \RuntimeException('wasm trap: unreachable');
}
}
