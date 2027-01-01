<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2728 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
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
$l17 = 0.0;
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B21; }
$l5 = ($l3 & 0xFFFFFFFF);
$l6 = ($l1 + $l5) & 0xFFFFFFFF;
$l7 = (namespace\__loadI328U($l6));
if ((($l7 === 46))) { goto B24; }
if (((((($l7 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) { goto B17; }
B24:
$l8 = $l3;
$l7 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l8))) { goto B42; }
$l5 = (namespace\__loadI328U($l6));
$l14 = ($l5 + 4294967248) & 0xFFFFFFFF;
$l15 = $l14 & 255;
if ((($l15 > 9))) { goto B49; }
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
if ((!(($l12 ^ \PHP_INT_MIN) < (19 ^ \PHP_INT_MIN)))) { goto B48; }
$l5 = ((int)(($l13 !== 0))) | ((int)(($l15 !== 0)));
$l13 = ($l5) ? (namespace\__add64(((\is_int($v64 = $l13 * 10) ? $v64 : namespace\__mul64($l13, 10))), ($l14 & 255))) : $l13;
$l12 = (\is_int($v64 = $l12 + $l5) ? $v64 : namespace\__add64($l12, $l5));
$l11 = namespace\__sub64($l11, ($l7 & 1));
goto B47;
B49:
$l14 = ((int)(($l5 !== 46))) | $l7;
$l7 = 1;
if (((($l14 & 1) === 0))) { goto B47; }
$l12 = 1;
if (((((int)(($l10 === 0))) === 0))) { goto B41; }
$l10 = $l8;
goto B15;
B48:
$l11 = namespace\__add64($l11, ((($l7 ^ 4294967295)) & 1));
$l9 = 1;
B47:
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B42:
$l16 = 0;
$l8 = $l2;
if (((((int)(($l10 === 0))) === 0))) { goto B18; }
$l12 = 1;
$l10 = $l2;
goto B15;
B41:
if (((($l5 | 32) === 101))) { goto B91; }
$l16 = 0;
$l10 = $l8;
goto B19;
B91:
$l5 = 0;
$l10 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B99; }
$l6 = (namespace\__loadI328U((($l1 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l6 !== 45))) { goto B103; }
$l10 = (\is_int($v64 = $l8 + 2) ? $v64 : namespace\__add64($l8, 2));
$l5 = 1;
goto B99;
B103:
$l10 = ((($l6 & 255) === 43)) ? ((\is_int($v64 = $l8 + 2) ? $v64 : namespace\__add64($l8, 2))) : $l10;
B99:
if ((!(($l10 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B16; }
$l6 = ($l1 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((((namespace\__loadI328U($l6)) + 4294967238) & 0xFFFFFFFF) & 255) < 246))) { goto B16; }
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 !== $l10))) { goto B123; }
$l10 = $l2;
goto B20;
B123:
$l7 = ((namespace\__loadI328U($l6)) + 4294967248) & 0xFFFFFFFF;
if (((($l7 & 255) > 9))) { goto B20; }
$l16 = (($l16 < 1000000000000)) ? (namespace\__add64(((\is_int($v64 = $l16 * 10) ? $v64 : namespace\__mul64($l16, 10))), ($l7 & 255))) : $l16;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
continue 1;
}
B21:
namespace\f48(713143897, 4);
namespace\__trap();
B20:
$l16 = (($l16 < 1000000000000)) ? $l16 : 1000000000000;
$l16 = ($l5) ? ((\is_int($v64 = 0 - $l16) ? $v64 : namespace\__sub64(0, $l16))) : $l16;
B19:
if (((($l10 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B15; }
B18:
if (((((int)(($l13 === 0))) === 0))) { goto B149; }
$l17 = 0.0;
goto B148;
B149:
$l10 = (\is_int($v64 = $l16 + $l11) ? $v64 : namespace\__add64($l16, $l11));
if (($l9 & 1)) { goto B156; }
$l6 = (int)(((9007199254740992 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)));
if (($l6)) { goto B159; }
if ((namespace\__ltu64(44, ((\is_int($v64 = $l10 + 22) ? $v64 : namespace\__add64($l10, 22)))))) { goto B159; }
$l6 = ($l10 & 0xFFFFFFFF);
$l17 = namespace\__u64tof($l13);
if ((($l10 < 0))) { goto B167; }
$l17 = (namespace\__loadF64((((($l6 << (3 & 31)) & 0xFFFFFFFF) + 1288128) & 0xFFFFFFFF))) * $l17;
goto B148;
B167:
$t28 = namespace\__loadF64(((1288128 - (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l17 = namespace\__fdiv($l17, $t28);
goto B148;
B159:
if (($l6)) { goto B156; }
if ((namespace\__ltu64(14, ((\is_int($v64 = $l10 + -23) ? $v64 : namespace\__add64($l10, -23)))))) { goto B156; }
$l11 = namespace\__sat_u64((namespace\__loadF64((((((($l10 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 1287952) & 0xFFFFFFFF))));
if ((($l11 === 0))) { goto B182; }
if ((namespace\__ltu64((namespace\__divu64(9007199254740992, $l11)), $l13))) { goto B156; }
$l17 = (F2729::run($l13, $l10));
goto B148;
B182:
F46::run(713143897, 407);
namespace\__trap();
B156:
$t35 = F2729::run($l13, $l10);
$l17 = (F2730::run($l1, $l2, $l3, $l8, $l16, $t35));
B148:
$l10 = \unpack('q', \pack('e', ($l4 * $l17)))[1];
$l12 = 0;
goto B15;
B17:
$l6 = $l7 | 32;
if ((($l6 !== 105))) { goto B205; }
$l13 = 8;
$l6 = 1049835;
goto B204;
B205:
if ((($l6 !== 110))) { goto B213; }
$l13 = 3;
$l6 = 1054941;
goto B204;
B213:
$l13 = 0;
$l6 = 1097352;
B204:
$l2 = (\is_int($v64 = $l2 - $l3) ? $v64 : namespace\__sub64($l2, $l3));
$l7 = ($l1 + $l5) & 0xFFFFFFFF;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l8))) { goto B226; }
if ((($l2 !== $l8))) { goto B231; }
$l13 = $l2;
goto B226;
B231:
$t41 = namespace\__loadI328U($l7);
$t42 = namespace\__loadI328U($l6);
if (((($t41 | 32) === $t42))) { goto B237; }
$l13 = $l8;
goto B226;
B237:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B226:
$l10 = (\is_int($v64 = $l13 + $l3) ? $v64 : namespace\__add64($l13, $l3));
B16:
$l12 = 1;
B15:
namespace\__storeI64($l0 + 8, $l10);
namespace\__storeI64($l0, $l12);
}
}
