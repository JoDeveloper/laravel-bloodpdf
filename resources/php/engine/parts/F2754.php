<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2754 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l4 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadI64($l2 + 16));
$t1 = namespace\__loadI64($l2 + 8);
$l6 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t1;
if (((($l6 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B11; }
$l7 = (namespace\__loadI64($l3 + 16));
$t4 = namespace\__loadI64($l3 + 8);
if (((((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t4) !== $l6))) { goto B11; }
$l8 = (namespace\__loadI64($l1 + 16));
$t7 = namespace\__loadI64($l1 + 8);
$l9 = (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t7;
if (((($l9 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B25; }
$t9 = namespace\__loadI32($l2);
$l2 = (($l5 < -6917529027641081856)) ? $l2 : $t9;
$t10 = namespace\__loadI32($l3);
$l3 = (($l7 < -6917529027641081856)) ? $l3 : $t10;
if ((((namespace\f21($l2, $l3, ($l6 & 0xFFFFFFFF))) === 0))) { goto B25; }
$t13 = namespace\__loadI32($l1);
$l10 = (($l8 < -6917529027641081856)) ? $l1 : $t13;
$l5 = (F2760::run($l10, $l9, $l2, $l6, 0));
if ((($l5 !== $l9))) { goto B24; }
$l7 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l4 + 72, $l7);
namespace\__storeI64($l4 + 64, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 56, (namespace\__loadI64($l1)));
if ((($l7 > 0))) { goto B53; }
if ((($l7 !== -5764607523034234880))) { goto B52; }
B53:
namespace\f115(($l4 + 56) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l4 + 72));
B52:
$l9 = (namespace\__loadI64($l4 + 64));
$l2 = (namespace\__loadI32($l4 + 60));
$l1 = (namespace\__loadI32($l4 + 56));
goto B23;
B25:
$l7 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l4 + 96, $l7);
namespace\__storeI64($l4 + 88, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 80, (namespace\__loadI64($l1)));
if ((($l7 > 0))) { goto B79; }
if ((($l7 !== -5764607523034234880))) { goto B78; }
B79:
namespace\f115(($l4 + 80) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l4 + 96));
B78:
$l9 = (namespace\__loadI64($l4 + 88));
$l2 = (namespace\__loadI32($l4 + 84));
$l1 = (namespace\__loadI32($l4 + 80));
goto B23;
B24:
if ((((23 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B97; }
namespace\__zero24($l4 + 104);
F2758::run(($l4 + 104) & 0xFFFFFFFF, 0, $l10, $l9, 0, $l9);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l5 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B104; }
F2758::run(($l4 + 104) & 0xFFFFFFFF, $l5, $l3, $l6, 0, $l6);
$l5 = (F2760::run($l10, $l9, $l2, $l6, (\is_int($v64 = $l5 + $l6) ? $v64 : namespace\__add64($l5, $l6))));
continue 1;
}
B104:
F710::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 104) & 0xFFFFFFFF, $l9, 4284111841);
$l7 = (namespace\__loadI64($l4 + 24));
$l9 = (namespace\__loadI64($l4 + 16));
$l2 = (namespace\__loadI32($l4 + 12));
$l1 = (namespace\__loadI32($l4 + 8));
goto B23;
B97:
namespace\f73(($l4 + 32) & 0xFFFFFFFF, 0, 0, 0, 0, $l9, 1, 4284111841);
if ((!(($l9 ^ \PHP_INT_MIN) < (4294967296 ^ \PHP_INT_MIN)))) { goto B10; }
$l1 = (namespace\__loadI32($l4 + 32));
$l7 = (namespace\__loadI64($l4 + 48));
$l11 = ($l9 & 0xFFFFFFFF);
if ((($l11 === 0))) { goto B133; }
namespace\__copy($__bloodpdfEngineM, $l1, $l10, $l11);
B133:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l5 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B139; }
F2714::run($l1, $l9, $l5, $l3, $l6, 0, $l6);
$l5 = (F2760::run($l10, $l9, $l2, $l6, (\is_int($v64 = $l5 + $l6) ? $v64 : namespace\__add64($l5, $l6))));
continue 1;
}
B139:
$l2 = 0;
B23:
namespace\__storeI32($l0, $l1);
namespace\__storeI32($l0 + 4, $l2);
namespace\__storeI64($l0 + 8, $l9);
namespace\__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l4 + 128) & 0xFFFFFFFF;
return;
B11:
F49::run(2142055920);
namespace\__trap();
B10:
namespace\f48(2142055920, 105);
namespace\__trap();
}
}
