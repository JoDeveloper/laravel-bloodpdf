<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F822 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22, $l23) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
if (($addr = $l17) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l13) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
F831::run($l0, $l1, $l4, $l5, $l6, $l7, $l9 & (((int)(($l8 > (0.0)))) | ((int)(($t0 !== 0)))), $l10, $t1, $t2, $t3, $t4, $l18, $l19, $l20, $l21, $l22, $l23);
F832::run($l0, $l1, $l2, $l3, $l6, $l7, $l8, $l11, $l12, $l13, $l14, $l15, $l16, $l17);
}
}
