<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2755 {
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
$l14 = 0;
$l15 = 0;
$l4 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadI64($l2 + 16));
$t1 = namespace\__loadI64($l2 + 8);
$l6 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t1;
if (((($l6 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B16; }
$l7 = (namespace\__loadI64($l3 + 16));
$t4 = namespace\__loadI64($l3 + 8);
$l8 = (($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t4;
if ((!(($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B16; }
$l9 = (namespace\__loadI64($l1 + 16));
$t7 = namespace\__loadI64($l1 + 8);
$l10 = (int)(($l9 < -6917529027641081856));
$l9 = ($l10) ? (((($l9 >> 56) & 255)) & 31) : $t7;
if ((!(($l9 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B30; }
$l7 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l4 + 96, $l7);
namespace\__storeI64($l4 + 88, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 80, (namespace\__loadI64($l1)));
if ((($l7 > 0))) { goto B46; }
if ((($l7 !== -5764607523034234880))) { goto B45; }
B46:
namespace\f115(($l4 + 80) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l4 + 96));
B45:
$l5 = (namespace\__loadI64($l4 + 88));
$l10 = (namespace\__loadI32($l4 + 84));
$l3 = (namespace\__loadI32($l4 + 80));
goto B29;
B30:
$t18 = namespace\__loadI32($l1);
$l10 = ($l10) ? $l1 : $t18;
$t19 = namespace\__loadI32($l2);
$l2 = (($l5 < -6917529027641081856)) ? $l2 : $t19;
$l11 = (F2760::run($l10, $l9, $l2, $l6, 0));
if ((($l11 !== $l9))) { goto B64; }
$l7 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l4 + 72, $l7);
namespace\__storeI64($l4 + 64, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 56, (namespace\__loadI64($l1)));
if ((($l7 > 0))) { goto B81; }
if ((($l7 !== -5764607523034234880))) { goto B80; }
B81:
namespace\f115(($l4 + 56) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l4 + 72));
B80:
$l5 = (namespace\__loadI64($l4 + 64));
$l10 = (namespace\__loadI32($l4 + 60));
$l3 = (namespace\__loadI32($l4 + 56));
goto B29;
B64:
$t31 = namespace\__loadI32($l3);
$l1 = (($l7 < -6917529027641081856)) ? $l3 : $t31;
if ((((23 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B101; }
namespace\__zero24($l4 + 104);
F2758::run(($l4 + 104) & 0xFFFFFFFF, 0, $l10, $l9, 0, $l11);
$l7 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
F2758::run(($l4 + 104) & 0xFFFFFFFF, $l11, $l1, $l8, 0, $l8);
$l5 = (\is_int($v64 = $l7 + $l6) ? $v64 : namespace\__add64($l7, $l6));
$l11 = (\is_int($v64 = $l11 + $l8) ? $v64 : namespace\__add64($l11, $l8));
$l7 = (F2760::run($l10, $l9, $l2, $l6, $l5));
$l12 = (\is_int($v64 = $l7 - $l5) ? $v64 : namespace\__sub64($l7, $l5));
F2758::run(($l4 + 104) & 0xFFFFFFFF, $l11, $l10, $l9, $l5, $l12);
$l11 = (\is_int($v64 = $l12 + $l11) ? $v64 : namespace\__add64($l12, $l11));
if ((($l7 !== $l9))) { continue 1; }
break;
}
if ((!(($l11 ^ \PHP_INT_MIN) < (25 ^ \PHP_INT_MIN)))) { goto B15; }
F710::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 104) & 0xFFFFFFFF, $l11, 2485271981);
$l7 = (namespace\__loadI64($l4 + 24));
$l5 = (namespace\__loadI64($l4 + 16));
$l10 = (namespace\__loadI32($l4 + 12));
$l3 = (namespace\__loadI32($l4 + 8));
goto B29;
B101:
namespace\f73(($l4 + 32) & 0xFFFFFFFF, 0, 0, 0, 0, $l9, 1, 2485271981);
$l7 = (namespace\__loadI64($l4 + 48));
$l13 = (namespace\__loadI64($l4 + 32));
$l3 = ($l13 & 0xFFFFFFFF);
F2714::run($l3, $l9, 0, $l10, $l9, 0, $l11);
$l14 = (int)(($l8 === 0));
if (($l14)) { goto B143; }
F2714::run($l3, $l9, $l11, $l1, $l8, 0, $l8);
B143:
$l5 = (\is_int($v64 = $l11 + $l8) ? $v64 : namespace\__add64($l11, $l8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l12 = (\is_int($v64 = $l11 + $l6) ? $v64 : namespace\__add64($l11, $l6));
$l11 = (F2760::run($l10, $l9, $l2, $l6, $l12));
if ((($l12 === $l11))) { goto B153; }
$l15 = (\is_int($v64 = $l11 - $l12) ? $v64 : namespace\__sub64($l11, $l12));
F2714::run($l3, $l9, $l5, $l10, $l9, $l12, $l15);
$l5 = (\is_int($v64 = $l15 + $l5) ? $v64 : namespace\__add64($l15, $l5));
B153:
if ((($l11 === $l9))) { goto B162; }
if (($l14)) { continue 1; }
F2714::run($l3, $l9, $l5, $l1, $l8, 0, $l8);
$l5 = (\is_int($v64 = $l5 + $l8) ? $v64 : namespace\__add64($l5, $l8));
continue 1;
B162:
break;
}
if (((($l9 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B14; }
if ((($l5 !== 0))) { goto B175; }
namespace\f80($l13 & 4294967295);
$l3 = 0;
$l7 = 0;
B175:
$l10 = 0;
B29:
namespace\__storeI32($l0, $l3);
namespace\__storeI32($l0 + 4, $l10);
namespace\__storeI64($l0 + 8, $l5);
namespace\__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l4 + 128) & 0xFFFFFFFF;
return;
B16:
F49::run(1242635990);
namespace\__trap();
B15:
namespace\f48(1242635990, 123);
namespace\__trap();
B14:
namespace\f48(1242635990, 224);
namespace\__trap();
}
}
