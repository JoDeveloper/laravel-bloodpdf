<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F437 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = 0;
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
if ((($l2 > 31))) { goto B20; }
$l4 = (namespace\__loadI64($l0 + 40));
if ((($l4 === 0))) { goto B20; }
if (((namespace\__loadI3216U($l0 + 104)) & 65535)) { goto B20; }
$l5 = (namespace\__loadI328U($l0 + 106));
if (((F643::run($l5)) & 1)) { goto B20; }
if (((((($l5 + 4294967292) & 0xFFFFFFFF) & 255) <= 2))) { goto B20; }
$l6 = ($l2 + 1) & 0xFFFFFFFF;
$l7 = (namespace\__loadI32($l0 + 32));
$l8 = $l4;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = ((($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l8 : $l9;
$l5 = ($l9 & 0xFFFFFFFF);
$l2 = ($l7 + ((($l5 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l11 = (namespace\__loadI32($l1 + 256));
$l12 = (namespace\__loadI64($l1 + 264));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l13 = $l9;
if ((($l4 === $l13))) { goto B20; }
if ((($l10 === $l13))) { goto B19; }
$l14 = (namespace\__loadI32((($l2 + 84) & 0xFFFFFFFF)));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B18; }
$l9 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l14 = ($l11 + ((($l14 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l14 + 3060)) & 6) === 2))) { goto B64; }
if ((((namespace\__loadI328U($l14 + 3111)) === 0))) { goto B63; }
B64:
$l2 = ($l2 + 112) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
B63:
break;
}
$t21 = ((namespace\__loadI328U($l2 + 106)) + 4294967295) & 0xFFFFFFFF;
if ($t21 === 0) { goto B20; } elseif ($t21 === 1) { goto B79; } elseif ($t21 === 2) { goto B20; } else { goto B79; }
B79:
$l15 = (F1955::run($l2, $l1, 0));
if (((((F452::run((namespace\__loadI328U($l14 + 3106)))) & 1) === 0))) { goto B86; }
$t26 = namespace\__loadI32($l2 + 84);
F554::run(($l3 + 8) & 0xFFFFFFFF, $l11, $l12, $t26);
namespace\__storeI328($l3 + 3114, 0);
$l2 = (F134::run($l1, ($l3 + 8) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l0 + 48)) !== 0))) { goto B96; }
namespace\__store24($l3 + 3160, 0, $l8, $l7);
namespace\f528(($l3 + 3160) & 0xFFFFFFFF, $l8, $l8, 3475218139);
$l7 = (namespace\__loadI32($l3 + 3160));
$l8 = (namespace\__loadI64($l3 + 3168));
namespace\__store24($l0 + 32, (namespace\__loadI64($l3 + 3176)), $l8, $l7);
B96:
namespace\__storeI32((($l7 + ((($l5 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 84, $l2);
B86:
if ((!(($l13 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B17; }
if ((((namespace\__loadI64($l0 + 48)) !== 0))) { goto B119; }
namespace\__store24($l3 + 3160, 0, $l8, $l7);
namespace\f528(($l3 + 3160) & 0xFFFFFFFF, $l8, $l8, 3475218139);
$l7 = (namespace\__loadI32($l3 + 3160));
$l8 = (namespace\__loadI64($l3 + 3168));
namespace\__store24($l0 + 32, (namespace\__loadI64($l3 + 3176)), $l8, $l7);
B119:
F437::run(($l7 + ((($l5 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l1, $l6);
if (($l15 & 1)) { continue 1; }
break;
}
B20:
$__bloodpdfEngineG0 = ($l3 + 3184) & 0xFFFFFFFF;
return;
B19:
namespace\f48(1737609069, 42);
namespace\__trap();
B18:
namespace\f48(1737609069, 48);
namespace\__trap();
B17:
namespace\f48(1737609069, 129);
namespace\__trap();
}
}
