<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2747 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
if ((($l2 !== 0))) { goto B12; }
$l7 = (($l5 !== 0)) ? 4294967295 : 0;
goto B11;
B12:
$l7 = 1;
if ((($l5 === 0))) { goto B11; }
$l8 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B26; }
$l1 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B25; }
$t4 = namespace\__loadI64((($l0 + (((($l8 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = namespace\__sub64(($l2 << (6 & 63)), (namespace\__clz64($t4)));
$t5 = namespace\__loadI64((($l3 + (((($l1 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = namespace\__add64((namespace\__sub64(($l5 << (6 & 63)), (namespace\__clz64($t5)))), $l6);
if (((($l9 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B21; }
if (((($l1 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B11; }
$l9 = (($l6 >> 6) & 288230376151711743);
$l10 = $l6 & 63;
if ((($l10 !== 0))) { goto B42; }
$l11 = ((((($l2 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$l12 = ($l3 + (($l11 - (((($l9 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = 0 - $l9) ? $v64 : namespace\__sub64(0, $l9));
$l3 = ($l0 + $l11) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === -1))) { goto B22; }
$l2 = (namespace\__loadI64($l3));
$l5 = 0;
if (((($l8 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B57; }
if ((!namespace\__ltu64(((\is_int($v64 = $l6 + $l8) ? $v64 : namespace\__add64($l6, $l8))), $l4))) { goto B24; }
$l5 = (namespace\__loadI64($l12));
if (((($l2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B21; }
B57:
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l12 = ($l12 + 4294967288) & 0xFFFFFFFF;
if (((($l5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B11; }
continue 1;
}
B42:
$l11 = ((($l2 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l12 = ((((($l11 - (((($l9 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = 0 - $l9) ? $v64 : namespace\__sub64(0, $l9));
$l14 = (\is_int($v64 = 64 - $l10) ? $v64 : namespace\__sub64(64, $l10));
$l3 = ((($l11 + $l0) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B22; }
$l1 = (namespace\__loadI64($l3));
$l8 = 0;
$l6 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
if (((($l6 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B87; }
$l15 = (\is_int($v64 = $l6 + $l13) ? $v64 : namespace\__add64($l6, $l13));
$l8 = 0;
$l2 = (\is_int($v64 = $l13 + $l2) ? $v64 : namespace\__add64($l13, $l2));
if ((!namespace\__ltu64(((\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1))), $l5))) { goto B93; }
$l8 = (namespace\__loadI64((($l12 + 8) & 0xFFFFFFFF))) << ($l10 & 63);
B93:
if ((($l15 === 0))) { goto B100; }
if ((!namespace\__ltu64(((\is_int($v64 = $l2 + -2) ? $v64 : namespace\__add64($l2, -2))), $l4))) { goto B23; }
$l8 = (namespace\__shru64((namespace\__loadI64($l12)), $l14)) | $l8;
B100:
if (((($l1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B21; }
B87:
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
$l12 = ($l12 + 4294967288) & 0xFFFFFFFF;
$l2 = $l6;
if (((($l8 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B11; }
continue 1;
}
B26:
namespace\f48(1253396475, 26);
namespace\__trap();
B25:
namespace\f48(1253396475, 38);
namespace\__trap();
B24:
namespace\f48(1253396475, 94);
namespace\__trap();
B23:
namespace\f48(1253396475, 169);
namespace\__trap();
B22:
$s0 = 0;
return $s0;
B21:
$s0 = 255;
return $s0;
B11:
return $l7;
}
}
