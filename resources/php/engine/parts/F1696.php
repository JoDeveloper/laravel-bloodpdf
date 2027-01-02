<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1696 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = $l2;
if ((($l1 !== $l3))) { goto B9; }
$l3 = $l1;
goto B6;
B9:
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = namespace\__s8_32((\ord($__bloodpdfEngineM[$addr])) & 255);
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(0)))) { goto B6; }
if ((($l4 === 63))) { goto B6; }
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l2 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
if (((($l4 & 255) !== 45))) { continue 1; }
break;
}
B6:
return (int)(!(($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)));
}
}
