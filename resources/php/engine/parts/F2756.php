<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2756 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l4 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadI64($l2 + 16));
$t1 = namespace\__loadI64($l2 + 8);
$l6 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t1;
if (((($l6 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B17; }
$l7 = (namespace\__loadI64($l3 + 16));
$t4 = namespace\__loadI64($l3 + 8);
$l8 = (($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t4;
if ((!(($l6 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B17; }
$l9 = (namespace\__loadI64($l1 + 16));
$t7 = namespace\__loadI64($l1 + 8);
$l10 = (int)(($l9 < -6917529027641081856));
$l11 = ($l10) ? (((($l9 >> 56) & 255)) & 31) : $t7;
if ((!(($l11 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B30; }
$l5 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l4 + 120, $l5);
namespace\__storeI64($l4 + 112, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 104, (namespace\__loadI64($l1)));
if ((($l5 > 0))) { goto B46; }
if ((($l5 !== -5764607523034234880))) { goto B45; }
B46:
namespace\f115(($l4 + 104) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 120));
B45:
$l9 = (namespace\__loadI64($l4 + 112));
$l1 = (namespace\__loadI32($l4 + 108));
$l3 = (namespace\__loadI32($l4 + 104));
goto B12;
B30:
$t18 = namespace\__loadI32($l1);
$l10 = ($l10) ? $l1 : $t18;
$t19 = namespace\__loadI32($l2);
$l2 = (($l5 < -6917529027641081856)) ? $l2 : $t19;
$l12 = (F2760::run($l10, $l11, $l2, $l6, 0));
if ((($l12 !== $l11))) { goto B64; }
$l5 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l4 + 96, $l5);
namespace\__storeI64($l4 + 88, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 80, (namespace\__loadI64($l1)));
if ((($l5 > 0))) { goto B81; }
if ((($l5 !== -5764607523034234880))) { goto B80; }
B81:
namespace\f115(($l4 + 80) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 96));
B80:
$l9 = (namespace\__loadI64($l4 + 88));
$l1 = (namespace\__loadI32($l4 + 84));
$l3 = (namespace\__loadI32($l4 + 80));
goto B12;
B64:
namespace\__storeI64($l4 + 152, 0);
namespace\__storeI64($l4 + 160, 0);
namespace\__storeI64($l4 + 168, 0);
if ((((23 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B14; }
if ((!(($l11 ^ \PHP_INT_MIN) < (24 ^ \PHP_INT_MIN)))) { goto B14; }
$l9 = (\is_int($v64 = $l12 + $l8) ? $v64 : namespace\__add64($l12, $l8));
if ((((23 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B14; }
$l13 = (namespace\__loadI32($l3));
namespace\__zero24($l4 + 128);
F2758::run(($l4 + 128) & 0xFFFFFFFF, 0, $l10, $l11, 0, $l12);
$l13 = (($l7 < -6917529027641081856)) ? $l3 : $l13;
F2758::run(($l4 + 128) & 0xFFFFFFFF, $l12, $l13, $l8, 0, $l8);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = (\is_int($v64 = $l12 + $l6) ? $v64 : namespace\__add64($l12, $l6));
$l12 = (F2760::run($l10, $l11, $l2, $l6, $l5));
$l7 = (\is_int($v64 = $l12 - $l5) ? $v64 : namespace\__sub64($l12, $l5));
if ((namespace\__ltu64(((\is_int($v64 = 23 - $l9) ? $v64 : namespace\__sub64(23, $l9))), $l7))) { goto B121; }
F2758::run(($l4 + 128) & 0xFFFFFFFF, $l9, $l10, $l11, $l5, $l7);
$l9 = (\is_int($v64 = $l7 + $l9) ? $v64 : namespace\__add64($l7, $l9));
if ((($l12 === $l11))) { goto B117; }
if ((!namespace\__ltu64(((\is_int($v64 = 23 - $l9) ? $v64 : namespace\__sub64(23, $l9))), $l8))) { goto B120; }
$l5 = $l12;
B121:
namespace\f93(($l4 + 56) & 0xFFFFFFFF, (\is_int($v64 = $l11 + $l8) ? $v64 : namespace\__add64($l11, $l8)));
namespace\__storeI64($l4 + 168, (namespace\__loadI64($l4 + 72)));
namespace\__storeI64($l4 + 160, (namespace\__loadI64($l4 + 64)));
namespace\__storeI64($l4 + 152, (namespace\__loadI64($l4 + 56)));
if ((!(($l9 ^ \PHP_INT_MIN) < (25 ^ \PHP_INT_MIN)))) { goto B15; }
namespace\f205(($l4 + 152) & 0xFFFFFFFF, ($l4 + 128) & 0xFFFFFFFF, $l9);
goto B13;
B120:
F2758::run(($l4 + 128) & 0xFFFFFFFF, $l9, $l13, $l8, 0, $l8);
$l9 = (\is_int($v64 = $l9 + $l8) ? $v64 : namespace\__add64($l9, $l8));
continue 1;
}
B117:
if ((!(($l9 ^ \PHP_INT_MIN) < (25 ^ \PHP_INT_MIN)))) { goto B16; }
F710::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 128) & 0xFFFFFFFF, $l9, 890112709);
$l5 = (namespace\__loadI64($l4 + 24));
$l9 = (namespace\__loadI64($l4 + 16));
$l1 = (namespace\__loadI32($l4 + 12));
$l3 = (namespace\__loadI32($l4 + 8));
goto B12;
B17:
F49::run(445056354);
namespace\__trap();
B16:
namespace\f48(445056354, 170);
namespace\__trap();
B15:
namespace\f48(445056354, 183);
namespace\__trap();
B14:
namespace\f93(($l4 + 32) & 0xFFFFFFFF, $l11);
namespace\__storeI64($l4 + 168, (namespace\__loadI64($l4 + 48)));
namespace\__storeI64($l4 + 160, (namespace\__loadI64($l4 + 40)));
namespace\__storeI64($l4 + 152, (namespace\__loadI64($l4 + 32)));
F2664::run(($l4 + 152) & 0xFFFFFFFF, $l1, 0, $l12);
namespace\f180(($l4 + 152) & 0xFFFFFFFF, $l3);
$l5 = (\is_int($v64 = $l12 + $l6) ? $v64 : namespace\__add64($l12, $l6));
B13:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = (F2760::run($l10, $l11, $l2, $l6, $l5));
if ((($l9 !== $l11))) { goto B190; }
F2664::run(($l4 + 152) & 0xFFFFFFFF, $l1, $l5, (\is_int($v64 = $l11 - $l5) ? $v64 : namespace\__sub64($l11, $l5)));
$l1 = (namespace\__loadI32($l4 + 152));
$l5 = (namespace\__loadI64($l4 + 168));
$l9 = (namespace\__loadI64($l4 + 160));
if ((($l9 === 0))) { goto B187; }
$l3 = $l1;
goto B186;
B190:
F2664::run(($l4 + 152) & 0xFFFFFFFF, $l1, $l5, (\is_int($v64 = $l9 - $l5) ? $v64 : namespace\__sub64($l9, $l5)));
namespace\f180(($l4 + 152) & 0xFFFFFFFF, $l3);
$l5 = (\is_int($v64 = $l9 + $l6) ? $v64 : namespace\__add64($l9, $l6));
continue 1;
}
B187:
$l10 = (int)(($l5 === 0));
$l3 = 0;
$l5 = 0;
if (($l10)) { goto B186; }
namespace\f80($l1);
B186:
$l1 = 0;
B12:
namespace\__storeI32($l0, $l3);
namespace\__storeI32($l0 + 4, $l1);
namespace\__storeI64($l0 + 8, $l9);
namespace\__storeI64($l0 + 16, $l5);
$__bloodpdfEngineG0 = ($l4 + 176) & 0xFFFFFFFF;
}
}
