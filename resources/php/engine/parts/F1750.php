<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1750 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l3 = $l2 & 1;
$l4 = ($l3) ? 46 : 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l1 === 0);
if ($t0) { break 2; }
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t1;
$l4 = __add64(((\is_int($v64 = $l4 * 31) ? $v64 : __mul64($l4, 31))), (((($l3) ? $l2 : (((((($l2 + 4294967205) & 0xFFFFFFFF) & 255) < 230)) ? $l2 : ($l2 | 32)))) & 255));
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
$l0 = ($l0 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
return 1 << ((((($l4 >> 6) & 288230376151711743)) ^ $l4) & 63);
}
}
