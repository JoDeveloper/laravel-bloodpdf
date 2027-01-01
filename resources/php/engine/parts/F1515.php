<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1515 {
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
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 1;
if ((($l2 >= 64))) { goto B15; }
$l5 = 0;
$l6 = (namespace\__loadI64($l0 + 1424));
$l7 = $l1;
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B19; }
$l5 = (namespace\__loadI32((((namespace\__loadI32($l0 + 1416)) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B19:
$l8 = (namespace\__loadI64($l0 + 264));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B31; }
$l9 = (namespace\__loadI32($l0 + 256));
$l5 = ($l9 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l5 + 3108)) === 2))) { goto B15; }
$l4 = 1;
if ((((namespace\__loadI32($l5 + 3004)) > 1))) { goto B15; }
if (((namespace\__loadI328U((($l5 + 2280) & 0xFFFFFFFF))))) { goto B15; }
F877::run(($l3 + 16) & 0xFFFFFFFF, $l0, $l1);
F878::run($l3, $l0, $l1);
namespace\__storeI64($l3 + 32, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l3 + 40, (namespace\__loadI64($l3)));
$l5 = ($l3 + 32) & 0xFFFFFFFF;
$l10 = 2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B57; }
if ((((namespace\__loadI328U($l5)) !== 1))) { goto B63; }
$l11 = (namespace\__loadI32((($l5 + 4) & 0xFFFFFFFF)));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B62; }
$l4 = 1;
if (((F1747::run(($l9 + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF)) & 1)) { goto B15; }
B63:
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
B62:
break;
}
namespace\f48(731330276, 52);
namespace\__trap();
B57:
$l5 = 4294967295;
$l12 = (namespace\__loadI64($l0 + 1624));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B86; }
$l5 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 1616)) + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
B86:
$l13 = ($l2 + 1) & 0xFFFFFFFF;
$l11 = ($l8 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 !== 4294967295))) { goto B99; }
$l4 = 0;
goto B15;
B99:
$l10 = $l5;
if ((!(($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B30; }
$l2 = ((namespace\__loadI32($l0 + 1616)) + ((($l5 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l2 + 26) & 0xFFFFFFFF))) !== 1))) { goto B108; }
$l4 = 0;
if ((!(($l10 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B115; }
$l4 = (namespace\__loadI32((((namespace\__loadI32($l0 + 1416)) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B115:
if ((($l4 >= $l11))) { goto B29; }
$l1 = ($l9 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l1 + 3035)) === 20))) { goto B108; }
$l4 = 1;
if (((F1747::run($l1)) & 1)) { goto B15; }
$l4 = 1;
if (((F1515::run($l0, $l5, $l13)) & 1)) { goto B15; }
B108:
$l5 = (namespace\__loadI32((($l2 + 8) & 0xFFFFFFFF)));
continue 1;
}
B31:
namespace\f48(731330276, 9);
namespace\__trap();
B30:
namespace\f48(731330276, 78);
namespace\__trap();
B29:
namespace\f48(731330276, 87);
namespace\__trap();
B15:
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
return $l4;
}
}
