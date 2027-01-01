<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F6 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
if ((((4294967280 ^ \PHP_INT_MIN) < ($l0 ^ \PHP_INT_MIN)))) { goto B5; }
$l1 = 1;
$l2 = (((($l0 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF) >> (16 & 31);
$l3 = \intdiv(\strlen($__bloodpdfEngineM) - 8, 65536);
if ((($l2 < $l3))) { goto B4; }
$l1 = 1;
if ((((namespace\__grow($__bloodpdfEngineM, ((($l2 - $l3) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF)) !== 4294967295))) { goto B4; }
B5:
$l1 = 0;
B4:
return $l1;
}
}
