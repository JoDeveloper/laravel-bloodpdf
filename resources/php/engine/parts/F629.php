<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F629 {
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
$l3 = ($__bloodpdfEngineG0 - 3152) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if ((($l2 > 31))) { goto B16; }
$l4 = (namespace\__loadI64($l0 + 40));
if ((($l4 === 0))) { goto B16; }
$l5 = (namespace\__loadI328U($l0 + 102));
if (((F639::run($l5)) & 1)) { goto B16; }
if (((((($l5 + 4294967292) & 0xFFFFFFFF) & 255) <= 2))) { goto B16; }
$l6 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l5 = ($l4 & 0xFFFFFFFF);
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l8 = (namespace\__loadI32($l0 + 32));
$l5 = (((((($l5 * 104) & 0xFFFFFFFF)) + $l8) & 0xFFFFFFFF) + 4294967192) & 0xFFFFFFFF;
$l9 = (namespace\__loadI32($l1 + 264));
$l10 = (namespace\__loadI32($l1 + 256));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === -1))) { goto B16; }
$l11 = (namespace\__loadI32((($l5 + 84) & 0xFFFFFFFF)));
if ((($l11 >= $l9))) { goto B15; }
$l12 = ($l10 + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l12 + 3036)) & 6) === 2))) { goto B49; }
if ((((namespace\__loadI328U($l12 + 3087)) === 0))) { goto B48; }
B49:
$l5 = ($l5 + 4294967192) & 0xFFFFFFFF;
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
continue 1;
B48:
break;
}
$t18 = ((namespace\__loadI328U((($l5 + 102) & 0xFFFFFFFF))) + 4294967295) & 0xFFFFFFFF;
if ($t18 === 0) { goto B16; } elseif ($t18 === 1) { goto B65; } elseif ($t18 === 2) { goto B16; } else { goto B65; }
B65:
if (((((F484::run((namespace\__loadI328U($l12 + 3083)))) & 1) === 0))) { goto B70; }
F561::run($l3, $l1, $l11);
namespace\__storeI328($l3 + 3083, 0);
$l5 = (F140::run($l1, $l3));
if ((((namespace\__loadI64($l0 + 48)) !== 0))) { goto B79; }
namespace\__store24($l3 + 3128, 0, $l4, $l8);
namespace\f539(($l3 + 3128) & 0xFFFFFFFF, $l4, $l4, 3218887857);
$l8 = (namespace\__loadI32($l3 + 3128));
$l4 = (namespace\__loadI64($l3 + 3136));
namespace\__store24($l0 + 32, (namespace\__loadI64($l3 + 3144)), $l4, $l8);
B79:
namespace\__storeI32((((($l8 + ((($l7 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 84) & 0xFFFFFFFF), $l5);
B70:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B14; }
$l5 = ($l2 + 1) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 48)) !== 0))) { goto B103; }
namespace\__store24($l3 + 3128, 0, $l4, $l8);
namespace\f539(($l3 + 3128) & 0xFFFFFFFF, $l4, $l4, 3218887857);
$l8 = (namespace\__loadI32($l3 + 3128));
$l6 = (namespace\__loadI64($l3 + 3136));
namespace\__store24($l0 + 32, (namespace\__loadI64($l3 + 3144)), $l6, $l8);
B103:
F629::run(($l8 + ((($l7 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l1, $l5);
B16:
$__bloodpdfEngineG0 = ($l3 + 3152) & 0xFFFFFFFF;
return;
B15:
namespace\f48(1609443928, 53);
namespace\__trap();
B14:
namespace\f48(1609443928, 125);
namespace\__trap();
}
}
