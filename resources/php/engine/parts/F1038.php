<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1038 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l3 = (namespace\__loadI64($l2 + 16));
$t1 = namespace\__loadI64($l2 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t1;
if ((($l5 !== 0))) { goto B11; }
$l6 = 0;
goto B10;
B11:
$l7 = ($l0 + 8) & 0xFFFFFFFF;
$l3 = (namespace\__loadI64($l1 + 240));
$l6 = 0;
$t4 = namespace\__loadI32($l2);
$l8 = ($l4) ? $l2 : $t4;
$l9 = ($l5 & 0xFFFFFFFF);
$l10 = ($l9 + 4294967295) & 0xFFFFFFFF;
$l11 = (namespace\__loadI328U((($l8 + $l10) & 0xFFFFFFFF))) & 255;
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B10; }
$l4 = ((namespace\__loadI32($l1 + 232)) + $l2) & 0xFFFFFFFF;
$l12 = (namespace\__loadI64((($l4 + 16) & 0xFFFFFFFF)));
$t9 = namespace\__loadI64((($l4 + 8) & 0xFFFFFFFF));
$l13 = (int)(($l12 < -6917529027641081856));
if ((((($l13) ? (((($l12 >> 56) & 255)) & 31) : $t9) !== $l5))) { goto B38; }
$t11 = namespace\__loadI32($l4);
$l13 = ($l13) ? $l4 : $t11;
if ((((namespace\__loadI328U((($l13 + $l10) & 0xFFFFFFFF))) !== $l11))) { goto B38; }
if ((((namespace\f21($l13, $l8, $l9)) === 0))) { goto B37; }
B38:
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l2 = ($l2 + 80) & 0xFFFFFFFF;
continue 1;
B37:
break;
}
namespace\__copy($__bloodpdfEngineM, $l7, $l4, 80);
F2153::run($l7);
$l6 = 1;
B10:
namespace\__storeI328($l0, $l6);
}
}
