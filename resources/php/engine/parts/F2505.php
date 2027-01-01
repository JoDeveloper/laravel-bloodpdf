<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2505 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0;
$l2 = (F2506::run($l0));
$l3 = (F2506::run($l1));
$l2 = $l2 & 1;
if ((($l2 === 0))) { goto B10; }
if (((($l3 & 1) === 0))) { goto B10; }
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (F1555::run((\unpack('e', $__bloodpdfEngineM, $addr)[1])));
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (F1555::run((\unpack('e', $__bloodpdfEngineM, $addr)[1])));
if ((($l4 > ($l5 + (0.0001))))) { goto B9; }
$l3 = 4294967295;
if (((($l4 + (0.0001)) < $l5))) { goto B8; }
if (($addr = $l0 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (namespace\__loadI32((((\ord($__bloodpdfEngineM[$addr])) << (2 & 31)) & 0xFFFFFFFF) + 1244776));
if (($addr = $l1 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (namespace\__loadI32((((\ord($__bloodpdfEngineM[$addr])) << (2 & 31)) & 0xFFFFFFFF) + 1244776));
if ((($l2 > $l6))) { goto B9; }
if ((($l2 < $l6))) { goto B8; }
$l3 = 1;
if (($addr = $l0 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l0 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l1 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l1 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l0 < $l1))) { goto B8; }
$s0 = (($l0 > $l1)) ? 4294967295 : 0;
return $s0;
B10:
$s0 = ($l2) ? 1 : ((0 - ($l3 & 1)) & 0xFFFFFFFF);
return $s0;
B9:
$l3 = 1;
B8:
return $l3;
}
}
