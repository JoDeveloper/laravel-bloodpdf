<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2423 {
public static function run($l0, $l1, $l2) {
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = (namespace\__loadI32($l2 + 12));
if (($l3)) { goto B8; }
if (((namespace\__loadI328U($l2 + 16)))) { goto B14; }
$l4 = (namespace\__loadI64($l2));
if (((($l4 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B13; }
B14:
namespace\__storeI328($l2 + 16, 1);
goto B4;
B13:
$l5 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
namespace\__storeI64($l2, $l5);
$l6 = (namespace\__loadI328U((($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l6 !== 255))) { goto B28; }
if (((($l5 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B33; }
namespace\__storeI328($l2 + 16, 1);
goto B4;
B33:
if (((namespace\__loadI328U((($l0 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF))))) { goto B6; }
namespace\__storeI64($l2, (\is_int($v64 = $l4 + 2) ? $v64 : namespace\__add64($l4, 2)));
B28:
$l3 = 7;
namespace\__storeI32($l2 + 12, 7);
namespace\__storeI32($l2 + 8, $l6);
goto B7;
B8:
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
namespace\__storeI32($l2 + 12, $l3);
if ((($l3 > 31))) { goto B5; }
$l6 = (namespace\__loadI32($l2 + 8));
B7:
$s0 = ($l6 >> ($l3 & 31)) & 1;
return $s0;
B6:
namespace\__storeI328($l2 + 16, 1);
namespace\__storeI64($l2, $l4);
goto B4;
B5:
F47::run(1198523759, 106);
namespace\__trap();
B4:
return 0;
}
}
