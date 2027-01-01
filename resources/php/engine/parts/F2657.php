<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2657 {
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
$l18 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (((($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B19; }
F2660::run(($l4 + 16) & 0xFFFFFFFF, $l2, $l3, 0);
$l5 = (namespace\__loadI64($l4 + 24));
$l6 = (namespace\__loadI64($l4 + 16));
F2660::run($l4, $l2, $l3, 1);
$l7 = (\is_int($v64 = $l1 - $l3) ? $v64 : namespace\__sub64($l1, $l3));
$l8 = (namespace\__loadI64($l4));
$l9 = ((($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l8;
$l10 = (\is_int($v64 = $l3 - $l9) ? $v64 : namespace\__sub64($l3, $l9));
$t4 = namespace\__loadI64($l4 + 8);
$l5 = ((($l6 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $t4 : $l5;
if ((!(($l9 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B33; }
if (((($l10 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B33; }
if (((($l3 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B40; }
$l6 = (\is_int($v64 = $l5 + $l9) ? $v64 : namespace\__add64($l5, $l9));
if (((($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B43; }
if (((($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B43; }
if (((((F2650::run($l2, $l9, ($l2 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l9)) & 1) === 0))) { goto B33; }
$l11 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l12 = (\is_int($v64 = 1 - $l9) ? $v64 : namespace\__sub64(1, $l9));
$l13 = (\is_int($v64 = $l3 - $l5) ? $v64 : namespace\__sub64($l3, $l5));
$l14 = ((((($l9 & 0xFFFFFFFF)) + $l2) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l8 = 0;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = ((($l8 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l9 : $l8;
$l15 = ($l2 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l16 = ($l0 + ((((\is_int($v64 = $l10 + $l6) ? $v64 : namespace\__add64($l10, $l6))) & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B67; }
$l15 = ($l0 + ((((\is_int($v64 = $l11 + $l10) ? $v64 : namespace\__add64($l11, $l10))) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l16 = $l14;
$l6 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((namespace\__ltu64($l8, ((\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1)))))) { goto B77; }
$l1 = $l10;
goto B19;
B77:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B74; }
if ((!namespace\__ltu64(((\is_int($v64 = $l10 + $l6) ? $v64 : namespace\__add64($l10, $l6))), $l1))) { goto B73; }
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l17 = (namespace\__loadI328U($l15));
$l18 = (namespace\__loadI328U($l16));
$l16 = ($l16 + 4294967295) & 0xFFFFFFFF;
$l15 = ($l15 + 4294967295) & 0xFFFFFFFF;
if ((($l18 === $l17))) { continue 1; }
break;
}
$l8 = $l13;
$l6 = $l5;
if ((namespace\__ltu64(((\is_int($v64 = $l7 - $l10) ? $v64 : namespace\__sub64($l7, $l10))), $l5))) { goto B19; }
goto B64;
B74:
namespace\f48(1833619352, 165);
namespace\__trap();
B73:
namespace\f48(1833619352, 172);
namespace\__trap();
B67:
if ((!namespace\__ltu64(((\is_int($v64 = $l10 + $l6) ? $v64 : namespace\__add64($l10, $l6))), $l1))) { goto B63; }
$t21 = namespace\__loadI328U($l15);
$t22 = namespace\__loadI328U($l16);
if ((($t21 !== $t22))) { goto B112; }
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l15 = ($l15 + 1) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
continue 1;
B112:
break;
}
$l8 = 0;
$l6 = (\is_int($v64 = $l6 + $l12) ? $v64 : namespace\__add64($l6, $l12));
if ((namespace\__ltu64(((\is_int($v64 = $l7 - $l10) ? $v64 : namespace\__sub64($l7, $l10))), $l6))) { goto B19; }
B64:
$l10 = (\is_int($v64 = $l6 + $l10) ? $v64 : namespace\__add64($l6, $l10));
continue 1;
B63:
break;
}
namespace\f48(1833619352, 111);
namespace\__trap();
B43:
namespace\f48(1833619352, 67);
namespace\__trap();
B40:
namespace\f48(1833619352, 63);
namespace\__trap();
B33:
$l8 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l2 = ($l2 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l5 = namespace\__add64((((($l10 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l9 : $l10), 1);
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = ($l0 + ((((\is_int($v64 = $l9 + $l10) ? $v64 : namespace\__add64($l9, $l10))) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l16 = $l2;
$l6 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B157; }
$l15 = ($l0 + ((((\is_int($v64 = $l8 + $l10) ? $v64 : namespace\__add64($l8, $l10))) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l16 = $l14;
$l6 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l6 === 0))) === 0))) { goto B167; }
$l1 = $l10;
goto B19;
B167:
if ((!(($l8 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B164; }
if ((!namespace\__ltu64((namespace\__add64(((\is_int($v64 = $l10 + $l6) ? $v64 : namespace\__add64($l10, $l6))), -1)), $l1))) { goto B163; }
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l17 = (namespace\__loadI328U($l15));
$l18 = (namespace\__loadI328U($l16));
$l16 = ($l16 + 4294967295) & 0xFFFFFFFF;
$l15 = ($l15 + 4294967295) & 0xFFFFFFFF;
if ((($l18 === $l17))) { continue 1; }
break;
}
$l6 = $l5;
if ((namespace\__ltu64(((\is_int($v64 = $l7 - $l10) ? $v64 : namespace\__sub64($l7, $l10))), $l5))) { goto B19; }
goto B154;
B164:
namespace\f48(1833619352, 296);
namespace\__trap();
B163:
namespace\f48(1833619352, 303);
namespace\__trap();
B157:
if ((!namespace\__ltu64(((\is_int($v64 = $l10 + $l6) ? $v64 : namespace\__add64($l10, $l6))), $l1))) { goto B153; }
$t34 = namespace\__loadI328U($l16);
$t35 = namespace\__loadI328U($l15);
if ((($t34 !== $t35))) { goto B201; }
$l15 = ($l15 + 1) & 0xFFFFFFFF;
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
continue 1;
B201:
break;
}
$l6 = (\is_int($v64 = $l6 - $l9) ? $v64 : namespace\__sub64($l6, $l9));
if ((!namespace\__ltu64($l6, ((\is_int($v64 = $l7 - $l10) ? $v64 : namespace\__sub64($l7, $l10)))))) { goto B19; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
B154:
$l10 = (\is_int($v64 = $l6 + $l10) ? $v64 : namespace\__add64($l6, $l10));
continue 1;
B153:
break;
}
namespace\f48(1833619352, 245);
namespace\__trap();
B19:
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return $l1;
}
}
