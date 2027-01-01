<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1640 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l3 = ($l0 + 776) & 0xFFFFFFFF;
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l0 = 4294967295;
do {
do {
$t1 = ($l2 === 4294967295);
if ($t1) { break 1; }
$t2 = !(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$t3 = F531::run($l3, $l2);
$t4 = (($t3 & 1) === 0);
if ($t4) { break 2; }
$l0 = $l2;
} while (false);
$s0 = $l0;
return $s0;
} while (false);
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t6 = __loadI32((($t5 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l2 = $t6;
continue 1;
}
return $s0;
}
}
