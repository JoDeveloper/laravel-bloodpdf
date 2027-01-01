<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1521 {
public static function run($l0, $l1, $l2, $l3, $l4) {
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
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l5 = 1;
$l6 = (namespace\__loadI32($l1 + 72));
if (($l6)) { goto B16; }
$l7 = (namespace\__loadI64((($l1 + 16) & 0xFFFFFFFF)));
$t3 = namespace\__loadI64((($l1 + 8) & 0xFFFFFFFF));
$l5 = (int)((((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t3) !== 0));
B16:
$l8 = 1;
$l9 = (namespace\__loadI32($l1 + 80));
if (($l9)) { goto B27; }
$l7 = (namespace\__loadI64((($l1 + 40) & 0xFFFFFFFF)));
$t7 = namespace\__loadI64((($l1 + 32) & 0xFFFFFFFF));
$l8 = (int)((((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t7) !== 0));
B27:
if (((($l5 & $l8) !== 1))) { goto B38; }
$l7 = (F1520::run($l6, $l1, $l2, $l3, $l4));
$l7 = (($l7 > -256)) ? $l7 : -256;
$l10 = (($l7 < 256)) ? $l7 : 256;
$l11 = (F1520::run($l9, ($l1 + 24) & 0xFFFFFFFF, $l2, $l3, $l4));
$l11 = (($l11 > -256)) ? $l11 : -256;
$l11 = (($l11 < 256)) ? $l11 : 256;
if ((($l10 !== $l11))) { goto B41; }
$l12 = 1;
goto B37;
B41:
if ((($l7 >= $l11))) { goto B55; }
$l7 = (\is_int($v64 = $l11 - $l10) ? $v64 : namespace\__sub64($l11, $l10));
$l12 = ((($l7 ^ \PHP_INT_MIN) < (256 ^ \PHP_INT_MIN))) ? $l7 : 256;
goto B37;
B55:
$l7 = (\is_int($v64 = $l10 - $l11) ? $v64 : namespace\__sub64($l10, $l11));
$l12 = ((($l7 ^ \PHP_INT_MIN) < (256 ^ \PHP_INT_MIN))) ? $l7 : 256;
$l10 = $l11;
goto B37;
B38:
$l13 = (namespace\__loadI32($l1 + 76));
$l13 = (($l13 > 1)) ? $l13 : 1;
$l12 = ((($l13 < 256)) ? $l13 : 256);
if ((($l5 === 0))) { goto B72; }
$l7 = (F1520::run($l6, $l1, $l2, $l3, $l4));
$l7 = (($l7 > -256)) ? $l7 : -256;
$l10 = (($l7 < 256)) ? $l7 : 256;
$l7 = (namespace\__loadI64((($l1 + 64) & 0xFFFFFFFF)));
$t17 = namespace\__loadI64((($l1 + 56) & 0xFFFFFFFF));
$l13 = (int)(($l7 < -6917529027641081856));
$l14 = ($l13) ? (((($l7 >> 56) & 255)) & 31) : $t17;
if ((($l14 === 0))) { goto B37; }
$l9 = ($l1 + 48) & 0xFFFFFFFF;
$l15 = (\is_int($v64 = $l10 + $l12) ? $v64 : namespace\__add64($l10, $l12));
$l16 = ($l14 & 0xFFFFFFFF);
$l17 = 0;
$l18 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l19 = $l17;
if ((($l19 === $l4))) { goto B95; }
$l17 = (\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1));
if ((($l19 <= $l10))) { continue 1; }
$l6 = ($l3 + (namespace\__mul32((($l19 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l7 = (namespace\__loadI64($l6 + 8));
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { continue 2; }
$l5 = ((namespace\__loadI32($l6)) + $l1) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64((($l5 + 16) & 0xFFFFFFFF)));
$t25 = namespace\__loadI64((($l5 + 8) & 0xFFFFFFFF));
$l8 = (int)(($l11 < -6917529027641081856));
if ((((($l8) ? (((($l11 >> 56) & 255)) & 31) : $t25) !== $l14))) { goto B110; }
$t27 = namespace\__loadI32($l5);
$t28 = namespace\__loadI32($l9);
if ((((namespace\f21(($l8) ? $l5 : $t27, ($l13) ? $l9 : $t28, $l16)) === 0))) { goto B94; }
B110:
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
B95:
$l19 = $l15;
if ((!(($l18 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B91; }
$l7 = (\is_int($v64 = $l12 - $l18) ? $v64 : namespace\__sub64($l12, $l18));
$l11 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l11 = (($l2 > $l11)) ? $l2 : $l11;
$l19 = (\is_int($v64 = $l11 + $l7) ? $v64 : namespace\__add64($l11, $l7));
if ((((((int)(($l7 < 0))) ^ ((int)(($l19 < $l11)))) === 0))) { goto B91; }
namespace\f45(282941154, 165);
namespace\__trap();
B94:
$l18 = (\is_int($v64 = $l18 + 1) ? $v64 : namespace\__add64($l18, 1));
if ((($l18 !== $l12))) { continue 1; }
break;
}
B91:
$l7 = (\is_int($v64 = $l19 - $l10) ? $v64 : namespace\__sub64($l19, $l10));
if (((((int)(($l19 < $l10))) !== ((int)(($l7 < 0)))))) { goto B71; }
$l12 = (($l7 === 0)) ? 1 : (((($l7 ^ \PHP_INT_MIN) < (256 ^ \PHP_INT_MIN))) ? $l7 : 256);
goto B37;
B72:
$l10 = 0;
if ((($l8 === 0))) { goto B37; }
$l18 = (F1520::run($l9, ($l1 + 24) & 0xFFFFFFFF, $l2, $l3, $l4));
$l7 = (($l18 > -256)) ? $l18 : -256;
$l17 = (($l7 < 256)) ? $l7 : 256;
$l2 = (\is_int($v64 = $l17 - $l12) ? $v64 : namespace\__sub64($l17, $l12));
$l7 = (namespace\__loadI64((($l1 + 64) & 0xFFFFFFFF)));
$t38 = namespace\__loadI64((($l1 + 56) & 0xFFFFFFFF));
$l13 = (int)(($l7 < -6917529027641081856));
$l14 = ($l13) ? (((($l7 >> 56) & 255)) & 31) : $t38;
if ((($l14 === 0))) { goto B162; }
$l9 = ($l1 + 48) & 0xFFFFFFFF;
$l16 = ($l14 & 0xFFFFFFFF);
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B174; }
$l1 = (int)(($l4 > $l17));
$l19 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l4 = $l19;
if (($l1)) { continue 1; }
$l6 = ($l3 + (namespace\__mul32((($l19 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l7 = (namespace\__loadI64($l6 + 8));
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l7 === 0))) === 0))) { goto B190; }
$l4 = $l19;
continue 2;
B190:
$l5 = ((namespace\__loadI32($l6)) + $l1) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64((($l5 + 16) & 0xFFFFFFFF)));
$t46 = namespace\__loadI64((($l5 + 8) & 0xFFFFFFFF));
$l8 = (int)(($l11 < -6917529027641081856));
if ((((($l8) ? (((($l11 >> 56) & 255)) & 31) : $t46) !== $l14))) { goto B197; }
$t48 = namespace\__loadI32($l5);
$t49 = namespace\__loadI32($l9);
if ((((namespace\f21(($l8) ? $l5 : $t48, ($l13) ? $l9 : $t49, $l16)) === 0))) { goto B196; }
B197:
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
B196:
break;
}
$l4 = $l19;
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
if ((($l10 !== $l12))) { continue 1; }
goto B173;
}
B174:
$l19 = $l2;
if ((!(($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B173; }
$l19 = namespace\__add64((namespace\__sub64(((($l18 > 1)) ? 0 : ((\is_int($v64 = $l17 + -1) ? $v64 : namespace\__add64($l17, -1)))), $l12)), $l10);
B173:
$l7 = (($l19 > -256)) ? $l19 : -256;
$l10 = (($l7 < 256)) ? $l7 : 256;
$l7 = (\is_int($v64 = $l17 - $l19) ? $v64 : namespace\__sub64($l17, $l19));
$l12 = (($l17 === $l19)) ? 1 : (((($l7 ^ \PHP_INT_MIN) < (256 ^ \PHP_INT_MIN))) ? $l7 : 256);
goto B37;
B162:
$l10 = (($l2 > -256)) ? $l2 : -256;
goto B37;
B71:
namespace\f45(282941154, 179);
namespace\__trap();
B37:
namespace\__storeI64($l0 + 8, $l12);
namespace\__storeI64($l0, $l10);
}
}
