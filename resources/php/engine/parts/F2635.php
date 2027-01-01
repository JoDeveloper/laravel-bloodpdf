<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2635 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
if ((((34 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B11; }
$l2 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
$l3 = ($l0 + 1) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l4 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B19; }
$s0 = 1;
return $s0;
B19:
$l5 = ($l4 & 0xFFFFFFFF);
$l6 = ($l0 + $l5) & 0xFFFFFFFF;
$l7 = (namespace\__loadI328S($l6));
if (((($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) < namespace\__s32(0)))) { goto B25; }
$l8 = (\is_int($v64 = $l2 - $l4) ? $v64 : namespace\__sub64($l2, $l4));
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l6 = ($l3 + $l5) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l8 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { continue 2; }
$l9 = (namespace\__loadI64($l6)) & -9187201950435737472;
if ((($l9 === 0))) { goto B39; }
$l4 = namespace\__add64((namespace\__shru64((namespace\__ctz64($l9)), 3)), $l4);
continue 2;
B39:
$l8 = (\is_int($v64 = $l8 + -8) ? $v64 : namespace\__add64($l8, -8));
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 8) ? $v64 : namespace\__add64($l4, 8));
continue 1;
}
B25:
if (((((($l7 + 31) & 0xFFFFFFFF) & 255) > 11))) { goto B54; }
$l8 = (\is_int($v64 = $l1 - $l4) ? $v64 : namespace\__sub64($l1, $l4));
$l6 = ($l0 + $l5) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l8 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B59; }
if (((((((namespace\__loadI328U($l6)) + 31) & 0xFFFFFFFF) & 255) > 11))) { goto B59; }
$l5 = 0;
$t11 = namespace\__loadI328S((($l6 + 1) & 0xFFFFFFFF));
if (((($t11 >= 0x80000000 ? $t11 - 0x100000000 : $t11) > namespace\__s32(4294967231)))) { goto B53; }
$t13 = namespace\__loadI328S((($l6 + 2) & 0xFFFFFFFF));
if (((($t13 >= 0x80000000 ? $t13 - 0x100000000 : $t13) > namespace\__s32(4294967231)))) { goto B53; }
$l8 = (\is_int($v64 = $l8 + -3) ? $v64 : namespace\__add64($l8, -3));
$l6 = ($l6 + 3) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 3) ? $v64 : namespace\__add64($l4, 3));
continue 1;
}
B59:
if ((!(($l4 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { continue 1; }
if (((((((namespace\__loadI328U((($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF))) + 31) & 0xFFFFFFFF) & 255) >= 12))) { continue 1; }
$s0 = 0;
return $s0;
B54:
if ((($l7 < 4294967264))) { goto B88; }
if ((($l7 >= 4294967280))) { goto B95; }
$l5 = 0;
if ((namespace\__ltu64(((\is_int($v64 = $l1 - $l4) ? $v64 : namespace\__sub64($l1, $l4))), 3))) { goto B53; }
$l10 = (namespace\__loadI328S((($l6 + 1) & 0xFFFFFFFF)));
if (((($l10 >= 0x80000000 ? $l10 - 0x100000000 : $l10) > namespace\__s32(4294967231)))) { goto B53; }
$t23 = namespace\__loadI328S((($l6 + 2) & 0xFFFFFFFF));
if (((($t23 >= 0x80000000 ? $t23 - 0x100000000 : $t23) > namespace\__s32(4294967231)))) { goto B53; }
if ((($l7 !== 4294967264))) { goto B94; }
if ((($l10 < 4294967200))) { goto B53; }
goto B93;
B95:
$l5 = 0;
if ((($l7 > 4294967284))) { goto B53; }
if ((namespace\__ltu64(((\is_int($v64 = $l1 - $l4) ? $v64 : namespace\__sub64($l1, $l4))), 4))) { goto B53; }
$l10 = (namespace\__loadI328S((($l6 + 1) & 0xFFFFFFFF)));
if (((($l10 >= 0x80000000 ? $l10 - 0x100000000 : $l10) > namespace\__s32(4294967231)))) { goto B53; }
$t31 = namespace\__loadI328S((($l6 + 2) & 0xFFFFFFFF));
if (((($t31 >= 0x80000000 ? $t31 - 0x100000000 : $t31) > namespace\__s32(4294967231)))) { goto B53; }
$t33 = namespace\__loadI328S((($l6 + 3) & 0xFFFFFFFF));
if (((($t33 >= 0x80000000 ? $t33 - 0x100000000 : $t33) > namespace\__s32(4294967231)))) { goto B53; }
if ((($l7 !== 4294967280))) { goto B92; }
if ((($l10 >= 4294967184))) { goto B91; }
goto B53;
B94:
if ((($l7 !== 4294967277))) { goto B93; }
if ((($l10 > 4294967199))) { goto B53; }
B93:
$l4 = (\is_int($v64 = $l4 + 3) ? $v64 : namespace\__add64($l4, 3));
continue 1;
B92:
if ((($l7 !== 4294967284))) { goto B91; }
if ((($l10 > 4294967183))) { goto B53; }
B91:
$l4 = (\is_int($v64 = $l4 + 4) ? $v64 : namespace\__add64($l4, 4));
continue 1;
B88:
$l5 = 0;
if ((($l7 < 4294967234))) { goto B53; }
$l8 = (\is_int($v64 = $l1 - $l4) ? $v64 : namespace\__sub64($l1, $l4));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l8 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B155; }
if (((((((namespace\__loadI328U($l6)) + 62) & 0xFFFFFFFF) & 255) > 29))) { goto B155; }
$t45 = namespace\__loadI328S((($l6 + 1) & 0xFFFFFFFF));
if (((($t45 >= 0x80000000 ? $t45 - 0x100000000 : $t45) > namespace\__s32(4294967231)))) { goto B53; }
$l8 = (\is_int($v64 = $l8 + -2) ? $v64 : namespace\__add64($l8, -2));
$l6 = ($l6 + 2) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 2) ? $v64 : namespace\__add64($l4, 2));
continue 1;
}
B155:
if ((!(($l4 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { continue 1; }
if (((((((namespace\__loadI328U((($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF))) + 62) & 0xFFFFFFFF) & 255) >= 30))) { continue 1; }
B53:
break;
}
$s0 = $l5;
return $s0;
B11:
return (F2606::run($l0, $l1));
}
}
