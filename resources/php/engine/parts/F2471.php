<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2471 {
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
$l13 = 0;
$l14 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
namespace\__zero24($l5 + 40);
$l6 = (F1884::run($l1, 0));
$l7 = (namespace\__loadI64($l1 + 16));
$t2 = namespace\__loadI64($l1 + 8);
$l8 = (int)(($l7 < -6917529027641081856));
$l9 = ($l8) ? (((($l7 >> 56) & 255)) & 31) : $t2;
$t3 = namespace\__loadI32($l1);
$l10 = ($l8) ? $l1 : $t3;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l6 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B33; }
$l12 = ($l6 & 0xFFFFFFFF);
$l8 = ($l10 + $l12) & 0xFFFFFFFF;
$l7 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 !== $l7))) { goto B41; }
$l7 = $l9;
goto B32;
B41:
$l13 = (namespace\__loadI328U($l8));
if ((((int)(($l13 < 33))) & (((namespace\__shru64(4294981120, $l13)) & 0xFFFFFFFF)))) { goto B32; }
if ((($l13 === 44))) { goto B32; }
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
continue 1;
}
B33:
if (((($l11 & 1) === 0))) { goto B59; }
$l7 = (namespace\__loadI64($l5 + 56));
$l9 = (namespace\__loadI64($l5 + 48));
$l8 = (namespace\__loadI32($l5 + 44));
$l13 = (namespace\__loadI32($l5 + 40));
goto B58;
B59:
$l9 = 0;
if (((((int)(((namespace\__loadI64($l5 + 56)) === 0))) === 0))) { goto B74; }
$l13 = 0;
$l8 = 0;
goto B73;
B74:
namespace\f85((namespace\__loadI6432U($l5 + 40)));
$l8 = 0;
$l13 = 0;
B73:
$l7 = 0;
B58:
namespace\__storeI64($l0 + 24, $l7);
namespace\__storeI64($l0 + 16, $l9);
namespace\__storeI32($l0 + 12, $l8);
namespace\__storeI32($l0 + 8, $l13);
namespace\__storeI328($l0, 1);
goto B29;
B32:
if (((($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B97; }
if ((!(($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B96; }
B97:
namespace\f48(1340468264, 47);
namespace\__trap();
B96:
$l8 = ($l10 + $l12) & 0xFFFFFFFF;
$t19 = namespace\__loadI328S($l8);
if (((($t19 >= 0x80000000 ? $t19 - 0x100000000 : $t19) <= namespace\__s32(4294967231)))) { goto B28; }
if ((($l7 === $l9))) { goto B110; }
$t22 = namespace\__loadI328S((($l10 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t22 >= 0x80000000 ? $t22 - 0x100000000 : $t22) <= namespace\__s32(4294967231)))) { goto B27; }
B110:
namespace\__storeI64($l5 + 32, -5764607523034234880);
namespace\__storeI32($l5 + 20, 0);
namespace\__storeI32($l5 + 16, $l8);
namespace\__storeI64($l5 + 24, (\is_int($v64 = $l7 - $l6) ? $v64 : namespace\__sub64($l7, $l6)));
F1986::run($l5, ($l5 + 16) & 0xFFFFFFFF, $l2, $l3, $l4);
if ((((namespace\__loadI64($l5)) !== 1))) { goto B122; }
$l6 = (namespace\__loadI64($l5 + 8));
$l14 = \unpack('e', \pack('q', $l6))[1];
if (((((int)(($l14 < (0.0)))) === 0))) { goto B126; }
if ((((namespace\__loadI64($l5 + 56)) === 0))) { goto B132; }
namespace\f85((namespace\__loadI6432U($l5 + 40)));
B132:
namespace\__storeI328($l0, 0);
goto B29;
B126:
namespace\__storeI64((namespace\f74(($l5 + 40) & 0xFFFFFFFF, 8, 2680936529)), $l6);
$l11 = ((int)(($l14 > (0.0)))) | $l11;
$l6 = (F1884::run($l1, $l7));
continue 1;
B122:
break;
}
if ((((namespace\__loadI64($l5 + 56)) === 0))) { goto B151; }
namespace\f85((namespace\__loadI6432U($l5 + 40)));
B151:
namespace\__storeI328($l0, 0);
B29:
$__bloodpdfEngineG0 = ($l5 + 64) & 0xFFFFFFFF;
return;
B28:
namespace\f52(1340468264, 47);
namespace\__trap();
B27:
namespace\f52(1340468264, 47);
namespace\__trap();
}
}
