<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F18 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l4 = 0;
$l2 = 0;
$l3 = (\is_int($v64 = $l1 * $l0) ? $v64 : namespace\__mul64($l1, $l0));
if ((((2147483647 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B4; }
$l2 = 0;
$l1 = (namespace\__loadI32(0 + 1293444));
$l4 = ($l3 & 0xFFFFFFFF);
$l0 = (F3::run($l4, 16));
if ((($l0 === 0))) { goto B4; }
$l2 = ($l1 - $l0) & 0xFFFFFFFF;
$l2 = (($l2 > $l1)) ? 0 : $l2;
$l2 = (($l2 < $l4)) ? $l2 : $l4;
if ((($l2 === 0))) { goto B16; }
if ((($l2 === 0))) { goto B16; }
namespace\__fill($__bloodpdfEngineM, $l0, 0, $l2);
B16:
$l2 = $l0;
B4:
return $l2;
}
}
