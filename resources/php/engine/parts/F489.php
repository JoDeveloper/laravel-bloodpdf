<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F489 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
namespace\__storeI64($l5 + 24, $l4);
namespace\__storeI64($l5 + 16, $l3);
namespace\__storeI32($l5 + 12, $l2);
namespace\__storeI32($l5 + 8, $l1);
$l6 = (int)(($l4 < -6917529027641081856));
$l7 = ($l6) ? (((($l4 >> 56) & 255)) & 31) : $l3;
$l8 = ($l7 & 0xFFFFFFFF);
$l9 = ($l0 + 3344) & 0xFFFFFFFF;
$l10 = ($l6) ? (($l5 + 8) & 0xFFFFFFFF) : $l1;
$l6 = (namespace\__loadI32($l0 + 3344));
$l11 = (namespace\__loadI64($l0 + 3352));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B26; }
$l12 = (namespace\__loadI64((($l6 + 16) & 0xFFFFFFFF)));
$t4 = namespace\__loadI64((($l6 + 8) & 0xFFFFFFFF));
$l0 = (int)(($l12 < -6917529027641081856));
if ((((($l0) ? (((($l12 >> 56) & 255)) & 31) : $t4) !== $l7))) { goto B32; }
if ((($l7 === 0))) { goto B31; }
$t7 = namespace\__loadI32($l6);
if ((((namespace\f21(($l0) ? $l6 : $t7, $l10, $l8)) === 0))) { goto B31; }
B32:
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l6 = ($l6 + 24) & 0xFFFFFFFF;
continue 1;
B31:
break;
}
if ((($l4 < 1))) { goto B25; }
namespace\f64(($l5 + 8) & 0xFFFFFFFF);
goto B25;
B26:
F343::run($l9, $l1, $l2, $l3, $l4);
B25:
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}
