<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F216 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l6 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F228::run(($l6 + 136) & 0xFFFFFFFF, $l1);
if ((((namespace\__loadI328U($l6 + 136)) === 0))) { goto B14; }
namespace\__storeI64($l6 + 184, (namespace\__loadI64($l6 + 160)));
namespace\__storeI64($l6 + 176, (namespace\__loadI64($l6 + 152)));
namespace\__storeI64($l6 + 168, (namespace\__loadI64($l6 + 144)));
$l7 = 0;
namespace\__storeI64($l6 + 112, 0);
namespace\__storeI64($l6 + 120, 0);
namespace\__storeI64($l6 + 128, 0);
goto B13;
B14:
$l7 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l6 + 80, $l7);
namespace\__storeI64($l6 + 72, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l6 + 64, (namespace\__loadI64($l4)));
if ((($l7 > 0))) { goto B38; }
if ((($l7 !== -5764607523034234880))) { goto B37; }
B38:
namespace\f115(($l6 + 64) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l6 + 80));
B37:
$l8 = (namespace\__loadI64($l6 + 72));
$l1 = (namespace\__loadI32($l6 + 68));
$l9 = (namespace\__loadI32($l6 + 64));
goto B12;
B13:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = (namespace\__loadI64($l6 + 184));
$t15 = namespace\__loadI64($l6 + 176);
$l1 = (int)(($l8 < -6917529027641081856));
$l10 = ($l1) ? (((($l8 >> 56) & 255)) & 31) : $t15;
if ((!(($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B62; }
$t17 = namespace\__loadI32($l6 + 168);
$l9 = ($l7 & 0xFFFFFFFF);
$l11 = ((($l1) ? (($l6 + 168) & 0xFFFFFFFF) : $t17) + $l9) & 0xFFFFFFFF;
$l1 = (namespace\__loadI328U($l11));
if ((($l1 !== 123))) { goto B60; }
$l1 = 123;
$l8 = (\is_int($v64 = $l7 + 2) ? $v64 : namespace\__add64($l7, 2));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B60; }
$l12 = (\is_int($v64 = $l7 + 7) ? $v64 : namespace\__add64($l7, 7));
if (((($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B61; }
if ((((namespace\__loadI328U((($l11 + 6) & 0xFFFFFFFF))) !== 125))) { goto B61; }
namespace\f574(($l6 + 8) & 0xFFFFFFFF, ($l6 + 168) & 0xFFFFFFFF, $l7, $l12, 1, 179529115);
namespace\__storeI32($l6 + 92, (namespace\__loadI32($l6 + 12)));
$l1 = (namespace\__loadI32($l6 + 8));
namespace\__storeI32($l6 + 88, $l1);
$l10 = (namespace\__loadI64($l6 + 24));
$t27 = namespace\__loadI64($l6 + 16);
$l11 = (int)(($l10 < -6917529027641081856));
if ((((($l11) ? (((($l10 >> 56) & 255)) & 31) : $t27) !== 7))) { goto B61; }
if (((namespace\f21(($l11) ? (($l6 + 88) & 0xFFFFFFFF) : $l1, 1049788, 7)))) { goto B61; }
namespace\f180(($l6 + 112) & 0xFFFFFFFF, $l4);
$l7 = $l12;
continue 1;
B62:
if ((($l8 < 1))) { goto B106; }
namespace\f64(($l6 + 168) & 0xFFFFFFFF);
B106:
$l11 = (namespace\__loadI32($l6 + 112));
$t33 = namespace\__loadI64($l6 + 120);
F225::run(($l6 + 32) & 0xFFFFFFFF, $l11, $t33);
if (((namespace\__loadI328U($l6 + 32)))) { goto B56; }
$l7 = (namespace\__loadI64($l6 + 56));
$l8 = (namespace\__loadI64($l6 + 48));
$l1 = (namespace\__loadI32($l6 + 44));
$l9 = (namespace\__loadI32($l6 + 40));
if ((((namespace\__loadI64($l6 + 128)) === 0))) { goto B12; }
namespace\f80($l11);
goto B12;
B61:
$t42 = namespace\__loadI32($l6 + 168);
$l1 = (((namespace\__loadI64($l6 + 184)) < -6917529027641081856)) ? (($l6 + 168) & 0xFFFFFFFF) : $t42;
if ((((namespace\__loadI328U((($l1 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 125))) { goto B59; }
$l1 = (namespace\__loadI328U((($l1 + $l9) & 0xFFFFFFFF)));
B60:
namespace\f95(($l6 + 112) & 0xFFFFFFFF, $l1);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
continue 1;
B59:
$l11 = $l2;
$l8 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$t48 = ((namespace\__loadI328U((($l1 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF))) + 4294967199) & 0xFFFFFFFF;
if ($t48 === 0) { goto B146; } elseif ($t48 === 1) { goto B147; } elseif ($t48 === 2) { goto B149; } elseif ($t48 === 3) { goto B148; } else { goto B150; }
B150:
$t49 = namespace\__loadI328U((($l1 + $l9) & 0xFFFFFFFF));
namespace\f95(($l6 + 112) & 0xFFFFFFFF, $t49);
$l7 = $l8;
continue 1;
B149:
$l11 = $l4;
goto B146;
B148:
$l11 = $l5;
goto B146;
B147:
$l11 = $l3;
B146:
namespace\f180(($l6 + 112) & 0xFFFFFFFF, $l11);
$l7 = (\is_int($v64 = $l7 + 3) ? $v64 : namespace\__add64($l7, 3));
continue 1;
}
B56:
$l8 = 0;
$l1 = 0;
$l9 = 1098293;
if ((((namespace\__loadI64($l6 + 128)) === 0))) { goto B177; }
namespace\f80($l11);
B177:
$l7 = 0;
B12:
namespace\__storeI64($l0 + 16, $l7);
namespace\__storeI64($l0 + 8, $l8);
namespace\__storeI32($l0 + 4, $l1);
namespace\__storeI32($l0, $l9);
$__bloodpdfEngineG0 = ($l6 + 192) & 0xFFFFFFFF;
}
}
