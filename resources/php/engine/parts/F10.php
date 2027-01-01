<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F10 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = ($l0 === 0);
if ($t0) { break 1; }
$t1 = F11::run($l0);
$l0 = $t1;
$t2 = ($l0 === 0);
if ($t2) { break 2; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t3;
__storeI64($l0, 0);
$l2 = $l1 & 4294967280;
do {
$t4 = $l1 & 2;
if ($t4) { break 1; }
$t5 = __loadI32((($l0 + 4294967292) & 0xFFFFFFFF));
$l1 = $t5;
$l0 = ($l0 - $l1) & 0xFFFFFFFF;
F7::run($l0, $l1);
$l2 = ($l1 + $l2) & 0xFFFFFFFF;
} while (false);
do {
$l1 = ($l2 + $l0) & 0xFFFFFFFF;
$t6 = __loadI32(0 + 1292740);
$t7 = ($l1 >= $t6);
if ($t7) { break 1; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t8;
$t9 = $l3 & 1;
if ($t9) { break 1; }
$l3 = $l3 & 4294967280;
F7::run($l1, $l3);
$l2 = ($l3 + $l2) & 0xFFFFFFFF;
} while (false);
F8::run($l0, $l2);
} while (false);
return;
} while (false);
F12::run(1097356);
throw new \RuntimeException('wasm trap: unreachable');
}
}
