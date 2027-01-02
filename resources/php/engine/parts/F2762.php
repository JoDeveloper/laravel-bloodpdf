<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2762 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l7 = 0;
if ((namespace\__ltu64($l1, ((\is_int($v64 = $l3 + 4) ? $v64 : namespace\__add64($l3, 4)))))) { goto B4; }
$l0 = ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l6 = namespace\__add64(((\is_int($v64 = $l1 - $l3) ? $v64 : namespace\__sub64($l1, $l3))), -4);
$l7 = ($l3 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l6 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B4; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) !== $l4))) { goto B14; }
if ((((namespace\__loadI32((($l0 + $l7) & 0xFFFFFFFF))) !== $l5))) { goto B14; }
$l1 = $l2;
goto B4;
B14:
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
continue 1;
}
B4:
return $l1;
}
}
