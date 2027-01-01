<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F6 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = ((4294967280 ^ \PHP_INT_MIN) < ($l0 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$l1 = 1;
$l2 = (((($l0 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF) >> (16 & 31);
$l3 = \intdiv(\strlen($__bloodpdfEngineM) - 8, 65536);
$t1 = ($l2 < $l3);
if ($t1) { break 2; }
$l1 = 1;
$t2 = __grow($__bloodpdfEngineM, ((($l2 - $l3) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF);
$t3 = ($t2 !== 4294967295);
if ($t3) { break 2; }
} while (false);
$l1 = 0;
} while (false);
return $l1;
}
}
