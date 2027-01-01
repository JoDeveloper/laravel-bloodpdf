<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2448 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l16 = 0.0;
$l17 = 0;
$l13 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
$l14 = (F2024::run($l0, $l1, 1239440));
$l15 = (namespace\__loadI328U((($l2 + 1464) & 0xFFFFFFFF)));
if ((($l15 === 0))) { goto B10; }
namespace\__storeI32($l13 + 16, (namespace\__loadI32($l2 + 1465)));
namespace\__storeI32($l13 + 19, (namespace\__loadI32($l2 + 1468)));
$l16 = (namespace\__loadF64($l2 + 1456));
$l17 = (namespace\__loadI64($l2 + 1448));
goto B9;
B10:
F1619::run($l13, $l0, $l1, 1247376);
$t7 = namespace\__loadI64($l13 + 8);
$l15 = (int)(((namespace\__loadI64($l13)) === 1));
$l17 = ($l15) ? $t7 : 0;
$l16 = 0.0;
B9:
namespace\__storeI328($l13 + 40, $l15);
namespace\__storeF64($l13 + 32, $l16);
namespace\__storeI64($l13 + 24, $l17);
namespace\__storeI32($l13 + 41, (namespace\__loadI32($l13 + 16)));
namespace\__storeI32($l13 + 44, (namespace\__loadI32($l13 + 19)));
if (((($l5 & 1) === 0))) { goto B41; }
$l17 = (namespace\__loadI64($l6));
$l1 = (namespace\f74($l7, 24, 446345665));
namespace\__storeI32($l1 + 16, $l3);
namespace\__storeI64($l1 + 8, $l14);
namespace\__storeI64($l1, $l17);
if (((F947::run($l2)) & 1)) { goto B40; }
$l1 = (F941::run($l2));
if (($l4 & 1)) { goto B40; }
if (((($l1 & 1) === 0))) { goto B39; }
goto B40;
B41:
if (((($l4 & 1) === 0))) { goto B39; }
B40:
namespace\__storeI328($l12, 1);
B39:
$l2 = ($l2 + 1496) & 0xFFFFFFFF;
$l17 = $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l17 === 0))) { goto B69; }
F2451::run($l8, ($l13 + 24) & 0xFFFFFFFF);
F2451::run($l9, $l2);
F960::run($l10, $l4);
F2452::run($l11, 0);
$l17 = (\is_int($v64 = $l17 + -1) ? $v64 : namespace\__add64($l17, -1));
continue 1;
}
B69:
$l17 = (namespace\__loadI64($l6));
$l14 = (\is_int($v64 = $l17 + $l14) ? $v64 : namespace\__add64($l17, $l14));
if (((($l14 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B82; }
namespace\__storeI64($l6, $l14);
$__bloodpdfEngineG0 = ($l13 + 48) & 0xFFFFFFFF;
return;
B82:
namespace\f45(223172832, 69);
namespace\__trap();
}
}
