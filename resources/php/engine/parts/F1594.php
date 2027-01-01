<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1594 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l4 = (namespace\__loadI64($l3 + 16));
$t1 = namespace\__loadI64($l3 + 8);
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t1;
$l7 = ($l6 & 0xFFFFFFFF);
$t2 = namespace\__loadI32($l3);
$l5 = ($l5) ? $l3 : $t2;
$l8 = ($l0 + 8) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l2 === 0))) === 0))) { goto B14; }
$l1 = 0;
goto B11;
B14:
$l4 = (namespace\__loadI64((($l1 + 16) & 0xFFFFFFFF)));
$t5 = namespace\__loadI64((($l1 + 8) & 0xFFFFFFFF));
$l3 = (int)(($l4 < -6917529027641081856));
if ((((($l3) ? (((($l4 >> 56) & 255)) & 31) : $t5) !== $l6))) { goto B21; }
if ((($l6 === 0))) { goto B20; }
$t8 = namespace\__loadI32($l1);
if ((((namespace\f21(($l3) ? $l1 : $t8, $l5, $l7)) === 0))) { goto B20; }
B21:
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l1 = ($l1 + 48) & 0xFFFFFFFF;
continue 1;
B20:
break;
}
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l1 + 40)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l1 + 32)));
namespace\__storeI64($l8, (namespace\__loadI64($l1 + 24)));
$l1 = 1;
$l2 = (namespace\__loadI64($l0 + 24));
if ((($l2 > 0))) { goto B48; }
if ((($l2 !== -5764607523034234880))) { goto B11; }
B48:
namespace\f73($l8);
B11:
namespace\__storeI328($l0, $l1);
}
}
