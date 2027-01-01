<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1403 {
public static function run($l0, $l1, $l2) {
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l3 = 0;
$t0 = namespace\__loadI3216U($l1 + 772);
if (((($l2 & 65535) >= $t0))) { goto B9; }
$l4 = (namespace\__loadI3216U($l1 + 768));
if ((($l4 === 0))) { goto B9; }
$l5 = $l2 & 65535;
$l6 = (namespace\__loadI6432U($l1 + 712));
$l2 = (namespace\__loadI32($l1 + 40));
$l7 = (namespace\__loadI64($l1 + 48));
if (((namespace\__loadI3216U($l1 + 770)))) { goto B25; }
$l6 = namespace\__add64(($l5 << (1 & 63)), $l6);
if ((namespace\__ltu64($l7, ((\is_int($v64 = $l6 + 4) ? $v64 : namespace\__add64($l6, 4)))))) { goto B9; }
$l5 = ((namespace\f256($l2, $l7, $l6)) & 65535) << (1 & 63);
$l6 = ((namespace\f256($l2, $l7, (\is_int($v64 = $l6 + 2) ? $v64 : namespace\__add64($l6, 2)))) & 65535) << (1 & 63);
goto B24;
B25:
$l6 = namespace\__add64(($l5 << (2 & 63)), $l6);
if ((namespace\__ltu64($l7, ((\is_int($v64 = $l6 + 8) ? $v64 : namespace\__add64($l6, 8)))))) { goto B9; }
$l5 = (F255::run($l2, $l7, $l6));
$l6 = (F255::run($l2, $l7, (\is_int($v64 = $l6 + 4) ? $v64 : namespace\__add64($l6, 4))));
B24:
if ((!(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B9; }
if ((namespace\__ltu64(((\is_int($v64 = $l6 - $l5) ? $v64 : namespace\__sub64($l6, $l5))), 10))) { goto B9; }
$t17 = namespace\__loadI6432U($l1 + 720);
$l5 = (\is_int($v64 = $l5 + $t17) ? $v64 : namespace\__add64($l5, $t17));
if ((namespace\__ltu64($l7, ((\is_int($v64 = $l5 + 10) ? $v64 : namespace\__add64($l5, 10)))))) { goto B9; }
$l1 = (F261::run($l2, $l7, (\is_int($v64 = $l5 + 2) ? $v64 : namespace\__add64($l5, 2))));
$l3 = (F261::run($l2, $l7, (\is_int($v64 = $l5 + 4) ? $v64 : namespace\__add64($l5, 4))));
$l8 = (F261::run($l2, $l7, (\is_int($v64 = $l5 + 6) ? $v64 : namespace\__add64($l5, 6))));
$l2 = (F261::run($l2, $l7, (\is_int($v64 = $l5 + 8) ? $v64 : namespace\__add64($l5, 8))));
$l9 = namespace\__fdiv((1000.0), ((float)$l4));
namespace\__storeF64($l0 + 8, $l9 * ((float)namespace\__s32((namespace\__s16_32($l1 & 65535)))));
namespace\__storeF64($l0 + 16, $l9 * ((float)namespace\__s32((namespace\__s16_32($l3 & 65535)))));
namespace\__storeF64($l0 + 24, $l9 * ((float)namespace\__s32((namespace\__s16_32($l8 & 65535)))));
namespace\__storeF64($l0 + 32, $l9 * ((float)namespace\__s32((namespace\__s16_32($l2 & 65535)))));
$l3 = 1;
B9:
namespace\__storeI328($l0, $l3);
}
}
