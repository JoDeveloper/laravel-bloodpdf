<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1722 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l3 = 0;
if ((($l2 === 0))) { goto B4; }
$l3 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B4; }
if ((((namespace\__loadI32((((($l0 + (namespace\__mul32((($l3 & 0xFFFFFFFF)), 96))) & 0xFFFFFFFF) + 72) & 0xFFFFFFFF))) === $l2))) { goto B3; }
B4:
$l0 = ($l0 + 72) & 0xFFFFFFFF;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 !== $l3))) { goto B18; }
$s0 = $l1;
return $s0;
B18:
if ((((namespace\__loadI32($l0)) === $l2))) { goto B3; }
$l0 = ($l0 + 96) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
continue 1;
}
B3:
return $l3;
}
}
