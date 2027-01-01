<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1469 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l3 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l0 + 52) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B10; }
if (($addr = $l0 + 56) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((\ord($__bloodpdfEngineM[$addr])) & 255) === ($l3 & 255)))) { goto B9; }
B10:
$l4 = (namespace\__loadI328U($l2 + 1));
goto B8;
B9:
if (($addr = $l0 + 57) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l2 + 1) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\ord($__bloodpdfEngineM[$addr]));
if ((($l5 !== $l4))) { goto B8; }
$l4 = $l5;
if (($addr = $l0 + 58) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 2) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
if ((($t9 === $t10))) { goto B7; }
B8:
F1441::run($l1, $l2);
namespace\__storeI328($l0 + 57, $l4);
namespace\__storeI328($l0 + 56, $l3);
namespace\__storeI328($l0 + 52, 1);
namespace\__storeI328($l0 + 58, (namespace\__loadI328U($l2 + 2)));
B7:
}
}
