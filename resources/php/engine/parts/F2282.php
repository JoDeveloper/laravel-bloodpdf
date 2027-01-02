<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2282 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l4 = (F1551::run($l2));
$l5 = (F1551::run($l3));
if (($addr = $l0 + 55) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B8; }
namespace\f94($l1, 1094564, 8);
F2107::run($l1, $l4);
namespace\f95($l1, 32);
F2107::run($l1, $l5);
namespace\f94($l1, 1095003, 4);
namespace\__storeI328($l0 + 55, 1);
goto B7;
B8:
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((($l4 === $l6))) { goto B22; }
$t6 = (int)(($l6 > 0));
$l6 = (\is_int($v64 = $l4 - $l6) ? $v64 : namespace\__sub64($l4, $l6));
if (($t6 ^ ((int)(($l6 < $l4))))) { goto B28; }
F2107::run($l1, $l6);
namespace\f95($l1, 32);
goto B21;
B28:
namespace\f45(1955161129, 43);
namespace\__trap();
B22:
namespace\f94($l1, 1094839, 2);
B21:
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$t9 = (int)(($l6 > 0));
$l6 = (\is_int($v64 = $l5 - $l6) ? $v64 : namespace\__sub64($l5, $l6));
if ((($t9 !== ((int)(($l6 < $l5)))))) { goto B6; }
F2107::run($l1, $l6);
F722::run($l1, 174347296);
B7:
namespace\__storeI64($l0 + 40, $l5);
namespace\__storeI64($l0 + 32, $l4);
return;
B6:
namespace\f45(1955161129, 52);
namespace\__trap();
}
}
