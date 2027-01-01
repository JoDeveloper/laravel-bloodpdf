<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F970 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t1;
$l6 = ($l5 & 0xFFFFFFFF);
$t2 = namespace\__loadI32($l1);
$l7 = ($l4) ? $l1 : $t2;
$l8 = ($l0 + 232) & 0xFFFFFFFF;
$l9 = 0;
$l10 = (namespace\__loadI64($l0 + 240));
$l3 = $l10;
$l11 = (namespace\__loadI32($l0 + 232));
$l4 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B24; }
$l12 = (namespace\__loadI64((($l4 + 16) & 0xFFFFFFFF)));
$t7 = namespace\__loadI64((($l4 + 8) & 0xFFFFFFFF));
$l13 = (int)(($l12 < -6917529027641081856));
if ((((($l13) ? (((($l12 >> 56) & 255)) & 31) : $t7) !== $l5))) { goto B30; }
if ((($l5 === 0))) { goto B29; }
$t10 = namespace\__loadI32($l4);
if ((((namespace\f21(($l13) ? $l4 : $t10, $l7, $l6)) === 0))) { goto B29; }
B30:
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l4 = ($l4 + 80) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 1;
B29:
break;
}
if ((((namespace\__loadI64($l0 + 248)) !== 0))) { goto B51; }
namespace\__store24($l2 + 8, 0, $l10, $l11);
F971::run(($l2 + 8) & 0xFFFFFFFF, $l10, $l10);
$l11 = (namespace\__loadI32($l2 + 8));
$l3 = (namespace\__loadI64($l2 + 16));
namespace\__store24($l0 + 232, (namespace\__loadI64($l2 + 24)), $l3, $l11);
B51:
$l4 = ($l11 + ((($l9 * 80) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F972::run($l4);
goto B23;
B24:
$l4 = (namespace\f74($l8, 80, 3487039337));
B23:
namespace\__copy($__bloodpdfEngineM, $l4, $l1, 80);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
