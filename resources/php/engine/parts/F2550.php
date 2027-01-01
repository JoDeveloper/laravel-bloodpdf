<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2550 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l3 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t1;
$l6 = ($l5 & 0xFFFFFFFF);
$t2 = namespace\__loadI32($l1);
$l7 = ($l4) ? $l1 : $t2;
$l8 = (namespace\__loadI64($l0 + 448));
$t4 = namespace\__loadI32($l0 + 440);
$l1 = ((((((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $t4) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l9 = (namespace\__loadI32($l0 + 280));
$l10 = (namespace\__loadI32($l0 + 416));
$l11 = (namespace\__loadI64($l0 + 424));
$l12 = (namespace\__loadI32($l0 + 392));
$l13 = (namespace\__loadI64($l0 + 400));
$l14 = (namespace\__loadI32($l0 + 272));
$l3 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 < 2))) { goto B36; }
$l15 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B35; }
$l4 = (namespace\__loadI32($l1));
if ((($l4 >= $l9))) { goto B34; }
$l4 = (namespace\__loadI3216U((((($l14 + ((($l4 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF)));
$l16 = $l4;
if ((!(($l16 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B33; }
$l17 = ($l12 + ((($l4 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l18 = (namespace\__loadI64($l17 + 16));
$t18 = namespace\__loadI64($l17 + 8);
$l19 = (int)(($l18 < -6917529027641081856));
if ((((($l19) ? (((($l18 >> 56) & 255)) & 31) : $t18) !== $l5))) { goto B53; }
if ((($l5 === 0))) { goto B61; }
$t21 = namespace\__loadI32($l17);
if (((namespace\f21(($l19) ? $l17 : $t21, $l7, $l6)))) { goto B53; }
B61:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 < $l3))) { goto B36; }
F2551::run($l0);
$l8 = (namespace\__loadI64($l0 + 448));
continue 1;
}
B53:
if ((!(($l16 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B32; }
$l1 = ($l1 + 4294967292) & 0xFFFFFFFF;
$l3 = $l15;
if (((((namespace\__loadI32((($l10 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) & $l2) === 0))) { continue 1; }
break;
}
B36:
return;
B35:
namespace\f48(1229261856, 13);
namespace\__trap();
B34:
namespace\f48(1229261856, 20);
namespace\__trap();
B33:
namespace\f48(1229261856, 27);
namespace\__trap();
B32:
namespace\f48(1229261856, 57);
namespace\__trap();
}
}
