<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1456 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l7 = 0;
F716::run($l0, $l1);
namespace\f99($l0, 32);
F716::run($l0, $l2);
namespace\f99($l0, 32);
F716::run($l0, $l3);
namespace\f99($l0, 32);
F716::run($l0, $l4);
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l7 = (int)(($l6 < -6917529027641081856));
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
namespace\f98($l0, ($l7) ? $l5 : $t0, ($l7) ? (((($l6 >> 56) & 255)) & 31) : $t2);
}
}
