<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2772 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (((($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B18; }
F2775::run(($l4 + 16) & 0xFFFFFFFF, $l2, $l3, 0);
$l5 = (namespace\__loadI64($l4 + 24));
$l6 = (namespace\__loadI64($l4 + 16));
F2775::run($l4, $l2, $l3, 1);
$l7 = (\is_int($v64 = $l1 - $l3) ? $v64 : namespace\__sub64($l1, $l3));
$l8 = (namespace\__loadI64($l4));
$l9 = ((($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l8;
$l10 = (\is_int($v64 = $l3 - $l9) ? $v64 : namespace\__sub64($l3, $l9));
$t4 = namespace\__loadI64($l4 + 8);
$l5 = ((($l6 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $t4 : $l5;
if ((!(($l9 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B32; }
if (((($l10 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B32; }
if (((($l3 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B39; }
$l6 = (\is_int($v64 = $l5 + $l9) ? $v64 : namespace\__add64($l5, $l9));
if (((($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B42; }
if (((($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B42; }
if (((((F2765::run($l2, $l9, ($l2 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l9)) & 1) === 0))) { goto B32; }
$l11 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l12 = (\is_int($v64 = $l3 - $l5) ? $v64 : namespace\__sub64($l3, $l5));
$l13 = ((((($l9 & 0xFFFFFFFF)) + $l2) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l8 = 0;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = ((($l8 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l9 : $l8;
$l14 = ($l2 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = ($l0 + ((((\is_int($v64 = $l10 + $l6) ? $v64 : namespace\__add64($l10, $l6))) & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B65; }
$l14 = ($l0 + ((((\is_int($v64 = $l11 + $l10) ? $v64 : namespace\__add64($l11, $l10))) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = $l13;
$l6 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((namespace\__ltu64($l8, ((\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1)))))) { goto B75; }
$l1 = $l10;
goto B18;
B75:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B72; }
if ((!namespace\__ltu64(((\is_int($v64 = $l10 + $l6) ? $v64 : namespace\__add64($l10, $l6))), $l1))) { goto B71; }
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l16 = (namespace\__loadI328U($l14));
$l17 = (namespace\__loadI328U($l15));
$l15 = ($l15 + 4294967295) & 0xFFFFFFFF;
$l14 = ($l14 + 4294967295) & 0xFFFFFFFF;
if ((($l17 === $l16))) { continue 1; }
break;
}
$l8 = $l12;
$l6 = $l5;
if ((namespace\__ltu64(((\is_int($v64 = $l7 - $l10) ? $v64 : namespace\__sub64($l7, $l10))), $l5))) { goto B18; }
goto B62;
B72:
namespace\f48(1833619352, 165);
namespace\__trap();
B71:
namespace\f48(1833619352, 172);
namespace\__trap();
B65:
if ((!namespace\__ltu64(((\is_int($v64 = $l10 + $l6) ? $v64 : namespace\__add64($l10, $l6))), $l1))) { goto B61; }
$t21 = namespace\__loadI328U($l14);
$t22 = namespace\__loadI328U($l15);
if ((($t21 !== $t22))) { goto B110; }
$l15 = ($l15 + 1) & 0xFFFFFFFF;
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
continue 1;
B110:
break;
}
$l8 = 0;
$l6 = namespace\__add64(((\is_int($v64 = $l6 - $l9) ? $v64 : namespace\__sub64($l6, $l9))), 1);
if ((namespace\__ltu64(((\is_int($v64 = $l7 - $l10) ? $v64 : namespace\__sub64($l7, $l10))), $l6))) { goto B18; }
B62:
$l10 = (\is_int($v64 = $l6 + $l10) ? $v64 : namespace\__add64($l6, $l10));
continue 1;
B61:
break;
}
namespace\f48(1833619352, 111);
namespace\__trap();
B42:
namespace\f48(1833619352, 67);
namespace\__trap();
B39:
namespace\f48(1833619352, 63);
namespace\__trap();
B32:
$l8 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l2 = ($l2 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l5 = namespace\__add64((((($l10 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l9 : $l10), 1);
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = ($l0 + ((((\is_int($v64 = $l9 + $l10) ? $v64 : namespace\__add64($l9, $l10))) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = $l2;
$l6 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B155; }
$l14 = ($l0 + ((((\is_int($v64 = $l8 + $l10) ? $v64 : namespace\__add64($l8, $l10))) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = $l13;
$l6 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l6 === 0))) === 0))) { goto B165; }
$l1 = $l10;
goto B18;
B165:
if ((!(($l8 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B162; }
if ((!namespace\__ltu64((namespace\__add64(((\is_int($v64 = $l10 + $l6) ? $v64 : namespace\__add64($l10, $l6))), -1)), $l1))) { goto B161; }
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l16 = (namespace\__loadI328U($l14));
$l17 = (namespace\__loadI328U($l15));
$l15 = ($l15 + 4294967295) & 0xFFFFFFFF;
$l14 = ($l14 + 4294967295) & 0xFFFFFFFF;
if ((($l17 === $l16))) { continue 1; }
break;
}
$l6 = $l5;
if ((namespace\__ltu64(((\is_int($v64 = $l7 - $l10) ? $v64 : namespace\__sub64($l7, $l10))), $l5))) { goto B18; }
goto B152;
B162:
namespace\f48(1833619352, 296);
namespace\__trap();
B161:
namespace\f48(1833619352, 303);
namespace\__trap();
B155:
if ((!namespace\__ltu64(((\is_int($v64 = $l10 + $l6) ? $v64 : namespace\__add64($l10, $l6))), $l1))) { goto B151; }
$t34 = namespace\__loadI328U($l15);
$t35 = namespace\__loadI328U($l14);
if ((($t34 !== $t35))) { goto B199; }
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l15 = ($l15 + 1) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
continue 1;
B199:
break;
}
$l6 = (\is_int($v64 = $l6 - $l9) ? $v64 : namespace\__sub64($l6, $l9));
if ((!namespace\__ltu64($l6, ((\is_int($v64 = $l7 - $l10) ? $v64 : namespace\__sub64($l7, $l10)))))) { goto B18; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
B152:
$l10 = (\is_int($v64 = $l6 + $l10) ? $v64 : namespace\__add64($l6, $l10));
continue 1;
B151:
break;
}
namespace\f48(1833619352, 245);
namespace\__trap();
B18:
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return $l1;
}
}
