<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F326 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t1;
$l6 = ($l5 & 0xFFFFFFFF);
$t2 = namespace\__loadI32($l1);
$l7 = ($l4) ? $l1 : $t2;
$l4 = (namespace\__loadI32($l0));
$l3 = (namespace\__loadI64($l0 + 8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B20; }
$l8 = (namespace\__loadI64((($l4 + 16) & 0xFFFFFFFF)));
$t7 = namespace\__loadI64((($l4 + 8) & 0xFFFFFFFF));
$l9 = (int)(($l8 < -6917529027641081856));
if ((((($l9) ? (((($l8 >> 56) & 255)) & 31) : $t7) !== $l5))) { goto B25; }
if ((($l5 === 0))) { goto B19; }
$t10 = namespace\__loadI32($l4);
if ((((namespace\f21(($l9) ? $l4 : $t10, $l7, $l6)) === 0))) { goto B19; }
B25:
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B20:
$l3 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l2 + 24, $l3);
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l1)));
if ((($l3 > 0))) { goto B52; }
if ((($l3 !== -5764607523034234880))) { goto B51; }
B52:
namespace\f115(($l2 + 8) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l2 + 24));
B51:
$t19 = namespace\__loadI32($l2 + 8);
$t20 = namespace\__loadI32($l2 + 12);
$t21 = namespace\__loadI64($l2 + 16);
F327::run($l0, $t19, $t20, $t21, $l3);
B19:
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
