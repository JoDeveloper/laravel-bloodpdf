<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1256 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l3 = (int)(($l2 < -6917529027641081856));
$l4 = ($l3) ? (((($l2 >> 56) & 255)) & 31) : $t1;
$l2 = 0;
$t2 = namespace\__loadI32($l1);
$l5 = ($l3) ? $l1 : $t2;
$l1 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 !== $l2))) { goto B17; }
$l2 = $l4;
goto B14;
B17:
if ((((namespace\__loadI328U($l1)) > 32))) { goto B14; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
continue 1;
}
B14:
$l6 = ((($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l4 : $l2;
$l1 = ((((($l4 & 0xFFFFFFFF)) + $l5) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B33; }
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l3 = (namespace\__loadI328U($l1));
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
if ((($l3 < 33))) { continue 1; }
break;
}
$l6 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
B33:
$l4 = (\is_int($v64 = $l6 - $l2) ? $v64 : namespace\__sub64($l6, $l2));
if (((($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B48; }
if (((($l4 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B52; }
$l4 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l1 = (namespace\__loadI328U((($l5 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l3 = ($l5 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l7 = (namespace\__loadI328U($l3));
if ((($l7 !== 34))) { goto B59; }
if (((($l1 & 255) === 34))) { goto B58; }
goto B52;
B59:
if ((($l7 !== 39))) { goto B52; }
if (((($l1 & 255) !== 39))) { goto B52; }
B58:
$l8 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l8 = ((($l8 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : $l8;
$l1 = ($l3 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if (((($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B80; }
$l2 = $l8;
goto B77;
B80:
$l3 = (namespace\__loadI328U($l1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
if ((($l3 < 33))) { continue 1; }
break;
}
B77:
$l4 = ((($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l2 : $l4;
$l1 = ((((($l6 & 0xFFFFFFFF)) + $l5) & 0xFFFFFFFF) + 4294967294) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
if (((($l2 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B99; }
$l6 = $l4;
goto B52;
B99:
$l3 = (namespace\__loadI328U($l1));
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
if ((($l3 < 33))) { continue 1; }
break;
}
B52:
namespace\__storeI64($l0 + 8, $l6);
namespace\__storeI64($l0, $l2);
return;
B48:
namespace\f45(361094063, 50);
namespace\__trap();
}
}
