<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2011 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t0;
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t1;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t2;
$l12 = $l11 - $l8;
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t3;
$l14 = $l13 - $l8;
F2012::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l12, $l14);
$l10 = $l8 + ($l11 + $l10);
F2012::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l10, $l14);
$l8 = $l8 + ($l13 + $l9);
F2012::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l10, $l8);
F2012::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l12, $l8);
}
}
