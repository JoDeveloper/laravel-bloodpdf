<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F755 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0.0;
$l3 = 0.0;
do {
do {
if (($addr = $l1 + 916) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = $t0;
if ($t1) { break 1; }
if (($addr = $l1 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t2;
$t3 = ($l2 <= (0.0));
if ($t3) { break 1; }
__storeI64($l0 + 8, -4481700220488384512);
if (($addr = $l1 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t4;
if (($addr = $l1 + 840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 16, __fdiv((($l3 + $t5) - $l3), $l2));
__storeF64($l0, $l3 + (__fdiv(($l3 - $l3), $l2)));
$l3 = 2000000000.0;
break 2;
} while (false);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
__storeI64($l0 + 16, -4616189618054758400);
$l3 = -1.0;
} while (false);
__storeF64($l0 + 24, $l3);
}
}
