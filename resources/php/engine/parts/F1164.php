<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1164 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$l4 = ($l0 + 120) & 0xFFFFFFFF;
if (($addr = $l0 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
$l6 = ((($l3 ^ \PHP_INT_MIN) < (65535 ^ \PHP_INT_MIN))) ? $l3 : 65535;
$l3 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l3 === 0);
if ($t2) { break 2; }
$t3 = __loadF32($l2);
$l7 = $t3;
$t4 = F74::run($l4, 4, 3047990947);
__storeF32($t4, $l7);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l2 = ($l2 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t5 = F74::run(($l0 + 144) & 0xFFFFFFFF, 12, 3047990947);
$l2 = $t5;
__storeI6416($l2 + 8, $l6);
__storeI6432($l2 + 4, $l5);
__storeI32($l2, $l1);
} while (false);
}
}
