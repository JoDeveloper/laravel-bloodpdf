<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F706 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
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
$l3 = ($__bloodpdfEngineG0 - 3152) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
if ((((namespace\__loadI64($l1 + 40)) !== 1))) { goto B21; }
$l5 = (namespace\__loadI32($l0 + 1568));
$l6 = (namespace\__loadI32($l0 + 1560));
$l7 = 0;
$l8 = $l2 & 1;
$l9 = (namespace\__loadI32($l1 + 32));
$l10 = (namespace\__loadI64($l9 + 40));
$l11 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B21; }
$l12 = $l7;
if (($l8)) { goto B41; }
$l12 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
if (((($l11 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B20; }
B41:
if ((!(($l12 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B19; }
$t10 = namespace\__loadI32($l9 + 32);
$l13 = ($l12 & 0xFFFFFFFF);
$l14 = (namespace\__loadI32((((($t10 + ((($l13 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 84) & 0xFFFFFFFF)));
if ((($l14 >= $l5))) { goto B18; }
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l15 = ($l6 + ((($l14 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U((($l15 + 3036) & 0xFFFFFFFF))) & 6) === 2))) { continue 1; }
break;
}
$l8 = ($l2 & 1) ? 3082 : 3083;
$l5 = (namespace\__loadI328U((($l15 + $l8) & 0xFFFFFFFF)));
if (((((F484::run($l5)) & 1) === 0))) { goto B21; }
$l6 = ($l0 + 1304) & 0xFFFFFFFF;
F561::run($l3, $l6, $l14);
namespace\__storeI328((($l3 + $l8) & 0xFFFFFFFF), 0);
$l8 = (F140::run($l6, $l3));
if ((((namespace\__loadI64($l1 + 48)) !== 0))) { goto B75; }
namespace\__store24($l3 + 3128, 0, 1, $l9);
namespace\f539(($l3 + 3128) & 0xFFFFFFFF, 1, 1, 588137837);
$l9 = (namespace\__loadI32($l3 + 3128));
$l11 = (namespace\__loadI64($l3 + 3136));
namespace\__store24($l1 + 32, (namespace\__loadI64($l3 + 3144)), $l11, $l9);
B75:
$l11 = (namespace\__loadI64($l9 + 40));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B17; }
$l14 = (namespace\__loadI32($l9 + 32));
if ((((namespace\__loadI64($l9 + 48)) !== 0))) { goto B100; }
namespace\__store24($l3 + 3128, 0, $l11, $l14);
namespace\f539(($l3 + 3128) & 0xFFFFFFFF, $l11, $l11, 588137837);
$l14 = (namespace\__loadI32($l3 + 3128));
$l11 = (namespace\__loadI64($l3 + 3136));
namespace\__store24($l9 + 32, (namespace\__loadI64($l3 + 3144)), $l11, $l14);
B100:
namespace\__storeI32((((($l14 + ((($l13 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 84) & 0xFFFFFFFF), $l8);
$l4 = $l5;
B21:
$__bloodpdfEngineG0 = ($l3 + 3152) & 0xFFFFFFFF;
$s0 = $l4;
return $s0;
B20:
namespace\f45(294068918, 25);
namespace\__trap();
B19:
namespace\f48(294068918, 31);
namespace\__trap();
B18:
namespace\f48(294068918, 40);
namespace\__trap();
B17:
namespace\f48(294068918, 95);
namespace\__trap();
}
}
