<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2510 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = (F2508::run($l1, $l2));
$l2 = (($l9 === 1)) ? $l1 : $l2;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l8 + 72, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l8 + 64, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l8 + 56, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
$l10 = (F2508::run($l3, $l4));
$l1 = (($l10 === 1)) ? $l3 : $l4;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l8 + 48, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l8 + 40, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l8 + 32, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
$l1 = (F2508::run($l2, $l1));
$l4 = $l5 & 1;
$l2 = ($l4) ? (($l8 + 32) & 0xFFFFFFFF) : (($l8 + 56) & 0xFFFFFFFF);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l8 + 24, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l8 + 16, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l8 + 8, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
$l11 = 0.0;
if (($l7 & 1)) { goto B44; }
if (((((F2509::run(($l8 + 8) & 0xFFFFFFFF)) & 1) === 0))) { goto B44; }
$l11 = (F1561::run((namespace\__loadF64($l8 + 8))));
B44:
if ((($l4 === 0))) { goto B57; }
if ((($l1 !== 4294967295))) { goto B56; }
goto B55;
B57:
if ((($l1 === 1))) { goto B55; }
$l2 = (int)(($l10 !== (($l6 & 1) ? 4294967295 : 1)));
goto B54;
B56:
$l2 = (int)(($l9 !== (($l6 & 1) ? 4294967295 : 1)));
goto B54;
B55:
$l2 = 0;
B54:
namespace\__storeF64($l0 + 8, $l11);
namespace\__storeI328($l0, $l2);
$__bloodpdfEngineG0 = ($l8 + 80) & 0xFFFFFFFF;
}
}
