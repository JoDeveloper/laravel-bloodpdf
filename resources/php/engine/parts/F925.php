<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F925 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l2 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI64($l0 + 8));
if ((($l3 === 0))) { goto B13; }
namespace\__storeI64($l0 + 8, 0);
$l4 = (namespace\__loadI32($l0));
namespace\__storeI64($l0, 0);
$l5 = (namespace\__loadI64($l0 + 16));
namespace\__storeI64($l0 + 16, 0);
$l6 = (namespace\__loadI64($l1 + 16));
$t5 = namespace\__loadI64($l1 + 8);
$l7 = (int)(($l6 < -6917529027641081856));
$l8 = ($l7) ? (((($l6 >> 56) & 255)) & 31) : $t5;
$l9 = ($l8 & 0xFFFFFFFF);
$t6 = namespace\__loadI32($l1);
$l10 = ($l7) ? $l1 : $t6;
$l6 = $l3;
$l1 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B35; }
namespace\__copy($__bloodpdfEngineM, $l2, $l1, 80);
if ((($l5 !== 0))) { goto B41; }
F926::run($l2);
B41:
namespace\__copy($__bloodpdfEngineM, ($l2 + 80) & 0xFFFFFFFF, $l2, 80);
$l11 = (namespace\__loadI64($l2 + 96));
$t10 = namespace\__loadI64($l2 + 88);
$l7 = (int)(($l11 < -6917529027641081856));
if ((((($l7) ? (((($l11 >> 56) & 255)) & 31) : $t10) !== $l8))) { goto B49; }
if ((($l8 === 0))) { goto B48; }
$t13 = namespace\__loadI32($l2 + 80);
if ((((namespace\f21(($l7) ? (($l2 + 80) & 0xFFFFFFFF) : $t13, $l10, $l9)) === 0))) { goto B48; }
B49:
$t16 = namespace\f74($l0, 80, 1240453659);
namespace\__copy($__bloodpdfEngineM, $t16, $l2, 80);
goto B47;
B48:
F927::run($l2);
B47:
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l1 = ($l1 + 80) & 0xFFFFFFFF;
continue 1;
}
B35:
$l6 = (namespace\__loadI64(0 + 1298840));
$l11 = $l6 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l11 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1)))) | ($l6 & -4294967296));
F928::run($l4, ($l4) ? ((($l5 === 0)) ? $l3 : 0) : $l3, $l5);
namespace\__storeI6432(0 + 1298840, $l6);
B13:
$__bloodpdfEngineG0 = ($l2 + 160) & 0xFFFFFFFF;
}
}
