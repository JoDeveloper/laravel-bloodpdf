<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F894 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l4 = (namespace\f272(16, 4, 3727510991));
$l5 = ($l4 & 0xFFFFFFFF);
$l6 = 0;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = ($l1 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l7))) { goto B30; }
if ((($l2 === $l7))) { goto B26; }
$l9 = (namespace\__loadI328U($l8));
if ((($l9 < 16))) { goto B37; }
namespace\f85($l4 & 4294967295);
namespace\__store24($l0 + 8, 0, 35, 1056522);
goto B17;
B37:
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l8 = ($l8 + 1) & 0xFFFFFFFF;
if ((($l9 === 0))) { continue 1; }
break;
}
$l8 = ($l5 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l10 = ((namespace\__loadI32($l8)) + 1) & 0xFFFFFFFF;
if ((($l10 === 0))) { goto B25; }
namespace\__storeI32($l8, $l10);
$l6 = (($l6 > $l9)) ? $l6 : $l9;
continue 1;
B30:
break;
}
if ((($l6 === 0))) { goto B24; }
$l8 = ($l5 + 4) & 0xFFFFFFFF;
$l9 = ($l6 + 1) & 0xFFFFFFFF;
$l7 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ($l9 + 4294967295) & 0xFFFFFFFF;
if ((($l9 === 0))) { goto B71; }
if ((((namespace\__add64($l7, 4611686018427387904)) <= -1))) { goto B23; }
$l11 = (namespace\__loadI6432U($l8));
$l8 = ($l8 + 4) & 0xFFFFFFFF;
$l7 = namespace\__sub64(($l7 << (1 & 63)), $l11);
if ((($l7 > -1))) { continue 1; }
break;
}
namespace\f85($l4 & 4294967295);
namespace\__store24($l0 + 8, 0, 35, 1059245);
goto B17;
B71:
$l12 = (namespace\f272(16, 4, 3727510991));
$l13 = ($l12 & 0xFFFFFFFF);
$l10 = ($l13 + 4) & 0xFFFFFFFF;
$l9 = 0;
$l8 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B100; }
$t15 = namespace\__loadI32($l5);
$l14 = ($l9 + $t15) & 0xFFFFFFFF;
if ((($l14 < $l9))) { goto B22; }
$l9 = ($l14 << (1 & 31)) & 0xFFFFFFFF;
namespace\__storeI32($l10, $l9);
$l8 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$l10 = ($l10 + 4) & 0xFFFFFFFF;
continue 1;
}
B100:
namespace\f85($l4 & 4294967295);
$l11 = 1 << ($l6 & 63);
$l15 = ((namespace\f272($l11, 4, 3727510991)) & 0xFFFFFFFF);
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l3))) { goto B21; }
if ((($l7 === $l2))) { goto B20; }
$l14 = ($l7 & 0xFFFFFFFF);
$l10 = (namespace\__loadI328U((($l1 + $l14) & 0xFFFFFFFF)));
$l4 = $l10;
$l16 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l7 = $l16;
if ((($l10 === 0))) { continue 1; }
if ((($l10 >= 16))) { goto B19; }
$l8 = ($l13 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l9 = (namespace\__loadI32($l8));
$l5 = ($l9 + 1) & 0xFFFFFFFF;
if ((($l5 === 0))) { goto B18; }
namespace\__storeI32($l8, $l5);
$l5 = 0;
$l8 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B147; }
$l5 = ($l9 & 1) | (($l5 << (1 & 31)) & 0xFFFFFFFF);
$l8 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l9 = $l9 >> (1 & 31);
continue 1;
}
B147:
$l8 = ($l15 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l9 = (($l14 << (5 & 31)) & 0xFFFFFFFF) | $l10;
$l4 = 1 << ($l4 & 63);
$l10 = ((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l7 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B165; }
$l7 = $l16;
continue 2;
B165:
namespace\__storeI32($l8, $l9);
$l8 = ($l8 + $l10) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + $l4) ? $v64 : namespace\__add64($l7, $l4));
continue 1;
}
break;
}
B26:
namespace\f48(1863755495, 12);
namespace\__trap();
B25:
namespace\f45(1863755495, 36);
namespace\__trap();
B24:
namespace\f85($l4 & 4294967295);
$l7 = (namespace\f272(2, 4, 3727510991));
namespace\__storeI32($l0 + 32, 1);
namespace\__storeI64($l0 + 24, 2);
namespace\__storeI64($l0 + 16, 2);
$l8 = 0;
namespace\__storeI32($l0 + 12, 0);
namespace\__storeI6432($l0 + 8, $l7);
goto B16;
B23:
namespace\f45(1863755495, 75);
namespace\__trap();
B22:
namespace\f45(1863755495, 117);
namespace\__trap();
B21:
namespace\f85($l12 & 4294967295);
namespace\__storeI64($l0 + 24, $l11);
namespace\__storeI64($l0 + 16, $l11);
$l8 = 0;
namespace\__storeI32($l0 + 12, 0);
namespace\__storeI32($l0 + 8, $l15);
namespace\__storeI32($l0 + 32, $l6);
goto B16;
B20:
namespace\f48(1863755495, 155);
namespace\__trap();
B19:
namespace\f48(1863755495, 166);
namespace\__trap();
B18:
namespace\f45(1863755495, 176);
namespace\__trap();
B17:
$l8 = 1;
B16:
namespace\__storeI328($l0, $l8);
}
}
