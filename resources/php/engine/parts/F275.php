<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F275 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l5 = (namespace\__loadI64($l3 + 16));
$t1 = namespace\__loadI64($l3 + 8);
$l6 = (int)(($l5 < -6917529027641081856));
$l7 = ($l6) ? (((($l5 >> 56) & 255)) & 31) : $t1;
$l8 = ($l7 & 0xFFFFFFFF);
$t2 = namespace\__loadI32($l3);
$l9 = ($l6) ? $l3 : $t2;
$l10 = ($l0 + 8) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l1 + 56));
$l11 = 0;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B18; }
$l6 = ((namespace\__loadI32($l1 + 48)) + $l3) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l6 + 128) & 0xFFFFFFFF))) !== $l2))) { goto B24; }
if ((((namespace\__loadI64((($l6 + 136) & 0xFFFFFFFF))) !== $l7))) { goto B24; }
if ((((namespace\__loadI328U((($l6 + 96) & 0xFFFFFFFF))) === 0))) { goto B24; }
$l12 = (namespace\__loadI64((($l6 + 120) & 0xFFFFFFFF)));
$t13 = namespace\__loadI64((($l6 + 112) & 0xFFFFFFFF));
$l13 = (int)(($l12 < -6917529027641081856));
if ((((($l13) ? (((($l12 >> 56) & 255)) & 31) : $t13) !== $l7))) { goto B24; }
if ((($l7 === 0))) { goto B23; }
$l14 = ($l6 + 104) & 0xFFFFFFFF;
$t16 = namespace\__loadI32($l14);
if ((((namespace\f21(($l13) ? $l14 : $t16, $l9, $l8)) === 0))) { goto B23; }
B24:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l3 = ($l3 + 152) & 0xFFFFFFFF;
continue 1;
B23:
break;
}
F282::run($l10, $l6, $l4);
$l11 = 1;
B18:
namespace\__storeI328($l0, $l11);
}
}
