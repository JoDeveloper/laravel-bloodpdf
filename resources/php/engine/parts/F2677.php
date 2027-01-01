<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2677 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l4 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (\is_int($v64 = $l3 - $l2) ? $v64 : namespace\__sub64($l3, $l2));
$l6 = ($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l5 ^ \PHP_INT_MIN) < (24 ^ \PHP_INT_MIN)))) { goto B14; }
if ((!(($l2 ^ \PHP_INT_MIN) < (330 ^ \PHP_INT_MIN)))) { goto B13; }
F685::run($l4, $l6, 23, 1509466665);
$l7 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l4 + 88, $l7);
$l8 = (namespace\__loadI64($l4 + 8));
namespace\__storeI64($l4 + 80, $l8);
$l9 = (namespace\__loadI32($l4 + 4));
namespace\__storeI32($l4 + 76, $l9);
$l10 = (namespace\__loadI32($l4));
namespace\__storeI32($l4 + 72, $l10);
$l11 = (namespace\__loadI64($l0 + 16));
$t7 = namespace\__loadI64($l0 + 8);
if ((((int)(($l11 !== (PHP_INT_MIN)))) & ((int)((($l11 | $t7) !== 0))))) { goto B35; }
if ((namespace\__ltu64(-6917529027641081857, $l7))) { goto B35; }
namespace\__storeI64($l0 + 16, $l7);
namespace\__storeI64($l0 + 8, $l8);
namespace\__storeI32($l0 + 4, $l9);
namespace\__storeI32($l0, $l10);
goto B34;
B35:
$l9 = (int)(($l7 < -6917529027641081856));
F515::run($l0, ($l9) ? (($l4 + 72) & 0xFFFFFFFF) : $l10, ($l9) ? (((($l7 >> 56) & 255)) & 31) : $l8, 1509466665);
if ((($l7 < 1))) { goto B34; }
if ((((namespace\__loadI64($l4 + 88)) < 1))) { goto B34; }
namespace\f64(($l4 + 72) & 0xFFFFFFFF);
B34:
$l2 = (\is_int($v64 = $l2 + 23) ? $v64 : namespace\__add64($l2, 23));
$l5 = (\is_int($v64 = $l5 + -23) ? $v64 : namespace\__add64($l5, -23));
$l6 = ($l6 + 23) & 0xFFFFFFFF;
continue 1;
}
B14:
if ((!(($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B64; }
if ((!(($l3 ^ \PHP_INT_MIN) < (353 ^ \PHP_INT_MIN)))) { goto B12; }
F685::run(($l4 + 24) & 0xFFFFFFFF, ($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l5, 1509466665);
$l7 = (namespace\__loadI64($l4 + 40));
namespace\__storeI64($l4 + 64, $l7);
$l2 = (namespace\__loadI64($l4 + 32));
namespace\__storeI64($l4 + 56, $l2);
$l10 = (namespace\__loadI32($l4 + 28));
namespace\__storeI32($l4 + 52, $l10);
$l6 = (namespace\__loadI32($l4 + 24));
namespace\__storeI32($l4 + 48, $l6);
$l5 = (namespace\__loadI64($l0 + 16));
$t20 = namespace\__loadI64($l0 + 8);
if ((((int)(($l5 !== (PHP_INT_MIN)))) & ((int)((($l5 | $t20) !== 0))))) { goto B82; }
if ((namespace\__ltu64(-6917529027641081857, $l7))) { goto B82; }
namespace\__storeI64($l0 + 16, $l7);
namespace\__storeI64($l0 + 8, $l2);
namespace\__storeI32($l0 + 4, $l10);
namespace\__storeI32($l0, $l6);
goto B64;
B82:
$l10 = (int)(($l7 < -6917529027641081856));
F515::run($l0, ($l10) ? (($l4 + 48) & 0xFFFFFFFF) : $l6, ($l10) ? (((($l7 >> 56) & 255)) & 31) : $l2, 1509466665);
if ((($l7 < 1))) { goto B64; }
if ((((namespace\__loadI64($l4 + 64)) < 1))) { goto B64; }
namespace\f64(($l4 + 48) & 0xFFFFFFFF);
B64:
$__bloodpdfEngineG0 = ($l4 + 96) & 0xFFFFFFFF;
return;
B13:
namespace\f48(754733332, 14);
namespace\__trap();
B12:
namespace\f48(754733332, 35);
namespace\__trap();
}
}
