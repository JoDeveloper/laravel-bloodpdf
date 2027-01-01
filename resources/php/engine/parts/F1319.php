<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1319 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15) {
global $__bloodpdfEngineTicks;
$l19 = 0.0;
$l20 = 0;
$l16 = (float)($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7);
$l17 = $l8 + $l16;
$l18 = 65535;
if ((($l8 == (0.0)))) { goto B7; }
$l18 = namespace\__sat_s32((F1251::run($l17)));
$l18 = (($l18 === $l7)) ? 4294967295 : ((((($l18 + 4294901762) & 0xFFFFFFFF) < 4294901763)) ? 4294967295 : $l18);
B7:
$l7 = $l18 & 65535;
$l8 = (($l7 === 65535)) ? $l16 : ((float)$l7);
$l17 = ($l11 & 1) ? $l17 : $l8;
$l8 = (($l5 & 1) ? $l14 : (0.0)) + ($l12 + ($l17 - $l8));
$l18 = (F122::run($l0, $l3, $l4, $l18));
if (((($l6 & 1) === 0))) { goto B22; }
$l19 = -(namespace\__f32($l13));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B26; }
$t5 = namespace\__loadI32($l9);
$t6 = F122::run($l0, 65535, $t5, 65535);
F1161::run($l1, $t6);
namespace\__storeF32((namespace\f74($l2, 4, 358178789)), $l19);
if ((($l13 == (0.0)))) { goto B36; }
namespace\__storeI328($l15, 1);
B36:
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l9 = ($l9 + 4) & 0xFFFFFFFF;
continue 1;
}
B26:
F1161::run($l1, $l18);
namespace\__storeF32((namespace\f74($l2, 4, 358178789)), namespace\__f32($l8));
goto B21;
B22:
F1161::run($l1, $l18);
$t10 = namespace\f74($l2, 4, 358178789);
$l19 = -(namespace\__f32($l13));
namespace\__storeF32($t10, (($l10 === 0)) ? (0.0) : $l19);
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l20))) { goto B56; }
$t12 = namespace\__loadI32($l9);
$t13 = F122::run($l0, 65535, $t12, 65535);
F1161::run($l1, $t13);
$t14 = namespace\f74($l2, 4, 358178789);
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
namespace\__storeF32($t14, ((($l20 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? $l19 : (0.0));
if ((($l13 == (0.0)))) { goto B67; }
namespace\__storeI328($l15, 1);
B67:
$l9 = ($l9 + 4) & 0xFFFFFFFF;
continue 1;
}
B56:
if ((($l8 == (0.0)))) { goto B21; }
$l10 = (namespace\__loadI64($l2 + 8));
$l20 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
if (((($l10 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B20; }
$l9 = ((namespace\__loadI32($l2)) + (((($l20 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t20 = namespace\__loadF32($l9);
namespace\__storeF32($l9, namespace\__f32(($l8 + $t20)));
B21:
if ((($l8 == (0.0)))) { goto B88; }
namespace\__storeI328($l15, 1);
B88:
$s0 = $l17;
return $s0;
B20:
namespace\f45(179089394, 160);
namespace\__trap();
}
}
