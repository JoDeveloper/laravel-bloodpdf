<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1515 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = ($l0 + 2496) & 0xFFFFFFFF;
$l5 = ((($l3 + 16) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l6 = 2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 4294967295))) { goto B20; }
$l7 = (namespace\__loadI64($l0 + 2648));
$l8 = $l1;
if ((!(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B24; }
$l9 = (namespace\__loadI32($l0 + 2640));
$l10 = ($l9 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l10 + 26) & 0xFFFFFFFF))) !== 1))) { goto B20; }
$l11 = 0;
$l12 = (namespace\__loadI64($l0 + 2432));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B41; }
$l11 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B41:
$l13 = (namespace\__loadI64($l0 + 736));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B23; }
$l14 = 0;
$l15 = (namespace\__loadI32($l0 + 728));
$l11 = ($l15 + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l16 = (namespace\__loadI328U($l11 + 3036));
if ((($l16 === 3))) { goto B19; }
if (((namespace\__loadI32($l11 + 3008)))) { goto B19; }
$l17 = (namespace\__loadF64($l0 + 4552));
if (((((int)(($l2 > $l17))) === 0))) { goto B65; }
if ((((namespace\__loadI328U($l11 + 3038)) === 0))) { goto B65; }
if (((F528::run($l4, $l1, 1248992)) & 1)) { goto B65; }
namespace\__storeI64($l5, (namespace\__loadI64($l11 + 1568)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l11 + 1576)));
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l11 + 1584)));
namespace\__storeI64($l3 + 32, (namespace\__loadI64($l11 + 1488)));
namespace\__storeI64($l3 + 24, (namespace\__loadI64($l11 + 1480)));
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l11 + 1472)));
$l1 = ($l3 + 16) & 0xFFFFFFFF;
$l8 = 2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B65; }
namespace\f552($l3, $l1, -1.0);
$t30 = namespace\__loadF64($l3 + 8);
$l6 = (((namespace\__loadI64($l3)) !== 1)) ? $l6 : ((($l17 >= $t30)) ? 1 : $l6);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
B65:
$l1 = (namespace\__loadI32($l10));
$l10 = (namespace\__loadI328U($l11 + 3035));
if ((($l10 > 9))) { continue 1; }
if ((((((1 << ($l10 & 31)) & 0xFFFFFFFF) & 680) === 0))) { continue 1; }
if (((namespace\__loadI328U($l11 + 3087)))) { continue 1; }
if ((($l16 === 2))) { continue 1; }
if ((($l1 === 4294967295))) { goto B19; }
$l8 = $l1;
if ((!(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B22; }
if ((((namespace\__loadI328U((((($l9 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF))) !== 1))) { goto B19; }
$l11 = 0;
if ((!(($l8 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B125; }
$l11 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B125:
if ((!(($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B21; }
if (((((namespace\__loadI328U((((($l15 + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF))) & 28) === 4))) { continue 1; }
break;
}
$l14 = 0;
goto B19;
B24:
namespace\f48(504356525, 12);
namespace\__trap();
B23:
namespace\f48(504356525, 21);
namespace\__trap();
B22:
namespace\f48(1977014698, 7);
namespace\__trap();
B21:
namespace\f48(1977014698, 19);
namespace\__trap();
B20:
$l14 = $l6;
B19:
$__bloodpdfEngineG0 = ($l3 + 64) & 0xFFFFFFFF;
return $l14;
}
}
