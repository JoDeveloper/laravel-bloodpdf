<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F891 {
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
$l4 = (namespace\f268(16, 4, 3727510991));
$l5 = ($l4 & 0xFFFFFFFF);
$l6 = 0;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = ($l1 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l7))) { goto B26; }
if ((($l2 === $l7))) { goto B22; }
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l9 = (namespace\__loadI328U($l8));
$l8 = ($l8 + 1) & 0xFFFFFFFF;
if (((((($l9 + 4294967295) & 0xFFFFFFFF) & 255) > 14))) { continue 1; }
break;
}
$l8 = ($l5 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l10 = ((namespace\__loadI32($l8)) + 1) & 0xFFFFFFFF;
if ((($l10 === 0))) { goto B21; }
namespace\__storeI32($l8, $l10);
$l6 = (($l6 > $l9)) ? $l6 : $l9;
continue 1;
B26:
break;
}
if (($l6)) { goto B52; }
namespace\f85($l4 & 4294967295);
$l7 = (namespace\f268(2, 4, 3727510991));
namespace\__storeI32($l0 + 24, 1);
namespace\__storeI64($l0 + 16, 2);
namespace\__storeI64($l0 + 8, 2);
namespace\__storeI32($l0 + 4, 0);
namespace\__storeI6432($l0, $l7);
return;
B52:
$l11 = (namespace\f268(16, 4, 3727510991));
$l12 = ($l11 & 0xFFFFFFFF);
$l10 = ($l12 + 4) & 0xFFFFFFFF;
$l9 = 0;
$l8 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B71; }
$t11 = namespace\__loadI32($l5);
$l13 = ($l9 + $t11) & 0xFFFFFFFF;
if ((($l13 < $l9))) { goto B20; }
$l9 = ($l13 << (1 & 31)) & 0xFFFFFFFF;
namespace\__storeI32($l10, $l9);
$l8 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$l10 = ($l10 + 4) & 0xFFFFFFFF;
continue 1;
}
B71:
namespace\f85($l4 & 4294967295);
$l4 = 1 << ($l6 & 63);
$l14 = ((namespace\f268($l4, 4, 3727510991)) & 0xFFFFFFFF);
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l3))) { goto B19; }
if ((($l7 === $l2))) { goto B18; }
$l13 = ($l7 & 0xFFFFFFFF);
$l10 = (namespace\__loadI328U((($l1 + $l13) & 0xFFFFFFFF)));
$l15 = $l10;
$l16 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l7 = $l16;
if ((($l10 === 0))) { continue 1; }
if ((($l10 >= 16))) { goto B17; }
$l8 = ($l12 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l9 = (namespace\__loadI32($l8));
$l5 = ($l9 + 1) & 0xFFFFFFFF;
if ((($l5 === 0))) { goto B16; }
namespace\__storeI32($l8, $l5);
$l5 = 0;
$l8 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B118; }
$l5 = ($l9 & 1) | (($l5 << (1 & 31)) & 0xFFFFFFFF);
$l8 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l9 = $l9 >> (1 & 31);
continue 1;
}
B118:
$l8 = ($l14 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l9 = (($l13 << (5 & 31)) & 0xFFFFFFFF) | $l10;
$l15 = 1 << ($l15 & 63);
$l10 = ((($l15 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l7 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l7 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B136; }
$l7 = $l16;
continue 2;
B136:
namespace\__storeI32($l8, $l9);
$l8 = ($l8 + $l10) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + $l15) ? $v64 : namespace\__add64($l7, $l15));
continue 1;
}
break;
}
B22:
namespace\f48(1863755495, 12);
namespace\__trap();
B21:
namespace\f45(1863755495, 31);
namespace\__trap();
B20:
namespace\f45(1863755495, 74);
namespace\__trap();
B19:
namespace\f85($l11 & 4294967295);
namespace\__store24($l0, $l4, $l4, $l14);
namespace\__storeI32($l0 + 24, $l6);
return;
B18:
namespace\f48(1863755495, 112);
namespace\__trap();
B17:
namespace\f48(1863755495, 123);
namespace\__trap();
B16:
namespace\f45(1863755495, 133);
namespace\__trap();
}
}
