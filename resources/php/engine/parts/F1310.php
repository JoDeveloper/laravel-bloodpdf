<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1310 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = F967::run($l0, $l1, $l2);
$l2 = $t0;
$t1 = $l2;
if ($t1) { break 1; }
$s0 = 0.0;
return $s0;
} while (false);
if (($addr = $l0 + 768) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
return __fdiv((((float)($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2)) * (1000.0)), ((float)$t2));
}
}
