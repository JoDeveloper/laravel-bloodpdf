<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F715 {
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
$l3 = ($__bloodpdfEngineG0 - 3184) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
if ((((namespace\__loadI64($l1 + 40)) !== 1))) { goto B21; }
$l5 = (namespace\__loadI32($l0 + 1584));
$l6 = (namespace\__loadI64($l0 + 1592));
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
$l14 = (namespace\__loadI32((($t10 + ((($l13 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 84));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B18; }
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l15 = ($l5 + ((($l14 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l15 + 3060)) & 6) === 2))) { continue 1; }
break;
}
$l8 = ($l2 & 1) ? 3106 : 3107;
$l15 = (namespace\__loadI328U((($l15 + $l8) & 0xFFFFFFFF)));
if (((((F452::run($l15)) & 1) === 0))) { goto B21; }
F554::run(($l3 + 8) & 0xFFFFFFFF, $l5, $l6, $l14);
namespace\__storeI328((((($l3 + 8) & 0xFFFFFFFF) + $l8) & 0xFFFFFFFF), 0);
$l5 = (F134::run(($l0 + 1328) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l1 + 48)) !== 0))) { goto B74; }
namespace\__store24($l3 + 3160, 0, 1, $l9);
namespace\f528(($l3 + 3160) & 0xFFFFFFFF, 1, 1, 588137837);
$l9 = (namespace\__loadI32($l3 + 3160));
$l11 = (namespace\__loadI64($l3 + 3168));
namespace\__store24($l1 + 32, (namespace\__loadI64($l3 + 3176)), $l11, $l9);
B74:
$l11 = (namespace\__loadI64($l9 + 40));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B17; }
$l14 = (namespace\__loadI32($l9 + 32));
if ((((namespace\__loadI64($l9 + 48)) !== 0))) { goto B99; }
namespace\__store24($l3 + 3160, 0, $l11, $l14);
namespace\f528(($l3 + 3160) & 0xFFFFFFFF, $l11, $l11, 588137837);
$l14 = (namespace\__loadI32($l3 + 3160));
$l11 = (namespace\__loadI64($l3 + 3168));
namespace\__store24($l9 + 32, (namespace\__loadI64($l3 + 3176)), $l11, $l14);
B99:
namespace\__storeI32((($l14 + ((($l13 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 84, $l5);
$l4 = $l15;
B21:
$__bloodpdfEngineG0 = ($l3 + 3184) & 0xFFFFFFFF;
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
