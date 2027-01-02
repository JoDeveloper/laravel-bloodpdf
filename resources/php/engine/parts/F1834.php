<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1834 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l10 = 0;
$l4 = (namespace\__loadI64($l3 + 16));
$t1 = namespace\__loadI64($l3 + 8);
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t1;
$l7 = ($l6 & 0xFFFFFFFF);
$t2 = namespace\__loadI32($l3);
$l8 = ($l5) ? $l3 : $t2;
$l9 = ($l0 + 8) & 0xFFFFFFFF;
$l4 = 1;
$l3 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B18; }
$l3 = 0;
goto B17;
B18:
$l10 = (namespace\__loadI64((($l3 + 16) & 0xFFFFFFFF)));
$t5 = namespace\__loadI64((($l3 + 8) & 0xFFFFFFFF));
$l5 = (int)(($l10 < -6917529027641081856));
if ((((($l5) ? (((($l10 >> 56) & 255)) & 31) : $t5) !== $l6))) { goto B16; }
if ((($l6 === 0))) { goto B30; }
$t8 = namespace\__loadI32($l3);
if (((namespace\f21(($l5) ? $l3 : $t8, $l8, $l7)))) { goto B16; }
B30:
$l3 = ($l1 + (namespace\__mul32((($l4 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l9, (namespace\__loadI64($l3)));
$l3 = 1;
$l4 = (namespace\__loadI64($l0 + 24));
if ((($l4 > 0))) { goto B46; }
if ((($l4 !== -5764607523034234880))) { goto B17; }
B46:
namespace\f115($l9);
B17:
namespace\__storeI328($l0, $l3);
return;
B16:
$l4 = (\is_int($v64 = $l4 + 2) ? $v64 : namespace\__add64($l4, 2));
$l3 = ($l3 + 48) & 0xFFFFFFFF;
continue 1;
}
}
}
