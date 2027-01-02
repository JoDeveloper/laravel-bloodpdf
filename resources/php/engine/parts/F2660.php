<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2660 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$l2 = (namespace\__loadI64($l0 + 472));
if ((($l2 === 0))) { goto B11; }
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
namespace\__storeI64($l0 + 472, $l2);
$l3 = ((namespace\__loadI32($l0 + 464)) + (((($l2 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l4 = (namespace\__loadI328U($l3 + 12));
$l5 = (namespace\__loadI32($l3 + 4));
$l6 = (namespace\__loadI3216U($l3 + 8));
$l2 = (namespace\__loadI64($l0 + 496));
$l7 = (namespace\__loadI3216U($l3 + 10));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B26; }
$l8 = (namespace\__loadI32($l3));
$l3 = (namespace\__loadI32($l0 + 488));
if ((((namespace\__loadI64($l0 + 504)) !== 0))) { goto B37; }
namespace\__store24($l1 + 8, 0, $l2, $l3);
namespace\f579(($l1 + 8) & 0xFFFFFFFF, $l2, $l2, 3778888071);
$l3 = (namespace\__loadI32($l1 + 8));
$l2 = (namespace\__loadI64($l1 + 16));
namespace\__store24($l0 + 488, (namespace\__loadI64($l1 + 24)), $l2, $l3);
B37:
namespace\__storeI32((($l3 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l8);
B26:
$l3 = $l4 & 1;
if (($l3)) { goto B58; }
$t17 = namespace\__loadI3216U($l0 + 634);
if ((($l6 !== ($t17 & 65535)))) { goto B58; }
namespace\__storeI32($l0 + 592, $l5);
B58:
if ((($l3 === 0))) { goto B69; }
$l3 = (namespace\__loadI32($l0 + 600));
if (($l3)) { goto B68; }
B69:
$t22 = namespace\__loadI3216U($l0 + 638);
if ((($l6 !== $t22))) { goto B77; }
$l3 = (namespace\__loadI32($l0 + 608));
if (($l3)) { goto B67; }
B77:
$t26 = namespace\__loadI3216U($l0 + 640);
if ((($l6 !== $t26))) { goto B11; }
$l3 = (namespace\__loadI32($l0 + 612));
if ((($l3 === 0))) { goto B11; }
namespace\__storeI32($l0 + 612, ($l3 + 4294967295) & 0xFFFFFFFF);
goto B11;
B68:
namespace\__storeI32($l0 + 600, ($l3 + 4294967295) & 0xFFFFFFFF);
$t30 = namespace\__loadI64($l0 + 400);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t30 ^ \PHP_INT_MIN)))) { goto B10; }
if (((((F421::run(((namespace\__loadI32($l0 + 392)) + ((($l6 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, 1249352)) & 1) === 0))) { goto B11; }
$l3 = (namespace\__loadI32($l0 + 604));
if ((($l3 === 0))) { goto B11; }
namespace\__storeI32($l0 + 604, ($l3 + 4294967295) & 0xFFFFFFFF);
goto B11;
B67:
namespace\__storeI32($l0 + 608, ($l3 + 4294967295) & 0xFFFFFFFF);
B11:
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
return;
B10:
namespace\f48(1889444035, 78);
namespace\__trap();
}
}
