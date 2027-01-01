<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1750 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = $l2 & 1;
$l4 = ($l3) ? 46 : 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 0))) { goto B4; }
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (\ord($__bloodpdfEngineM[$addr]));
$l4 = namespace\__add64(((\is_int($v64 = $l4 * 31) ? $v64 : namespace\__mul64($l4, 31))), (((($l3) ? $l2 : (((((($l2 + 4294967205) & 0xFFFFFFFF) & 255) < 230)) ? $l2 : ($l2 | 32)))) & 255));
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
$l0 = ($l0 + 1) & 0xFFFFFFFF;
continue 1;
}
B4:
return 1 << ((((($l4 >> 6) & 288230376151711743)) ^ $l4) & 63);
}
}
